<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\RemotePlay;
use DatananaCom\BeamworksPhp\Dto\RemotePlayResolution;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ESteamDeviceFormFactor;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeRemotePlayFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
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
                'SteamAPI_SteamRemotePlay_v004' => 'mock_self_ptr',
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

describe('RemotePlay', function () {
    describe('getSessionCount()', function () {
        it('casts the uint32 return to int', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionCount' => fn () => 3]);
            expect((new RemotePlay($ffi))->getSessionCount())->toBe(3);
        });
    });

    describe('getSessionId()', function () {
        it('forwards the index arg and returns int', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionID' => fn ($self, int $i) => 100 + $i]);
            expect((new RemotePlay($ffi))->getSessionId(1))->toBe(101);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamRemotePlay_GetSessionID'))[0];
            expect($call['args'][1])->toBe(1);
        });
    });

    describe('getSessionIds()', function () {
        it('returns [] when count is zero', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionCount' => fn () => 0]);
            expect((new RemotePlay($ffi))->getSessionIds())->toBe([]);
        });

        it('collects ids for each index when count > 0', function () {
            $ffi = makeRemotePlayFfi([
                'SteamAPI_ISteamRemotePlay_GetSessionCount' => fn () => 2,
                'SteamAPI_ISteamRemotePlay_GetSessionID' => fn ($self, int $i) => 100 + $i,
            ]);
            expect((new RemotePlay($ffi))->getSessionIds())->toBe([100, 101]);
        });
    });

    describe('getSessionSteamId()', function () {
        it('wraps the uint64 return in a SteamId DTO', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionSteamID' => fn () => 76561198000000001]);
            $id = (new RemotePlay($ffi))->getSessionSteamId(100);
            expect($id)->toBeInstanceOf(SteamId::class)
                ->and($id->value)->toBe(76561198000000001);
        });
    });

    describe('getSessionClientName()', function () {
        it('passes the string through toString', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionClientName' => fn () => 'MyPhone']);
            expect((new RemotePlay($ffi))->getSessionClientName(100))->toBe('MyPhone');
        });
    });

    describe('getSessionClientFormFactor()', function () {
        it('decodes a known form factor int to the enum', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor' => fn () => 1]);
            expect((new RemotePlay($ffi))->getSessionClientFormFactor(100))->toBe(ESteamDeviceFormFactor::Phone);
        });

        it('throws SteamException for an unknown value', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor' => fn () => 99]);
            expect(fn () => (new RemotePlay($ffi))->getSessionClientFormFactor(100))
                ->toThrow(SteamException::class);
        });
    });

    describe('getSessionClientResolution()', function () {
        it('returns null when the call returns 0', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_BGetSessionClientResolution' => fn () => 0]);
            expect((new RemotePlay($ffi))->getSessionClientResolution(100))->toBeNull();
        });

        it('returns a RemotePlayResolution DTO from the cdata out-params on success', function () {
            // cdataValues[0] = x out-param, cdataValues[1] = y out-param
            $ffi = makeRemotePlayFfi(
                ['SteamAPI_ISteamRemotePlay_BGetSessionClientResolution' => fn () => 1],
                [1920, 1080],
            );
            $res = (new RemotePlay($ffi))->getSessionClientResolution(100);
            expect($res)->toBeInstanceOf(RemotePlayResolution::class)
                ->and($res->width)->toBe(1920)
                ->and($res->height)->toBe(1080);
        });
    });

    describe('isSessionRemotePlayTogether()', function () {
        it('maps non-zero to true', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_BSessionRemotePlayTogether' => fn () => 1]);
            expect((new RemotePlay($ffi))->isSessionRemotePlayTogether(100))->toBeTrue();
        });

        it('maps zero to false', function () {
            $ffi = makeRemotePlayFfi();
            expect((new RemotePlay($ffi))->isSessionRemotePlayTogether(100))->toBeFalse();
        });
    });

    describe('showRemotePlayTogetherUI()', function () {
        it('maps non-zero to true', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_ShowRemotePlayTogetherUI' => fn () => 1]);
            expect((new RemotePlay($ffi))->showRemotePlayTogetherUI())->toBeTrue();
        });

        it('maps zero to false', function () {
            $ffi = makeRemotePlayFfi();
            expect((new RemotePlay($ffi))->showRemotePlayTogetherUI())->toBeFalse();
        });
    });

    describe('sendRemotePlayTogetherInvite()', function () {
        it('forwards the SteamId value as the CSteamID arg', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite' => fn ($self, $id) => $id === 76561198000000001 ? 1 : 0]);
            expect((new RemotePlay($ffi))->sendRemotePlayTogetherInvite(new SteamId(76561198000000001)))->toBeTrue();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite'))[0];
            expect($call['args'][1])->toBe(76561198000000001);
        });

        it('maps zero to false', function () {
            $ffi = makeRemotePlayFfi();
            expect((new RemotePlay($ffi))->sendRemotePlayTogetherInvite(new SteamId(1)))->toBeFalse();
        });
    });

    describe('getSessionGuestId()', function () {
        it('returns the guest id as int and forwards the session id', function () {
            $ffi = makeRemotePlayFfi(['SteamAPI_ISteamRemotePlay_GetSessionGuestID' => fn () => 4242]);
            expect((new RemotePlay($ffi))->getSessionGuestId(100))->toBe(4242);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamRemotePlay_GetSessionGuestID'))[0];
            expect($call['args'][1])->toBe(100);
        });
    });
});
