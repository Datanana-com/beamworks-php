/*
 * Fake libsteam_api shim for contract tests.
 *
 * Exports all flat Steam functions needed by the PHP wrappers with deterministic
 * return values. No real Steam client required. Compile with:
 *
 *   make -C tests/fixtures
 */

#include <stdint.h>
#include <string.h>

/* Fake self pointer — a non-null sentinel */
static int _fake_self = 42;

/* ------------------------------------------------------------------ Lifecycle */

int SteamAPI_InitFlat(char *pOutErrMsg)
{
    if (pOutErrMsg) memset(pOutErrMsg, 0, 1024);
    return 0; /* k_ESteamAPIInitResult_OK */
}

void SteamAPI_Shutdown(void) {}

uint8_t SteamAPI_RestartAppIfNecessary(unsigned int unOwnAppID)
{
    (void)unOwnAppID;
    return 0;
}

void SteamAPI_ManualDispatch_Init(void) {}

unsigned int SteamAPI_GetHSteamPipe(void) { return 1; }

void SteamAPI_ManualDispatch_RunFrame(unsigned int hSteamPipe) { (void)hSteamPipe; }

uint8_t SteamAPI_ManualDispatch_GetNextCallback(unsigned int hSteamPipe, void *pCallbackMsg)
{
    (void)hSteamPipe;
    (void)pCallbackMsg;
    return 0;
}

void SteamAPI_ManualDispatch_FreeLastCallback(unsigned int hSteamPipe) { (void)hSteamPipe; }

uint8_t SteamAPI_ManualDispatch_GetAPICallResult(
    unsigned int hSteamPipe,
    uint64_t hSteamAPICall,
    void *pCallback,
    int cubCallback,
    int iCallbackExpected,
    uint8_t *pbFailed)
{
    (void)hSteamPipe;
    (void)hSteamAPICall;
    (void)pCallback;
    (void)cubCallback;
    (void)iCallbackExpected;
    (void)pbFailed;
    return 0;
}

/* ---------------------------------------------------------- ISteamUser */

void *SteamAPI_SteamUser_v023(void) { return &_fake_self; }

unsigned int SteamAPI_ISteamUser_GetHSteamUser(void *self)
{
    (void)self;
    return 1;
}

uint8_t SteamAPI_ISteamUser_BLoggedOn(void *self)
{
    (void)self;
    return 1;
}

uint64_t SteamAPI_ISteamUser_GetSteamID(void *self)
{
    (void)self;
    return 76561198000000001ULL;
}

uint32_t SteamAPI_ISteamUser_GetAuthTicketForWebApi(void *self, const char *pchIdentity)
{
    (void)self;
    (void)pchIdentity;
    return 42;
}

uint32_t SteamAPI_ISteamUser_GetAuthSessionTicket(void *self, void *pTicket, int cbMaxTicket, uint32_t *pcbTicket, const void *pIdentity)
{
    (void)self;
    (void)pIdentity;
    const char *blob = "AUTHTICKETBYTES";
    int n = (int)strlen(blob);
    if (n > cbMaxTicket) n = cbMaxTicket;
    if (pTicket && n > 0) memcpy(pTicket, blob, (size_t)n);
    if (pcbTicket) *pcbTicket = (uint32_t)n;
    return 1234U; /* HAuthTicket */
}

void SteamAPI_ISteamUser_CancelAuthTicket(void *self, uint32_t h) { (void)self; (void)h; }

/* ------------------------------------------------------- ISteamFriends */

void *SteamAPI_SteamFriends_v018(void) { return &_fake_self; }

const char *SteamAPI_ISteamFriends_GetPersonaName(void *self)
{
    (void)self;
    return "FakeUser";
}

const char *SteamAPI_ISteamFriends_GetFriendPersonaName(void *self, uint64_t steamIDFriend)
{
    (void)self;
    (void)steamIDFriend;
    return "FakeFriend";
}

int SteamAPI_ISteamFriends_GetFriendCount(void *self, int iFriendFlags)
{
    (void)self;
    (void)iFriendFlags;
    return 2;
}

uint64_t SteamAPI_ISteamFriends_GetFriendByIndex(void *self, int iFriend, int iFriendFlags)
{
    (void)self;
    (void)iFriendFlags;
    return 76561198000000002ULL + (uint64_t)iFriend;
}

/* --- Friends backfill: persona/relationship state, overlay, rich presence --- */

typedef struct FriendGameInfo_t {
    uint64_t m_gameID;
    uint32_t m_unGameIP;
    uint16_t m_usGamePort;
    uint16_t m_usQueryPort;
    uint64_t m_steamIDLobby;
} FriendGameInfo_t;

int SteamAPI_ISteamFriends_GetPersonaState(void *self) { (void)self; return 1; /* Online */ }
int SteamAPI_ISteamFriends_GetFriendRelationship(void *self, uint64_t id) { (void)self; (void)id; return 3; /* Friend */ }
int SteamAPI_ISteamFriends_GetFriendPersonaState(void *self, uint64_t id) { (void)self; (void)id; return 3; /* Away */ }

uint8_t SteamAPI_ISteamFriends_GetFriendGamePlayed(void *self, uint64_t id, FriendGameInfo_t *p)
{
    (void)self;
    if (id == 0 || !p) return 0; /* not in a game */
    p->m_gameID = 480ULL;
    p->m_unGameIP = 0x7F000001U; /* 127.0.0.1 */
    p->m_usGamePort = 27015;
    p->m_usQueryPort = 27016;
    p->m_steamIDLobby = 0x8000000000000001ULL; /* high bit -> wraparound int */
    return 1;
}

uint8_t SteamAPI_ISteamFriends_HasFriend(void *self, uint64_t id, int flags) { (void)self; (void)id; (void)flags; return 1; }
void SteamAPI_ISteamFriends_ActivateGameOverlay(void *self, const char *d) { (void)self; (void)d; }
void SteamAPI_ISteamFriends_ActivateGameOverlayToUser(void *self, const char *d, uint64_t id) { (void)self; (void)d; (void)id; }
void SteamAPI_ISteamFriends_ActivateGameOverlayToWebPage(void *self, const char *u, int mode) { (void)self; (void)u; (void)mode; }
uint8_t SteamAPI_ISteamFriends_RequestUserInformation(void *self, uint64_t id, uint8_t nameOnly) { (void)self; (void)id; (void)nameOnly; return 1; }
uint8_t SteamAPI_ISteamFriends_SetRichPresence(void *self, const char *k, const char *v) { (void)self; (void)k; (void)v; return 1; }
void SteamAPI_ISteamFriends_ClearRichPresence(void *self) { (void)self; }
const char *SteamAPI_ISteamFriends_GetFriendRichPresence(void *self, uint64_t id, const char *k) { (void)self; (void)id; (void)k; return "in-game"; }
uint8_t SteamAPI_ISteamFriends_InviteUserToGame(void *self, uint64_t id, const char *cs) { (void)self; (void)id; (void)cs; return 1; }

/* ----------------------------------------------------- ISteamUserStats */

void *SteamAPI_SteamUserStats_v013(void) { return &_fake_self; }

uint8_t SteamAPI_ISteamUserStats_GetStatInt32(void *self, const char *pchName, int32_t *pData)
{
    (void)self;
    (void)pchName;
    if (pData) *pData = 42;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_GetStatFloat(void *self, const char *pchName, float *pData)
{
    (void)self;
    (void)pchName;
    if (pData) *pData = 3.14f;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_SetAchievement(void *self, const char *pchName)
{
    (void)self;
    (void)pchName;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_ClearAchievement(void *self, const char *pchName)
{
    (void)self;
    (void)pchName;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_GetAchievement(void *self, const char *pchName, uint8_t *pbAchieved)
{
    (void)self;
    (void)pchName;
    if (pbAchieved) *pbAchieved = 1;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_StoreStats(void *self)
{
    (void)self;
    return 1;
}

uint64_t SteamAPI_ISteamUserStats_RequestUserStats(void *self, uint64_t steamIDUser)
{
    (void)self;
    (void)steamIDUser;
    return 1ULL;
}

/* ---------------------------------------------------------- ISteamApps */

uint8_t SteamAPI_ISteamApps_BIsSubscribed(void *self)
{
    (void)self;
    return 1;
}

uint8_t SteamAPI_ISteamApps_BIsAppInstalled(void *self, unsigned int appID)
{
    (void)self;
    (void)appID;
    return 1;
}

uint8_t SteamAPI_ISteamApps_BIsDlcInstalled(void *self, unsigned int appID)
{
    (void)self;
    (void)appID;
    return 1;
}

int SteamAPI_ISteamApps_GetAppBuildId(void *self)
{
    (void)self;
    return 123;
}

const char *SteamAPI_ISteamApps_GetCurrentGameLanguage(void *self)
{
    (void)self;
    return "english";
}

uint8_t SteamAPI_ISteamApps_GetCurrentBetaName(void *self, char *pchName, int cchNameBufferSize)
{
    (void)self;
    if (pchName && cchNameBufferSize > 0) {
        strncpy(pchName, "public", (size_t)cchNameBufferSize - 1);
        pchName[cchNameBufferSize - 1] = '\0';
    }
    return 1;
}

/* ---------------------------------------------------------- ISteamUtils */

unsigned int SteamAPI_ISteamUtils_GetAppID(void *self)
{
    (void)self;
    return 480;
}

unsigned int SteamAPI_ISteamUtils_GetServerRealTime(void *self)
{
    (void)self;
    return 1700000000U;
}

unsigned int SteamAPI_ISteamUtils_GetSecondsSinceAppActive(void *self)
{
    (void)self;
    return 3600;
}

uint8_t SteamAPI_ISteamUtils_IsOverlayEnabled(void *self)
{
    (void)self;
    return 1;
}

unsigned char SteamAPI_ISteamUtils_GetCurrentBatteryPower(void *self)
{
    (void)self;
    return 100;
}

const char *SteamAPI_ISteamUtils_GetIPCountry(void *self)
{
    (void)self;
    return "US";
}

const char *SteamAPI_ISteamUtils_GetSteamUILanguage(void *self)
{
    (void)self;
    return "english";
}

/* ------------------------------------------------- ISteamRemoteStorage

   Single-slot in-memory cloud file store. Enough to round-trip one file through
   FileWrite/FileRead (including embedded NUL bytes) for the contract suite. */

#define RS_MAX 4096
static char    _rs_name[256] = {0};
static char    _rs_data[RS_MAX];
static int32_t _rs_size = 0;
static int     _rs_has = 0;

uint8_t SteamAPI_ISteamRemoteStorage_FileWrite(void *self, const char *pchFile, const void *pvData, int32_t cubData)
{
    (void)self;
    if (!pchFile || cubData < 0 || cubData > RS_MAX) return 0;
    strncpy(_rs_name, pchFile, sizeof(_rs_name) - 1);
    _rs_name[sizeof(_rs_name) - 1] = '\0';
    if (cubData > 0) memcpy(_rs_data, pvData, (size_t)cubData);
    _rs_size = cubData;
    _rs_has = 1;
    return 1;
}

int32_t SteamAPI_ISteamRemoteStorage_FileRead(void *self, const char *pchFile, void *pvData, int32_t cubDataToRead)
{
    (void)self;
    if (!_rs_has || !pchFile || strcmp(pchFile, _rs_name) != 0) return 0;
    int32_t n = cubDataToRead < _rs_size ? cubDataToRead : _rs_size;
    if (n < 0) n = 0;
    if (n > 0) memcpy(pvData, _rs_data, (size_t)n);
    return n;
}

uint8_t SteamAPI_ISteamRemoteStorage_FileExists(void *self, const char *pchFile)
{
    (void)self;
    return (uint8_t)(_rs_has && pchFile && strcmp(pchFile, _rs_name) == 0);
}

uint8_t SteamAPI_ISteamRemoteStorage_FilePersisted(void *self, const char *pchFile)
{
    return SteamAPI_ISteamRemoteStorage_FileExists(self, pchFile);
}

uint8_t SteamAPI_ISteamRemoteStorage_FileDelete(void *self, const char *pchFile)
{
    (void)self;
    if (_rs_has && pchFile && strcmp(pchFile, _rs_name) == 0) {
        _rs_has = 0;
        _rs_size = 0;
        _rs_name[0] = '\0';
        return 1;
    }
    return 0;
}

uint8_t SteamAPI_ISteamRemoteStorage_FileForget(void *self, const char *pchFile)
{
    (void)self;
    (void)pchFile;
    return 1;
}

int32_t SteamAPI_ISteamRemoteStorage_GetFileSize(void *self, const char *pchFile)
{
    (void)self;
    return (_rs_has && pchFile && strcmp(pchFile, _rs_name) == 0) ? _rs_size : 0;
}

int64_t SteamAPI_ISteamRemoteStorage_GetFileTimestamp(void *self, const char *pchFile)
{
    (void)self;
    (void)pchFile;
    return 1700000000LL;
}

int32_t SteamAPI_ISteamRemoteStorage_GetFileCount(void *self)
{
    (void)self;
    return _rs_has ? 1 : 0;
}

const char *SteamAPI_ISteamRemoteStorage_GetFileNameAndSize(void *self, int iFile, int32_t *pnFileSizeInBytes)
{
    (void)self;
    if (_rs_has && iFile == 0) {
        if (pnFileSizeInBytes) *pnFileSizeInBytes = _rs_size;
        return _rs_name;
    }
    if (pnFileSizeInBytes) *pnFileSizeInBytes = 0;
    return "";
}

uint8_t SteamAPI_ISteamRemoteStorage_GetQuota(void *self, uint64_t *pnTotalBytes, uint64_t *puAvailableBytes)
{
    (void)self;
    if (pnTotalBytes) *pnTotalBytes = 1048576ULL;                                 /* 1 MiB */
    if (puAvailableBytes) *puAvailableBytes = 1048576ULL - (uint64_t)_rs_size;
    return 1;
}

uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForAccount(void *self) { (void)self; return 1; }
uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForApp(void *self)     { (void)self; return 1; }
void    SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp(void *self, uint8_t bEnabled) { (void)self; (void)bEnabled; }

/* ----------------------------------------------------- ISteamInventory

   Synchronous fake: results are always ready (status OK). The async-readiness
   path (waiting on SteamInventoryResultReady_t) is NOT modeled — no pump here.
   Fixed 2-item inventory; item 0 has a uint64 id with the high bit set to prove
   wraparound-int round-tripping, and flags 512 (Consumed). */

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

#define INV_HANDLE 7

uint8_t SteamAPI_ISteamInventory_GetAllItems(void *self, SteamInventoryResult_t *pResultHandle)
{
    (void)self;
    if (pResultHandle) *pResultHandle = INV_HANDLE;
    return 1;
}

uint8_t SteamAPI_ISteamInventory_GetItemsByID(void *self, SteamInventoryResult_t *pResultHandle, const SteamItemInstanceID_t *pInstanceIDs, uint32_t unCountInstanceIDs)
{
    (void)self;
    (void)pInstanceIDs;
    (void)unCountInstanceIDs;
    if (pResultHandle) *pResultHandle = INV_HANDLE;
    return 1;
}

EResult SteamAPI_ISteamInventory_GetResultStatus(void *self, SteamInventoryResult_t resultHandle)
{
    (void)self;
    return (resultHandle == INV_HANDLE) ? 1 : 22; /* 1 = OK, 22 = Pending */
}

uint8_t SteamAPI_ISteamInventory_GetResultItems(void *self, SteamInventoryResult_t resultHandle, SteamItemDetails_t *pOutItemsArray, uint32_t *punOutItemsArraySize)
{
    (void)self;
    if (resultHandle != INV_HANDLE || !punOutItemsArraySize) return 0; /* not ready */
    if (!pOutItemsArray) { *punOutItemsArraySize = 2; return 1; }       /* size query */

    uint32_t cap = *punOutItemsArraySize;
    if (cap >= 1) {
        pOutItemsArray[0].m_itemId = 0x8000000000000001ULL; /* high bit -> wraparound int */
        pOutItemsArray[0].m_iDefinition = 100;
        pOutItemsArray[0].m_unQuantity = 5;
        pOutItemsArray[0].m_unFlags = 512; /* k_ESteamItemConsumed */
    }
    if (cap >= 2) {
        pOutItemsArray[1].m_itemId = 42ULL;
        pOutItemsArray[1].m_iDefinition = 200;
        pOutItemsArray[1].m_unQuantity = 1;
        pOutItemsArray[1].m_unFlags = 0;
    }
    *punOutItemsArraySize = 2;
    return 1;
}

uint32_t SteamAPI_ISteamInventory_GetResultTimestamp(void *self, SteamInventoryResult_t resultHandle)
{
    (void)self;
    (void)resultHandle;
    return 1700000000U;
}

uint8_t SteamAPI_ISteamInventory_CheckResultSteamID(void *self, SteamInventoryResult_t resultHandle, uint64_t steamIDExpected)
{
    (void)self;
    (void)resultHandle;
    return (uint8_t)(steamIDExpected == 76561198000000001ULL);
}

void SteamAPI_ISteamInventory_DestroyResult(void *self, SteamInventoryResult_t resultHandle)
{
    (void)self;
    (void)resultHandle;
}

uint8_t SteamAPI_ISteamInventory_ConsumeItem(void *self, SteamInventoryResult_t *pResultHandle, SteamItemInstanceID_t itemConsume, uint32_t unQuantity)
{
    (void)self;
    (void)itemConsume;
    (void)unQuantity;
    if (pResultHandle) *pResultHandle = INV_HANDLE;
    return 1;
}

uint8_t SteamAPI_ISteamInventory_LoadItemDefinitions(void *self)
{
    (void)self;
    return 1;
}

uint8_t SteamAPI_ISteamInventory_GetItemDefinitionIDs(void *self, SteamItemDef_t *pItemDefIDs, uint32_t *punItemDefIDsArraySize)
{
    (void)self;
    if (!punItemDefIDsArraySize) return 0;
    if (!pItemDefIDs) { *punItemDefIDsArraySize = 2; return 1; } /* size query */

    uint32_t cap = *punItemDefIDsArraySize;
    if (cap >= 1) pItemDefIDs[0] = 100;
    if (cap >= 2) pItemDefIDs[1] = 200;
    *punItemDefIDsArraySize = 2;
    return 1;
}

uint8_t SteamAPI_ISteamInventory_GetItemDefinitionProperty(void *self, SteamItemDef_t iDefinition, const char *pchPropertyName, char *pchValueBuffer, uint32_t *punValueBufferSizeOut)
{
    (void)self;
    (void)iDefinition;
    (void)pchPropertyName;
    const char *val = "swordOfTruth";
    uint32_t need = (uint32_t)strlen(val) + 1; /* include NUL */
    if (!punValueBufferSizeOut) return 0;
    if (!pchValueBuffer) { *punValueBufferSizeOut = need; return 1; } /* size query */

    uint32_t cap = *punValueBufferSizeOut;
    uint32_t n = cap < need ? cap : need;
    if (n > 0) {
        memcpy(pchValueBuffer, val, n - 1);
        pchValueBuffer[n - 1] = '\0';
    }
    *punValueBufferSizeOut = need;
    return 1;
}

/* ------------------------------------------------------------ ISteamUGC (Workshop)

   Consumer-subset fake. Subscribed list has 2 ids (one high-bit uint64 to prove
   wraparound round-tripping); item state 13 = Subscribed|Installed|NeedsUpdate;
   install info uses a fixed folder; id 0 is treated as "not installed". The
   CallResult (Subscribe/Unsubscribe) live path is not modeled (no pump). */

typedef unsigned long long PublishedFileId_t;
typedef unsigned long long SteamAPICall_t;

SteamAPICall_t SteamAPI_ISteamUGC_SubscribeItem(void *self, PublishedFileId_t nPublishedFileID)
{
    (void)self;
    (void)nPublishedFileID;
    return 1ULL;
}

SteamAPICall_t SteamAPI_ISteamUGC_UnsubscribeItem(void *self, PublishedFileId_t nPublishedFileID)
{
    (void)self;
    (void)nPublishedFileID;
    return 1ULL;
}

uint32_t SteamAPI_ISteamUGC_GetNumSubscribedItems(void *self, uint8_t bIncludeLocallyDisabled)
{
    (void)self;
    (void)bIncludeLocallyDisabled;
    return 2;
}

uint32_t SteamAPI_ISteamUGC_GetSubscribedItems(void *self, PublishedFileId_t *pvec, uint32_t cMaxEntries, uint8_t bIncludeLocallyDisabled)
{
    (void)self;
    (void)bIncludeLocallyDisabled;
    if (!pvec) return 0;
    uint32_t n = cMaxEntries < 2 ? cMaxEntries : 2;
    if (n >= 1) pvec[0] = 0x8000000000000001ULL; /* high bit -> wraparound int */
    if (n >= 2) pvec[1] = 42ULL;
    return n;
}

uint32_t SteamAPI_ISteamUGC_GetNumDownloadedItems(void *self)
{
    (void)self;
    return 1;
}

uint32_t SteamAPI_ISteamUGC_GetDownloadedItems(void *self, PublishedFileId_t *pvec, uint32_t cMaxEntries)
{
    (void)self;
    if (!pvec || cMaxEntries < 1) return 0;
    pvec[0] = 0x8000000000000001ULL;
    return 1;
}

uint32_t SteamAPI_ISteamUGC_GetItemState(void *self, PublishedFileId_t nPublishedFileID)
{
    (void)self;
    (void)nPublishedFileID;
    return 13; /* Subscribed|Installed|NeedsUpdate (1|4|8) */
}

uint8_t SteamAPI_ISteamUGC_GetItemInstallInfo(void *self, PublishedFileId_t nPublishedFileID, uint64_t *punSizeOnDisk, char *pchFolder, uint32_t cchFolderSize, uint32_t *punTimeStamp)
{
    (void)self;
    if (nPublishedFileID == 0) return 0; /* not installed */
    if (punSizeOnDisk) *punSizeOnDisk = 0x8000000000000001ULL;
    if (pchFolder && cchFolderSize > 0) {
        const char *f = "C:/ws/12345";
        strncpy(pchFolder, f, cchFolderSize - 1);
        pchFolder[cchFolderSize - 1] = '\0';
    }
    if (punTimeStamp) *punTimeStamp = 1700000000U;
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetItemDownloadInfo(void *self, PublishedFileId_t nPublishedFileID, uint64_t *punBytesDownloaded, uint64_t *punBytesTotal)
{
    (void)self;
    (void)nPublishedFileID;
    if (punBytesDownloaded) *punBytesDownloaded = 512;
    if (punBytesTotal) *punBytesTotal = 1024;
    return 1;
}

uint8_t SteamAPI_ISteamUGC_DownloadItem(void *self, PublishedFileId_t nPublishedFileID, uint8_t bHighPriority)
{
    (void)self;
    (void)nPublishedFileID;
    (void)bHighPriority;
    return 1;
}

void SteamAPI_ISteamUGC_SuspendDownloads(void *self, uint8_t bSuspend)
{
    (void)self;
    (void)bSuspend;
}

/* ------------------------------------------------------------ ISteamUGC catalog query

   Second-pass read flow. Create*Query* hand out deterministic handles (one with
   the high bit set to prove uint64 -> wraparound-int round-tripping); the detail
   getter fills a SteamUGCDetails_t with representative scalar/string/bool/float
   values; statistic + tag getters cover uint64 out-params and char buffers. */

typedef unsigned long long UGCQueryHandle_t;
typedef unsigned long long UGCHandle_t;
typedef unsigned int AppId_t;
typedef unsigned int AccountID_t;

typedef struct SteamUGCDetails_t {
    PublishedFileId_t m_nPublishedFileId;
    int32_t m_eResult;
    int32_t m_eFileType;
    AppId_t m_nCreatorAppID;
    AppId_t m_nConsumerAppID;
    char m_rgchTitle[129];
    char m_rgchDescription[8000];
    uint64_t m_ulSteamIDOwner;
    uint32_t m_rtimeCreated;
    uint32_t m_rtimeUpdated;
    uint32_t m_rtimeAddedToUserList;
    int32_t m_eVisibility;
    uint8_t m_bBanned;
    uint8_t m_bAcceptedForUse;
    uint8_t m_bTagsTruncated;
    char m_rgchTags[1025];
    UGCHandle_t m_hFile;
    UGCHandle_t m_hPreviewFile;
    char m_pchFileName[260];
    int32_t m_nFileSize;
    int32_t m_nPreviewFileSize;
    char m_rgchURL[256];
    uint32_t m_unVotesUp;
    uint32_t m_unVotesDown;
    float m_flScore;
    uint32_t m_unNumChildren;
    uint64_t m_ulTotalFilesSize;
} SteamUGCDetails_t;

UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUserUGCRequest(void *self, AccountID_t unAccountID, int eListType, int eMatchingUGCType, int eSortOrder, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32_t unPage)
{
    (void)self; (void)unAccountID; (void)eListType; (void)eMatchingUGCType;
    (void)eSortOrder; (void)nCreatorAppID; (void)nConsumerAppID; (void)unPage;
    return 0xABULL;
}

UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage(void *self, int eQueryType, int eMatchingUGCType, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32_t unPage)
{
    (void)self; (void)eQueryType; (void)eMatchingUGCType;
    (void)nCreatorAppID; (void)nConsumerAppID; (void)unPage;
    return 0x8000000000000005ULL; /* high bit -> wraparound int */
}

UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUGCDetailsRequest(void *self, PublishedFileId_t *pvec, uint32_t n)
{
    (void)self;
    if (!pvec || n < 1) return 0;
    return pvec[0]; /* echo element 0 to prove array marshalling */
}

SteamAPICall_t SteamAPI_ISteamUGC_SendQueryUGCRequest(void *self, UGCQueryHandle_t handle)
{
    (void)self; (void)handle;
    return 55ULL;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCResult(void *self, UGCQueryHandle_t handle, uint32_t index, SteamUGCDetails_t *p)
{
    (void)self; (void)handle;
    if (index != 0 || !p) return 0;
    memset(p, 0, sizeof(*p));
    p->m_nPublishedFileId = 0x8000000000000001ULL;
    p->m_eResult = 1;
    p->m_eFileType = 0;
    p->m_nCreatorAppID = 480;
    p->m_nConsumerAppID = 480;
    strcpy(p->m_rgchTitle, "My Map");
    strcpy(p->m_rgchDescription, "A cool map");
    p->m_ulSteamIDOwner = 76561197960265728ULL;
    p->m_rtimeCreated = 1600000000U;
    p->m_rtimeUpdated = 1610000000U;
    p->m_eVisibility = 0;
    p->m_bBanned = 0;
    p->m_bAcceptedForUse = 1;
    p->m_bTagsTruncated = 0;
    strcpy(p->m_rgchTags, "coop,pvp");
    p->m_hFile = 123ULL;
    p->m_hPreviewFile = 456ULL;
    strcpy(p->m_pchFileName, "map.bsp");
    p->m_nFileSize = 2048;
    p->m_nPreviewFileSize = 512;
    strcpy(p->m_rgchURL, "http://item/url");
    p->m_unVotesUp = 10;
    p->m_unVotesDown = 2;
    p->m_flScore = 0.83f;
    p->m_unNumChildren = 0;
    p->m_ulTotalFilesSize = 4096ULL;
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCPreviewURL(void *self, UGCQueryHandle_t handle, uint32_t index, char *pchURL, uint32_t cch)
{
    (void)self; (void)handle; (void)index;
    if (!pchURL || cch == 0) return 0;
    strncpy(pchURL, "http://preview/1", cch - 1);
    pchURL[cch - 1] = '\0';
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCMetadata(void *self, UGCQueryHandle_t handle, uint32_t index, char *pch, uint32_t cch)
{
    (void)self; (void)handle; (void)index;
    if (!pch || cch == 0) return 0;
    strncpy(pch, "meta-blob", cch - 1);
    pch[cch - 1] = '\0';
    return 1;
}

uint32_t SteamAPI_ISteamUGC_GetQueryUGCNumTags(void *self, UGCQueryHandle_t handle, uint32_t index)
{
    (void)self; (void)handle; (void)index;
    return 2;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCTag(void *self, UGCQueryHandle_t handle, uint32_t index, uint32_t indexTag, char *pch, uint32_t cch)
{
    (void)self; (void)handle; (void)index;
    if (!pch || cch == 0) return 0;
    const char *v = indexTag == 0 ? "coop" : (indexTag == 1 ? "pvp" : 0);
    if (!v) return 0;
    strncpy(pch, v, cch - 1);
    pch[cch - 1] = '\0';
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCStatistic(void *self, UGCQueryHandle_t handle, uint32_t index, int eStatType, uint64_t *pStatValue)
{
    (void)self; (void)handle; (void)index; (void)eStatType;
    if (!pStatValue) return 0;
    *pStatValue = 0x8000000000000003ULL; /* high bit -> wraparound int */
    return 1;
}

uint8_t SteamAPI_ISteamUGC_SetSearchText(void *self, UGCQueryHandle_t handle, const char *p) { (void)self; (void)handle; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetMatchAnyTag(void *self, UGCQueryHandle_t handle, uint8_t b) { (void)self; (void)handle; (void)b; return 1; }
uint8_t SteamAPI_ISteamUGC_AddRequiredTag(void *self, UGCQueryHandle_t handle, const char *p) { (void)self; (void)handle; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_AddExcludedTag(void *self, UGCQueryHandle_t handle, const char *p) { (void)self; (void)handle; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_AddRequiredKeyValueTag(void *self, UGCQueryHandle_t handle, const char *k, const char *v) { (void)self; (void)handle; (void)k; (void)v; return 1; }
uint8_t SteamAPI_ISteamUGC_SetReturnLongDescription(void *self, UGCQueryHandle_t handle, uint8_t b) { (void)self; (void)handle; (void)b; return 1; }
uint8_t SteamAPI_ISteamUGC_SetReturnMetadata(void *self, UGCQueryHandle_t handle, uint8_t b) { (void)self; (void)handle; (void)b; return 1; }
uint8_t SteamAPI_ISteamUGC_SetReturnKeyValueTags(void *self, UGCQueryHandle_t handle, uint8_t b) { (void)self; (void)handle; (void)b; return 1; }
uint8_t SteamAPI_ISteamUGC_SetLanguage(void *self, UGCQueryHandle_t handle, const char *p) { (void)self; (void)handle; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetAllowCachedResponse(void *self, UGCQueryHandle_t handle, uint32_t s) { (void)self; (void)handle; (void)s; return 1; }
uint8_t SteamAPI_ISteamUGC_ReleaseQueryUGCRequest(void *self, UGCQueryHandle_t handle) { (void)self; (void)handle; return 1; }

/* ------------------------------------------------------------ ISteamUGC publishing

   Second-pass write flow. createItem/submitItemUpdate hand out call ids;
   startItemUpdate returns a high-bit handle (wraparound round-trip); setItemTags
   verifies the SteamParamStringArray_t marshalled correctly (count + both string
   contents); submitItemUpdate distinguishes a NULL vs non-NULL change note. */

typedef unsigned long long UGCUpdateHandle_t;

typedef struct SteamParamStringArray_t {
    const char **m_ppStrings;
    int32_t m_nNumStrings;
} SteamParamStringArray_t;

SteamAPICall_t SteamAPI_ISteamUGC_CreateItem(void *self, AppId_t nConsumerAppId, int eFileType)
{
    (void)self; (void)nConsumerAppId; (void)eFileType;
    return 88ULL;
}

UGCUpdateHandle_t SteamAPI_ISteamUGC_StartItemUpdate(void *self, AppId_t nConsumerAppId, PublishedFileId_t nPublishedFileID)
{
    (void)self; (void)nConsumerAppId; (void)nPublishedFileID;
    return 0x8000000000000002ULL; /* high bit -> wraparound int */
}

uint8_t SteamAPI_ISteamUGC_SetItemTitle(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemDescription(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemUpdateLanguage(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemMetadata(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemVisibility(void *self, UGCUpdateHandle_t h, int v) { (void)self; (void)h; (void)v; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemContent(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }
uint8_t SteamAPI_ISteamUGC_SetItemPreview(void *self, UGCUpdateHandle_t h, const char *p) { (void)self; (void)h; (void)p; return 1; }

uint8_t SteamAPI_ISteamUGC_SetItemTags(void *self, UGCUpdateHandle_t h, const SteamParamStringArray_t *pTags, uint8_t bAllowAdminTags)
{
    (void)self; (void)h; (void)bAllowAdminTags;
    if (!pTags || !pTags->m_ppStrings) return 0;
    if (pTags->m_nNumStrings == 2
        && strcmp(pTags->m_ppStrings[0], "coop") == 0
        && strcmp(pTags->m_ppStrings[1], "pvp") == 0)
        return 1;
    return 0;
}

uint8_t SteamAPI_ISteamUGC_AddItemKeyValueTag(void *self, UGCUpdateHandle_t h, const char *k, const char *v) { (void)self; (void)h; (void)k; (void)v; return 1; }
uint8_t SteamAPI_ISteamUGC_RemoveItemKeyValueTags(void *self, UGCUpdateHandle_t h, const char *k) { (void)self; (void)h; (void)k; return 1; }

SteamAPICall_t SteamAPI_ISteamUGC_SubmitItemUpdate(void *self, UGCUpdateHandle_t h, const char *pchChangeNote)
{
    (void)self; (void)h;
    return pchChangeNote == 0 ? 1ULL : 2ULL; /* prove null vs string marshalling */
}

int SteamAPI_ISteamUGC_GetItemUpdateProgress(void *self, UGCUpdateHandle_t h, uint64_t *punBytesProcessed, uint64_t *punBytesTotal)
{
    (void)self; (void)h;
    if (punBytesProcessed) *punBytesProcessed = 512ULL;
    if (punBytesTotal) *punBytesTotal = 2048ULL;
    return 3; /* EItemUpdateStatus UploadingContent */
}

/* ------------------------------------------------------------ ISteamUGC engagement

   Votes / favorites / dependencies. Each echoes a distinctive arg back as the
   SteamAPICall_t so the contract test can prove the right value reached C:
   vote echoes the bool, favorites echo the AppId_t, dependencies echo the parent
   id (proving parent-before-child arg order). */

SteamAPICall_t SteamAPI_ISteamUGC_SetUserItemVote(void *self, PublishedFileId_t id, uint8_t bVoteUp)
{
    (void)self; (void)id;
    return bVoteUp ? 100ULL : 200ULL; /* echo the vote bool */
}

SteamAPICall_t SteamAPI_ISteamUGC_GetUserItemVote(void *self, PublishedFileId_t id)
{
    (void)self; (void)id;
    return 55ULL;
}

SteamAPICall_t SteamAPI_ISteamUGC_AddItemToFavorites(void *self, AppId_t nAppId, PublishedFileId_t id)
{
    (void)self; (void)id;
    return (SteamAPICall_t) nAppId; /* echo the appId arg */
}

SteamAPICall_t SteamAPI_ISteamUGC_RemoveItemFromFavorites(void *self, AppId_t nAppId, PublishedFileId_t id)
{
    (void)self; (void)id;
    return (SteamAPICall_t) nAppId;
}

SteamAPICall_t SteamAPI_ISteamUGC_AddDependency(void *self, PublishedFileId_t parent, PublishedFileId_t child)
{
    (void)self; (void)child;
    return parent; /* echo parent -> proves arg order (parent before child) */
}

SteamAPICall_t SteamAPI_ISteamUGC_RemoveDependency(void *self, PublishedFileId_t parent, PublishedFileId_t child)
{
    (void)self; (void)child;
    return parent;
}

/* --- UGC query getters (key-value tags, children) + playtime tracking --- */

uint32_t SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags(void *self, UGCQueryHandle_t h, uint32_t index)
{
    (void)self; (void)h; (void)index;
    return 2;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCKeyValueTag(void *self, UGCQueryHandle_t h, uint32_t index, uint32_t kvIndex, char *pchKey, uint32_t ksz, char *pchValue, uint32_t vsz)
{
    (void)self; (void)h; (void)index;
    if (kvIndex != 0 || !pchKey || ksz == 0 || !pchValue || vsz == 0) return 0;
    strncpy(pchKey, "difficulty", ksz - 1);
    pchKey[ksz - 1] = '\0';
    strncpy(pchValue, "hard", vsz - 1);
    pchValue[vsz - 1] = '\0';
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetQueryFirstUGCKeyValueTag(void *self, UGCQueryHandle_t h, uint32_t index, const char *pchKey, char *pchValue, uint32_t vsz)
{
    (void)self; (void)h; (void)index;
    if (!pchKey || !pchValue || vsz == 0 || strcmp(pchKey, "difficulty") != 0) return 0;
    strncpy(pchValue, "hard", vsz - 1);
    pchValue[vsz - 1] = '\0';
    return 1;
}

uint8_t SteamAPI_ISteamUGC_GetQueryUGCChildren(void *self, UGCQueryHandle_t h, uint32_t index, PublishedFileId_t *pvec, uint32_t cMax)
{
    (void)self; (void)h; (void)index;
    if (!pvec) return 0;
    if (cMax >= 1) pvec[0] = 111ULL;
    if (cMax >= 2) pvec[1] = 222ULL;
    return 1;
}

SteamAPICall_t SteamAPI_ISteamUGC_StartPlaytimeTracking(void *self, PublishedFileId_t *pvec, uint32_t n) { (void)self; (void)pvec; (void)n; return 100ULL; }
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTracking(void *self, PublishedFileId_t *pvec, uint32_t n) { (void)self; (void)pvec; (void)n; return 200ULL; }
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTrackingForAllItems(void *self) { (void)self; return 300ULL; }

/* --------------------- New client-facing interfaces (Music, ParentalSettings,
   Screenshots, RemotePlay, Timeline, Input)

   Deterministic fakes for the contract suite. Accessor bodies live in the
   accessor-stub block below; only the ISteam* methods are defined here. */

typedef unsigned long long CSteamID;
typedef unsigned int ScreenshotHandle;
typedef unsigned int RemotePlaySessionID_t;
typedef int ESteamDeviceFormFactor;
typedef unsigned long long TimelineEventHandle_t;
typedef unsigned long long InputHandle_t;
typedef unsigned long long InputActionSetHandle_t;
typedef unsigned long long InputDigitalActionHandle_t;
typedef unsigned long long InputAnalogActionHandle_t;
typedef int ESteamInputType;
typedef struct { uint8_t bState; uint8_t bActive; } InputDigitalActionData_t;
typedef struct { int32_t eMode; float x; float y; uint8_t bActive; } InputAnalogActionData_t;

/* --- ISteamMusic --- */
uint8_t SteamAPI_ISteamMusic_BIsEnabled(void *self) { (void)self; return 1; }
uint8_t SteamAPI_ISteamMusic_BIsPlaying(void *self) { (void)self; return 1; }
int SteamAPI_ISteamMusic_GetPlaybackStatus(void *self) { (void)self; return 1; } /* AudioPlayback_Playing */
void SteamAPI_ISteamMusic_Play(void *self) { (void)self; }
void SteamAPI_ISteamMusic_Pause(void *self) { (void)self; }
void SteamAPI_ISteamMusic_PlayPrevious(void *self) { (void)self; }
void SteamAPI_ISteamMusic_PlayNext(void *self) { (void)self; }
void SteamAPI_ISteamMusic_SetVolume(void *self, float flVolume) { (void)self; (void)flVolume; }
float SteamAPI_ISteamMusic_GetVolume(void *self) { (void)self; return 0.5f; }

/* --- ISteamParentalSettings --- */
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockEnabled(void *self) { (void)self; return 1; }
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockLocked(void *self) { (void)self; return 0; }
uint8_t SteamAPI_ISteamParentalSettings_BIsAppBlocked(void *self, uint32_t nAppID) { (void)self; return nAppID == 12345 ? 1 : 0; }
uint8_t SteamAPI_ISteamParentalSettings_BIsAppInBlockList(void *self, uint32_t nAppID) { (void)self; return nAppID == 12345 ? 1 : 0; }
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureBlocked(void *self, int eFeature) { (void)self; return eFeature == 2 ? 1 : 0; }
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList(void *self, int eFeature) { (void)self; return eFeature == 2 ? 1 : 0; }

/* --- ISteamScreenshots --- */
ScreenshotHandle SteamAPI_ISteamScreenshots_WriteScreenshot(void *self, void *pubRGB, uint32_t cubRGB, int nWidth, int nHeight) { (void)self; (void)pubRGB; (void)cubRGB; (void)nWidth; (void)nHeight; return 7; }
ScreenshotHandle SteamAPI_ISteamScreenshots_AddScreenshotToLibrary(void *self, const char *pchFilename, const char *pchThumbnailFilename, int nWidth, int nHeight) { (void)self; (void)pchFilename; (void)pchThumbnailFilename; (void)nWidth; (void)nHeight; return 8; }
void SteamAPI_ISteamScreenshots_TriggerScreenshot(void *self) { (void)self; }
void SteamAPI_ISteamScreenshots_HookScreenshots(void *self, uint8_t bHook) { (void)self; (void)bHook; }
uint8_t SteamAPI_ISteamScreenshots_IsScreenshotsHooked(void *self) { (void)self; return 1; }
uint8_t SteamAPI_ISteamScreenshots_SetLocation(void *self, ScreenshotHandle hScreenshot, const char *pchLocation) { (void)self; (void)pchLocation; return hScreenshot == 7 ? 1 : 0; }
uint8_t SteamAPI_ISteamScreenshots_TagUser(void *self, ScreenshotHandle hScreenshot, CSteamID steamID) { (void)self; (void)hScreenshot; return steamID == 76561198000000001ULL ? 1 : 0; }
uint8_t SteamAPI_ISteamScreenshots_TagPublishedFile(void *self, ScreenshotHandle hScreenshot, PublishedFileId_t unPublishedFileID) { (void)self; (void)hScreenshot; (void)unPublishedFileID; return 1; }
ScreenshotHandle SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary(void *self, int eType, const char *pchFilename, const char *pchVRFilename) { (void)self; (void)eType; (void)pchFilename; (void)pchVRFilename; return 9; }

/* --- ISteamRemotePlay --- */
uint32_t SteamAPI_ISteamRemotePlay_GetSessionCount(void *self) { (void)self; return 2; }
RemotePlaySessionID_t SteamAPI_ISteamRemotePlay_GetSessionID(void *self, int iSessionIndex) { (void)self; return (RemotePlaySessionID_t)(100 + iSessionIndex); }
CSteamID SteamAPI_ISteamRemotePlay_GetSessionSteamID(void *self, RemotePlaySessionID_t unSessionID) { (void)self; (void)unSessionID; return 76561198000000001ULL; }
uint32_t SteamAPI_ISteamRemotePlay_GetSessionGuestID(void *self, RemotePlaySessionID_t unSessionID) { (void)self; (void)unSessionID; return 7777U; }
const char *SteamAPI_ISteamRemotePlay_GetSessionClientName(void *self, RemotePlaySessionID_t unSessionID) { (void)self; return (unSessionID == 100 || unSessionID == 101) ? "MyPhone" : NULL; }
ESteamDeviceFormFactor SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor(void *self, RemotePlaySessionID_t unSessionID) { (void)self; (void)unSessionID; return 1; } /* Phone */
uint8_t SteamAPI_ISteamRemotePlay_BGetSessionClientResolution(void *self, RemotePlaySessionID_t unSessionID, int *pnResolutionX, int *pnResolutionY) { (void)self; (void)unSessionID; if (pnResolutionX) *pnResolutionX = 1920; if (pnResolutionY) *pnResolutionY = 1080; return 1; }
uint8_t SteamAPI_ISteamRemotePlay_BSessionRemotePlayTogether(void *self, RemotePlaySessionID_t unSessionID) { (void)self; (void)unSessionID; return 1; }
uint8_t SteamAPI_ISteamRemotePlay_ShowRemotePlayTogetherUI(void *self) { (void)self; return 1; }
uint8_t SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite(void *self, CSteamID steamIDFriend) { (void)self; return steamIDFriend == 76561198000000001ULL ? 1 : 0; }

/* --- ISteamTimeline --- */
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unIconPriority, float flStartOffsetSeconds, int ePossibleClip) { (void)self; (void)pchTitle; (void)pchDescription; (void)pchIcon; (void)unIconPriority; (void)flStartOffsetSeconds; (void)ePossibleClip; return 0x8000000000000001ULL; }
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddRangeTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unIconPriority, float flStartOffsetSeconds, float flDuration, int ePossibleClip) { (void)self; (void)pchTitle; (void)pchDescription; (void)pchIcon; (void)unIconPriority; (void)flStartOffsetSeconds; (void)flDuration; (void)ePossibleClip; return 2; }
TimelineEventHandle_t SteamAPI_ISteamTimeline_StartRangeTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unPriority, float flStartOffsetSeconds, int ePossibleClip) { (void)self; (void)pchTitle; (void)pchDescription; (void)pchIcon; (void)unPriority; (void)flStartOffsetSeconds; (void)ePossibleClip; return 3; }
void SteamAPI_ISteamTimeline_SetTimelineGameMode(void *self, int eMode) { (void)self; (void)eMode; }
void SteamAPI_ISteamTimeline_SetTimelineTooltip(void *self, const char *pchDescription, float flTimeDelta) { (void)self; (void)pchDescription; (void)flTimeDelta; }
void SteamAPI_ISteamTimeline_ClearTimelineTooltip(void *self, float flTimeDelta) { (void)self; (void)flTimeDelta; }
void SteamAPI_ISteamTimeline_UpdateRangeTimelineEvent(void *self, TimelineEventHandle_t ulEvent, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unPriority, int ePossibleClip) { (void)self; (void)ulEvent; (void)pchTitle; (void)pchDescription; (void)pchIcon; (void)unPriority; (void)ePossibleClip; }
void SteamAPI_ISteamTimeline_EndRangeTimelineEvent(void *self, TimelineEventHandle_t ulEvent, float flEndOffsetSeconds) { (void)self; (void)ulEvent; (void)flEndOffsetSeconds; }
void SteamAPI_ISteamTimeline_RemoveTimelineEvent(void *self, TimelineEventHandle_t ulEvent) { (void)self; (void)ulEvent; }
void SteamAPI_ISteamTimeline_StartGamePhase(void *self) { (void)self; }
void SteamAPI_ISteamTimeline_EndGamePhase(void *self) { (void)self; }
void SteamAPI_ISteamTimeline_SetGamePhaseID(void *self, const char *pchPhaseID) { (void)self; (void)pchPhaseID; }
void SteamAPI_ISteamTimeline_AddGamePhaseTag(void *self, const char *pchTagName, const char *pchTagIcon, const char *pchTagGroup, uint32_t unPriority) { (void)self; (void)pchTagName; (void)pchTagIcon; (void)pchTagGroup; (void)unPriority; }
void SteamAPI_ISteamTimeline_SetGamePhaseAttribute(void *self, const char *pchAttributeGroup, const char *pchAttributeValue, uint32_t unPriority) { (void)self; (void)pchAttributeGroup; (void)pchAttributeValue; (void)unPriority; }
void SteamAPI_ISteamTimeline_OpenOverlayToGamePhase(void *self, const char *pchPhaseID) { (void)self; (void)pchPhaseID; }
void SteamAPI_ISteamTimeline_OpenOverlayToTimelineEvent(void *self, TimelineEventHandle_t ulEvent) { (void)self; (void)ulEvent; }
SteamAPICall_t SteamAPI_ISteamTimeline_DoesEventRecordingExist(void *self, TimelineEventHandle_t ulEvent) { (void)self; (void)ulEvent; return 61ULL; }
SteamAPICall_t SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist(void *self, const char *pchPhaseID) { (void)self; (void)pchPhaseID; return 62ULL; }

/* --- ISteamInput --- */
uint8_t SteamAPI_ISteamInput_Init(void *self, uint8_t bExplicitlyCallRunFrame) { (void)self; (void)bExplicitlyCallRunFrame; return 1; }
uint8_t SteamAPI_ISteamInput_Shutdown(void *self) { (void)self; return 1; }
void SteamAPI_ISteamInput_RunFrame(void *self, uint8_t bReservedValue) { (void)self; (void)bReservedValue; }
uint8_t SteamAPI_ISteamInput_SetInputActionManifestFilePath(void *self, const char *pchInputActionManifestAbsolutePath) { (void)self; (void)pchInputActionManifestAbsolutePath; return 1; }
uint8_t SteamAPI_ISteamInput_BNewDataAvailable(void *self) { (void)self; return 1; }
int SteamAPI_ISteamInput_GetConnectedControllers(void *self, InputHandle_t *handlesOut) { (void)self; if (handlesOut) { handlesOut[0] = 0x8000000000000001ULL; handlesOut[1] = 2ULL; } return 2; }
InputActionSetHandle_t SteamAPI_ISteamInput_GetActionSetHandle(void *self, const char *pszActionSetName) { (void)self; (void)pszActionSetName; return 1001ULL; }
void SteamAPI_ISteamInput_ActivateActionSet(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetHandle) { (void)self; (void)inputHandle; (void)actionSetHandle; }
InputActionSetHandle_t SteamAPI_ISteamInput_GetCurrentActionSet(void *self, InputHandle_t inputHandle) { (void)self; (void)inputHandle; return 1001ULL; }
void SteamAPI_ISteamInput_ActivateActionSetLayer(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle) { (void)self; (void)inputHandle; (void)actionSetLayerHandle; }
void SteamAPI_ISteamInput_DeactivateActionSetLayer(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle) { (void)self; (void)inputHandle; (void)actionSetLayerHandle; }
void SteamAPI_ISteamInput_DeactivateAllActionSetLayers(void *self, InputHandle_t inputHandle) { (void)self; (void)inputHandle; }
int SteamAPI_ISteamInput_GetActiveActionSetLayers(void *self, InputHandle_t inputHandle, InputActionSetHandle_t *handlesOut) { (void)self; (void)inputHandle; if (handlesOut) { handlesOut[0] = 501ULL; handlesOut[1] = 502ULL; } return 2; }
void SteamAPI_ISteamInput_StopAnalogActionMomentum(void *self, InputHandle_t inputHandle, InputAnalogActionHandle_t eAction) { (void)self; (void)inputHandle; (void)eAction; }
InputDigitalActionHandle_t SteamAPI_ISteamInput_GetDigitalActionHandle(void *self, const char *pszActionName) { (void)self; (void)pszActionName; return 2002ULL; }
InputDigitalActionData_t SteamAPI_ISteamInput_GetDigitalActionData(void *self, InputHandle_t inputHandle, InputDigitalActionHandle_t digitalActionHandle) { (void)self; (void)inputHandle; (void)digitalActionHandle; InputDigitalActionData_t d; d.bState = 1; d.bActive = 1; return d; }
InputAnalogActionHandle_t SteamAPI_ISteamInput_GetAnalogActionHandle(void *self, const char *pszActionName) { (void)self; (void)pszActionName; return 3003ULL; }
InputAnalogActionData_t SteamAPI_ISteamInput_GetAnalogActionData(void *self, InputHandle_t inputHandle, InputAnalogActionHandle_t analogActionHandle) { (void)self; (void)inputHandle; (void)analogActionHandle; InputAnalogActionData_t d; d.eMode = 1; d.x = 0.5f; d.y = -0.25f; d.bActive = 1; return d; }
void SteamAPI_ISteamInput_TriggerVibration(void *self, InputHandle_t inputHandle, unsigned short usLeftSpeed, unsigned short usRightSpeed) { (void)self; (void)inputHandle; (void)usLeftSpeed; (void)usRightSpeed; }
void SteamAPI_ISteamInput_SetLEDColor(void *self, InputHandle_t inputHandle, uint8_t nColorR, uint8_t nColorG, uint8_t nColorB, unsigned int nFlags) { (void)self; (void)inputHandle; (void)nColorR; (void)nColorG; (void)nColorB; (void)nFlags; }
ESteamInputType SteamAPI_ISteamInput_GetInputTypeForHandle(void *self, InputHandle_t inputHandle) { (void)self; (void)inputHandle; return 1; }
uint8_t SteamAPI_ISteamInput_ShowBindingPanel(void *self, InputHandle_t inputHandle) { (void)self; (void)inputHandle; return 1; }

/* ----------------------------------------------------------- Accessor stubs (all interfaces) */

void *SteamAPI_SteamUtils_v010(void)                              { return &_fake_self; }
void *SteamAPI_SteamGameServerUtils_v010(void)                    { return &_fake_self; }
void *SteamAPI_SteamMatchmaking_v009(void)                        { return &_fake_self; }
void *SteamAPI_SteamMatchmakingServers_v002(void)                 { return &_fake_self; }
void *SteamAPI_SteamParties_v002(void)                            { return &_fake_self; }
void *SteamAPI_SteamRemoteStorage_v016(void)                      { return &_fake_self; }
void *SteamAPI_SteamApps_v009(void)                               { return &_fake_self; }
void *SteamAPI_SteamNetworking_v006(void)                         { return &_fake_self; }
void *SteamAPI_SteamGameServerNetworking_v006(void)               { return &_fake_self; }
void *SteamAPI_SteamScreenshots_v003(void)                        { return &_fake_self; }
void *SteamAPI_SteamMusic_v001(void)                              { return &_fake_self; }
void *SteamAPI_SteamHTTP_v003(void)                               { return &_fake_self; }
void *SteamAPI_SteamGameServerHTTP_v003(void)                     { return &_fake_self; }
void *SteamAPI_SteamInput_v006(void)                              { return &_fake_self; }
void *SteamAPI_SteamController_v008(void)                         { return &_fake_self; }
void *SteamAPI_SteamUGC_v021(void)                                { return &_fake_self; }
void *SteamAPI_SteamGameServerUGC_v021(void)                      { return &_fake_self; }
void *SteamAPI_SteamHTMLSurface_v005(void)                        { return &_fake_self; }
void *SteamAPI_SteamInventory_v003(void)                          { return &_fake_self; }
void *SteamAPI_SteamGameServerInventory_v003(void)                { return &_fake_self; }
void *SteamAPI_SteamTimeline_v004(void)                           { return &_fake_self; }
void *SteamAPI_SteamVideo_v007(void)                              { return &_fake_self; }
void *SteamAPI_SteamParentalSettings_v001(void)                   { return &_fake_self; }
void *SteamAPI_SteamRemotePlay_v004(void)                         { return &_fake_self; }
void *SteamAPI_SteamNetworkingMessages_SteamAPI_v002(void)        { return &_fake_self; }
void *SteamAPI_SteamGameServerNetworkingMessages_SteamAPI_v002(void) { return &_fake_self; }
void *SteamAPI_SteamNetworkingSockets_SteamAPI_v012(void)         { return &_fake_self; }
void *SteamAPI_SteamGameServerNetworkingSockets_SteamAPI_v012(void) { return &_fake_self; }
void *SteamAPI_SteamNetworkingUtils_SteamAPI_v004(void)           { return &_fake_self; }
void *SteamAPI_SteamGameServer_v015(void)                         { return &_fake_self; }
void *SteamAPI_SteamGameServerStats_v001(void)                    { return &_fake_self; }
