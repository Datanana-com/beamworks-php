<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Ugc;
use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Dto\ItemDownloadInfo;
use DatananaCom\BeamworksPhp\Dto\ItemState;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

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
