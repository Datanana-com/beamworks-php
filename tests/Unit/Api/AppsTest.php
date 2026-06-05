<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Apps;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

function makeAppsFfi(array $overrides = []): SteamFFIInterface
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
                'SteamAPI_SteamApps_v009' => 'mock_self_ptr',
                'SteamAPI_ISteamApps_BIsSubscribed' => 1,
                'SteamAPI_ISteamApps_BIsAppInstalled' => 1,
                'SteamAPI_ISteamApps_BIsDlcInstalled' => 1,
                'SteamAPI_ISteamApps_GetAppBuildId' => 42,
                'SteamAPI_ISteamApps_GetCurrentGameLanguage' => 'english',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            return (object) ['cdata' => ''];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            if (is_object($cdata)) {
                return (string) $cdata->cdata;
            }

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

describe('Apps', function () {
    describe('isSubscribed()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->isSubscribed())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeAppsFfi(['SteamAPI_ISteamApps_BIsSubscribed' => fn () => 0]);
            $apps = new Apps($ffi);

            expect($apps->isSubscribed())->toBeFalse();
        });
    });

    describe('isAppInstalled()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->isAppInstalled(480))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeAppsFfi(['SteamAPI_ISteamApps_BIsAppInstalled' => fn () => 0]);
            $apps = new Apps($ffi);

            expect($apps->isAppInstalled(480))->toBeFalse();
        });

        it('passes appId to FFI', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            $apps->isAppInstalled(480);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamApps_BIsAppInstalled'))[0] ?? null;

            expect($call['args'][1])->toBe(480);
        });
    });

    describe('isDlcInstalled()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->isDlcInstalled(123))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeAppsFfi(['SteamAPI_ISteamApps_BIsDlcInstalled' => fn () => 0]);
            $apps = new Apps($ffi);

            expect($apps->isDlcInstalled(123))->toBeFalse();
        });

        it('passes appId to FFI', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            $apps->isDlcInstalled(123);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamApps_BIsDlcInstalled'))[0] ?? null;

            expect($call['args'][1])->toBe(123);
        });
    });

    describe('getAppBuildId()', function () {
        it('returns the build id as int', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->getAppBuildId())->toBe(42);
        });
    });

    describe('getCurrentGameLanguage()', function () {
        it('returns the language string', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->getCurrentGameLanguage())->toBe('english');
        });
    });

    describe('getCurrentBetaName()', function () {
        it('returns the beta name when FFI returns true', function () {
            $ffi = makeAppsFfi([
                'SteamAPI_ISteamApps_GetCurrentBetaName' => function ($self, $buffer, $size) {
                    $buffer->cdata = 'public_beta';

                    return 1;
                },
            ]);
            $apps = new Apps($ffi);

            expect($apps->getCurrentBetaName())->toBe('public_beta');
        });

        it('returns null when FFI returns false', function () {
            $ffi = makeAppsFfi();
            $apps = new Apps($ffi);

            expect($apps->getCurrentBetaName())->toBeNull();
        });

        it('passes the buffer size to FFI', function () {
            $ffi = makeAppsFfi([
                'SteamAPI_ISteamApps_GetCurrentBetaName' => fn ($self, $buffer, $size) => 1,
            ]);
            $apps = new Apps($ffi);

            $apps->getCurrentBetaName();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamApps_GetCurrentBetaName'))[0] ?? null;

            expect($call['args'][2])->toBe(256);
        });
    });
});
