<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Ugc;
use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Dto\ItemDownloadInfo;
use DatananaCom\BeamworksPhp\Dto\ItemState;
use DatananaCom\BeamworksPhp\Dto\ItemUpdateProgress;
use DatananaCom\BeamworksPhp\Dto\UgcQueryHandle;
use DatananaCom\BeamworksPhp\Dto\UgcUpdateHandle;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EItemStatistic;
use DatananaCom\BeamworksPhp\Generated\ERemoteStoragePublishedFileVisibility;
use DatananaCom\BeamworksPhp\Generated\EUGCMatchingUGCType;
use DatananaCom\BeamworksPhp\Generated\EUGCQuery;
use DatananaCom\BeamworksPhp\Generated\EUserUGCList;
use DatananaCom\BeamworksPhp\Generated\EUserUGCListSortOrder;
use DatananaCom\BeamworksPhp\Generated\EWorkshopFileType;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeUgcFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
{
    return new class($overrides, $cdataValues) implements SteamFFIInterface
    {
        public array $calls = [];

        private int $cdataCallCount = 0;

        public function __construct(
            private array $overrides,
            private array $cdataValues,
        ) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];

            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamUGC_v021' => 'mock_self_ptr',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            $value = $this->cdataValues[$this->cdataCallCount] ?? 0;
            $this->cdataCallCount++;

            return (object) ['cdata' => $value];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return is_string($cdata) ? $cdata : '';
        }

        public function newBuffer(string $bytes): mixed
        {
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

/** @param array<int, array{fn: string, args: array<int, mixed>}> $calls */
function ugcCall(array $calls, string $fn): ?array
{
    return array_values(array_filter($calls, fn ($c) => $c['fn'] === $fn))[0] ?? null;
}

describe('Ugc', function () {
    describe('subscribeItem() / unsubscribeItem()', function () {
        it('returns a CallResultHandle with the subscribe callback id and an uncast callId', function () {
            // A uint64 SteamAPICall_t above PHP_INT_MAX arrives from FFI as a float;
            // the wrapper must NOT (int) cast it or the pending-handle map key breaks.
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_SubscribeItem' => fn () => $raw]);

            $handle = (new Ugc($ffi))->subscribeItem(12345);

            expect($handle)->toBeInstanceOf(CallResultHandle::class)
                ->and($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(1313);
        });

        it('unsubscribeItem carries the unsubscribe callback id', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_UnsubscribeItem' => fn () => 5]);
            $handle = (new Ugc($ffi))->unsubscribeItem(12345);

            expect($handle->expectedCallbackId)->toBe(1315);
        });
    });

    describe('getSubscribedItems()', function () {
        it('returns [] without allocating when the count is zero', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetNumSubscribedItems' => fn () => 0]);
            expect((new Ugc($ffi))->getSubscribedItems())->toBe([]);
        });

        it('passes the SAME includeLocallyDisabled flag to both the count and the fill call', function () {
            $ffi = makeUgcFfi([
                'SteamAPI_ISteamUGC_GetNumSubscribedItems' => fn () => 2,
                // return 0 actual so the wrapper skips the (unmockable) array read loop
                'SteamAPI_ISteamUGC_GetSubscribedItems' => fn () => 0,
            ]);

            (new Ugc($ffi))->getSubscribedItems(true);

            $count = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetNumSubscribedItems');
            $fill = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetSubscribedItems');
            // count args: [self, flag]; fill args: [self, arr, cMaxEntries, flag]
            expect($count['args'][1])->toBe(1)
                ->and($fill['args'][3])->toBe(1)
                ->and($fill['args'][2])->toBe(2); // buffer sized to the reported count
        });
    });

    describe('getItemState()', function () {
        it('wraps the raw bitfield in an ItemState DTO', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetItemState' => fn () => 13]); // 1|4|8
            $state = (new Ugc($ffi))->getItemState(12345);

            expect($state)->toBeInstanceOf(ItemState::class)
                ->and($state->isSubscribed())->toBeTrue()
                ->and($state->isInstalled())->toBeTrue()
                ->and($state->needsUpdate())->toBeTrue()
                ->and($state->isDownloading())->toBeFalse();
        });
    });

    describe('getItemInstallInfo()', function () {
        it('returns null when the item is not installed', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetItemInstallInfo' => fn () => 0]);
            expect((new Ugc($ffi))->getItemInstallInfo(12345))->toBeNull();
        });
    });

    describe('getItemDownloadInfo()', function () {
        it('returns null when there is no active download', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetItemDownloadInfo' => fn () => 0]);
            expect((new Ugc($ffi))->getItemDownloadInfo(12345))->toBeNull();
        });
    });

    describe('downloadItem() / suspendDownloads()', function () {
        it('downloadItem maps non-zero to true and forwards the priority flag', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_DownloadItem' => fn () => 1]);
            expect((new Ugc($ffi))->downloadItem(12345, true))->toBeTrue();

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_DownloadItem');
            expect($call['args'][1])->toBe(12345)
                ->and($call['args'][2])->toBe(1);
        });

        it('downloadItem maps zero to false', function () {
            $ffi = makeUgcFfi();
            expect((new Ugc($ffi))->downloadItem(12345))->toBeFalse();
        });

        it('suspendDownloads forwards the flag', function () {
            $ffi = makeUgcFfi();
            (new Ugc($ffi))->suspendDownloads(true);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SuspendDownloads');
            expect($call['args'][1])->toBe(1);
        });
    });

    describe('getDownloadedItems()', function () {
        it('returns [] when none are downloaded', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetNumDownloadedItems' => fn () => 0]);
            expect((new Ugc($ffi))->getDownloadedItems())->toBe([]);
        });
    });

    describe('catalog query', function () {
        it('createQueryAllUgcRequest wraps the handle and forwards enum + paging args', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage' => fn () => 777]);
            $handle = (new Ugc($ffi))->createQueryAllUgcRequest(
                EUGCQuery::_RankedByVote,
                EUGCMatchingUGCType::_Items,
                480,
                480,
                2,
            );

            expect($handle)->toBeInstanceOf(UgcQueryHandle::class)
                ->and($handle->value)->toBe(777)
                ->and($handle->isValid())->toBeTrue();

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage');
            // args: [self, queryType, matchingType, creatorAppId, consumerAppId, page]
            expect($call['args'][1])->toBe(0)   // _RankedByVote
                ->and($call['args'][2])->toBe(0) // _Items
                ->and($call['args'][3])->toBe(480)
                ->and($call['args'][4])->toBe(480)
                ->and($call['args'][5])->toBe(2);
        });

        it('createQueryUserUgcRequest forwards the account id, all three enums, and a default page', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_CreateQueryUserUGCRequest' => fn () => 5]);
            $handle = (new Ugc($ffi))->createQueryUserUgcRequest(
                99,
                EUserUGCList::_Subscribed,
                EUGCMatchingUGCType::_Items,
                EUserUGCListSortOrder::_TitleAsc,
                480,
                480,
            );

            expect($handle)->toBeInstanceOf(UgcQueryHandle::class)
                ->and($handle->value)->toBe(5)
                ->and($handle->isValid())->toBeTrue();

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_CreateQueryUserUGCRequest');
            // args: [self, accountId, listType, matchingType, sortOrder, creatorAppId, consumerAppId, page]
            expect($call['args'][1])->toBe(99)
                ->and($call['args'][2])->toBe(6)   // _Subscribed
                ->and($call['args'][3])->toBe(0)   // _Items
                ->and($call['args'][4])->toBe(2)   // _TitleAsc
                ->and($call['args'][5])->toBe(480)
                ->and($call['args'][6])->toBe(480)
                ->and($call['args'][7])->toBe(1);  // default page
        });

        it('createQueryUgcDetailsRequest returns an invalid handle for an empty list without calling FFI', function () {
            $ffi = makeUgcFfi();
            $handle = (new Ugc($ffi))->createQueryUgcDetailsRequest([]);

            expect($handle->isValid())->toBeFalse()
                ->and($handle->value)->toBe(-1)
                ->and(ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_CreateQueryUGCDetailsRequest'))->toBeNull();
        });

        it('sendQueryUgcRequest returns a CallResultHandle with the query-completed id and an uncast callId', function () {
            // uint64 SteamAPICall_t above PHP_INT_MAX arrives as a float; must not be (int) cast.
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_SendQueryUGCRequest' => fn () => $raw]);

            $handle = (new Ugc($ffi))->sendQueryUgcRequest(new UgcQueryHandle(123));

            expect($handle)->toBeInstanceOf(CallResultHandle::class)
                ->and($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(3401);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SendQueryUGCRequest');
            expect($call['args'][1])->toBe(123); // handle value forwarded
        });

        it('getQueryUgcResult returns null when the row is unavailable', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetQueryUGCResult' => fn () => 0]);
            expect((new Ugc($ffi))->getQueryUgcResult(new UgcQueryHandle(1), 0))->toBeNull();
        });

        it('string getters return null when the underlying call fails', function () {
            $ffi = makeUgcFfi(); // every fn defaults to 0 -> failure
            $ugc = new Ugc($ffi);
            $h = new UgcQueryHandle(1);

            expect($ugc->getQueryUgcPreviewUrl($h, 0))->toBeNull()
                ->and($ugc->getQueryUgcMetadata($h, 0))->toBeNull()
                ->and($ugc->getQueryUgcTag($h, 0, 0))->toBeNull();
        });

        it('getQueryUgcStatistic returns null on failure and forwards the stat enum value', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetQueryUGCStatistic' => fn () => 0]);
            expect((new Ugc($ffi))->getQueryUgcStatistic(new UgcQueryHandle(1), 0, EItemStatistic::_NumSubscriptions))->toBeNull();

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetQueryUGCStatistic');
            expect($call['args'][3])->toBe(0); // _NumSubscriptions
        });

        it('filter setters forward the handle value and map non-zero to true', function () {
            $ffi = makeUgcFfi([
                'SteamAPI_ISteamUGC_SetMatchAnyTag' => fn () => 1,
                'SteamAPI_ISteamUGC_AddRequiredTag' => fn () => 1,
                'SteamAPI_ISteamUGC_SetReturnMetadata' => fn () => 1,
            ]);
            $ugc = new Ugc($ffi);
            $h = new UgcQueryHandle(555);

            expect($ugc->setMatchAnyTag($h, true))->toBeTrue()
                ->and($ugc->addRequiredTag($h, 'co-op'))->toBeTrue()
                ->and($ugc->setReturnMetadata($h, true))->toBeTrue();

            $m = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SetMatchAnyTag');
            expect($m['args'][1])->toBe(555)  // handle value forwarded
                ->and($m['args'][2])->toBe(1); // bool -> 1

            $t = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_AddRequiredTag');
            expect($t['args'][2])->toBe('co-op');
        });

        it('releaseQueryUgcRequest maps non-zero to true', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_ReleaseQueryUGCRequest' => fn () => 1]);
            expect((new Ugc($ffi))->releaseQueryUgcRequest(new UgcQueryHandle(1)))->toBeTrue();
        });
    });

    describe('item publishing', function () {
        it('createItem returns a CallResultHandle with the create-item id and an uncast callId', function () {
            // uint64 SteamAPICall_t above PHP_INT_MAX arrives as a float; must not be (int) cast.
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_CreateItem' => fn () => $raw]);

            $handle = (new Ugc($ffi))->createItem(480, EWorkshopFileType::Community);

            expect($handle)->toBeInstanceOf(CallResultHandle::class)
                ->and($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(3403);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_CreateItem');
            expect($call['args'][1])->toBe(480)
                ->and($call['args'][2])->toBe(0); // Community (First) = 0
        });

        it('startItemUpdate wraps the update handle and forwards appId + publishedFileId', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_StartItemUpdate' => fn () => 4242]);

            $handle = (new Ugc($ffi))->startItemUpdate(480, 12345);

            expect($handle)->toBeInstanceOf(UgcUpdateHandle::class)
                ->and($handle->value)->toBe(4242)
                ->and($handle->isValid())->toBeTrue();

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_StartItemUpdate');
            expect($call['args'][1])->toBe(480)
                ->and($call['args'][2])->toBe(12345);
        });

        it('item setters forward the handle value + payload and map non-zero to true', function () {
            $ffi = makeUgcFfi([
                'SteamAPI_ISteamUGC_SetItemTitle' => fn () => 1,
                'SteamAPI_ISteamUGC_SetItemVisibility' => fn () => 1,
                'SteamAPI_ISteamUGC_AddItemKeyValueTag' => fn () => 1,
            ]);
            $ugc = new Ugc($ffi);
            $h = new UgcUpdateHandle(99);

            expect($ugc->setItemTitle($h, 'My Map'))->toBeTrue()
                ->and($ugc->setItemVisibility($h, ERemoteStoragePublishedFileVisibility::Public))->toBeTrue()
                ->and($ugc->addItemKeyValueTag($h, 'difficulty', 'hard'))->toBeTrue();

            $t = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SetItemTitle');
            expect($t['args'][1])->toBe(99)
                ->and($t['args'][2])->toBe('My Map');

            $v = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SetItemVisibility');
            expect($v['args'][2])->toBe(0); // Public

            $kv = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_AddItemKeyValueTag');
            expect($kv['args'][2])->toBe('difficulty')
                ->and($kv['args'][3])->toBe('hard');
        });

        it('submitItemUpdate carries the submit id, an uncast callId, and a default null change note', function () {
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_SubmitItemUpdate' => fn () => $raw]);

            $handle = (new Ugc($ffi))->submitItemUpdate(new UgcUpdateHandle(99));

            expect($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(3404);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SubmitItemUpdate');
            expect($call['args'][1])->toBe(99)
                ->and($call['args'][2])->toBeNull();
        });

        it('submitItemUpdate forwards a non-null change note unchanged (not coerced to null)', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_SubmitItemUpdate' => fn () => 7]);
            (new Ugc($ffi))->submitItemUpdate(new UgcUpdateHandle(99), 'v1.0');

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SubmitItemUpdate');
            expect($call['args'][2])->toBe('v1.0');
        });

        it('getItemUpdateProgress returns the raw status and the byte counters via the out-params', function () {
            // cdataValues feed the two uint64 out-params (processed, total) the mock hands out.
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetItemUpdateProgress' => fn () => 3], [512, 2048]); // UploadingContent
            $progress = (new Ugc($ffi))->getItemUpdateProgress(new UgcUpdateHandle(99));

            expect($progress)->toBeInstanceOf(ItemUpdateProgress::class)
                ->and($progress->status)->toBe(3)
                ->and($progress->isUpdating())->toBeTrue()
                ->and($progress->bytesProcessed)->toBe(512)
                ->and($progress->bytesTotal)->toBe(2048)
                ->and($progress->progressFraction())->toBe(0.25);
        });

        it('setItemTags returns false for an empty list (null pointer, count 0) without reaching the cast path', function () {
            $ffi = makeUgcFfi(); // SetItemTags defaults to 0 -> false
            $result = (new Ugc($ffi))->setItemTags(new UgcUpdateHandle(99), []);

            expect($result)->toBeFalse();
            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SetItemTags');
            expect($call['args'][1])->toBe(99); // handle forwarded; count-0 path took the null branch
        });
    });

    describe('engagement', function () {
        it('setUserItemVote forwards the vote bool + id, an uncast callId, and SetUserItemVoteResult', function () {
            // uint64 SteamAPICall_t above PHP_INT_MAX arrives as a float; must not be (int) cast.
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_SetUserItemVote' => fn () => $raw]);

            $handle = (new Ugc($ffi))->setUserItemVote(12345, true);

            expect($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(3408);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_SetUserItemVote');
            expect($call['args'][1])->toBe(12345)
                ->and($call['args'][2])->toBe(1); // voteUp -> 1
        });

        it('getUserItemVote forwards the id and carries GetUserItemVoteResult', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetUserItemVote' => fn () => 5]);
            $handle = (new Ugc($ffi))->getUserItemVote(12345);

            expect($handle->expectedCallbackId)->toBe(3409);
            expect(ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetUserItemVote')['args'][1])->toBe(12345);
        });

        it('addItemToFavorites forwards appId + id and carries UserFavoriteItemsListChanged', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_AddItemToFavorites' => fn () => 5]);
            $handle = (new Ugc($ffi))->addItemToFavorites(480, 12345);

            expect($handle->expectedCallbackId)->toBe(3407);
            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_AddItemToFavorites');
            expect($call['args'][1])->toBe(480)
                ->and($call['args'][2])->toBe(12345);
        });

        it('removeItemFromFavorites carries UserFavoriteItemsListChanged', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_RemoveItemFromFavorites' => fn () => 5]);
            expect((new Ugc($ffi))->removeItemFromFavorites(480, 12345)->expectedCallbackId)->toBe(3407);
        });

        it('addDependency forwards parent + child and carries AddUGCDependencyResult', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_AddDependency' => fn () => 5]);
            $handle = (new Ugc($ffi))->addDependency(10, 20);

            expect($handle->expectedCallbackId)->toBe(3412);
            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_AddDependency');
            expect($call['args'][1])->toBe(10)   // parent first
                ->and($call['args'][2])->toBe(20); // then child
        });

        it('removeDependency carries RemoveUGCDependencyResult', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_RemoveDependency' => fn () => 5]);
            expect((new Ugc($ffi))->removeDependency(10, 20)->expectedCallbackId)->toBe(3413);
        });
    });

    describe('query getters + playtime', function () {
        it('getQueryUgcNumKeyValueTags returns the count and forwards handle + index', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags' => fn () => 4]);
            expect((new Ugc($ffi))->getQueryUgcNumKeyValueTags(new UgcQueryHandle(7), 2))->toBe(4);

            $call = ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags');
            expect($call['args'][1])->toBe(7)->and($call['args'][2])->toBe(2);
        });

        it('getQueryUgcKeyValueTag returns null when the pair is unavailable', function () {
            $ffi = makeUgcFfi(); // GetQueryUGCKeyValueTag defaults to 0
            expect((new Ugc($ffi))->getQueryUgcKeyValueTag(new UgcQueryHandle(1), 0, 0))->toBeNull();
        });

        it('getQueryFirstUgcKeyValueTag returns null when the key is absent', function () {
            $ffi = makeUgcFfi();
            expect((new Ugc($ffi))->getQueryFirstUgcKeyValueTag(new UgcQueryHandle(1), 0, 'k'))->toBeNull();
        });

        it('getQueryUgcChildren returns [] without allocating when the count is zero', function () {
            $ffi = makeUgcFfi();
            expect((new Ugc($ffi))->getQueryUgcChildren(new UgcQueryHandle(1), 0, 0))->toBe([]);
            expect(ugcCall($ffi->calls, 'SteamAPI_ISteamUGC_GetQueryUGCChildren'))->toBeNull();
        });

        it('getQueryUgcChildren returns [] when the flat fn fails', function () {
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_GetQueryUGCChildren' => fn () => 0]);
            expect((new Ugc($ffi))->getQueryUgcChildren(new UgcQueryHandle(1), 0, 3))->toBe([]);
        });

        it('start/stopPlaytimeTracking throw for an empty id list (FFI cannot allocate a 0-length array)', function () {
            $ffi = makeUgcFfi();
            $ugc = new Ugc($ffi);
            expect(fn () => $ugc->startPlaytimeTracking([]))->toThrow(InvalidArgumentException::class);
            expect(fn () => $ugc->stopPlaytimeTracking([]))->toThrow(InvalidArgumentException::class);
        });

        it('stopPlaytimeTrackingForAllItems carries StopPlaytimeTrackingResult and an uncast callId', function () {
            $raw = 9.2233720368548e18;
            $ffi = makeUgcFfi(['SteamAPI_ISteamUGC_StopPlaytimeTrackingForAllItems' => fn () => $raw]);
            $handle = (new Ugc($ffi))->stopPlaytimeTrackingForAllItems();

            expect($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(3411);
        });
    });
});

describe('ItemState', function () {
    it('decodes individual EItemState flags', function () {
        $s = new ItemState(4 | 8); // Installed|NeedsUpdate
        expect($s->isInstalled())->toBeTrue()
            ->and($s->needsUpdate())->toBeTrue()
            ->and($s->isSubscribed())->toBeFalse()
            ->and($s->isDisabledLocally())->toBeFalse();

        expect((new ItemState(0))->isInstalled())->toBeFalse();
        expect((new ItemState(64))->isDisabledLocally())->toBeTrue();
    });
});

describe('ItemDownloadInfo', function () {
    it('computes progress and completion, guarding an unknown total', function () {
        $mid = new ItemDownloadInfo(512, 1024);
        expect($mid->progressFraction())->toBe(0.5)
            ->and($mid->isComplete())->toBeFalse();

        $done = new ItemDownloadInfo(1024, 1024);
        expect($done->isComplete())->toBeTrue();

        $unknown = new ItemDownloadInfo(0, 0);
        expect($unknown->progressFraction())->toBe(0.0)
            ->and($unknown->isComplete())->toBeFalse();
    });
});

describe('ItemUpdateProgress', function () {
    it('computes progress and updating state, guarding an unknown total', function () {
        $mid = new ItemUpdateProgress(3, 512, 1024);
        expect($mid->isUpdating())->toBeTrue()
            ->and($mid->progressFraction())->toBe(0.5);

        $idle = new ItemUpdateProgress(0, 0, 0);
        expect($idle->isUpdating())->toBeFalse()
            ->and($idle->progressFraction())->toBe(0.0);
    });
});

describe('UgcUpdateHandle', function () {
    it('treats the -1 sentinel as invalid', function () {
        expect((new UgcUpdateHandle(-1))->isValid())->toBeFalse();
        expect((new UgcUpdateHandle(4242))->isValid())->toBeTrue();
    });
});
