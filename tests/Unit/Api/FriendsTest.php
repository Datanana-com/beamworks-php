<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

function makeFriendsFfi(array $overrides = []): SteamFFIInterface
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
                'SteamAPI_SteamFriends_v018' => 'mock_self_ptr',
                'SteamAPI_ISteamFriends_GetPersonaName' => 'mock_persona_ptr',
                'SteamAPI_ISteamFriends_GetFriendPersonaName' => 'mock_friend_ptr',
                'SteamAPI_ISteamFriends_GetFriendCount' => 3,
                'SteamAPI_ISteamFriends_GetFriendByIndex' => 76561198000000001,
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
                'mock_persona_ptr' => 'TestPlayer',
                'mock_friend_ptr' => 'FriendName',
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

describe('Friends', function () {
    describe('getPersonaName()', function () {
        it('calls the correct flat function and returns a string', function () {
            $ffi = makeFriendsFfi();
            $friends = new Friends($ffi);

            $name = $friends->getPersonaName();

            expect($name)->toBe('TestPlayer');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamFriends_GetPersonaName'))[0] ?? null;
            expect($call)->not->toBeNull();
        });
    });

    describe('getFriendPersonaName()', function () {
        it('passes SteamId value correctly and returns a string', function () {
            $ffi = makeFriendsFfi();
            $friends = new Friends($ffi);
            $id = SteamId::fromInt(76561198000000002);

            $name = $friends->getFriendPersonaName($id);

            expect($name)->toBe('FriendName');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamFriends_GetFriendPersonaName'))[0] ?? null;
            expect($call['args'][1])->toBe(76561198000000002);
        });
    });

    describe('getFriendCount()', function () {
        it('returns int', function () {
            $ffi = makeFriendsFfi();
            $friends = new Friends($ffi);

            $count = $friends->getFriendCount();

            expect($count)->toBe(3);
        });

        it('passes custom flags to FFI', function () {
            $ffi = makeFriendsFfi();
            $friends = new Friends($ffi);

            $friends->getFriendCount(8);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamFriends_GetFriendCount'))[0] ?? null;
            expect($call['args'][1])->toBe(8);
        });
    });

    describe('getFriends()', function () {
        it('returns correct count of SteamId objects', function () {
            $ffi = makeFriendsFfi();
            $friends = new Friends($ffi);

            $list = $friends->getFriends();

            expect($list)->toHaveCount(3);
            foreach ($list as $friend) {
                expect($friend)->toBeInstanceOf(SteamId::class);
            }
        });

        it('returns empty array when count is 0', function () {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendCount' => fn () => 0]);
            $friends = new Friends($ffi);

            expect($friends->getFriends())->toBeEmpty();
        });
    });
});
