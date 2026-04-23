<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

function makeUserStatsFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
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
                'SteamAPI_SteamUserStats_v013' => 'mock_self_ptr',
                'SteamAPI_ISteamUserStats_GetStatInt32' => 1,
                'SteamAPI_ISteamUserStats_GetStatFloat' => 1,
                'SteamAPI_ISteamUserStats_GetAchievement' => 1,
                'SteamAPI_ISteamUserStats_SetAchievement' => 1,
                'SteamAPI_ISteamUserStats_ClearAchievement' => 1,
                'SteamAPI_ISteamUserStats_StoreStats' => 1,
                'SteamAPI_ISteamUserStats_RequestUserStats' => 9999,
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

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

describe('UserStats', function () {
    describe('getStatInt()', function () {
        it('returns int value when FFI succeeds', function () {
            $ffi = makeUserStatsFfi([], [42]);
            $stats = new UserStats($ffi);

            $result = $stats->getStatInt('total_wins');

            expect($result)->toBe(42);
        });

        it('returns null when FFI returns 0 (failure)', function () {
            $ffi = makeUserStatsFfi(['SteamAPI_ISteamUserStats_GetStatInt32' => fn () => 0]);
            $stats = new UserStats($ffi);

            expect($stats->getStatInt('unknown_stat'))->toBeNull();
        });
    });

    describe('getStatFloat()', function () {
        it('returns float value when FFI succeeds', function () {
            $ffi = makeUserStatsFfi([], [1.5]);
            $stats = new UserStats($ffi);

            $result = $stats->getStatFloat('accuracy');

            expect($result)->toBe(1.5);
        });

        it('returns null when FFI returns 0 (failure)', function () {
            $ffi = makeUserStatsFfi(['SteamAPI_ISteamUserStats_GetStatFloat' => fn () => 0]);
            $stats = new UserStats($ffi);

            expect($stats->getStatFloat('unknown_stat'))->toBeNull();
        });
    });

    describe('getAchievement()', function () {
        it('returns true when cdata is 1 and FFI succeeds', function () {
            $ffi = makeUserStatsFfi([], [1]);
            $stats = new UserStats($ffi);

            expect($stats->getAchievement('ACH_WIN'))->toBeTrue();
        });

        it('returns false when cdata is 0 and FFI succeeds', function () {
            $ffi = makeUserStatsFfi([], [0]);
            $stats = new UserStats($ffi);

            expect($stats->getAchievement('ACH_WIN'))->toBeFalse();
        });

        it('returns null when FFI returns 0 (unknown achievement)', function () {
            $ffi = makeUserStatsFfi(['SteamAPI_ISteamUserStats_GetAchievement' => fn () => 0]);
            $stats = new UserStats($ffi);

            expect($stats->getAchievement('UNKNOWN'))->toBeNull();
        });
    });

    describe('setAchievement()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeUserStatsFfi();
            $stats = new UserStats($ffi);

            expect($stats->setAchievement('ACH_WIN'))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeUserStatsFfi(['SteamAPI_ISteamUserStats_SetAchievement' => fn () => 0]);
            $stats = new UserStats($ffi);

            expect($stats->setAchievement('ACH_WIN'))->toBeFalse();
        });
    });

    describe('storeStats()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeUserStatsFfi();
            $stats = new UserStats($ffi);

            expect($stats->storeStats())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeUserStatsFfi(['SteamAPI_ISteamUserStats_StoreStats' => fn () => 0]);
            $stats = new UserStats($ffi);

            expect($stats->storeStats())->toBeFalse();
        });
    });

    describe('requestUserStats()', function () {
        it('returns a CallResultHandle with correct callId and callback ID', function () {
            $ffi = makeUserStatsFfi();
            $stats = new UserStats($ffi);

            $handle = $stats->requestUserStats(76561198000000001);

            expect($handle)->toBeInstanceOf(CallResultHandle::class)
                ->and($handle->callId)->toBe(9999)
                ->and($handle->expectedCallbackId)->toBe(1101);
        });
    });
});
