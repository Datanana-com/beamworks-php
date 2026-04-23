<?php

declare(strict_types=1);

/**
 * Contract tests: verify that the cdef loads and FFI calls round-trip
 * against the fake libsteam shim without a real Steam client.
 *
 * Prerequisites:
 *   1. Run bin/codegen   → generates generated/steam_api.cdef.h
 *   2. Run make -C tests/fixtures  → compiles fake shim
 *
 * Both prerequisites are checked at runtime; missing either skips the suite.
 */

use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;

beforeEach(function (): void {
    SteamFFI::reset();

    $cdefPath = dirname(__DIR__, 2).'/generated/steam_api.cdef.h';
    if (! file_exists($cdefPath)) {
        test()->markTestSkipped('generated/steam_api.cdef.h not found — run bin/codegen first');
    }

    $fixturesDir = dirname(__DIR__).'/Fixtures';
    $candidates = [
        $fixturesDir.'/libsteam_api_fake.so',
        $fixturesDir.'/libsteam_api_fake.dylib',
        $fixturesDir.'/steam_api_fake.dll',
    ];

    $libPath = null;
    foreach ($candidates as $candidate) {
        if (file_exists($candidate)) {
            $libPath = $candidate;
            break;
        }
    }

    if ($libPath === null) {
        test()->markTestSkipped('Fake shim not compiled — run: make -C tests/fixtures');
    }

    $this->ffi = SteamFFI::load($cdefPath, $libPath);
});

afterEach(function (): void {
    SteamFFI::reset();
});

describe('cdef loading', function (): void {
    it('loads the cdef without FFI errors', function (): void {
        expect($this->ffi)->toBeInstanceOf(SteamFFI::class);
    });
});

describe('User', function (): void {
    it('getSteamId() returns expected fake SteamID', function (): void {
        $user = new User($this->ffi);
        $id = $user->getSteamId();
        expect($id->value)->toBe(76561198000000001);
    });

    it('isLoggedOn() returns true', function (): void {
        $user = new User($this->ffi);
        expect($user->isLoggedOn())->toBeTrue();
    });

    it('getAuthTicketForWebApi() returns a non-zero handle', function (): void {
        $user = new User($this->ffi);
        $ticket = $user->getAuthTicketForWebApi('test');
        expect($ticket->handle)->toBeGreaterThan(0);
        expect($ticket->isValid())->toBeTrue();
    });
});

describe('Friends', function (): void {
    it('getPersonaName() returns "FakeUser"', function (): void {
        $friends = new Friends($this->ffi);
        expect($friends->getPersonaName())->toBe('FakeUser');
    });

    it('getFriendCount() returns 2', function (): void {
        $friends = new Friends($this->ffi);
        expect($friends->getFriendCount())->toBe(2);
    });

    it('getFriends() returns 2 SteamId objects', function (): void {
        $friends = new Friends($this->ffi);
        $list = $friends->getFriends();
        expect($list)->toHaveCount(2);
    });
});

describe('UserStats', function (): void {
    it('getStatInt() returns 42', function (): void {
        $stats = new UserStats($this->ffi);
        expect($stats->getStatInt('test_stat'))->toBe(42);
    });

    it('getStatFloat() returns ~3.14', function (): void {
        $stats = new UserStats($this->ffi);
        $val = $stats->getStatFloat('test_float');
        expect($val)->toBeFloat()->toBeGreaterThan(3.0)->toBeLessThan(4.0);
    });

    it('setAchievement() returns true', function (): void {
        $stats = new UserStats($this->ffi);
        expect($stats->setAchievement('ACH_WIN_ONE_GAME'))->toBeTrue();
    });

    it('getAchievement() returns true', function (): void {
        $stats = new UserStats($this->ffi);
        expect($stats->getAchievement('ACH_WIN_ONE_GAME'))->toBeTrue();
    });

    it('storeStats() returns true', function (): void {
        $stats = new UserStats($this->ffi);
        expect($stats->storeStats())->toBeTrue();
    });
});
