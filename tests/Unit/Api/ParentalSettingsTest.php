<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\ParentalSettings;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EParentalFeature;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeParentalSettingsFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
{
    return new class($overrides, $cdataValues) implements SteamFFIInterface
    {
        public array $calls = [];

        private int $cdataCallCount = 0;

        public function __construct(private array $overrides, private array $cdataValues) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];
            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamParentalSettings_v001' => 'mock_self_ptr',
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

describe('ParentalSettings', function () {
    describe('isParentalLockEnabled()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsParentalLockEnabled' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isParentalLockEnabled())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isParentalLockEnabled())->toBeFalse();
        });
    });

    describe('isParentalLockLocked()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsParentalLockLocked' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isParentalLockLocked())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isParentalLockLocked())->toBeFalse();
        });
    });

    describe('isAppBlocked()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsAppBlocked' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isAppBlocked(12345))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isAppBlocked(12345))->toBeFalse();
        });

        it('forwards appId to FFI', function () {
            $ffi = makeParentalSettingsFfi();
            (new ParentalSettings($ffi))->isAppBlocked(12345);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamParentalSettings_BIsAppBlocked'))[0] ?? null;
            expect($call['args'][1])->toBe(12345);
        });
    });

    describe('isAppInBlockList()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsAppInBlockList' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isAppInBlockList(12345))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isAppInBlockList(12345))->toBeFalse();
        });

        it('forwards appId to FFI', function () {
            $ffi = makeParentalSettingsFfi();
            (new ParentalSettings($ffi))->isAppInBlockList(99);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamParentalSettings_BIsAppInBlockList'))[0] ?? null;
            expect($call['args'][1])->toBe(99);
        });
    });

    describe('isFeatureBlocked()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsFeatureBlocked' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isFeatureBlocked(EParentalFeature::EFeatureCommunity))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isFeatureBlocked(EParentalFeature::EFeatureStore))->toBeFalse();
        });

        it('forwards the enum value to FFI', function () {
            $ffi = makeParentalSettingsFfi();
            (new ParentalSettings($ffi))->isFeatureBlocked(EParentalFeature::EFeatureCommunity);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamParentalSettings_BIsFeatureBlocked'))[0] ?? null;
            expect($call['args'][1])->toBe(EParentalFeature::EFeatureCommunity->value);
        });
    });

    describe('isFeatureInBlockList()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeParentalSettingsFfi(['SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList' => fn () => 1]);
            expect((new ParentalSettings($ffi))->isFeatureInBlockList(EParentalFeature::EFeatureCommunity))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeParentalSettingsFfi();
            expect((new ParentalSettings($ffi))->isFeatureInBlockList(EParentalFeature::EFeatureStore))->toBeFalse();
        });

        it('forwards the enum value to FFI', function () {
            $ffi = makeParentalSettingsFfi();
            (new ParentalSettings($ffi))->isFeatureInBlockList(EParentalFeature::EFeatureStore);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList'))[0] ?? null;
            expect($call['args'][1])->toBe(EParentalFeature::EFeatureStore->value);
        });
    });
});
