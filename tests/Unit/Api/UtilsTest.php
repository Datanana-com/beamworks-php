<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Utils;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

function makeUtilsFfi(array $overrides = []): SteamFFIInterface
{
    return new class($overrides) implements SteamFFIInterface
    {
        public array $calls = [];

        public function __construct(private array $overrides) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];

            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamUtils_v010' => 'mock_self_ptr',
                'SteamAPI_ISteamUtils_GetAppID' => 480,
                'SteamAPI_ISteamUtils_GetServerRealTime' => 1700000000,
                'SteamAPI_ISteamUtils_GetSecondsSinceAppActive' => 120,
                'SteamAPI_ISteamUtils_IsOverlayEnabled' => 1,
                'SteamAPI_ISteamUtils_GetCurrentBatteryPower' => 255,
                'SteamAPI_ISteamUtils_GetIPCountry' => 'mock_country_ptr',
                'SteamAPI_ISteamUtils_GetSteamUILanguage' => 'mock_language_ptr',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            return (object) ['cdata' => 0];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return match ($cdata) {
                'mock_country_ptr' => 'US',
                'mock_language_ptr' => 'english',
                default => is_string($cdata) ? $cdata : '',
            };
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

describe('Utils', function () {
    describe('getAppId()', function () {
        it('returns the app id as int', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getAppId())->toBe(480);
        });
    });

    describe('getServerRealTime()', function () {
        it('returns the RTime32 epoch as int', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getServerRealTime())->toBe(1700000000);
        });
    });

    describe('getSecondsSinceAppActive()', function () {
        it('returns seconds as int', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getSecondsSinceAppActive())->toBe(120);
        });
    });

    describe('isOverlayEnabled()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->isOverlayEnabled())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeUtilsFfi(['SteamAPI_ISteamUtils_IsOverlayEnabled' => fn () => 0]);
            $utils = new Utils($ffi);

            expect($utils->isOverlayEnabled())->toBeFalse();
        });
    });

    describe('getCurrentBatteryPower()', function () {
        it('returns 255 (AC power sentinel) as int', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getCurrentBatteryPower())->toBe(255);
        });

        it('returns a battery percent when on battery', function () {
            $ffi = makeUtilsFfi(['SteamAPI_ISteamUtils_GetCurrentBatteryPower' => fn () => 73]);
            $utils = new Utils($ffi);

            expect($utils->getCurrentBatteryPower())->toBe(73);
        });
    });

    describe('getIpCountry()', function () {
        it('returns the country code string', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getIpCountry())->toBe('US');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamUtils_GetIPCountry'))[0] ?? null;
            expect($call)->not->toBeNull();
        });
    });

    describe('getSteamUiLanguage()', function () {
        it('returns the UI language string', function () {
            $ffi = makeUtilsFfi();
            $utils = new Utils($ffi);

            expect($utils->getSteamUiLanguage())->toBe('english');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamUtils_GetSteamUILanguage'))[0] ?? null;
            expect($call)->not->toBeNull();
        });
    });
});
