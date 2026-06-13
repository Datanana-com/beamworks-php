<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EFriendRelationship;
use DatananaCom\BeamworksPhp\Generated\EPersonaState;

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

    $friendsCall = fn (SteamFFIInterface $ffi, string $fn) => array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === $fn))[0] ?? null;

    describe('persona / relationship state', function () use ($friendsCall) {
        it('getPersonaState maps the int to EPersonaState', function () {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetPersonaState' => fn () => 1]);
            expect((new Friends($ffi))->getPersonaState())->toBe(EPersonaState::Online);
        });

        it('getFriendPersonaState maps the int to EPersonaState and forwards the id', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendPersonaState' => fn () => 3]);
            expect((new Friends($ffi))->getFriendPersonaState(SteamId::fromInt(77)))->toBe(EPersonaState::Away);
            expect($friendsCall($ffi, 'SteamAPI_ISteamFriends_GetFriendPersonaState')['args'][1])->toBe(77);
        });

        it('getPersonaState throws SteamException for an unknown value', function () {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetPersonaState' => fn () => 99]);
            expect(fn () => (new Friends($ffi))->getPersonaState())
                ->toThrow(SteamException::class, 'Unknown EPersonaState');
        });

        it('getFriendRelationship maps the int to EFriendRelationship and forwards the id', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendRelationship' => fn () => 3]);
            expect((new Friends($ffi))->getFriendRelationship(SteamId::fromInt(42)))->toBe(EFriendRelationship::Friend);
            expect($friendsCall($ffi, 'SteamAPI_ISteamFriends_GetFriendRelationship')['args'][1])->toBe(42);
        });

        it('getFriendRelationship throws SteamException for an unknown value', function () {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendRelationship' => fn () => 99]);
            expect(fn () => (new Friends($ffi))->getFriendRelationship(SteamId::fromInt(1)))
                ->toThrow(SteamException::class, 'Unknown EFriendRelationship');
        });

        it('getFriendGamePlayed returns null when the friend is not in a game', function () {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendGamePlayed' => fn () => 0]);
            expect((new Friends($ffi))->getFriendGamePlayed(SteamId::fromInt(1)))->toBeNull();
        });

        it('hasFriend maps non-zero to true and forwards id + flags', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_HasFriend' => fn () => 1]);
            expect((new Friends($ffi))->hasFriend(SteamId::fromInt(42), 8))->toBeTrue();
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_HasFriend');
            expect($call['args'][1])->toBe(42)->and($call['args'][2])->toBe(8);
        });

        it('hasFriend defaults to the immediate-friend flag', function () use ($friendsCall) {
            $ffi = makeFriendsFfi();
            (new Friends($ffi))->hasFriend(SteamId::fromInt(42));
            expect($friendsCall($ffi, 'SteamAPI_ISteamFriends_HasFriend')['args'][2])->toBe(Friends::FRIEND_FLAG_IMMEDIATE);
        });
    });

    describe('overlay activation', function () use ($friendsCall) {
        it('activateGameOverlay forwards the dialog name', function () use ($friendsCall) {
            $ffi = makeFriendsFfi();
            (new Friends($ffi))->activateGameOverlay('friends');
            expect($friendsCall($ffi, 'SteamAPI_ISteamFriends_ActivateGameOverlay')['args'][1])->toBe('friends');
        });

        it('activateGameOverlayToUser forwards dialog + id', function () use ($friendsCall) {
            $ffi = makeFriendsFfi();
            (new Friends($ffi))->activateGameOverlayToUser('steamid', SteamId::fromInt(99));
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_ActivateGameOverlayToUser');
            expect($call['args'][1])->toBe('steamid')->and($call['args'][2])->toBe(99);
        });

        it('activateGameOverlayToWebPage forwards url + the default mode value (0)', function () use ($friendsCall) {
            $ffi = makeFriendsFfi();
            (new Friends($ffi))->activateGameOverlayToWebPage('https://x.test');
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_ActivateGameOverlayToWebPage');
            expect($call['args'][1])->toBe('https://x.test')->and($call['args'][2])->toBe(0);
        });
    });

    describe('rich presence + invites', function () use ($friendsCall) {
        it('requestUserInformation maps non-zero to true and forwards the name-only flag', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_RequestUserInformation' => fn () => 1]);
            expect((new Friends($ffi))->requestUserInformation(SteamId::fromInt(5), true))->toBeTrue();
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_RequestUserInformation');
            expect($call['args'][1])->toBe(5)->and($call['args'][2])->toBe(1);
        });

        it('setRichPresence forwards key + value and maps non-zero to true', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_SetRichPresence' => fn () => 1]);
            expect((new Friends($ffi))->setRichPresence('status', 'In menu'))->toBeTrue();
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_SetRichPresence');
            expect($call['args'][1])->toBe('status')->and($call['args'][2])->toBe('In menu');
        });

        it('clearRichPresence calls the flat fn', function () use ($friendsCall) {
            $ffi = makeFriendsFfi();
            (new Friends($ffi))->clearRichPresence();
            expect($friendsCall($ffi, 'SteamAPI_ISteamFriends_ClearRichPresence'))->not->toBeNull();
        });

        it('getFriendRichPresence forwards id + key and returns the value string', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_GetFriendRichPresence' => fn () => 'connect-token']);
            expect((new Friends($ffi))->getFriendRichPresence(SteamId::fromInt(7), 'connect'))->toBe('connect-token');
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_GetFriendRichPresence');
            expect($call['args'][1])->toBe(7)->and($call['args'][2])->toBe('connect');
        });

        it('inviteUserToGame forwards id + connect string and maps non-zero to true', function () use ($friendsCall) {
            $ffi = makeFriendsFfi(['SteamAPI_ISteamFriends_InviteUserToGame' => fn () => 1]);
            expect((new Friends($ffi))->inviteUserToGame(SteamId::fromInt(8), '+connect 1.2.3.4'))->toBeTrue();
            $call = $friendsCall($ffi, 'SteamAPI_ISteamFriends_InviteUserToGame');
            expect($call['args'][1])->toBe(8)->and($call['args'][2])->toBe('+connect 1.2.3.4');
        });
    });
});
