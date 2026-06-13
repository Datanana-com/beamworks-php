<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Dto\ItemDownloadInfo;
use DatananaCom\BeamworksPhp\Dto\ItemInstallInfo;
use DatananaCom\BeamworksPhp\Dto\ItemState;
use DatananaCom\BeamworksPhp\Dto\ItemUpdateProgress;
use DatananaCom\BeamworksPhp\Dto\UgcDetails;
use DatananaCom\BeamworksPhp\Dto\UgcKeyValueTag;
use DatananaCom\BeamworksPhp\Dto\UgcQueryHandle;
use DatananaCom\BeamworksPhp\Dto\UgcUpdateHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EItemStatistic;
use DatananaCom\BeamworksPhp\Generated\ERemoteStoragePublishedFileVisibility;
use DatananaCom\BeamworksPhp\Generated\EUGCMatchingUGCType;
use DatananaCom\BeamworksPhp\Generated\EUGCQuery;
use DatananaCom\BeamworksPhp\Generated\EUserUGCList;
use DatananaCom\BeamworksPhp\Generated\EUserUGCListSortOrder;
use DatananaCom\BeamworksPhp\Generated\EWorkshopFileType;

/**
 * Typed wrapper for Steam Workshop (ISteamUGC) — consumer subset.
 *
 * Scope is the subscribe lifecycle: subscribe/unsubscribe, enumerate subscribed
 * and downloaded items, read item state, install info, and download progress,
 * and trigger/suspend downloads; the catalog query API (build a query, send it,
 * read result rows); item creation/publishing (create an item, configure an
 * update, submit it, poll progress); and engagement ops (votes, favorites,
 * item-to-item dependencies).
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
     * An empty list yields an invalid handle without calling Steam:
     * CreateQueryUGCDetailsRequest is a lookup by explicit id set and requires at
     * least one id (and FFI cannot allocate the zero-length PublishedFileId_t[0]
     * buffer it would otherwise need).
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

    /** Number of developer key-value tags on a result row. */
    public function getQueryUgcNumKeyValueTags(UgcQueryHandle $handle, int $index): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags', $this->self, $handle->value, $index);
    }

    /**
     * The key-value tag at $keyValueTagIndex on a result row, or null if out of
     * range. Requires setReturnKeyValueTags() before the query was sent.
     */
    public function getQueryUgcKeyValueTag(UgcQueryHandle $handle, int $index, int $keyValueTagIndex): ?UgcKeyValueTag
    {
        $key = $this->ffi->newCdata('char[256]');
        $value = $this->ffi->newCdata('char[256]');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryUGCKeyValueTag',
            $this->self,
            $handle->value,
            $index,
            $keyValueTagIndex,
            $key,
            256,
            $value,
            256,
        );

        return $ok === 0 ? null : new UgcKeyValueTag($this->ffi->toString($key), $this->ffi->toString($value));
    }

    /** Value of the first key-value tag matching $key on a result row, or null if absent. */
    public function getQueryFirstUgcKeyValueTag(UgcQueryHandle $handle, int $index, string $key): ?string
    {
        $value = $this->ffi->newCdata('char[256]');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamUGC_GetQueryFirstUGCKeyValueTag',
            $this->self,
            $handle->value,
            $index,
            $key,
            $value,
            256,
        );

        return $ok === 0 ? null : $this->ffi->toString($value);
    }

    /**
     * Published-file ids of a result row's children (collection members). Pass the
     * row's child count (UgcDetails::$numChildren); requires setReturnChildren().
     *
     * @return list<int>
     */
    public function getQueryUgcChildren(UgcQueryHandle $handle, int $index, int $numChildren): array
    {
        if ($numChildren <= 0) {
            return []; // PublishedFileId_t[0] is illegal in FFI
        }

        $array = $this->ffi->newCdata("PublishedFileId_t[{$numChildren}]");
        $ok = $this->ffi->call('SteamAPI_ISteamUGC_GetQueryUGCChildren', $this->self, $handle->value, $index, $array, $numChildren);
        if ($ok === 0) {
            return [];
        }

        $ids = [];
        for ($i = 0; $i < $numChildren; $i++) {
            $ids[] = (int) $array[$i];
        }

        return $ids;
    }

    /**
     * Release a query handle and its results. Call once per Create*Query*Request,
     * after reading the rows. Returns false if the handle was invalid.
     */
    public function releaseQueryUgcRequest(UgcQueryHandle $handle): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_ReleaseQueryUGCRequest', $this->self, $handle->value) !== 0;
    }

    // ── Item creation / publishing (write) ──────────────────────────────────
    //
    // Flow: createItem() (async, reserves a PublishedFileId_t), then
    // startItemUpdate() for a handle, configure it with the setItem*/addItem*
    // calls, and submitItemUpdate() (async). Poll getItemUpdateProgress() for
    // upload status. The two async calls deliver their PublishedFileId_t and
    // legal-agreement flag in the CreateItemResult_t / SubmitItemUpdateResult_t.

    /**
     * Reserve a new Workshop item for $consumerAppId. Async: resolves to
     * CreateItemResult_t (carries the new PublishedFileId_t and whether the user
     * must still accept the Workshop legal agreement). Register the handle with
     * the running SteamClient or await() never resolves.
     */
    public function createItem(int $consumerAppId, EWorkshopFileType $fileType): CallResultHandle
    {
        // uint64 SteamAPICall_t — do NOT (int) cast (see subscribeItem()).
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_CreateItem', $this->self, $consumerAppId, $fileType->value);

        return new CallResultHandle($callId, SteamCallbackId::CreateItemResult->value);
    }

    /**
     * Begin an update for an existing item, returning a handle to configure with
     * the setItem and addItem calls and then submitItemUpdate().
     */
    public function startItemUpdate(int $consumerAppId, int $publishedFileId): UgcUpdateHandle
    {
        return new UgcUpdateHandle((int) $this->ffi->call(
            'SteamAPI_ISteamUGC_StartItemUpdate',
            $this->self,
            $consumerAppId,
            $publishedFileId,
        ));
    }

    public function setItemTitle(UgcUpdateHandle $handle, string $title): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemTitle', $this->self, $handle->value, $title) !== 0;
    }

    public function setItemDescription(UgcUpdateHandle $handle, string $description): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemDescription', $this->self, $handle->value, $description) !== 0;
    }

    /** Set the language of the title/description being set (an API language code, e.g. "english"). */
    public function setItemUpdateLanguage(UgcUpdateHandle $handle, string $language): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemUpdateLanguage', $this->self, $handle->value, $language) !== 0;
    }

    public function setItemMetadata(UgcUpdateHandle $handle, string $metadata): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemMetadata', $this->self, $handle->value, $metadata) !== 0;
    }

    public function setItemVisibility(UgcUpdateHandle $handle, ERemoteStoragePublishedFileVisibility $visibility): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemVisibility', $this->self, $handle->value, $visibility->value) !== 0;
    }

    /** Absolute path to the local content folder to upload as the item's payload. */
    public function setItemContent(UgcUpdateHandle $handle, string $contentFolder): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemContent', $this->self, $handle->value, $contentFolder) !== 0;
    }

    /** Absolute path to the local preview image (jpg/png/gif, ≤1 MB). */
    public function setItemPreview(UgcUpdateHandle $handle, string $previewFile): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_SetItemPreview', $this->self, $handle->value, $previewFile) !== 0;
    }

    /**
     * Replace the item's tag list (the visible Workshop category tags).
     *
     * Marshals a SteamParamStringArray_t: an array of char* plus a count. The
     * per-tag buffers and the pointer array are kept alive for the duration of
     * the (synchronous) call, after which Steam has copied them.
     *
     * An empty list passes a null pointer with count 0; Steam rejects that
     * (returns false) — it does not clear the existing tags.
     *
     * @param  list<string>  $tags
     */
    public function setItemTags(UgcUpdateHandle $handle, array $tags, bool $allowAdminTags = false): bool
    {
        $count = count($tags);
        $arr = $this->ffi->newCdata('SteamParamStringArray_t');
        $keepAlive = [];

        if ($count > 0) {
            $ptrs = $this->ffi->newCdata("char*[{$count}]");
            $i = 0;
            foreach ($tags as $tag) {
                $buf = $this->ffi->newBuffer($tag."\0"); // NUL-terminated copy
                $keepAlive[] = $buf;
                // @phpstan-ignore-next-line (cast() lives on \FFI, not the object return type)
                $ptrs[$i] = $this->ffi->ffi()->cast('char *', $this->ffi->addr($buf));
                $i++;
            }
            $keepAlive[] = $ptrs;
            // @phpstan-ignore-next-line (cast() lives on \FFI, not the object return type)
            $arr->m_ppStrings = $this->ffi->ffi()->cast('char **', $this->ffi->addr($ptrs));
        } else {
            $arr->m_ppStrings = null;
        }
        $arr->m_nNumStrings = $count;

        return $this->ffi->call(
            'SteamAPI_ISteamUGC_SetItemTags',
            $this->self,
            $handle->value,
            $this->ffi->addr($arr),
            $allowAdminTags ? 1 : 0,
        ) !== 0;
    }

    public function addItemKeyValueTag(UgcUpdateHandle $handle, string $key, string $value): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_AddItemKeyValueTag', $this->self, $handle->value, $key, $value) !== 0;
    }

    /** Remove all key-value tags with the given key (empty key removes all). */
    public function removeItemKeyValueTags(UgcUpdateHandle $handle, string $key): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUGC_RemoveItemKeyValueTags', $this->self, $handle->value, $key) !== 0;
    }

    /**
     * Commit the configured update. Async: resolves to SubmitItemUpdateResult_t.
     * $changeNote is the public change note (null for none). Register the handle
     * with the running SteamClient or await() never resolves.
     */
    public function submitItemUpdate(UgcUpdateHandle $handle, ?string $changeNote = null): CallResultHandle
    {
        // uint64 SteamAPICall_t — do NOT (int) cast (see subscribeItem()).
        // A null change note marshals to a NULL const char* on PHP 8.5 FFI.
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_SubmitItemUpdate', $this->self, $handle->value, $changeNote);

        return new CallResultHandle($callId, SteamCallbackId::SubmitItemUpdateResult->value);
    }

    /** Upload status + byte progress of an in-flight submitItemUpdate(). */
    public function getItemUpdateProgress(UgcUpdateHandle $handle): ItemUpdateProgress
    {
        $processed = $this->ffi->newCdata('uint64_t');
        $total = $this->ffi->newCdata('uint64_t');
        $status = (int) $this->ffi->call(
            'SteamAPI_ISteamUGC_GetItemUpdateProgress',
            $this->self,
            $handle->value,
            $this->ffi->addr($processed),
            $this->ffi->addr($total),
        );

        return new ItemUpdateProgress($status, (int) $processed->cdata, (int) $total->cdata);
    }

    // ── Engagement: votes / favorites / dependencies ────────────────────────
    //
    // All async; each returns a CallResultHandle. Register it with the running
    // SteamClient (registerCallResult()) or await() never resolves. The raw
    // uint64 SteamAPICall_t is never (int) cast (see subscribeItem()).

    /** Cast the user's up/down vote on an item. Resolves to SetUserItemVoteResult_t. */
    public function setUserItemVote(int $publishedFileId, bool $voteUp): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_SetUserItemVote', $this->self, $publishedFileId, $voteUp ? 1 : 0);

        return new CallResultHandle($callId, SteamCallbackId::SetUserItemVoteResult->value);
    }

    /** Read the user's current vote on an item. Resolves to GetUserItemVoteResult_t. */
    public function getUserItemVote(int $publishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_GetUserItemVote', $this->self, $publishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::GetUserItemVoteResult->value);
    }

    /** Add an item to the user's favorites. Resolves to UserFavoriteItemsListChanged_t. */
    public function addItemToFavorites(int $appId, int $publishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_AddItemToFavorites', $this->self, $appId, $publishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::UserFavoriteItemsListChanged->value);
    }

    /** Remove an item from the user's favorites. Resolves to UserFavoriteItemsListChanged_t. */
    public function removeItemFromFavorites(int $appId, int $publishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_RemoveItemFromFavorites', $this->self, $appId, $publishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::UserFavoriteItemsListChanged->value);
    }

    /**
     * Declare a parent→child item dependency (e.g. an item belongs to a
     * collection). Resolves to AddUGCDependencyResult_t.
     */
    public function addDependency(int $parentPublishedFileId, int $childPublishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_AddDependency', $this->self, $parentPublishedFileId, $childPublishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::AddUGCDependencyResult->value);
    }

    /** Remove a parent→child item dependency. Resolves to RemoveUGCDependencyResult_t. */
    public function removeDependency(int $parentPublishedFileId, int $childPublishedFileId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_RemoveDependency', $this->self, $parentPublishedFileId, $childPublishedFileId);

        return new CallResultHandle($callId, SteamCallbackId::RemoveUGCDependencyResult->value);
    }

    // ── Playtime tracking ───────────────────────────────────────────────────
    //
    // Feeds Steam's community popularity ranking. Async; each returns a
    // CallResultHandle. Register it with the running SteamClient.

    /**
     * Begin recording playtime for a set of items. Resolves to
     * StartPlaytimeTrackingResult_t.
     *
     * @param  list<int>  $publishedFileIds  must be non-empty
     */
    public function startPlaytimeTracking(array $publishedFileIds): CallResultHandle
    {
        return $this->playtimeTracking('SteamAPI_ISteamUGC_StartPlaytimeTracking', $publishedFileIds, SteamCallbackId::StartPlaytimeTrackingResult);
    }

    /**
     * Stop recording playtime for a set of items. Resolves to
     * StopPlaytimeTrackingResult_t.
     *
     * @param  list<int>  $publishedFileIds  must be non-empty
     */
    public function stopPlaytimeTracking(array $publishedFileIds): CallResultHandle
    {
        return $this->playtimeTracking('SteamAPI_ISteamUGC_StopPlaytimeTracking', $publishedFileIds, SteamCallbackId::StopPlaytimeTrackingResult);
    }

    /** Stop playtime tracking for every tracked item at once. Resolves to StopPlaytimeTrackingResult_t. */
    public function stopPlaytimeTrackingForAllItems(): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUGC_StopPlaytimeTrackingForAllItems', $this->self);

        return new CallResultHandle($callId, SteamCallbackId::StopPlaytimeTrackingResult->value);
    }

    /**
     * @param  list<int>  $publishedFileIds
     */
    private function playtimeTracking(string $fn, array $publishedFileIds, SteamCallbackId $resultCallback): CallResultHandle
    {
        $count = count($publishedFileIds);
        if ($count === 0) {
            throw new \InvalidArgumentException("{$fn} requires at least one published-file id.");
        }

        $array = $this->ffi->newCdata("PublishedFileId_t[{$count}]");
        $i = 0;
        foreach ($publishedFileIds as $id) {
            $array[$i++] = $id;
        }

        // uint64 SteamAPICall_t — do NOT (int) cast (see subscribeItem()).
        $callId = $this->ffi->call($fn, $this->self, $array, $count);

        return new CallResultHandle($callId, $resultCallback->value);
    }
}
