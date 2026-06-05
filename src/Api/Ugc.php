<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Dto\ItemDownloadInfo;
use DatananaCom\BeamworksPhp\Dto\ItemInstallInfo;
use DatananaCom\BeamworksPhp\Dto\ItemState;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

/**
 * Typed wrapper for Steam Workshop (ISteamUGC) — consumer subset.
 *
 * Scope is the subscribe lifecycle: subscribe/unsubscribe, enumerate subscribed
 * and downloaded items, read item state, install info, and download progress,
 * and trigger/suspend downloads. The catalog query API and item
 * creation/publishing are intentionally out of scope.
 *
 * PublishedFileId_t values are uint64 surfaced as wraparound (possibly negative)
 * ints — treat them as opaque handles (equality / pass-through only, no math).
 */
final class Ugc
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamUGC_v021');
    }

    /**
     * Subscribe to a Workshop item. Async: returns a CallResultHandle resolving
     * to RemoteStorageSubscribePublishedFileResult_t. Register it with the
     * running SteamClient (registerCallResult()) or await() never resolves.
     */
    public function subscribeItem(int $publishedFileId): CallResultHandle
    {
        // Keep the raw SteamAPICall_t (uint64) — do NOT (int) cast: values above
        // PHP_INT_MAX surface as float and an int cast corrupts the map key.
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_SubscribeItem', $this->self, $publishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::RemoteStorageSubscribePublishedFileResult->value);
    }

    /** Unsubscribe from a Workshop item. Async; resolves to RemoteStorageUnsubscribePublishedFileResult_t. */
    public function unsubscribeItem(int $publishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_UnsubscribeItem', $this->self, $publishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::RemoteStorageUnsubscribePublishedFileResult->value);
    }

    public function getNumSubscribedItems(bool $includeLocallyDisabled = false): int
    {
        return (int) $this->ffi->call(
            'SteamAPI_ISteamUGC_GetNumSubscribedItems',
            $this->self,
            $includeLocallyDisabled ? 1 : 0,
        );
    }

    /**
     * Published-file ids of the user's subscribed items.
     *
     * @return list<int>
     */
    public function getSubscribedItems(bool $includeLocallyDisabled = false): array
    {
        // The count and the fill call MUST use the same flag or the buffer is mis-sized.
        $flag = $includeLocallyDisabled ? 1 : 0;
        $count = $this->getNumSubscribedItems($includeLocallyDisabled);
        if ($count === 0) {
            return []; // PublishedFileId_t[0] is illegal in FFI — never allocate it
        }

        $array = $this->ffi->newCdata("PublishedFileId_t[{$count}]");
        $actual = (int) $this->ffi->call('SteamAPI_ISteamUGC_GetSubscribedItems', $this->self, $array, $count, $flag);

        $ids = [];
        for ($i = 0; $i < $actual; $i++) {
            $ids[] = (int) $array[$i];
        }

        return $ids;
    }

    public function getNumDownloadedItems(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUGC_GetNumDownloadedItems', $this->self);
    }

    /**
     * Published-file ids of items currently downloaded to disk.
     *
     * @return list<int>
     */
    public function getDownloadedItems(): array
    {
        $count = $this->getNumDownloadedItems();
        if ($count === 0) {
            return [];
        }

        $array = $this->ffi->newCdata("PublishedFileId_t[{$count}]");
        $actual = (int) $this->ffi->call('SteamAPI_ISteamUGC_GetDownloadedItems', $this->self, $array, $count);

        $ids = [];
        for ($i = 0; $i < $actual; $i++) {
            $ids[] = (int) $array[$i];
        }

        return $ids;
    }

    /** Item install/subscription state bitflags. Always returns a DTO (0 = none/unknown). */
    public function getItemState(int $publishedFileId): ItemState
    {
        return new ItemState((int) $this->ffi->call('SteamAPI_ISteamUGC_GetItemState', $this->self, $publishedFileId));
    }

    /**
     * On-disk location and size of an installed item.
     * Returns null if the item is not installed. Folder paths longer than 1023
     * bytes are truncated (the flat API offers no size renegotiation here).
     */
    public function getItemInstallInfo(int $publishedFileId): ?ItemInstallInfo
    {
        $sizeOnDisk = $this->ffi->newCdata('uint64_t');
        $folder = $this->ffi->newCdata('char[1024]');
        $timestamp = $this->ffi->newCdata('uint32_t');

        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetItemInstallInfo',
            $this->self,
            $publishedFileId,
            $this->ffi->addr($sizeOnDisk),
            $folder,
            1024,
            $this->ffi->addr($timestamp),
        );
        if ($ok === 0) {
            return null;
        }

        return new ItemInstallInfo(
            (int) $sizeOnDisk->cdata,
            $this->ffi->toString($folder),
            (int) $timestamp->cdata,
        );
    }

    /**
     * Live download progress for an item.
     * Returns null when there is no active/known download for it.
     */
    public function getItemDownloadInfo(int $publishedFileId): ?ItemDownloadInfo
    {
        $downloaded = $this->ffi->newCdata('uint64_t');
        $total = $this->ffi->newCdata('uint64_t');

        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetItemDownloadInfo',
            $this->self,
            $publishedFileId,
            $this->ffi->addr($downloaded),
            $this->ffi->addr($total),
        );
        if ($ok === 0) {
            return null;
        }

        return new ItemDownloadInfo((int) $downloaded->cdata, (int) $total->cdata);
    }

    /**
     * Start (or prioritise) downloading an item's content.
     *
     * NOT a CallResult: returns false only if the item id is invalid. Completion
     * surfaces later as a DownloadItemResult_t (callback id 3406) on the PSR-14
     * pump — subscribe to it, or poll getItemDownloadInfo()/getItemState().
     */
    public function downloadItem(int $publishedFileId, bool $highPriority = false): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_DownloadItem', $this->self, $publishedFileId, $highPriority ? 1 : 0) !== 0;
    }

    /** Pause or resume all Workshop downloads (e.g. during loading screens). */
    public function suspendDownloads(bool $suspend): void
    {
        $this->ffi->call('SteamAPI_ISteamUGC_SuspendDownloads', $this->self, $suspend ? 1 : 0);
    }
}
