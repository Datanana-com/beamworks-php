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
use DatananaCom\BeamworksPhp\Api\Input;
use DatananaCom\BeamworksPhp\Api\Inventory;
use DatananaCom\BeamworksPhp\Api\Music;
use DatananaCom\BeamworksPhp\Api\ParentalSettings;
use DatananaCom\BeamworksPhp\Api\RemotePlay;
use DatananaCom\BeamworksPhp\Api\RemoteStorage;
use DatananaCom\BeamworksPhp\Api\Screenshots;
use DatananaCom\BeamworksPhp\Api\Timeline;
use DatananaCom\BeamworksPhp\Api\Ugc;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Api\Utils;
use DatananaCom\BeamworksPhp\Dto\ScreenshotHandle;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Dto\UgcKeyValueTag;
use DatananaCom\BeamworksPhp\Dto\UgcQueryHandle;
use DatananaCom\BeamworksPhp\Dto\UgcUpdateHandle;
use DatananaCom\BeamworksPhp\Ffi\CdefPreprocessor;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;
use DatananaCom\BeamworksPhp\Generated\AudioPlayback_Status;
use DatananaCom\BeamworksPhp\Generated\EFriendRelationship;
use DatananaCom\BeamworksPhp\Generated\EItemStatistic;
use DatananaCom\BeamworksPhp\Generated\EParentalFeature;
use DatananaCom\BeamworksPhp\Generated\EPersonaState;
use DatananaCom\BeamworksPhp\Generated\ERemoteStoragePublishedFileVisibility;
use DatananaCom\BeamworksPhp\Generated\EResult;
use DatananaCom\BeamworksPhp\Generated\ESteamDeviceFormFactor;
use DatananaCom\BeamworksPhp\Generated\ESteamInputType;
use DatananaCom\BeamworksPhp\Generated\ETimelineEventClipPriority;
use DatananaCom\BeamworksPhp\Generated\ETimelineGameMode;
use DatananaCom\BeamworksPhp\Generated\EUGCMatchingUGCType;
use DatananaCom\BeamworksPhp\Generated\EUGCQuery;
use DatananaCom\BeamworksPhp\Generated\EWorkshopFileType;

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
uint32_t SteamAPI_ISteamUser_GetAuthSessionTicket(void *self, void *pTicket, int cbMaxTicket, uint32_t *pcbTicket, const void *pSteamNetworkingIdentity);
void SteamAPI_ISteamUser_CancelAuthTicket(void *self, uint32_t hAuthTicket);

void *SteamAPI_SteamFriends_v018(void);
const char *SteamAPI_ISteamFriends_GetPersonaName(void *self);
const char *SteamAPI_ISteamFriends_GetFriendPersonaName(void *self, uint64_t steamIDFriend);
int SteamAPI_ISteamFriends_GetFriendCount(void *self, int iFriendFlags);
uint64_t SteamAPI_ISteamFriends_GetFriendByIndex(void *self, int iFriend, int iFriendFlags);
typedef int EPersonaState;
typedef int EFriendRelationship;
typedef int EActivateGameOverlayToWebPageMode;
typedef struct FriendGameInfo_t {
    uint64_t m_gameID;
    uint32_t m_unGameIP;
    uint16_t m_usGamePort;
    uint16_t m_usQueryPort;
    uint64_t m_steamIDLobby;
} FriendGameInfo_t;
EPersonaState SteamAPI_ISteamFriends_GetPersonaState(void *self);
EFriendRelationship SteamAPI_ISteamFriends_GetFriendRelationship(void *self, uint64_t steamIDFriend);
EPersonaState SteamAPI_ISteamFriends_GetFriendPersonaState(void *self, uint64_t steamIDFriend);
uint8_t SteamAPI_ISteamFriends_GetFriendGamePlayed(void *self, uint64_t steamIDFriend, FriendGameInfo_t *pFriendGameInfo);
uint8_t SteamAPI_ISteamFriends_HasFriend(void *self, uint64_t steamIDFriend, int iFriendFlags);
void SteamAPI_ISteamFriends_ActivateGameOverlay(void *self, const char *pchDialog);
void SteamAPI_ISteamFriends_ActivateGameOverlayToUser(void *self, const char *pchDialog, uint64_t steamID);
void SteamAPI_ISteamFriends_ActivateGameOverlayToWebPage(void *self, const char *pchURL, EActivateGameOverlayToWebPageMode eMode);
uint8_t SteamAPI_ISteamFriends_RequestUserInformation(void *self, uint64_t steamIDUser, uint8_t bRequireNameOnly);
uint8_t SteamAPI_ISteamFriends_SetRichPresence(void *self, const char *pchKey, const char *pchValue);
void SteamAPI_ISteamFriends_ClearRichPresence(void *self);
const char *SteamAPI_ISteamFriends_GetFriendRichPresence(void *self, uint64_t steamIDFriend, const char *pchKey);
uint8_t SteamAPI_ISteamFriends_InviteUserToGame(void *self, uint64_t steamIDFriend, const char *pchConnectString);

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
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUserUGCRequest(void *self, AccountID_t unAccountID, int eListType, int eMatchingUGCType, int eSortOrder, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32_t unPage);
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage(void *self, int eQueryType, int eMatchingUGCType, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32_t unPage);
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUGCDetailsRequest(void *self, PublishedFileId_t *pvecPublishedFileID, uint32_t unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_SendQueryUGCRequest(void *self, UGCQueryHandle_t handle);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCResult(void *self, UGCQueryHandle_t handle, uint32_t index, SteamUGCDetails_t *pDetails);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCPreviewURL(void *self, UGCQueryHandle_t handle, uint32_t index, char *pchURL, uint32_t cchURLSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCMetadata(void *self, UGCQueryHandle_t handle, uint32_t index, char *pchMetadata, uint32_t cchMetadatasize);
uint32_t SteamAPI_ISteamUGC_GetQueryUGCNumTags(void *self, UGCQueryHandle_t handle, uint32_t index);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCTag(void *self, UGCQueryHandle_t handle, uint32_t index, uint32_t indexTag, char *pchValue, uint32_t cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCStatistic(void *self, UGCQueryHandle_t handle, uint32_t index, int eStatType, uint64_t *pStatValue);
uint8_t SteamAPI_ISteamUGC_SetSearchText(void *self, UGCQueryHandle_t handle, const char *pSearchText);
uint8_t SteamAPI_ISteamUGC_SetMatchAnyTag(void *self, UGCQueryHandle_t handle, uint8_t bMatchAnyTag);
uint8_t SteamAPI_ISteamUGC_AddRequiredTag(void *self, UGCQueryHandle_t handle, const char *pTagName);
uint8_t SteamAPI_ISteamUGC_AddExcludedTag(void *self, UGCQueryHandle_t handle, const char *pTagName);
uint8_t SteamAPI_ISteamUGC_AddRequiredKeyValueTag(void *self, UGCQueryHandle_t handle, const char *pKey, const char *pValue);
uint8_t SteamAPI_ISteamUGC_SetReturnLongDescription(void *self, UGCQueryHandle_t handle, uint8_t bReturnLongDescription);
uint8_t SteamAPI_ISteamUGC_SetReturnMetadata(void *self, UGCQueryHandle_t handle, uint8_t bReturnMetadata);
uint8_t SteamAPI_ISteamUGC_SetReturnKeyValueTags(void *self, UGCQueryHandle_t handle, uint8_t bReturnKeyValueTags);
uint8_t SteamAPI_ISteamUGC_SetLanguage(void *self, UGCQueryHandle_t handle, const char *pchLanguage);
uint8_t SteamAPI_ISteamUGC_SetAllowCachedResponse(void *self, UGCQueryHandle_t handle, uint32_t unMaxAgeSeconds);
uint8_t SteamAPI_ISteamUGC_ReleaseQueryUGCRequest(void *self, UGCQueryHandle_t handle);

typedef unsigned long long UGCUpdateHandle_t;
typedef int EWorkshopFileType;
typedef int ERemoteStoragePublishedFileVisibility;
typedef int EItemUpdateStatus;
typedef struct SteamParamStringArray_t {
    const char **m_ppStrings;
    int32_t m_nNumStrings;
} SteamParamStringArray_t;
SteamAPICall_t SteamAPI_ISteamUGC_CreateItem(void *self, AppId_t nConsumerAppId, EWorkshopFileType eFileType);
UGCUpdateHandle_t SteamAPI_ISteamUGC_StartItemUpdate(void *self, AppId_t nConsumerAppId, PublishedFileId_t nPublishedFileID);
uint8_t SteamAPI_ISteamUGC_SetItemTitle(void *self, UGCUpdateHandle_t handle, const char *pchTitle);
uint8_t SteamAPI_ISteamUGC_SetItemDescription(void *self, UGCUpdateHandle_t handle, const char *pchDescription);
uint8_t SteamAPI_ISteamUGC_SetItemUpdateLanguage(void *self, UGCUpdateHandle_t handle, const char *pchLanguage);
uint8_t SteamAPI_ISteamUGC_SetItemMetadata(void *self, UGCUpdateHandle_t handle, const char *pchMetaData);
uint8_t SteamAPI_ISteamUGC_SetItemVisibility(void *self, UGCUpdateHandle_t handle, ERemoteStoragePublishedFileVisibility eVisibility);
uint8_t SteamAPI_ISteamUGC_SetItemContent(void *self, UGCUpdateHandle_t handle, const char *pszContentFolder);
uint8_t SteamAPI_ISteamUGC_SetItemPreview(void *self, UGCUpdateHandle_t handle, const char *pszPreviewFile);
uint8_t SteamAPI_ISteamUGC_SetItemTags(void *self, UGCUpdateHandle_t updateHandle, const SteamParamStringArray_t *pTags, uint8_t bAllowAdminTags);
uint8_t SteamAPI_ISteamUGC_AddItemKeyValueTag(void *self, UGCUpdateHandle_t handle, const char *pchKey, const char *pchValue);
uint8_t SteamAPI_ISteamUGC_RemoveItemKeyValueTags(void *self, UGCUpdateHandle_t handle, const char *pchKey);
SteamAPICall_t SteamAPI_ISteamUGC_SubmitItemUpdate(void *self, UGCUpdateHandle_t handle, const char *pchChangeNote);
EItemUpdateStatus SteamAPI_ISteamUGC_GetItemUpdateProgress(void *self, UGCUpdateHandle_t handle, uint64_t *punBytesProcessed, uint64_t *punBytesTotal);
SteamAPICall_t SteamAPI_ISteamUGC_SetUserItemVote(void *self, PublishedFileId_t nPublishedFileID, uint8_t bVoteUp);
SteamAPICall_t SteamAPI_ISteamUGC_GetUserItemVote(void *self, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_AddItemToFavorites(void *self, AppId_t nAppId, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_RemoveItemFromFavorites(void *self, AppId_t nAppId, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_AddDependency(void *self, PublishedFileId_t nParentPublishedFileID, PublishedFileId_t nChildPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_RemoveDependency(void *self, PublishedFileId_t nParentPublishedFileID, PublishedFileId_t nChildPublishedFileID);
uint32_t SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags(void *self, UGCQueryHandle_t handle, uint32_t index);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCKeyValueTag(void *self, UGCQueryHandle_t handle, uint32_t index, uint32_t keyValueTagIndex, char *pchKey, uint32_t cchKeySize, char *pchValue, uint32_t cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryFirstUGCKeyValueTag(void *self, UGCQueryHandle_t handle, uint32_t index, const char *pchKey, char *pchValue, uint32_t cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCChildren(void *self, UGCQueryHandle_t handle, uint32_t index, PublishedFileId_t *pvecPublishedFileID, uint32_t cMaxEntries);
SteamAPICall_t SteamAPI_ISteamUGC_StartPlaytimeTracking(void *self, PublishedFileId_t *pvecPublishedFileID, uint32_t unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTracking(void *self, PublishedFileId_t *pvecPublishedFileID, uint32_t unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTrackingForAllItems(void *self);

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

void *SteamAPI_SteamMusic_v001(void);
uint8_t SteamAPI_ISteamMusic_BIsEnabled(void *self);
uint8_t SteamAPI_ISteamMusic_BIsPlaying(void *self);
int SteamAPI_ISteamMusic_GetPlaybackStatus(void *self);
void SteamAPI_ISteamMusic_Play(void *self);
void SteamAPI_ISteamMusic_Pause(void *self);
void SteamAPI_ISteamMusic_PlayPrevious(void *self);
void SteamAPI_ISteamMusic_PlayNext(void *self);
void SteamAPI_ISteamMusic_SetVolume(void *self, float flVolume);
float SteamAPI_ISteamMusic_GetVolume(void *self);

void *SteamAPI_SteamParentalSettings_v001(void);
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockEnabled(void *self);
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockLocked(void *self);
uint8_t SteamAPI_ISteamParentalSettings_BIsAppBlocked(void *self, uint32_t nAppID);
uint8_t SteamAPI_ISteamParentalSettings_BIsAppInBlockList(void *self, uint32_t nAppID);
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureBlocked(void *self, int eFeature);
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList(void *self, int eFeature);

void *SteamAPI_SteamScreenshots_v003(void);
ScreenshotHandle SteamAPI_ISteamScreenshots_WriteScreenshot(void *self, void *pubRGB, uint32_t cubRGB, int nWidth, int nHeight);
ScreenshotHandle SteamAPI_ISteamScreenshots_AddScreenshotToLibrary(void *self, const char *pchFilename, const char *pchThumbnailFilename, int nWidth, int nHeight);
void SteamAPI_ISteamScreenshots_TriggerScreenshot(void *self);
void SteamAPI_ISteamScreenshots_HookScreenshots(void *self, uint8_t bHook);
uint8_t SteamAPI_ISteamScreenshots_IsScreenshotsHooked(void *self);
uint8_t SteamAPI_ISteamScreenshots_SetLocation(void *self, ScreenshotHandle hScreenshot, const char *pchLocation);
uint8_t SteamAPI_ISteamScreenshots_TagUser(void *self, ScreenshotHandle hScreenshot, CSteamID steamID);
uint8_t SteamAPI_ISteamScreenshots_TagPublishedFile(void *self, ScreenshotHandle hScreenshot, PublishedFileId_t unPublishedFileID);
ScreenshotHandle SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary(void *self, int eType, const char *pchFilename, const char *pchVRFilename);

void *SteamAPI_SteamRemotePlay_v004(void);
uint32_t SteamAPI_ISteamRemotePlay_GetSessionCount(void *self);
RemotePlaySessionID_t SteamAPI_ISteamRemotePlay_GetSessionID(void *self, int iSessionIndex);
CSteamID SteamAPI_ISteamRemotePlay_GetSessionSteamID(void *self, RemotePlaySessionID_t unSessionID);
uint32_t SteamAPI_ISteamRemotePlay_GetSessionGuestID(void *self, RemotePlaySessionID_t unSessionID);
const char *SteamAPI_ISteamRemotePlay_GetSessionClientName(void *self, RemotePlaySessionID_t unSessionID);
ESteamDeviceFormFactor SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor(void *self, RemotePlaySessionID_t unSessionID);
uint8_t SteamAPI_ISteamRemotePlay_BGetSessionClientResolution(void *self, RemotePlaySessionID_t unSessionID, int *pnResolutionX, int *pnResolutionY);
uint8_t SteamAPI_ISteamRemotePlay_BSessionRemotePlayTogether(void *self, RemotePlaySessionID_t unSessionID);
uint8_t SteamAPI_ISteamRemotePlay_ShowRemotePlayTogetherUI(void *self);
uint8_t SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite(void *self, CSteamID steamIDFriend);

void *SteamAPI_SteamTimeline_v004(void);
void SteamAPI_ISteamTimeline_SetTimelineGameMode(void *self, int eMode);
void SteamAPI_ISteamTimeline_SetTimelineTooltip(void *self, const char *pchDescription, float flTimeDelta);
void SteamAPI_ISteamTimeline_ClearTimelineTooltip(void *self, float flTimeDelta);
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unIconPriority, float flStartOffsetSeconds, int ePossibleClip);
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddRangeTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unIconPriority, float flStartOffsetSeconds, float flDuration, int ePossibleClip);
TimelineEventHandle_t SteamAPI_ISteamTimeline_StartRangeTimelineEvent(void *self, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unPriority, float flStartOffsetSeconds, int ePossibleClip);
void SteamAPI_ISteamTimeline_UpdateRangeTimelineEvent(void *self, TimelineEventHandle_t ulEvent, const char *pchTitle, const char *pchDescription, const char *pchIcon, uint32_t unPriority, int ePossibleClip);
void SteamAPI_ISteamTimeline_EndRangeTimelineEvent(void *self, TimelineEventHandle_t ulEvent, float flEndOffsetSeconds);
void SteamAPI_ISteamTimeline_RemoveTimelineEvent(void *self, TimelineEventHandle_t ulEvent);
void SteamAPI_ISteamTimeline_StartGamePhase(void *self);
void SteamAPI_ISteamTimeline_EndGamePhase(void *self);
void SteamAPI_ISteamTimeline_SetGamePhaseID(void *self, const char *pchPhaseID);
void SteamAPI_ISteamTimeline_AddGamePhaseTag(void *self, const char *pchTagName, const char *pchTagIcon, const char *pchTagGroup, uint32_t unPriority);
void SteamAPI_ISteamTimeline_SetGamePhaseAttribute(void *self, const char *pchAttributeGroup, const char *pchAttributeValue, uint32_t unPriority);
void SteamAPI_ISteamTimeline_OpenOverlayToGamePhase(void *self, const char *pchPhaseID);
void SteamAPI_ISteamTimeline_OpenOverlayToTimelineEvent(void *self, TimelineEventHandle_t ulEvent);
SteamAPICall_t SteamAPI_ISteamTimeline_DoesEventRecordingExist(void *self, TimelineEventHandle_t ulEvent);
SteamAPICall_t SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist(void *self, const char *pchPhaseID);

void *SteamAPI_SteamInput_v006(void);
uint8_t SteamAPI_ISteamInput_Init(void *self, uint8_t bExplicitlyCallRunFrame);
uint8_t SteamAPI_ISteamInput_Shutdown(void *self);
void SteamAPI_ISteamInput_RunFrame(void *self, uint8_t bReservedValue);
uint8_t SteamAPI_ISteamInput_SetInputActionManifestFilePath(void *self, const char *pchInputActionManifestAbsolutePath);
uint8_t SteamAPI_ISteamInput_BNewDataAvailable(void *self);
int SteamAPI_ISteamInput_GetConnectedControllers(void *self, InputHandle_t *handlesOut);
InputActionSetHandle_t SteamAPI_ISteamInput_GetActionSetHandle(void *self, const char *pszActionSetName);
void SteamAPI_ISteamInput_ActivateActionSet(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetHandle);
InputActionSetHandle_t SteamAPI_ISteamInput_GetCurrentActionSet(void *self, InputHandle_t inputHandle);
void SteamAPI_ISteamInput_ActivateActionSetLayer(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamInput_DeactivateActionSetLayer(void *self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamInput_DeactivateAllActionSetLayers(void *self, InputHandle_t inputHandle);
int SteamAPI_ISteamInput_GetActiveActionSetLayers(void *self, InputHandle_t inputHandle, InputActionSetHandle_t *handlesOut);
void SteamAPI_ISteamInput_StopAnalogActionMomentum(void *self, InputHandle_t inputHandle, InputAnalogActionHandle_t eAction);
InputDigitalActionHandle_t SteamAPI_ISteamInput_GetDigitalActionHandle(void *self, const char *pszActionName);
InputDigitalActionData_t SteamAPI_ISteamInput_GetDigitalActionData(void *self, InputHandle_t inputHandle, InputDigitalActionHandle_t digitalActionHandle);
InputAnalogActionHandle_t SteamAPI_ISteamInput_GetAnalogActionHandle(void *self, const char *pszActionName);
InputAnalogActionData_t SteamAPI_ISteamInput_GetAnalogActionData(void *self, InputHandle_t inputHandle, InputAnalogActionHandle_t analogActionHandle);
void SteamAPI_ISteamInput_TriggerVibration(void *self, InputHandle_t inputHandle, unsigned short usLeftSpeed, unsigned short usRightSpeed);
void SteamAPI_ISteamInput_SetLEDColor(void *self, InputHandle_t inputHandle, uint8_t nColorR, uint8_t nColorG, uint8_t nColorB, unsigned int nFlags);
ESteamInputType SteamAPI_ISteamInput_GetInputTypeForHandle(void *self, InputHandle_t inputHandle);
uint8_t SteamAPI_ISteamInput_ShowBindingPanel(void *self, InputHandle_t inputHandle);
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

    it('getAuthSessionTicket() returns the handle and ticket bytes via the out-params', function (): void {
        $ticket = (new User($this->ffi))->getAuthSessionTicket();

        expect($ticket->handle)->toBe(1234)
            ->and($ticket->isValid())->toBeTrue()
            ->and($ticket->ticket)->toBe('AUTHTICKETBYTES'); // shim fills buffer + size out-param
    });

    it('cancelAuthTicket() does not throw', function (): void {
        (new User($this->ffi))->cancelAuthTicket(1234);
        expect(true)->toBeTrue();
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

describe('Friends backfill', function (): void {
    it('getPersonaState / getFriendPersonaState decode EPersonaState', function (): void {
        $f = new Friends($this->ffi);
        expect($f->getPersonaState())->toBe(EPersonaState::Online)                       // shim returns 1
            ->and($f->getFriendPersonaState(SteamId::fromInt(5)))->toBe(EPersonaState::Away); // 3
    });

    it('getFriendRelationship decodes EFriendRelationship', function (): void {
        expect((new Friends($this->ffi))->getFriendRelationship(SteamId::fromInt(5)))->toBe(EFriendRelationship::Friend);
    });

    it('getFriendGamePlayed fills a FriendGameInfo_t struct; null when not in a game', function (): void {
        $f = new Friends($this->ffi);

        $info = $f->getFriendGamePlayed(SteamId::fromInt(5));
        expect($info)->not->toBeNull();
        expect($info->gameId)->toBe(480)
            ->and($info->gameIp)->toBe(0x7F000001)
            ->and($info->gamePort)->toBe(27015)
            ->and($info->queryPort)->toBe(27016)
            ->and($info->lobbySteamId)->toBe(PHP_INT_MIN + 1); // high-bit uint64 wraparound

        expect($f->getFriendGamePlayed(SteamId::fromInt(0)))->toBeNull(); // id 0 -> not in a game
    });

    it('hasFriend, rich presence, invites and overlay calls round-trip', function (): void {
        $f = new Friends($this->ffi);

        expect($f->hasFriend(SteamId::fromInt(5)))->toBeTrue()
            ->and($f->setRichPresence('status', 'In menu'))->toBeTrue()
            ->and($f->getFriendRichPresence(SteamId::fromInt(5), 'status'))->toBe('in-game')
            ->and($f->requestUserInformation(SteamId::fromInt(5), true))->toBeTrue()
            ->and($f->inviteUserToGame(SteamId::fromInt(5), '+connect x'))->toBeTrue();

        $f->clearRichPresence();                 // void
        $f->activateGameOverlay('friends');      // void — must not throw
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

describe('Ugc catalog query', function (): void {
    it('createQueryAllUgcRequest round-trips a high-bit uint64 handle as a wraparound int', function (): void {
        $handle = (new Ugc($this->ffi))->createQueryAllUgcRequest(
            EUGCQuery::_RankedByVote,
            EUGCMatchingUGCType::_Items,
            480,
            480,
        );

        expect($handle->value)->toBe(PHP_INT_MIN + 5) // 0x8000000000000005
            ->and($handle->isValid())->toBeTrue();
    });

    it('createQueryUgcDetailsRequest marshals the id array (shim echoes element 0)', function (): void {
        $handle = (new Ugc($this->ffi))->createQueryUgcDetailsRequest([42, 99]);
        expect($handle->value)->toBe(42);
    });

    it('sendQueryUgcRequest carries the SteamUGCQueryCompleted callback id', function (): void {
        $handle = (new Ugc($this->ffi))->sendQueryUgcRequest(new UgcQueryHandle(7));
        expect($handle->expectedCallbackId)->toBe(3401);
    });

    it('getQueryUgcResult decodes a SteamUGCDetails_t (strings, uint64 wraparound, bools, float)', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcQueryHandle(7);

        $d = $ugc->getQueryUgcResult($h, 0);
        expect($d)->not->toBeNull();
        expect($d->publishedFileId)->toBe(PHP_INT_MIN + 1); // 0x8000000000000001 wraparound
        expect($d->result)->toBe(1);
        expect($d->fileType)->toBe(0);
        expect($d->creatorAppId)->toBe(480);
        expect($d->consumerAppId)->toBe(480);
        expect($d->title)->toBe('My Map');
        expect($d->description)->toBe('A cool map');
        expect($d->ownerSteamId)->toBe(76561197960265728);
        expect($d->timeCreated)->toBe(1600000000);
        expect($d->timeUpdated)->toBe(1610000000);
        expect($d->visibility)->toBe(0);
        expect($d->banned)->toBeFalse();
        expect($d->acceptedForUse)->toBeTrue();
        expect($d->tagsTruncated)->toBeFalse();
        expect($d->tags)->toBe('coop,pvp');
        expect($d->fileHandle)->toBe(123);
        expect($d->previewFileHandle)->toBe(456);
        expect($d->fileName)->toBe('map.bsp');
        expect($d->fileSize)->toBe(2048);
        expect($d->previewFileSize)->toBe(512);
        expect($d->url)->toBe('http://item/url'); // non-empty sentinel guards the field mapping
        expect($d->votesUp)->toBe(10);
        expect($d->votesDown)->toBe(2);
        expect(round($d->score, 2))->toBe(0.83);
        expect($d->numChildren)->toBe(0);
        expect($d->totalFilesSize)->toBe(4096);

        expect($ugc->getQueryUgcResult($h, 1))->toBeNull(); // out-of-range row
    });

    it('reads preview url, metadata, tag list and a uint64 statistic', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcQueryHandle(7);

        expect($ugc->getQueryUgcPreviewUrl($h, 0))->toBe('http://preview/1');
        expect($ugc->getQueryUgcMetadata($h, 0))->toBe('meta-blob');
        expect($ugc->getQueryUgcNumTags($h, 0))->toBe(2);
        expect($ugc->getQueryUgcTag($h, 0, 0))->toBe('coop');
        expect($ugc->getQueryUgcTag($h, 0, 1))->toBe('pvp');
        expect($ugc->getQueryUgcTag($h, 0, 9))->toBeNull();
        expect($ugc->getQueryUgcStatistic($h, 0, EItemStatistic::_NumSubscriptions))->toBe(PHP_INT_MIN + 3);
    });

    it('filter setters and release return true', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcQueryHandle(7);

        expect($ugc->setSearchText($h, 'maze'))->toBeTrue();
        expect($ugc->setMatchAnyTag($h, true))->toBeTrue();
        expect($ugc->addRequiredTag($h, 'coop'))->toBeTrue();
        expect($ugc->addExcludedTag($h, 'nsfw'))->toBeTrue();
        expect($ugc->addRequiredKeyValueTag($h, 'k', 'v'))->toBeTrue();
        expect($ugc->setReturnLongDescription($h, true))->toBeTrue();
        expect($ugc->setReturnMetadata($h, true))->toBeTrue();
        expect($ugc->setReturnKeyValueTags($h, true))->toBeTrue();
        expect($ugc->setLanguage($h, 'english'))->toBeTrue();
        expect($ugc->setAllowCachedResponse($h, 300))->toBeTrue();
        expect($ugc->releaseQueryUgcRequest($h))->toBeTrue();
    });
});

describe('Ugc item publishing', function (): void {
    it('createItem carries the CreateItemResult callback id', function (): void {
        $handle = (new Ugc($this->ffi))->createItem(480, EWorkshopFileType::Community);
        expect($handle->expectedCallbackId)->toBe(3403);
    });

    it('startItemUpdate round-trips a high-bit uint64 update handle as a wraparound int', function (): void {
        $handle = (new Ugc($this->ffi))->startItemUpdate(480, 12345);
        expect($handle->value)->toBe(PHP_INT_MIN + 2) // 0x8000000000000002
            ->and($handle->isValid())->toBeTrue();
    });

    it('setItemTags marshals a SteamParamStringArray_t (shim verifies count + both strings)', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcUpdateHandle(7);

        expect($ugc->setItemTags($h, ['coop', 'pvp']))->toBeTrue(); // exact match the shim checks
        expect($ugc->setItemTags($h, ['solo']))->toBeFalse();        // shim rejects anything else
        expect($ugc->setItemTags($h, []))->toBeFalse();              // empty list -> null m_ppStrings -> false
    });

    it('the string item setters round-trip true', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcUpdateHandle(7);

        expect($ugc->setItemTitle($h, 'My Map'))->toBeTrue();
        expect($ugc->setItemDescription($h, 'desc'))->toBeTrue();
        expect($ugc->setItemUpdateLanguage($h, 'english'))->toBeTrue();
        expect($ugc->setItemMetadata($h, 'meta'))->toBeTrue();
        expect($ugc->setItemVisibility($h, ERemoteStoragePublishedFileVisibility::Public))->toBeTrue();
        expect($ugc->setItemContent($h, '/tmp/content'))->toBeTrue();
        expect($ugc->setItemPreview($h, '/tmp/preview.png'))->toBeTrue();
        expect($ugc->addItemKeyValueTag($h, 'k', 'v'))->toBeTrue();
        expect($ugc->removeItemKeyValueTags($h, 'k'))->toBeTrue();
    });

    it('submitItemUpdate marshals a null vs non-null change note and carries the submit callback id', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcUpdateHandle(7);

        $noNote = $ugc->submitItemUpdate($h);
        expect($noNote->expectedCallbackId)->toBe(3404)
            ->and($noNote->callId)->toBe(1); // shim returns 1 when the change note is NULL

        $withNote = $ugc->submitItemUpdate($h, 'v1.0');
        expect($withNote->callId)->toBe(2); // shim returns 2 when a note string is passed
    });

    it('getItemUpdateProgress returns status + byte counters via two uint64 out-params', function (): void {
        $progress = (new Ugc($this->ffi))->getItemUpdateProgress(new UgcUpdateHandle(7));

        expect($progress->status)->toBe(3) // UploadingContent
            ->and($progress->bytesProcessed)->toBe(512)
            ->and($progress->bytesTotal)->toBe(2048)
            ->and($progress->progressFraction())->toBe(0.25)
            ->and($progress->isUpdating())->toBeTrue();
    });
});

describe('Ugc engagement', function (): void {
    it('setUserItemVote marshals the vote bool and carries SetUserItemVoteResult', function (): void {
        $ugc = new Ugc($this->ffi);

        $up = $ugc->setUserItemVote(12345, true);
        $down = $ugc->setUserItemVote(12345, false);

        expect($up->expectedCallbackId)->toBe(3408)
            ->and($up->callId)->toBe(100)    // shim returns 100 for voteUp=true
            ->and($down->callId)->toBe(200); // 200 for false
    });

    it('getUserItemVote carries GetUserItemVoteResult', function (): void {
        expect((new Ugc($this->ffi))->getUserItemVote(12345)->expectedCallbackId)->toBe(3409);
    });

    it('add/removeItemFromFavorites forward the appId arg and carry UserFavoriteItemsListChanged', function (): void {
        $ugc = new Ugc($this->ffi);

        $add = $ugc->addItemToFavorites(480, 12345);
        $rem = $ugc->removeItemFromFavorites(481, 12345);

        expect($add->expectedCallbackId)->toBe(3407)
            ->and($add->callId)->toBe(480)   // shim echoes the appId
            ->and($rem->expectedCallbackId)->toBe(3407)
            ->and($rem->callId)->toBe(481);
    });

    it('add/removeDependency pass parent before child and carry the dependency results', function (): void {
        $ugc = new Ugc($this->ffi);

        $add = $ugc->addDependency(10, 20);
        $rem = $ugc->removeDependency(11, 21);

        expect($add->expectedCallbackId)->toBe(3412)
            ->and($add->callId)->toBe(10)    // shim echoes parent -> arg order proof
            ->and($rem->expectedCallbackId)->toBe(3413)
            ->and($rem->callId)->toBe(11);
    });
});

describe('Ugc query getters + playtime', function (): void {
    it('reads key-value tags by index and by key', function (): void {
        $ugc = new Ugc($this->ffi);
        $h = new UgcQueryHandle(7);

        expect($ugc->getQueryUgcNumKeyValueTags($h, 0))->toBe(2);

        $kv = $ugc->getQueryUgcKeyValueTag($h, 0, 0);
        expect($kv)->toBeInstanceOf(UgcKeyValueTag::class)
            ->and($kv->key)->toBe('difficulty')
            ->and($kv->value)->toBe('hard');
        expect($ugc->getQueryUgcKeyValueTag($h, 0, 9))->toBeNull(); // out of range

        expect($ugc->getQueryFirstUgcKeyValueTag($h, 0, 'difficulty'))->toBe('hard');
        expect($ugc->getQueryFirstUgcKeyValueTag($h, 0, 'missing'))->toBeNull();
    });

    it('reads a result row\'s children ids', function (): void {
        $children = (new Ugc($this->ffi))->getQueryUgcChildren(new UgcQueryHandle(7), 0, 2);
        expect($children)->toBe([111, 222]);
    });

    it('playtime tracking calls carry their result callback ids', function (): void {
        $ugc = new Ugc($this->ffi);
        expect($ugc->startPlaytimeTracking([1, 2])->expectedCallbackId)->toBe(3410)
            ->and($ugc->stopPlaytimeTracking([1])->expectedCallbackId)->toBe(3411)
            ->and($ugc->stopPlaytimeTrackingForAllItems()->expectedCallbackId)->toBe(3411);
    });
});

describe('Music', function (): void {
    it('isEnabled() / isPlaying() return true', function (): void {
        $music = new Music($this->ffi);
        expect($music->isEnabled())->toBeTrue();
        expect($music->isPlaying())->toBeTrue();
    });

    it('getPlaybackStatus() decodes to AudioPlayback_Playing', function (): void {
        $music = new Music($this->ffi);
        expect($music->getPlaybackStatus())->toBe(AudioPlayback_Status::AudioPlayback_Playing);
    });

    it('getVolume() round-trips 0.5', function (): void {
        $music = new Music($this->ffi);
        expect($music->getVolume())->toBe(0.5);
    });

    it('the void transport controls do not throw', function (): void {
        $music = new Music($this->ffi);
        $music->play();
        $music->pause();
        $music->playPrevious();
        $music->playNext();
        $music->setVolume(0.75);
        expect(true)->toBeTrue();
    });
});

describe('ParentalSettings', function (): void {
    it('reports lock enabled but not locked', function (): void {
        $ps = new ParentalSettings($this->ffi);
        expect($ps->isParentalLockEnabled())->toBeTrue();
        expect($ps->isParentalLockLocked())->toBeFalse();
    });

    it('isAppBlocked()/isAppInBlockList() match the blocked app id', function (): void {
        $ps = new ParentalSettings($this->ffi);
        expect($ps->isAppBlocked(12345))->toBeTrue();
        expect($ps->isAppBlocked(1))->toBeFalse();
        expect($ps->isAppInBlockList(12345))->toBeTrue();
    });

    it('isFeatureBlocked() decodes the EParentalFeature enum arg', function (): void {
        $ps = new ParentalSettings($this->ffi);
        expect($ps->isFeatureBlocked(EParentalFeature::EFeatureCommunity))->toBeTrue();
        expect($ps->isFeatureBlocked(EParentalFeature::EFeatureStore))->toBeFalse();
        expect($ps->isFeatureInBlockList(EParentalFeature::EFeatureCommunity))->toBeTrue();
    });
});

describe('Screenshots', function (): void {
    it('writeScreenshot() returns a valid ScreenshotHandle', function (): void {
        $sc = new Screenshots($this->ffi);
        $handle = $sc->writeScreenshot('rgb-bytes', 16, 16);
        expect($handle->handle)->toBe(7);
        expect($handle->isValid())->toBeTrue();
    });

    it('addScreenshotToLibrary() returns handle 8', function (): void {
        $sc = new Screenshots($this->ffi);
        expect($sc->addScreenshotToLibrary('a.png', 't.png', 16, 16)->handle)->toBe(8);
    });

    it('addVRScreenshotToLibrary() returns handle 9', function (): void {
        $sc = new Screenshots($this->ffi);
        expect($sc->addVRScreenshotToLibrary(0, 'a.png', 'vr.png')->handle)->toBe(9);
    });

    it('isScreenshotsHooked() returns true', function (): void {
        $sc = new Screenshots($this->ffi);
        expect($sc->isScreenshotsHooked())->toBeTrue();
    });

    it('setLocation()/tagUser()/tagPublishedFile() round-trip the handle + args', function (): void {
        $sc = new Screenshots($this->ffi);
        $handle = new ScreenshotHandle(7);
        expect($sc->setLocation($handle, 'level1'))->toBeTrue();
        expect($sc->tagUser($handle, new SteamId(76561198000000001)))->toBeTrue();
        expect($sc->tagPublishedFile($handle, 999))->toBeTrue();
    });

    it('triggerScreenshot()/hookScreenshots() do not throw', function (): void {
        $sc = new Screenshots($this->ffi);
        $sc->triggerScreenshot();
        $sc->hookScreenshots(true);
        expect(true)->toBeTrue();
    });
});

describe('RemotePlay', function (): void {
    it('getSessionCount()/getSessionId()/getSessionIds() round-trip', function (): void {
        $rp = new RemotePlay($this->ffi);
        expect($rp->getSessionCount())->toBe(2);
        expect($rp->getSessionId(0))->toBe(100);
        expect($rp->getSessionIds())->toBe([100, 101]);
    });

    it('getSessionSteamId() returns the session player SteamId', function (): void {
        $rp = new RemotePlay($this->ffi);
        expect($rp->getSessionSteamId(100)->value)->toBe(76561198000000001);
    });

    it('getSessionClientName() returns the device name, or "" for an invalid session', function (): void {
        $rp = new RemotePlay($this->ffi);
        expect($rp->getSessionClientName(100))->toBe('MyPhone');
        // Steam hands back a NULL char* for an unknown session; the wrapper must
        // not feed that to FFI::string() (a NULL-deref fatal) — it returns ''.
        expect($rp->getSessionClientName(999))->toBe('');
    });

    it('getSessionClientFormFactor() decodes to ESteamDeviceFormFactor::Phone', function (): void {
        $rp = new RemotePlay($this->ffi);
        expect($rp->getSessionClientFormFactor(100))->toBe(ESteamDeviceFormFactor::Phone);
    });

    it('getSessionClientResolution() returns 1920x1080 via two out-params', function (): void {
        $rp = new RemotePlay($this->ffi);
        $res = $rp->getSessionClientResolution(100);
        expect($res?->width)->toBe(1920);
        expect($res?->height)->toBe(1080);
    });

    it('together helpers round-trip', function (): void {
        $rp = new RemotePlay($this->ffi);
        expect($rp->isSessionRemotePlayTogether(100))->toBeTrue();
        expect($rp->showRemotePlayTogetherUI())->toBeTrue();
        expect($rp->sendRemotePlayTogetherInvite(new SteamId(76561198000000001)))->toBeTrue();
    });

    it('getSessionGuestId() returns the session guest id', function (): void {
        expect((new RemotePlay($this->ffi))->getSessionGuestId(100))->toBe(7777);
    });
});

describe('Timeline', function (): void {
    it('addInstantaneousEvent() returns a high-bit uint64 handle (wraparound)', function (): void {
        $tl = new Timeline($this->ffi);
        $handle = $tl->addInstantaneousEvent('t', 'd', 'i', 1, 0.0, ETimelineEventClipPriority::_Standard);
        expect($handle)->toBe(PHP_INT_MIN + 1);
    });

    it('addRangeEvent()/startRangeEvent() return their handles', function (): void {
        $tl = new Timeline($this->ffi);
        expect($tl->addRangeEvent('t', 'd', 'i', 1, 0.0, 5.0, ETimelineEventClipPriority::_Standard))->toBe(2);
        expect($tl->startRangeEvent('t', 'd', 'i', 1, 0.0, ETimelineEventClipPriority::_Standard))->toBe(3);
    });

    it('game-mode, phase, tag, attribute and overlay calls do not throw', function (): void {
        $tl = new Timeline($this->ffi);
        $tl->setTimelineGameMode(ETimelineGameMode::_Playing);
        $tl->setTimelineTooltip('hi', 0.0);
        $tl->clearTimelineTooltip(0.0);
        $tl->startGamePhase();
        $tl->endGamePhase();
        $tl->setGamePhaseId('phase-1');
        $tl->addGamePhaseTag('n', 'i', 'g', 1);
        $tl->setGamePhaseAttribute('g', 'v', 1);
        $tl->openOverlayToGamePhase('phase-1');
        $tl->openOverlayToTimelineEvent(2);
        $tl->updateRangeEvent(3, 't', 'd', 'i', 1, ETimelineEventClipPriority::_Standard);
        $tl->endRangeEvent(3, 1.0);
        $tl->removeEvent(2);
        expect(true)->toBeTrue();
    });

    it('recording-exists queries carry their result callback ids', function (): void {
        $tl = new Timeline($this->ffi);
        expect($tl->doesEventRecordingExist(2)->expectedCallbackId)->toBe(6002)
            ->and($tl->doesGamePhaseRecordingExist('phase-1')->expectedCallbackId)->toBe(6001);
    });
});

describe('Input', function (): void {
    it('lifecycle bools (init/shutdown/hasNewData/manifest) return true', function (): void {
        $in = new Input($this->ffi);
        expect($in->init())->toBeTrue();
        expect($in->shutdown())->toBeTrue();
        expect($in->hasNewData())->toBeTrue();
        expect($in->setInputActionManifestFilePath('/x.vdf'))->toBeTrue();
    });

    it('getConnectedControllers() round-trips a uint64 high-bit handle array', function (): void {
        $in = new Input($this->ffi);
        expect($in->getConnectedControllers())->toBe([PHP_INT_MIN + 1, 2]);
    });

    it('action-set + action handles round-trip', function (): void {
        $in = new Input($this->ffi);
        expect($in->getActionSetHandle('InGame'))->toBe(1001);
        expect($in->getCurrentActionSet(1001))->toBe(1001);
        expect($in->getDigitalActionHandle('jump'))->toBe(2002);
        expect($in->getAnalogActionHandle('move'))->toBe(3003);
    });

    it('getDigitalActionData() decodes a by-value struct', function (): void {
        $data = (new Input($this->ffi))->getDigitalActionData(1001, 2002);
        expect($data->state)->toBeTrue();
        expect($data->active)->toBeTrue();
    });

    it('getAnalogActionData() decodes a by-value struct (mode + floats + active)', function (): void {
        $a = (new Input($this->ffi))->getAnalogActionData(1001, 3003);
        expect($a->mode)->toBe(1);
        expect($a->x)->toBe(0.5);
        expect($a->y)->toBe(-0.25);
        expect($a->active)->toBeTrue();
    });

    it('getInputTypeForHandle() decodes to ESteamInputType::_SteamController', function (): void {
        $in = new Input($this->ffi);
        expect($in->getInputTypeForHandle(1001))->toBe(ESteamInputType::_SteamController);
    });

    it('showBindingPanel() returns true; the void haptics/action calls do not throw', function (): void {
        $in = new Input($this->ffi);
        expect($in->showBindingPanel(1001))->toBeTrue();
        $in->runFrame();
        $in->triggerVibration(1001, 100, 200);
        $in->setLEDColor(1001, 255, 0, 0, 0);
        $in->activateActionSet(1001, 1001);
        $in->activateActionSetLayer(1001, 5);
        $in->deactivateActionSetLayer(1001, 5);
        $in->deactivateAllActionSetLayers(1001);
        $in->stopAnalogActionMomentum(1001, 5); // void — must not throw
        expect(true)->toBeTrue();
    });

    it('getActiveActionSetLayers() round-trips the active-layer handle array', function (): void {
        expect((new Input($this->ffi))->getActiveActionSetLayers(1001))->toBe([501, 502]);
    });
});
