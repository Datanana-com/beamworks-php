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

use DatananaCom\BeamworksPhp\Api\Apps;
use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Api\Utils;
use DatananaCom\BeamworksPhp\Ffi\CdefPreprocessor;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;

/**
 * Minimal cdef string containing only the functions the fake shim exports.
 * Used to create the \FFI instance for round-trip tests — avoids Windows'
 * eager symbol resolution which would require exporting all 900+ methods.
 */
function contractCdef(): string
{
    return <<<'CDEF'
typedef unsigned int HSteamPipe;
typedef unsigned int HSteamUser;
typedef unsigned long long SteamAPICall_t;
typedef struct { int m_iCallback; uint8_t *m_pubParam; int m_cubParam; } CallbackMsg_t;

int SteamAPI_InitFlat(char *pOutErrMsg);
void SteamAPI_Shutdown(void);
uint8_t SteamAPI_RestartAppIfNecessary(unsigned int unOwnAppID);
unsigned int SteamAPI_GetHSteamPipe(void);
void SteamAPI_ManualDispatch_Init(void);
void SteamAPI_ManualDispatch_RunFrame(unsigned int hSteamPipe);
uint8_t SteamAPI_ManualDispatch_GetNextCallback(unsigned int hSteamPipe, void *pCallbackMsg);
void SteamAPI_ManualDispatch_FreeLastCallback(unsigned int hSteamPipe);
uint8_t SteamAPI_ManualDispatch_GetAPICallResult(unsigned int hSteamPipe, unsigned long long hSteamAPICall, void *pCallback, int cubCallback, int iCallbackExpected, uint8_t *pbFailed);

void *SteamAPI_SteamUser_v023(void);
unsigned int SteamAPI_ISteamUser_GetHSteamUser(void *self);
uint8_t SteamAPI_ISteamUser_BLoggedOn(void *self);
uint64_t SteamAPI_ISteamUser_GetSteamID(void *self);
uint32_t SteamAPI_ISteamUser_GetAuthTicketForWebApi(void *self, const char *pchIdentity);

void *SteamAPI_SteamFriends_v018(void);
const char *SteamAPI_ISteamFriends_GetPersonaName(void *self);
const char *SteamAPI_ISteamFriends_GetFriendPersonaName(void *self, uint64_t steamIDFriend);
int SteamAPI_ISteamFriends_GetFriendCount(void *self, int iFriendFlags);
uint64_t SteamAPI_ISteamFriends_GetFriendByIndex(void *self, int iFriend, int iFriendFlags);

void *SteamAPI_SteamUserStats_v013(void);
uint8_t SteamAPI_ISteamUserStats_GetStatInt32(void *self, const char *pchName, int32_t *pData);
uint8_t SteamAPI_ISteamUserStats_GetStatFloat(void *self, const char *pchName, float *pData);
uint8_t SteamAPI_ISteamUserStats_SetAchievement(void *self, const char *pchName);
uint8_t SteamAPI_ISteamUserStats_ClearAchievement(void *self, const char *pchName);
uint8_t SteamAPI_ISteamUserStats_GetAchievement(void *self, const char *pchName, uint8_t *pbAchieved);
uint8_t SteamAPI_ISteamUserStats_StoreStats(void *self);
uint64_t SteamAPI_ISteamUserStats_RequestUserStats(void *self, uint64_t steamIDUser);

void *SteamAPI_SteamApps_v009(void);
uint8_t SteamAPI_ISteamApps_BIsSubscribed(void *self);
uint8_t SteamAPI_ISteamApps_BIsAppInstalled(void *self, unsigned int appID);
uint8_t SteamAPI_ISteamApps_BIsDlcInstalled(void *self, unsigned int appID);
int SteamAPI_ISteamApps_GetAppBuildId(void *self);
const char *SteamAPI_ISteamApps_GetCurrentGameLanguage(void *self);
uint8_t SteamAPI_ISteamApps_GetCurrentBetaName(void *self, char *pchName, int cchNameBufferSize);

void *SteamAPI_SteamUtils_v010(void);
unsigned int SteamAPI_ISteamUtils_GetAppID(void *self);
unsigned int SteamAPI_ISteamUtils_GetServerRealTime(void *self);
unsigned int SteamAPI_ISteamUtils_GetSecondsSinceAppActive(void *self);
uint8_t SteamAPI_ISteamUtils_IsOverlayEnabled(void *self);
unsigned char SteamAPI_ISteamUtils_GetCurrentBatteryPower(void *self);
const char *SteamAPI_ISteamUtils_GetIPCountry(void *self);
const char *SteamAPI_ISteamUtils_GetSteamUILanguage(void *self);
CDEF;
}

beforeEach(function (): void {
    SteamFFI::reset();

    $fixturesDir = dirname(__DIR__).'/fixtures';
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

    $ffi = FFI::cdef(contractCdef(), $libPath);
    $this->ffi = SteamFFI::wrap($ffi);
});

afterEach(function (): void {
    SteamFFI::reset();
});

describe('cdef loading', function (): void {
    it('full generated cdef passes preprocessor validation', function (): void {
        $cdefPath = dirname(__DIR__, 2).'/generated/steam_api.cdef.h';
        if (! file_exists($cdefPath)) {
            test()->markTestSkipped('generated/steam_api.cdef.h not found — run bin/codegen first');
        }
        $preprocessor = new CdefPreprocessor;
        $cdef = $preprocessor->process((string) file_get_contents($cdefPath));
        $violations = $preprocessor->validate($cdef);
        expect($violations)->toBeEmpty('cdef contains C++ syntax: '.implode(', ', $violations));
    });

    it('wraps the fake shim FFI without errors', function (): void {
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

describe('Apps', function (): void {
    it('isSubscribed() returns true', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->isSubscribed())->toBeTrue();
    });

    it('isAppInstalled() returns true', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->isAppInstalled(480))->toBeTrue();
    });

    it('isDlcInstalled() returns true', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->isDlcInstalled(481))->toBeTrue();
    });

    it('getAppBuildId() returns 123', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->getAppBuildId())->toBe(123);
    });

    it('getCurrentGameLanguage() returns "english"', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->getCurrentGameLanguage())->toBe('english');
    });

    it('getCurrentBetaName() returns "public"', function (): void {
        $apps = new Apps($this->ffi);
        expect($apps->getCurrentBetaName())->toBe('public');
    });
});

describe('Utils', function (): void {
    it('getAppId() returns 480', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getAppId())->toBe(480);
    });

    it('getServerRealTime() returns 1700000000', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getServerRealTime())->toBe(1700000000);
    });

    it('getSecondsSinceAppActive() returns 3600', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getSecondsSinceAppActive())->toBe(3600);
    });

    it('isOverlayEnabled() returns true', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->isOverlayEnabled())->toBeTrue();
    });

    it('getCurrentBatteryPower() returns 100', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getCurrentBatteryPower())->toBe(100);
    });

    it('getIpCountry() returns "US"', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getIpCountry())->toBe('US');
    });

    it('getSteamUiLanguage() returns "english"', function (): void {
        $utils = new Utils($this->ffi);
        expect($utils->getSteamUiLanguage())->toBe('english');
    });
});
