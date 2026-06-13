<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Dto\ItemDownloadInfo;
use DatananaCom\BeamworksPhp\Dto\ItemInstallInfo;
use DatananaCom\BeamworksPhp\Dto\ItemState;
use DatananaCom\BeamworksPhp\Dto\UgcDetails;
use DatananaCom\BeamworksPhp\Dto\UgcQueryHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EItemStatistic;
use DatananaCom\BeamworksPhp\Generated\EUGCMatchingUGCType;
use DatananaCom\BeamworksPhp\Generated\EUGCQuery;
use DatananaCom\BeamworksPhp\Generated\EUserUGCList;
use DatananaCom\BeamworksPhp\Generated\EUserUGCListSortOrder;

/**
 * Typed wrapper for Steam Workshop (ISteamUGC) — consumer subset.
 *
 * Scope is the subscribe lifecycle: subscribe/unsubscribe, enumerate subscribed
 * and downloaded items, read item state, install info, and download progress,
 * and trigger/suspend downloads; plus the catalog query API (build a query,
 * send it, read result rows). Item creation/publishing remains out of scope.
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

    // ── Catalog query (read) ────────────────────────────────────────────────
    //
    // Flow: create a query handle, configure it with the set*/add* filters,
    // sendQueryUgcRequest() (async), then read rows with getQueryUgc*() once the
    // SteamUGCQueryCompleted_t result arrives, and finally releaseQueryUgcRequest().

    /**
     * Query one of a user's own UGC lists (published, subscribed, favorited…).
     * $accountId is the AccountID_t (lower 32 bits of a SteamID). $page is 1-based.
     */
    public function createQueryUserUgcRequest(
        int $accountId,
        EUserUGCList $listType,
        EUGCMatchingUGCType $matchingType,
        EUserUGCListSortOrder $sortOrder,
        int $creatorAppId,
        int $consumerAppId,
        int $page = 1,
    ): UgcQueryHandle {
        return new UgcQueryHandle((int) $this->ffi->call(
            'SteamAPI_ISteamUGC_CreateQueryUserUGCRequest',
            $this->self,
            $accountId,
            $listType->value,
            $matchingType->value,
            $sortOrder->value,
            $creatorAppId,
            $consumerAppId,
            $page,
        ));
    }

    /**
     * Query the global Workshop catalog (one page). $page is 1-based; drive paging
     * from the total reported by the SteamUGCQueryCompleted_t result.
     */
    public function createQueryAllUgcRequest(
        EUGCQuery $queryType,
        EUGCMatchingUGCType $matchingType,
        int $creatorAppId,
        int $consumerAppId,
        int $page = 1,
    ): UgcQueryHandle {
        return new UgcQueryHandle((int) $this->ffi->call(
            'SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage',
            $this->self,
            $queryType->value,
            $matchingType->value,
            $creatorAppId,
            $consumerAppId,
            $page,
        ));
    }

    /**
     * Query details for a specific set of published-file ids.
     * An empty list yields an invalid handle (FFI cannot allocate a zero-length array).
     *
     * @param  list<int>  $publishedFileIds
     */
    public function createQueryUgcDetailsRequest(array $publishedFileIds): UgcQueryHandle
    {
        $count = count($publishedFileIds);
        if ($count === 0) {
            return new UgcQueryHandle(-1); // k_UGCQueryHandleInvalid
        }

        $array = $this->ffi->newCdata("PublishedFileId_t[{$count}]");
        $i = 0;
        foreach ($publishedFileIds as $id) {
            $array[$i++] = $id;
        }

        return new UgcQueryHandle((int) $this->ffi->call(
            'SteamAPI_ISteamUGC_CreateQueryUGCDetailsRequest',
            $this->self,
            $array, // PublishedFileId_t[] decays to PublishedFileId_t* when passed directly
            $count,
        ));
    }

    public function setSearchText(UgcQueryHandle $handle, string $searchText): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetSearchText', $this->self, $handle->value, $searchText) !== 0;
    }

    public function setMatchAnyTag(UgcQueryHandle $handle, bool $matchAnyTag): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetMatchAnyTag', $this->self, $handle->value, $matchAnyTag ? 1 : 0) !== 0;
    }

    public function addRequiredTag(UgcQueryHandle $handle, string $tagName): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_AddRequiredTag', $this->self, $handle->value, $tagName) !== 0;
    }

    public function addExcludedTag(UgcQueryHandle $handle, string $tagName): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_AddExcludedTag', $this->self, $handle->value, $tagName) !== 0;
    }

    public function addRequiredKeyValueTag(UgcQueryHandle $handle, string $key, string $value): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_AddRequiredKeyValueTag', $this->self, $handle->value, $key, $value) !== 0;
    }

    public function setReturnLongDescription(UgcQueryHandle $handle, bool $returnLongDescription): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetReturnLongDescription', $this->self, $handle->value, $returnLongDescription ? 1 : 0) !== 0;
    }

    public function setReturnMetadata(UgcQueryHandle $handle, bool $returnMetadata): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetReturnMetadata', $this->self, $handle->value, $returnMetadata ? 1 : 0) !== 0;
    }

    public function setReturnKeyValueTags(UgcQueryHandle $handle, bool $returnKeyValueTags): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetReturnKeyValueTags', $this->self, $handle->value, $returnKeyValueTags ? 1 : 0) !== 0;
    }

    public function setLanguage(UgcQueryHandle $handle, string $language): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetLanguage', $this->self, $handle->value, $language) !== 0;
    }

    /** Allow a cached catalog response up to $maxAgeSeconds old (0 = always fresh). */
    public function setAllowCachedResponse(UgcQueryHandle $handle, int $maxAgeSeconds): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetAllowCachedResponse', $this->self, $handle->value, $maxAgeSeconds) !== 0;
    }

    /**
     * Fire the configured query. Async: resolves to SteamUGCQueryCompleted_t.
     * Register the handle with the running SteamClient (registerCallResult()) or
     * await() never resolves. Release the query handle once the rows are read.
     */
    public function sendQueryUgcRequest(UgcQueryHandle $handle): CallResultHandle
    {
        // uint64 SteamAPICall_t — do NOT (int) cast (see subscribeItem()).
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_SendQueryUGCRequest', $this->self, $handle->value);

        return new CallResultHandle($callId, SteamCallbackId::SteamUGCQueryCompleted->value);
    }

    /**
     * Decode one result row of a completed query (0-based index into the page).
     * Returns null when the row is unavailable (bad index / query not completed).
     */
    public function getQueryUgcResult(UgcQueryHandle $handle, int $index): ?UgcDetails
    {
        $details = $this->ffi->newCdata('SteamUGCDetails_t');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCResult',
            $this->self,
            $handle->value,
            $index,
            $this->ffi->addr($details),
        );
        if ($ok === 0) {
            return null;
        }

        return UgcDetails::fromCdata($details, $this->ffi);
    }

    /** Preview-image URL for a result row, or null if none / unavailable. */
    public function getQueryUgcPreviewUrl(UgcQueryHandle $handle, int $index): ?string
    {
        $buffer = $this->ffi->newCdata('char[256]');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCPreviewURL',
            $this->self,
            $handle->value,
            $index,
            $buffer,
            256,
        );

        return $ok === 0 ? null : $this->ffi->toString($buffer);
    }

    /** Developer metadata for a result row (requires setReturnMetadata before send). */
    public function getQueryUgcMetadata(UgcQueryHandle $handle, int $index): ?string
    {
        // k_cchDeveloperMetadataMax = 5000.
        $buffer = $this->ffi->newCdata('char[5000]');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCMetadata',
            $this->self,
            $handle->value,
            $index,
            $buffer,
            5000,
        );

        return $ok === 0 ? null : $this->ffi->toString($buffer);
    }

    /** Number of plain tags on a result row. */
    public function getQueryUgcNumTags(UgcQueryHandle $handle, int $index): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUGC_GetQueryUGCNumTags', $this->self, $handle->value, $index);
    }

    /** The tag at $tagIndex on a result row (0-based), or null if out of range. */
    public function getQueryUgcTag(UgcQueryHandle $handle, int $index, int $tagIndex): ?string
    {
        $buffer = $this->ffi->newCdata('char[256]');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCTag',
            $this->self,
            $handle->value,
            $index,
            $tagIndex,
            $buffer,
            256,
        );

        return $ok === 0 ? null : $this->ffi->toString($buffer);
    }

    /**
     * One item statistic for a result row (subscriptions, favorites, playtime…).
     * Returns null when unavailable. The value is uint64 surfaced as a wraparound int.
     */
    public function getQueryUgcStatistic(UgcQueryHandle $handle, int $index, EItemStatistic $statType): ?int
    {
        $value = $this->ffi->newCdata('uint64_t');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCStatistic',
            $this->self,
            $handle->value,
            $index,
            $statType->value,
            $this->ffi->addr($value),
        );

        return $ok === 0 ? null : (int) $value->cdata;
    }

    /**
     * Release a query handle and its results. Call once per Create*Query*Request,
     * after reading the rows. Returns false if the handle was invalid.
     */
    public function releaseQueryUgcRequest(UgcQueryHandle $handle): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_ReleaseQueryUGCRequest', $this->self, $handle->value) !== 0;
    }
}
