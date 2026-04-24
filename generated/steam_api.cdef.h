/* AUTO-GENERATED — do not edit. Run bin/codegen to regenerate. */

typedef int ESteamAPIInitResult;
typedef char SteamErrMsg[1024];
typedef unsigned int HSteamPipe;
typedef unsigned int HSteamUser;
typedef unsigned long long SteamAPICall_t;
typedef struct { int m_iCallback; uint8_t *m_pubParam; int m_cubParam; } CallbackMsg_t;
typedef void (*SteamAPIWarningMessageHook_t)(int, const char *);

ESteamAPIInitResult SteamAPI_InitFlat(SteamErrMsg *pOutErrMsg);
void SteamAPI_Shutdown(void);
uint8_t SteamAPI_RestartAppIfNecessary(unsigned int unOwnAppID);
HSteamPipe SteamAPI_GetHSteamPipe(void);
void SteamAPI_ManualDispatch_Init(void);
void SteamAPI_ManualDispatch_RunFrame(HSteamPipe hSteamPipe);
uint8_t SteamAPI_ManualDispatch_GetNextCallback(HSteamPipe hSteamPipe, CallbackMsg_t *pCallbackMsg);
void SteamAPI_ManualDispatch_FreeLastCallback(HSteamPipe hSteamPipe);
uint8_t SteamAPI_ManualDispatch_GetAPICallResult(HSteamPipe hSteamPipe, SteamAPICall_t hSteamAPICall, void *pCallback, int cubCallback, int iCallbackExpected, uint8_t *pbFailed);
/* struct forward declarations */
typedef struct SteamIPAddress_t SteamIPAddress_t;
typedef struct FriendGameInfo_t FriendGameInfo_t;
typedef struct MatchMakingKeyValuePair_t MatchMakingKeyValuePair_t;
typedef struct servernetadr_t servernetadr_t;
typedef struct gameserveritem_t gameserveritem_t;
typedef struct SteamPartyBeaconLocation_t SteamPartyBeaconLocation_t;
typedef struct SteamParamStringArray_t SteamParamStringArray_t;
typedef struct LeaderboardEntry_t LeaderboardEntry_t;
typedef struct P2PSessionState_t P2PSessionState_t;
typedef struct InputAnalogActionData_t InputAnalogActionData_t;
typedef struct InputDigitalActionData_t InputDigitalActionData_t;
typedef struct InputMotionData_t InputMotionData_t;
typedef struct SteamUGCDetails_t SteamUGCDetails_t;
typedef struct SteamItemDetails_t SteamItemDetails_t;
typedef struct RemotePlayInputMouseMotion_t RemotePlayInputMouseMotion_t;
typedef struct RemotePlayInputMouseWheel_t RemotePlayInputMouseWheel_t;
typedef struct RemotePlayInputKey_t RemotePlayInputKey_t;
typedef struct RemotePlayInput_t RemotePlayInput_t;
typedef struct SteamNetworkingIPAddr SteamNetworkingIPAddr;
typedef struct SteamNetworkingIdentity SteamNetworkingIdentity;
typedef struct SteamNetConnectionInfo_t SteamNetConnectionInfo_t;
typedef struct SteamNetConnectionRealTimeStatus_t SteamNetConnectionRealTimeStatus_t;
typedef struct SteamNetConnectionRealTimeLaneStatus_t SteamNetConnectionRealTimeLaneStatus_t;
typedef struct SteamNetworkingMessage_t SteamNetworkingMessage_t;
typedef struct SteamNetworkPingLocation_t SteamNetworkPingLocation_t;
typedef struct SteamNetworkingConfigValue_t SteamNetworkingConfigValue_t;
typedef struct SteamDatagramHostedAddress SteamDatagramHostedAddress;
typedef struct SteamDatagramGameCoordinatorServerLogin SteamDatagramGameCoordinatorServerLogin;
typedef struct SteamServersConnected_t SteamServersConnected_t;
typedef struct SteamServerConnectFailure_t SteamServerConnectFailure_t;
typedef struct SteamServersDisconnected_t SteamServersDisconnected_t;
typedef struct ClientGameServerDeny_t ClientGameServerDeny_t;
typedef struct IPCFailure_t IPCFailure_t;
typedef struct LicensesUpdated_t LicensesUpdated_t;
typedef struct ValidateAuthTicketResponse_t ValidateAuthTicketResponse_t;
typedef struct MicroTxnAuthorizationResponse_t MicroTxnAuthorizationResponse_t;
typedef struct EncryptedAppTicketResponse_t EncryptedAppTicketResponse_t;
typedef struct GetAuthSessionTicketResponse_t GetAuthSessionTicketResponse_t;
typedef struct GameWebCallback_t GameWebCallback_t;
typedef struct StoreAuthURLResponse_t StoreAuthURLResponse_t;
typedef struct MarketEligibilityResponse_t MarketEligibilityResponse_t;
typedef struct DurationControl_t DurationControl_t;
typedef struct GetTicketForWebApiResponse_t GetTicketForWebApiResponse_t;
typedef struct PersonaStateChange_t PersonaStateChange_t;
typedef struct GameOverlayActivated_t GameOverlayActivated_t;
typedef struct GameServerChangeRequested_t GameServerChangeRequested_t;
typedef struct GameLobbyJoinRequested_t GameLobbyJoinRequested_t;
typedef struct AvatarImageLoaded_t AvatarImageLoaded_t;
typedef struct ClanOfficerListResponse_t ClanOfficerListResponse_t;
typedef struct FriendRichPresenceUpdate_t FriendRichPresenceUpdate_t;
typedef struct GameRichPresenceJoinRequested_t GameRichPresenceJoinRequested_t;
typedef struct GameConnectedClanChatMsg_t GameConnectedClanChatMsg_t;
typedef struct GameConnectedChatJoin_t GameConnectedChatJoin_t;
typedef struct GameConnectedChatLeave_t GameConnectedChatLeave_t;
typedef struct DownloadClanActivityCountsResult_t DownloadClanActivityCountsResult_t;
typedef struct JoinClanChatRoomCompletionResult_t JoinClanChatRoomCompletionResult_t;
typedef struct GameConnectedFriendChatMsg_t GameConnectedFriendChatMsg_t;
typedef struct FriendsGetFollowerCount_t FriendsGetFollowerCount_t;
typedef struct FriendsIsFollowing_t FriendsIsFollowing_t;
typedef struct FriendsEnumerateFollowingList_t FriendsEnumerateFollowingList_t;
typedef struct UnreadChatMessagesChanged_t UnreadChatMessagesChanged_t;
typedef struct OverlayBrowserProtocolNavigation_t OverlayBrowserProtocolNavigation_t;
typedef struct EquippedProfileItemsChanged_t EquippedProfileItemsChanged_t;
typedef struct EquippedProfileItems_t EquippedProfileItems_t;
typedef struct IPCountry_t IPCountry_t;
typedef struct LowBatteryPower_t LowBatteryPower_t;
typedef struct SteamAPICallCompleted_t SteamAPICallCompleted_t;
typedef struct SteamShutdown_t SteamShutdown_t;
typedef struct CheckFileSignature_t CheckFileSignature_t;
typedef struct GamepadTextInputDismissed_t GamepadTextInputDismissed_t;
typedef struct AppResumingFromSuspend_t AppResumingFromSuspend_t;
typedef struct FloatingGamepadTextInputDismissed_t FloatingGamepadTextInputDismissed_t;
typedef struct FilterTextDictionaryChanged_t FilterTextDictionaryChanged_t;
typedef struct FavoritesListChanged_t FavoritesListChanged_t;
typedef struct LobbyInvite_t LobbyInvite_t;
typedef struct LobbyEnter_t LobbyEnter_t;
typedef struct LobbyDataUpdate_t LobbyDataUpdate_t;
typedef struct LobbyChatUpdate_t LobbyChatUpdate_t;
typedef struct LobbyChatMsg_t LobbyChatMsg_t;
typedef struct LobbyGameCreated_t LobbyGameCreated_t;
typedef struct LobbyMatchList_t LobbyMatchList_t;
typedef struct LobbyKicked_t LobbyKicked_t;
typedef struct LobbyCreated_t LobbyCreated_t;
typedef struct FavoritesListAccountsUpdated_t FavoritesListAccountsUpdated_t;
typedef struct JoinPartyCallback_t JoinPartyCallback_t;
typedef struct CreateBeaconCallback_t CreateBeaconCallback_t;
typedef struct ReservationNotificationCallback_t ReservationNotificationCallback_t;
typedef struct ChangeNumOpenSlotsCallback_t ChangeNumOpenSlotsCallback_t;
typedef struct AvailableBeaconLocationsUpdated_t AvailableBeaconLocationsUpdated_t;
typedef struct ActiveBeaconsUpdated_t ActiveBeaconsUpdated_t;
typedef struct RemoteStorageFileShareResult_t RemoteStorageFileShareResult_t;
typedef struct RemoteStoragePublishFileResult_t RemoteStoragePublishFileResult_t;
typedef struct RemoteStorageDeletePublishedFileResult_t RemoteStorageDeletePublishedFileResult_t;
typedef struct RemoteStorageEnumerateUserPublishedFilesResult_t RemoteStorageEnumerateUserPublishedFilesResult_t;
typedef struct RemoteStorageSubscribePublishedFileResult_t RemoteStorageSubscribePublishedFileResult_t;
typedef struct RemoteStorageEnumerateUserSubscribedFilesResult_t RemoteStorageEnumerateUserSubscribedFilesResult_t;
typedef struct RemoteStorageUnsubscribePublishedFileResult_t RemoteStorageUnsubscribePublishedFileResult_t;
typedef struct RemoteStorageUpdatePublishedFileResult_t RemoteStorageUpdatePublishedFileResult_t;
typedef struct RemoteStorageDownloadUGCResult_t RemoteStorageDownloadUGCResult_t;
typedef struct RemoteStorageGetPublishedFileDetailsResult_t RemoteStorageGetPublishedFileDetailsResult_t;
typedef struct RemoteStorageEnumerateWorkshopFilesResult_t RemoteStorageEnumerateWorkshopFilesResult_t;
typedef struct RemoteStorageGetPublishedItemVoteDetailsResult_t RemoteStorageGetPublishedItemVoteDetailsResult_t;
typedef struct RemoteStoragePublishedFileSubscribed_t RemoteStoragePublishedFileSubscribed_t;
typedef struct RemoteStoragePublishedFileUnsubscribed_t RemoteStoragePublishedFileUnsubscribed_t;
typedef struct RemoteStoragePublishedFileDeleted_t RemoteStoragePublishedFileDeleted_t;
typedef struct RemoteStorageUpdateUserPublishedItemVoteResult_t RemoteStorageUpdateUserPublishedItemVoteResult_t;
typedef struct RemoteStorageUserVoteDetails_t RemoteStorageUserVoteDetails_t;
typedef struct RemoteStorageEnumerateUserSharedWorkshopFilesResult_t RemoteStorageEnumerateUserSharedWorkshopFilesResult_t;
typedef struct RemoteStorageSetUserPublishedFileActionResult_t RemoteStorageSetUserPublishedFileActionResult_t;
typedef struct RemoteStorageEnumeratePublishedFilesByUserActionResult_t RemoteStorageEnumeratePublishedFilesByUserActionResult_t;
typedef struct RemoteStoragePublishFileProgress_t RemoteStoragePublishFileProgress_t;
typedef struct RemoteStoragePublishedFileUpdated_t RemoteStoragePublishedFileUpdated_t;
typedef struct RemoteStorageFileWriteAsyncComplete_t RemoteStorageFileWriteAsyncComplete_t;
typedef struct RemoteStorageFileReadAsyncComplete_t RemoteStorageFileReadAsyncComplete_t;
typedef struct RemoteStorageLocalFileChange_t RemoteStorageLocalFileChange_t;
typedef struct UserStatsReceived_t UserStatsReceived_t;
typedef struct UserStatsStored_t UserStatsStored_t;
typedef struct UserAchievementStored_t UserAchievementStored_t;
typedef struct LeaderboardFindResult_t LeaderboardFindResult_t;
typedef struct LeaderboardScoresDownloaded_t LeaderboardScoresDownloaded_t;
typedef struct LeaderboardScoreUploaded_t LeaderboardScoreUploaded_t;
typedef struct NumberOfCurrentPlayers_t NumberOfCurrentPlayers_t;
typedef struct UserStatsUnloaded_t UserStatsUnloaded_t;
typedef struct UserAchievementIconFetched_t UserAchievementIconFetched_t;
typedef struct GlobalAchievementPercentagesReady_t GlobalAchievementPercentagesReady_t;
typedef struct LeaderboardUGCSet_t LeaderboardUGCSet_t;
typedef struct GlobalStatsReceived_t GlobalStatsReceived_t;
typedef struct DlcInstalled_t DlcInstalled_t;
typedef struct NewUrlLaunchParameters_t NewUrlLaunchParameters_t;
typedef struct AppProofOfPurchaseKeyResponse_t AppProofOfPurchaseKeyResponse_t;
typedef struct FileDetailsResult_t FileDetailsResult_t;
typedef struct TimedTrialStatus_t TimedTrialStatus_t;
typedef struct P2PSessionRequest_t P2PSessionRequest_t;
typedef struct P2PSessionConnectFail_t P2PSessionConnectFail_t;
typedef struct SocketStatusCallback_t SocketStatusCallback_t;
typedef struct ScreenshotReady_t ScreenshotReady_t;
typedef struct ScreenshotRequested_t ScreenshotRequested_t;
typedef struct PlaybackStatusHasChanged_t PlaybackStatusHasChanged_t;
typedef struct VolumeHasChanged_t VolumeHasChanged_t;
typedef struct HTTPRequestCompleted_t HTTPRequestCompleted_t;
typedef struct HTTPRequestHeadersReceived_t HTTPRequestHeadersReceived_t;
typedef struct HTTPRequestDataReceived_t HTTPRequestDataReceived_t;
typedef struct SteamInputDeviceConnected_t SteamInputDeviceConnected_t;
typedef struct SteamInputDeviceDisconnected_t SteamInputDeviceDisconnected_t;
typedef struct SteamInputConfigurationLoaded_t SteamInputConfigurationLoaded_t;
typedef struct SteamInputGamepadSlotChange_t SteamInputGamepadSlotChange_t;
typedef struct SteamUGCQueryCompleted_t SteamUGCQueryCompleted_t;
typedef struct SteamUGCRequestUGCDetailsResult_t SteamUGCRequestUGCDetailsResult_t;
typedef struct CreateItemResult_t CreateItemResult_t;
typedef struct SubmitItemUpdateResult_t SubmitItemUpdateResult_t;
typedef struct ItemInstalled_t ItemInstalled_t;
typedef struct DownloadItemResult_t DownloadItemResult_t;
typedef struct UserFavoriteItemsListChanged_t UserFavoriteItemsListChanged_t;
typedef struct SetUserItemVoteResult_t SetUserItemVoteResult_t;
typedef struct GetUserItemVoteResult_t GetUserItemVoteResult_t;
typedef struct StartPlaytimeTrackingResult_t StartPlaytimeTrackingResult_t;
typedef struct StopPlaytimeTrackingResult_t StopPlaytimeTrackingResult_t;
typedef struct AddUGCDependencyResult_t AddUGCDependencyResult_t;
typedef struct RemoveUGCDependencyResult_t RemoveUGCDependencyResult_t;
typedef struct AddAppDependencyResult_t AddAppDependencyResult_t;
typedef struct RemoveAppDependencyResult_t RemoveAppDependencyResult_t;
typedef struct GetAppDependenciesResult_t GetAppDependenciesResult_t;
typedef struct DeleteItemResult_t DeleteItemResult_t;
typedef struct UserSubscribedItemsListChanged_t UserSubscribedItemsListChanged_t;
typedef struct WorkshopEULAStatus_t WorkshopEULAStatus_t;
typedef struct HTML_BrowserReady_t HTML_BrowserReady_t;
typedef struct HTML_NeedsPaint_t HTML_NeedsPaint_t;
typedef struct HTML_StartRequest_t HTML_StartRequest_t;
typedef struct HTML_CloseBrowser_t HTML_CloseBrowser_t;
typedef struct HTML_URLChanged_t HTML_URLChanged_t;
typedef struct HTML_FinishedRequest_t HTML_FinishedRequest_t;
typedef struct HTML_OpenLinkInNewTab_t HTML_OpenLinkInNewTab_t;
typedef struct HTML_ChangedTitle_t HTML_ChangedTitle_t;
typedef struct HTML_SearchResults_t HTML_SearchResults_t;
typedef struct HTML_CanGoBackAndForward_t HTML_CanGoBackAndForward_t;
typedef struct HTML_HorizontalScroll_t HTML_HorizontalScroll_t;
typedef struct HTML_VerticalScroll_t HTML_VerticalScroll_t;
typedef struct HTML_LinkAtPosition_t HTML_LinkAtPosition_t;
typedef struct HTML_JSAlert_t HTML_JSAlert_t;
typedef struct HTML_JSConfirm_t HTML_JSConfirm_t;
typedef struct HTML_FileOpenDialog_t HTML_FileOpenDialog_t;
typedef struct HTML_NewWindow_t HTML_NewWindow_t;
typedef struct HTML_SetCursor_t HTML_SetCursor_t;
typedef struct HTML_StatusText_t HTML_StatusText_t;
typedef struct HTML_ShowToolTip_t HTML_ShowToolTip_t;
typedef struct HTML_UpdateToolTip_t HTML_UpdateToolTip_t;
typedef struct HTML_HideToolTip_t HTML_HideToolTip_t;
typedef struct HTML_BrowserRestarted_t HTML_BrowserRestarted_t;
typedef struct SteamInventoryResultReady_t SteamInventoryResultReady_t;
typedef struct SteamInventoryFullUpdate_t SteamInventoryFullUpdate_t;
typedef struct SteamInventoryDefinitionUpdate_t SteamInventoryDefinitionUpdate_t;
typedef struct SteamInventoryEligiblePromoItemDefIDs_t SteamInventoryEligiblePromoItemDefIDs_t;
typedef struct SteamInventoryStartPurchaseResult_t SteamInventoryStartPurchaseResult_t;
typedef struct SteamInventoryRequestPricesResult_t SteamInventoryRequestPricesResult_t;
typedef struct SteamTimelineGamePhaseRecordingExists_t SteamTimelineGamePhaseRecordingExists_t;
typedef struct SteamTimelineEventRecordingExists_t SteamTimelineEventRecordingExists_t;
typedef struct GetVideoURLResult_t GetVideoURLResult_t;
typedef struct GetOPFSettingsResult_t GetOPFSettingsResult_t;
typedef struct BroadcastUploadStart_t BroadcastUploadStart_t;
typedef struct BroadcastUploadStop_t BroadcastUploadStop_t;
typedef struct SteamParentalSettingsChanged_t SteamParentalSettingsChanged_t;
typedef struct SteamRemotePlaySessionConnected_t SteamRemotePlaySessionConnected_t;
typedef struct SteamRemotePlaySessionDisconnected_t SteamRemotePlaySessionDisconnected_t;
typedef struct SteamRemotePlayTogetherGuestInvite_t SteamRemotePlayTogetherGuestInvite_t;
typedef struct SteamRemotePlaySessionAvatarLoaded_t SteamRemotePlaySessionAvatarLoaded_t;
typedef struct SteamNetworkingMessagesSessionRequest_t SteamNetworkingMessagesSessionRequest_t;
typedef struct SteamNetworkingMessagesSessionFailed_t SteamNetworkingMessagesSessionFailed_t;
typedef struct SteamNetConnectionStatusChangedCallback_t SteamNetConnectionStatusChangedCallback_t;
typedef struct SteamNetAuthenticationStatus_t SteamNetAuthenticationStatus_t;
typedef struct SteamRelayNetworkStatus_t SteamRelayNetworkStatus_t;
typedef struct GSClientApprove_t GSClientApprove_t;
typedef struct GSClientDeny_t GSClientDeny_t;
typedef struct GSClientKick_t GSClientKick_t;
typedef struct GSClientAchievementStatus_t GSClientAchievementStatus_t;
typedef struct GSPolicyResponse_t GSPolicyResponse_t;
typedef struct GSGameplayStats_t GSGameplayStats_t;
typedef struct GSClientGroupStatus_t GSClientGroupStatus_t;
typedef struct GSReputation_t GSReputation_t;
typedef struct AssociateWithClanResult_t AssociateWithClanResult_t;
typedef struct ComputeNewPlayerCompatibilityResult_t ComputeNewPlayerCompatibilityResult_t;
typedef struct GSStatsReceived_t GSStatsReceived_t;
typedef struct GSStatsStored_t GSStatsStored_t;
typedef struct GSStatsUnloaded_t GSStatsUnloaded_t;
typedef struct SteamNetworkingFakeIPResult_t SteamNetworkingFakeIPResult_t;
/* opaque forward declarations for types not in steam_api.json */
typedef struct ISteamUser ISteamUser;
typedef struct ISteamGameServer ISteamGameServer;
typedef struct uint uint;
typedef struct ISteamFriends ISteamFriends;
typedef struct ISteamUtils ISteamUtils;
typedef struct ISteamMatchmaking ISteamMatchmaking;
typedef struct ISteamMatchmakingServers ISteamMatchmakingServers;
typedef struct ISteamUserStats ISteamUserStats;
typedef struct ISteamGameServerStats ISteamGameServerStats;
typedef struct ISteamApps ISteamApps;
typedef struct ISteamNetworking ISteamNetworking;
typedef struct ISteamRemoteStorage ISteamRemoteStorage;
typedef struct ISteamScreenshots ISteamScreenshots;
typedef struct ISteamHTTP ISteamHTTP;
typedef struct ISteamController ISteamController;
typedef struct ISteamUGC ISteamUGC;
typedef struct ISteamMusic ISteamMusic;
typedef struct ISteamHTMLSurface ISteamHTMLSurface;
typedef struct ISteamInventory ISteamInventory;
typedef struct ISteamVideo ISteamVideo;
typedef struct ISteamParentalSettings ISteamParentalSettings;
typedef struct ISteamInput ISteamInput;
typedef struct ISteamParties ISteamParties;
typedef struct ISteamRemotePlay ISteamRemotePlay;
typedef struct ESteamIPvConnectivityState ESteamIPvConnectivityState;
typedef struct ESteamIPvConnectivityProtocol ESteamIPvConnectivityProtocol;
typedef struct ISteamMatchmakingServerListResponse ISteamMatchmakingServerListResponse;
typedef struct ISteamMatchmakingPingResponse ISteamMatchmakingPingResponse;
typedef struct ISteamMatchmakingPlayersResponse ISteamMatchmakingPlayersResponse;
typedef struct ISteamMatchmakingRulesResponse ISteamMatchmakingRulesResponse;
typedef struct EPPSend EPPSend;
typedef struct PPSessionState_t PPSessionState_t;
typedef struct ScePadTriggerEffectParam ScePadTriggerEffectParam;
typedef struct RTime RTime;
typedef struct SteamDatagramRelayAuthTicket SteamDatagramRelayAuthTicket;
typedef struct ISteamNetworkingConnectionSignaling ISteamNetworkingConnectionSignaling;
typedef struct ISteamNetworkingSignalingRecvContext ISteamNetworkingSignalingRecvContext;
typedef struct ISteamNetworkingFakeUDPPort ISteamNetworkingFakeUDPPort;

/* enums */
typedef enum ESteamIPType {
    k_ESteamIPTypeIPv4 = 0,
    k_ESteamIPTypeIPv6 = 1
} ESteamIPType;

typedef enum EUniverse {
    k_EUniverseInvalid = 0,
    k_EUniversePublic = 1,
    k_EUniverseBeta = 2,
    k_EUniverseInternal = 3,
    k_EUniverseDev = 4,
    k_EUniverseMax = 5
} EUniverse;

typedef enum EResult {
    k_EResultNone = 0,
    k_EResultOK = 1,
    k_EResultFail = 2,
    k_EResultNoConnection = 3,
    k_EResultInvalidPassword = 5,
    k_EResultLoggedInElsewhere = 6,
    k_EResultInvalidProtocolVer = 7,
    k_EResultInvalidParam = 8,
    k_EResultFileNotFound = 9,
    k_EResultBusy = 10,
    k_EResultInvalidState = 11,
    k_EResultInvalidName = 12,
    k_EResultInvalidEmail = 13,
    k_EResultDuplicateName = 14,
    k_EResultAccessDenied = 15,
    k_EResultTimeout = 16,
    k_EResultBanned = 17,
    k_EResultAccountNotFound = 18,
    k_EResultInvalidSteamID = 19,
    k_EResultServiceUnavailable = 20,
    k_EResultNotLoggedOn = 21,
    k_EResultPending = 22,
    k_EResultEncryptionFailure = 23,
    k_EResultInsufficientPrivilege = 24,
    k_EResultLimitExceeded = 25,
    k_EResultRevoked = 26,
    k_EResultExpired = 27,
    k_EResultAlreadyRedeemed = 28,
    k_EResultDuplicateRequest = 29,
    k_EResultAlreadyOwned = 30,
    k_EResultIPNotFound = 31,
    k_EResultPersistFailed = 32,
    k_EResultLockingFailed = 33,
    k_EResultLogonSessionReplaced = 34,
    k_EResultConnectFailed = 35,
    k_EResultHandshakeFailed = 36,
    k_EResultIOFailure = 37,
    k_EResultRemoteDisconnect = 38,
    k_EResultShoppingCartNotFound = 39,
    k_EResultBlocked = 40,
    k_EResultIgnored = 41,
    k_EResultNoMatch = 42,
    k_EResultAccountDisabled = 43,
    k_EResultServiceReadOnly = 44,
    k_EResultAccountNotFeatured = 45,
    k_EResultAdministratorOK = 46,
    k_EResultContentVersion = 47,
    k_EResultTryAnotherCM = 48,
    k_EResultPasswordRequiredToKickSession = 49,
    k_EResultAlreadyLoggedInElsewhere = 50,
    k_EResultSuspended = 51,
    k_EResultCancelled = 52,
    k_EResultDataCorruption = 53,
    k_EResultDiskFull = 54,
    k_EResultRemoteCallFailed = 55,
    k_EResultPasswordUnset = 56,
    k_EResultExternalAccountUnlinked = 57,
    k_EResultPSNTicketInvalid = 58,
    k_EResultExternalAccountAlreadyLinked = 59,
    k_EResultRemoteFileConflict = 60,
    k_EResultIllegalPassword = 61,
    k_EResultSameAsPreviousValue = 62,
    k_EResultAccountLogonDenied = 63,
    k_EResultCannotUseOldPassword = 64,
    k_EResultInvalidLoginAuthCode = 65,
    k_EResultAccountLogonDeniedNoMail = 66,
    k_EResultHardwareNotCapableOfIPT = 67,
    k_EResultIPTInitError = 68,
    k_EResultParentalControlRestricted = 69,
    k_EResultFacebookQueryError = 70,
    k_EResultExpiredLoginAuthCode = 71,
    k_EResultIPLoginRestrictionFailed = 72,
    k_EResultAccountLockedDown = 73,
    k_EResultAccountLogonDeniedVerifiedEmailRequired = 74,
    k_EResultNoMatchingURL = 75,
    k_EResultBadResponse = 76,
    k_EResultRequirePasswordReEntry = 77,
    k_EResultValueOutOfRange = 78,
    k_EResultUnexpectedError = 79,
    k_EResultDisabled = 80,
    k_EResultInvalidCEGSubmission = 81,
    k_EResultRestrictedDevice = 82,
    k_EResultRegionLocked = 83,
    k_EResultRateLimitExceeded = 84,
    k_EResultAccountLoginDeniedNeedTwoFactor = 85,
    k_EResultItemDeleted = 86,
    k_EResultAccountLoginDeniedThrottle = 87,
    k_EResultTwoFactorCodeMismatch = 88,
    k_EResultTwoFactorActivationCodeMismatch = 89,
    k_EResultAccountAssociatedToMultiplePartners = 90,
    k_EResultNotModified = 91,
    k_EResultNoMobileDevice = 92,
    k_EResultTimeNotSynced = 93,
    k_EResultSmsCodeFailed = 94,
    k_EResultAccountLimitExceeded = 95,
    k_EResultAccountActivityLimitExceeded = 96,
    k_EResultPhoneActivityLimitExceeded = 97,
    k_EResultRefundToWallet = 98,
    k_EResultEmailSendFailure = 99,
    k_EResultNotSettled = 100,
    k_EResultNeedCaptcha = 101,
    k_EResultGSLTDenied = 102,
    k_EResultGSOwnerDenied = 103,
    k_EResultInvalidItemType = 104,
    k_EResultIPBanned = 105,
    k_EResultGSLTExpired = 106,
    k_EResultInsufficientFunds = 107,
    k_EResultTooManyPending = 108,
    k_EResultNoSiteLicensesFound = 109,
    k_EResultWGNetworkSendExceeded = 110,
    k_EResultAccountNotFriends = 111,
    k_EResultLimitedUserAccount = 112,
    k_EResultCantRemoveItem = 113,
    k_EResultAccountDeleted = 114,
    k_EResultExistingUserCancelledLicense = 115,
    k_EResultCommunityCooldown = 116,
    k_EResultNoLauncherSpecified = 117,
    k_EResultMustAgreeToSSA = 118,
    k_EResultLauncherMigrated = 119,
    k_EResultSteamRealmMismatch = 120,
    k_EResultInvalidSignature = 121,
    k_EResultParseFailure = 122,
    k_EResultNoVerifiedPhone = 123,
    k_EResultInsufficientBattery = 124,
    k_EResultChargerRequired = 125,
    k_EResultCachedCredentialInvalid = 126,
    K_EResultPhoneNumberIsVOIP = 127,
    k_EResultNotSupported = 128,
    k_EResultFamilySizeLimitExceeded = 129,
    k_EResultOfflineAppCacheInvalid = 130,
    k_EResultTryLater = 131
} EResult;

typedef enum EVoiceResult {
    k_EVoiceResultOK = 0,
    k_EVoiceResultNotInitialized = 1,
    k_EVoiceResultNotRecording = 2,
    k_EVoiceResultNoData = 3,
    k_EVoiceResultBufferTooSmall = 4,
    k_EVoiceResultDataCorrupted = 5,
    k_EVoiceResultRestricted = 6,
    k_EVoiceResultUnsupportedCodec = 7,
    k_EVoiceResultReceiverOutOfDate = 8,
    k_EVoiceResultReceiverDidNotAnswer = 9
} EVoiceResult;

typedef enum EDenyReason {
    k_EDenyInvalid = 0,
    k_EDenyInvalidVersion = 1,
    k_EDenyGeneric = 2,
    k_EDenyNotLoggedOn = 3,
    k_EDenyNoLicense = 4,
    k_EDenyCheater = 5,
    k_EDenyLoggedInElseWhere = 6,
    k_EDenyUnknownText = 7,
    k_EDenyIncompatibleAnticheat = 8,
    k_EDenyMemoryCorruption = 9,
    k_EDenyIncompatibleSoftware = 10,
    k_EDenySteamConnectionLost = 11,
    k_EDenySteamConnectionError = 12,
    k_EDenySteamResponseTimedOut = 13,
    k_EDenySteamValidationStalled = 14,
    k_EDenySteamOwnerLeftGuestUser = 15
} EDenyReason;

typedef enum EBeginAuthSessionResult {
    k_EBeginAuthSessionResultOK = 0,
    k_EBeginAuthSessionResultInvalidTicket = 1,
    k_EBeginAuthSessionResultDuplicateRequest = 2,
    k_EBeginAuthSessionResultInvalidVersion = 3,
    k_EBeginAuthSessionResultGameMismatch = 4,
    k_EBeginAuthSessionResultExpiredTicket = 5
} EBeginAuthSessionResult;

typedef enum EAuthSessionResponse {
    k_EAuthSessionResponseOK = 0,
    k_EAuthSessionResponseUserNotConnectedToSteam = 1,
    k_EAuthSessionResponseNoLicenseOrExpired = 2,
    k_EAuthSessionResponseVACBanned = 3,
    k_EAuthSessionResponseLoggedInElseWhere = 4,
    k_EAuthSessionResponseVACCheckTimedOut = 5,
    k_EAuthSessionResponseAuthTicketCanceled = 6,
    k_EAuthSessionResponseAuthTicketInvalidAlreadyUsed = 7,
    k_EAuthSessionResponseAuthTicketInvalid = 8,
    k_EAuthSessionResponsePublisherIssuedBan = 9,
    k_EAuthSessionResponseAuthTicketNetworkIdentityFailure = 10
} EAuthSessionResponse;

typedef enum EUserHasLicenseForAppResult {
    k_EUserHasLicenseResultHasLicense = 0,
    k_EUserHasLicenseResultDoesNotHaveLicense = 1,
    k_EUserHasLicenseResultNoAuth = 2
} EUserHasLicenseForAppResult;

typedef enum EAccountType {
    k_EAccountTypeInvalid = 0,
    k_EAccountTypeIndividual = 1,
    k_EAccountTypeMultiseat = 2,
    k_EAccountTypeGameServer = 3,
    k_EAccountTypeAnonGameServer = 4,
    k_EAccountTypePending = 5,
    k_EAccountTypeContentServer = 6,
    k_EAccountTypeClan = 7,
    k_EAccountTypeChat = 8,
    k_EAccountTypeConsoleUser = 9,
    k_EAccountTypeAnonUser = 10,
    k_EAccountTypeMax = 11
} EAccountType;

typedef enum EChatEntryType {
    k_EChatEntryTypeInvalid = 0,
    k_EChatEntryTypeChatMsg = 1,
    k_EChatEntryTypeTyping = 2,
    k_EChatEntryTypeInviteGame = 3,
    k_EChatEntryTypeEmote = 4,
    k_EChatEntryTypeLeftConversation = 6,
    k_EChatEntryTypeEntered = 7,
    k_EChatEntryTypeWasKicked = 8,
    k_EChatEntryTypeWasBanned = 9,
    k_EChatEntryTypeDisconnected = 10,
    k_EChatEntryTypeHistoricalChat = 11,
    k_EChatEntryTypeLinkBlocked = 14
} EChatEntryType;

typedef enum EChatRoomEnterResponse {
    k_EChatRoomEnterResponseSuccess = 1,
    k_EChatRoomEnterResponseDoesntExist = 2,
    k_EChatRoomEnterResponseNotAllowed = 3,
    k_EChatRoomEnterResponseFull = 4,
    k_EChatRoomEnterResponseError = 5,
    k_EChatRoomEnterResponseBanned = 6,
    k_EChatRoomEnterResponseLimited = 7,
    k_EChatRoomEnterResponseClanDisabled = 8,
    k_EChatRoomEnterResponseCommunityBan = 9,
    k_EChatRoomEnterResponseMemberBlockedYou = 10,
    k_EChatRoomEnterResponseYouBlockedMember = 11,
    k_EChatRoomEnterResponseRatelimitExceeded = 15
} EChatRoomEnterResponse;

typedef enum EChatSteamIDInstanceFlags {
    k_EChatAccountInstanceMask = 4095,
    k_EChatInstanceFlagClan = 524288,
    k_EChatInstanceFlagLobby = 262144,
    k_EChatInstanceFlagMMSLobby = 131072
} EChatSteamIDInstanceFlags;

typedef enum ENotificationPosition {
    k_EPositionInvalid = -1,
    k_EPositionTopLeft = 0,
    k_EPositionTopRight = 1,
    k_EPositionBottomLeft = 2,
    k_EPositionBottomRight = 3
} ENotificationPosition;

typedef enum EBroadcastUploadResult {
    k_EBroadcastUploadResultNone = 0,
    k_EBroadcastUploadResultOK = 1,
    k_EBroadcastUploadResultInitFailed = 2,
    k_EBroadcastUploadResultFrameFailed = 3,
    k_EBroadcastUploadResultTimeout = 4,
    k_EBroadcastUploadResultBandwidthExceeded = 5,
    k_EBroadcastUploadResultLowFPS = 6,
    k_EBroadcastUploadResultMissingKeyFrames = 7,
    k_EBroadcastUploadResultNoConnection = 8,
    k_EBroadcastUploadResultRelayFailed = 9,
    k_EBroadcastUploadResultSettingsChanged = 10,
    k_EBroadcastUploadResultMissingAudio = 11,
    k_EBroadcastUploadResultTooFarBehind = 12,
    k_EBroadcastUploadResultTranscodeBehind = 13,
    k_EBroadcastUploadResultNotAllowedToPlay = 14,
    k_EBroadcastUploadResultBusy = 15,
    k_EBroadcastUploadResultBanned = 16,
    k_EBroadcastUploadResultAlreadyActive = 17,
    k_EBroadcastUploadResultForcedOff = 18,
    k_EBroadcastUploadResultAudioBehind = 19,
    k_EBroadcastUploadResultShutdown = 20,
    k_EBroadcastUploadResultDisconnect = 21,
    k_EBroadcastUploadResultVideoInitFailed = 22,
    k_EBroadcastUploadResultAudioInitFailed = 23
} EBroadcastUploadResult;

typedef enum EMarketNotAllowedReasonFlags {
    k_EMarketNotAllowedReason_None = 0,
    k_EMarketNotAllowedReason_TemporaryFailure = 1,
    k_EMarketNotAllowedReason_AccountDisabled = 2,
    k_EMarketNotAllowedReason_AccountLockedDown = 4,
    k_EMarketNotAllowedReason_AccountLimited = 8,
    k_EMarketNotAllowedReason_TradeBanned = 16,
    k_EMarketNotAllowedReason_AccountNotTrusted = 32,
    k_EMarketNotAllowedReason_SteamGuardNotEnabled = 64,
    k_EMarketNotAllowedReason_SteamGuardOnlyRecentlyEnabled = 128,
    k_EMarketNotAllowedReason_RecentPasswordReset = 256,
    k_EMarketNotAllowedReason_NewPaymentMethod = 512,
    k_EMarketNotAllowedReason_InvalidCookie = 1024,
    k_EMarketNotAllowedReason_UsingNewDevice = 2048,
    k_EMarketNotAllowedReason_RecentSelfRefund = 4096,
    k_EMarketNotAllowedReason_NewPaymentMethodCannotBeVerified = 8192,
    k_EMarketNotAllowedReason_NoRecentPurchases = 16384,
    k_EMarketNotAllowedReason_AcceptedWalletGift = 32768,
    k_EMarketNotAllowedReason_TradeCooldown = 65536
} EMarketNotAllowedReasonFlags;

typedef enum EDurationControlProgress {
    k_EDurationControlProgress_Full = 0,
    k_EDurationControlProgress_Half = 1,
    k_EDurationControlProgress_None = 2,
    k_EDurationControl_ExitSoon_3h = 3,
    k_EDurationControl_ExitSoon_5h = 4,
    k_EDurationControl_ExitSoon_Night = 5
} EDurationControlProgress;

typedef enum EDurationControlNotification {
    k_EDurationControlNotification_None = 0,
    k_EDurationControlNotification_1Hour = 1,
    k_EDurationControlNotification_3Hours = 2,
    k_EDurationControlNotification_HalfProgress = 3,
    k_EDurationControlNotification_NoProgress = 4,
    k_EDurationControlNotification_ExitSoon_3h = 5,
    k_EDurationControlNotification_ExitSoon_5h = 6,
    k_EDurationControlNotification_ExitSoon_Night = 7
} EDurationControlNotification;

typedef enum EDurationControlOnlineState {
    k_EDurationControlOnlineState_Invalid = 0,
    k_EDurationControlOnlineState_Offline = 1,
    k_EDurationControlOnlineState_Online = 2,
    k_EDurationControlOnlineState_OnlineHighPri = 3
} EDurationControlOnlineState;

typedef enum EBetaBranchFlags {
    k_EBetaBranch_None = 0,
    k_EBetaBranch_Default = 1,
    k_EBetaBranch_Available = 2,
    k_EBetaBranch_Private = 4,
    k_EBetaBranch_Selected = 8,
    k_EBetaBranch_Installed = 16
} EBetaBranchFlags;

typedef enum ESteamIPv6ConnectivityProtocol {
    k_ESteamIPv6ConnectivityProtocol_Invalid = 0,
    k_ESteamIPv6ConnectivityProtocol_HTTP = 1,
    k_ESteamIPv6ConnectivityProtocol_UDP = 2
} ESteamIPv6ConnectivityProtocol;

typedef enum ESteamIPv6ConnectivityState {
    k_ESteamIPv6ConnectivityState_Unknown = 0,
    k_ESteamIPv6ConnectivityState_Good = 1,
    k_ESteamIPv6ConnectivityState_Bad = 2
} ESteamIPv6ConnectivityState;

typedef enum EFriendRelationship {
    k_EFriendRelationshipNone = 0,
    k_EFriendRelationshipBlocked = 1,
    k_EFriendRelationshipRequestRecipient = 2,
    k_EFriendRelationshipFriend = 3,
    k_EFriendRelationshipRequestInitiator = 4,
    k_EFriendRelationshipIgnored = 5,
    k_EFriendRelationshipIgnoredFriend = 6,
    k_EFriendRelationshipSuggested_DEPRECATED = 7,
    k_EFriendRelationshipMax = 8
} EFriendRelationship;

typedef enum EPersonaState {
    k_EPersonaStateOffline = 0,
    k_EPersonaStateOnline = 1,
    k_EPersonaStateBusy = 2,
    k_EPersonaStateAway = 3,
    k_EPersonaStateSnooze = 4,
    k_EPersonaStateLookingToTrade = 5,
    k_EPersonaStateLookingToPlay = 6,
    k_EPersonaStateInvisible = 7,
    k_EPersonaStateMax = 8
} EPersonaState;

typedef enum EFriendFlags {
    k_EFriendFlagNone = 0,
    k_EFriendFlagBlocked = 1,
    k_EFriendFlagFriendshipRequested = 2,
    k_EFriendFlagImmediate = 4,
    k_EFriendFlagClanMember = 8,
    k_EFriendFlagOnGameServer = 16,
    k_EFriendFlagRequestingFriendship = 128,
    k_EFriendFlagRequestingInfo = 256,
    k_EFriendFlagIgnored = 512,
    k_EFriendFlagIgnoredFriend = 1024,
    k_EFriendFlagChatMember = 4096,
    k_EFriendFlagAll = 65535
} EFriendFlags;

typedef enum EOverlayToStoreFlag {
    k_EOverlayToStoreFlag_None = 0,
    k_EOverlayToStoreFlag_AddToCart = 1,
    k_EOverlayToStoreFlag_AddToCartAndShow = 2
} EOverlayToStoreFlag;

typedef enum EActivateGameOverlayToWebPageMode {
    k_EActivateGameOverlayToWebPageMode_Default = 0,
    k_EActivateGameOverlayToWebPageMode_Modal = 1
} EActivateGameOverlayToWebPageMode;

typedef enum ECommunityProfileItemType {
    k_ECommunityProfileItemType_AnimatedAvatar = 0,
    k_ECommunityProfileItemType_AvatarFrame = 1,
    k_ECommunityProfileItemType_ProfileModifier = 2,
    k_ECommunityProfileItemType_ProfileBackground = 3,
    k_ECommunityProfileItemType_MiniProfileBackground = 4
} ECommunityProfileItemType;

typedef enum ECommunityProfileItemProperty {
    k_ECommunityProfileItemProperty_ImageSmall = 0,
    k_ECommunityProfileItemProperty_ImageLarge = 1,
    k_ECommunityProfileItemProperty_InternalName = 2,
    k_ECommunityProfileItemProperty_Title = 3,
    k_ECommunityProfileItemProperty_Description = 4,
    k_ECommunityProfileItemProperty_AppID = 5,
    k_ECommunityProfileItemProperty_TypeID = 6,
    k_ECommunityProfileItemProperty_Class = 7,
    k_ECommunityProfileItemProperty_MovieWebM = 8,
    k_ECommunityProfileItemProperty_MovieMP4 = 9,
    k_ECommunityProfileItemProperty_MovieWebMSmall = 10,
    k_ECommunityProfileItemProperty_MovieMP4Small = 11
} ECommunityProfileItemProperty;

typedef enum EPersonaChange {
    k_EPersonaChangeName = 1,
    k_EPersonaChangeStatus = 2,
    k_EPersonaChangeComeOnline = 4,
    k_EPersonaChangeGoneOffline = 8,
    k_EPersonaChangeGamePlayed = 16,
    k_EPersonaChangeGameServer = 32,
    k_EPersonaChangeAvatar = 64,
    k_EPersonaChangeJoinedSource = 128,
    k_EPersonaChangeLeftSource = 256,
    k_EPersonaChangeRelationshipChanged = 512,
    k_EPersonaChangeNameFirstSet = 1024,
    k_EPersonaChangeBroadcast = 2048,
    k_EPersonaChangeNickname = 4096,
    k_EPersonaChangeSteamLevel = 8192,
    k_EPersonaChangeRichPresence = 16384
} EPersonaChange;

typedef enum ESteamAPICallFailure {
    k_ESteamAPICallFailureNone = -1,
    k_ESteamAPICallFailureSteamGone = 0,
    k_ESteamAPICallFailureNetworkFailure = 1,
    k_ESteamAPICallFailureInvalidHandle = 2,
    k_ESteamAPICallFailureMismatchedCallback = 3
} ESteamAPICallFailure;

typedef enum EGamepadTextInputMode {
    k_EGamepadTextInputModeNormal = 0,
    k_EGamepadTextInputModePassword = 1
} EGamepadTextInputMode;

typedef enum EGamepadTextInputLineMode {
    k_EGamepadTextInputLineModeSingleLine = 0,
    k_EGamepadTextInputLineModeMultipleLines = 1
} EGamepadTextInputLineMode;

typedef enum EFloatingGamepadTextInputMode {
    k_EFloatingGamepadTextInputModeModeSingleLine = 0,
    k_EFloatingGamepadTextInputModeModeMultipleLines = 1,
    k_EFloatingGamepadTextInputModeModeEmail = 2,
    k_EFloatingGamepadTextInputModeModeNumeric = 3
} EFloatingGamepadTextInputMode;

typedef enum ETextFilteringContext {
    k_ETextFilteringContextUnknown = 0,
    k_ETextFilteringContextGameContent = 1,
    k_ETextFilteringContextChat = 2,
    k_ETextFilteringContextName = 3
} ETextFilteringContext;

typedef enum ECheckFileSignature {
    k_ECheckFileSignatureInvalidSignature = 0,
    k_ECheckFileSignatureValidSignature = 1,
    k_ECheckFileSignatureFileNotFound = 2,
    k_ECheckFileSignatureNoSignaturesFoundForThisApp = 3,
    k_ECheckFileSignatureNoSignaturesFoundForThisFile = 4
} ECheckFileSignature;

typedef enum EMatchMakingServerResponse {
    eServerResponded = 0,
    eServerFailedToRespond = 1,
    eNoServersListedOnMasterServer = 2
} EMatchMakingServerResponse;

typedef enum ELobbyType {
    k_ELobbyTypePrivate = 0,
    k_ELobbyTypeFriendsOnly = 1,
    k_ELobbyTypePublic = 2,
    k_ELobbyTypeInvisible = 3,
    k_ELobbyTypePrivateUnique = 4
} ELobbyType;

typedef enum ELobbyComparison {
    k_ELobbyComparisonEqualToOrLessThan = -2,
    k_ELobbyComparisonLessThan = -1,
    k_ELobbyComparisonEqual = 0,
    k_ELobbyComparisonGreaterThan = 1,
    k_ELobbyComparisonEqualToOrGreaterThan = 2,
    k_ELobbyComparisonNotEqual = 3
} ELobbyComparison;

typedef enum ELobbyDistanceFilter {
    k_ELobbyDistanceFilterClose = 0,
    k_ELobbyDistanceFilterDefault = 1,
    k_ELobbyDistanceFilterFar = 2,
    k_ELobbyDistanceFilterWorldwide = 3
} ELobbyDistanceFilter;

typedef enum EChatMemberStateChange {
    k_EChatMemberStateChangeEntered = 1,
    k_EChatMemberStateChangeLeft = 2,
    k_EChatMemberStateChangeDisconnected = 4,
    k_EChatMemberStateChangeKicked = 8,
    k_EChatMemberStateChangeBanned = 16
} EChatMemberStateChange;

typedef enum ESteamPartyBeaconLocationType {
    k_ESteamPartyBeaconLocationType_Invalid = 0,
    k_ESteamPartyBeaconLocationType_ChatGroup = 1,
    k_ESteamPartyBeaconLocationType_Max = 2
} ESteamPartyBeaconLocationType;

typedef enum ESteamPartyBeaconLocationData {
    k_ESteamPartyBeaconLocationDataInvalid = 0,
    k_ESteamPartyBeaconLocationDataName = 1,
    k_ESteamPartyBeaconLocationDataIconURLSmall = 2,
    k_ESteamPartyBeaconLocationDataIconURLMedium = 3,
    k_ESteamPartyBeaconLocationDataIconURLLarge = 4
} ESteamPartyBeaconLocationData;

typedef enum ERemoteStoragePlatform {
    k_ERemoteStoragePlatformNone = 0,
    k_ERemoteStoragePlatformWindows = 1,
    k_ERemoteStoragePlatformOSX = 2,
    k_ERemoteStoragePlatformPS3 = 4,
    k_ERemoteStoragePlatformLinux = 8,
    k_ERemoteStoragePlatformSwitch = 16,
    k_ERemoteStoragePlatformAndroid = 32,
    k_ERemoteStoragePlatformIOS = 64,
    k_ERemoteStoragePlatformAll = -1
} ERemoteStoragePlatform;

typedef enum ERemoteStoragePublishedFileVisibility {
    k_ERemoteStoragePublishedFileVisibilityPublic = 0,
    k_ERemoteStoragePublishedFileVisibilityFriendsOnly = 1,
    k_ERemoteStoragePublishedFileVisibilityPrivate = 2,
    k_ERemoteStoragePublishedFileVisibilityUnlisted = 3
} ERemoteStoragePublishedFileVisibility;

typedef enum EWorkshopFileType {
    k_EWorkshopFileTypeFirst = 0,
    k_EWorkshopFileTypeCommunity = 0,
    k_EWorkshopFileTypeMicrotransaction = 1,
    k_EWorkshopFileTypeCollection = 2,
    k_EWorkshopFileTypeArt = 3,
    k_EWorkshopFileTypeVideo = 4,
    k_EWorkshopFileTypeScreenshot = 5,
    k_EWorkshopFileTypeGame = 6,
    k_EWorkshopFileTypeSoftware = 7,
    k_EWorkshopFileTypeConcept = 8,
    k_EWorkshopFileTypeWebGuide = 9,
    k_EWorkshopFileTypeIntegratedGuide = 10,
    k_EWorkshopFileTypeMerch = 11,
    k_EWorkshopFileTypeControllerBinding = 12,
    k_EWorkshopFileTypeSteamworksAccessInvite = 13,
    k_EWorkshopFileTypeSteamVideo = 14,
    k_EWorkshopFileTypeGameManagedItem = 15,
    k_EWorkshopFileTypeClip = 16,
    k_EWorkshopFileTypeMax = 17
} EWorkshopFileType;

typedef enum EWorkshopVote {
    k_EWorkshopVoteUnvoted = 0,
    k_EWorkshopVoteFor = 1,
    k_EWorkshopVoteAgainst = 2,
    k_EWorkshopVoteLater = 3
} EWorkshopVote;

typedef enum EWorkshopFileAction {
    k_EWorkshopFileActionPlayed = 0,
    k_EWorkshopFileActionCompleted = 1
} EWorkshopFileAction;

typedef enum EWorkshopEnumerationType {
    k_EWorkshopEnumerationTypeRankedByVote = 0,
    k_EWorkshopEnumerationTypeRecent = 1,
    k_EWorkshopEnumerationTypeTrending = 2,
    k_EWorkshopEnumerationTypeFavoritesOfFriends = 3,
    k_EWorkshopEnumerationTypeVotedByFriends = 4,
    k_EWorkshopEnumerationTypeContentByFriends = 5,
    k_EWorkshopEnumerationTypeRecentFromFollowedUsers = 6
} EWorkshopEnumerationType;

typedef enum EWorkshopVideoProvider {
    k_EWorkshopVideoProviderNone = 0,
    k_EWorkshopVideoProviderYoutube = 1
} EWorkshopVideoProvider;

typedef enum EUGCReadAction {
    k_EUGCRead_ContinueReadingUntilFinished = 0,
    k_EUGCRead_ContinueReading = 1,
    k_EUGCRead_Close = 2
} EUGCReadAction;

typedef enum ERemoteStorageLocalFileChange {
    k_ERemoteStorageLocalFileChange_Invalid = 0,
    k_ERemoteStorageLocalFileChange_FileUpdated = 1,
    k_ERemoteStorageLocalFileChange_FileDeleted = 2
} ERemoteStorageLocalFileChange;

typedef enum ERemoteStorageFilePathType {
    k_ERemoteStorageFilePathType_Invalid = 0,
    k_ERemoteStorageFilePathType_Absolute = 1,
    k_ERemoteStorageFilePathType_APIFilename = 2
} ERemoteStorageFilePathType;

typedef enum ELeaderboardDataRequest {
    k_ELeaderboardDataRequestGlobal = 0,
    k_ELeaderboardDataRequestGlobalAroundUser = 1,
    k_ELeaderboardDataRequestFriends = 2,
    k_ELeaderboardDataRequestUsers = 3
} ELeaderboardDataRequest;

typedef enum ELeaderboardSortMethod {
    k_ELeaderboardSortMethodNone = 0,
    k_ELeaderboardSortMethodAscending = 1,
    k_ELeaderboardSortMethodDescending = 2
} ELeaderboardSortMethod;

typedef enum ELeaderboardDisplayType {
    k_ELeaderboardDisplayTypeNone = 0,
    k_ELeaderboardDisplayTypeNumeric = 1,
    k_ELeaderboardDisplayTypeTimeSeconds = 2,
    k_ELeaderboardDisplayTypeTimeMilliSeconds = 3
} ELeaderboardDisplayType;

typedef enum ELeaderboardUploadScoreMethod {
    k_ELeaderboardUploadScoreMethodNone = 0,
    k_ELeaderboardUploadScoreMethodKeepBest = 1,
    k_ELeaderboardUploadScoreMethodForceUpdate = 2
} ELeaderboardUploadScoreMethod;

typedef enum EP2PSessionError {
    k_EP2PSessionErrorNone = 0,
    k_EP2PSessionErrorNoRightsToApp = 2,
    k_EP2PSessionErrorTimeout = 4,
    k_EP2PSessionErrorNotRunningApp_DELETED = 1,
    k_EP2PSessionErrorDestinationNotLoggedIn_DELETED = 3,
    k_EP2PSessionErrorMax = 5
} EP2PSessionError;

typedef enum EP2PSend {
    k_EP2PSendUnreliable = 0,
    k_EP2PSendUnreliableNoDelay = 1,
    k_EP2PSendReliable = 2,
    k_EP2PSendReliableWithBuffering = 3
} EP2PSend;

typedef enum ESNetSocketState {
    k_ESNetSocketStateInvalid = 0,
    k_ESNetSocketStateConnected = 1,
    k_ESNetSocketStateInitiated = 10,
    k_ESNetSocketStateLocalCandidatesFound = 11,
    k_ESNetSocketStateReceivedRemoteCandidates = 12,
    k_ESNetSocketStateChallengeHandshake = 15,
    k_ESNetSocketStateDisconnecting = 21,
    k_ESNetSocketStateLocalDisconnect = 22,
    k_ESNetSocketStateTimeoutDuringConnect = 23,
    k_ESNetSocketStateRemoteEndDisconnected = 24,
    k_ESNetSocketStateConnectionBroken = 25
} ESNetSocketState;

typedef enum ESNetSocketConnectionType {
    k_ESNetSocketConnectionTypeNotConnected = 0,
    k_ESNetSocketConnectionTypeUDP = 1,
    k_ESNetSocketConnectionTypeUDPRelay = 2
} ESNetSocketConnectionType;

typedef enum EVRScreenshotType {
    k_EVRScreenshotType_None = 0,
    k_EVRScreenshotType_Mono = 1,
    k_EVRScreenshotType_Stereo = 2,
    k_EVRScreenshotType_MonoCubemap = 3,
    k_EVRScreenshotType_MonoPanorama = 4,
    k_EVRScreenshotType_StereoPanorama = 5
} EVRScreenshotType;

typedef enum AudioPlayback_Status {
    AudioPlayback_Undefined = 0,
    AudioPlayback_Playing = 1,
    AudioPlayback_Paused = 2,
    AudioPlayback_Idle = 3
} AudioPlayback_Status;

typedef enum EHTTPMethod {
    k_EHTTPMethodInvalid = 0,
    k_EHTTPMethodGET = 1,
    k_EHTTPMethodHEAD = 2,
    k_EHTTPMethodPOST = 3,
    k_EHTTPMethodPUT = 4,
    k_EHTTPMethodDELETE = 5,
    k_EHTTPMethodOPTIONS = 6,
    k_EHTTPMethodPATCH = 7
} EHTTPMethod;

typedef enum EHTTPStatusCode {
    k_EHTTPStatusCodeInvalid = 0,
    k_EHTTPStatusCode100Continue = 100,
    k_EHTTPStatusCode101SwitchingProtocols = 101,
    k_EHTTPStatusCode200OK = 200,
    k_EHTTPStatusCode201Created = 201,
    k_EHTTPStatusCode202Accepted = 202,
    k_EHTTPStatusCode203NonAuthoritative = 203,
    k_EHTTPStatusCode204NoContent = 204,
    k_EHTTPStatusCode205ResetContent = 205,
    k_EHTTPStatusCode206PartialContent = 206,
    k_EHTTPStatusCode300MultipleChoices = 300,
    k_EHTTPStatusCode301MovedPermanently = 301,
    k_EHTTPStatusCode302Found = 302,
    k_EHTTPStatusCode303SeeOther = 303,
    k_EHTTPStatusCode304NotModified = 304,
    k_EHTTPStatusCode305UseProxy = 305,
    k_EHTTPStatusCode307TemporaryRedirect = 307,
    k_EHTTPStatusCode308PermanentRedirect = 308,
    k_EHTTPStatusCode400BadRequest = 400,
    k_EHTTPStatusCode401Unauthorized = 401,
    k_EHTTPStatusCode402PaymentRequired = 402,
    k_EHTTPStatusCode403Forbidden = 403,
    k_EHTTPStatusCode404NotFound = 404,
    k_EHTTPStatusCode405MethodNotAllowed = 405,
    k_EHTTPStatusCode406NotAcceptable = 406,
    k_EHTTPStatusCode407ProxyAuthRequired = 407,
    k_EHTTPStatusCode408RequestTimeout = 408,
    k_EHTTPStatusCode409Conflict = 409,
    k_EHTTPStatusCode410Gone = 410,
    k_EHTTPStatusCode411LengthRequired = 411,
    k_EHTTPStatusCode412PreconditionFailed = 412,
    k_EHTTPStatusCode413RequestEntityTooLarge = 413,
    k_EHTTPStatusCode414RequestURITooLong = 414,
    k_EHTTPStatusCode415UnsupportedMediaType = 415,
    k_EHTTPStatusCode416RequestedRangeNotSatisfiable = 416,
    k_EHTTPStatusCode417ExpectationFailed = 417,
    k_EHTTPStatusCode4xxUnknown = 418,
    k_EHTTPStatusCode421MisdirectedRequest = 421,
    k_EHTTPStatusCode422UnprocessableContent = 422,
    k_EHTTPStatusCode423Locked = 423,
    k_EHTTPStatusCode424FailedDependency = 424,
    k_EHTTPStatusCode425TooEarly = 425,
    k_EHTTPStatusCode426UpgradeRequired = 426,
    k_EHTTPStatusCode428PreconditionRequired = 428,
    k_EHTTPStatusCode429TooManyRequests = 429,
    k_EHTTPStatusCode431RequestHeaderFieldsTooLarge = 431,
    k_EHTTPStatusCode444ConnectionClosed = 444,
    k_EHTTPStatusCode451UnavailableForLegalReasons = 451,
    k_EHTTPStatusCode500InternalServerError = 500,
    k_EHTTPStatusCode501NotImplemented = 501,
    k_EHTTPStatusCode502BadGateway = 502,
    k_EHTTPStatusCode503ServiceUnavailable = 503,
    k_EHTTPStatusCode504GatewayTimeout = 504,
    k_EHTTPStatusCode505HTTPVersionNotSupported = 505,
    k_EHTTPStatusCode506VariantAlsoNegotiates = 506,
    k_EHTTPStatusCode507InsufficientStorage = 507,
    k_EHTTPStatusCode508LoopDetected = 508,
    k_EHTTPStatusCode510NotExtended = 510,
    k_EHTTPStatusCode511NetworkAuthenticationRequired = 511,
    k_EHTTPStatusCode5xxUnknown = 599
} EHTTPStatusCode;

typedef enum EInputSourceMode {
    k_EInputSourceMode_None = 0,
    k_EInputSourceMode_Dpad = 1,
    k_EInputSourceMode_Buttons = 2,
    k_EInputSourceMode_FourButtons = 3,
    k_EInputSourceMode_AbsoluteMouse = 4,
    k_EInputSourceMode_RelativeMouse = 5,
    k_EInputSourceMode_JoystickMove = 6,
    k_EInputSourceMode_JoystickMouse = 7,
    k_EInputSourceMode_JoystickCamera = 8,
    k_EInputSourceMode_ScrollWheel = 9,
    k_EInputSourceMode_Trigger = 10,
    k_EInputSourceMode_TouchMenu = 11,
    k_EInputSourceMode_MouseJoystick = 12,
    k_EInputSourceMode_MouseRegion = 13,
    k_EInputSourceMode_RadialMenu = 14,
    k_EInputSourceMode_SingleButton = 15,
    k_EInputSourceMode_Switches = 16
} EInputSourceMode;

typedef enum EInputActionOrigin {
    k_EInputActionOrigin_None = 0,
    k_EInputActionOrigin_SteamController_A = 1,
    k_EInputActionOrigin_SteamController_B = 2,
    k_EInputActionOrigin_SteamController_X = 3,
    k_EInputActionOrigin_SteamController_Y = 4,
    k_EInputActionOrigin_SteamController_LeftBumper = 5,
    k_EInputActionOrigin_SteamController_RightBumper = 6,
    k_EInputActionOrigin_SteamController_LeftGrip = 7,
    k_EInputActionOrigin_SteamController_RightGrip = 8,
    k_EInputActionOrigin_SteamController_Start = 9,
    k_EInputActionOrigin_SteamController_Back = 10,
    k_EInputActionOrigin_SteamController_LeftPad_Touch = 11,
    k_EInputActionOrigin_SteamController_LeftPad_Swipe = 12,
    k_EInputActionOrigin_SteamController_LeftPad_Click = 13,
    k_EInputActionOrigin_SteamController_LeftPad_DPadNorth = 14,
    k_EInputActionOrigin_SteamController_LeftPad_DPadSouth = 15,
    k_EInputActionOrigin_SteamController_LeftPad_DPadWest = 16,
    k_EInputActionOrigin_SteamController_LeftPad_DPadEast = 17,
    k_EInputActionOrigin_SteamController_RightPad_Touch = 18,
    k_EInputActionOrigin_SteamController_RightPad_Swipe = 19,
    k_EInputActionOrigin_SteamController_RightPad_Click = 20,
    k_EInputActionOrigin_SteamController_RightPad_DPadNorth = 21,
    k_EInputActionOrigin_SteamController_RightPad_DPadSouth = 22,
    k_EInputActionOrigin_SteamController_RightPad_DPadWest = 23,
    k_EInputActionOrigin_SteamController_RightPad_DPadEast = 24,
    k_EInputActionOrigin_SteamController_LeftTrigger_Pull = 25,
    k_EInputActionOrigin_SteamController_LeftTrigger_Click = 26,
    k_EInputActionOrigin_SteamController_RightTrigger_Pull = 27,
    k_EInputActionOrigin_SteamController_RightTrigger_Click = 28,
    k_EInputActionOrigin_SteamController_LeftStick_Move = 29,
    k_EInputActionOrigin_SteamController_LeftStick_Click = 30,
    k_EInputActionOrigin_SteamController_LeftStick_DPadNorth = 31,
    k_EInputActionOrigin_SteamController_LeftStick_DPadSouth = 32,
    k_EInputActionOrigin_SteamController_LeftStick_DPadWest = 33,
    k_EInputActionOrigin_SteamController_LeftStick_DPadEast = 34,
    k_EInputActionOrigin_SteamController_Gyro_Move = 35,
    k_EInputActionOrigin_SteamController_Gyro_Pitch = 36,
    k_EInputActionOrigin_SteamController_Gyro_Yaw = 37,
    k_EInputActionOrigin_SteamController_Gyro_Roll = 38,
    k_EInputActionOrigin_SteamController_Reserved0 = 39,
    k_EInputActionOrigin_SteamController_Reserved1 = 40,
    k_EInputActionOrigin_SteamController_Reserved2 = 41,
    k_EInputActionOrigin_SteamController_Reserved3 = 42,
    k_EInputActionOrigin_SteamController_Reserved4 = 43,
    k_EInputActionOrigin_SteamController_Reserved5 = 44,
    k_EInputActionOrigin_SteamController_Reserved6 = 45,
    k_EInputActionOrigin_SteamController_Reserved7 = 46,
    k_EInputActionOrigin_SteamController_Reserved8 = 47,
    k_EInputActionOrigin_SteamController_Reserved9 = 48,
    k_EInputActionOrigin_SteamController_Reserved10 = 49,
    k_EInputActionOrigin_PS4_X = 50,
    k_EInputActionOrigin_PS4_Circle = 51,
    k_EInputActionOrigin_PS4_Triangle = 52,
    k_EInputActionOrigin_PS4_Square = 53,
    k_EInputActionOrigin_PS4_LeftBumper = 54,
    k_EInputActionOrigin_PS4_RightBumper = 55,
    k_EInputActionOrigin_PS4_Options = 56,
    k_EInputActionOrigin_PS4_Share = 57,
    k_EInputActionOrigin_PS4_LeftPad_Touch = 58,
    k_EInputActionOrigin_PS4_LeftPad_Swipe = 59,
    k_EInputActionOrigin_PS4_LeftPad_Click = 60,
    k_EInputActionOrigin_PS4_LeftPad_DPadNorth = 61,
    k_EInputActionOrigin_PS4_LeftPad_DPadSouth = 62,
    k_EInputActionOrigin_PS4_LeftPad_DPadWest = 63,
    k_EInputActionOrigin_PS4_LeftPad_DPadEast = 64,
    k_EInputActionOrigin_PS4_RightPad_Touch = 65,
    k_EInputActionOrigin_PS4_RightPad_Swipe = 66,
    k_EInputActionOrigin_PS4_RightPad_Click = 67,
    k_EInputActionOrigin_PS4_RightPad_DPadNorth = 68,
    k_EInputActionOrigin_PS4_RightPad_DPadSouth = 69,
    k_EInputActionOrigin_PS4_RightPad_DPadWest = 70,
    k_EInputActionOrigin_PS4_RightPad_DPadEast = 71,
    k_EInputActionOrigin_PS4_CenterPad_Touch = 72,
    k_EInputActionOrigin_PS4_CenterPad_Swipe = 73,
    k_EInputActionOrigin_PS4_CenterPad_Click = 74,
    k_EInputActionOrigin_PS4_CenterPad_DPadNorth = 75,
    k_EInputActionOrigin_PS4_CenterPad_DPadSouth = 76,
    k_EInputActionOrigin_PS4_CenterPad_DPadWest = 77,
    k_EInputActionOrigin_PS4_CenterPad_DPadEast = 78,
    k_EInputActionOrigin_PS4_LeftTrigger_Pull = 79,
    k_EInputActionOrigin_PS4_LeftTrigger_Click = 80,
    k_EInputActionOrigin_PS4_RightTrigger_Pull = 81,
    k_EInputActionOrigin_PS4_RightTrigger_Click = 82,
    k_EInputActionOrigin_PS4_LeftStick_Move = 83,
    k_EInputActionOrigin_PS4_LeftStick_Click = 84,
    k_EInputActionOrigin_PS4_LeftStick_DPadNorth = 85,
    k_EInputActionOrigin_PS4_LeftStick_DPadSouth = 86,
    k_EInputActionOrigin_PS4_LeftStick_DPadWest = 87,
    k_EInputActionOrigin_PS4_LeftStick_DPadEast = 88,
    k_EInputActionOrigin_PS4_RightStick_Move = 89,
    k_EInputActionOrigin_PS4_RightStick_Click = 90,
    k_EInputActionOrigin_PS4_RightStick_DPadNorth = 91,
    k_EInputActionOrigin_PS4_RightStick_DPadSouth = 92,
    k_EInputActionOrigin_PS4_RightStick_DPadWest = 93,
    k_EInputActionOrigin_PS4_RightStick_DPadEast = 94,
    k_EInputActionOrigin_PS4_DPad_North = 95,
    k_EInputActionOrigin_PS4_DPad_South = 96,
    k_EInputActionOrigin_PS4_DPad_West = 97,
    k_EInputActionOrigin_PS4_DPad_East = 98,
    k_EInputActionOrigin_PS4_Gyro_Move = 99,
    k_EInputActionOrigin_PS4_Gyro_Pitch = 100,
    k_EInputActionOrigin_PS4_Gyro_Yaw = 101,
    k_EInputActionOrigin_PS4_Gyro_Roll = 102,
    k_EInputActionOrigin_PS4_DPad_Move = 103,
    k_EInputActionOrigin_PS4_Reserved1 = 104,
    k_EInputActionOrigin_PS4_Reserved2 = 105,
    k_EInputActionOrigin_PS4_Reserved3 = 106,
    k_EInputActionOrigin_PS4_Reserved4 = 107,
    k_EInputActionOrigin_PS4_Reserved5 = 108,
    k_EInputActionOrigin_PS4_Reserved6 = 109,
    k_EInputActionOrigin_PS4_Reserved7 = 110,
    k_EInputActionOrigin_PS4_Reserved8 = 111,
    k_EInputActionOrigin_PS4_Reserved9 = 112,
    k_EInputActionOrigin_PS4_Reserved10 = 113,
    k_EInputActionOrigin_XBoxOne_A = 114,
    k_EInputActionOrigin_XBoxOne_B = 115,
    k_EInputActionOrigin_XBoxOne_X = 116,
    k_EInputActionOrigin_XBoxOne_Y = 117,
    k_EInputActionOrigin_XBoxOne_LeftBumper = 118,
    k_EInputActionOrigin_XBoxOne_RightBumper = 119,
    k_EInputActionOrigin_XBoxOne_Menu = 120,
    k_EInputActionOrigin_XBoxOne_View = 121,
    k_EInputActionOrigin_XBoxOne_LeftTrigger_Pull = 122,
    k_EInputActionOrigin_XBoxOne_LeftTrigger_Click = 123,
    k_EInputActionOrigin_XBoxOne_RightTrigger_Pull = 124,
    k_EInputActionOrigin_XBoxOne_RightTrigger_Click = 125,
    k_EInputActionOrigin_XBoxOne_LeftStick_Move = 126,
    k_EInputActionOrigin_XBoxOne_LeftStick_Click = 127,
    k_EInputActionOrigin_XBoxOne_LeftStick_DPadNorth = 128,
    k_EInputActionOrigin_XBoxOne_LeftStick_DPadSouth = 129,
    k_EInputActionOrigin_XBoxOne_LeftStick_DPadWest = 130,
    k_EInputActionOrigin_XBoxOne_LeftStick_DPadEast = 131,
    k_EInputActionOrigin_XBoxOne_RightStick_Move = 132,
    k_EInputActionOrigin_XBoxOne_RightStick_Click = 133,
    k_EInputActionOrigin_XBoxOne_RightStick_DPadNorth = 134,
    k_EInputActionOrigin_XBoxOne_RightStick_DPadSouth = 135,
    k_EInputActionOrigin_XBoxOne_RightStick_DPadWest = 136,
    k_EInputActionOrigin_XBoxOne_RightStick_DPadEast = 137,
    k_EInputActionOrigin_XBoxOne_DPad_North = 138,
    k_EInputActionOrigin_XBoxOne_DPad_South = 139,
    k_EInputActionOrigin_XBoxOne_DPad_West = 140,
    k_EInputActionOrigin_XBoxOne_DPad_East = 141,
    k_EInputActionOrigin_XBoxOne_DPad_Move = 142,
    k_EInputActionOrigin_XBoxOne_LeftGrip_Lower = 143,
    k_EInputActionOrigin_XBoxOne_LeftGrip_Upper = 144,
    k_EInputActionOrigin_XBoxOne_RightGrip_Lower = 145,
    k_EInputActionOrigin_XBoxOne_RightGrip_Upper = 146,
    k_EInputActionOrigin_XBoxOne_Share = 147,
    k_EInputActionOrigin_XBoxOne_Reserved6 = 148,
    k_EInputActionOrigin_XBoxOne_Reserved7 = 149,
    k_EInputActionOrigin_XBoxOne_Reserved8 = 150,
    k_EInputActionOrigin_XBoxOne_Reserved9 = 151,
    k_EInputActionOrigin_XBoxOne_Reserved10 = 152,
    k_EInputActionOrigin_XBox360_A = 153,
    k_EInputActionOrigin_XBox360_B = 154,
    k_EInputActionOrigin_XBox360_X = 155,
    k_EInputActionOrigin_XBox360_Y = 156,
    k_EInputActionOrigin_XBox360_LeftBumper = 157,
    k_EInputActionOrigin_XBox360_RightBumper = 158,
    k_EInputActionOrigin_XBox360_Start = 159,
    k_EInputActionOrigin_XBox360_Back = 160,
    k_EInputActionOrigin_XBox360_LeftTrigger_Pull = 161,
    k_EInputActionOrigin_XBox360_LeftTrigger_Click = 162,
    k_EInputActionOrigin_XBox360_RightTrigger_Pull = 163,
    k_EInputActionOrigin_XBox360_RightTrigger_Click = 164,
    k_EInputActionOrigin_XBox360_LeftStick_Move = 165,
    k_EInputActionOrigin_XBox360_LeftStick_Click = 166,
    k_EInputActionOrigin_XBox360_LeftStick_DPadNorth = 167,
    k_EInputActionOrigin_XBox360_LeftStick_DPadSouth = 168,
    k_EInputActionOrigin_XBox360_LeftStick_DPadWest = 169,
    k_EInputActionOrigin_XBox360_LeftStick_DPadEast = 170,
    k_EInputActionOrigin_XBox360_RightStick_Move = 171,
    k_EInputActionOrigin_XBox360_RightStick_Click = 172,
    k_EInputActionOrigin_XBox360_RightStick_DPadNorth = 173,
    k_EInputActionOrigin_XBox360_RightStick_DPadSouth = 174,
    k_EInputActionOrigin_XBox360_RightStick_DPadWest = 175,
    k_EInputActionOrigin_XBox360_RightStick_DPadEast = 176,
    k_EInputActionOrigin_XBox360_DPad_North = 177,
    k_EInputActionOrigin_XBox360_DPad_South = 178,
    k_EInputActionOrigin_XBox360_DPad_West = 179,
    k_EInputActionOrigin_XBox360_DPad_East = 180,
    k_EInputActionOrigin_XBox360_DPad_Move = 181,
    k_EInputActionOrigin_XBox360_Reserved1 = 182,
    k_EInputActionOrigin_XBox360_Reserved2 = 183,
    k_EInputActionOrigin_XBox360_Reserved3 = 184,
    k_EInputActionOrigin_XBox360_Reserved4 = 185,
    k_EInputActionOrigin_XBox360_Reserved5 = 186,
    k_EInputActionOrigin_XBox360_Reserved6 = 187,
    k_EInputActionOrigin_XBox360_Reserved7 = 188,
    k_EInputActionOrigin_XBox360_Reserved8 = 189,
    k_EInputActionOrigin_XBox360_Reserved9 = 190,
    k_EInputActionOrigin_XBox360_Reserved10 = 191,
    k_EInputActionOrigin_Switch_A = 192,
    k_EInputActionOrigin_Switch_B = 193,
    k_EInputActionOrigin_Switch_X = 194,
    k_EInputActionOrigin_Switch_Y = 195,
    k_EInputActionOrigin_Switch_LeftBumper = 196,
    k_EInputActionOrigin_Switch_RightBumper = 197,
    k_EInputActionOrigin_Switch_Plus = 198,
    k_EInputActionOrigin_Switch_Minus = 199,
    k_EInputActionOrigin_Switch_Capture = 200,
    k_EInputActionOrigin_Switch_LeftTrigger_Pull = 201,
    k_EInputActionOrigin_Switch_LeftTrigger_Click = 202,
    k_EInputActionOrigin_Switch_RightTrigger_Pull = 203,
    k_EInputActionOrigin_Switch_RightTrigger_Click = 204,
    k_EInputActionOrigin_Switch_LeftStick_Move = 205,
    k_EInputActionOrigin_Switch_LeftStick_Click = 206,
    k_EInputActionOrigin_Switch_LeftStick_DPadNorth = 207,
    k_EInputActionOrigin_Switch_LeftStick_DPadSouth = 208,
    k_EInputActionOrigin_Switch_LeftStick_DPadWest = 209,
    k_EInputActionOrigin_Switch_LeftStick_DPadEast = 210,
    k_EInputActionOrigin_Switch_RightStick_Move = 211,
    k_EInputActionOrigin_Switch_RightStick_Click = 212,
    k_EInputActionOrigin_Switch_RightStick_DPadNorth = 213,
    k_EInputActionOrigin_Switch_RightStick_DPadSouth = 214,
    k_EInputActionOrigin_Switch_RightStick_DPadWest = 215,
    k_EInputActionOrigin_Switch_RightStick_DPadEast = 216,
    k_EInputActionOrigin_Switch_DPad_North = 217,
    k_EInputActionOrigin_Switch_DPad_South = 218,
    k_EInputActionOrigin_Switch_DPad_West = 219,
    k_EInputActionOrigin_Switch_DPad_East = 220,
    k_EInputActionOrigin_Switch_ProGyro_Move = 221,
    k_EInputActionOrigin_Switch_ProGyro_Pitch = 222,
    k_EInputActionOrigin_Switch_ProGyro_Yaw = 223,
    k_EInputActionOrigin_Switch_ProGyro_Roll = 224,
    k_EInputActionOrigin_Switch_DPad_Move = 225,
    k_EInputActionOrigin_Switch_Reserved1 = 226,
    k_EInputActionOrigin_Switch_Reserved2 = 227,
    k_EInputActionOrigin_Switch_Reserved3 = 228,
    k_EInputActionOrigin_Switch_Reserved4 = 229,
    k_EInputActionOrigin_Switch_Reserved5 = 230,
    k_EInputActionOrigin_Switch_Reserved6 = 231,
    k_EInputActionOrigin_Switch_Reserved7 = 232,
    k_EInputActionOrigin_Switch_Reserved8 = 233,
    k_EInputActionOrigin_Switch_Reserved9 = 234,
    k_EInputActionOrigin_Switch_Reserved10 = 235,
    k_EInputActionOrigin_Switch_RightGyro_Move = 236,
    k_EInputActionOrigin_Switch_RightGyro_Pitch = 237,
    k_EInputActionOrigin_Switch_RightGyro_Yaw = 238,
    k_EInputActionOrigin_Switch_RightGyro_Roll = 239,
    k_EInputActionOrigin_Switch_LeftGyro_Move = 240,
    k_EInputActionOrigin_Switch_LeftGyro_Pitch = 241,
    k_EInputActionOrigin_Switch_LeftGyro_Yaw = 242,
    k_EInputActionOrigin_Switch_LeftGyro_Roll = 243,
    k_EInputActionOrigin_Switch_LeftGrip_Lower = 244,
    k_EInputActionOrigin_Switch_LeftGrip_Upper = 245,
    k_EInputActionOrigin_Switch_RightGrip_Lower = 246,
    k_EInputActionOrigin_Switch_RightGrip_Upper = 247,
    k_EInputActionOrigin_Switch_JoyConButton_N = 248,
    k_EInputActionOrigin_Switch_JoyConButton_E = 249,
    k_EInputActionOrigin_Switch_JoyConButton_S = 250,
    k_EInputActionOrigin_Switch_JoyConButton_W = 251,
    k_EInputActionOrigin_Switch_Reserved15 = 252,
    k_EInputActionOrigin_Switch_Reserved16 = 253,
    k_EInputActionOrigin_Switch_Reserved17 = 254,
    k_EInputActionOrigin_Switch_Reserved18 = 255,
    k_EInputActionOrigin_Switch_Reserved19 = 256,
    k_EInputActionOrigin_Switch_Reserved20 = 257,
    k_EInputActionOrigin_PS5_X = 258,
    k_EInputActionOrigin_PS5_Circle = 259,
    k_EInputActionOrigin_PS5_Triangle = 260,
    k_EInputActionOrigin_PS5_Square = 261,
    k_EInputActionOrigin_PS5_LeftBumper = 262,
    k_EInputActionOrigin_PS5_RightBumper = 263,
    k_EInputActionOrigin_PS5_Option = 264,
    k_EInputActionOrigin_PS5_Create = 265,
    k_EInputActionOrigin_PS5_Mute = 266,
    k_EInputActionOrigin_PS5_LeftPad_Touch = 267,
    k_EInputActionOrigin_PS5_LeftPad_Swipe = 268,
    k_EInputActionOrigin_PS5_LeftPad_Click = 269,
    k_EInputActionOrigin_PS5_LeftPad_DPadNorth = 270,
    k_EInputActionOrigin_PS5_LeftPad_DPadSouth = 271,
    k_EInputActionOrigin_PS5_LeftPad_DPadWest = 272,
    k_EInputActionOrigin_PS5_LeftPad_DPadEast = 273,
    k_EInputActionOrigin_PS5_RightPad_Touch = 274,
    k_EInputActionOrigin_PS5_RightPad_Swipe = 275,
    k_EInputActionOrigin_PS5_RightPad_Click = 276,
    k_EInputActionOrigin_PS5_RightPad_DPadNorth = 277,
    k_EInputActionOrigin_PS5_RightPad_DPadSouth = 278,
    k_EInputActionOrigin_PS5_RightPad_DPadWest = 279,
    k_EInputActionOrigin_PS5_RightPad_DPadEast = 280,
    k_EInputActionOrigin_PS5_CenterPad_Touch = 281,
    k_EInputActionOrigin_PS5_CenterPad_Swipe = 282,
    k_EInputActionOrigin_PS5_CenterPad_Click = 283,
    k_EInputActionOrigin_PS5_CenterPad_DPadNorth = 284,
    k_EInputActionOrigin_PS5_CenterPad_DPadSouth = 285,
    k_EInputActionOrigin_PS5_CenterPad_DPadWest = 286,
    k_EInputActionOrigin_PS5_CenterPad_DPadEast = 287,
    k_EInputActionOrigin_PS5_LeftTrigger_Pull = 288,
    k_EInputActionOrigin_PS5_LeftTrigger_Click = 289,
    k_EInputActionOrigin_PS5_RightTrigger_Pull = 290,
    k_EInputActionOrigin_PS5_RightTrigger_Click = 291,
    k_EInputActionOrigin_PS5_LeftStick_Move = 292,
    k_EInputActionOrigin_PS5_LeftStick_Click = 293,
    k_EInputActionOrigin_PS5_LeftStick_DPadNorth = 294,
    k_EInputActionOrigin_PS5_LeftStick_DPadSouth = 295,
    k_EInputActionOrigin_PS5_LeftStick_DPadWest = 296,
    k_EInputActionOrigin_PS5_LeftStick_DPadEast = 297,
    k_EInputActionOrigin_PS5_RightStick_Move = 298,
    k_EInputActionOrigin_PS5_RightStick_Click = 299,
    k_EInputActionOrigin_PS5_RightStick_DPadNorth = 300,
    k_EInputActionOrigin_PS5_RightStick_DPadSouth = 301,
    k_EInputActionOrigin_PS5_RightStick_DPadWest = 302,
    k_EInputActionOrigin_PS5_RightStick_DPadEast = 303,
    k_EInputActionOrigin_PS5_DPad_North = 304,
    k_EInputActionOrigin_PS5_DPad_South = 305,
    k_EInputActionOrigin_PS5_DPad_West = 306,
    k_EInputActionOrigin_PS5_DPad_East = 307,
    k_EInputActionOrigin_PS5_Gyro_Move = 308,
    k_EInputActionOrigin_PS5_Gyro_Pitch = 309,
    k_EInputActionOrigin_PS5_Gyro_Yaw = 310,
    k_EInputActionOrigin_PS5_Gyro_Roll = 311,
    k_EInputActionOrigin_PS5_DPad_Move = 312,
    k_EInputActionOrigin_PS5_LeftGrip = 313,
    k_EInputActionOrigin_PS5_RightGrip = 314,
    k_EInputActionOrigin_PS5_LeftFn = 315,
    k_EInputActionOrigin_PS5_RightFn = 316,
    k_EInputActionOrigin_PS5_Reserved5 = 317,
    k_EInputActionOrigin_PS5_Reserved6 = 318,
    k_EInputActionOrigin_PS5_Reserved7 = 319,
    k_EInputActionOrigin_PS5_Reserved8 = 320,
    k_EInputActionOrigin_PS5_Reserved9 = 321,
    k_EInputActionOrigin_PS5_Reserved10 = 322,
    k_EInputActionOrigin_PS5_Reserved11 = 323,
    k_EInputActionOrigin_PS5_Reserved12 = 324,
    k_EInputActionOrigin_PS5_Reserved13 = 325,
    k_EInputActionOrigin_PS5_Reserved14 = 326,
    k_EInputActionOrigin_PS5_Reserved15 = 327,
    k_EInputActionOrigin_PS5_Reserved16 = 328,
    k_EInputActionOrigin_PS5_Reserved17 = 329,
    k_EInputActionOrigin_PS5_Reserved18 = 330,
    k_EInputActionOrigin_PS5_Reserved19 = 331,
    k_EInputActionOrigin_PS5_Reserved20 = 332,
    k_EInputActionOrigin_SteamDeck_A = 333,
    k_EInputActionOrigin_SteamDeck_B = 334,
    k_EInputActionOrigin_SteamDeck_X = 335,
    k_EInputActionOrigin_SteamDeck_Y = 336,
    k_EInputActionOrigin_SteamDeck_L1 = 337,
    k_EInputActionOrigin_SteamDeck_R1 = 338,
    k_EInputActionOrigin_SteamDeck_Menu = 339,
    k_EInputActionOrigin_SteamDeck_View = 340,
    k_EInputActionOrigin_SteamDeck_LeftPad_Touch = 341,
    k_EInputActionOrigin_SteamDeck_LeftPad_Swipe = 342,
    k_EInputActionOrigin_SteamDeck_LeftPad_Click = 343,
    k_EInputActionOrigin_SteamDeck_LeftPad_DPadNorth = 344,
    k_EInputActionOrigin_SteamDeck_LeftPad_DPadSouth = 345,
    k_EInputActionOrigin_SteamDeck_LeftPad_DPadWest = 346,
    k_EInputActionOrigin_SteamDeck_LeftPad_DPadEast = 347,
    k_EInputActionOrigin_SteamDeck_RightPad_Touch = 348,
    k_EInputActionOrigin_SteamDeck_RightPad_Swipe = 349,
    k_EInputActionOrigin_SteamDeck_RightPad_Click = 350,
    k_EInputActionOrigin_SteamDeck_RightPad_DPadNorth = 351,
    k_EInputActionOrigin_SteamDeck_RightPad_DPadSouth = 352,
    k_EInputActionOrigin_SteamDeck_RightPad_DPadWest = 353,
    k_EInputActionOrigin_SteamDeck_RightPad_DPadEast = 354,
    k_EInputActionOrigin_SteamDeck_L2_SoftPull = 355,
    k_EInputActionOrigin_SteamDeck_L2 = 356,
    k_EInputActionOrigin_SteamDeck_R2_SoftPull = 357,
    k_EInputActionOrigin_SteamDeck_R2 = 358,
    k_EInputActionOrigin_SteamDeck_LeftStick_Move = 359,
    k_EInputActionOrigin_SteamDeck_L3 = 360,
    k_EInputActionOrigin_SteamDeck_LeftStick_DPadNorth = 361,
    k_EInputActionOrigin_SteamDeck_LeftStick_DPadSouth = 362,
    k_EInputActionOrigin_SteamDeck_LeftStick_DPadWest = 363,
    k_EInputActionOrigin_SteamDeck_LeftStick_DPadEast = 364,
    k_EInputActionOrigin_SteamDeck_LeftStick_Touch = 365,
    k_EInputActionOrigin_SteamDeck_RightStick_Move = 366,
    k_EInputActionOrigin_SteamDeck_R3 = 367,
    k_EInputActionOrigin_SteamDeck_RightStick_DPadNorth = 368,
    k_EInputActionOrigin_SteamDeck_RightStick_DPadSouth = 369,
    k_EInputActionOrigin_SteamDeck_RightStick_DPadWest = 370,
    k_EInputActionOrigin_SteamDeck_RightStick_DPadEast = 371,
    k_EInputActionOrigin_SteamDeck_RightStick_Touch = 372,
    k_EInputActionOrigin_SteamDeck_L4 = 373,
    k_EInputActionOrigin_SteamDeck_R4 = 374,
    k_EInputActionOrigin_SteamDeck_L5 = 375,
    k_EInputActionOrigin_SteamDeck_R5 = 376,
    k_EInputActionOrigin_SteamDeck_DPad_Move = 377,
    k_EInputActionOrigin_SteamDeck_DPad_North = 378,
    k_EInputActionOrigin_SteamDeck_DPad_South = 379,
    k_EInputActionOrigin_SteamDeck_DPad_West = 380,
    k_EInputActionOrigin_SteamDeck_DPad_East = 381,
    k_EInputActionOrigin_SteamDeck_Gyro_Move = 382,
    k_EInputActionOrigin_SteamDeck_Gyro_Pitch = 383,
    k_EInputActionOrigin_SteamDeck_Gyro_Yaw = 384,
    k_EInputActionOrigin_SteamDeck_Gyro_Roll = 385,
    k_EInputActionOrigin_SteamDeck_Reserved1 = 386,
    k_EInputActionOrigin_SteamDeck_Reserved2 = 387,
    k_EInputActionOrigin_SteamDeck_Reserved3 = 388,
    k_EInputActionOrigin_SteamDeck_Reserved4 = 389,
    k_EInputActionOrigin_SteamDeck_Reserved5 = 390,
    k_EInputActionOrigin_SteamDeck_Reserved6 = 391,
    k_EInputActionOrigin_SteamDeck_Reserved7 = 392,
    k_EInputActionOrigin_SteamDeck_Reserved8 = 393,
    k_EInputActionOrigin_SteamDeck_Reserved9 = 394,
    k_EInputActionOrigin_SteamDeck_Reserved10 = 395,
    k_EInputActionOrigin_SteamDeck_Reserved11 = 396,
    k_EInputActionOrigin_SteamDeck_Reserved12 = 397,
    k_EInputActionOrigin_SteamDeck_Reserved13 = 398,
    k_EInputActionOrigin_SteamDeck_Reserved14 = 399,
    k_EInputActionOrigin_SteamDeck_Reserved15 = 400,
    k_EInputActionOrigin_SteamDeck_Reserved16 = 401,
    k_EInputActionOrigin_SteamDeck_Reserved17 = 402,
    k_EInputActionOrigin_SteamDeck_Reserved18 = 403,
    k_EInputActionOrigin_SteamDeck_Reserved19 = 404,
    k_EInputActionOrigin_SteamDeck_Reserved20 = 405,
    k_EInputActionOrigin_Horipad_M1 = 406,
    k_EInputActionOrigin_Horipad_M2 = 407,
    k_EInputActionOrigin_Horipad_L4 = 408,
    k_EInputActionOrigin_Horipad_R4 = 409,
    k_EInputActionOrigin_LenovoLegionGo_A = 410,
    k_EInputActionOrigin_LenovoLegionGo_B = 411,
    k_EInputActionOrigin_LenovoLegionGo_X = 412,
    k_EInputActionOrigin_LenovoLegionGo_Y = 413,
    k_EInputActionOrigin_LenovoLegionGo_LB = 414,
    k_EInputActionOrigin_LenovoLegionGo_RB = 415,
    k_EInputActionOrigin_LenovoLegionGo_Menu = 416,
    k_EInputActionOrigin_LenovoLegionGo_View = 417,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_Touch = 418,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_Swipe = 419,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_Click = 420,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_DPadNorth = 421,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_DPadSouth = 422,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_DPadWest = 423,
    k_EInputActionOrigin_LenovoLegionGo_LeftPad_DPadEast = 424,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_Touch = 425,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_Swipe = 426,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_Click = 427,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_DPadNorth = 428,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_DPadSouth = 429,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_DPadWest = 430,
    k_EInputActionOrigin_LenovoLegionGo_RightPad_DPadEast = 431,
    k_EInputActionOrigin_LenovoLegionGo_LT_SoftPull = 432,
    k_EInputActionOrigin_LenovoLegionGo_LT = 433,
    k_EInputActionOrigin_LenovoLegionGo_RT_SoftPull = 434,
    k_EInputActionOrigin_LenovoLegionGo_RT = 435,
    k_EInputActionOrigin_LenovoLegionGo_LeftStick_Move = 436,
    k_EInputActionOrigin_LenovoLegionGo_LS = 437,
    k_EInputActionOrigin_LenovoLegionGo_LeftStick_DPadNorth = 438,
    k_EInputActionOrigin_LenovoLegionGo_LeftStick_DPadSouth = 439,
    k_EInputActionOrigin_LenovoLegionGo_LeftStick_DPadWest = 440,
    k_EInputActionOrigin_LenovoLegionGo_LeftStick_DPadEast = 441,
    k_EInputActionOrigin_LenovoLegionGo_RightStick_Move = 442,
    k_EInputActionOrigin_LenovoLegionGo_RS = 443,
    k_EInputActionOrigin_LenovoLegionGo_RightStick_DPadNorth = 444,
    k_EInputActionOrigin_LenovoLegionGo_RightStick_DPadSouth = 445,
    k_EInputActionOrigin_LenovoLegionGo_RightStick_DPadWest = 446,
    k_EInputActionOrigin_LenovoLegionGo_RightStick_DPadEast = 447,
    k_EInputActionOrigin_LenovoLegionGo_Y1 = 448,
    k_EInputActionOrigin_LenovoLegionGo_Y2 = 449,
    k_EInputActionOrigin_LenovoLegionGo_DPad_Move = 450,
    k_EInputActionOrigin_LenovoLegionGo_DPad_North = 451,
    k_EInputActionOrigin_LenovoLegionGo_DPad_South = 452,
    k_EInputActionOrigin_LenovoLegionGo_DPad_West = 453,
    k_EInputActionOrigin_LenovoLegionGo_DPad_East = 454,
    k_EInputActionOrigin_LenovoLegionGo_Gyro_Move = 455,
    k_EInputActionOrigin_LenovoLegionGo_Gyro_Pitch = 456,
    k_EInputActionOrigin_LenovoLegionGo_Gyro_Yaw = 457,
    k_EInputActionOrigin_LenovoLegionGo_Gyro_Roll = 458,
    k_EInputActionOrigin_LenovoLegionGo_Reserved1 = 459,
    k_EInputActionOrigin_LenovoLegionGo_Reserved2 = 460,
    k_EInputActionOrigin_LenovoLegionGo_Reserved3 = 461,
    k_EInputActionOrigin_LenovoLegionGo_Reserved4 = 462,
    k_EInputActionOrigin_LenovoLegionGo_Reserved5 = 463,
    k_EInputActionOrigin_LenovoLegionGo_Reserved6 = 464,
    k_EInputActionOrigin_LenovoLegionGo_Reserved7 = 465,
    k_EInputActionOrigin_LenovoLegionGo_Reserved8 = 466,
    k_EInputActionOrigin_LenovoLegionGo_Reserved9 = 467,
    k_EInputActionOrigin_LenovoLegionGo_Reserved10 = 468,
    k_EInputActionOrigin_LenovoLegionGo_Reserved11 = 469,
    k_EInputActionOrigin_LenovoLegionGo_Reserved12 = 470,
    k_EInputActionOrigin_LenovoLegionGo_Reserved13 = 471,
    k_EInputActionOrigin_LenovoLegionGo_Reserved14 = 472,
    k_EInputActionOrigin_LenovoLegionGo_Reserved15 = 473,
    k_EInputActionOrigin_LenovoLegionGo_Reserved16 = 474,
    k_EInputActionOrigin_LenovoLegionGo_Reserved17 = 475,
    k_EInputActionOrigin_LenovoLegionGo_Reserved18 = 476,
    k_EInputActionOrigin_LenovoLegionGo_Reserved19 = 477,
    k_EInputActionOrigin_LenovoLegionGo_Reserved20 = 478,
    k_EInputActionOrigin_Generic_L4 = 479,
    k_EInputActionOrigin_Generic_R4 = 480,
    k_EInputActionOrigin_Generic_L5 = 481,
    k_EInputActionOrigin_Generic_R5 = 482,
    k_EInputActionOrigin_Generic_PL = 483,
    k_EInputActionOrigin_Generic_PR = 484,
    k_EInputActionOrigin_Generic_C = 485,
    k_EInputActionOrigin_Generic_Z = 486,
    k_EInputActionOrigin_Generic_MISC1 = 487,
    k_EInputActionOrigin_Generic_MISC2 = 488,
    k_EInputActionOrigin_Generic_MISC3 = 489,
    k_EInputActionOrigin_Generic_MISC4 = 490,
    k_EInputActionOrigin_Generic_MISC5 = 491,
    k_EInputActionOrigin_Generic_MISC6 = 492,
    k_EInputActionOrigin_Generic_MISC7 = 493,
    k_EInputActionOrigin_Generic_MISC8 = 494,
    k_EInputActionOrigin_Count = 495,
    k_EInputActionOrigin_MaximumPossibleValue = 32767
} EInputActionOrigin;

typedef enum EXboxOrigin {
    k_EXboxOrigin_A = 0,
    k_EXboxOrigin_B = 1,
    k_EXboxOrigin_X = 2,
    k_EXboxOrigin_Y = 3,
    k_EXboxOrigin_LeftBumper = 4,
    k_EXboxOrigin_RightBumper = 5,
    k_EXboxOrigin_Menu = 6,
    k_EXboxOrigin_View = 7,
    k_EXboxOrigin_LeftTrigger_Pull = 8,
    k_EXboxOrigin_LeftTrigger_Click = 9,
    k_EXboxOrigin_RightTrigger_Pull = 10,
    k_EXboxOrigin_RightTrigger_Click = 11,
    k_EXboxOrigin_LeftStick_Move = 12,
    k_EXboxOrigin_LeftStick_Click = 13,
    k_EXboxOrigin_LeftStick_DPadNorth = 14,
    k_EXboxOrigin_LeftStick_DPadSouth = 15,
    k_EXboxOrigin_LeftStick_DPadWest = 16,
    k_EXboxOrigin_LeftStick_DPadEast = 17,
    k_EXboxOrigin_RightStick_Move = 18,
    k_EXboxOrigin_RightStick_Click = 19,
    k_EXboxOrigin_RightStick_DPadNorth = 20,
    k_EXboxOrigin_RightStick_DPadSouth = 21,
    k_EXboxOrigin_RightStick_DPadWest = 22,
    k_EXboxOrigin_RightStick_DPadEast = 23,
    k_EXboxOrigin_DPad_North = 24,
    k_EXboxOrigin_DPad_South = 25,
    k_EXboxOrigin_DPad_West = 26,
    k_EXboxOrigin_DPad_East = 27,
    k_EXboxOrigin_Count = 28
} EXboxOrigin;

typedef enum ESteamControllerPad {
    k_ESteamControllerPad_Left = 0,
    k_ESteamControllerPad_Right = 1
} ESteamControllerPad;

typedef enum EControllerHapticLocation {
    k_EControllerHapticLocation_Left = 1,
    k_EControllerHapticLocation_Right = 2,
    k_EControllerHapticLocation_Both = 3
} EControllerHapticLocation;

typedef enum EControllerHapticType {
    k_EControllerHapticType_Off = 0,
    k_EControllerHapticType_Tick = 1,
    k_EControllerHapticType_Click = 2
} EControllerHapticType;

typedef enum ESteamInputType {
    k_ESteamInputType_Unknown = 0,
    k_ESteamInputType_SteamController = 1,
    k_ESteamInputType_XBox360Controller = 2,
    k_ESteamInputType_XBoxOneController = 3,
    k_ESteamInputType_GenericGamepad = 4,
    k_ESteamInputType_PS4Controller = 5,
    k_ESteamInputType_AppleMFiController = 6,
    k_ESteamInputType_AndroidController = 7,
    k_ESteamInputType_SwitchJoyConPair = 8,
    k_ESteamInputType_SwitchJoyConSingle = 9,
    k_ESteamInputType_SwitchProController = 10,
    k_ESteamInputType_MobileTouch = 11,
    k_ESteamInputType_PS3Controller = 12,
    k_ESteamInputType_PS5Controller = 13,
    k_ESteamInputType_SteamDeckController = 14,
    k_ESteamInputType_Count = 15,
    k_ESteamInputType_MaximumPossibleValue = 255
} ESteamInputType;

typedef enum ESteamInputConfigurationEnableType {
    k_ESteamInputConfigurationEnableType_None = 0,
    k_ESteamInputConfigurationEnableType_Playstation = 1,
    k_ESteamInputConfigurationEnableType_Xbox = 2,
    k_ESteamInputConfigurationEnableType_Generic = 4,
    k_ESteamInputConfigurationEnableType_Switch = 8
} ESteamInputConfigurationEnableType;

typedef enum ESteamInputLEDFlag {
    k_ESteamInputLEDFlag_SetColor = 0,
    k_ESteamInputLEDFlag_RestoreUserDefault = 1
} ESteamInputLEDFlag;

typedef enum ESteamInputGlyphSize {
    k_ESteamInputGlyphSize_Small = 0,
    k_ESteamInputGlyphSize_Medium = 1,
    k_ESteamInputGlyphSize_Large = 2,
    k_ESteamInputGlyphSize_Count = 3
} ESteamInputGlyphSize;

typedef enum ESteamInputGlyphStyle {
    ESteamInputGlyphStyle_Knockout = 0,
    ESteamInputGlyphStyle_Light = 1,
    ESteamInputGlyphStyle_Dark = 2,
    ESteamInputGlyphStyle_NeutralColorABXY = 16,
    ESteamInputGlyphStyle_SolidABXY = 32
} ESteamInputGlyphStyle;

typedef enum ESteamInputActionEventType {
    ESteamInputActionEventType_DigitalAction = 0,
    ESteamInputActionEventType_AnalogAction = 1
} ESteamInputActionEventType;

typedef enum EControllerActionOrigin {
    k_EControllerActionOrigin_None = 0,
    k_EControllerActionOrigin_A = 1,
    k_EControllerActionOrigin_B = 2,
    k_EControllerActionOrigin_X = 3,
    k_EControllerActionOrigin_Y = 4,
    k_EControllerActionOrigin_LeftBumper = 5,
    k_EControllerActionOrigin_RightBumper = 6,
    k_EControllerActionOrigin_LeftGrip = 7,
    k_EControllerActionOrigin_RightGrip = 8,
    k_EControllerActionOrigin_Start = 9,
    k_EControllerActionOrigin_Back = 10,
    k_EControllerActionOrigin_LeftPad_Touch = 11,
    k_EControllerActionOrigin_LeftPad_Swipe = 12,
    k_EControllerActionOrigin_LeftPad_Click = 13,
    k_EControllerActionOrigin_LeftPad_DPadNorth = 14,
    k_EControllerActionOrigin_LeftPad_DPadSouth = 15,
    k_EControllerActionOrigin_LeftPad_DPadWest = 16,
    k_EControllerActionOrigin_LeftPad_DPadEast = 17,
    k_EControllerActionOrigin_RightPad_Touch = 18,
    k_EControllerActionOrigin_RightPad_Swipe = 19,
    k_EControllerActionOrigin_RightPad_Click = 20,
    k_EControllerActionOrigin_RightPad_DPadNorth = 21,
    k_EControllerActionOrigin_RightPad_DPadSouth = 22,
    k_EControllerActionOrigin_RightPad_DPadWest = 23,
    k_EControllerActionOrigin_RightPad_DPadEast = 24,
    k_EControllerActionOrigin_LeftTrigger_Pull = 25,
    k_EControllerActionOrigin_LeftTrigger_Click = 26,
    k_EControllerActionOrigin_RightTrigger_Pull = 27,
    k_EControllerActionOrigin_RightTrigger_Click = 28,
    k_EControllerActionOrigin_LeftStick_Move = 29,
    k_EControllerActionOrigin_LeftStick_Click = 30,
    k_EControllerActionOrigin_LeftStick_DPadNorth = 31,
    k_EControllerActionOrigin_LeftStick_DPadSouth = 32,
    k_EControllerActionOrigin_LeftStick_DPadWest = 33,
    k_EControllerActionOrigin_LeftStick_DPadEast = 34,
    k_EControllerActionOrigin_Gyro_Move = 35,
    k_EControllerActionOrigin_Gyro_Pitch = 36,
    k_EControllerActionOrigin_Gyro_Yaw = 37,
    k_EControllerActionOrigin_Gyro_Roll = 38,
    k_EControllerActionOrigin_PS4_X = 39,
    k_EControllerActionOrigin_PS4_Circle = 40,
    k_EControllerActionOrigin_PS4_Triangle = 41,
    k_EControllerActionOrigin_PS4_Square = 42,
    k_EControllerActionOrigin_PS4_LeftBumper = 43,
    k_EControllerActionOrigin_PS4_RightBumper = 44,
    k_EControllerActionOrigin_PS4_Options = 45,
    k_EControllerActionOrigin_PS4_Share = 46,
    k_EControllerActionOrigin_PS4_LeftPad_Touch = 47,
    k_EControllerActionOrigin_PS4_LeftPad_Swipe = 48,
    k_EControllerActionOrigin_PS4_LeftPad_Click = 49,
    k_EControllerActionOrigin_PS4_LeftPad_DPadNorth = 50,
    k_EControllerActionOrigin_PS4_LeftPad_DPadSouth = 51,
    k_EControllerActionOrigin_PS4_LeftPad_DPadWest = 52,
    k_EControllerActionOrigin_PS4_LeftPad_DPadEast = 53,
    k_EControllerActionOrigin_PS4_RightPad_Touch = 54,
    k_EControllerActionOrigin_PS4_RightPad_Swipe = 55,
    k_EControllerActionOrigin_PS4_RightPad_Click = 56,
    k_EControllerActionOrigin_PS4_RightPad_DPadNorth = 57,
    k_EControllerActionOrigin_PS4_RightPad_DPadSouth = 58,
    k_EControllerActionOrigin_PS4_RightPad_DPadWest = 59,
    k_EControllerActionOrigin_PS4_RightPad_DPadEast = 60,
    k_EControllerActionOrigin_PS4_CenterPad_Touch = 61,
    k_EControllerActionOrigin_PS4_CenterPad_Swipe = 62,
    k_EControllerActionOrigin_PS4_CenterPad_Click = 63,
    k_EControllerActionOrigin_PS4_CenterPad_DPadNorth = 64,
    k_EControllerActionOrigin_PS4_CenterPad_DPadSouth = 65,
    k_EControllerActionOrigin_PS4_CenterPad_DPadWest = 66,
    k_EControllerActionOrigin_PS4_CenterPad_DPadEast = 67,
    k_EControllerActionOrigin_PS4_LeftTrigger_Pull = 68,
    k_EControllerActionOrigin_PS4_LeftTrigger_Click = 69,
    k_EControllerActionOrigin_PS4_RightTrigger_Pull = 70,
    k_EControllerActionOrigin_PS4_RightTrigger_Click = 71,
    k_EControllerActionOrigin_PS4_LeftStick_Move = 72,
    k_EControllerActionOrigin_PS4_LeftStick_Click = 73,
    k_EControllerActionOrigin_PS4_LeftStick_DPadNorth = 74,
    k_EControllerActionOrigin_PS4_LeftStick_DPadSouth = 75,
    k_EControllerActionOrigin_PS4_LeftStick_DPadWest = 76,
    k_EControllerActionOrigin_PS4_LeftStick_DPadEast = 77,
    k_EControllerActionOrigin_PS4_RightStick_Move = 78,
    k_EControllerActionOrigin_PS4_RightStick_Click = 79,
    k_EControllerActionOrigin_PS4_RightStick_DPadNorth = 80,
    k_EControllerActionOrigin_PS4_RightStick_DPadSouth = 81,
    k_EControllerActionOrigin_PS4_RightStick_DPadWest = 82,
    k_EControllerActionOrigin_PS4_RightStick_DPadEast = 83,
    k_EControllerActionOrigin_PS4_DPad_North = 84,
    k_EControllerActionOrigin_PS4_DPad_South = 85,
    k_EControllerActionOrigin_PS4_DPad_West = 86,
    k_EControllerActionOrigin_PS4_DPad_East = 87,
    k_EControllerActionOrigin_PS4_Gyro_Move = 88,
    k_EControllerActionOrigin_PS4_Gyro_Pitch = 89,
    k_EControllerActionOrigin_PS4_Gyro_Yaw = 90,
    k_EControllerActionOrigin_PS4_Gyro_Roll = 91,
    k_EControllerActionOrigin_XBoxOne_A = 92,
    k_EControllerActionOrigin_XBoxOne_B = 93,
    k_EControllerActionOrigin_XBoxOne_X = 94,
    k_EControllerActionOrigin_XBoxOne_Y = 95,
    k_EControllerActionOrigin_XBoxOne_LeftBumper = 96,
    k_EControllerActionOrigin_XBoxOne_RightBumper = 97,
    k_EControllerActionOrigin_XBoxOne_Menu = 98,
    k_EControllerActionOrigin_XBoxOne_View = 99,
    k_EControllerActionOrigin_XBoxOne_LeftTrigger_Pull = 100,
    k_EControllerActionOrigin_XBoxOne_LeftTrigger_Click = 101,
    k_EControllerActionOrigin_XBoxOne_RightTrigger_Pull = 102,
    k_EControllerActionOrigin_XBoxOne_RightTrigger_Click = 103,
    k_EControllerActionOrigin_XBoxOne_LeftStick_Move = 104,
    k_EControllerActionOrigin_XBoxOne_LeftStick_Click = 105,
    k_EControllerActionOrigin_XBoxOne_LeftStick_DPadNorth = 106,
    k_EControllerActionOrigin_XBoxOne_LeftStick_DPadSouth = 107,
    k_EControllerActionOrigin_XBoxOne_LeftStick_DPadWest = 108,
    k_EControllerActionOrigin_XBoxOne_LeftStick_DPadEast = 109,
    k_EControllerActionOrigin_XBoxOne_RightStick_Move = 110,
    k_EControllerActionOrigin_XBoxOne_RightStick_Click = 111,
    k_EControllerActionOrigin_XBoxOne_RightStick_DPadNorth = 112,
    k_EControllerActionOrigin_XBoxOne_RightStick_DPadSouth = 113,
    k_EControllerActionOrigin_XBoxOne_RightStick_DPadWest = 114,
    k_EControllerActionOrigin_XBoxOne_RightStick_DPadEast = 115,
    k_EControllerActionOrigin_XBoxOne_DPad_North = 116,
    k_EControllerActionOrigin_XBoxOne_DPad_South = 117,
    k_EControllerActionOrigin_XBoxOne_DPad_West = 118,
    k_EControllerActionOrigin_XBoxOne_DPad_East = 119,
    k_EControllerActionOrigin_XBox360_A = 120,
    k_EControllerActionOrigin_XBox360_B = 121,
    k_EControllerActionOrigin_XBox360_X = 122,
    k_EControllerActionOrigin_XBox360_Y = 123,
    k_EControllerActionOrigin_XBox360_LeftBumper = 124,
    k_EControllerActionOrigin_XBox360_RightBumper = 125,
    k_EControllerActionOrigin_XBox360_Start = 126,
    k_EControllerActionOrigin_XBox360_Back = 127,
    k_EControllerActionOrigin_XBox360_LeftTrigger_Pull = 128,
    k_EControllerActionOrigin_XBox360_LeftTrigger_Click = 129,
    k_EControllerActionOrigin_XBox360_RightTrigger_Pull = 130,
    k_EControllerActionOrigin_XBox360_RightTrigger_Click = 131,
    k_EControllerActionOrigin_XBox360_LeftStick_Move = 132,
    k_EControllerActionOrigin_XBox360_LeftStick_Click = 133,
    k_EControllerActionOrigin_XBox360_LeftStick_DPadNorth = 134,
    k_EControllerActionOrigin_XBox360_LeftStick_DPadSouth = 135,
    k_EControllerActionOrigin_XBox360_LeftStick_DPadWest = 136,
    k_EControllerActionOrigin_XBox360_LeftStick_DPadEast = 137,
    k_EControllerActionOrigin_XBox360_RightStick_Move = 138,
    k_EControllerActionOrigin_XBox360_RightStick_Click = 139,
    k_EControllerActionOrigin_XBox360_RightStick_DPadNorth = 140,
    k_EControllerActionOrigin_XBox360_RightStick_DPadSouth = 141,
    k_EControllerActionOrigin_XBox360_RightStick_DPadWest = 142,
    k_EControllerActionOrigin_XBox360_RightStick_DPadEast = 143,
    k_EControllerActionOrigin_XBox360_DPad_North = 144,
    k_EControllerActionOrigin_XBox360_DPad_South = 145,
    k_EControllerActionOrigin_XBox360_DPad_West = 146,
    k_EControllerActionOrigin_XBox360_DPad_East = 147,
    k_EControllerActionOrigin_SteamV2_A = 148,
    k_EControllerActionOrigin_SteamV2_B = 149,
    k_EControllerActionOrigin_SteamV2_X = 150,
    k_EControllerActionOrigin_SteamV2_Y = 151,
    k_EControllerActionOrigin_SteamV2_LeftBumper = 152,
    k_EControllerActionOrigin_SteamV2_RightBumper = 153,
    k_EControllerActionOrigin_SteamV2_LeftGrip_Lower = 154,
    k_EControllerActionOrigin_SteamV2_LeftGrip_Upper = 155,
    k_EControllerActionOrigin_SteamV2_RightGrip_Lower = 156,
    k_EControllerActionOrigin_SteamV2_RightGrip_Upper = 157,
    k_EControllerActionOrigin_SteamV2_LeftBumper_Pressure = 158,
    k_EControllerActionOrigin_SteamV2_RightBumper_Pressure = 159,
    k_EControllerActionOrigin_SteamV2_LeftGrip_Pressure = 160,
    k_EControllerActionOrigin_SteamV2_RightGrip_Pressure = 161,
    k_EControllerActionOrigin_SteamV2_LeftGrip_Upper_Pressure = 162,
    k_EControllerActionOrigin_SteamV2_RightGrip_Upper_Pressure = 163,
    k_EControllerActionOrigin_SteamV2_Start = 164,
    k_EControllerActionOrigin_SteamV2_Back = 165,
    k_EControllerActionOrigin_SteamV2_LeftPad_Touch = 166,
    k_EControllerActionOrigin_SteamV2_LeftPad_Swipe = 167,
    k_EControllerActionOrigin_SteamV2_LeftPad_Click = 168,
    k_EControllerActionOrigin_SteamV2_LeftPad_Pressure = 169,
    k_EControllerActionOrigin_SteamV2_LeftPad_DPadNorth = 170,
    k_EControllerActionOrigin_SteamV2_LeftPad_DPadSouth = 171,
    k_EControllerActionOrigin_SteamV2_LeftPad_DPadWest = 172,
    k_EControllerActionOrigin_SteamV2_LeftPad_DPadEast = 173,
    k_EControllerActionOrigin_SteamV2_RightPad_Touch = 174,
    k_EControllerActionOrigin_SteamV2_RightPad_Swipe = 175,
    k_EControllerActionOrigin_SteamV2_RightPad_Click = 176,
    k_EControllerActionOrigin_SteamV2_RightPad_Pressure = 177,
    k_EControllerActionOrigin_SteamV2_RightPad_DPadNorth = 178,
    k_EControllerActionOrigin_SteamV2_RightPad_DPadSouth = 179,
    k_EControllerActionOrigin_SteamV2_RightPad_DPadWest = 180,
    k_EControllerActionOrigin_SteamV2_RightPad_DPadEast = 181,
    k_EControllerActionOrigin_SteamV2_LeftTrigger_Pull = 182,
    k_EControllerActionOrigin_SteamV2_LeftTrigger_Click = 183,
    k_EControllerActionOrigin_SteamV2_RightTrigger_Pull = 184,
    k_EControllerActionOrigin_SteamV2_RightTrigger_Click = 185,
    k_EControllerActionOrigin_SteamV2_LeftStick_Move = 186,
    k_EControllerActionOrigin_SteamV2_LeftStick_Click = 187,
    k_EControllerActionOrigin_SteamV2_LeftStick_DPadNorth = 188,
    k_EControllerActionOrigin_SteamV2_LeftStick_DPadSouth = 189,
    k_EControllerActionOrigin_SteamV2_LeftStick_DPadWest = 190,
    k_EControllerActionOrigin_SteamV2_LeftStick_DPadEast = 191,
    k_EControllerActionOrigin_SteamV2_Gyro_Move = 192,
    k_EControllerActionOrigin_SteamV2_Gyro_Pitch = 193,
    k_EControllerActionOrigin_SteamV2_Gyro_Yaw = 194,
    k_EControllerActionOrigin_SteamV2_Gyro_Roll = 195,
    k_EControllerActionOrigin_Switch_A = 196,
    k_EControllerActionOrigin_Switch_B = 197,
    k_EControllerActionOrigin_Switch_X = 198,
    k_EControllerActionOrigin_Switch_Y = 199,
    k_EControllerActionOrigin_Switch_LeftBumper = 200,
    k_EControllerActionOrigin_Switch_RightBumper = 201,
    k_EControllerActionOrigin_Switch_Plus = 202,
    k_EControllerActionOrigin_Switch_Minus = 203,
    k_EControllerActionOrigin_Switch_Capture = 204,
    k_EControllerActionOrigin_Switch_LeftTrigger_Pull = 205,
    k_EControllerActionOrigin_Switch_LeftTrigger_Click = 206,
    k_EControllerActionOrigin_Switch_RightTrigger_Pull = 207,
    k_EControllerActionOrigin_Switch_RightTrigger_Click = 208,
    k_EControllerActionOrigin_Switch_LeftStick_Move = 209,
    k_EControllerActionOrigin_Switch_LeftStick_Click = 210,
    k_EControllerActionOrigin_Switch_LeftStick_DPadNorth = 211,
    k_EControllerActionOrigin_Switch_LeftStick_DPadSouth = 212,
    k_EControllerActionOrigin_Switch_LeftStick_DPadWest = 213,
    k_EControllerActionOrigin_Switch_LeftStick_DPadEast = 214,
    k_EControllerActionOrigin_Switch_RightStick_Move = 215,
    k_EControllerActionOrigin_Switch_RightStick_Click = 216,
    k_EControllerActionOrigin_Switch_RightStick_DPadNorth = 217,
    k_EControllerActionOrigin_Switch_RightStick_DPadSouth = 218,
    k_EControllerActionOrigin_Switch_RightStick_DPadWest = 219,
    k_EControllerActionOrigin_Switch_RightStick_DPadEast = 220,
    k_EControllerActionOrigin_Switch_DPad_North = 221,
    k_EControllerActionOrigin_Switch_DPad_South = 222,
    k_EControllerActionOrigin_Switch_DPad_West = 223,
    k_EControllerActionOrigin_Switch_DPad_East = 224,
    k_EControllerActionOrigin_Switch_ProGyro_Move = 225,
    k_EControllerActionOrigin_Switch_ProGyro_Pitch = 226,
    k_EControllerActionOrigin_Switch_ProGyro_Yaw = 227,
    k_EControllerActionOrigin_Switch_ProGyro_Roll = 228,
    k_EControllerActionOrigin_Switch_RightGyro_Move = 229,
    k_EControllerActionOrigin_Switch_RightGyro_Pitch = 230,
    k_EControllerActionOrigin_Switch_RightGyro_Yaw = 231,
    k_EControllerActionOrigin_Switch_RightGyro_Roll = 232,
    k_EControllerActionOrigin_Switch_LeftGyro_Move = 233,
    k_EControllerActionOrigin_Switch_LeftGyro_Pitch = 234,
    k_EControllerActionOrigin_Switch_LeftGyro_Yaw = 235,
    k_EControllerActionOrigin_Switch_LeftGyro_Roll = 236,
    k_EControllerActionOrigin_Switch_LeftGrip_Lower = 237,
    k_EControllerActionOrigin_Switch_LeftGrip_Upper = 238,
    k_EControllerActionOrigin_Switch_RightGrip_Lower = 239,
    k_EControllerActionOrigin_Switch_RightGrip_Upper = 240,
    k_EControllerActionOrigin_PS4_DPad_Move = 241,
    k_EControllerActionOrigin_XBoxOne_DPad_Move = 242,
    k_EControllerActionOrigin_XBox360_DPad_Move = 243,
    k_EControllerActionOrigin_Switch_DPad_Move = 244,
    k_EControllerActionOrigin_PS5_X = 245,
    k_EControllerActionOrigin_PS5_Circle = 246,
    k_EControllerActionOrigin_PS5_Triangle = 247,
    k_EControllerActionOrigin_PS5_Square = 248,
    k_EControllerActionOrigin_PS5_LeftBumper = 249,
    k_EControllerActionOrigin_PS5_RightBumper = 250,
    k_EControllerActionOrigin_PS5_Option = 251,
    k_EControllerActionOrigin_PS5_Create = 252,
    k_EControllerActionOrigin_PS5_Mute = 253,
    k_EControllerActionOrigin_PS5_LeftPad_Touch = 254,
    k_EControllerActionOrigin_PS5_LeftPad_Swipe = 255,
    k_EControllerActionOrigin_PS5_LeftPad_Click = 256,
    k_EControllerActionOrigin_PS5_LeftPad_DPadNorth = 257,
    k_EControllerActionOrigin_PS5_LeftPad_DPadSouth = 258,
    k_EControllerActionOrigin_PS5_LeftPad_DPadWest = 259,
    k_EControllerActionOrigin_PS5_LeftPad_DPadEast = 260,
    k_EControllerActionOrigin_PS5_RightPad_Touch = 261,
    k_EControllerActionOrigin_PS5_RightPad_Swipe = 262,
    k_EControllerActionOrigin_PS5_RightPad_Click = 263,
    k_EControllerActionOrigin_PS5_RightPad_DPadNorth = 264,
    k_EControllerActionOrigin_PS5_RightPad_DPadSouth = 265,
    k_EControllerActionOrigin_PS5_RightPad_DPadWest = 266,
    k_EControllerActionOrigin_PS5_RightPad_DPadEast = 267,
    k_EControllerActionOrigin_PS5_CenterPad_Touch = 268,
    k_EControllerActionOrigin_PS5_CenterPad_Swipe = 269,
    k_EControllerActionOrigin_PS5_CenterPad_Click = 270,
    k_EControllerActionOrigin_PS5_CenterPad_DPadNorth = 271,
    k_EControllerActionOrigin_PS5_CenterPad_DPadSouth = 272,
    k_EControllerActionOrigin_PS5_CenterPad_DPadWest = 273,
    k_EControllerActionOrigin_PS5_CenterPad_DPadEast = 274,
    k_EControllerActionOrigin_PS5_LeftTrigger_Pull = 275,
    k_EControllerActionOrigin_PS5_LeftTrigger_Click = 276,
    k_EControllerActionOrigin_PS5_RightTrigger_Pull = 277,
    k_EControllerActionOrigin_PS5_RightTrigger_Click = 278,
    k_EControllerActionOrigin_PS5_LeftStick_Move = 279,
    k_EControllerActionOrigin_PS5_LeftStick_Click = 280,
    k_EControllerActionOrigin_PS5_LeftStick_DPadNorth = 281,
    k_EControllerActionOrigin_PS5_LeftStick_DPadSouth = 282,
    k_EControllerActionOrigin_PS5_LeftStick_DPadWest = 283,
    k_EControllerActionOrigin_PS5_LeftStick_DPadEast = 284,
    k_EControllerActionOrigin_PS5_RightStick_Move = 285,
    k_EControllerActionOrigin_PS5_RightStick_Click = 286,
    k_EControllerActionOrigin_PS5_RightStick_DPadNorth = 287,
    k_EControllerActionOrigin_PS5_RightStick_DPadSouth = 288,
    k_EControllerActionOrigin_PS5_RightStick_DPadWest = 289,
    k_EControllerActionOrigin_PS5_RightStick_DPadEast = 290,
    k_EControllerActionOrigin_PS5_DPad_Move = 291,
    k_EControllerActionOrigin_PS5_DPad_North = 292,
    k_EControllerActionOrigin_PS5_DPad_South = 293,
    k_EControllerActionOrigin_PS5_DPad_West = 294,
    k_EControllerActionOrigin_PS5_DPad_East = 295,
    k_EControllerActionOrigin_PS5_Gyro_Move = 296,
    k_EControllerActionOrigin_PS5_Gyro_Pitch = 297,
    k_EControllerActionOrigin_PS5_Gyro_Yaw = 298,
    k_EControllerActionOrigin_PS5_Gyro_Roll = 299,
    k_EControllerActionOrigin_XBoxOne_LeftGrip_Lower = 300,
    k_EControllerActionOrigin_XBoxOne_LeftGrip_Upper = 301,
    k_EControllerActionOrigin_XBoxOne_RightGrip_Lower = 302,
    k_EControllerActionOrigin_XBoxOne_RightGrip_Upper = 303,
    k_EControllerActionOrigin_XBoxOne_Share = 304,
    k_EControllerActionOrigin_SteamDeck_A = 305,
    k_EControllerActionOrigin_SteamDeck_B = 306,
    k_EControllerActionOrigin_SteamDeck_X = 307,
    k_EControllerActionOrigin_SteamDeck_Y = 308,
    k_EControllerActionOrigin_SteamDeck_L1 = 309,
    k_EControllerActionOrigin_SteamDeck_R1 = 310,
    k_EControllerActionOrigin_SteamDeck_Menu = 311,
    k_EControllerActionOrigin_SteamDeck_View = 312,
    k_EControllerActionOrigin_SteamDeck_LeftPad_Touch = 313,
    k_EControllerActionOrigin_SteamDeck_LeftPad_Swipe = 314,
    k_EControllerActionOrigin_SteamDeck_LeftPad_Click = 315,
    k_EControllerActionOrigin_SteamDeck_LeftPad_DPadNorth = 316,
    k_EControllerActionOrigin_SteamDeck_LeftPad_DPadSouth = 317,
    k_EControllerActionOrigin_SteamDeck_LeftPad_DPadWest = 318,
    k_EControllerActionOrigin_SteamDeck_LeftPad_DPadEast = 319,
    k_EControllerActionOrigin_SteamDeck_RightPad_Touch = 320,
    k_EControllerActionOrigin_SteamDeck_RightPad_Swipe = 321,
    k_EControllerActionOrigin_SteamDeck_RightPad_Click = 322,
    k_EControllerActionOrigin_SteamDeck_RightPad_DPadNorth = 323,
    k_EControllerActionOrigin_SteamDeck_RightPad_DPadSouth = 324,
    k_EControllerActionOrigin_SteamDeck_RightPad_DPadWest = 325,
    k_EControllerActionOrigin_SteamDeck_RightPad_DPadEast = 326,
    k_EControllerActionOrigin_SteamDeck_L2_SoftPull = 327,
    k_EControllerActionOrigin_SteamDeck_L2 = 328,
    k_EControllerActionOrigin_SteamDeck_R2_SoftPull = 329,
    k_EControllerActionOrigin_SteamDeck_R2 = 330,
    k_EControllerActionOrigin_SteamDeck_LeftStick_Move = 331,
    k_EControllerActionOrigin_SteamDeck_L3 = 332,
    k_EControllerActionOrigin_SteamDeck_LeftStick_DPadNorth = 333,
    k_EControllerActionOrigin_SteamDeck_LeftStick_DPadSouth = 334,
    k_EControllerActionOrigin_SteamDeck_LeftStick_DPadWest = 335,
    k_EControllerActionOrigin_SteamDeck_LeftStick_DPadEast = 336,
    k_EControllerActionOrigin_SteamDeck_LeftStick_Touch = 337,
    k_EControllerActionOrigin_SteamDeck_RightStick_Move = 338,
    k_EControllerActionOrigin_SteamDeck_R3 = 339,
    k_EControllerActionOrigin_SteamDeck_RightStick_DPadNorth = 340,
    k_EControllerActionOrigin_SteamDeck_RightStick_DPadSouth = 341,
    k_EControllerActionOrigin_SteamDeck_RightStick_DPadWest = 342,
    k_EControllerActionOrigin_SteamDeck_RightStick_DPadEast = 343,
    k_EControllerActionOrigin_SteamDeck_RightStick_Touch = 344,
    k_EControllerActionOrigin_SteamDeck_L4 = 345,
    k_EControllerActionOrigin_SteamDeck_R4 = 346,
    k_EControllerActionOrigin_SteamDeck_L5 = 347,
    k_EControllerActionOrigin_SteamDeck_R5 = 348,
    k_EControllerActionOrigin_SteamDeck_DPad_Move = 349,
    k_EControllerActionOrigin_SteamDeck_DPad_North = 350,
    k_EControllerActionOrigin_SteamDeck_DPad_South = 351,
    k_EControllerActionOrigin_SteamDeck_DPad_West = 352,
    k_EControllerActionOrigin_SteamDeck_DPad_East = 353,
    k_EControllerActionOrigin_SteamDeck_Gyro_Move = 354,
    k_EControllerActionOrigin_SteamDeck_Gyro_Pitch = 355,
    k_EControllerActionOrigin_SteamDeck_Gyro_Yaw = 356,
    k_EControllerActionOrigin_SteamDeck_Gyro_Roll = 357,
    k_EControllerActionOrigin_SteamDeck_Reserved1 = 358,
    k_EControllerActionOrigin_SteamDeck_Reserved2 = 359,
    k_EControllerActionOrigin_SteamDeck_Reserved3 = 360,
    k_EControllerActionOrigin_SteamDeck_Reserved4 = 361,
    k_EControllerActionOrigin_SteamDeck_Reserved5 = 362,
    k_EControllerActionOrigin_SteamDeck_Reserved6 = 363,
    k_EControllerActionOrigin_SteamDeck_Reserved7 = 364,
    k_EControllerActionOrigin_SteamDeck_Reserved8 = 365,
    k_EControllerActionOrigin_SteamDeck_Reserved9 = 366,
    k_EControllerActionOrigin_SteamDeck_Reserved10 = 367,
    k_EControllerActionOrigin_SteamDeck_Reserved11 = 368,
    k_EControllerActionOrigin_SteamDeck_Reserved12 = 369,
    k_EControllerActionOrigin_SteamDeck_Reserved13 = 370,
    k_EControllerActionOrigin_SteamDeck_Reserved14 = 371,
    k_EControllerActionOrigin_SteamDeck_Reserved15 = 372,
    k_EControllerActionOrigin_SteamDeck_Reserved16 = 373,
    k_EControllerActionOrigin_SteamDeck_Reserved17 = 374,
    k_EControllerActionOrigin_SteamDeck_Reserved18 = 375,
    k_EControllerActionOrigin_SteamDeck_Reserved19 = 376,
    k_EControllerActionOrigin_SteamDeck_Reserved20 = 377,
    k_EControllerActionOrigin_Switch_JoyConButton_N = 378,
    k_EControllerActionOrigin_Switch_JoyConButton_E = 379,
    k_EControllerActionOrigin_Switch_JoyConButton_S = 380,
    k_EControllerActionOrigin_Switch_JoyConButton_W = 381,
    k_EControllerActionOrigin_PS5_LeftGrip = 382,
    k_EControllerActionOrigin_PS5_RightGrip = 383,
    k_EControllerActionOrigin_PS5_LeftFn = 384,
    k_EControllerActionOrigin_PS5_RightFn = 385,
    k_EControllerActionOrigin_Horipad_M1 = 386,
    k_EControllerActionOrigin_Horipad_M2 = 387,
    k_EControllerActionOrigin_Horipad_L4 = 388,
    k_EControllerActionOrigin_Horipad_R4 = 389,
    k_EControllerActionOrigin_LenovoLegionGo_A = 390,
    k_EControllerActionOrigin_LenovoLegionGo_B = 391,
    k_EControllerActionOrigin_LenovoLegionGo_X = 392,
    k_EControllerActionOrigin_LenovoLegionGo_Y = 393,
    k_EControllerActionOrigin_LenovoLegionGo_LB = 394,
    k_EControllerActionOrigin_LenovoLegionGo_RB = 395,
    k_EControllerActionOrigin_LenovoLegionGo_Menu = 396,
    k_EControllerActionOrigin_LenovoLegionGo_View = 397,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_Touch = 398,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_Swipe = 399,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_Click = 400,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_DPadNorth = 401,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_DPadSouth = 402,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_DPadWest = 403,
    k_EControllerActionOrigin_LenovoLegionGo_LeftPad_DPadEast = 404,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_Touch = 405,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_Swipe = 406,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_Click = 407,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_DPadNorth = 408,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_DPadSouth = 409,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_DPadWest = 410,
    k_EControllerActionOrigin_LenovoLegionGo_RightPad_DPadEast = 411,
    k_EControllerActionOrigin_LenovoLegionGo_LT_SoftPull = 412,
    k_EControllerActionOrigin_LenovoLegionGo_LT = 413,
    k_EControllerActionOrigin_LenovoLegionGo_RT_SoftPull = 414,
    k_EControllerActionOrigin_LenovoLegionGo_RT = 415,
    k_EControllerActionOrigin_LenovoLegionGo_LeftStick_Move = 416,
    k_EControllerActionOrigin_LenovoLegionGo_LS = 417,
    k_EControllerActionOrigin_LenovoLegionGo_LeftStick_DPadNorth = 418,
    k_EControllerActionOrigin_LenovoLegionGo_LeftStick_DPadSouth = 419,
    k_EControllerActionOrigin_LenovoLegionGo_LeftStick_DPadWest = 420,
    k_EControllerActionOrigin_LenovoLegionGo_LeftStick_DPadEast = 421,
    k_EControllerActionOrigin_LenovoLegionGo_RightStick_Move = 422,
    k_EControllerActionOrigin_LenovoLegionGo_RS = 423,
    k_EControllerActionOrigin_LenovoLegionGo_RightStick_DPadNorth = 424,
    k_EControllerActionOrigin_LenovoLegionGo_RightStick_DPadSouth = 425,
    k_EControllerActionOrigin_LenovoLegionGo_RightStick_DPadWest = 426,
    k_EControllerActionOrigin_LenovoLegionGo_RightStick_DPadEast = 427,
    k_EControllerActionOrigin_LenovoLegionGo_Y1 = 428,
    k_EControllerActionOrigin_LenovoLegionGo_Y2 = 429,
    k_EControllerActionOrigin_LenovoLegionGo_DPad_Move = 430,
    k_EControllerActionOrigin_LenovoLegionGo_DPad_North = 431,
    k_EControllerActionOrigin_LenovoLegionGo_DPad_South = 432,
    k_EControllerActionOrigin_LenovoLegionGo_DPad_West = 433,
    k_EControllerActionOrigin_LenovoLegionGo_DPad_East = 434,
    k_EControllerActionOrigin_LenovoLegionGo_Gyro_Move = 435,
    k_EControllerActionOrigin_LenovoLegionGo_Gyro_Pitch = 436,
    k_EControllerActionOrigin_LenovoLegionGo_Gyro_Yaw = 437,
    k_EControllerActionOrigin_LenovoLegionGo_Gyro_Roll = 438,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved1 = 439,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved2 = 440,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved3 = 441,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved4 = 442,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved5 = 443,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved6 = 444,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved7 = 445,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved8 = 446,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved9 = 447,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved10 = 448,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved11 = 449,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved12 = 450,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved13 = 451,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved14 = 452,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved15 = 453,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved16 = 454,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved17 = 455,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved18 = 456,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved19 = 457,
    k_EControllerActionOrigin_LenovoLegionGo_Reserved20 = 458,
    k_EControllerActionOrigin_Generic_L4 = 459,
    k_EControllerActionOrigin_Generic_R4 = 460,
    k_EControllerActionOrigin_Generic_L5 = 461,
    k_EControllerActionOrigin_Generic_R5 = 462,
    k_EControllerActionOrigin_Generic_PL = 463,
    k_EControllerActionOrigin_Generic_PR = 464,
    k_EControllerActionOrigin_Generic_C = 465,
    k_EControllerActionOrigin_Generic_Z = 466,
    k_EControllerActionOrigin_Generic_MISC1 = 467,
    k_EControllerActionOrigin_Generic_MISC2 = 468,
    k_EControllerActionOrigin_Generic_MISC3 = 469,
    k_EControllerActionOrigin_Generic_MISC4 = 470,
    k_EControllerActionOrigin_Generic_MISC5 = 471,
    k_EControllerActionOrigin_Generic_MISC6 = 472,
    k_EControllerActionOrigin_Generic_MISC7 = 473,
    k_EControllerActionOrigin_Generic_MISC8 = 474,
    k_EControllerActionOrigin_Count = 475,
    k_EControllerActionOrigin_MaximumPossibleValue = 32767
} EControllerActionOrigin;

typedef enum ESteamControllerLEDFlag {
    k_ESteamControllerLEDFlag_SetColor = 0,
    k_ESteamControllerLEDFlag_RestoreUserDefault = 1
} ESteamControllerLEDFlag;

typedef enum EUGCMatchingUGCType {
    k_EUGCMatchingUGCType_Items = 0,
    k_EUGCMatchingUGCType_Items_Mtx = 1,
    k_EUGCMatchingUGCType_Items_ReadyToUse = 2,
    k_EUGCMatchingUGCType_Collections = 3,
    k_EUGCMatchingUGCType_Artwork = 4,
    k_EUGCMatchingUGCType_Videos = 5,
    k_EUGCMatchingUGCType_Screenshots = 6,
    k_EUGCMatchingUGCType_AllGuides = 7,
    k_EUGCMatchingUGCType_WebGuides = 8,
    k_EUGCMatchingUGCType_IntegratedGuides = 9,
    k_EUGCMatchingUGCType_UsableInGame = 10,
    k_EUGCMatchingUGCType_ControllerBindings = 11,
    k_EUGCMatchingUGCType_GameManagedItems = 12,
    k_EUGCMatchingUGCType_All = -1
} EUGCMatchingUGCType;

typedef enum EUserUGCList {
    k_EUserUGCList_Published = 0,
    k_EUserUGCList_VotedOn = 1,
    k_EUserUGCList_VotedUp = 2,
    k_EUserUGCList_VotedDown = 3,
    k_EUserUGCList_WillVoteLater = 4,
    k_EUserUGCList_Favorited = 5,
    k_EUserUGCList_Subscribed = 6,
    k_EUserUGCList_UsedOrPlayed = 7,
    k_EUserUGCList_Followed = 8
} EUserUGCList;

typedef enum EUserUGCListSortOrder {
    k_EUserUGCListSortOrder_CreationOrderDesc = 0,
    k_EUserUGCListSortOrder_CreationOrderAsc = 1,
    k_EUserUGCListSortOrder_TitleAsc = 2,
    k_EUserUGCListSortOrder_LastUpdatedDesc = 3,
    k_EUserUGCListSortOrder_SubscriptionDateDesc = 4,
    k_EUserUGCListSortOrder_VoteScoreDesc = 5,
    k_EUserUGCListSortOrder_ForModeration = 6
} EUserUGCListSortOrder;

typedef enum EUGCQuery {
    k_EUGCQuery_RankedByVote = 0,
    k_EUGCQuery_RankedByPublicationDate = 1,
    k_EUGCQuery_AcceptedForGameRankedByAcceptanceDate = 2,
    k_EUGCQuery_RankedByTrend = 3,
    k_EUGCQuery_FavoritedByFriendsRankedByPublicationDate = 4,
    k_EUGCQuery_CreatedByFriendsRankedByPublicationDate = 5,
    k_EUGCQuery_RankedByNumTimesReported = 6,
    k_EUGCQuery_CreatedByFollowedUsersRankedByPublicationDate = 7,
    k_EUGCQuery_NotYetRated = 8,
    k_EUGCQuery_RankedByTotalVotesAsc = 9,
    k_EUGCQuery_RankedByVotesUp = 10,
    k_EUGCQuery_RankedByTextSearch = 11,
    k_EUGCQuery_RankedByTotalUniqueSubscriptions = 12,
    k_EUGCQuery_RankedByPlaytimeTrend = 13,
    k_EUGCQuery_RankedByTotalPlaytime = 14,
    k_EUGCQuery_RankedByAveragePlaytimeTrend = 15,
    k_EUGCQuery_RankedByLifetimeAveragePlaytime = 16,
    k_EUGCQuery_RankedByPlaytimeSessionsTrend = 17,
    k_EUGCQuery_RankedByLifetimePlaytimeSessions = 18,
    k_EUGCQuery_RankedByLastUpdatedDate = 19
} EUGCQuery;

typedef enum EItemUpdateStatus {
    k_EItemUpdateStatusInvalid = 0,
    k_EItemUpdateStatusPreparingConfig = 1,
    k_EItemUpdateStatusPreparingContent = 2,
    k_EItemUpdateStatusUploadingContent = 3,
    k_EItemUpdateStatusUploadingPreviewFile = 4,
    k_EItemUpdateStatusCommittingChanges = 5
} EItemUpdateStatus;

typedef enum EItemState {
    k_EItemStateNone = 0,
    k_EItemStateSubscribed = 1,
    k_EItemStateLegacyItem = 2,
    k_EItemStateInstalled = 4,
    k_EItemStateNeedsUpdate = 8,
    k_EItemStateDownloading = 16,
    k_EItemStateDownloadPending = 32,
    k_EItemStateDisabledLocally = 64
} EItemState;

typedef enum EItemStatistic {
    k_EItemStatistic_NumSubscriptions = 0,
    k_EItemStatistic_NumFavorites = 1,
    k_EItemStatistic_NumFollowers = 2,
    k_EItemStatistic_NumUniqueSubscriptions = 3,
    k_EItemStatistic_NumUniqueFavorites = 4,
    k_EItemStatistic_NumUniqueFollowers = 5,
    k_EItemStatistic_NumUniqueWebsiteViews = 6,
    k_EItemStatistic_ReportScore = 7,
    k_EItemStatistic_NumSecondsPlayed = 8,
    k_EItemStatistic_NumPlaytimeSessions = 9,
    k_EItemStatistic_NumComments = 10,
    k_EItemStatistic_NumSecondsPlayedDuringTimePeriod = 11,
    k_EItemStatistic_NumPlaytimeSessionsDuringTimePeriod = 12
} EItemStatistic;

typedef enum EItemPreviewType {
    k_EItemPreviewType_Image = 0,
    k_EItemPreviewType_YouTubeVideo = 1,
    k_EItemPreviewType_Sketchfab = 2,
    k_EItemPreviewType_EnvironmentMap_HorizontalCross = 3,
    k_EItemPreviewType_EnvironmentMap_LatLong = 4,
    k_EItemPreviewType_Clip = 5,
    k_EItemPreviewType_ReservedMax = 255
} EItemPreviewType;

typedef enum EUGCContentDescriptorID {
    k_EUGCContentDescriptor_NudityOrSexualContent = 1,
    k_EUGCContentDescriptor_FrequentViolenceOrGore = 2,
    k_EUGCContentDescriptor_AdultOnlySexualContent = 3,
    k_EUGCContentDescriptor_GratuitousSexualContent = 4,
    k_EUGCContentDescriptor_AnyMatureContent = 5
} EUGCContentDescriptorID;

typedef enum ESteamItemFlags {
    k_ESteamItemNoTrade = 1,
    k_ESteamItemRemoved = 256,
    k_ESteamItemConsumed = 512
} ESteamItemFlags;

typedef enum ETimelineGameMode {
    k_ETimelineGameMode_Invalid = 0,
    k_ETimelineGameMode_Playing = 1,
    k_ETimelineGameMode_Staging = 2,
    k_ETimelineGameMode_Menus = 3,
    k_ETimelineGameMode_LoadingScreen = 4,
    k_ETimelineGameMode_Max = 5
} ETimelineGameMode;

typedef enum ETimelineEventClipPriority {
    k_ETimelineEventClipPriority_Invalid = 0,
    k_ETimelineEventClipPriority_None = 1,
    k_ETimelineEventClipPriority_Standard = 2,
    k_ETimelineEventClipPriority_Featured = 3
} ETimelineEventClipPriority;

typedef enum EParentalFeature {
    k_EFeatureInvalid = 0,
    k_EFeatureStore = 1,
    k_EFeatureCommunity = 2,
    k_EFeatureProfile = 3,
    k_EFeatureFriends = 4,
    k_EFeatureNews = 5,
    k_EFeatureTrading = 6,
    k_EFeatureSettings = 7,
    k_EFeatureConsole = 8,
    k_EFeatureBrowser = 9,
    k_EFeatureParentalSetup = 10,
    k_EFeatureLibrary = 11,
    k_EFeatureTest = 12,
    k_EFeatureSiteLicense = 13,
    k_EFeatureKioskMode_Deprecated = 14,
    k_EFeatureBlockAlways = 15,
    k_EFeatureDesktop = 16,
    k_EFeatureMax = 17
} EParentalFeature;

typedef enum ESteamDeviceFormFactor {
    k_ESteamDeviceFormFactorUnknown = 0,
    k_ESteamDeviceFormFactorPhone = 1,
    k_ESteamDeviceFormFactorTablet = 2,
    k_ESteamDeviceFormFactorComputer = 3,
    k_ESteamDeviceFormFactorTV = 4,
    k_ESteamDeviceFormFactorVRHeadset = 5
} ESteamDeviceFormFactor;

typedef enum ERemotePlayInputType {
    k_ERemotePlayInputUnknown = 0,
    k_ERemotePlayInputMouseMotion = 1,
    k_ERemotePlayInputMouseButtonDown = 2,
    k_ERemotePlayInputMouseButtonUp = 3,
    k_ERemotePlayInputMouseWheel = 4,
    k_ERemotePlayInputKeyDown = 5,
    k_ERemotePlayInputKeyUp = 6
} ERemotePlayInputType;

typedef enum ERemotePlayMouseButton {
    k_ERemotePlayMouseButtonLeft = 1,
    k_ERemotePlayMouseButtonRight = 2,
    k_ERemotePlayMouseButtonMiddle = 16,
    k_ERemotePlayMouseButtonX1 = 32,
    k_ERemotePlayMouseButtonX2 = 64
} ERemotePlayMouseButton;

typedef enum ERemotePlayMouseWheelDirection {
    k_ERemotePlayMouseWheelUp = 1,
    k_ERemotePlayMouseWheelDown = 2,
    k_ERemotePlayMouseWheelLeft = 3,
    k_ERemotePlayMouseWheelRight = 4
} ERemotePlayMouseWheelDirection;

typedef enum ERemotePlayScancode {
    k_ERemotePlayScancodeUnknown = 0,
    k_ERemotePlayScancodeA = 4,
    k_ERemotePlayScancodeB = 5,
    k_ERemotePlayScancodeC = 6,
    k_ERemotePlayScancodeD = 7,
    k_ERemotePlayScancodeE = 8,
    k_ERemotePlayScancodeF = 9,
    k_ERemotePlayScancodeG = 10,
    k_ERemotePlayScancodeH = 11,
    k_ERemotePlayScancodeI = 12,
    k_ERemotePlayScancodeJ = 13,
    k_ERemotePlayScancodeK = 14,
    k_ERemotePlayScancodeL = 15,
    k_ERemotePlayScancodeM = 16,
    k_ERemotePlayScancodeN = 17,
    k_ERemotePlayScancodeO = 18,
    k_ERemotePlayScancodeP = 19,
    k_ERemotePlayScancodeQ = 20,
    k_ERemotePlayScancodeR = 21,
    k_ERemotePlayScancodeS = 22,
    k_ERemotePlayScancodeT = 23,
    k_ERemotePlayScancodeU = 24,
    k_ERemotePlayScancodeV = 25,
    k_ERemotePlayScancodeW = 26,
    k_ERemotePlayScancodeX = 27,
    k_ERemotePlayScancodeY = 28,
    k_ERemotePlayScancodeZ = 29,
    k_ERemotePlayScancode1 = 30,
    k_ERemotePlayScancode2 = 31,
    k_ERemotePlayScancode3 = 32,
    k_ERemotePlayScancode4 = 33,
    k_ERemotePlayScancode5 = 34,
    k_ERemotePlayScancode6 = 35,
    k_ERemotePlayScancode7 = 36,
    k_ERemotePlayScancode8 = 37,
    k_ERemotePlayScancode9 = 38,
    k_ERemotePlayScancode0 = 39,
    k_ERemotePlayScancodeReturn = 40,
    k_ERemotePlayScancodeEscape = 41,
    k_ERemotePlayScancodeBackspace = 42,
    k_ERemotePlayScancodeTab = 43,
    k_ERemotePlayScancodeSpace = 44,
    k_ERemotePlayScancodeMinus = 45,
    k_ERemotePlayScancodeEquals = 46,
    k_ERemotePlayScancodeLeftBracket = 47,
    k_ERemotePlayScancodeRightBracket = 48,
    k_ERemotePlayScancodeBackslash = 49,
    k_ERemotePlayScancodeSemicolon = 51,
    k_ERemotePlayScancodeApostrophe = 52,
    k_ERemotePlayScancodeGrave = 53,
    k_ERemotePlayScancodeComma = 54,
    k_ERemotePlayScancodePeriod = 55,
    k_ERemotePlayScancodeSlash = 56,
    k_ERemotePlayScancodeCapsLock = 57,
    k_ERemotePlayScancodeF1 = 58,
    k_ERemotePlayScancodeF2 = 59,
    k_ERemotePlayScancodeF3 = 60,
    k_ERemotePlayScancodeF4 = 61,
    k_ERemotePlayScancodeF5 = 62,
    k_ERemotePlayScancodeF6 = 63,
    k_ERemotePlayScancodeF7 = 64,
    k_ERemotePlayScancodeF8 = 65,
    k_ERemotePlayScancodeF9 = 66,
    k_ERemotePlayScancodeF10 = 67,
    k_ERemotePlayScancodeF11 = 68,
    k_ERemotePlayScancodeF12 = 69,
    k_ERemotePlayScancodeInsert = 73,
    k_ERemotePlayScancodeHome = 74,
    k_ERemotePlayScancodePageUp = 75,
    k_ERemotePlayScancodeDelete = 76,
    k_ERemotePlayScancodeEnd = 77,
    k_ERemotePlayScancodePageDown = 78,
    k_ERemotePlayScancodeRight = 79,
    k_ERemotePlayScancodeLeft = 80,
    k_ERemotePlayScancodeDown = 81,
    k_ERemotePlayScancodeUp = 82,
    k_ERemotePlayScancodeKeypadDivide = 84,
    k_ERemotePlayScancodeKeypadMultiply = 85,
    k_ERemotePlayScancodeKeypadMinus = 86,
    k_ERemotePlayScancodeKeypadPlus = 87,
    k_ERemotePlayScancodeKeypadEnter = 88,
    k_ERemotePlayScancodeKeypad1 = 89,
    k_ERemotePlayScancodeKeypad2 = 90,
    k_ERemotePlayScancodeKeypad3 = 91,
    k_ERemotePlayScancodeKeypad4 = 92,
    k_ERemotePlayScancodeKeypad5 = 93,
    k_ERemotePlayScancodeKeypad6 = 94,
    k_ERemotePlayScancodeKeypad7 = 95,
    k_ERemotePlayScancodeKeypad8 = 96,
    k_ERemotePlayScancodeKeypad9 = 97,
    k_ERemotePlayScancodeKeypad0 = 98,
    k_ERemotePlayScancodeKeypadPeriod = 99,
    k_ERemotePlayScancodeLeftControl = 224,
    k_ERemotePlayScancodeLeftShift = 225,
    k_ERemotePlayScancodeLeftAlt = 226,
    k_ERemotePlayScancodeLeftGUI = 227,
    k_ERemotePlayScancodeRightControl = 228,
    k_ERemotePlayScancodeRightShift = 229,
    k_ERemotePlayScancodeRightALT = 230,
    k_ERemotePlayScancodeRightGUI = 231
} ERemotePlayScancode;

typedef enum ERemotePlayKeyModifier {
    k_ERemotePlayKeyModifierNone = 0,
    k_ERemotePlayKeyModifierLeftShift = 1,
    k_ERemotePlayKeyModifierRightShift = 2,
    k_ERemotePlayKeyModifierLeftControl = 64,
    k_ERemotePlayKeyModifierRightControl = 128,
    k_ERemotePlayKeyModifierLeftAlt = 256,
    k_ERemotePlayKeyModifierRightAlt = 512,
    k_ERemotePlayKeyModifierLeftGUI = 1024,
    k_ERemotePlayKeyModifierRightGUI = 2048,
    k_ERemotePlayKeyModifierNumLock = 4096,
    k_ERemotePlayKeyModifierCapsLock = 8192,
    k_ERemotePlayKeyModifierMask = 65535
} ERemotePlayKeyModifier;

typedef enum ESteamNetworkingAvailability {
    k_ESteamNetworkingAvailability_CannotTry = -102,
    k_ESteamNetworkingAvailability_Failed = -101,
    k_ESteamNetworkingAvailability_Previously = -100,
    k_ESteamNetworkingAvailability_Retrying = -10,
    k_ESteamNetworkingAvailability_NeverTried = 1,
    k_ESteamNetworkingAvailability_Waiting = 2,
    k_ESteamNetworkingAvailability_Attempting = 3,
    k_ESteamNetworkingAvailability_Current = 100,
    k_ESteamNetworkingAvailability_Unknown = 0,
    k_ESteamNetworkingAvailability__Force32bit = 2147483647
} ESteamNetworkingAvailability;

typedef enum ESteamNetworkingIdentityType {
    k_ESteamNetworkingIdentityType_Invalid = 0,
    k_ESteamNetworkingIdentityType_SteamID = 16,
    k_ESteamNetworkingIdentityType_XboxPairwiseID = 17,
    k_ESteamNetworkingIdentityType_SonyPSN = 18,
    k_ESteamNetworkingIdentityType_IPAddress = 1,
    k_ESteamNetworkingIdentityType_GenericString = 2,
    k_ESteamNetworkingIdentityType_GenericBytes = 3,
    k_ESteamNetworkingIdentityType_UnknownType = 4,
    k_ESteamNetworkingIdentityType__Force32bit = 2147483647
} ESteamNetworkingIdentityType;

typedef enum ESteamNetworkingFakeIPType {
    k_ESteamNetworkingFakeIPType_Invalid = 0,
    k_ESteamNetworkingFakeIPType_NotFake = 1,
    k_ESteamNetworkingFakeIPType_GlobalIPv4 = 2,
    k_ESteamNetworkingFakeIPType_LocalIPv4 = 3,
    k_ESteamNetworkingFakeIPType__Force32Bit = 2147483647
} ESteamNetworkingFakeIPType;

typedef enum ESteamNetworkingConnectionState {
    k_ESteamNetworkingConnectionState_None = 0,
    k_ESteamNetworkingConnectionState_Connecting = 1,
    k_ESteamNetworkingConnectionState_FindingRoute = 2,
    k_ESteamNetworkingConnectionState_Connected = 3,
    k_ESteamNetworkingConnectionState_ClosedByPeer = 4,
    k_ESteamNetworkingConnectionState_ProblemDetectedLocally = 5,
    k_ESteamNetworkingConnectionState_FinWait = -1,
    k_ESteamNetworkingConnectionState_Linger = -2,
    k_ESteamNetworkingConnectionState_Dead = -3,
    k_ESteamNetworkingConnectionState__Force32Bit = 2147483647
} ESteamNetworkingConnectionState;

typedef enum ESteamNetConnectionEnd {
    k_ESteamNetConnectionEnd_Invalid = 0,
    k_ESteamNetConnectionEnd_App_Min = 1000,
    k_ESteamNetConnectionEnd_App_Generic = 1000,
    k_ESteamNetConnectionEnd_App_Max = 1999,
    k_ESteamNetConnectionEnd_AppException_Min = 2000,
    k_ESteamNetConnectionEnd_AppException_Generic = 2000,
    k_ESteamNetConnectionEnd_AppException_Max = 2999,
    k_ESteamNetConnectionEnd_Local_Min = 3000,
    k_ESteamNetConnectionEnd_Local_OfflineMode = 3001,
    k_ESteamNetConnectionEnd_Local_ManyRelayConnectivity = 3002,
    k_ESteamNetConnectionEnd_Local_HostedServerPrimaryRelay = 3003,
    k_ESteamNetConnectionEnd_Local_NetworkConfig = 3004,
    k_ESteamNetConnectionEnd_Local_Rights = 3005,
    k_ESteamNetConnectionEnd_Local_P2P_ICE_NoPublicAddresses = 3006,
    k_ESteamNetConnectionEnd_Local_Max = 3999,
    k_ESteamNetConnectionEnd_Remote_Min = 4000,
    k_ESteamNetConnectionEnd_Remote_Timeout = 4001,
    k_ESteamNetConnectionEnd_Remote_BadCrypt = 4002,
    k_ESteamNetConnectionEnd_Remote_BadCert = 4003,
    k_ESteamNetConnectionEnd_Remote_BadProtocolVersion = 4006,
    k_ESteamNetConnectionEnd_Remote_P2P_ICE_NoPublicAddresses = 4007,
    k_ESteamNetConnectionEnd_Remote_Max = 4999,
    k_ESteamNetConnectionEnd_Misc_Min = 5000,
    k_ESteamNetConnectionEnd_Misc_Generic = 5001,
    k_ESteamNetConnectionEnd_Misc_InternalError = 5002,
    k_ESteamNetConnectionEnd_Misc_Timeout = 5003,
    k_ESteamNetConnectionEnd_Misc_SteamConnectivity = 5005,
    k_ESteamNetConnectionEnd_Misc_NoRelaySessionsToClient = 5006,
    k_ESteamNetConnectionEnd_Misc_P2P_Rendezvous = 5008,
    k_ESteamNetConnectionEnd_Misc_P2P_NAT_Firewall = 5009,
    k_ESteamNetConnectionEnd_Misc_PeerSentNoConnection = 5010,
    k_ESteamNetConnectionEnd_Misc_Max = 5999,
    k_ESteamNetConnectionEnd__Force32Bit = 2147483647
} ESteamNetConnectionEnd;

typedef enum ESteamNetworkingConfigScope {
    k_ESteamNetworkingConfig_Global = 1,
    k_ESteamNetworkingConfig_SocketsInterface = 2,
    k_ESteamNetworkingConfig_ListenSocket = 3,
    k_ESteamNetworkingConfig_Connection = 4,
    k_ESteamNetworkingConfigScope__Force32Bit = 2147483647
} ESteamNetworkingConfigScope;

typedef enum ESteamNetworkingConfigDataType {
    k_ESteamNetworkingConfig_Int32 = 1,
    k_ESteamNetworkingConfig_Int64 = 2,
    k_ESteamNetworkingConfig_Float = 3,
    k_ESteamNetworkingConfig_String = 4,
    k_ESteamNetworkingConfig_Ptr = 5,
    k_ESteamNetworkingConfigDataType__Force32Bit = 2147483647
} ESteamNetworkingConfigDataType;

typedef enum ESteamNetworkingConfigValue {
    k_ESteamNetworkingConfig_Invalid = 0,
    k_ESteamNetworkingConfig_TimeoutInitial = 24,
    k_ESteamNetworkingConfig_TimeoutConnected = 25,
    k_ESteamNetworkingConfig_SendBufferSize = 9,
    k_ESteamNetworkingConfig_RecvBufferSize = 47,
    k_ESteamNetworkingConfig_RecvBufferMessages = 48,
    k_ESteamNetworkingConfig_RecvMaxMessageSize = 49,
    k_ESteamNetworkingConfig_RecvMaxSegmentsPerPacket = 50,
    k_ESteamNetworkingConfig_ConnectionUserData = 40,
    k_ESteamNetworkingConfig_SendRateMin = 10,
    k_ESteamNetworkingConfig_SendRateMax = 11,
    k_ESteamNetworkingConfig_NagleTime = 12,
    k_ESteamNetworkingConfig_IP_AllowWithoutAuth = 23,
    k_ESteamNetworkingConfig_IPLocalHost_AllowWithoutAuth = 52,
    k_ESteamNetworkingConfig_MTU_PacketSize = 32,
    k_ESteamNetworkingConfig_MTU_DataSize = 33,
    k_ESteamNetworkingConfig_Unencrypted = 34,
    k_ESteamNetworkingConfig_SymmetricConnect = 37,
    k_ESteamNetworkingConfig_LocalVirtualPort = 38,
    k_ESteamNetworkingConfig_DualWifi_Enable = 39,
    k_ESteamNetworkingConfig_EnableDiagnosticsUI = 46,
    k_ESteamNetworkingConfig_SendTimeSincePreviousPacket = 59,
    k_ESteamNetworkingConfig_FakePacketLoss_Send = 2,
    k_ESteamNetworkingConfig_FakePacketLoss_Recv = 3,
    k_ESteamNetworkingConfig_FakePacketLag_Send = 4,
    k_ESteamNetworkingConfig_FakePacketLag_Recv = 5,
    k_ESteamNetworkingConfig_FakePacketJitter_Send_Avg = 53,
    k_ESteamNetworkingConfig_FakePacketJitter_Send_Max = 54,
    k_ESteamNetworkingConfig_FakePacketJitter_Send_Pct = 55,
    k_ESteamNetworkingConfig_FakePacketJitter_Recv_Avg = 56,
    k_ESteamNetworkingConfig_FakePacketJitter_Recv_Max = 57,
    k_ESteamNetworkingConfig_FakePacketJitter_Recv_Pct = 58,
    k_ESteamNetworkingConfig_FakePacketReorder_Send = 6,
    k_ESteamNetworkingConfig_FakePacketReorder_Recv = 7,
    k_ESteamNetworkingConfig_FakePacketReorder_Time = 8,
    k_ESteamNetworkingConfig_FakePacketDup_Send = 26,
    k_ESteamNetworkingConfig_FakePacketDup_Recv = 27,
    k_ESteamNetworkingConfig_FakePacketDup_TimeMax = 28,
    k_ESteamNetworkingConfig_PacketTraceMaxBytes = 41,
    k_ESteamNetworkingConfig_FakeRateLimit_Send_Rate = 42,
    k_ESteamNetworkingConfig_FakeRateLimit_Send_Burst = 43,
    k_ESteamNetworkingConfig_FakeRateLimit_Recv_Rate = 44,
    k_ESteamNetworkingConfig_FakeRateLimit_Recv_Burst = 45,
    k_ESteamNetworkingConfig_OutOfOrderCorrectionWindowMicroseconds = 51,
    k_ESteamNetworkingConfig_Callback_ConnectionStatusChanged = 201,
    k_ESteamNetworkingConfig_Callback_AuthStatusChanged = 202,
    k_ESteamNetworkingConfig_Callback_RelayNetworkStatusChanged = 203,
    k_ESteamNetworkingConfig_Callback_MessagesSessionRequest = 204,
    k_ESteamNetworkingConfig_Callback_MessagesSessionFailed = 205,
    k_ESteamNetworkingConfig_Callback_CreateConnectionSignaling = 206,
    k_ESteamNetworkingConfig_Callback_FakeIPResult = 207,
    k_ESteamNetworkingConfig_P2P_STUN_ServerList = 103,
    k_ESteamNetworkingConfig_P2P_Transport_ICE_Enable = 104,
    k_ESteamNetworkingConfig_P2P_Transport_ICE_Penalty = 105,
    k_ESteamNetworkingConfig_P2P_Transport_SDR_Penalty = 106,
    k_ESteamNetworkingConfig_P2P_TURN_ServerList = 107,
    k_ESteamNetworkingConfig_P2P_TURN_UserList = 108,
    k_ESteamNetworkingConfig_P2P_TURN_PassList = 109,
    k_ESteamNetworkingConfig_P2P_Transport_ICE_Implementation = 110,
    k_ESteamNetworkingConfig_SDRClient_ConsecutitivePingTimeoutsFailInitial = 19,
    k_ESteamNetworkingConfig_SDRClient_ConsecutitivePingTimeoutsFail = 20,
    k_ESteamNetworkingConfig_SDRClient_MinPingsBeforePingAccurate = 21,
    k_ESteamNetworkingConfig_SDRClient_SingleSocket = 22,
    k_ESteamNetworkingConfig_SDRClient_ForceRelayCluster = 29,
    k_ESteamNetworkingConfig_SDRClient_DevTicket = 30,
    k_ESteamNetworkingConfig_SDRClient_ForceProxyAddr = 31,
    k_ESteamNetworkingConfig_SDRClient_FakeClusterPing = 36,
    k_ESteamNetworkingConfig_SDRClient_LimitPingProbesToNearestN = 60,
    k_ESteamNetworkingConfig_LogLevel_AckRTT = 13,
    k_ESteamNetworkingConfig_LogLevel_PacketDecode = 14,
    k_ESteamNetworkingConfig_LogLevel_Message = 15,
    k_ESteamNetworkingConfig_LogLevel_PacketGaps = 16,
    k_ESteamNetworkingConfig_LogLevel_P2PRendezvous = 17,
    k_ESteamNetworkingConfig_LogLevel_SDRRelayPings = 18,
    k_ESteamNetworkingConfig_ECN = 999,
    k_ESteamNetworkingConfig_SDRClient_EnableTOSProbes = 998,
    k_ESteamNetworkingConfig_DELETED_EnumerateDevVars = 35,
    k_ESteamNetworkingConfigValue__Force32Bit = 2147483647
} ESteamNetworkingConfigValue;

typedef enum ESteamNetworkingGetConfigValueResult {
    k_ESteamNetworkingGetConfigValue_BadValue = -1,
    k_ESteamNetworkingGetConfigValue_BadScopeObj = -2,
    k_ESteamNetworkingGetConfigValue_BufferTooSmall = -3,
    k_ESteamNetworkingGetConfigValue_OK = 1,
    k_ESteamNetworkingGetConfigValue_OKInherited = 2,
    k_ESteamNetworkingGetConfigValueResult__Force32Bit = 2147483647
} ESteamNetworkingGetConfigValueResult;

typedef enum ESteamNetworkingSocketsDebugOutputType {
    k_ESteamNetworkingSocketsDebugOutputType_None = 0,
    k_ESteamNetworkingSocketsDebugOutputType_Bug = 1,
    k_ESteamNetworkingSocketsDebugOutputType_Error = 2,
    k_ESteamNetworkingSocketsDebugOutputType_Important = 3,
    k_ESteamNetworkingSocketsDebugOutputType_Warning = 4,
    k_ESteamNetworkingSocketsDebugOutputType_Msg = 5,
    k_ESteamNetworkingSocketsDebugOutputType_Verbose = 6,
    k_ESteamNetworkingSocketsDebugOutputType_Debug = 7,
    k_ESteamNetworkingSocketsDebugOutputType_Everything = 8,
    k_ESteamNetworkingSocketsDebugOutputType__Force32Bit = 2147483647
} ESteamNetworkingSocketsDebugOutputType;

typedef enum EServerMode {
    eServerModeInvalid = 0,
    eServerModeNoAuthentication = 1,
    eServerModeAuthentication = 2,
    eServerModeAuthenticationAndSecure = 3
} EServerMode;

/* typedefs */
typedef unsigned char uint8;
typedef signed char int8;
typedef short int16;
typedef unsigned short uint16;
typedef int int32;
typedef unsigned int uint32;
typedef long long int64;
typedef unsigned long long uint64;
typedef long long lint64;
typedef unsigned long long ulint64;
typedef long long intp;
typedef unsigned long long uintp;
typedef unsigned int AppId_t;
typedef unsigned int DepotId_t;
typedef unsigned int RTime32;
typedef unsigned int AccountID_t;
typedef unsigned long long PartyBeaconID_t;
typedef unsigned int HAuthTicket;
typedef void (*PFNPreMinidumpCallback)(void *);
typedef short FriendsGroupID_t;
typedef void * HServerListRequest;
typedef int HServerQuery;
typedef unsigned long long UGCHandle_t;
typedef unsigned long long PublishedFileUpdateHandle_t;
typedef unsigned long long PublishedFileId_t;
typedef unsigned long long UGCFileWriteStreamHandle_t;
typedef unsigned long long SteamLeaderboard_t;
typedef unsigned long long SteamLeaderboardEntries_t;
typedef unsigned int SNetSocket_t;
typedef unsigned int SNetListenSocket_t;
typedef unsigned int ScreenshotHandle;
typedef unsigned int HTTPRequestHandle;
typedef unsigned int HTTPCookieContainerHandle;
typedef unsigned long long InputHandle_t;
typedef unsigned long long InputActionSetHandle_t;
typedef unsigned long long InputDigitalActionHandle_t;
typedef unsigned long long InputAnalogActionHandle_t;
typedef void (*SteamInputActionEventCallbackPointer)(void *);
typedef unsigned long long ControllerHandle_t;
typedef unsigned long long ControllerActionSetHandle_t;
typedef unsigned long long ControllerDigitalActionHandle_t;
typedef unsigned long long ControllerAnalogActionHandle_t;
typedef unsigned long long UGCQueryHandle_t;
typedef unsigned long long UGCUpdateHandle_t;
typedef unsigned int HHTMLBrowser;
typedef unsigned long long SteamItemInstanceID_t;
typedef int SteamItemDef_t;
typedef int SteamInventoryResult_t;
typedef unsigned long long SteamInventoryUpdateHandle_t;
typedef unsigned long long TimelineEventHandle_t;
typedef unsigned int RemotePlaySessionID_t;
typedef unsigned int RemotePlayCursorID_t;
typedef void (*FnSteamNetConnectionStatusChanged)(SteamNetConnectionStatusChangedCallback_t *);
typedef void (*FnSteamNetAuthenticationStatusChanged)(SteamNetAuthenticationStatus_t *);
typedef void (*FnSteamRelayNetworkStatusChanged)(SteamRelayNetworkStatus_t *);
typedef void (*FnSteamNetworkingMessagesSessionRequest)(SteamNetworkingMessagesSessionRequest_t *);
typedef void (*FnSteamNetworkingMessagesSessionFailed)(SteamNetworkingMessagesSessionFailed_t *);
typedef void (*FnSteamNetworkingFakeIPResult)(SteamNetworkingFakeIPResult_t *);
typedef unsigned int HSteamNetConnection;
typedef unsigned int HSteamListenSocket;
typedef unsigned int HSteamNetPollGroup;
typedef char SteamNetworkingErrMsg[1024];
typedef unsigned int SteamNetworkingPOPID;
typedef long long SteamNetworkingMicroseconds;
typedef void (*FSteamNetworkingSocketsDebugOutput)(ESteamNetworkingSocketsDebugOutputType, const char *);

/* structs */
struct SteamIPAddress_t {
    uint8 m_rgubIPv6[16];
    ESteamIPType m_eType;
};

struct FriendGameInfo_t {
    uint64_t m_gameID;
    uint32 m_unGameIP;
    uint16 m_usGamePort;
    uint16 m_usQueryPort;
    uint64_t m_steamIDLobby;
};

struct MatchMakingKeyValuePair_t {
    char m_szKey[256];
    char m_szValue[256];
};

struct servernetadr_t {
    uint16 m_usConnectionPort;
    uint16 m_usQueryPort;
    uint32 m_unIP;
};

struct gameserveritem_t {
    servernetadr_t m_NetAdr;
    int m_nPing;
    uint8_t m_bHadSuccessfulResponse;
    uint8_t m_bDoNotRefresh;
    char m_szGameDir[32];
    char m_szMap[32];
    char m_szGameDescription[64];
    uint32 m_nAppID;
    int m_nPlayers;
    int m_nMaxPlayers;
    int m_nBotPlayers;
    uint8_t m_bPassword;
    uint8_t m_bSecure;
    uint32 m_ulTimeLastPlayed;
    int m_nServerVersion;
    char m_szServerName[64];
    char m_szGameTags[128];
    uint64_t m_steamID;
};

struct SteamPartyBeaconLocation_t {
    ESteamPartyBeaconLocationType m_eType;
    uint64 m_ulLocationID;
};

struct SteamParamStringArray_t {
    const char ** m_ppStrings;
    int32 m_nNumStrings;
};

struct LeaderboardEntry_t {
    uint64_t m_steamIDUser;
    int32 m_nGlobalRank;
    int32 m_nScore;
    int32 m_cDetails;
    UGCHandle_t m_hUGC;
};

struct P2PSessionState_t {
    uint8 m_bConnectionActive;
    uint8 m_bConnecting;
    uint8 m_eP2PSessionError;
    uint8 m_bUsingRelay;
    int32 m_nBytesQueuedForSend;
    int32 m_nPacketsQueuedForSend;
    uint32 m_nRemoteIP;
    uint16 m_nRemotePort;
};

struct InputAnalogActionData_t {
    EInputSourceMode eMode;
    float x;
    float y;
    uint8_t bActive;
};

struct InputDigitalActionData_t {
    uint8_t bState;
    uint8_t bActive;
};

struct InputMotionData_t {
    float rotQuatX;
    float rotQuatY;
    float rotQuatZ;
    float rotQuatW;
    float posAccelX;
    float posAccelY;
    float posAccelZ;
    float rotVelX;
    float rotVelY;
    float rotVelZ;
};

struct SteamUGCDetails_t {
    PublishedFileId_t m_nPublishedFileId;
    EResult m_eResult;
    EWorkshopFileType m_eFileType;
    AppId_t m_nCreatorAppID;
    AppId_t m_nConsumerAppID;
    char m_rgchTitle[129];
    char m_rgchDescription[8000];
    uint64 m_ulSteamIDOwner;
    uint32 m_rtimeCreated;
    uint32 m_rtimeUpdated;
    uint32 m_rtimeAddedToUserList;
    ERemoteStoragePublishedFileVisibility m_eVisibility;
    uint8_t m_bBanned;
    uint8_t m_bAcceptedForUse;
    uint8_t m_bTagsTruncated;
    char m_rgchTags[1025];
    UGCHandle_t m_hFile;
    UGCHandle_t m_hPreviewFile;
    char m_pchFileName[260];
    int32 m_nFileSize;
    int32 m_nPreviewFileSize;
    char m_rgchURL[256];
    uint32 m_unVotesUp;
    uint32 m_unVotesDown;
    float m_flScore;
    uint32 m_unNumChildren;
    uint64 m_ulTotalFilesSize;
};

struct SteamItemDetails_t {
    SteamItemInstanceID_t m_itemId;
    SteamItemDef_t m_iDefinition;
    uint16 m_unQuantity;
    uint16 m_unFlags;
};

struct RemotePlayInputMouseMotion_t {
    uint8_t m_bAbsolute;
    float m_flNormalizedX;
    float m_flNormalizedY;
    int m_nDeltaX;
    int m_nDeltaY;
};

struct RemotePlayInputMouseWheel_t {
    ERemotePlayMouseWheelDirection m_eDirection;
    float m_flAmount;
};

struct RemotePlayInputKey_t {
    int m_eScancode;
    uint32 m_unModifiers;
    uint32 m_unKeycode;
};

struct RemotePlayInput_t {
    RemotePlaySessionID_t m_unSessionID;
    ERemotePlayInputType m_eType;
    char padding[56];
};

struct SteamNetworkingIPAddr {
    uint8 m_ipv6[16];
    uint16 m_port;
};

struct SteamNetworkingIdentity {
    ESteamNetworkingIdentityType m_eType;
    int m_cbSize;
    char m_szUnknownRawString[128];
};

struct SteamNetConnectionInfo_t {
    SteamNetworkingIdentity m_identityRemote;
    int64 m_nUserData;
    HSteamListenSocket m_hListenSocket;
    SteamNetworkingIPAddr m_addrRemote;
    uint16 m__pad1;
    SteamNetworkingPOPID m_idPOPRemote;
    SteamNetworkingPOPID m_idPOPRelay;
    ESteamNetworkingConnectionState m_eState;
    int m_eEndReason;
    char m_szEndDebug[128];
    char m_szConnectionDescription[128];
    int m_nFlags;
    uint32 reserved[63];
};

struct SteamNetConnectionRealTimeStatus_t {
    ESteamNetworkingConnectionState m_eState;
    int m_nPing;
    float m_flConnectionQualityLocal;
    float m_flConnectionQualityRemote;
    float m_flOutPacketsPerSec;
    float m_flOutBytesPerSec;
    float m_flInPacketsPerSec;
    float m_flInBytesPerSec;
    int m_nSendRateBytesPerSecond;
    int m_cbPendingUnreliable;
    int m_cbPendingReliable;
    int m_cbSentUnackedReliable;
    SteamNetworkingMicroseconds m_usecQueueTime;
    int32 m_usecMaxJitter;
    uint32 reserved[15];
};

struct SteamNetConnectionRealTimeLaneStatus_t {
    int m_cbPendingUnreliable;
    int m_cbPendingReliable;
    int m_cbSentUnackedReliable;
    int _reservePad1;
    SteamNetworkingMicroseconds m_usecQueueTime;
    uint32 reserved[10];
};

struct SteamNetworkingMessage_t {
    void * m_pData;
    int m_cbSize;
    HSteamNetConnection m_conn;
    SteamNetworkingIdentity m_identityPeer;
    int64 m_nConnUserData;
    SteamNetworkingMicroseconds m_usecTimeReceived;
    int64 m_nMessageNumber;
    void (*m_pfnFreeData)(SteamNetworkingMessage_t *);
    void (*m_pfnRelease)(SteamNetworkingMessage_t *);
    int m_nChannel;
    int m_nFlags;
    int64 m_nUserData;
    uint16 m_idxLane;
    uint16 _pad1__;
};

struct SteamNetworkPingLocation_t {
    uint8 m_data[512];
};

struct SteamNetworkingConfigValue_t {
    ESteamNetworkingConfigValue m_eValue;
    ESteamNetworkingConfigDataType m_eDataType;
    int64_t m_int64;
};

struct SteamDatagramHostedAddress {
    int m_cbSize;
    char m_data[128];
};

struct SteamDatagramGameCoordinatorServerLogin {
    SteamNetworkingIdentity m_identity;
    SteamDatagramHostedAddress m_routing;
    AppId_t m_nAppID;
    RTime32 m_rtime;
    int m_cbAppData;
    char m_appData[2048];
};

/* callback_structs */
struct SteamServersConnected_t {
};

struct SteamServerConnectFailure_t {
    EResult m_eResult;
    uint8_t m_bStillRetrying;
};

struct SteamServersDisconnected_t {
    EResult m_eResult;
};

struct ClientGameServerDeny_t {
    uint32 m_uAppID;
    uint32 m_unGameServerIP;
    uint16 m_usGameServerPort;
    uint16 m_bSecure;
    uint32 m_uReason;
};

struct IPCFailure_t {
    uint8 m_eFailureType;
};

struct LicensesUpdated_t {
};

struct ValidateAuthTicketResponse_t {
    uint64_t m_SteamID;
    EAuthSessionResponse m_eAuthSessionResponse;
    uint64_t m_OwnerSteamID;
};

struct MicroTxnAuthorizationResponse_t {
    uint32 m_unAppID;
    uint64 m_ulOrderID;
    uint8 m_bAuthorized;
};

struct EncryptedAppTicketResponse_t {
    EResult m_eResult;
};

struct GetAuthSessionTicketResponse_t {
    HAuthTicket m_hAuthTicket;
    EResult m_eResult;
};

struct GameWebCallback_t {
    char m_szURL[256];
};

struct StoreAuthURLResponse_t {
    char m_szURL[512];
};

struct MarketEligibilityResponse_t {
    uint8_t m_bAllowed;
    EMarketNotAllowedReasonFlags m_eNotAllowedReason;
    RTime32 m_rtAllowedAtTime;
    int m_cdaySteamGuardRequiredDays;
    int m_cdayNewDeviceCooldown;
};

struct DurationControl_t {
    EResult m_eResult;
    AppId_t m_appid;
    uint8_t m_bApplicable;
    int32 m_csecsLast5h;
    EDurationControlProgress m_progress;
    EDurationControlNotification m_notification;
    int32 m_csecsToday;
    int32 m_csecsRemaining;
};

struct GetTicketForWebApiResponse_t {
    HAuthTicket m_hAuthTicket;
    EResult m_eResult;
    int m_cubTicket;
    uint8 m_rgubTicket[2560];
};

struct PersonaStateChange_t {
    uint64 m_ulSteamID;
    int m_nChangeFlags;
};

struct GameOverlayActivated_t {
    uint8 m_bActive;
    uint8_t m_bUserInitiated;
    AppId_t m_nAppID;
    uint32 m_dwOverlayPID;
};

struct GameServerChangeRequested_t {
    char m_rgchServer[64];
    char m_rgchPassword[64];
};

struct GameLobbyJoinRequested_t {
    uint64_t m_steamIDLobby;
    uint64_t m_steamIDFriend;
};

struct AvatarImageLoaded_t {
    uint64_t m_steamID;
    int m_iImage;
    int m_iWide;
    int m_iTall;
};

struct ClanOfficerListResponse_t {
    uint64_t m_steamIDClan;
    int m_cOfficers;
    uint8 m_bSuccess;
};

struct FriendRichPresenceUpdate_t {
    uint64_t m_steamIDFriend;
    AppId_t m_nAppID;
};

struct GameRichPresenceJoinRequested_t {
    uint64_t m_steamIDFriend;
    char m_rgchConnect[256];
};

struct GameConnectedClanChatMsg_t {
    uint64_t m_steamIDClanChat;
    uint64_t m_steamIDUser;
    int m_iMessageID;
};

struct GameConnectedChatJoin_t {
    uint64_t m_steamIDClanChat;
    uint64_t m_steamIDUser;
};

struct GameConnectedChatLeave_t {
    uint64_t m_steamIDClanChat;
    uint64_t m_steamIDUser;
    uint8_t m_bKicked;
    uint8_t m_bDropped;
};

struct DownloadClanActivityCountsResult_t {
    uint8_t m_bSuccess;
};

struct JoinClanChatRoomCompletionResult_t {
    uint64_t m_steamIDClanChat;
    EChatRoomEnterResponse m_eChatRoomEnterResponse;
};

struct GameConnectedFriendChatMsg_t {
    uint64_t m_steamIDUser;
    int m_iMessageID;
};

struct FriendsGetFollowerCount_t {
    EResult m_eResult;
    uint64_t m_steamID;
    int m_nCount;
};

struct FriendsIsFollowing_t {
    EResult m_eResult;
    uint64_t m_steamID;
    uint8_t m_bIsFollowing;
};

struct FriendsEnumerateFollowingList_t {
    EResult m_eResult;
    uint64_t m_rgSteamID[50];
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
};

struct UnreadChatMessagesChanged_t {
};

struct OverlayBrowserProtocolNavigation_t {
    char rgchURI[1024];
};

struct EquippedProfileItemsChanged_t {
    uint64_t m_steamID;
};

struct EquippedProfileItems_t {
    EResult m_eResult;
    uint64_t m_steamID;
    uint8_t m_bHasAnimatedAvatar;
    uint8_t m_bHasAvatarFrame;
    uint8_t m_bHasProfileModifier;
    uint8_t m_bHasProfileBackground;
    uint8_t m_bHasMiniProfileBackground;
    uint8_t m_bFromCache;
};

struct IPCountry_t {
};

struct LowBatteryPower_t {
    uint8 m_nMinutesBatteryLeft;
};

struct SteamAPICallCompleted_t {
    SteamAPICall_t m_hAsyncCall;
    int m_iCallback;
    uint32 m_cubParam;
};

struct SteamShutdown_t {
};

struct CheckFileSignature_t {
    ECheckFileSignature m_eCheckFileSignature;
};

struct GamepadTextInputDismissed_t {
    uint8_t m_bSubmitted;
    uint32 m_unSubmittedText;
    AppId_t m_unAppID;
};

struct AppResumingFromSuspend_t {
};

struct FloatingGamepadTextInputDismissed_t {
};

struct FilterTextDictionaryChanged_t {
    int m_eLanguage;
};

struct FavoritesListChanged_t {
    uint32 m_nIP;
    uint32 m_nQueryPort;
    uint32 m_nConnPort;
    uint32 m_nAppID;
    uint32 m_nFlags;
    uint8_t m_bAdd;
    AccountID_t m_unAccountId;
};

struct LobbyInvite_t {
    uint64 m_ulSteamIDUser;
    uint64 m_ulSteamIDLobby;
    uint64 m_ulGameID;
};

struct LobbyEnter_t {
    uint64 m_ulSteamIDLobby;
    uint32 m_rgfChatPermissions;
    uint8_t m_bLocked;
    uint32 m_EChatRoomEnterResponse;
};

struct LobbyDataUpdate_t {
    uint64 m_ulSteamIDLobby;
    uint64 m_ulSteamIDMember;
    uint8 m_bSuccess;
};

struct LobbyChatUpdate_t {
    uint64 m_ulSteamIDLobby;
    uint64 m_ulSteamIDUserChanged;
    uint64 m_ulSteamIDMakingChange;
    uint32 m_rgfChatMemberStateChange;
};

struct LobbyChatMsg_t {
    uint64 m_ulSteamIDLobby;
    uint64 m_ulSteamIDUser;
    uint8 m_eChatEntryType;
    uint32 m_iChatID;
};

struct LobbyGameCreated_t {
    uint64 m_ulSteamIDLobby;
    uint64 m_ulSteamIDGameServer;
    uint32 m_unIP;
    uint16 m_usPort;
};

struct LobbyMatchList_t {
    uint32 m_nLobbiesMatching;
};

struct LobbyKicked_t {
    uint64 m_ulSteamIDLobby;
    uint64 m_ulSteamIDAdmin;
    uint8 m_bKickedDueToDisconnect;
};

struct LobbyCreated_t {
    EResult m_eResult;
    uint64 m_ulSteamIDLobby;
};

struct FavoritesListAccountsUpdated_t {
    EResult m_eResult;
};

struct JoinPartyCallback_t {
    EResult m_eResult;
    PartyBeaconID_t m_ulBeaconID;
    uint64_t m_SteamIDBeaconOwner;
    char m_rgchConnectString[256];
};

struct CreateBeaconCallback_t {
    EResult m_eResult;
    PartyBeaconID_t m_ulBeaconID;
};

struct ReservationNotificationCallback_t {
    PartyBeaconID_t m_ulBeaconID;
    uint64_t m_steamIDJoiner;
};

struct ChangeNumOpenSlotsCallback_t {
    EResult m_eResult;
};

struct AvailableBeaconLocationsUpdated_t {
};

struct ActiveBeaconsUpdated_t {
};

struct RemoteStorageFileShareResult_t {
    EResult m_eResult;
    UGCHandle_t m_hFile;
    char m_rgchFilename[260];
};

struct RemoteStoragePublishFileResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    uint8_t m_bUserNeedsToAcceptWorkshopLegalAgreement;
};

struct RemoteStorageDeletePublishedFileResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
};

struct RemoteStorageEnumerateUserPublishedFilesResult_t {
    EResult m_eResult;
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
    PublishedFileId_t m_rgPublishedFileId[50];
};

struct RemoteStorageSubscribePublishedFileResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
};

struct RemoteStorageEnumerateUserSubscribedFilesResult_t {
    EResult m_eResult;
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
    PublishedFileId_t m_rgPublishedFileId[50];
    uint32 m_rgRTimeSubscribed[50];
};

struct RemoteStorageUnsubscribePublishedFileResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
};

struct RemoteStorageUpdatePublishedFileResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    uint8_t m_bUserNeedsToAcceptWorkshopLegalAgreement;
};

struct RemoteStorageDownloadUGCResult_t {
    EResult m_eResult;
    UGCHandle_t m_hFile;
    AppId_t m_nAppID;
    int32 m_nSizeInBytes;
    char m_pchFileName[260];
    uint64 m_ulSteamIDOwner;
};

struct RemoteStorageGetPublishedFileDetailsResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nCreatorAppID;
    AppId_t m_nConsumerAppID;
    char m_rgchTitle[129];
    char m_rgchDescription[8000];
    UGCHandle_t m_hFile;
    UGCHandle_t m_hPreviewFile;
    uint64 m_ulSteamIDOwner;
    uint32 m_rtimeCreated;
    uint32 m_rtimeUpdated;
    ERemoteStoragePublishedFileVisibility m_eVisibility;
    uint8_t m_bBanned;
    char m_rgchTags[1025];
    uint8_t m_bTagsTruncated;
    char m_pchFileName[260];
    int32 m_nFileSize;
    int32 m_nPreviewFileSize;
    char m_rgchURL[256];
    EWorkshopFileType m_eFileType;
    uint8_t m_bAcceptedForUse;
};

struct RemoteStorageEnumerateWorkshopFilesResult_t {
    EResult m_eResult;
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
    PublishedFileId_t m_rgPublishedFileId[50];
    float m_rgScore[50];
    AppId_t m_nAppId;
    uint32 m_unStartIndex;
};

struct RemoteStorageGetPublishedItemVoteDetailsResult_t {
    EResult m_eResult;
    PublishedFileId_t m_unPublishedFileId;
    int32 m_nVotesFor;
    int32 m_nVotesAgainst;
    int32 m_nReports;
    float m_fScore;
};

struct RemoteStoragePublishedFileSubscribed_t {
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
};

struct RemoteStoragePublishedFileUnsubscribed_t {
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
};

struct RemoteStoragePublishedFileDeleted_t {
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
};

struct RemoteStorageUpdateUserPublishedItemVoteResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
};

struct RemoteStorageUserVoteDetails_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    EWorkshopVote m_eVote;
};

struct RemoteStorageEnumerateUserSharedWorkshopFilesResult_t {
    EResult m_eResult;
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
    PublishedFileId_t m_rgPublishedFileId[50];
};

struct RemoteStorageSetUserPublishedFileActionResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    EWorkshopFileAction m_eAction;
};

struct RemoteStorageEnumeratePublishedFilesByUserActionResult_t {
    EResult m_eResult;
    EWorkshopFileAction m_eAction;
    int32 m_nResultsReturned;
    int32 m_nTotalResultCount;
    PublishedFileId_t m_rgPublishedFileId[50];
    uint32 m_rgRTimeUpdated[50];
};

struct RemoteStoragePublishFileProgress_t {
    double m_dPercentFile;
    uint8_t m_bPreview;
};

struct RemoteStoragePublishedFileUpdated_t {
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
    uint64 m_ulUnused;
};

struct RemoteStorageFileWriteAsyncComplete_t {
    EResult m_eResult;
};

struct RemoteStorageFileReadAsyncComplete_t {
    SteamAPICall_t m_hFileReadAsync;
    EResult m_eResult;
    uint32 m_nOffset;
    uint32 m_cubRead;
};

struct RemoteStorageLocalFileChange_t {
};

struct UserStatsReceived_t {
    uint64 m_nGameID;
    EResult m_eResult;
    uint64_t m_steamIDUser;
};

struct UserStatsStored_t {
    uint64 m_nGameID;
    EResult m_eResult;
};

struct UserAchievementStored_t {
    uint64 m_nGameID;
    uint8_t m_bGroupAchievement;
    char m_rgchAchievementName[128];
    uint32 m_nCurProgress;
    uint32 m_nMaxProgress;
};

struct LeaderboardFindResult_t {
    SteamLeaderboard_t m_hSteamLeaderboard;
    uint8 m_bLeaderboardFound;
};

struct LeaderboardScoresDownloaded_t {
    SteamLeaderboard_t m_hSteamLeaderboard;
    SteamLeaderboardEntries_t m_hSteamLeaderboardEntries;
    int m_cEntryCount;
};

struct LeaderboardScoreUploaded_t {
    uint8 m_bSuccess;
    SteamLeaderboard_t m_hSteamLeaderboard;
    int32 m_nScore;
    uint8 m_bScoreChanged;
    int m_nGlobalRankNew;
    int m_nGlobalRankPrevious;
};

struct NumberOfCurrentPlayers_t {
    uint8 m_bSuccess;
    int32 m_cPlayers;
};

struct UserStatsUnloaded_t {
    uint64_t m_steamIDUser;
};

struct UserAchievementIconFetched_t {
    uint64_t m_nGameID;
    char m_rgchAchievementName[128];
    uint8_t m_bAchieved;
    int m_nIconHandle;
};

struct GlobalAchievementPercentagesReady_t {
    uint64 m_nGameID;
    EResult m_eResult;
};

struct LeaderboardUGCSet_t {
    EResult m_eResult;
    SteamLeaderboard_t m_hSteamLeaderboard;
};

struct GlobalStatsReceived_t {
    uint64 m_nGameID;
    EResult m_eResult;
};

struct DlcInstalled_t {
    AppId_t m_nAppID;
};

struct NewUrlLaunchParameters_t {
};

struct AppProofOfPurchaseKeyResponse_t {
    EResult m_eResult;
    uint32 m_nAppID;
    uint32 m_cchKeyLength;
    char m_rgchKey[240];
};

struct FileDetailsResult_t {
    EResult m_eResult;
    uint64 m_ulFileSize;
    uint8 m_FileSHA[20];
    uint32 m_unFlags;
};

struct TimedTrialStatus_t {
    AppId_t m_unAppID;
    uint8_t m_bIsOffline;
    uint32 m_unSecondsAllowed;
    uint32 m_unSecondsPlayed;
};

struct P2PSessionRequest_t {
    uint64_t m_steamIDRemote;
};

struct P2PSessionConnectFail_t {
    uint64_t m_steamIDRemote;
    uint8 m_eP2PSessionError;
};

struct SocketStatusCallback_t {
    SNetSocket_t m_hSocket;
    SNetListenSocket_t m_hListenSocket;
    uint64_t m_steamIDRemote;
    int m_eSNetSocketState;
};

struct ScreenshotReady_t {
    ScreenshotHandle m_hLocal;
    EResult m_eResult;
};

struct ScreenshotRequested_t {
};

struct PlaybackStatusHasChanged_t {
};

struct VolumeHasChanged_t {
    float m_flNewVolume;
};

struct HTTPRequestCompleted_t {
    HTTPRequestHandle m_hRequest;
    uint64 m_ulContextValue;
    uint8_t m_bRequestSuccessful;
    EHTTPStatusCode m_eStatusCode;
    uint32 m_unBodySize;
};

struct HTTPRequestHeadersReceived_t {
    HTTPRequestHandle m_hRequest;
    uint64 m_ulContextValue;
};

struct HTTPRequestDataReceived_t {
    HTTPRequestHandle m_hRequest;
    uint64 m_ulContextValue;
    uint32 m_cOffset;
    uint32 m_cBytesReceived;
};

struct SteamInputDeviceConnected_t {
    InputHandle_t m_ulConnectedDeviceHandle;
};

struct SteamInputDeviceDisconnected_t {
    InputHandle_t m_ulDisconnectedDeviceHandle;
};

struct SteamInputConfigurationLoaded_t {
    AppId_t m_unAppID;
    InputHandle_t m_ulDeviceHandle;
    uint64_t m_ulMappingCreator;
    uint32 m_unMajorRevision;
    uint32 m_unMinorRevision;
    uint8_t m_bUsesSteamInputAPI;
    uint8_t m_bUsesGamepadAPI;
};

struct SteamInputGamepadSlotChange_t {
    AppId_t m_unAppID;
    InputHandle_t m_ulDeviceHandle;
    ESteamInputType m_eDeviceType;
    int m_nOldGamepadSlot;
    int m_nNewGamepadSlot;
};

struct SteamUGCQueryCompleted_t {
    UGCQueryHandle_t m_handle;
    EResult m_eResult;
    uint32 m_unNumResultsReturned;
    uint32 m_unTotalMatchingResults;
    uint8_t m_bCachedData;
    char m_rgchNextCursor[256];
};

struct SteamUGCRequestUGCDetailsResult_t {
    SteamUGCDetails_t m_details;
    uint8_t m_bCachedData;
};

struct CreateItemResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    uint8_t m_bUserNeedsToAcceptWorkshopLegalAgreement;
};

struct SubmitItemUpdateResult_t {
    EResult m_eResult;
    uint8_t m_bUserNeedsToAcceptWorkshopLegalAgreement;
    PublishedFileId_t m_nPublishedFileId;
};

struct ItemInstalled_t {
    AppId_t m_unAppID;
    PublishedFileId_t m_nPublishedFileId;
    UGCHandle_t m_hLegacyContent;
    uint64 m_unManifestID;
};

struct DownloadItemResult_t {
    AppId_t m_unAppID;
    PublishedFileId_t m_nPublishedFileId;
    EResult m_eResult;
};

struct UserFavoriteItemsListChanged_t {
    PublishedFileId_t m_nPublishedFileId;
    EResult m_eResult;
    uint8_t m_bWasAddRequest;
};

struct SetUserItemVoteResult_t {
    PublishedFileId_t m_nPublishedFileId;
    EResult m_eResult;
    uint8_t m_bVoteUp;
};

struct GetUserItemVoteResult_t {
    PublishedFileId_t m_nPublishedFileId;
    EResult m_eResult;
    uint8_t m_bVotedUp;
    uint8_t m_bVotedDown;
    uint8_t m_bVoteSkipped;
};

struct StartPlaytimeTrackingResult_t {
    EResult m_eResult;
};

struct StopPlaytimeTrackingResult_t {
    EResult m_eResult;
};

struct AddUGCDependencyResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    PublishedFileId_t m_nChildPublishedFileId;
};

struct RemoveUGCDependencyResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    PublishedFileId_t m_nChildPublishedFileId;
};

struct AddAppDependencyResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
};

struct RemoveAppDependencyResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_nAppID;
};

struct GetAppDependenciesResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
    AppId_t m_rgAppIDs[32];
    uint32 m_nNumAppDependencies;
    uint32 m_nTotalNumAppDependencies;
};

struct DeleteItemResult_t {
    EResult m_eResult;
    PublishedFileId_t m_nPublishedFileId;
};

struct UserSubscribedItemsListChanged_t {
    AppId_t m_nAppID;
};

struct WorkshopEULAStatus_t {
    EResult m_eResult;
    AppId_t m_nAppID;
    uint32 m_unVersion;
    RTime32 m_rtAction;
    uint8_t m_bAccepted;
    uint8_t m_bNeedsAction;
};

struct HTML_BrowserReady_t {
    HHTMLBrowser unBrowserHandle;
};

struct HTML_NeedsPaint_t {
    HHTMLBrowser unBrowserHandle;
    const char * pBGRA;
    uint32 unWide;
    uint32 unTall;
    uint32 unUpdateX;
    uint32 unUpdateY;
    uint32 unUpdateWide;
    uint32 unUpdateTall;
    uint32 unScrollX;
    uint32 unScrollY;
    float flPageScale;
    uint32 unPageSerial;
};

struct HTML_StartRequest_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchURL;
    const char * pchTarget;
    const char * pchPostData;
    uint8_t bIsRedirect;
};

struct HTML_CloseBrowser_t {
    HHTMLBrowser unBrowserHandle;
};

struct HTML_URLChanged_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchURL;
    const char * pchPostData;
    uint8_t bIsRedirect;
    const char * pchPageTitle;
    uint8_t bNewNavigation;
};

struct HTML_FinishedRequest_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchURL;
    const char * pchPageTitle;
};

struct HTML_OpenLinkInNewTab_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchURL;
};

struct HTML_ChangedTitle_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchTitle;
};

struct HTML_SearchResults_t {
    HHTMLBrowser unBrowserHandle;
    uint32 unResults;
    uint32 unCurrentMatch;
};

struct HTML_CanGoBackAndForward_t {
    HHTMLBrowser unBrowserHandle;
    uint8_t bCanGoBack;
    uint8_t bCanGoForward;
};

struct HTML_HorizontalScroll_t {
    HHTMLBrowser unBrowserHandle;
    uint32 unScrollMax;
    uint32 unScrollCurrent;
    float flPageScale;
    uint8_t bVisible;
    uint32 unPageSize;
};

struct HTML_VerticalScroll_t {
    HHTMLBrowser unBrowserHandle;
    uint32 unScrollMax;
    uint32 unScrollCurrent;
    float flPageScale;
    uint8_t bVisible;
    uint32 unPageSize;
};

struct HTML_LinkAtPosition_t {
    HHTMLBrowser unBrowserHandle;
    uint32 x;
    uint32 y;
    const char * pchURL;
    uint8_t bInput;
    uint8_t bLiveLink;
};

struct HTML_JSAlert_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchMessage;
};

struct HTML_JSConfirm_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchMessage;
};

struct HTML_FileOpenDialog_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchTitle;
    const char * pchInitialFile;
};

struct HTML_NewWindow_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchURL;
    uint32 unX;
    uint32 unY;
    uint32 unWide;
    uint32 unTall;
    HHTMLBrowser unNewWindow_BrowserHandle_IGNORE;
};

struct HTML_SetCursor_t {
    HHTMLBrowser unBrowserHandle;
    uint32 eMouseCursor;
};

struct HTML_StatusText_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchMsg;
};

struct HTML_ShowToolTip_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchMsg;
};

struct HTML_UpdateToolTip_t {
    HHTMLBrowser unBrowserHandle;
    const char * pchMsg;
};

struct HTML_HideToolTip_t {
    HHTMLBrowser unBrowserHandle;
};

struct HTML_BrowserRestarted_t {
    HHTMLBrowser unBrowserHandle;
    HHTMLBrowser unOldBrowserHandle;
};

struct SteamInventoryResultReady_t {
    SteamInventoryResult_t m_handle;
    EResult m_result;
};

struct SteamInventoryFullUpdate_t {
    SteamInventoryResult_t m_handle;
};

struct SteamInventoryDefinitionUpdate_t {
};

struct SteamInventoryEligiblePromoItemDefIDs_t {
    EResult m_result;
    uint64_t m_steamID;
    int m_numEligiblePromoItemDefs;
    uint8_t m_bCachedData;
};

struct SteamInventoryStartPurchaseResult_t {
    EResult m_result;
    uint64 m_ulOrderID;
    uint64 m_ulTransID;
};

struct SteamInventoryRequestPricesResult_t {
    EResult m_result;
    char m_rgchCurrency[4];
};

struct SteamTimelineGamePhaseRecordingExists_t {
    char m_rgchPhaseID[64];
    uint64 m_ulRecordingMS;
    uint64 m_ulLongestClipMS;
    uint32 m_unClipCount;
    uint32 m_unScreenshotCount;
};

struct SteamTimelineEventRecordingExists_t {
    uint64 m_ulEventID;
    uint8_t m_bRecordingExists;
};

struct GetVideoURLResult_t {
    EResult m_eResult;
    AppId_t m_unVideoAppID;
    char m_rgchURL[256];
};

struct GetOPFSettingsResult_t {
    EResult m_eResult;
    AppId_t m_unVideoAppID;
};

struct BroadcastUploadStart_t {
    uint8_t m_bIsRTMP;
};

struct BroadcastUploadStop_t {
    EBroadcastUploadResult m_eResult;
};

struct SteamParentalSettingsChanged_t {
};

struct SteamRemotePlaySessionConnected_t {
    RemotePlaySessionID_t m_unSessionID;
};

struct SteamRemotePlaySessionDisconnected_t {
    RemotePlaySessionID_t m_unSessionID;
};

struct SteamRemotePlayTogetherGuestInvite_t {
    char m_szConnectURL[1024];
};

struct SteamRemotePlaySessionAvatarLoaded_t {
    RemotePlaySessionID_t m_unSessionID;
    int m_iImage;
    int m_iWide;
    int m_iTall;
};

struct SteamNetworkingMessagesSessionRequest_t {
    SteamNetworkingIdentity m_identityRemote;
};

struct SteamNetworkingMessagesSessionFailed_t {
    SteamNetConnectionInfo_t m_info;
};

struct SteamNetConnectionStatusChangedCallback_t {
    HSteamNetConnection m_hConn;
    SteamNetConnectionInfo_t m_info;
    ESteamNetworkingConnectionState m_eOldState;
};

struct SteamNetAuthenticationStatus_t {
    ESteamNetworkingAvailability m_eAvail;
    char m_debugMsg[256];
};

struct SteamRelayNetworkStatus_t {
    ESteamNetworkingAvailability m_eAvail;
    int m_bPingMeasurementInProgress;
    ESteamNetworkingAvailability m_eAvailNetworkConfig;
    ESteamNetworkingAvailability m_eAvailAnyRelay;
    char m_debugMsg[256];
};

struct GSClientApprove_t {
    uint64_t m_SteamID;
    uint64_t m_OwnerSteamID;
};

struct GSClientDeny_t {
    uint64_t m_SteamID;
    EDenyReason m_eDenyReason;
    char m_rgchOptionalText[128];
};

struct GSClientKick_t {
    uint64_t m_SteamID;
    EDenyReason m_eDenyReason;
};

struct GSClientAchievementStatus_t {
    uint64 m_SteamID;
    char m_pchAchievement[128];
    uint8_t m_bUnlocked;
};

struct GSPolicyResponse_t {
    uint8 m_bSecure;
};

struct GSGameplayStats_t {
    EResult m_eResult;
    int32 m_nRank;
    uint32 m_unTotalConnects;
    uint32 m_unTotalMinutesPlayed;
};

struct GSClientGroupStatus_t {
    uint64_t m_SteamIDUser;
    uint64_t m_SteamIDGroup;
    uint8_t m_bMember;
    uint8_t m_bOfficer;
};

struct GSReputation_t {
    EResult m_eResult;
    uint32 m_unReputationScore;
    uint8_t m_bBanned;
    uint32 m_unBannedIP;
    uint16 m_usBannedPort;
    uint64 m_ulBannedGameID;
    uint32 m_unBanExpires;
};

struct AssociateWithClanResult_t {
    EResult m_eResult;
};

struct ComputeNewPlayerCompatibilityResult_t {
    EResult m_eResult;
    int m_cPlayersThatDontLikeCandidate;
    int m_cPlayersThatCandidateDoesntLike;
    int m_cClanPlayersThatDontLikeCandidate;
    uint64_t m_SteamIDCandidate;
};

struct GSStatsReceived_t {
    EResult m_eResult;
    uint64_t m_steamIDUser;
};

struct GSStatsStored_t {
    EResult m_eResult;
    uint64_t m_steamIDUser;
};

struct GSStatsUnloaded_t {
    uint64_t m_steamIDUser;
};

struct SteamNetworkingFakeIPResult_t {
    EResult m_eResult;
    SteamNetworkingIdentity m_identity;
    uint32 m_unIP;
    uint16 m_unPorts[8];
};

/* interface accessor functions */
void* SteamAPI_SteamUser_v023(void);
void* SteamAPI_SteamFriends_v018(void);
void* SteamAPI_SteamUtils_v010(void);
void* SteamAPI_SteamGameServerUtils_v010(void);
void* SteamAPI_SteamMatchmaking_v009(void);
void* SteamAPI_SteamMatchmakingServers_v002(void);
void* SteamAPI_SteamParties_v002(void);
void* SteamAPI_SteamRemoteStorage_v016(void);
void* SteamAPI_SteamUserStats_v013(void);
void* SteamAPI_SteamApps_v009(void);
void* SteamAPI_SteamNetworking_v006(void);
void* SteamAPI_SteamGameServerNetworking_v006(void);
void* SteamAPI_SteamScreenshots_v003(void);
void* SteamAPI_SteamMusic_v001(void);
void* SteamAPI_SteamHTTP_v003(void);
void* SteamAPI_SteamGameServerHTTP_v003(void);
void* SteamAPI_SteamInput_v006(void);
void* SteamAPI_SteamController_v008(void);
void* SteamAPI_SteamUGC_v021(void);
void* SteamAPI_SteamGameServerUGC_v021(void);
void* SteamAPI_SteamHTMLSurface_v005(void);
void* SteamAPI_SteamInventory_v003(void);
void* SteamAPI_SteamGameServerInventory_v003(void);
void* SteamAPI_SteamTimeline_v004(void);
void* SteamAPI_SteamVideo_v007(void);
void* SteamAPI_SteamParentalSettings_v001(void);
void* SteamAPI_SteamRemotePlay_v004(void);
void* SteamAPI_SteamNetworkingMessages_SteamAPI_v002(void);
void* SteamAPI_SteamGameServerNetworkingMessages_SteamAPI_v002(void);
void* SteamAPI_SteamNetworkingSockets_SteamAPI_v012(void);
void* SteamAPI_SteamGameServerNetworkingSockets_SteamAPI_v012(void);
void* SteamAPI_SteamNetworkingUtils_SteamAPI_v004(void);
void* SteamAPI_SteamGameServer_v015(void);
void* SteamAPI_SteamGameServerStats_v001(void);

/* interface method prototypes */
/* ISteamClient */
HSteamPipe SteamAPI_ISteamClient_CreateSteamPipe(void* self);
uint8_t SteamAPI_ISteamClient_BReleaseSteamPipe(void* self, HSteamPipe hSteamPipe);
HSteamUser SteamAPI_ISteamClient_ConnectToGlobalUser(void* self, HSteamPipe hSteamPipe);
HSteamUser SteamAPI_ISteamClient_CreateLocalUser(void* self, HSteamPipe * phSteamPipe, EAccountType eAccountType);
void SteamAPI_ISteamClient_ReleaseUser(void* self, HSteamPipe hSteamPipe, HSteamUser hUser);
void * SteamAPI_ISteamClient_GetISteamUser(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamGameServer(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void SteamAPI_ISteamClient_SetLocalIPBinding(void* self, const SteamIPAddress_t * unIP, uint16 usPort);
void * SteamAPI_ISteamClient_GetISteamFriends(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamUtils(void* self, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamMatchmaking(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamMatchmakingServers(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamGenericInterface(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamUserStats(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamGameServerStats(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamApps(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamNetworking(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamRemoteStorage(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamScreenshots(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
uint32 SteamAPI_ISteamClient_GetIPCCallCount(void* self);
void SteamAPI_ISteamClient_SetWarningMessageHook(void* self, SteamAPIWarningMessageHook_t pFunction);
uint8_t SteamAPI_ISteamClient_BShutdownIfAllPipesClosed(void* self);
void * SteamAPI_ISteamClient_GetISteamHTTP(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamController(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamUGC(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamMusic(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamHTMLSurface(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamInventory(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamVideo(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamParentalSettings(void* self, HSteamUser hSteamuser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamInput(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamParties(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);
void * SteamAPI_ISteamClient_GetISteamRemotePlay(void* self, HSteamUser hSteamUser, HSteamPipe hSteamPipe, const char * pchVersion);

/* ISteamUser */
HSteamUser SteamAPI_ISteamUser_GetHSteamUser(void* self);
uint8_t SteamAPI_ISteamUser_BLoggedOn(void* self);
uint64_t SteamAPI_ISteamUser_GetSteamID(void* self);
int SteamAPI_ISteamUser_InitiateGameConnection_DEPRECATED(void* self, void * pAuthBlob, int cbMaxAuthBlob, uint64_t steamIDGameServer, uint32 unIPServer, uint16 usPortServer, uint8_t bSecure);
void SteamAPI_ISteamUser_TerminateGameConnection_DEPRECATED(void* self, uint32 unIPServer, uint16 usPortServer);
void SteamAPI_ISteamUser_TrackAppUsageEvent(void* self, uint64_t gameID, int eAppUsageEvent, const char * pchExtraInfo);
uint8_t SteamAPI_ISteamUser_GetUserDataFolder(void* self, char * pchBuffer, int cubBuffer);
void SteamAPI_ISteamUser_StartVoiceRecording(void* self);
void SteamAPI_ISteamUser_StopVoiceRecording(void* self);
EVoiceResult SteamAPI_ISteamUser_GetAvailableVoice(void* self, uint32 * pcbCompressed, uint32 * pcbUncompressed_Deprecated, uint32 nUncompressedVoiceDesiredSampleRate_Deprecated);
EVoiceResult SteamAPI_ISteamUser_GetVoice(void* self, uint8_t bWantCompressed, void * pDestBuffer, uint32 cbDestBufferSize, uint32 * nBytesWritten, uint8_t bWantUncompressed_Deprecated, void * pUncompressedDestBuffer_Deprecated, uint32 cbUncompressedDestBufferSize_Deprecated, uint32 * nUncompressBytesWritten_Deprecated, uint32 nUncompressedVoiceDesiredSampleRate_Deprecated);
EVoiceResult SteamAPI_ISteamUser_DecompressVoice(void* self, const void * pCompressed, uint32 cbCompressed, void * pDestBuffer, uint32 cbDestBufferSize, uint32 * nBytesWritten, uint32 nDesiredSampleRate);
uint32 SteamAPI_ISteamUser_GetVoiceOptimalSampleRate(void* self);
HAuthTicket SteamAPI_ISteamUser_GetAuthSessionTicket(void* self, void * pTicket, int cbMaxTicket, uint32 * pcbTicket, const SteamNetworkingIdentity * pSteamNetworkingIdentity);
HAuthTicket SteamAPI_ISteamUser_GetAuthTicketForWebApi(void* self, const char * pchIdentity);
EBeginAuthSessionResult SteamAPI_ISteamUser_BeginAuthSession(void* self, const void * pAuthTicket, int cbAuthTicket, uint64_t steamID);
void SteamAPI_ISteamUser_EndAuthSession(void* self, uint64_t steamID);
void SteamAPI_ISteamUser_CancelAuthTicket(void* self, HAuthTicket hAuthTicket);
EUserHasLicenseForAppResult SteamAPI_ISteamUser_UserHasLicenseForApp(void* self, uint64_t steamID, AppId_t appID);
uint8_t SteamAPI_ISteamUser_BIsBehindNAT(void* self);
void SteamAPI_ISteamUser_AdvertiseGame(void* self, uint64_t steamIDGameServer, uint32 unIPServer, uint16 usPortServer);
SteamAPICall_t SteamAPI_ISteamUser_RequestEncryptedAppTicket(void* self, void * pDataToInclude, int cbDataToInclude);
uint8_t SteamAPI_ISteamUser_GetEncryptedAppTicket(void* self, void * pTicket, int cbMaxTicket, uint32 * pcbTicket);
int SteamAPI_ISteamUser_GetGameBadgeLevel(void* self, int nSeries, uint8_t bFoil);
int SteamAPI_ISteamUser_GetPlayerSteamLevel(void* self);
SteamAPICall_t SteamAPI_ISteamUser_RequestStoreAuthURL(void* self, const char * pchRedirectURL);
uint8_t SteamAPI_ISteamUser_BIsPhoneVerified(void* self);
uint8_t SteamAPI_ISteamUser_BIsTwoFactorEnabled(void* self);
uint8_t SteamAPI_ISteamUser_BIsPhoneIdentifying(void* self);
uint8_t SteamAPI_ISteamUser_BIsPhoneRequiringVerification(void* self);
SteamAPICall_t SteamAPI_ISteamUser_GetMarketEligibility(void* self);
SteamAPICall_t SteamAPI_ISteamUser_GetDurationControl(void* self);
uint8_t SteamAPI_ISteamUser_BSetDurationControlOnlineState(void* self, EDurationControlOnlineState eNewState);

/* ISteamFriends */
const char * SteamAPI_ISteamFriends_GetPersonaName(void* self);
EPersonaState SteamAPI_ISteamFriends_GetPersonaState(void* self);
int SteamAPI_ISteamFriends_GetFriendCount(void* self, int iFriendFlags);
uint64_t SteamAPI_ISteamFriends_GetFriendByIndex(void* self, int iFriend, int iFriendFlags);
EFriendRelationship SteamAPI_ISteamFriends_GetFriendRelationship(void* self, uint64_t steamIDFriend);
EPersonaState SteamAPI_ISteamFriends_GetFriendPersonaState(void* self, uint64_t steamIDFriend);
const char * SteamAPI_ISteamFriends_GetFriendPersonaName(void* self, uint64_t steamIDFriend);
uint8_t SteamAPI_ISteamFriends_GetFriendGamePlayed(void* self, uint64_t steamIDFriend, FriendGameInfo_t * pFriendGameInfo);
const char * SteamAPI_ISteamFriends_GetFriendPersonaNameHistory(void* self, uint64_t steamIDFriend, int iPersonaName);
int SteamAPI_ISteamFriends_GetFriendSteamLevel(void* self, uint64_t steamIDFriend);
const char * SteamAPI_ISteamFriends_GetPlayerNickname(void* self, uint64_t steamIDPlayer);
int SteamAPI_ISteamFriends_GetFriendsGroupCount(void* self);
FriendsGroupID_t SteamAPI_ISteamFriends_GetFriendsGroupIDByIndex(void* self, int iFG);
const char * SteamAPI_ISteamFriends_GetFriendsGroupName(void* self, FriendsGroupID_t friendsGroupID);
int SteamAPI_ISteamFriends_GetFriendsGroupMembersCount(void* self, FriendsGroupID_t friendsGroupID);
void SteamAPI_ISteamFriends_GetFriendsGroupMembersList(void* self, FriendsGroupID_t friendsGroupID, uint64_t * pOutSteamIDMembers, int nMembersCount);
uint8_t SteamAPI_ISteamFriends_HasFriend(void* self, uint64_t steamIDFriend, int iFriendFlags);
int SteamAPI_ISteamFriends_GetClanCount(void* self);
uint64_t SteamAPI_ISteamFriends_GetClanByIndex(void* self, int iClan);
const char * SteamAPI_ISteamFriends_GetClanName(void* self, uint64_t steamIDClan);
const char * SteamAPI_ISteamFriends_GetClanTag(void* self, uint64_t steamIDClan);
uint8_t SteamAPI_ISteamFriends_GetClanActivityCounts(void* self, uint64_t steamIDClan, int * pnOnline, int * pnInGame, int * pnChatting);
SteamAPICall_t SteamAPI_ISteamFriends_DownloadClanActivityCounts(void* self, uint64_t * psteamIDClans, int cClansToRequest);
int SteamAPI_ISteamFriends_GetFriendCountFromSource(void* self, uint64_t steamIDSource);
uint64_t SteamAPI_ISteamFriends_GetFriendFromSourceByIndex(void* self, uint64_t steamIDSource, int iFriend);
uint8_t SteamAPI_ISteamFriends_IsUserInSource(void* self, uint64_t steamIDUser, uint64_t steamIDSource);
void SteamAPI_ISteamFriends_SetInGameVoiceSpeaking(void* self, uint64_t steamIDUser, uint8_t bSpeaking);
void SteamAPI_ISteamFriends_ActivateGameOverlay(void* self, const char * pchDialog);
void SteamAPI_ISteamFriends_ActivateGameOverlayToUser(void* self, const char * pchDialog, uint64_t steamID);
void SteamAPI_ISteamFriends_ActivateGameOverlayToWebPage(void* self, const char * pchURL, EActivateGameOverlayToWebPageMode eMode);
void SteamAPI_ISteamFriends_ActivateGameOverlayToStore(void* self, AppId_t nAppID, EOverlayToStoreFlag eFlag);
void SteamAPI_ISteamFriends_SetPlayedWith(void* self, uint64_t steamIDUserPlayedWith);
void SteamAPI_ISteamFriends_ActivateGameOverlayInviteDialog(void* self, uint64_t steamIDLobby);
int SteamAPI_ISteamFriends_GetSmallFriendAvatar(void* self, uint64_t steamIDFriend);
int SteamAPI_ISteamFriends_GetMediumFriendAvatar(void* self, uint64_t steamIDFriend);
int SteamAPI_ISteamFriends_GetLargeFriendAvatar(void* self, uint64_t steamIDFriend);
uint8_t SteamAPI_ISteamFriends_RequestUserInformation(void* self, uint64_t steamIDUser, uint8_t bRequireNameOnly);
SteamAPICall_t SteamAPI_ISteamFriends_RequestClanOfficerList(void* self, uint64_t steamIDClan);
uint64_t SteamAPI_ISteamFriends_GetClanOwner(void* self, uint64_t steamIDClan);
int SteamAPI_ISteamFriends_GetClanOfficerCount(void* self, uint64_t steamIDClan);
uint64_t SteamAPI_ISteamFriends_GetClanOfficerByIndex(void* self, uint64_t steamIDClan, int iOfficer);
uint8_t SteamAPI_ISteamFriends_SetRichPresence(void* self, const char * pchKey, const char * pchValue);
void SteamAPI_ISteamFriends_ClearRichPresence(void* self);
const char * SteamAPI_ISteamFriends_GetFriendRichPresence(void* self, uint64_t steamIDFriend, const char * pchKey);
int SteamAPI_ISteamFriends_GetFriendRichPresenceKeyCount(void* self, uint64_t steamIDFriend);
const char * SteamAPI_ISteamFriends_GetFriendRichPresenceKeyByIndex(void* self, uint64_t steamIDFriend, int iKey);
void SteamAPI_ISteamFriends_RequestFriendRichPresence(void* self, uint64_t steamIDFriend);
uint8_t SteamAPI_ISteamFriends_InviteUserToGame(void* self, uint64_t steamIDFriend, const char * pchConnectString);
int SteamAPI_ISteamFriends_GetCoplayFriendCount(void* self);
uint64_t SteamAPI_ISteamFriends_GetCoplayFriend(void* self, int iCoplayFriend);
int SteamAPI_ISteamFriends_GetFriendCoplayTime(void* self, uint64_t steamIDFriend);
AppId_t SteamAPI_ISteamFriends_GetFriendCoplayGame(void* self, uint64_t steamIDFriend);
SteamAPICall_t SteamAPI_ISteamFriends_JoinClanChatRoom(void* self, uint64_t steamIDClan);
uint8_t SteamAPI_ISteamFriends_LeaveClanChatRoom(void* self, uint64_t steamIDClan);
int SteamAPI_ISteamFriends_GetClanChatMemberCount(void* self, uint64_t steamIDClan);
uint64_t SteamAPI_ISteamFriends_GetChatMemberByIndex(void* self, uint64_t steamIDClan, int iUser);
uint8_t SteamAPI_ISteamFriends_SendClanChatMessage(void* self, uint64_t steamIDClanChat, const char * pchText);
int SteamAPI_ISteamFriends_GetClanChatMessage(void* self, uint64_t steamIDClanChat, int iMessage, void * prgchText, int cchTextMax, EChatEntryType * peChatEntryType, uint64_t * psteamidChatter);
uint8_t SteamAPI_ISteamFriends_IsClanChatAdmin(void* self, uint64_t steamIDClanChat, uint64_t steamIDUser);
uint8_t SteamAPI_ISteamFriends_IsClanChatWindowOpenInSteam(void* self, uint64_t steamIDClanChat);
uint8_t SteamAPI_ISteamFriends_OpenClanChatWindowInSteam(void* self, uint64_t steamIDClanChat);
uint8_t SteamAPI_ISteamFriends_CloseClanChatWindowInSteam(void* self, uint64_t steamIDClanChat);
uint8_t SteamAPI_ISteamFriends_SetListenForFriendsMessages(void* self, uint8_t bInterceptEnabled);
uint8_t SteamAPI_ISteamFriends_ReplyToFriendMessage(void* self, uint64_t steamIDFriend, const char * pchMsgToSend);
int SteamAPI_ISteamFriends_GetFriendMessage(void* self, uint64_t steamIDFriend, int iMessageID, void * pvData, int cubData, EChatEntryType * peChatEntryType);
SteamAPICall_t SteamAPI_ISteamFriends_GetFollowerCount(void* self, uint64_t steamID);
SteamAPICall_t SteamAPI_ISteamFriends_IsFollowing(void* self, uint64_t steamID);
SteamAPICall_t SteamAPI_ISteamFriends_EnumerateFollowingList(void* self, uint32 unStartIndex);
uint8_t SteamAPI_ISteamFriends_IsClanPublic(void* self, uint64_t steamIDClan);
uint8_t SteamAPI_ISteamFriends_IsClanOfficialGameGroup(void* self, uint64_t steamIDClan);
int SteamAPI_ISteamFriends_GetNumChatsWithUnreadPriorityMessages(void* self);
void SteamAPI_ISteamFriends_ActivateGameOverlayRemotePlayTogetherInviteDialog(void* self, uint64_t steamIDLobby);
uint8_t SteamAPI_ISteamFriends_RegisterProtocolInOverlayBrowser(void* self, const char * pchProtocol);
void SteamAPI_ISteamFriends_ActivateGameOverlayInviteDialogConnectString(void* self, const char * pchConnectString);
SteamAPICall_t SteamAPI_ISteamFriends_RequestEquippedProfileItems(void* self, uint64_t steamID);
uint8_t SteamAPI_ISteamFriends_BHasEquippedProfileItem(void* self, uint64_t steamID, ECommunityProfileItemType itemType);
const char * SteamAPI_ISteamFriends_GetProfileItemPropertyString(void* self, uint64_t steamID, ECommunityProfileItemType itemType, ECommunityProfileItemProperty prop);
uint32 SteamAPI_ISteamFriends_GetProfileItemPropertyUint(void* self, uint64_t steamID, ECommunityProfileItemType itemType, ECommunityProfileItemProperty prop);

/* ISteamUtils */
uint32 SteamAPI_ISteamUtils_GetSecondsSinceAppActive(void* self);
uint32 SteamAPI_ISteamUtils_GetSecondsSinceComputerActive(void* self);
EUniverse SteamAPI_ISteamUtils_GetConnectedUniverse(void* self);
uint32 SteamAPI_ISteamUtils_GetServerRealTime(void* self);
const char * SteamAPI_ISteamUtils_GetIPCountry(void* self);
uint8_t SteamAPI_ISteamUtils_GetImageSize(void* self, int iImage, uint32 * pnWidth, uint32 * pnHeight);
uint8_t SteamAPI_ISteamUtils_GetImageRGBA(void* self, int iImage, uint8 * pubDest, int nDestBufferSize);
uint8 SteamAPI_ISteamUtils_GetCurrentBatteryPower(void* self);
uint32 SteamAPI_ISteamUtils_GetAppID(void* self);
void SteamAPI_ISteamUtils_SetOverlayNotificationPosition(void* self, ENotificationPosition eNotificationPosition);
uint8_t SteamAPI_ISteamUtils_IsAPICallCompleted(void* self, SteamAPICall_t hSteamAPICall, uint8_t * pbFailed);
ESteamAPICallFailure SteamAPI_ISteamUtils_GetAPICallFailureReason(void* self, SteamAPICall_t hSteamAPICall);
uint8_t SteamAPI_ISteamUtils_GetAPICallResult(void* self, SteamAPICall_t hSteamAPICall, void * pCallback, int cubCallback, int iCallbackExpected, uint8_t * pbFailed);
uint32 SteamAPI_ISteamUtils_GetIPCCallCount(void* self);
void SteamAPI_ISteamUtils_SetWarningMessageHook(void* self, SteamAPIWarningMessageHook_t pFunction);
uint8_t SteamAPI_ISteamUtils_IsOverlayEnabled(void* self);
uint8_t SteamAPI_ISteamUtils_BOverlayNeedsPresent(void* self);
SteamAPICall_t SteamAPI_ISteamUtils_CheckFileSignature(void* self, const char * szFileName);
uint8_t SteamAPI_ISteamUtils_ShowGamepadTextInput(void* self, EGamepadTextInputMode eInputMode, EGamepadTextInputLineMode eLineInputMode, const char * pchDescription, uint32 unCharMax, const char * pchExistingText);
uint32 SteamAPI_ISteamUtils_GetEnteredGamepadTextLength(void* self);
uint8_t SteamAPI_ISteamUtils_GetEnteredGamepadTextInput(void* self, char * pchText, uint32 cchText);
const char * SteamAPI_ISteamUtils_GetSteamUILanguage(void* self);
uint8_t SteamAPI_ISteamUtils_IsSteamRunningInVR(void* self);
void SteamAPI_ISteamUtils_SetOverlayNotificationInset(void* self, int nHorizontalInset, int nVerticalInset);
uint8_t SteamAPI_ISteamUtils_IsSteamInBigPictureMode(void* self);
void SteamAPI_ISteamUtils_StartVRDashboard(void* self);
uint8_t SteamAPI_ISteamUtils_IsVRHeadsetStreamingEnabled(void* self);
void SteamAPI_ISteamUtils_SetVRHeadsetStreamingEnabled(void* self, uint8_t bEnabled);
uint8_t SteamAPI_ISteamUtils_IsSteamChinaLauncher(void* self);
uint8_t SteamAPI_ISteamUtils_InitFilterText(void* self, uint32 unFilterOptions);
int SteamAPI_ISteamUtils_FilterText(void* self, ETextFilteringContext eContext, uint64_t sourceSteamID, const char * pchInputMessage, char * pchOutFilteredText, uint32 nByteSizeOutFilteredText);
ESteamIPv6ConnectivityState SteamAPI_ISteamUtils_GetIPv6ConnectivityState(void* self, ESteamIPv6ConnectivityProtocol eProtocol);
uint8_t SteamAPI_ISteamUtils_IsSteamRunningOnSteamDeck(void* self);
uint8_t SteamAPI_ISteamUtils_ShowFloatingGamepadTextInput(void* self, EFloatingGamepadTextInputMode eKeyboardMode, int nTextFieldXPosition, int nTextFieldYPosition, int nTextFieldWidth, int nTextFieldHeight);
void SteamAPI_ISteamUtils_SetGameLauncherMode(void* self, uint8_t bLauncherMode);
uint8_t SteamAPI_ISteamUtils_DismissFloatingGamepadTextInput(void* self);
uint8_t SteamAPI_ISteamUtils_DismissGamepadTextInput(void* self);

/* ISteamMatchmaking */
int SteamAPI_ISteamMatchmaking_GetFavoriteGameCount(void* self);
uint8_t SteamAPI_ISteamMatchmaking_GetFavoriteGame(void* self, int iGame, AppId_t * pnAppID, uint32 * pnIP, uint16 * pnConnPort, uint16 * pnQueryPort, uint32 * punFlags, uint32 * pRTime32LastPlayedOnServer);
int SteamAPI_ISteamMatchmaking_AddFavoriteGame(void* self, AppId_t nAppID, uint32 nIP, uint16 nConnPort, uint16 nQueryPort, uint32 unFlags, uint32 rTime32LastPlayedOnServer);
uint8_t SteamAPI_ISteamMatchmaking_RemoveFavoriteGame(void* self, AppId_t nAppID, uint32 nIP, uint16 nConnPort, uint16 nQueryPort, uint32 unFlags);
SteamAPICall_t SteamAPI_ISteamMatchmaking_RequestLobbyList(void* self);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListStringFilter(void* self, const char * pchKeyToMatch, const char * pchValueToMatch, ELobbyComparison eComparisonType);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListNumericalFilter(void* self, const char * pchKeyToMatch, int nValueToMatch, ELobbyComparison eComparisonType);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListNearValueFilter(void* self, const char * pchKeyToMatch, int nValueToBeCloseTo);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListFilterSlotsAvailable(void* self, int nSlotsAvailable);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListDistanceFilter(void* self, ELobbyDistanceFilter eLobbyDistanceFilter);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListResultCountFilter(void* self, int cMaxResults);
void SteamAPI_ISteamMatchmaking_AddRequestLobbyListCompatibleMembersFilter(void* self, uint64_t steamIDLobby);
uint64_t SteamAPI_ISteamMatchmaking_GetLobbyByIndex(void* self, int iLobby);
SteamAPICall_t SteamAPI_ISteamMatchmaking_CreateLobby(void* self, ELobbyType eLobbyType, int cMaxMembers);
SteamAPICall_t SteamAPI_ISteamMatchmaking_JoinLobby(void* self, uint64_t steamIDLobby);
void SteamAPI_ISteamMatchmaking_LeaveLobby(void* self, uint64_t steamIDLobby);
uint8_t SteamAPI_ISteamMatchmaking_InviteUserToLobby(void* self, uint64_t steamIDLobby, uint64_t steamIDInvitee);
int SteamAPI_ISteamMatchmaking_GetNumLobbyMembers(void* self, uint64_t steamIDLobby);
uint64_t SteamAPI_ISteamMatchmaking_GetLobbyMemberByIndex(void* self, uint64_t steamIDLobby, int iMember);
const char * SteamAPI_ISteamMatchmaking_GetLobbyData(void* self, uint64_t steamIDLobby, const char * pchKey);
uint8_t SteamAPI_ISteamMatchmaking_SetLobbyData(void* self, uint64_t steamIDLobby, const char * pchKey, const char * pchValue);
int SteamAPI_ISteamMatchmaking_GetLobbyDataCount(void* self, uint64_t steamIDLobby);
uint8_t SteamAPI_ISteamMatchmaking_GetLobbyDataByIndex(void* self, uint64_t steamIDLobby, int iLobbyData, char * pchKey, int cchKeyBufferSize, char * pchValue, int cchValueBufferSize);
uint8_t SteamAPI_ISteamMatchmaking_DeleteLobbyData(void* self, uint64_t steamIDLobby, const char * pchKey);
const char * SteamAPI_ISteamMatchmaking_GetLobbyMemberData(void* self, uint64_t steamIDLobby, uint64_t steamIDUser, const char * pchKey);
void SteamAPI_ISteamMatchmaking_SetLobbyMemberData(void* self, uint64_t steamIDLobby, const char * pchKey, const char * pchValue);
uint8_t SteamAPI_ISteamMatchmaking_SendLobbyChatMsg(void* self, uint64_t steamIDLobby, const void * pvMsgBody, int cubMsgBody);
int SteamAPI_ISteamMatchmaking_GetLobbyChatEntry(void* self, uint64_t steamIDLobby, int iChatID, uint64_t * pSteamIDUser, void * pvData, int cubData, EChatEntryType * peChatEntryType);
uint8_t SteamAPI_ISteamMatchmaking_RequestLobbyData(void* self, uint64_t steamIDLobby);
void SteamAPI_ISteamMatchmaking_SetLobbyGameServer(void* self, uint64_t steamIDLobby, uint32 unGameServerIP, uint16 unGameServerPort, uint64_t steamIDGameServer);
uint8_t SteamAPI_ISteamMatchmaking_GetLobbyGameServer(void* self, uint64_t steamIDLobby, uint32 * punGameServerIP, uint16 * punGameServerPort, uint64_t * psteamIDGameServer);
uint8_t SteamAPI_ISteamMatchmaking_SetLobbyMemberLimit(void* self, uint64_t steamIDLobby, int cMaxMembers);
int SteamAPI_ISteamMatchmaking_GetLobbyMemberLimit(void* self, uint64_t steamIDLobby);
uint8_t SteamAPI_ISteamMatchmaking_SetLobbyType(void* self, uint64_t steamIDLobby, ELobbyType eLobbyType);
uint8_t SteamAPI_ISteamMatchmaking_SetLobbyJoinable(void* self, uint64_t steamIDLobby, uint8_t bLobbyJoinable);
uint64_t SteamAPI_ISteamMatchmaking_GetLobbyOwner(void* self, uint64_t steamIDLobby);
uint8_t SteamAPI_ISteamMatchmaking_SetLobbyOwner(void* self, uint64_t steamIDLobby, uint64_t steamIDNewOwner);
uint8_t SteamAPI_ISteamMatchmaking_SetLinkedLobby(void* self, uint64_t steamIDLobby, uint64_t steamIDLobbyDependent);

/* ISteamMatchmakingServerListResponse */
void SteamAPI_ISteamMatchmakingServerListResponse_ServerResponded(void* self, HServerListRequest hRequest, int iServer);
void SteamAPI_ISteamMatchmakingServerListResponse_ServerFailedToRespond(void* self, HServerListRequest hRequest, int iServer);
void SteamAPI_ISteamMatchmakingServerListResponse_RefreshComplete(void* self, HServerListRequest hRequest, EMatchMakingServerResponse response);

/* ISteamMatchmakingPingResponse */
void SteamAPI_ISteamMatchmakingPingResponse_ServerResponded(void* self, gameserveritem_t * server);
void SteamAPI_ISteamMatchmakingPingResponse_ServerFailedToRespond(void* self);

/* ISteamMatchmakingPlayersResponse */
void SteamAPI_ISteamMatchmakingPlayersResponse_AddPlayerToList(void* self, const char * pchName, int nScore, float flTimePlayed);
void SteamAPI_ISteamMatchmakingPlayersResponse_PlayersFailedToRespond(void* self);
void SteamAPI_ISteamMatchmakingPlayersResponse_PlayersRefreshComplete(void* self);

/* ISteamMatchmakingRulesResponse */
void SteamAPI_ISteamMatchmakingRulesResponse_RulesResponded(void* self, const char * pchRule, const char * pchValue);
void SteamAPI_ISteamMatchmakingRulesResponse_RulesFailedToRespond(void* self);
void SteamAPI_ISteamMatchmakingRulesResponse_RulesRefreshComplete(void* self);

/* ISteamMatchmakingServers */
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestInternetServerList(void* self, AppId_t iApp, MatchMakingKeyValuePair_t ** ppchFilters, uint32 nFilters, void * pRequestServersResponse);
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestLANServerList(void* self, AppId_t iApp, void * pRequestServersResponse);
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestFriendsServerList(void* self, AppId_t iApp, MatchMakingKeyValuePair_t ** ppchFilters, uint32 nFilters, void * pRequestServersResponse);
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestFavoritesServerList(void* self, AppId_t iApp, MatchMakingKeyValuePair_t ** ppchFilters, uint32 nFilters, void * pRequestServersResponse);
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestHistoryServerList(void* self, AppId_t iApp, MatchMakingKeyValuePair_t ** ppchFilters, uint32 nFilters, void * pRequestServersResponse);
HServerListRequest SteamAPI_ISteamMatchmakingServers_RequestSpectatorServerList(void* self, AppId_t iApp, MatchMakingKeyValuePair_t ** ppchFilters, uint32 nFilters, void * pRequestServersResponse);
void SteamAPI_ISteamMatchmakingServers_ReleaseRequest(void* self, HServerListRequest hServerListRequest);
gameserveritem_t * SteamAPI_ISteamMatchmakingServers_GetServerDetails(void* self, HServerListRequest hRequest, int iServer);
void SteamAPI_ISteamMatchmakingServers_CancelQuery(void* self, HServerListRequest hRequest);
void SteamAPI_ISteamMatchmakingServers_RefreshQuery(void* self, HServerListRequest hRequest);
uint8_t SteamAPI_ISteamMatchmakingServers_IsRefreshing(void* self, HServerListRequest hRequest);
int SteamAPI_ISteamMatchmakingServers_GetServerCount(void* self, HServerListRequest hRequest);
void SteamAPI_ISteamMatchmakingServers_RefreshServer(void* self, HServerListRequest hRequest, int iServer);
HServerQuery SteamAPI_ISteamMatchmakingServers_PingServer(void* self, uint32 unIP, uint16 usPort, void * pRequestServersResponse);
HServerQuery SteamAPI_ISteamMatchmakingServers_PlayerDetails(void* self, uint32 unIP, uint16 usPort, void * pRequestServersResponse);
HServerQuery SteamAPI_ISteamMatchmakingServers_ServerRules(void* self, uint32 unIP, uint16 usPort, void * pRequestServersResponse);
void SteamAPI_ISteamMatchmakingServers_CancelServerQuery(void* self, HServerQuery hServerQuery);

/* ISteamParties */
uint32 SteamAPI_ISteamParties_GetNumActiveBeacons(void* self);
PartyBeaconID_t SteamAPI_ISteamParties_GetBeaconByIndex(void* self, uint32 unIndex);
uint8_t SteamAPI_ISteamParties_GetBeaconDetails(void* self, PartyBeaconID_t ulBeaconID, uint64_t * pSteamIDBeaconOwner, SteamPartyBeaconLocation_t * pLocation, char * pchMetadata, int cchMetadata);
SteamAPICall_t SteamAPI_ISteamParties_JoinParty(void* self, PartyBeaconID_t ulBeaconID);
uint8_t SteamAPI_ISteamParties_GetNumAvailableBeaconLocations(void* self, uint32 * puNumLocations);
uint8_t SteamAPI_ISteamParties_GetAvailableBeaconLocations(void* self, SteamPartyBeaconLocation_t * pLocationList, uint32 uMaxNumLocations);
SteamAPICall_t SteamAPI_ISteamParties_CreateBeacon(void* self, uint32 unOpenSlots, SteamPartyBeaconLocation_t * pBeaconLocation, const char * pchConnectString, const char * pchMetadata);
void SteamAPI_ISteamParties_OnReservationCompleted(void* self, PartyBeaconID_t ulBeacon, uint64_t steamIDUser);
void SteamAPI_ISteamParties_CancelReservation(void* self, PartyBeaconID_t ulBeacon, uint64_t steamIDUser);
SteamAPICall_t SteamAPI_ISteamParties_ChangeNumOpenSlots(void* self, PartyBeaconID_t ulBeacon, uint32 unOpenSlots);
uint8_t SteamAPI_ISteamParties_DestroyBeacon(void* self, PartyBeaconID_t ulBeacon);
uint8_t SteamAPI_ISteamParties_GetBeaconLocationData(void* self, SteamPartyBeaconLocation_t BeaconLocation, ESteamPartyBeaconLocationData eData, char * pchDataStringOut, int cchDataStringOut);

/* ISteamRemoteStorage */
uint8_t SteamAPI_ISteamRemoteStorage_FileWrite(void* self, const char * pchFile, const void * pvData, int32 cubData);
int32 SteamAPI_ISteamRemoteStorage_FileRead(void* self, const char * pchFile, void * pvData, int32 cubDataToRead);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_FileWriteAsync(void* self, const char * pchFile, const void * pvData, uint32 cubData);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_FileReadAsync(void* self, const char * pchFile, uint32 nOffset, uint32 cubToRead);
uint8_t SteamAPI_ISteamRemoteStorage_FileReadAsyncComplete(void* self, SteamAPICall_t hReadCall, void * pvBuffer, uint32 cubToRead);
uint8_t SteamAPI_ISteamRemoteStorage_FileForget(void* self, const char * pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FileDelete(void* self, const char * pchFile);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_FileShare(void* self, const char * pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_SetSyncPlatforms(void* self, const char * pchFile, ERemoteStoragePlatform eRemoteStoragePlatform);
UGCFileWriteStreamHandle_t SteamAPI_ISteamRemoteStorage_FileWriteStreamOpen(void* self, const char * pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FileWriteStreamWriteChunk(void* self, UGCFileWriteStreamHandle_t writeHandle, const void * pvData, int32 cubData);
uint8_t SteamAPI_ISteamRemoteStorage_FileWriteStreamClose(void* self, UGCFileWriteStreamHandle_t writeHandle);
uint8_t SteamAPI_ISteamRemoteStorage_FileWriteStreamCancel(void* self, UGCFileWriteStreamHandle_t writeHandle);
uint8_t SteamAPI_ISteamRemoteStorage_FileExists(void* self, const char * pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_FilePersisted(void* self, const char * pchFile);
int32 SteamAPI_ISteamRemoteStorage_GetFileSize(void* self, const char * pchFile);
int64 SteamAPI_ISteamRemoteStorage_GetFileTimestamp(void* self, const char * pchFile);
ERemoteStoragePlatform SteamAPI_ISteamRemoteStorage_GetSyncPlatforms(void* self, const char * pchFile);
int32 SteamAPI_ISteamRemoteStorage_GetFileCount(void* self);
const char * SteamAPI_ISteamRemoteStorage_GetFileNameAndSize(void* self, int iFile, int32 * pnFileSizeInBytes);
uint8_t SteamAPI_ISteamRemoteStorage_GetQuota(void* self, uint64 * pnTotalBytes, uint64 * puAvailableBytes);
uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForAccount(void* self);
uint8_t SteamAPI_ISteamRemoteStorage_IsCloudEnabledForApp(void* self);
void SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp(void* self, uint8_t bEnabled);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_UGCDownload(void* self, UGCHandle_t hContent, uint32 unPriority);
uint8_t SteamAPI_ISteamRemoteStorage_GetUGCDownloadProgress(void* self, UGCHandle_t hContent, int32 * pnBytesDownloaded, int32 * pnBytesExpected);
uint8_t SteamAPI_ISteamRemoteStorage_GetUGCDetails(void* self, UGCHandle_t hContent, AppId_t * pnAppID, char ** ppchName, int32 * pnFileSizeInBytes, uint64_t * pSteamIDOwner);
int32 SteamAPI_ISteamRemoteStorage_UGCRead(void* self, UGCHandle_t hContent, void * pvData, int32 cubDataToRead, uint32 cOffset, EUGCReadAction eAction);
int32 SteamAPI_ISteamRemoteStorage_GetCachedUGCCount(void* self);
UGCHandle_t SteamAPI_ISteamRemoteStorage_GetCachedUGCHandle(void* self, int32 iCachedContent);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_PublishWorkshopFile(void* self, const char * pchFile, const char * pchPreviewFile, AppId_t nConsumerAppId, const char * pchTitle, const char * pchDescription, ERemoteStoragePublishedFileVisibility eVisibility, SteamParamStringArray_t * pTags, EWorkshopFileType eWorkshopFileType);
PublishedFileUpdateHandle_t SteamAPI_ISteamRemoteStorage_CreatePublishedFileUpdateRequest(void* self, PublishedFileId_t unPublishedFileId);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileFile(void* self, PublishedFileUpdateHandle_t updateHandle, const char * pchFile);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFilePreviewFile(void* self, PublishedFileUpdateHandle_t updateHandle, const char * pchPreviewFile);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileTitle(void* self, PublishedFileUpdateHandle_t updateHandle, const char * pchTitle);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileDescription(void* self, PublishedFileUpdateHandle_t updateHandle, const char * pchDescription);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileVisibility(void* self, PublishedFileUpdateHandle_t updateHandle, ERemoteStoragePublishedFileVisibility eVisibility);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileTags(void* self, PublishedFileUpdateHandle_t updateHandle, SteamParamStringArray_t * pTags);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_CommitPublishedFileUpdate(void* self, PublishedFileUpdateHandle_t updateHandle);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_GetPublishedFileDetails(void* self, PublishedFileId_t unPublishedFileId, uint32 unMaxSecondsOld);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_DeletePublishedFile(void* self, PublishedFileId_t unPublishedFileId);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_EnumerateUserPublishedFiles(void* self, uint32 unStartIndex);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_SubscribePublishedFile(void* self, PublishedFileId_t unPublishedFileId);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_EnumerateUserSubscribedFiles(void* self, uint32 unStartIndex);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_UnsubscribePublishedFile(void* self, PublishedFileId_t unPublishedFileId);
uint8_t SteamAPI_ISteamRemoteStorage_UpdatePublishedFileSetChangeDescription(void* self, PublishedFileUpdateHandle_t updateHandle, const char * pchChangeDescription);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_GetPublishedItemVoteDetails(void* self, PublishedFileId_t unPublishedFileId);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_UpdateUserPublishedItemVote(void* self, PublishedFileId_t unPublishedFileId, uint8_t bVoteUp);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_GetUserPublishedItemVoteDetails(void* self, PublishedFileId_t unPublishedFileId);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_EnumerateUserSharedWorkshopFiles(void* self, uint64_t steamId, uint32 unStartIndex, SteamParamStringArray_t * pRequiredTags, SteamParamStringArray_t * pExcludedTags);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_PublishVideo(void* self, EWorkshopVideoProvider eVideoProvider, const char * pchVideoAccount, const char * pchVideoIdentifier, const char * pchPreviewFile, AppId_t nConsumerAppId, const char * pchTitle, const char * pchDescription, ERemoteStoragePublishedFileVisibility eVisibility, SteamParamStringArray_t * pTags);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_SetUserPublishedFileAction(void* self, PublishedFileId_t unPublishedFileId, EWorkshopFileAction eAction);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_EnumeratePublishedFilesByUserAction(void* self, EWorkshopFileAction eAction, uint32 unStartIndex);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_EnumeratePublishedWorkshopFiles(void* self, EWorkshopEnumerationType eEnumerationType, uint32 unStartIndex, uint32 unCount, uint32 unDays, SteamParamStringArray_t * pTags, SteamParamStringArray_t * pUserTags);
SteamAPICall_t SteamAPI_ISteamRemoteStorage_UGCDownloadToLocation(void* self, UGCHandle_t hContent, const char * pchLocation, uint32 unPriority);
int32 SteamAPI_ISteamRemoteStorage_GetLocalFileChangeCount(void* self);
const char * SteamAPI_ISteamRemoteStorage_GetLocalFileChange(void* self, int iFile, ERemoteStorageLocalFileChange * pEChangeType, ERemoteStorageFilePathType * pEFilePathType);
uint8_t SteamAPI_ISteamRemoteStorage_BeginFileWriteBatch(void* self);
uint8_t SteamAPI_ISteamRemoteStorage_EndFileWriteBatch(void* self);

/* ISteamUserStats */
uint8_t SteamAPI_ISteamUserStats_GetStatInt32(void* self, const char * pchName, int32 * pData);
uint8_t SteamAPI_ISteamUserStats_GetStatFloat(void* self, const char * pchName, float * pData);
uint8_t SteamAPI_ISteamUserStats_SetStatInt32(void* self, const char * pchName, int32 nData);
uint8_t SteamAPI_ISteamUserStats_SetStatFloat(void* self, const char * pchName, float fData);
uint8_t SteamAPI_ISteamUserStats_UpdateAvgRateStat(void* self, const char * pchName, float flCountThisSession, double dSessionLength);
uint8_t SteamAPI_ISteamUserStats_GetAchievement(void* self, const char * pchName, uint8_t * pbAchieved);
uint8_t SteamAPI_ISteamUserStats_SetAchievement(void* self, const char * pchName);
uint8_t SteamAPI_ISteamUserStats_ClearAchievement(void* self, const char * pchName);
uint8_t SteamAPI_ISteamUserStats_GetAchievementAndUnlockTime(void* self, const char * pchName, uint8_t * pbAchieved, uint32 * punUnlockTime);
uint8_t SteamAPI_ISteamUserStats_StoreStats(void* self);
int SteamAPI_ISteamUserStats_GetAchievementIcon(void* self, const char * pchName);
const char * SteamAPI_ISteamUserStats_GetAchievementDisplayAttribute(void* self, const char * pchName, const char * pchKey);
uint8_t SteamAPI_ISteamUserStats_IndicateAchievementProgress(void* self, const char * pchName, uint32 nCurProgress, uint32 nMaxProgress);
uint32 SteamAPI_ISteamUserStats_GetNumAchievements(void* self);
const char * SteamAPI_ISteamUserStats_GetAchievementName(void* self, uint32 iAchievement);
SteamAPICall_t SteamAPI_ISteamUserStats_RequestUserStats(void* self, uint64_t steamIDUser);
uint8_t SteamAPI_ISteamUserStats_GetUserStatInt32(void* self, uint64_t steamIDUser, const char * pchName, int32 * pData);
uint8_t SteamAPI_ISteamUserStats_GetUserStatFloat(void* self, uint64_t steamIDUser, const char * pchName, float * pData);
uint8_t SteamAPI_ISteamUserStats_GetUserAchievement(void* self, uint64_t steamIDUser, const char * pchName, uint8_t * pbAchieved);
uint8_t SteamAPI_ISteamUserStats_GetUserAchievementAndUnlockTime(void* self, uint64_t steamIDUser, const char * pchName, uint8_t * pbAchieved, uint32 * punUnlockTime);
uint8_t SteamAPI_ISteamUserStats_ResetAllStats(void* self, uint8_t bAchievementsToo);
SteamAPICall_t SteamAPI_ISteamUserStats_FindOrCreateLeaderboard(void* self, const char * pchLeaderboardName, ELeaderboardSortMethod eLeaderboardSortMethod, ELeaderboardDisplayType eLeaderboardDisplayType);
SteamAPICall_t SteamAPI_ISteamUserStats_FindLeaderboard(void* self, const char * pchLeaderboardName);
const char * SteamAPI_ISteamUserStats_GetLeaderboardName(void* self, SteamLeaderboard_t hSteamLeaderboard);
int SteamAPI_ISteamUserStats_GetLeaderboardEntryCount(void* self, SteamLeaderboard_t hSteamLeaderboard);
ELeaderboardSortMethod SteamAPI_ISteamUserStats_GetLeaderboardSortMethod(void* self, SteamLeaderboard_t hSteamLeaderboard);
ELeaderboardDisplayType SteamAPI_ISteamUserStats_GetLeaderboardDisplayType(void* self, SteamLeaderboard_t hSteamLeaderboard);
SteamAPICall_t SteamAPI_ISteamUserStats_DownloadLeaderboardEntries(void* self, SteamLeaderboard_t hSteamLeaderboard, ELeaderboardDataRequest eLeaderboardDataRequest, int nRangeStart, int nRangeEnd);
SteamAPICall_t SteamAPI_ISteamUserStats_DownloadLeaderboardEntriesForUsers(void* self, SteamLeaderboard_t hSteamLeaderboard, uint64_t * prgUsers, int cUsers);
uint8_t SteamAPI_ISteamUserStats_GetDownloadedLeaderboardEntry(void* self, SteamLeaderboardEntries_t hSteamLeaderboardEntries, int index, LeaderboardEntry_t * pLeaderboardEntry, int32 * pDetails, int cDetailsMax);
SteamAPICall_t SteamAPI_ISteamUserStats_UploadLeaderboardScore(void* self, SteamLeaderboard_t hSteamLeaderboard, ELeaderboardUploadScoreMethod eLeaderboardUploadScoreMethod, int32 nScore, const int32 * pScoreDetails, int cScoreDetailsCount);
SteamAPICall_t SteamAPI_ISteamUserStats_AttachLeaderboardUGC(void* self, SteamLeaderboard_t hSteamLeaderboard, UGCHandle_t hUGC);
SteamAPICall_t SteamAPI_ISteamUserStats_GetNumberOfCurrentPlayers(void* self);
SteamAPICall_t SteamAPI_ISteamUserStats_RequestGlobalAchievementPercentages(void* self);
int SteamAPI_ISteamUserStats_GetMostAchievedAchievementInfo(void* self, char * pchName, uint32 unNameBufLen, float * pflPercent, uint8_t * pbAchieved);
int SteamAPI_ISteamUserStats_GetNextMostAchievedAchievementInfo(void* self, int iIteratorPrevious, char * pchName, uint32 unNameBufLen, float * pflPercent, uint8_t * pbAchieved);
uint8_t SteamAPI_ISteamUserStats_GetAchievementAchievedPercent(void* self, const char * pchName, float * pflPercent);
SteamAPICall_t SteamAPI_ISteamUserStats_RequestGlobalStats(void* self, int nHistoryDays);
uint8_t SteamAPI_ISteamUserStats_GetGlobalStatInt64(void* self, const char * pchStatName, int64 * pData);
uint8_t SteamAPI_ISteamUserStats_GetGlobalStatDouble(void* self, const char * pchStatName, double * pData);
int32 SteamAPI_ISteamUserStats_GetGlobalStatHistoryInt64(void* self, const char * pchStatName, int64 * pData, uint32 cubData);
int32 SteamAPI_ISteamUserStats_GetGlobalStatHistoryDouble(void* self, const char * pchStatName, double * pData, uint32 cubData);
uint8_t SteamAPI_ISteamUserStats_GetAchievementProgressLimitsInt32(void* self, const char * pchName, int32 * pnMinProgress, int32 * pnMaxProgress);
uint8_t SteamAPI_ISteamUserStats_GetAchievementProgressLimitsFloat(void* self, const char * pchName, float * pfMinProgress, float * pfMaxProgress);

/* ISteamApps */
uint8_t SteamAPI_ISteamApps_BIsSubscribed(void* self);
uint8_t SteamAPI_ISteamApps_BIsLowViolence(void* self);
uint8_t SteamAPI_ISteamApps_BIsCybercafe(void* self);
uint8_t SteamAPI_ISteamApps_BIsVACBanned(void* self);
const char * SteamAPI_ISteamApps_GetCurrentGameLanguage(void* self);
const char * SteamAPI_ISteamApps_GetAvailableGameLanguages(void* self);
uint8_t SteamAPI_ISteamApps_BIsSubscribedApp(void* self, AppId_t appID);
uint8_t SteamAPI_ISteamApps_BIsDlcInstalled(void* self, AppId_t appID);
uint32 SteamAPI_ISteamApps_GetEarliestPurchaseUnixTime(void* self, AppId_t nAppID);
uint8_t SteamAPI_ISteamApps_BIsSubscribedFromFreeWeekend(void* self);
int SteamAPI_ISteamApps_GetDLCCount(void* self);
uint8_t SteamAPI_ISteamApps_BGetDLCDataByIndex(void* self, int iDLC, AppId_t * pAppID, uint8_t * pbAvailable, char * pchName, int cchNameBufferSize);
void SteamAPI_ISteamApps_InstallDLC(void* self, AppId_t nAppID);
void SteamAPI_ISteamApps_UninstallDLC(void* self, AppId_t nAppID);
void SteamAPI_ISteamApps_RequestAppProofOfPurchaseKey(void* self, AppId_t nAppID);
uint8_t SteamAPI_ISteamApps_GetCurrentBetaName(void* self, char * pchName, int cchNameBufferSize);
uint8_t SteamAPI_ISteamApps_MarkContentCorrupt(void* self, uint8_t bMissingFilesOnly);
uint32 SteamAPI_ISteamApps_GetInstalledDepots(void* self, AppId_t appID, DepotId_t * pvecDepots, uint32 cMaxDepots);
uint32 SteamAPI_ISteamApps_GetAppInstallDir(void* self, AppId_t appID, char * pchFolder, uint32 cchFolderBufferSize);
uint8_t SteamAPI_ISteamApps_BIsAppInstalled(void* self, AppId_t appID);
uint64_t SteamAPI_ISteamApps_GetAppOwner(void* self);
const char * SteamAPI_ISteamApps_GetLaunchQueryParam(void* self, const char * pchKey);
uint8_t SteamAPI_ISteamApps_GetDlcDownloadProgress(void* self, AppId_t nAppID, uint64 * punBytesDownloaded, uint64 * punBytesTotal);
int SteamAPI_ISteamApps_GetAppBuildId(void* self);
void SteamAPI_ISteamApps_RequestAllProofOfPurchaseKeys(void* self);
SteamAPICall_t SteamAPI_ISteamApps_GetFileDetails(void* self, const char * pszFileName);
int SteamAPI_ISteamApps_GetLaunchCommandLine(void* self, char * pszCommandLine, int cubCommandLine);
uint8_t SteamAPI_ISteamApps_BIsSubscribedFromFamilySharing(void* self);
uint8_t SteamAPI_ISteamApps_BIsTimedTrial(void* self, uint32 * punSecondsAllowed, uint32 * punSecondsPlayed);
uint8_t SteamAPI_ISteamApps_SetDlcContext(void* self, AppId_t nAppID);
int SteamAPI_ISteamApps_GetNumBetas(void* self, int * pnAvailable, int * pnPrivate);
uint8_t SteamAPI_ISteamApps_GetBetaInfo(void* self, int iBetaIndex, uint32 * punFlags, uint32 * punBuildID, char * pchBetaName, int cchBetaName, char * pchDescription, int cchDescription, uint32 * punLastUpdated);
uint8_t SteamAPI_ISteamApps_SetActiveBeta(void* self, const char * pchBetaName);

/* ISteamNetworking */
uint8_t SteamAPI_ISteamNetworking_SendP2PPacket(void* self, uint64_t steamIDRemote, const void * pubData, uint32 cubData, EP2PSend eP2PSendType, int nChannel);
uint8_t SteamAPI_ISteamNetworking_IsP2PPacketAvailable(void* self, uint32 * pcubMsgSize, int nChannel);
uint8_t SteamAPI_ISteamNetworking_ReadP2PPacket(void* self, void * pubDest, uint32 cubDest, uint32 * pcubMsgSize, uint64_t * psteamIDRemote, int nChannel);
uint8_t SteamAPI_ISteamNetworking_AcceptP2PSessionWithUser(void* self, uint64_t steamIDRemote);
uint8_t SteamAPI_ISteamNetworking_CloseP2PSessionWithUser(void* self, uint64_t steamIDRemote);
uint8_t SteamAPI_ISteamNetworking_CloseP2PChannelWithUser(void* self, uint64_t steamIDRemote, int nChannel);
uint8_t SteamAPI_ISteamNetworking_GetP2PSessionState(void* self, uint64_t steamIDRemote, P2PSessionState_t * pConnectionState);
uint8_t SteamAPI_ISteamNetworking_AllowP2PPacketRelay(void* self, uint8_t bAllow);
SNetListenSocket_t SteamAPI_ISteamNetworking_CreateListenSocket(void* self, int nVirtualP2PPort, SteamIPAddress_t nIP, uint16 nPort, uint8_t bAllowUseOfPacketRelay);
SNetSocket_t SteamAPI_ISteamNetworking_CreateP2PConnectionSocket(void* self, uint64_t steamIDTarget, int nVirtualPort, int nTimeoutSec, uint8_t bAllowUseOfPacketRelay);
SNetSocket_t SteamAPI_ISteamNetworking_CreateConnectionSocket(void* self, SteamIPAddress_t nIP, uint16 nPort, int nTimeoutSec);
uint8_t SteamAPI_ISteamNetworking_DestroySocket(void* self, SNetSocket_t hSocket, uint8_t bNotifyRemoteEnd);
uint8_t SteamAPI_ISteamNetworking_DestroyListenSocket(void* self, SNetListenSocket_t hSocket, uint8_t bNotifyRemoteEnd);
uint8_t SteamAPI_ISteamNetworking_SendDataOnSocket(void* self, SNetSocket_t hSocket, void * pubData, uint32 cubData, uint8_t bReliable);
uint8_t SteamAPI_ISteamNetworking_IsDataAvailableOnSocket(void* self, SNetSocket_t hSocket, uint32 * pcubMsgSize);
uint8_t SteamAPI_ISteamNetworking_RetrieveDataFromSocket(void* self, SNetSocket_t hSocket, void * pubDest, uint32 cubDest, uint32 * pcubMsgSize);
uint8_t SteamAPI_ISteamNetworking_IsDataAvailable(void* self, SNetListenSocket_t hListenSocket, uint32 * pcubMsgSize, SNetSocket_t * phSocket);
uint8_t SteamAPI_ISteamNetworking_RetrieveData(void* self, SNetListenSocket_t hListenSocket, void * pubDest, uint32 cubDest, uint32 * pcubMsgSize, SNetSocket_t * phSocket);
uint8_t SteamAPI_ISteamNetworking_GetSocketInfo(void* self, SNetSocket_t hSocket, uint64_t * pSteamIDRemote, int * peSocketStatus, SteamIPAddress_t * punIPRemote, uint16 * punPortRemote);
uint8_t SteamAPI_ISteamNetworking_GetListenSocketInfo(void* self, SNetListenSocket_t hListenSocket, SteamIPAddress_t * pnIP, uint16 * pnPort);
ESNetSocketConnectionType SteamAPI_ISteamNetworking_GetSocketConnectionType(void* self, SNetSocket_t hSocket);
int SteamAPI_ISteamNetworking_GetMaxPacketSize(void* self, SNetSocket_t hSocket);

/* ISteamScreenshots */
ScreenshotHandle SteamAPI_ISteamScreenshots_WriteScreenshot(void* self, void * pubRGB, uint32 cubRGB, int nWidth, int nHeight);
ScreenshotHandle SteamAPI_ISteamScreenshots_AddScreenshotToLibrary(void* self, const char * pchFilename, const char * pchThumbnailFilename, int nWidth, int nHeight);
void SteamAPI_ISteamScreenshots_TriggerScreenshot(void* self);
void SteamAPI_ISteamScreenshots_HookScreenshots(void* self, uint8_t bHook);
uint8_t SteamAPI_ISteamScreenshots_SetLocation(void* self, ScreenshotHandle hScreenshot, const char * pchLocation);
uint8_t SteamAPI_ISteamScreenshots_TagUser(void* self, ScreenshotHandle hScreenshot, uint64_t steamID);
uint8_t SteamAPI_ISteamScreenshots_TagPublishedFile(void* self, ScreenshotHandle hScreenshot, PublishedFileId_t unPublishedFileID);
uint8_t SteamAPI_ISteamScreenshots_IsScreenshotsHooked(void* self);
ScreenshotHandle SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary(void* self, EVRScreenshotType eType, const char * pchFilename, const char * pchVRFilename);

/* ISteamMusic */
uint8_t SteamAPI_ISteamMusic_BIsEnabled(void* self);
uint8_t SteamAPI_ISteamMusic_BIsPlaying(void* self);
AudioPlayback_Status SteamAPI_ISteamMusic_GetPlaybackStatus(void* self);
void SteamAPI_ISteamMusic_Play(void* self);
void SteamAPI_ISteamMusic_Pause(void* self);
void SteamAPI_ISteamMusic_PlayPrevious(void* self);
void SteamAPI_ISteamMusic_PlayNext(void* self);
void SteamAPI_ISteamMusic_SetVolume(void* self, float flVolume);
float SteamAPI_ISteamMusic_GetVolume(void* self);

/* ISteamHTTP */
HTTPRequestHandle SteamAPI_ISteamHTTP_CreateHTTPRequest(void* self, EHTTPMethod eHTTPRequestMethod, const char * pchAbsoluteURL);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestContextValue(void* self, HTTPRequestHandle hRequest, uint64 ulContextValue);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestNetworkActivityTimeout(void* self, HTTPRequestHandle hRequest, uint32 unTimeoutSeconds);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestHeaderValue(void* self, HTTPRequestHandle hRequest, const char * pchHeaderName, const char * pchHeaderValue);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestGetOrPostParameter(void* self, HTTPRequestHandle hRequest, const char * pchParamName, const char * pchParamValue);
uint8_t SteamAPI_ISteamHTTP_SendHTTPRequest(void* self, HTTPRequestHandle hRequest, SteamAPICall_t * pCallHandle);
uint8_t SteamAPI_ISteamHTTP_SendHTTPRequestAndStreamResponse(void* self, HTTPRequestHandle hRequest, SteamAPICall_t * pCallHandle);
uint8_t SteamAPI_ISteamHTTP_DeferHTTPRequest(void* self, HTTPRequestHandle hRequest);
uint8_t SteamAPI_ISteamHTTP_PrioritizeHTTPRequest(void* self, HTTPRequestHandle hRequest);
uint8_t SteamAPI_ISteamHTTP_GetHTTPResponseHeaderSize(void* self, HTTPRequestHandle hRequest, const char * pchHeaderName, uint32 * unResponseHeaderSize);
uint8_t SteamAPI_ISteamHTTP_GetHTTPResponseHeaderValue(void* self, HTTPRequestHandle hRequest, const char * pchHeaderName, uint8 * pHeaderValueBuffer, uint32 unBufferSize);
uint8_t SteamAPI_ISteamHTTP_GetHTTPResponseBodySize(void* self, HTTPRequestHandle hRequest, uint32 * unBodySize);
uint8_t SteamAPI_ISteamHTTP_GetHTTPResponseBodyData(void* self, HTTPRequestHandle hRequest, uint8 * pBodyDataBuffer, uint32 unBufferSize);
uint8_t SteamAPI_ISteamHTTP_GetHTTPStreamingResponseBodyData(void* self, HTTPRequestHandle hRequest, uint32 cOffset, uint8 * pBodyDataBuffer, uint32 unBufferSize);
uint8_t SteamAPI_ISteamHTTP_ReleaseHTTPRequest(void* self, HTTPRequestHandle hRequest);
uint8_t SteamAPI_ISteamHTTP_GetHTTPDownloadProgressPct(void* self, HTTPRequestHandle hRequest, float * pflPercentOut);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestRawPostBody(void* self, HTTPRequestHandle hRequest, const char * pchContentType, uint8 * pubBody, uint32 unBodyLen);
HTTPCookieContainerHandle SteamAPI_ISteamHTTP_CreateCookieContainer(void* self, uint8_t bAllowResponsesToModify);
uint8_t SteamAPI_ISteamHTTP_ReleaseCookieContainer(void* self, HTTPCookieContainerHandle hCookieContainer);
uint8_t SteamAPI_ISteamHTTP_SetCookie(void* self, HTTPCookieContainerHandle hCookieContainer, const char * pchHost, const char * pchUrl, const char * pchCookie);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestCookieContainer(void* self, HTTPRequestHandle hRequest, HTTPCookieContainerHandle hCookieContainer);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestUserAgentInfo(void* self, HTTPRequestHandle hRequest, const char * pchUserAgentInfo);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestRequiresVerifiedCertificate(void* self, HTTPRequestHandle hRequest, uint8_t bRequireVerifiedCertificate);
uint8_t SteamAPI_ISteamHTTP_SetHTTPRequestAbsoluteTimeoutMS(void* self, HTTPRequestHandle hRequest, uint32 unMilliseconds);
uint8_t SteamAPI_ISteamHTTP_GetHTTPRequestWasTimedOut(void* self, HTTPRequestHandle hRequest, uint8_t * pbWasTimedOut);

/* ISteamInput */
uint8_t SteamAPI_ISteamInput_Init(void* self, uint8_t bExplicitlyCallRunFrame);
uint8_t SteamAPI_ISteamInput_Shutdown(void* self);
uint8_t SteamAPI_ISteamInput_SetInputActionManifestFilePath(void* self, const char * pchInputActionManifestAbsolutePath);
void SteamAPI_ISteamInput_RunFrame(void* self, uint8_t bReservedValue);
uint8_t SteamAPI_ISteamInput_BWaitForData(void* self, uint8_t bWaitForever, uint32 unTimeout);
uint8_t SteamAPI_ISteamInput_BNewDataAvailable(void* self);
int SteamAPI_ISteamInput_GetConnectedControllers(void* self, InputHandle_t * handlesOut);
void SteamAPI_ISteamInput_EnableDeviceCallbacks(void* self);
void SteamAPI_ISteamInput_EnableActionEventCallbacks(void* self, SteamInputActionEventCallbackPointer pCallback);
InputActionSetHandle_t SteamAPI_ISteamInput_GetActionSetHandle(void* self, const char * pszActionSetName);
void SteamAPI_ISteamInput_ActivateActionSet(void* self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetHandle);
InputActionSetHandle_t SteamAPI_ISteamInput_GetCurrentActionSet(void* self, InputHandle_t inputHandle);
void SteamAPI_ISteamInput_ActivateActionSetLayer(void* self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamInput_DeactivateActionSetLayer(void* self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamInput_DeactivateAllActionSetLayers(void* self, InputHandle_t inputHandle);
int SteamAPI_ISteamInput_GetActiveActionSetLayers(void* self, InputHandle_t inputHandle, InputActionSetHandle_t * handlesOut);
InputDigitalActionHandle_t SteamAPI_ISteamInput_GetDigitalActionHandle(void* self, const char * pszActionName);
InputDigitalActionData_t SteamAPI_ISteamInput_GetDigitalActionData(void* self, InputHandle_t inputHandle, InputDigitalActionHandle_t digitalActionHandle);
int SteamAPI_ISteamInput_GetDigitalActionOrigins(void* self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetHandle, InputDigitalActionHandle_t digitalActionHandle, EInputActionOrigin * originsOut);
const char * SteamAPI_ISteamInput_GetStringForDigitalActionName(void* self, InputDigitalActionHandle_t eActionHandle);
InputAnalogActionHandle_t SteamAPI_ISteamInput_GetAnalogActionHandle(void* self, const char * pszActionName);
InputAnalogActionData_t SteamAPI_ISteamInput_GetAnalogActionData(void* self, InputHandle_t inputHandle, InputAnalogActionHandle_t analogActionHandle);
int SteamAPI_ISteamInput_GetAnalogActionOrigins(void* self, InputHandle_t inputHandle, InputActionSetHandle_t actionSetHandle, InputAnalogActionHandle_t analogActionHandle, EInputActionOrigin * originsOut);
const char * SteamAPI_ISteamInput_GetGlyphPNGForActionOrigin(void* self, EInputActionOrigin eOrigin, ESteamInputGlyphSize eSize, uint32 unFlags);
const char * SteamAPI_ISteamInput_GetGlyphSVGForActionOrigin(void* self, EInputActionOrigin eOrigin, uint32 unFlags);
const char * SteamAPI_ISteamInput_GetGlyphForActionOrigin_Legacy(void* self, EInputActionOrigin eOrigin);
const char * SteamAPI_ISteamInput_GetStringForActionOrigin(void* self, EInputActionOrigin eOrigin);
const char * SteamAPI_ISteamInput_GetStringForAnalogActionName(void* self, InputAnalogActionHandle_t eActionHandle);
void SteamAPI_ISteamInput_StopAnalogActionMomentum(void* self, InputHandle_t inputHandle, InputAnalogActionHandle_t eAction);
InputMotionData_t SteamAPI_ISteamInput_GetMotionData(void* self, InputHandle_t inputHandle);
void SteamAPI_ISteamInput_TriggerVibration(void* self, InputHandle_t inputHandle, unsigned short usLeftSpeed, unsigned short usRightSpeed);
void SteamAPI_ISteamInput_TriggerVibrationExtended(void* self, InputHandle_t inputHandle, unsigned short usLeftSpeed, unsigned short usRightSpeed, unsigned short usLeftTriggerSpeed, unsigned short usRightTriggerSpeed);
void SteamAPI_ISteamInput_TriggerSimpleHapticEvent(void* self, InputHandle_t inputHandle, EControllerHapticLocation eHapticLocation, uint8 nIntensity, char nGainDB, uint8 nOtherIntensity, char nOtherGainDB);
void SteamAPI_ISteamInput_SetLEDColor(void* self, InputHandle_t inputHandle, uint8 nColorR, uint8 nColorG, uint8 nColorB, unsigned int nFlags);
void SteamAPI_ISteamInput_Legacy_TriggerHapticPulse(void* self, InputHandle_t inputHandle, ESteamControllerPad eTargetPad, unsigned short usDurationMicroSec);
void SteamAPI_ISteamInput_Legacy_TriggerRepeatedHapticPulse(void* self, InputHandle_t inputHandle, ESteamControllerPad eTargetPad, unsigned short usDurationMicroSec, unsigned short usOffMicroSec, unsigned short unRepeat, unsigned int nFlags);
uint8_t SteamAPI_ISteamInput_ShowBindingPanel(void* self, InputHandle_t inputHandle);
ESteamInputType SteamAPI_ISteamInput_GetInputTypeForHandle(void* self, InputHandle_t inputHandle);
InputHandle_t SteamAPI_ISteamInput_GetControllerForGamepadIndex(void* self, int nIndex);
int SteamAPI_ISteamInput_GetGamepadIndexForController(void* self, InputHandle_t ulinputHandle);
const char * SteamAPI_ISteamInput_GetStringForXboxOrigin(void* self, EXboxOrigin eOrigin);
const char * SteamAPI_ISteamInput_GetGlyphForXboxOrigin(void* self, EXboxOrigin eOrigin);
EInputActionOrigin SteamAPI_ISteamInput_GetActionOriginFromXboxOrigin(void* self, InputHandle_t inputHandle, EXboxOrigin eOrigin);
EInputActionOrigin SteamAPI_ISteamInput_TranslateActionOrigin(void* self, ESteamInputType eDestinationInputType, EInputActionOrigin eSourceOrigin);
uint8_t SteamAPI_ISteamInput_GetDeviceBindingRevision(void* self, InputHandle_t inputHandle, int * pMajor, int * pMinor);
uint32 SteamAPI_ISteamInput_GetRemotePlaySessionID(void* self, InputHandle_t inputHandle);
uint16 SteamAPI_ISteamInput_GetSessionInputConfigurationSettings(void* self);

/* ISteamController */
uint8_t SteamAPI_ISteamController_Init(void* self);
uint8_t SteamAPI_ISteamController_Shutdown(void* self);
void SteamAPI_ISteamController_RunFrame(void* self);
int SteamAPI_ISteamController_GetConnectedControllers(void* self, ControllerHandle_t * handlesOut);
ControllerActionSetHandle_t SteamAPI_ISteamController_GetActionSetHandle(void* self, const char * pszActionSetName);
void SteamAPI_ISteamController_ActivateActionSet(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t actionSetHandle);
ControllerActionSetHandle_t SteamAPI_ISteamController_GetCurrentActionSet(void* self, ControllerHandle_t controllerHandle);
void SteamAPI_ISteamController_ActivateActionSetLayer(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamController_DeactivateActionSetLayer(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t actionSetLayerHandle);
void SteamAPI_ISteamController_DeactivateAllActionSetLayers(void* self, ControllerHandle_t controllerHandle);
int SteamAPI_ISteamController_GetActiveActionSetLayers(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t * handlesOut);
ControllerDigitalActionHandle_t SteamAPI_ISteamController_GetDigitalActionHandle(void* self, const char * pszActionName);
InputDigitalActionData_t SteamAPI_ISteamController_GetDigitalActionData(void* self, ControllerHandle_t controllerHandle, ControllerDigitalActionHandle_t digitalActionHandle);
int SteamAPI_ISteamController_GetDigitalActionOrigins(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t actionSetHandle, ControllerDigitalActionHandle_t digitalActionHandle, EControllerActionOrigin * originsOut);
ControllerAnalogActionHandle_t SteamAPI_ISteamController_GetAnalogActionHandle(void* self, const char * pszActionName);
InputAnalogActionData_t SteamAPI_ISteamController_GetAnalogActionData(void* self, ControllerHandle_t controllerHandle, ControllerAnalogActionHandle_t analogActionHandle);
int SteamAPI_ISteamController_GetAnalogActionOrigins(void* self, ControllerHandle_t controllerHandle, ControllerActionSetHandle_t actionSetHandle, ControllerAnalogActionHandle_t analogActionHandle, EControllerActionOrigin * originsOut);
const char * SteamAPI_ISteamController_GetGlyphForActionOrigin(void* self, EControllerActionOrigin eOrigin);
const char * SteamAPI_ISteamController_GetStringForActionOrigin(void* self, EControllerActionOrigin eOrigin);
void SteamAPI_ISteamController_StopAnalogActionMomentum(void* self, ControllerHandle_t controllerHandle, ControllerAnalogActionHandle_t eAction);
InputMotionData_t SteamAPI_ISteamController_GetMotionData(void* self, ControllerHandle_t controllerHandle);
void SteamAPI_ISteamController_TriggerHapticPulse(void* self, ControllerHandle_t controllerHandle, ESteamControllerPad eTargetPad, unsigned short usDurationMicroSec);
void SteamAPI_ISteamController_TriggerRepeatedHapticPulse(void* self, ControllerHandle_t controllerHandle, ESteamControllerPad eTargetPad, unsigned short usDurationMicroSec, unsigned short usOffMicroSec, unsigned short unRepeat, unsigned int nFlags);
void SteamAPI_ISteamController_TriggerVibration(void* self, ControllerHandle_t controllerHandle, unsigned short usLeftSpeed, unsigned short usRightSpeed);
void SteamAPI_ISteamController_SetLEDColor(void* self, ControllerHandle_t controllerHandle, uint8 nColorR, uint8 nColorG, uint8 nColorB, unsigned int nFlags);
uint8_t SteamAPI_ISteamController_ShowBindingPanel(void* self, ControllerHandle_t controllerHandle);
ESteamInputType SteamAPI_ISteamController_GetInputTypeForHandle(void* self, ControllerHandle_t controllerHandle);
ControllerHandle_t SteamAPI_ISteamController_GetControllerForGamepadIndex(void* self, int nIndex);
int SteamAPI_ISteamController_GetGamepadIndexForController(void* self, ControllerHandle_t ulControllerHandle);
const char * SteamAPI_ISteamController_GetStringForXboxOrigin(void* self, EXboxOrigin eOrigin);
const char * SteamAPI_ISteamController_GetGlyphForXboxOrigin(void* self, EXboxOrigin eOrigin);
EControllerActionOrigin SteamAPI_ISteamController_GetActionOriginFromXboxOrigin(void* self, ControllerHandle_t controllerHandle, EXboxOrigin eOrigin);
EControllerActionOrigin SteamAPI_ISteamController_TranslateActionOrigin(void* self, ESteamInputType eDestinationInputType, EControllerActionOrigin eSourceOrigin);
uint8_t SteamAPI_ISteamController_GetControllerBindingRevision(void* self, ControllerHandle_t controllerHandle, int * pMajor, int * pMinor);

/* ISteamUGC */
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUserUGCRequest(void* self, AccountID_t unAccountID, EUserUGCList eListType, EUGCMatchingUGCType eMatchingUGCType, EUserUGCListSortOrder eSortOrder, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32 unPage);
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryAllUGCRequestPage(void* self, EUGCQuery eQueryType, EUGCMatchingUGCType eMatchingeMatchingUGCTypeFileType, AppId_t nCreatorAppID, AppId_t nConsumerAppID, uint32 unPage);
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryAllUGCRequestCursor(void* self, EUGCQuery eQueryType, EUGCMatchingUGCType eMatchingeMatchingUGCTypeFileType, AppId_t nCreatorAppID, AppId_t nConsumerAppID, const char * pchCursor);
UGCQueryHandle_t SteamAPI_ISteamUGC_CreateQueryUGCDetailsRequest(void* self, PublishedFileId_t * pvecPublishedFileID, uint32 unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_SendQueryUGCRequest(void* self, UGCQueryHandle_t handle);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCResult(void* self, UGCQueryHandle_t handle, uint32 index, SteamUGCDetails_t * pDetails);
uint32 SteamAPI_ISteamUGC_GetQueryUGCNumTags(void* self, UGCQueryHandle_t handle, uint32 index);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCTag(void* self, UGCQueryHandle_t handle, uint32 index, uint32 indexTag, char * pchValue, uint32 cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCTagDisplayName(void* self, UGCQueryHandle_t handle, uint32 index, uint32 indexTag, char * pchValue, uint32 cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCPreviewURL(void* self, UGCQueryHandle_t handle, uint32 index, char * pchURL, uint32 cchURLSize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCMetadata(void* self, UGCQueryHandle_t handle, uint32 index, char * pchMetadata, uint32 cchMetadatasize);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCChildren(void* self, UGCQueryHandle_t handle, uint32 index, PublishedFileId_t * pvecPublishedFileID, uint32 cMaxEntries);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCStatistic(void* self, UGCQueryHandle_t handle, uint32 index, EItemStatistic eStatType, uint64 * pStatValue);
uint32 SteamAPI_ISteamUGC_GetQueryUGCNumAdditionalPreviews(void* self, UGCQueryHandle_t handle, uint32 index);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCAdditionalPreview(void* self, UGCQueryHandle_t handle, uint32 index, uint32 previewIndex, char * pchURLOrVideoID, uint32 cchURLSize, char * pchOriginalFileName, uint32 cchOriginalFileNameSize, EItemPreviewType * pPreviewType);
uint32 SteamAPI_ISteamUGC_GetQueryUGCNumKeyValueTags(void* self, UGCQueryHandle_t handle, uint32 index);
uint8_t SteamAPI_ISteamUGC_GetQueryUGCKeyValueTag(void* self, UGCQueryHandle_t handle, uint32 index, uint32 keyValueTagIndex, char * pchKey, uint32 cchKeySize, char * pchValue, uint32 cchValueSize);
uint8_t SteamAPI_ISteamUGC_GetQueryFirstUGCKeyValueTag(void* self, UGCQueryHandle_t handle, uint32 index, const char * pchKey, char * pchValue, uint32 cchValueSize);
uint32 SteamAPI_ISteamUGC_GetNumSupportedGameVersions(void* self, UGCQueryHandle_t handle, uint32 index);
uint8_t SteamAPI_ISteamUGC_GetSupportedGameVersionData(void* self, UGCQueryHandle_t handle, uint32 index, uint32 versionIndex, char * pchGameBranchMin, char * pchGameBranchMax, uint32 cchGameBranchSize);
uint32 SteamAPI_ISteamUGC_GetQueryUGCContentDescriptors(void* self, UGCQueryHandle_t handle, uint32 index, EUGCContentDescriptorID * pvecDescriptors, uint32 cMaxEntries);
uint8_t SteamAPI_ISteamUGC_ReleaseQueryUGCRequest(void* self, UGCQueryHandle_t handle);
uint8_t SteamAPI_ISteamUGC_AddRequiredTag(void* self, UGCQueryHandle_t handle, const char * pTagName);
uint8_t SteamAPI_ISteamUGC_AddRequiredTagGroup(void* self, UGCQueryHandle_t handle, const SteamParamStringArray_t * pTagGroups);
uint8_t SteamAPI_ISteamUGC_AddExcludedTag(void* self, UGCQueryHandle_t handle, const char * pTagName);
uint8_t SteamAPI_ISteamUGC_SetReturnOnlyIDs(void* self, UGCQueryHandle_t handle, uint8_t bReturnOnlyIDs);
uint8_t SteamAPI_ISteamUGC_SetReturnKeyValueTags(void* self, UGCQueryHandle_t handle, uint8_t bReturnKeyValueTags);
uint8_t SteamAPI_ISteamUGC_SetReturnLongDescription(void* self, UGCQueryHandle_t handle, uint8_t bReturnLongDescription);
uint8_t SteamAPI_ISteamUGC_SetReturnMetadata(void* self, UGCQueryHandle_t handle, uint8_t bReturnMetadata);
uint8_t SteamAPI_ISteamUGC_SetReturnChildren(void* self, UGCQueryHandle_t handle, uint8_t bReturnChildren);
uint8_t SteamAPI_ISteamUGC_SetReturnAdditionalPreviews(void* self, UGCQueryHandle_t handle, uint8_t bReturnAdditionalPreviews);
uint8_t SteamAPI_ISteamUGC_SetReturnTotalOnly(void* self, UGCQueryHandle_t handle, uint8_t bReturnTotalOnly);
uint8_t SteamAPI_ISteamUGC_SetReturnPlaytimeStats(void* self, UGCQueryHandle_t handle, uint32 unDays);
uint8_t SteamAPI_ISteamUGC_SetLanguage(void* self, UGCQueryHandle_t handle, const char * pchLanguage);
uint8_t SteamAPI_ISteamUGC_SetAllowCachedResponse(void* self, UGCQueryHandle_t handle, uint32 unMaxAgeSeconds);
uint8_t SteamAPI_ISteamUGC_SetAdminQuery(void* self, UGCUpdateHandle_t handle, uint8_t bAdminQuery);
uint8_t SteamAPI_ISteamUGC_SetCloudFileNameFilter(void* self, UGCQueryHandle_t handle, const char * pMatchCloudFileName);
uint8_t SteamAPI_ISteamUGC_SetMatchAnyTag(void* self, UGCQueryHandle_t handle, uint8_t bMatchAnyTag);
uint8_t SteamAPI_ISteamUGC_SetSearchText(void* self, UGCQueryHandle_t handle, const char * pSearchText);
uint8_t SteamAPI_ISteamUGC_SetRankedByTrendDays(void* self, UGCQueryHandle_t handle, uint32 unDays);
uint8_t SteamAPI_ISteamUGC_SetTimeCreatedDateRange(void* self, UGCQueryHandle_t handle, RTime32 rtStart, RTime32 rtEnd);
uint8_t SteamAPI_ISteamUGC_SetTimeUpdatedDateRange(void* self, UGCQueryHandle_t handle, RTime32 rtStart, RTime32 rtEnd);
uint8_t SteamAPI_ISteamUGC_AddRequiredKeyValueTag(void* self, UGCQueryHandle_t handle, const char * pKey, const char * pValue);
SteamAPICall_t SteamAPI_ISteamUGC_RequestUGCDetails(void* self, PublishedFileId_t nPublishedFileID, uint32 unMaxAgeSeconds);
SteamAPICall_t SteamAPI_ISteamUGC_CreateItem(void* self, AppId_t nConsumerAppId, EWorkshopFileType eFileType);
UGCUpdateHandle_t SteamAPI_ISteamUGC_StartItemUpdate(void* self, AppId_t nConsumerAppId, PublishedFileId_t nPublishedFileID);
uint8_t SteamAPI_ISteamUGC_SetItemTitle(void* self, UGCUpdateHandle_t handle, const char * pchTitle);
uint8_t SteamAPI_ISteamUGC_SetItemDescription(void* self, UGCUpdateHandle_t handle, const char * pchDescription);
uint8_t SteamAPI_ISteamUGC_SetItemUpdateLanguage(void* self, UGCUpdateHandle_t handle, const char * pchLanguage);
uint8_t SteamAPI_ISteamUGC_SetItemMetadata(void* self, UGCUpdateHandle_t handle, const char * pchMetaData);
uint8_t SteamAPI_ISteamUGC_SetItemVisibility(void* self, UGCUpdateHandle_t handle, ERemoteStoragePublishedFileVisibility eVisibility);
uint8_t SteamAPI_ISteamUGC_SetItemTags(void* self, UGCUpdateHandle_t updateHandle, const SteamParamStringArray_t * pTags, uint8_t bAllowAdminTags);
uint8_t SteamAPI_ISteamUGC_SetItemContent(void* self, UGCUpdateHandle_t handle, const char * pszContentFolder);
uint8_t SteamAPI_ISteamUGC_SetItemPreview(void* self, UGCUpdateHandle_t handle, const char * pszPreviewFile);
uint8_t SteamAPI_ISteamUGC_SetAllowLegacyUpload(void* self, UGCUpdateHandle_t handle, uint8_t bAllowLegacyUpload);
uint8_t SteamAPI_ISteamUGC_RemoveAllItemKeyValueTags(void* self, UGCUpdateHandle_t handle);
uint8_t SteamAPI_ISteamUGC_RemoveItemKeyValueTags(void* self, UGCUpdateHandle_t handle, const char * pchKey);
uint8_t SteamAPI_ISteamUGC_AddItemKeyValueTag(void* self, UGCUpdateHandle_t handle, const char * pchKey, const char * pchValue);
uint8_t SteamAPI_ISteamUGC_AddItemPreviewFile(void* self, UGCUpdateHandle_t handle, const char * pszPreviewFile, EItemPreviewType type);
uint8_t SteamAPI_ISteamUGC_AddItemPreviewVideo(void* self, UGCUpdateHandle_t handle, const char * pszVideoID);
uint8_t SteamAPI_ISteamUGC_UpdateItemPreviewFile(void* self, UGCUpdateHandle_t handle, uint32 index, const char * pszPreviewFile);
uint8_t SteamAPI_ISteamUGC_UpdateItemPreviewVideo(void* self, UGCUpdateHandle_t handle, uint32 index, const char * pszVideoID);
uint8_t SteamAPI_ISteamUGC_RemoveItemPreview(void* self, UGCUpdateHandle_t handle, uint32 index);
uint8_t SteamAPI_ISteamUGC_AddContentDescriptor(void* self, UGCUpdateHandle_t handle, EUGCContentDescriptorID descid);
uint8_t SteamAPI_ISteamUGC_RemoveContentDescriptor(void* self, UGCUpdateHandle_t handle, EUGCContentDescriptorID descid);
uint8_t SteamAPI_ISteamUGC_SetRequiredGameVersions(void* self, UGCUpdateHandle_t handle, const char * pszGameBranchMin, const char * pszGameBranchMax);
SteamAPICall_t SteamAPI_ISteamUGC_SubmitItemUpdate(void* self, UGCUpdateHandle_t handle, const char * pchChangeNote);
EItemUpdateStatus SteamAPI_ISteamUGC_GetItemUpdateProgress(void* self, UGCUpdateHandle_t handle, uint64 * punBytesProcessed, uint64 * punBytesTotal);
SteamAPICall_t SteamAPI_ISteamUGC_SetUserItemVote(void* self, PublishedFileId_t nPublishedFileID, uint8_t bVoteUp);
SteamAPICall_t SteamAPI_ISteamUGC_GetUserItemVote(void* self, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_AddItemToFavorites(void* self, AppId_t nAppId, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_RemoveItemFromFavorites(void* self, AppId_t nAppId, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_SubscribeItem(void* self, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_UnsubscribeItem(void* self, PublishedFileId_t nPublishedFileID);
uint32 SteamAPI_ISteamUGC_GetNumSubscribedItems(void* self, uint8_t bIncludeLocallyDisabled);
uint32 SteamAPI_ISteamUGC_GetSubscribedItems(void* self, PublishedFileId_t * pvecPublishedFileID, uint32 cMaxEntries, uint8_t bIncludeLocallyDisabled);
uint32 SteamAPI_ISteamUGC_GetItemState(void* self, PublishedFileId_t nPublishedFileID);
uint8_t SteamAPI_ISteamUGC_GetItemInstallInfo(void* self, PublishedFileId_t nPublishedFileID, uint64 * punSizeOnDisk, char * pchFolder, uint32 cchFolderSize, uint32 * punTimeStamp);
uint8_t SteamAPI_ISteamUGC_GetItemDownloadInfo(void* self, PublishedFileId_t nPublishedFileID, uint64 * punBytesDownloaded, uint64 * punBytesTotal);
uint8_t SteamAPI_ISteamUGC_DownloadItem(void* self, PublishedFileId_t nPublishedFileID, uint8_t bHighPriority);
uint8_t SteamAPI_ISteamUGC_BInitWorkshopForGameServer(void* self, DepotId_t unWorkshopDepotID, const char * pszFolder);
void SteamAPI_ISteamUGC_SuspendDownloads(void* self, uint8_t bSuspend);
SteamAPICall_t SteamAPI_ISteamUGC_StartPlaytimeTracking(void* self, PublishedFileId_t * pvecPublishedFileID, uint32 unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTracking(void* self, PublishedFileId_t * pvecPublishedFileID, uint32 unNumPublishedFileIDs);
SteamAPICall_t SteamAPI_ISteamUGC_StopPlaytimeTrackingForAllItems(void* self);
SteamAPICall_t SteamAPI_ISteamUGC_AddDependency(void* self, PublishedFileId_t nParentPublishedFileID, PublishedFileId_t nChildPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_RemoveDependency(void* self, PublishedFileId_t nParentPublishedFileID, PublishedFileId_t nChildPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_AddAppDependency(void* self, PublishedFileId_t nPublishedFileID, AppId_t nAppID);
SteamAPICall_t SteamAPI_ISteamUGC_RemoveAppDependency(void* self, PublishedFileId_t nPublishedFileID, AppId_t nAppID);
SteamAPICall_t SteamAPI_ISteamUGC_GetAppDependencies(void* self, PublishedFileId_t nPublishedFileID);
SteamAPICall_t SteamAPI_ISteamUGC_DeleteItem(void* self, PublishedFileId_t nPublishedFileID);
uint8_t SteamAPI_ISteamUGC_ShowWorkshopEULA(void* self);
SteamAPICall_t SteamAPI_ISteamUGC_GetWorkshopEULAStatus(void* self);
uint32 SteamAPI_ISteamUGC_GetUserContentDescriptorPreferences(void* self, EUGCContentDescriptorID * pvecDescriptors, uint32 cMaxEntries);
uint8_t SteamAPI_ISteamUGC_SetItemsDisabledLocally(void* self, PublishedFileId_t * pvecPublishedFileIDs, uint32 unNumPublishedFileIDs, uint8_t bDisabledLocally);
uint8_t SteamAPI_ISteamUGC_SetSubscriptionsLoadOrder(void* self, PublishedFileId_t * pvecPublishedFileIDs, uint32 unNumPublishedFileIDs);
uint8_t SteamAPI_ISteamUGC_MarkDownloadedItemAsUnused(void* self, PublishedFileId_t nPublishedFileID);
uint32 SteamAPI_ISteamUGC_GetNumDownloadedItems(void* self);
uint32 SteamAPI_ISteamUGC_GetDownloadedItems(void* self, PublishedFileId_t * pvecPublishedFileIDs, uint32 cMaxEntries);

/* ISteamHTMLSurface */
uint8_t SteamAPI_ISteamHTMLSurface_Init(void* self);
uint8_t SteamAPI_ISteamHTMLSurface_Shutdown(void* self);
SteamAPICall_t SteamAPI_ISteamHTMLSurface_CreateBrowser(void* self, const char * pchUserAgent, const char * pchUserCSS);
void SteamAPI_ISteamHTMLSurface_RemoveBrowser(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_LoadURL(void* self, HHTMLBrowser unBrowserHandle, const char * pchURL, const char * pchPostData);
void SteamAPI_ISteamHTMLSurface_SetSize(void* self, HHTMLBrowser unBrowserHandle, uint32 unWidth, uint32 unHeight);
void SteamAPI_ISteamHTMLSurface_StopLoad(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_Reload(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_GoBack(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_GoForward(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_AddHeader(void* self, HHTMLBrowser unBrowserHandle, const char * pchKey, const char * pchValue);
void SteamAPI_ISteamHTMLSurface_ExecuteJavascript(void* self, HHTMLBrowser unBrowserHandle, const char * pchScript);
void SteamAPI_ISteamHTMLSurface_MouseUp(void* self, HHTMLBrowser unBrowserHandle, int32_t eMouseButton);
void SteamAPI_ISteamHTMLSurface_MouseDown(void* self, HHTMLBrowser unBrowserHandle, int32_t eMouseButton);
void SteamAPI_ISteamHTMLSurface_MouseDoubleClick(void* self, HHTMLBrowser unBrowserHandle, int32_t eMouseButton);
void SteamAPI_ISteamHTMLSurface_MouseMove(void* self, HHTMLBrowser unBrowserHandle, int x, int y);
void SteamAPI_ISteamHTMLSurface_MouseWheel(void* self, HHTMLBrowser unBrowserHandle, int32 nDelta);
void SteamAPI_ISteamHTMLSurface_KeyDown(void* self, HHTMLBrowser unBrowserHandle, uint32 nNativeKeyCode, int32_t eHTMLKeyModifiers, uint8_t bIsSystemKey);
void SteamAPI_ISteamHTMLSurface_KeyUp(void* self, HHTMLBrowser unBrowserHandle, uint32 nNativeKeyCode, int32_t eHTMLKeyModifiers);
void SteamAPI_ISteamHTMLSurface_KeyChar(void* self, HHTMLBrowser unBrowserHandle, uint32 cUnicodeChar, int32_t eHTMLKeyModifiers);
void SteamAPI_ISteamHTMLSurface_SetHorizontalScroll(void* self, HHTMLBrowser unBrowserHandle, uint32 nAbsolutePixelScroll);
void SteamAPI_ISteamHTMLSurface_SetVerticalScroll(void* self, HHTMLBrowser unBrowserHandle, uint32 nAbsolutePixelScroll);
void SteamAPI_ISteamHTMLSurface_SetKeyFocus(void* self, HHTMLBrowser unBrowserHandle, uint8_t bHasKeyFocus);
void SteamAPI_ISteamHTMLSurface_ViewSource(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_CopyToClipboard(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_PasteFromClipboard(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_Find(void* self, HHTMLBrowser unBrowserHandle, const char * pchSearchStr, uint8_t bCurrentlyInFind, uint8_t bReverse);
void SteamAPI_ISteamHTMLSurface_StopFind(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_GetLinkAtPosition(void* self, HHTMLBrowser unBrowserHandle, int x, int y);
void SteamAPI_ISteamHTMLSurface_SetCookie(void* self, const char * pchHostname, const char * pchKey, const char * pchValue, const char * pchPath, RTime32 nExpires, uint8_t bSecure, uint8_t bHTTPOnly);
void SteamAPI_ISteamHTMLSurface_SetPageScaleFactor(void* self, HHTMLBrowser unBrowserHandle, float flZoom, int nPointX, int nPointY);
void SteamAPI_ISteamHTMLSurface_SetBackgroundMode(void* self, HHTMLBrowser unBrowserHandle, uint8_t bBackgroundMode);
void SteamAPI_ISteamHTMLSurface_SetDPIScalingFactor(void* self, HHTMLBrowser unBrowserHandle, float flDPIScaling);
void SteamAPI_ISteamHTMLSurface_OpenDeveloperTools(void* self, HHTMLBrowser unBrowserHandle);
void SteamAPI_ISteamHTMLSurface_AllowStartRequest(void* self, HHTMLBrowser unBrowserHandle, uint8_t bAllowed);
void SteamAPI_ISteamHTMLSurface_JSDialogResponse(void* self, HHTMLBrowser unBrowserHandle, uint8_t bResult);
void SteamAPI_ISteamHTMLSurface_FileLoadDialogResponse(void* self, HHTMLBrowser unBrowserHandle, const char ** pchSelectedFiles);

/* ISteamInventory */
EResult SteamAPI_ISteamInventory_GetResultStatus(void* self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_GetResultItems(void* self, SteamInventoryResult_t resultHandle, SteamItemDetails_t * pOutItemsArray, uint32 * punOutItemsArraySize);
uint8_t SteamAPI_ISteamInventory_GetResultItemProperty(void* self, SteamInventoryResult_t resultHandle, uint32 unItemIndex, const char * pchPropertyName, char * pchValueBuffer, uint32 * punValueBufferSizeOut);
uint32 SteamAPI_ISteamInventory_GetResultTimestamp(void* self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_CheckResultSteamID(void* self, SteamInventoryResult_t resultHandle, uint64_t steamIDExpected);
void SteamAPI_ISteamInventory_DestroyResult(void* self, SteamInventoryResult_t resultHandle);
uint8_t SteamAPI_ISteamInventory_GetAllItems(void* self, SteamInventoryResult_t * pResultHandle);
uint8_t SteamAPI_ISteamInventory_GetItemsByID(void* self, SteamInventoryResult_t * pResultHandle, const SteamItemInstanceID_t * pInstanceIDs, uint32 unCountInstanceIDs);
uint8_t SteamAPI_ISteamInventory_SerializeResult(void* self, SteamInventoryResult_t resultHandle, void * pOutBuffer, uint32 * punOutBufferSize);
uint8_t SteamAPI_ISteamInventory_DeserializeResult(void* self, SteamInventoryResult_t * pOutResultHandle, const void * pBuffer, uint32 unBufferSize, uint8_t bRESERVED_MUST_BE_FALSE);
uint8_t SteamAPI_ISteamInventory_GenerateItems(void* self, SteamInventoryResult_t * pResultHandle, const SteamItemDef_t * pArrayItemDefs, const uint32 * punArrayQuantity, uint32 unArrayLength);
uint8_t SteamAPI_ISteamInventory_GrantPromoItems(void* self, SteamInventoryResult_t * pResultHandle);
uint8_t SteamAPI_ISteamInventory_AddPromoItem(void* self, SteamInventoryResult_t * pResultHandle, SteamItemDef_t itemDef);
uint8_t SteamAPI_ISteamInventory_AddPromoItems(void* self, SteamInventoryResult_t * pResultHandle, const SteamItemDef_t * pArrayItemDefs, uint32 unArrayLength);
uint8_t SteamAPI_ISteamInventory_ConsumeItem(void* self, SteamInventoryResult_t * pResultHandle, SteamItemInstanceID_t itemConsume, uint32 unQuantity);
uint8_t SteamAPI_ISteamInventory_ExchangeItems(void* self, SteamInventoryResult_t * pResultHandle, const SteamItemDef_t * pArrayGenerate, const uint32 * punArrayGenerateQuantity, uint32 unArrayGenerateLength, const SteamItemInstanceID_t * pArrayDestroy, const uint32 * punArrayDestroyQuantity, uint32 unArrayDestroyLength);
uint8_t SteamAPI_ISteamInventory_TransferItemQuantity(void* self, SteamInventoryResult_t * pResultHandle, SteamItemInstanceID_t itemIdSource, uint32 unQuantity, SteamItemInstanceID_t itemIdDest);
void SteamAPI_ISteamInventory_SendItemDropHeartbeat(void* self);
uint8_t SteamAPI_ISteamInventory_TriggerItemDrop(void* self, SteamInventoryResult_t * pResultHandle, SteamItemDef_t dropListDefinition);
uint8_t SteamAPI_ISteamInventory_TradeItems(void* self, SteamInventoryResult_t * pResultHandle, uint64_t steamIDTradePartner, const SteamItemInstanceID_t * pArrayGive, const uint32 * pArrayGiveQuantity, uint32 nArrayGiveLength, const SteamItemInstanceID_t * pArrayGet, const uint32 * pArrayGetQuantity, uint32 nArrayGetLength);
uint8_t SteamAPI_ISteamInventory_LoadItemDefinitions(void* self);
uint8_t SteamAPI_ISteamInventory_GetItemDefinitionIDs(void* self, SteamItemDef_t * pItemDefIDs, uint32 * punItemDefIDsArraySize);
uint8_t SteamAPI_ISteamInventory_GetItemDefinitionProperty(void* self, SteamItemDef_t iDefinition, const char * pchPropertyName, char * pchValueBuffer, uint32 * punValueBufferSizeOut);
SteamAPICall_t SteamAPI_ISteamInventory_RequestEligiblePromoItemDefinitionsIDs(void* self, uint64_t steamID);
uint8_t SteamAPI_ISteamInventory_GetEligiblePromoItemDefinitionIDs(void* self, uint64_t steamID, SteamItemDef_t * pItemDefIDs, uint32 * punItemDefIDsArraySize);
SteamAPICall_t SteamAPI_ISteamInventory_StartPurchase(void* self, const SteamItemDef_t * pArrayItemDefs, const uint32 * punArrayQuantity, uint32 unArrayLength);
SteamAPICall_t SteamAPI_ISteamInventory_RequestPrices(void* self);
uint32 SteamAPI_ISteamInventory_GetNumItemsWithPrices(void* self);
uint8_t SteamAPI_ISteamInventory_GetItemsWithPrices(void* self, SteamItemDef_t * pArrayItemDefs, uint64 * pCurrentPrices, uint64 * pBasePrices, uint32 unArrayLength);
uint8_t SteamAPI_ISteamInventory_GetItemPrice(void* self, SteamItemDef_t iDefinition, uint64 * pCurrentPrice, uint64 * pBasePrice);
SteamInventoryUpdateHandle_t SteamAPI_ISteamInventory_StartUpdateProperties(void* self);
uint8_t SteamAPI_ISteamInventory_RemoveProperty(void* self, SteamInventoryUpdateHandle_t handle, SteamItemInstanceID_t nItemID, const char * pchPropertyName);
uint8_t SteamAPI_ISteamInventory_SetPropertyString(void* self, SteamInventoryUpdateHandle_t handle, SteamItemInstanceID_t nItemID, const char * pchPropertyName, const char * pchPropertyValue);
uint8_t SteamAPI_ISteamInventory_SetPropertyBool(void* self, SteamInventoryUpdateHandle_t handle, SteamItemInstanceID_t nItemID, const char * pchPropertyName, uint8_t bValue);
uint8_t SteamAPI_ISteamInventory_SetPropertyInt64(void* self, SteamInventoryUpdateHandle_t handle, SteamItemInstanceID_t nItemID, const char * pchPropertyName, int64 nValue);
uint8_t SteamAPI_ISteamInventory_SetPropertyFloat(void* self, SteamInventoryUpdateHandle_t handle, SteamItemInstanceID_t nItemID, const char * pchPropertyName, float flValue);
uint8_t SteamAPI_ISteamInventory_SubmitUpdateProperties(void* self, SteamInventoryUpdateHandle_t handle, SteamInventoryResult_t * pResultHandle);
uint8_t SteamAPI_ISteamInventory_InspectItem(void* self, SteamInventoryResult_t * pResultHandle, const char * pchItemToken);

/* ISteamTimeline */
void SteamAPI_ISteamTimeline_SetTimelineTooltip(void* self, const char * pchDescription, float flTimeDelta);
void SteamAPI_ISteamTimeline_ClearTimelineTooltip(void* self, float flTimeDelta);
void SteamAPI_ISteamTimeline_SetTimelineGameMode(void* self, ETimelineGameMode eMode);
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent(void* self, const char * pchTitle, const char * pchDescription, const char * pchIcon, uint32 unIconPriority, float flStartOffsetSeconds, ETimelineEventClipPriority ePossibleClip);
TimelineEventHandle_t SteamAPI_ISteamTimeline_AddRangeTimelineEvent(void* self, const char * pchTitle, const char * pchDescription, const char * pchIcon, uint32 unIconPriority, float flStartOffsetSeconds, float flDuration, ETimelineEventClipPriority ePossibleClip);
TimelineEventHandle_t SteamAPI_ISteamTimeline_StartRangeTimelineEvent(void* self, const char * pchTitle, const char * pchDescription, const char * pchIcon, uint32 unPriority, float flStartOffsetSeconds, ETimelineEventClipPriority ePossibleClip);
void SteamAPI_ISteamTimeline_UpdateRangeTimelineEvent(void* self, TimelineEventHandle_t ulEvent, const char * pchTitle, const char * pchDescription, const char * pchIcon, uint32 unPriority, ETimelineEventClipPriority ePossibleClip);
void SteamAPI_ISteamTimeline_EndRangeTimelineEvent(void* self, TimelineEventHandle_t ulEvent, float flEndOffsetSeconds);
void SteamAPI_ISteamTimeline_RemoveTimelineEvent(void* self, TimelineEventHandle_t ulEvent);
SteamAPICall_t SteamAPI_ISteamTimeline_DoesEventRecordingExist(void* self, TimelineEventHandle_t ulEvent);
void SteamAPI_ISteamTimeline_StartGamePhase(void* self);
void SteamAPI_ISteamTimeline_EndGamePhase(void* self);
void SteamAPI_ISteamTimeline_SetGamePhaseID(void* self, const char * pchPhaseID);
SteamAPICall_t SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist(void* self, const char * pchPhaseID);
void SteamAPI_ISteamTimeline_AddGamePhaseTag(void* self, const char * pchTagName, const char * pchTagIcon, const char * pchTagGroup, uint32 unPriority);
void SteamAPI_ISteamTimeline_SetGamePhaseAttribute(void* self, const char * pchAttributeGroup, const char * pchAttributeValue, uint32 unPriority);
void SteamAPI_ISteamTimeline_OpenOverlayToGamePhase(void* self, const char * pchPhaseID);
void SteamAPI_ISteamTimeline_OpenOverlayToTimelineEvent(void* self, const TimelineEventHandle_t ulEvent);

/* ISteamVideo */
void SteamAPI_ISteamVideo_GetVideoURL(void* self, AppId_t unVideoAppID);
uint8_t SteamAPI_ISteamVideo_IsBroadcasting(void* self, int * pnNumViewers);
void SteamAPI_ISteamVideo_GetOPFSettings(void* self, AppId_t unVideoAppID);
uint8_t SteamAPI_ISteamVideo_GetOPFStringForApp(void* self, AppId_t unVideoAppID, char * pchBuffer, int32 * pnBufferSize);

/* ISteamParentalSettings */
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockEnabled(void* self);
uint8_t SteamAPI_ISteamParentalSettings_BIsParentalLockLocked(void* self);
uint8_t SteamAPI_ISteamParentalSettings_BIsAppBlocked(void* self, AppId_t nAppID);
uint8_t SteamAPI_ISteamParentalSettings_BIsAppInBlockList(void* self, AppId_t nAppID);
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureBlocked(void* self, EParentalFeature eFeature);
uint8_t SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList(void* self, EParentalFeature eFeature);

/* ISteamRemotePlay */
uint32 SteamAPI_ISteamRemotePlay_GetSessionCount(void* self);
RemotePlaySessionID_t SteamAPI_ISteamRemotePlay_GetSessionID(void* self, int iSessionIndex);
uint8_t SteamAPI_ISteamRemotePlay_BSessionRemotePlayTogether(void* self, RemotePlaySessionID_t unSessionID);
uint64_t SteamAPI_ISteamRemotePlay_GetSessionSteamID(void* self, RemotePlaySessionID_t unSessionID);
uint32 SteamAPI_ISteamRemotePlay_GetSessionGuestID(void* self, RemotePlaySessionID_t unSessionID);
int SteamAPI_ISteamRemotePlay_GetSmallSessionAvatar(void* self, RemotePlaySessionID_t unSessionID);
int SteamAPI_ISteamRemotePlay_GetMediumSessionAvatar(void* self, RemotePlaySessionID_t unSessionID);
int SteamAPI_ISteamRemotePlay_GetLargeSessionAvatar(void* self, RemotePlaySessionID_t unSessionID);
const char * SteamAPI_ISteamRemotePlay_GetSessionClientName(void* self, RemotePlaySessionID_t unSessionID);
ESteamDeviceFormFactor SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor(void* self, RemotePlaySessionID_t unSessionID);
uint8_t SteamAPI_ISteamRemotePlay_BGetSessionClientResolution(void* self, RemotePlaySessionID_t unSessionID, int * pnResolutionX, int * pnResolutionY);
uint8_t SteamAPI_ISteamRemotePlay_ShowRemotePlayTogetherUI(void* self);
uint8_t SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite(void* self, uint64_t steamIDFriend);
uint8_t SteamAPI_ISteamRemotePlay_BEnableRemotePlayTogetherDirectInput(void* self);
void SteamAPI_ISteamRemotePlay_DisableRemotePlayTogetherDirectInput(void* self);
uint32 SteamAPI_ISteamRemotePlay_GetInput(void* self, RemotePlayInput_t * pInput, uint32 unMaxEvents);
void SteamAPI_ISteamRemotePlay_SetMouseVisibility(void* self, RemotePlaySessionID_t unSessionID, uint8_t bVisible);
void SteamAPI_ISteamRemotePlay_SetMousePosition(void* self, RemotePlaySessionID_t unSessionID, float flNormalizedX, float flNormalizedY);
RemotePlayCursorID_t SteamAPI_ISteamRemotePlay_CreateMouseCursor(void* self, int nWidth, int nHeight, int nHotX, int nHotY, const void * pBGRA, int nPitch);
void SteamAPI_ISteamRemotePlay_SetMouseCursor(void* self, RemotePlaySessionID_t unSessionID, RemotePlayCursorID_t unCursorID);

/* ISteamNetworkingMessages */
EResult SteamAPI_ISteamNetworkingMessages_SendMessageToUser(void* self, const SteamNetworkingIdentity * identityRemote, const void * pubData, uint32 cubData, int nSendFlags, int nRemoteChannel);
int SteamAPI_ISteamNetworkingMessages_ReceiveMessagesOnChannel(void* self, int nLocalChannel, SteamNetworkingMessage_t ** ppOutMessages, int nMaxMessages);
uint8_t SteamAPI_ISteamNetworkingMessages_AcceptSessionWithUser(void* self, const SteamNetworkingIdentity * identityRemote);
uint8_t SteamAPI_ISteamNetworkingMessages_CloseSessionWithUser(void* self, const SteamNetworkingIdentity * identityRemote);
uint8_t SteamAPI_ISteamNetworkingMessages_CloseChannelWithUser(void* self, const SteamNetworkingIdentity * identityRemote, int nLocalChannel);
ESteamNetworkingConnectionState SteamAPI_ISteamNetworkingMessages_GetSessionConnectionInfo(void* self, const SteamNetworkingIdentity * identityRemote, SteamNetConnectionInfo_t * pConnectionInfo, SteamNetConnectionRealTimeStatus_t * pQuickStatus);

/* ISteamNetworkingSockets */
HSteamListenSocket SteamAPI_ISteamNetworkingSockets_CreateListenSocketIP(void* self, const SteamNetworkingIPAddr * localAddress, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
HSteamNetConnection SteamAPI_ISteamNetworkingSockets_ConnectByIPAddress(void* self, const SteamNetworkingIPAddr * address, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
HSteamListenSocket SteamAPI_ISteamNetworkingSockets_CreateListenSocketP2P(void* self, int nLocalVirtualPort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
HSteamNetConnection SteamAPI_ISteamNetworkingSockets_ConnectP2P(void* self, const SteamNetworkingIdentity * identityRemote, int nRemoteVirtualPort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
EResult SteamAPI_ISteamNetworkingSockets_AcceptConnection(void* self, HSteamNetConnection hConn);
uint8_t SteamAPI_ISteamNetworkingSockets_CloseConnection(void* self, HSteamNetConnection hPeer, int nReason, const char * pszDebug, uint8_t bEnableLinger);
uint8_t SteamAPI_ISteamNetworkingSockets_CloseListenSocket(void* self, HSteamListenSocket hSocket);
uint8_t SteamAPI_ISteamNetworkingSockets_SetConnectionUserData(void* self, HSteamNetConnection hPeer, int64 nUserData);
int64 SteamAPI_ISteamNetworkingSockets_GetConnectionUserData(void* self, HSteamNetConnection hPeer);
void SteamAPI_ISteamNetworkingSockets_SetConnectionName(void* self, HSteamNetConnection hPeer, const char * pszName);
uint8_t SteamAPI_ISteamNetworkingSockets_GetConnectionName(void* self, HSteamNetConnection hPeer, char * pszName, int nMaxLen);
EResult SteamAPI_ISteamNetworkingSockets_SendMessageToConnection(void* self, HSteamNetConnection hConn, const void * pData, uint32 cbData, int nSendFlags, int64 * pOutMessageNumber);
void SteamAPI_ISteamNetworkingSockets_SendMessages(void* self, int nMessages, SteamNetworkingMessage_t *const * pMessages, int64 * pOutMessageNumberOrResult);
EResult SteamAPI_ISteamNetworkingSockets_FlushMessagesOnConnection(void* self, HSteamNetConnection hConn);
int SteamAPI_ISteamNetworkingSockets_ReceiveMessagesOnConnection(void* self, HSteamNetConnection hConn, SteamNetworkingMessage_t ** ppOutMessages, int nMaxMessages);
uint8_t SteamAPI_ISteamNetworkingSockets_GetConnectionInfo(void* self, HSteamNetConnection hConn, SteamNetConnectionInfo_t * pInfo);
EResult SteamAPI_ISteamNetworkingSockets_GetConnectionRealTimeStatus(void* self, HSteamNetConnection hConn, SteamNetConnectionRealTimeStatus_t * pStatus, int nLanes, SteamNetConnectionRealTimeLaneStatus_t * pLanes);
int SteamAPI_ISteamNetworkingSockets_GetDetailedConnectionStatus(void* self, HSteamNetConnection hConn, char * pszBuf, int cbBuf);
uint8_t SteamAPI_ISteamNetworkingSockets_GetListenSocketAddress(void* self, HSteamListenSocket hSocket, SteamNetworkingIPAddr * address);
uint8_t SteamAPI_ISteamNetworkingSockets_CreateSocketPair(void* self, HSteamNetConnection * pOutConnection1, HSteamNetConnection * pOutConnection2, uint8_t bUseNetworkLoopback, const SteamNetworkingIdentity * pIdentity1, const SteamNetworkingIdentity * pIdentity2);
EResult SteamAPI_ISteamNetworkingSockets_ConfigureConnectionLanes(void* self, HSteamNetConnection hConn, int nNumLanes, const int * pLanePriorities, const uint16 * pLaneWeights);
uint8_t SteamAPI_ISteamNetworkingSockets_GetIdentity(void* self, SteamNetworkingIdentity * pIdentity);
ESteamNetworkingAvailability SteamAPI_ISteamNetworkingSockets_InitAuthentication(void* self);
ESteamNetworkingAvailability SteamAPI_ISteamNetworkingSockets_GetAuthenticationStatus(void* self, SteamNetAuthenticationStatus_t * pDetails);
HSteamNetPollGroup SteamAPI_ISteamNetworkingSockets_CreatePollGroup(void* self);
uint8_t SteamAPI_ISteamNetworkingSockets_DestroyPollGroup(void* self, HSteamNetPollGroup hPollGroup);
uint8_t SteamAPI_ISteamNetworkingSockets_SetConnectionPollGroup(void* self, HSteamNetConnection hConn, HSteamNetPollGroup hPollGroup);
int SteamAPI_ISteamNetworkingSockets_ReceiveMessagesOnPollGroup(void* self, HSteamNetPollGroup hPollGroup, SteamNetworkingMessage_t ** ppOutMessages, int nMaxMessages);
uint8_t SteamAPI_ISteamNetworkingSockets_ReceivedRelayAuthTicket(void* self, const void * pvTicket, int cbTicket, SteamDatagramRelayAuthTicket * pOutParsedTicket);
int SteamAPI_ISteamNetworkingSockets_FindRelayAuthTicketForServer(void* self, const SteamNetworkingIdentity * identityGameServer, int nRemoteVirtualPort, SteamDatagramRelayAuthTicket * pOutParsedTicket);
HSteamNetConnection SteamAPI_ISteamNetworkingSockets_ConnectToHostedDedicatedServer(void* self, const SteamNetworkingIdentity * identityTarget, int nRemoteVirtualPort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
uint16 SteamAPI_ISteamNetworkingSockets_GetHostedDedicatedServerPort(void* self);
SteamNetworkingPOPID SteamAPI_ISteamNetworkingSockets_GetHostedDedicatedServerPOPID(void* self);
EResult SteamAPI_ISteamNetworkingSockets_GetHostedDedicatedServerAddress(void* self, SteamDatagramHostedAddress * pRouting);
HSteamListenSocket SteamAPI_ISteamNetworkingSockets_CreateHostedDedicatedServerListenSocket(void* self, int nLocalVirtualPort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
EResult SteamAPI_ISteamNetworkingSockets_GetGameCoordinatorServerLogin(void* self, SteamDatagramGameCoordinatorServerLogin * pLoginInfo, int * pcbSignedBlob, void * pBlob);
HSteamNetConnection SteamAPI_ISteamNetworkingSockets_ConnectP2PCustomSignaling(void* self, void * pSignaling, const SteamNetworkingIdentity * pPeerIdentity, int nRemoteVirtualPort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
uint8_t SteamAPI_ISteamNetworkingSockets_ReceivedP2PCustomSignal(void* self, const void * pMsg, int cbMsg, void * pContext);
uint8_t SteamAPI_ISteamNetworkingSockets_GetCertificateRequest(void* self, int * pcbBlob, void * pBlob, SteamNetworkingErrMsg * errMsg);
uint8_t SteamAPI_ISteamNetworkingSockets_SetCertificate(void* self, const void * pCertificate, int cbCertificate, SteamNetworkingErrMsg * errMsg);
void SteamAPI_ISteamNetworkingSockets_ResetIdentity(void* self, const SteamNetworkingIdentity * pIdentity);
void SteamAPI_ISteamNetworkingSockets_RunCallbacks(void* self);
uint8_t SteamAPI_ISteamNetworkingSockets_BeginAsyncRequestFakeIP(void* self, int nNumPorts);
void SteamAPI_ISteamNetworkingSockets_GetFakeIP(void* self, int idxFirstPort, SteamNetworkingFakeIPResult_t * pInfo);
HSteamListenSocket SteamAPI_ISteamNetworkingSockets_CreateListenSocketP2PFakeIP(void* self, int idxFakePort, int nOptions, const SteamNetworkingConfigValue_t * pOptions);
EResult SteamAPI_ISteamNetworkingSockets_GetRemoteFakeIPForConnection(void* self, HSteamNetConnection hConn, SteamNetworkingIPAddr * pOutAddr);
void * SteamAPI_ISteamNetworkingSockets_CreateFakeUDPPort(void* self, int idxFakeServerPort);

/* ISteamNetworkingUtils */
SteamNetworkingMessage_t * SteamAPI_ISteamNetworkingUtils_AllocateMessage(void* self, int cbAllocateBuffer);
void SteamAPI_ISteamNetworkingUtils_InitRelayNetworkAccess(void* self);
ESteamNetworkingAvailability SteamAPI_ISteamNetworkingUtils_GetRelayNetworkStatus(void* self, SteamRelayNetworkStatus_t * pDetails);
float SteamAPI_ISteamNetworkingUtils_GetLocalPingLocation(void* self, SteamNetworkPingLocation_t * result);
int SteamAPI_ISteamNetworkingUtils_EstimatePingTimeBetweenTwoLocations(void* self, const SteamNetworkPingLocation_t * location1, const SteamNetworkPingLocation_t * location2);
int SteamAPI_ISteamNetworkingUtils_EstimatePingTimeFromLocalHost(void* self, const SteamNetworkPingLocation_t * remoteLocation);
void SteamAPI_ISteamNetworkingUtils_ConvertPingLocationToString(void* self, const SteamNetworkPingLocation_t * location, char * pszBuf, int cchBufSize);
uint8_t SteamAPI_ISteamNetworkingUtils_ParsePingLocationString(void* self, const char * pszString, SteamNetworkPingLocation_t * result);
uint8_t SteamAPI_ISteamNetworkingUtils_CheckPingDataUpToDate(void* self, float flMaxAgeSeconds);
int SteamAPI_ISteamNetworkingUtils_GetPingToDataCenter(void* self, SteamNetworkingPOPID popID, SteamNetworkingPOPID * pViaRelayPoP);
int SteamAPI_ISteamNetworkingUtils_GetDirectPingToPOP(void* self, SteamNetworkingPOPID popID);
int SteamAPI_ISteamNetworkingUtils_GetPOPCount(void* self);
int SteamAPI_ISteamNetworkingUtils_GetPOPList(void* self, SteamNetworkingPOPID * list, int nListSz);
SteamNetworkingMicroseconds SteamAPI_ISteamNetworkingUtils_GetLocalTimestamp(void* self);
void SteamAPI_ISteamNetworkingUtils_SetDebugOutputFunction(void* self, ESteamNetworkingSocketsDebugOutputType eDetailLevel, FSteamNetworkingSocketsDebugOutput pfnFunc);
uint8_t SteamAPI_ISteamNetworkingUtils_IsFakeIPv4(void* self, uint32 nIPv4);
ESteamNetworkingFakeIPType SteamAPI_ISteamNetworkingUtils_GetIPv4FakeIPType(void* self, uint32 nIPv4);
EResult SteamAPI_ISteamNetworkingUtils_GetRealIdentityForFakeIP(void* self, const SteamNetworkingIPAddr * fakeIP, SteamNetworkingIdentity * pOutRealIdentity);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalConfigValueInt32(void* self, ESteamNetworkingConfigValue eValue, int32 val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalConfigValueFloat(void* self, ESteamNetworkingConfigValue eValue, float val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalConfigValueString(void* self, ESteamNetworkingConfigValue eValue, const char * val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalConfigValuePtr(void* self, ESteamNetworkingConfigValue eValue, void * val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetConnectionConfigValueInt32(void* self, HSteamNetConnection hConn, ESteamNetworkingConfigValue eValue, int32 val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetConnectionConfigValueFloat(void* self, HSteamNetConnection hConn, ESteamNetworkingConfigValue eValue, float val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetConnectionConfigValueString(void* self, HSteamNetConnection hConn, ESteamNetworkingConfigValue eValue, const char * val);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_SteamNetConnectionStatusChanged(void* self, FnSteamNetConnectionStatusChanged fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_SteamNetAuthenticationStatusChanged(void* self, FnSteamNetAuthenticationStatusChanged fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_SteamRelayNetworkStatusChanged(void* self, FnSteamRelayNetworkStatusChanged fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_FakeIPResult(void* self, FnSteamNetworkingFakeIPResult fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_MessagesSessionRequest(void* self, FnSteamNetworkingMessagesSessionRequest fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetGlobalCallback_MessagesSessionFailed(void* self, FnSteamNetworkingMessagesSessionFailed fnCallback);
uint8_t SteamAPI_ISteamNetworkingUtils_SetConfigValue(void* self, ESteamNetworkingConfigValue eValue, ESteamNetworkingConfigScope eScopeType, intptr_t scopeObj, ESteamNetworkingConfigDataType eDataType, const void * pArg);
uint8_t SteamAPI_ISteamNetworkingUtils_SetConfigValueStruct(void* self, const SteamNetworkingConfigValue_t * opt, ESteamNetworkingConfigScope eScopeType, intptr_t scopeObj);
ESteamNetworkingGetConfigValueResult SteamAPI_ISteamNetworkingUtils_GetConfigValue(void* self, ESteamNetworkingConfigValue eValue, ESteamNetworkingConfigScope eScopeType, intptr_t scopeObj, ESteamNetworkingConfigDataType * pOutDataType, void * pResult, size_t * cbResult);
const char * SteamAPI_ISteamNetworkingUtils_GetConfigValueInfo(void* self, ESteamNetworkingConfigValue eValue, ESteamNetworkingConfigDataType * pOutDataType, ESteamNetworkingConfigScope * pOutScope);
ESteamNetworkingConfigValue SteamAPI_ISteamNetworkingUtils_IterateGenericEditableConfigValues(void* self, ESteamNetworkingConfigValue eCurrent, uint8_t bEnumerateDevVars);
void SteamAPI_ISteamNetworkingUtils_SteamNetworkingIPAddr_ToString(void* self, const SteamNetworkingIPAddr * addr, char * buf, uint32 cbBuf, uint8_t bWithPort);
uint8_t SteamAPI_ISteamNetworkingUtils_SteamNetworkingIPAddr_ParseString(void* self, SteamNetworkingIPAddr * pAddr, const char * pszStr);
ESteamNetworkingFakeIPType SteamAPI_ISteamNetworkingUtils_SteamNetworkingIPAddr_GetFakeIPType(void* self, const SteamNetworkingIPAddr * addr);
void SteamAPI_ISteamNetworkingUtils_SteamNetworkingIdentity_ToString(void* self, const SteamNetworkingIdentity * identity, char * buf, uint32 cbBuf);
uint8_t SteamAPI_ISteamNetworkingUtils_SteamNetworkingIdentity_ParseString(void* self, SteamNetworkingIdentity * pIdentity, const char * pszStr);

/* ISteamGameServer */
void SteamAPI_ISteamGameServer_SetProduct(void* self, const char * pszProduct);
void SteamAPI_ISteamGameServer_SetGameDescription(void* self, const char * pszGameDescription);
void SteamAPI_ISteamGameServer_SetModDir(void* self, const char * pszModDir);
void SteamAPI_ISteamGameServer_SetDedicatedServer(void* self, uint8_t bDedicated);
void SteamAPI_ISteamGameServer_LogOn(void* self, const char * pszToken);
void SteamAPI_ISteamGameServer_LogOnAnonymous(void* self);
void SteamAPI_ISteamGameServer_LogOff(void* self);
uint8_t SteamAPI_ISteamGameServer_BLoggedOn(void* self);
uint8_t SteamAPI_ISteamGameServer_BSecure(void* self);
uint64_t SteamAPI_ISteamGameServer_GetSteamID(void* self);
uint8_t SteamAPI_ISteamGameServer_WasRestartRequested(void* self);
void SteamAPI_ISteamGameServer_SetMaxPlayerCount(void* self, int cPlayersMax);
void SteamAPI_ISteamGameServer_SetBotPlayerCount(void* self, int cBotplayers);
void SteamAPI_ISteamGameServer_SetServerName(void* self, const char * pszServerName);
void SteamAPI_ISteamGameServer_SetMapName(void* self, const char * pszMapName);
void SteamAPI_ISteamGameServer_SetPasswordProtected(void* self, uint8_t bPasswordProtected);
void SteamAPI_ISteamGameServer_SetSpectatorPort(void* self, uint16 unSpectatorPort);
void SteamAPI_ISteamGameServer_SetSpectatorServerName(void* self, const char * pszSpectatorServerName);
void SteamAPI_ISteamGameServer_ClearAllKeyValues(void* self);
void SteamAPI_ISteamGameServer_SetKeyValue(void* self, const char * pKey, const char * pValue);
void SteamAPI_ISteamGameServer_SetGameTags(void* self, const char * pchGameTags);
void SteamAPI_ISteamGameServer_SetGameData(void* self, const char * pchGameData);
void SteamAPI_ISteamGameServer_SetRegion(void* self, const char * pszRegion);
void SteamAPI_ISteamGameServer_SetAdvertiseServerActive(void* self, uint8_t bActive);
HAuthTicket SteamAPI_ISteamGameServer_GetAuthSessionTicket(void* self, void * pTicket, int cbMaxTicket, uint32 * pcbTicket, const SteamNetworkingIdentity * pSnid);
EBeginAuthSessionResult SteamAPI_ISteamGameServer_BeginAuthSession(void* self, const void * pAuthTicket, int cbAuthTicket, uint64_t steamID);
void SteamAPI_ISteamGameServer_EndAuthSession(void* self, uint64_t steamID);
void SteamAPI_ISteamGameServer_CancelAuthTicket(void* self, HAuthTicket hAuthTicket);
EUserHasLicenseForAppResult SteamAPI_ISteamGameServer_UserHasLicenseForApp(void* self, uint64_t steamID, AppId_t appID);
uint8_t SteamAPI_ISteamGameServer_RequestUserGroupStatus(void* self, uint64_t steamIDUser, uint64_t steamIDGroup);
void SteamAPI_ISteamGameServer_GetGameplayStats(void* self);
SteamAPICall_t SteamAPI_ISteamGameServer_GetServerReputation(void* self);
SteamIPAddress_t SteamAPI_ISteamGameServer_GetPublicIP(void* self);
uint8_t SteamAPI_ISteamGameServer_HandleIncomingPacket(void* self, const void * pData, int cbData, uint32 srcIP, uint16 srcPort);
int SteamAPI_ISteamGameServer_GetNextOutgoingPacket(void* self, void * pOut, int cbMaxOut, uint32 * pNetAdr, uint16 * pPort);
SteamAPICall_t SteamAPI_ISteamGameServer_AssociateWithClan(void* self, uint64_t steamIDClan);
SteamAPICall_t SteamAPI_ISteamGameServer_ComputeNewPlayerCompatibility(void* self, uint64_t steamIDNewPlayer);
uint8_t SteamAPI_ISteamGameServer_SendUserConnectAndAuthenticate_DEPRECATED(void* self, uint32 unIPClient, const void * pvAuthBlob, uint32 cubAuthBlobSize, uint64_t * pSteamIDUser);
uint64_t SteamAPI_ISteamGameServer_CreateUnauthenticatedUserConnection(void* self);
void SteamAPI_ISteamGameServer_SendUserDisconnect_DEPRECATED(void* self, uint64_t steamIDUser);
uint8_t SteamAPI_ISteamGameServer_BUpdateUserData(void* self, uint64_t steamIDUser, const char * pchPlayerName, uint32 uScore);

/* ISteamGameServerStats */
SteamAPICall_t SteamAPI_ISteamGameServerStats_RequestUserStats(void* self, uint64_t steamIDUser);
uint8_t SteamAPI_ISteamGameServerStats_GetUserStatInt32(void* self, uint64_t steamIDUser, const char * pchName, int32 * pData);
uint8_t SteamAPI_ISteamGameServerStats_GetUserStatFloat(void* self, uint64_t steamIDUser, const char * pchName, float * pData);
uint8_t SteamAPI_ISteamGameServerStats_GetUserAchievement(void* self, uint64_t steamIDUser, const char * pchName, uint8_t * pbAchieved);
uint8_t SteamAPI_ISteamGameServerStats_SetUserStatInt32(void* self, uint64_t steamIDUser, const char * pchName, int32 nData);
uint8_t SteamAPI_ISteamGameServerStats_SetUserStatFloat(void* self, uint64_t steamIDUser, const char * pchName, float fData);
uint8_t SteamAPI_ISteamGameServerStats_UpdateUserAvgRateStat(void* self, uint64_t steamIDUser, const char * pchName, float flCountThisSession, double dSessionLength);
uint8_t SteamAPI_ISteamGameServerStats_SetUserAchievement(void* self, uint64_t steamIDUser, const char * pchName);
uint8_t SteamAPI_ISteamGameServerStats_ClearUserAchievement(void* self, uint64_t steamIDUser, const char * pchName);
SteamAPICall_t SteamAPI_ISteamGameServerStats_StoreUserStats(void* self, uint64_t steamIDUser);

/* ISteamNetworkingFakeUDPPort */
void SteamAPI_ISteamNetworkingFakeUDPPort_DestroyFakeUDPPort(void* self);
EResult SteamAPI_ISteamNetworkingFakeUDPPort_SendMessageToFakeIP(void* self, const SteamNetworkingIPAddr * remoteAddress, const void * pData, uint32 cbData, int nSendFlags);
int SteamAPI_ISteamNetworkingFakeUDPPort_ReceiveMessages(void* self, SteamNetworkingMessage_t ** ppOutMessages, int nMaxMessages);
void SteamAPI_ISteamNetworkingFakeUDPPort_ScheduleCleanup(void* self, const SteamNetworkingIPAddr * remoteAddress);

