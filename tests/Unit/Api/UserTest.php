<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Dto\AuthTicketHandle;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

function makeUserFfi(array $overrides = []): SteamFFIInterface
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
                'SteamAPI_SteamUser_v023' => 'mock_self_ptr',
                'SteamAPI_ISteamUser_GetSteamID' => 76561198000000001,
                'SteamAPI_ISteamUser_BLoggedOn' => 1,
                'SteamAPI_ISteamUser_GetAuthTicketForWebApi' => 42,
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

describe('User', function () {
    describe('getSteamId()', function () {
        it('returns SteamId with correct int value', function () {
            $ffi = makeUserFfi();
            $user = new User($ffi);

            $id = $user->getSteamId();

            expect($id)->toBeInstanceOf(SteamId::class)
                ->and($id->value)->toBe(76561198000000001);
        });
    });

    describe('isLoggedOn()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeUserFfi();
            $user = new User($ffi);

            expect($user->isLoggedOn())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeUserFfi(['SteamAPI_ISteamUser_BLoggedOn' => fn () => 0]);
            $user = new User($ffi);

            expect($user->isLoggedOn())->toBeFalse();
        });
    });

    describe('getAuthTicketForWebApi()', function () {
        it('returns AuthTicketHandle with the handle value', function () {
            $ffi = makeUserFfi();
            $user = new User($ffi);

            $ticket = $user->getAuthTicketForWebApi('myservice');

            expect($ticket)->toBeInstanceOf(AuthTicketHandle::class)
                ->and($ticket->handle)->toBe(42)
                ->and($ticket->isValid())->toBeTrue();
        });

        it('passes identity string to FFI', function () {
            $ffi = makeUserFfi();
            $user = new User($ffi);

            $user->getAuthTicketForWebApi('my-service');

            $ticketCall = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamUser_GetAuthTicketForWebApi'))[0] ?? null;

            expect($ticketCall['args'][1])->toBe('my-service');
        });

        it('returns invalid handle when FFI returns 0', function () {
            $ffi = makeUserFfi(['SteamAPI_ISteamUser_GetAuthTicketForWebApi' => fn () => 0]);
            $user = new User($ffi);

            $ticket = $user->getAuthTicketForWebApi();

            expect($ticket->isValid())->toBeFalse();
        });
    });
});
