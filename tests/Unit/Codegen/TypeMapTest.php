<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Codegen\TypeMap;

describe('TypeMap::resolve()', function () {
    it('maps bool to uint8_t', function () {
        expect(TypeMap::resolve('bool'))->toBe('uint8_t');
    });

    it('maps CSteamID to uint64_t', function () {
        expect(TypeMap::resolve('CSteamID'))->toBe('uint64_t');
    });

    it('maps CGameID to uint64_t', function () {
        expect(TypeMap::resolve('CGameID'))->toBe('uint64_t');
    });

    it('maps uint64_steamid to uint64_t', function () {
        expect(TypeMap::resolve('uint64_steamid'))->toBe('uint64_t');
    });

    it('maps uint64_gameid to uint64_t', function () {
        expect(TypeMap::resolve('uint64_gameid'))->toBe('uint64_t');
    });

    it('maps ISteamUser pointer to void *', function () {
        expect(TypeMap::resolve('ISteamUser *'))->toBe('void *');
    });

    it('maps ISteamFriends pointer to void *', function () {
        expect(TypeMap::resolve('ISteamFriends *'))->toBe('void *');
    });

    it('maps C++ reference to pointer', function () {
        expect(TypeMap::resolve('const SteamIPAddress_t &'))->toBe('const SteamIPAddress_t *');
    });

    it('passes const char * unchanged', function () {
        expect(TypeMap::resolve('const char *'))->toBe('const char *');
    });

    it('passes uint32 unchanged', function () {
        expect(TypeMap::resolve('uint32'))->toBe('uint32');
    });

    it('passes array type unchanged', function () {
        expect(TypeMap::resolve('uint8 [16]'))->toBe('uint8 [16]');
    });

    it('does not partially match bool in boolean-like identifiers', function () {
        // "SteamBool" should not be mutated — word boundary match only
        expect(TypeMap::resolve('SteamBool'))->toBe('SteamBool');
    });
});

describe('TypeMap::isCppInterfacePointer()', function () {
    it('detects ISteam prefixed pointer types', function () {
        expect(TypeMap::isCppInterfacePointer('ISteamUser *'))->toBeTrue();
        expect(TypeMap::isCppInterfacePointer('ISteamFriends *'))->toBeTrue();
    });

    it('does not flag non-interface pointers', function () {
        expect(TypeMap::isCppInterfacePointer('const char *'))->toBeFalse();
        expect(TypeMap::isCppInterfacePointer('HSteamPipe *'))->toBeFalse();
        expect(TypeMap::isCppInterfacePointer('uint32 *'))->toBeFalse();
    });
});
