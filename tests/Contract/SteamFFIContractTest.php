<?php

declare(strict_types=1);

/**
 * Contract tests: verify that the cdef loads and FFI calls round-trip
 * against the fake libsteam shim without a real Steam client.
 *
 * Prerequisites:
 *   1. Run bin/codegen   → generates generated/steam_api.cdef.h
 *   2. Run make -C tests/Fixtures  → compiles fake shim
 *
 * Both prerequisites are checked at runtime; missing either skips the suite.
 */

use DatananaCom\BeamworksPhp\Api\Apps;
use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Api\Inventory;
use DatananaCom\BeamworksPhp\Api\RemoteStorage;
use DatananaCom\BeamworksPhp\Api\Ugc;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Api\Utils;
use DatananaCom\BeamworksPhp\Ffi\CdefPreprocessor;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;
use DatananaCom\BeamworksPhp\Generated\EResult;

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

void *SteamAPI_SteamRemoteStorage_v016(void);
uint8_t SteamAPI_ISteamRemoteStorage_FileWrite(void *self, const char *pchFile, const void *pvData, int32_t cubData);
int32_t SteamAPI_ISteamRemoteStorage_FileRead(void *self, const char *pchFile, void *pvData, int32_t cubDataToRead);
uint8_t SteamAPI_ISteamRemoteStorage_FileExists(void *self, const char *pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FilePersisted(void *self, const char *pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FileDelete(void *self, const char *pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FileForget(void *self, const char *pchFile);
int32_t SteamAPI_ISteamRemoteStorage_GetFileSize(void *self, const char *pchFile);
int64_t SteamAPI_ISteamRemoteStorage_GetFileTimestamp(void *self, const char *pchFile);
int32_t SteamAPI_ISteamRemoteStorage_GetFileCount(void *self);
const char *SteamAPI_ISteamRemoteStorage_GetFileNameAndSize(void *self, int iFile, int32_t *pnFileSizeInBytes);
uint8_t SteamAPI_ISteamRemoteStorage_GetQuota(void *self, uint64_t *pnTotalBytes, uint64_t *puAvailableBytes);
uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForAccount(void *self);
uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForApp(void *self);
void SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp(void *self, uint8_t bEnabled);

typedef int EResult;
typedef int SteamInventoryResult_t;
typedef int SteamItemDef_t;
typedef unsigned long long SteamItemInstanceID_t;
typedef struct SteamItemDetails_t {
    SteamItemInstanceID_t m_itemId;
    SteamItemDef_t m_iDefinition;
    uint16_t m_unQuantity;
    uint16_t m_unFlags;
} SteamItemDetails_t;

void *SteamAPI_SteamInventory_v003(void);
uint8_t SteamAPI_ISteamInventory_GetAllItems(void *self, SteamInventoryResult_t *pResultHandle);
uint8_t SteamAPI_ISteamInventory_GetItemsByID(void *self, SteamInventoryResult_t *pResultHandle, const SteamItemInstanceID_t *pInstanceIDs, uint32_t unCountInstanceIDs);
EResult SteamAPI_ISteamInventory_GetResultStatus(void *self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_GetResultItems(void *self, SteamInventoryResult_t resultHandle, SteamItemDetails_t *pOutItemsArray, uint32_t *punOutItemsArraySize);
uint32_t SteamAPI_ISteamInventory_GetResultTimestamp(void *self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_CheckResultSteamID(void *self, SteamInventoryResult_t resultHandle, uint64_t steamIDExpected);
void SteamAPI_ISteamInventory_DestroyResult(void *self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_ConsumeItem(void *self, SteamInventoryResult_t *pResultHandle, SteamItemInstanceID_t itemConsume, uint32_t unQuantity);
uint8_t SteamAPI_ISteamInventory_LoadItemDefinitions(void *self);
uint8_t SteamAPI_ISteamInventory_GetItemDefinitionIDs(void *self, SteamItemDef_t *pItemDefIDs, uint32_t *punItemDefIDsArraySize);
uint8_t SteamAPI_ISteamInventory_GetItemDefinitionProperty(void *self, SteamItemDef_t iDefinition, const char *pchPropertyName, char *pchValueBuffer, uint32_t *punValueBufferSizeOut);

typedef unsigned long long PublishedFileId_t;

void *SteamAPI_SteamUGC_v021(void);
SteamAPICall_t SteamAPI_ISteamUGC_SubscribeItem(void *self, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_UnsubscribeItem(void *self, PublishedFileId_t nPublishedFileID);
uint32_t SteamAPI_ISteamUGC_GetNumSubscribedItems(void *self, uint8_t bIncludeLocallyDisabled);
uint32_t SteamAPI_ISteamUGC_GetSubscribedItems(void *self, PublishedFileId_t *pvec, uint32_t cMaxEntries, uint8_t bIncludeLocallyDisabled);
uint32_t SteamAPI_ISteamUGC_GetNumDownloadedItems(void *self);
uint32_t SteamAPI_ISteamUGC_GetDownloadedItems(void *self, PublishedFileId_t *pvec, uint32_t cMaxEntries);
uint32_t SteamAPI_ISteamUGC_GetItemState(void *self, PublishedFileId_t nPublishedFileID);
uint8_t SteamAPI_ISteamUGC_GetItemInstallInfo(void *self, PublishedFileId_t nPublishedFileID, uint64_t *punSizeOnDisk, char *pchFolder, uint32_t cchFolderSize, uint32_t *punTimeStamp);
uint8_t SteamAPI_ISteamUGC_GetItemDownloadInfo(void *self, PublishedFileId_t nPublishedFileID, uint64_t *punBytesDownloaded, uint64_t *punBytesTotal);
uint8_t SteamAPI_ISteamUGC_DownloadItem(void *self, PublishedFileId_t nPublishedFileID, uint8_t bHighPriority);
void SteamAPI_ISteamUGC_SuspendDownloads(void *self, uint8_t bSuspend);
CDEF;
}

beforeEach(function (): void {
    SteamFFI::reset();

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
        test()->markTestSkipped('Fake shim not compiled — run: make -C tests/Fixtures');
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

describe('RemoteStorage', function (): void {
    it('round-trips binary data (incl. embedded NUL bytes) through fileWrite/fileRead', function (): void {
        $rs = new RemoteStorage($this->ffi);

        // Two NUL bytes and a high byte — proves the marshalling is length-aware,
        // not NUL-terminated. A truncating read would return "save" and fail here.
        $payload = "save\0data\xff\x00end";
        $rs->fileDelete('save.dat'); // ensure a clean slot regardless of test order

        expect($rs->fileWrite('save.dat', $payload))->toBeTrue();
        expect($rs->fileExists('save.dat'))->toBeTrue();
        expect($rs->getFileSize('save.dat'))->toBe(strlen($payload));
        expect($rs->fileRead('save.dat'))->toBe($payload);

        $file = $rs->getFileNameAndSize(0);
        expect($file?->name)->toBe('save.dat');
        expect($file?->sizeInBytes)->toBe(strlen($payload));

        $quota = $rs->getQuota();
        expect($quota->totalBytes)->toBe(1048576);
        expect($quota->usedBytes())->toBe(strlen($payload));

        // Cleanup: delete and confirm the read now reports "missing".
        expect($rs->fileDelete('save.dat'))->toBeTrue();
        expect($rs->fileExists('save.dat'))->toBeFalse();
        expect($rs->fileRead('save.dat'))->toBeNull();
    });

    it('writes and reads back an empty file as ""', function (): void {
        $rs = new RemoteStorage($this->ffi);
        expect($rs->fileWrite('empty.dat', ''))->toBeTrue();
        expect($rs->fileRead('empty.dat'))->toBe('');
        $rs->fileDelete('empty.dat');
    });

    it('isCloudEnabledForApp() returns true', function (): void {
        $rs = new RemoteStorage($this->ffi);
        expect($rs->isCloudEnabledForApp())->toBeTrue();
    });

    it('getFileTimestamp() returns the fake timestamp', function (): void {
        $rs = new RemoteStorage($this->ffi);
        $rs->fileWrite('ts.dat', 'x');
        expect($rs->getFileTimestamp('ts.dat'))->toBe(1700000000);
        $rs->fileDelete('ts.dat');
    });

    it('round-trips the remaining cloud-file bindings against the shim', function (): void {
        $rs = new RemoteStorage($this->ffi);
        $rs->fileWrite('misc.dat', 'x');

        expect($rs->filePersisted('misc.dat'))->toBeTrue();
        expect($rs->getFileCount())->toBe(1);
        expect($rs->fileForget('misc.dat'))->toBeTrue();
        expect($rs->isCloudEnabledForAccount())->toBeTrue();

        // void return — exercise the binding and confirm it does not throw.
        $rs->setCloudEnabledForApp(false);

        $rs->fileDelete('misc.dat');
        expect($rs->getFileCount())->toBe(0);
    });
});

describe('Inventory', function (): void {
    it('getAllItems -> getResultItems round-trips all four fields of every item', function (): void {
        $inv = new Inventory($this->ffi);

        $handle = $inv->getAllItems();
        expect($handle?->isValid())->toBeTrue();
        expect($inv->getResultStatus($handle))->toBe(EResult::OK);

        $items = $inv->getResultItems($handle);
        expect($items)->toHaveCount(2);

        // Item 0: uint64 id with the high bit set must round-trip bit-exact as a
        // wraparound int (0x8000000000000001 == PHP_INT_MIN + 1), flags = Consumed.
        expect($items[0]->itemId)->toBe(PHP_INT_MIN + 1);
        expect($items[0]->definitionId)->toBe(100);
        expect($items[0]->quantity)->toBe(5);
        expect($items[0]->flags)->toBe(512);
        expect($items[0]->isConsumed())->toBeTrue();
        expect($items[0]->isRemoved())->toBeFalse();

        // Item 1: distinct values, no flags.
        expect($items[1]->itemId)->toBe(42);
        expect($items[1]->definitionId)->toBe(200);
        expect($items[1]->quantity)->toBe(1);
        expect($items[1]->flags)->toBe(0);
        expect($items[1]->isConsumed())->toBeFalse();

        expect($inv->getResultTimestamp($handle))->toBe(1700000000);
        expect($inv->checkResultSteamID($handle, 76561198000000001))->toBeTrue();
        expect($inv->checkResultSteamID($handle, 1))->toBeFalse();

        $inv->destroyResult($handle);
    });

    it('item definitions: load, enumerate ids, read a property', function (): void {
        $inv = new Inventory($this->ffi);

        expect($inv->loadItemDefinitions())->toBeTrue();
        expect($inv->getItemDefinitionIds())->toBe([100, 200]);
        expect($inv->getItemDefinitionProperty(100, 'name'))->toBe('swordOfTruth');
    });

    it('consumeItem returns a valid result handle', function (): void {
        $inv = new Inventory($this->ffi);
        $handle = $inv->consumeItem(42, 1);
        expect($handle?->isValid())->toBeTrue();
    });

    it('getItemsByID builds a uint64 id array (incl. a high-bit id) and returns a handle', function (): void {
        // Exercises the SteamItemInstanceID_t[] input-fill loop on real FFI;
        // PHP_INT_MIN + 1 is a wraparound uint64 with the high bit set.
        $inv = new Inventory($this->ffi);
        $handle = $inv->getItemsByID([42, PHP_INT_MIN + 1]);
        expect($handle?->isValid())->toBeTrue();
    });
});

describe('Ugc', function (): void {
    it('getSubscribedItems / getDownloadedItems round-trip a uint64 id array (incl. a high-bit id)', function (): void {
        $ugc = new Ugc($this->ffi);

        expect($ugc->getNumSubscribedItems())->toBe(2);
        // PublishedFileId_t[] decay + per-element wraparound (int) cast on real FFI.
        expect($ugc->getSubscribedItems())->toBe([PHP_INT_MIN + 1, 42]);
        expect($ugc->getDownloadedItems())->toBe([PHP_INT_MIN + 1]);
    });

    it('getItemState decodes the EItemState bitfield (13 = Subscribed|Installed|NeedsUpdate)', function (): void {
        $state = (new Ugc($this->ffi))->getItemState(12345);

        expect($state->isSubscribed())->toBeTrue();
        expect($state->isInstalled())->toBeTrue();
        expect($state->needsUpdate())->toBeTrue();
        expect($state->isDownloading())->toBeFalse();
        expect($state->isDownloadPending())->toBeFalse();
        expect($state->isDisabledLocally())->toBeFalse();
        expect($state->isLegacyItem())->toBeFalse();
    });

    it('getItemInstallInfo returns folder + uint64 size; null when not installed', function (): void {
        $ugc = new Ugc($this->ffi);

        $info = $ugc->getItemInstallInfo(12345);
        expect($info)->not->toBeNull();
        expect($info->sizeOnDisk)->toBe(PHP_INT_MIN + 1); // uint64 scalar wraparound round-trip
        expect($info->folder)->toBe('C:/ws/12345');        // char[] -> toString round-trip
        expect($info->timestamp)->toBe(1700000000);

        expect($ugc->getItemInstallInfo(0))->toBeNull();    // not-installed branch
    });

    it('getItemDownloadInfo returns progress, with derived helpers', function (): void {
        $dl = (new Ugc($this->ffi))->getItemDownloadInfo(12345);

        expect($dl?->bytesDownloaded)->toBe(512);
        expect($dl?->bytesTotal)->toBe(1024);
        expect($dl->progressFraction())->toBe(0.5);
        expect($dl->isComplete())->toBeFalse();
    });

    it('downloadItem returns true and suspendDownloads does not throw', function (): void {
        $ugc = new Ugc($this->ffi);
        expect($ugc->downloadItem(12345, true))->toBeTrue();
        $ugc->suspendDownloads(true);
        $ugc->suspendDownloads(false);
    });

    it('subscribeItem returns a CallResultHandle carrying the subscribe callback id', function (): void {
        $handle = (new Ugc($this->ffi))->subscribeItem(12345);
        expect($handle->expectedCallbackId)->toBe(1313);
    });

    it('unsubscribeItem returns a CallResultHandle carrying the unsubscribe callback id', function (): void {
        $handle = (new Ugc($this->ffi))->unsubscribeItem(12345);
        expect($handle->expectedCallbackId)->toBe(1315);
    });
});
