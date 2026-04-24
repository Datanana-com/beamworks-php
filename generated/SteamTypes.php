<?php

/* AUTO-GENERATED — do not edit. Run bin/codegen to regenerate. */
declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Generated;

enum ESteamIPType: int
{
    case IPv4 = 0;
    case IPv6 = 1;
}

enum EUniverse: int
{
    case Invalid = 0;
    case Public = 1;
    case Beta = 2;
    case Internal = 3;
    case Dev = 4;
    case Max = 5;
}

enum EResult: int
{
    case None = 0;
    case OK = 1;
    case Fail = 2;
    case NoConnection = 3;
    case InvalidPassword = 5;
    case LoggedInElsewhere = 6;
    case InvalidProtocolVer = 7;
    case InvalidParam = 8;
    case FileNotFound = 9;
    case Busy = 10;
    case InvalidState = 11;
    case InvalidName = 12;
    case InvalidEmail = 13;
    case DuplicateName = 14;
    case AccessDenied = 15;
    case Timeout = 16;
    case Banned = 17;
    case AccountNotFound = 18;
    case InvalidSteamID = 19;
    case ServiceUnavailable = 20;
    case NotLoggedOn = 21;
    case Pending = 22;
    case EncryptionFailure = 23;
    case InsufficientPrivilege = 24;
    case LimitExceeded = 25;
    case Revoked = 26;
    case Expired = 27;
    case AlreadyRedeemed = 28;
    case DuplicateRequest = 29;
    case AlreadyOwned = 30;
    case IPNotFound = 31;
    case PersistFailed = 32;
    case LockingFailed = 33;
    case LogonSessionReplaced = 34;
    case ConnectFailed = 35;
    case HandshakeFailed = 36;
    case IOFailure = 37;
    case RemoteDisconnect = 38;
    case ShoppingCartNotFound = 39;
    case Blocked = 40;
    case Ignored = 41;
    case NoMatch = 42;
    case AccountDisabled = 43;
    case ServiceReadOnly = 44;
    case AccountNotFeatured = 45;
    case AdministratorOK = 46;
    case ContentVersion = 47;
    case TryAnotherCM = 48;
    case PasswordRequiredToKickSession = 49;
    case AlreadyLoggedInElsewhere = 50;
    case Suspended = 51;
    case Cancelled = 52;
    case DataCorruption = 53;
    case DiskFull = 54;
    case RemoteCallFailed = 55;
    case PasswordUnset = 56;
    case ExternalAccountUnlinked = 57;
    case PSNTicketInvalid = 58;
    case ExternalAccountAlreadyLinked = 59;
    case RemoteFileConflict = 60;
    case IllegalPassword = 61;
    case SameAsPreviousValue = 62;
    case AccountLogonDenied = 63;
    case CannotUseOldPassword = 64;
    case InvalidLoginAuthCode = 65;
    case AccountLogonDeniedNoMail = 66;
    case HardwareNotCapableOfIPT = 67;
    case IPTInitError = 68;
    case ParentalControlRestricted = 69;
    case FacebookQueryError = 70;
    case ExpiredLoginAuthCode = 71;
    case IPLoginRestrictionFailed = 72;
    case AccountLockedDown = 73;
    case AccountLogonDeniedVerifiedEmailRequired = 74;
    case NoMatchingURL = 75;
    case BadResponse = 76;
    case RequirePasswordReEntry = 77;
    case ValueOutOfRange = 78;
    case UnexpectedError = 79;
    case Disabled = 80;
    case InvalidCEGSubmission = 81;
    case RestrictedDevice = 82;
    case RegionLocked = 83;
    case RateLimitExceeded = 84;
    case AccountLoginDeniedNeedTwoFactor = 85;
    case ItemDeleted = 86;
    case AccountLoginDeniedThrottle = 87;
    case TwoFactorCodeMismatch = 88;
    case TwoFactorActivationCodeMismatch = 89;
    case AccountAssociatedToMultiplePartners = 90;
    case NotModified = 91;
    case NoMobileDevice = 92;
    case TimeNotSynced = 93;
    case SmsCodeFailed = 94;
    case AccountLimitExceeded = 95;
    case AccountActivityLimitExceeded = 96;
    case PhoneActivityLimitExceeded = 97;
    case RefundToWallet = 98;
    case EmailSendFailure = 99;
    case NotSettled = 100;
    case NeedCaptcha = 101;
    case GSLTDenied = 102;
    case GSOwnerDenied = 103;
    case InvalidItemType = 104;
    case IPBanned = 105;
    case GSLTExpired = 106;
    case InsufficientFunds = 107;
    case TooManyPending = 108;
    case NoSiteLicensesFound = 109;
    case WGNetworkSendExceeded = 110;
    case AccountNotFriends = 111;
    case LimitedUserAccount = 112;
    case CantRemoveItem = 113;
    case AccountDeleted = 114;
    case ExistingUserCancelledLicense = 115;
    case CommunityCooldown = 116;
    case NoLauncherSpecified = 117;
    case MustAgreeToSSA = 118;
    case LauncherMigrated = 119;
    case SteamRealmMismatch = 120;
    case InvalidSignature = 121;
    case ParseFailure = 122;
    case NoVerifiedPhone = 123;
    case InsufficientBattery = 124;
    case ChargerRequired = 125;
    case CachedCredentialInvalid = 126;
    case K_EResultPhoneNumberIsVOIP = 127;
    case NotSupported = 128;
    case FamilySizeLimitExceeded = 129;
    case OfflineAppCacheInvalid = 130;
    case TryLater = 131;
}

enum EVoiceResult: int
{
    case OK = 0;
    case NotInitialized = 1;
    case NotRecording = 2;
    case NoData = 3;
    case BufferTooSmall = 4;
    case DataCorrupted = 5;
    case Restricted = 6;
    case UnsupportedCodec = 7;
    case ReceiverOutOfDate = 8;
    case ReceiverDidNotAnswer = 9;
}

enum EDenyReason: int
{
    case EDenyInvalid = 0;
    case EDenyInvalidVersion = 1;
    case EDenyGeneric = 2;
    case EDenyNotLoggedOn = 3;
    case EDenyNoLicense = 4;
    case EDenyCheater = 5;
    case EDenyLoggedInElseWhere = 6;
    case EDenyUnknownText = 7;
    case EDenyIncompatibleAnticheat = 8;
    case EDenyMemoryCorruption = 9;
    case EDenyIncompatibleSoftware = 10;
    case EDenySteamConnectionLost = 11;
    case EDenySteamConnectionError = 12;
    case EDenySteamResponseTimedOut = 13;
    case EDenySteamValidationStalled = 14;
    case EDenySteamOwnerLeftGuestUser = 15;
}

enum EBeginAuthSessionResult: int
{
    case OK = 0;
    case InvalidTicket = 1;
    case DuplicateRequest = 2;
    case InvalidVersion = 3;
    case GameMismatch = 4;
    case ExpiredTicket = 5;
}

enum EAuthSessionResponse: int
{
    case OK = 0;
    case UserNotConnectedToSteam = 1;
    case NoLicenseOrExpired = 2;
    case VACBanned = 3;
    case LoggedInElseWhere = 4;
    case VACCheckTimedOut = 5;
    case AuthTicketCanceled = 6;
    case AuthTicketInvalidAlreadyUsed = 7;
    case AuthTicketInvalid = 8;
    case PublisherIssuedBan = 9;
    case AuthTicketNetworkIdentityFailure = 10;
}

enum EUserHasLicenseForAppResult: int
{
    case EUserHasLicenseResultHasLicense = 0;
    case EUserHasLicenseResultDoesNotHaveLicense = 1;
    case EUserHasLicenseResultNoAuth = 2;
}

enum EAccountType: int
{
    case Invalid = 0;
    case Individual = 1;
    case Multiseat = 2;
    case GameServer = 3;
    case AnonGameServer = 4;
    case Pending = 5;
    case ContentServer = 6;
    case Clan = 7;
    case Chat = 8;
    case ConsoleUser = 9;
    case AnonUser = 10;
    case Max = 11;
}

enum EChatEntryType: int
{
    case Invalid = 0;
    case ChatMsg = 1;
    case Typing = 2;
    case InviteGame = 3;
    case Emote = 4;
    case LeftConversation = 6;
    case Entered = 7;
    case WasKicked = 8;
    case WasBanned = 9;
    case Disconnected = 10;
    case HistoricalChat = 11;
    case LinkBlocked = 14;
}

enum EChatRoomEnterResponse: int
{
    case Success = 1;
    case DoesntExist = 2;
    case NotAllowed = 3;
    case Full = 4;
    case Error = 5;
    case Banned = 6;
    case Limited = 7;
    case ClanDisabled = 8;
    case CommunityBan = 9;
    case MemberBlockedYou = 10;
    case YouBlockedMember = 11;
    case RatelimitExceeded = 15;
}

enum EChatSteamIDInstanceFlags: int
{
    case EChatAccountInstanceMask = 4095;
    case EChatInstanceFlagClan = 524288;
    case EChatInstanceFlagLobby = 262144;
    case EChatInstanceFlagMMSLobby = 131072;
}

enum ENotificationPosition: int
{
    case EPositionInvalid = -1;
    case EPositionTopLeft = 0;
    case EPositionTopRight = 1;
    case EPositionBottomLeft = 2;
    case EPositionBottomRight = 3;
}

enum EBroadcastUploadResult: int
{
    case None = 0;
    case OK = 1;
    case InitFailed = 2;
    case FrameFailed = 3;
    case Timeout = 4;
    case BandwidthExceeded = 5;
    case LowFPS = 6;
    case MissingKeyFrames = 7;
    case NoConnection = 8;
    case RelayFailed = 9;
    case SettingsChanged = 10;
    case MissingAudio = 11;
    case TooFarBehind = 12;
    case TranscodeBehind = 13;
    case NotAllowedToPlay = 14;
    case Busy = 15;
    case Banned = 16;
    case AlreadyActive = 17;
    case ForcedOff = 18;
    case AudioBehind = 19;
    case Shutdown = 20;
    case Disconnect = 21;
    case VideoInitFailed = 22;
    case AudioInitFailed = 23;
}

enum EMarketNotAllowedReasonFlags: int
{
    case EMarketNotAllowedReason_None = 0;
    case EMarketNotAllowedReason_TemporaryFailure = 1;
    case EMarketNotAllowedReason_AccountDisabled = 2;
    case EMarketNotAllowedReason_AccountLockedDown = 4;
    case EMarketNotAllowedReason_AccountLimited = 8;
    case EMarketNotAllowedReason_TradeBanned = 16;
    case EMarketNotAllowedReason_AccountNotTrusted = 32;
    case EMarketNotAllowedReason_SteamGuardNotEnabled = 64;
    case EMarketNotAllowedReason_SteamGuardOnlyRecentlyEnabled = 128;
    case EMarketNotAllowedReason_RecentPasswordReset = 256;
    case EMarketNotAllowedReason_NewPaymentMethod = 512;
    case EMarketNotAllowedReason_InvalidCookie = 1024;
    case EMarketNotAllowedReason_UsingNewDevice = 2048;
    case EMarketNotAllowedReason_RecentSelfRefund = 4096;
    case EMarketNotAllowedReason_NewPaymentMethodCannotBeVerified = 8192;
    case EMarketNotAllowedReason_NoRecentPurchases = 16384;
    case EMarketNotAllowedReason_AcceptedWalletGift = 32768;
    case EMarketNotAllowedReason_TradeCooldown = 65536;
}

enum EDurationControlProgress: int
{
    case _Full = 0;
    case _Half = 1;
    case _None = 2;
    case EDurationControl_ExitSoon_3h = 3;
    case EDurationControl_ExitSoon_5h = 4;
    case EDurationControl_ExitSoon_Night = 5;
}

enum EDurationControlNotification: int
{
    case _None = 0;
    case _1Hour = 1;
    case _3Hours = 2;
    case _HalfProgress = 3;
    case _NoProgress = 4;
    case _ExitSoon_3h = 5;
    case _ExitSoon_5h = 6;
    case _ExitSoon_Night = 7;
}

enum EDurationControlOnlineState: int
{
    case _Invalid = 0;
    case _Offline = 1;
    case _Online = 2;
    case _OnlineHighPri = 3;
}

enum EBetaBranchFlags: int
{
    case EBetaBranch_None = 0;
    case EBetaBranch_Default = 1;
    case EBetaBranch_Available = 2;
    case EBetaBranch_Private = 4;
    case EBetaBranch_Selected = 8;
    case EBetaBranch_Installed = 16;
}

enum ESteamIPv6ConnectivityProtocol: int
{
    case _Invalid = 0;
    case _HTTP = 1;
    case _UDP = 2;
}

enum ESteamIPv6ConnectivityState: int
{
    case _Unknown = 0;
    case _Good = 1;
    case _Bad = 2;
}

enum EFriendRelationship: int
{
    case None = 0;
    case Blocked = 1;
    case RequestRecipient = 2;
    case Friend = 3;
    case RequestInitiator = 4;
    case Ignored = 5;
    case IgnoredFriend = 6;
    case Suggested_DEPRECATED = 7;
    case Max = 8;
}

enum EPersonaState: int
{
    case Offline = 0;
    case Online = 1;
    case Busy = 2;
    case Away = 3;
    case Snooze = 4;
    case LookingToTrade = 5;
    case LookingToPlay = 6;
    case Invisible = 7;
    case Max = 8;
}

enum EFriendFlags: int
{
    case EFriendFlagNone = 0;
    case EFriendFlagBlocked = 1;
    case EFriendFlagFriendshipRequested = 2;
    case EFriendFlagImmediate = 4;
    case EFriendFlagClanMember = 8;
    case EFriendFlagOnGameServer = 16;
    case EFriendFlagRequestingFriendship = 128;
    case EFriendFlagRequestingInfo = 256;
    case EFriendFlagIgnored = 512;
    case EFriendFlagIgnoredFriend = 1024;
    case EFriendFlagChatMember = 4096;
    case EFriendFlagAll = 65535;
}

enum EOverlayToStoreFlag: int
{
    case _None = 0;
    case _AddToCart = 1;
    case _AddToCartAndShow = 2;
}

enum EActivateGameOverlayToWebPageMode: int
{
    case _Default = 0;
    case _Modal = 1;
}

enum ECommunityProfileItemType: int
{
    case _AnimatedAvatar = 0;
    case _AvatarFrame = 1;
    case _ProfileModifier = 2;
    case _ProfileBackground = 3;
    case _MiniProfileBackground = 4;
}

enum ECommunityProfileItemProperty: int
{
    case _ImageSmall = 0;
    case _ImageLarge = 1;
    case _InternalName = 2;
    case _Title = 3;
    case _Description = 4;
    case _AppID = 5;
    case _TypeID = 6;
    case _Class = 7;
    case _MovieWebM = 8;
    case _MovieMP4 = 9;
    case _MovieWebMSmall = 10;
    case _MovieMP4Small = 11;
}

enum EPersonaChange: int
{
    case Name = 1;
    case Status = 2;
    case ComeOnline = 4;
    case GoneOffline = 8;
    case GamePlayed = 16;
    case GameServer = 32;
    case Avatar = 64;
    case JoinedSource = 128;
    case LeftSource = 256;
    case RelationshipChanged = 512;
    case NameFirstSet = 1024;
    case Broadcast = 2048;
    case Nickname = 4096;
    case SteamLevel = 8192;
    case RichPresence = 16384;
}

enum ESteamAPICallFailure: int
{
    case None = -1;
    case SteamGone = 0;
    case NetworkFailure = 1;
    case InvalidHandle = 2;
    case MismatchedCallback = 3;
}

enum EGamepadTextInputMode: int
{
    case Normal = 0;
    case Password = 1;
}

enum EGamepadTextInputLineMode: int
{
    case SingleLine = 0;
    case MultipleLines = 1;
}

enum EFloatingGamepadTextInputMode: int
{
    case ModeSingleLine = 0;
    case ModeMultipleLines = 1;
    case ModeEmail = 2;
    case ModeNumeric = 3;
}

enum ETextFilteringContext: int
{
    case Unknown = 0;
    case GameContent = 1;
    case Chat = 2;
    case Name = 3;
}

enum ECheckFileSignature: int
{
    case InvalidSignature = 0;
    case ValidSignature = 1;
    case FileNotFound = 2;
    case NoSignaturesFoundForThisApp = 3;
    case NoSignaturesFoundForThisFile = 4;
}

enum EMatchMakingServerResponse: int
{
    case eServerResponded = 0;
    case eServerFailedToRespond = 1;
    case eNoServersListedOnMasterServer = 2;
}

enum ELobbyType: int
{
    case Private = 0;
    case FriendsOnly = 1;
    case Public = 2;
    case Invisible = 3;
    case PrivateUnique = 4;
}

enum ELobbyComparison: int
{
    case EqualToOrLessThan = -2;
    case LessThan = -1;
    case Equal = 0;
    case GreaterThan = 1;
    case EqualToOrGreaterThan = 2;
    case NotEqual = 3;
}

enum ELobbyDistanceFilter: int
{
    case Close = 0;
    case Default = 1;
    case Far = 2;
    case Worldwide = 3;
}

enum EChatMemberStateChange: int
{
    case Entered = 1;
    case Left = 2;
    case Disconnected = 4;
    case Kicked = 8;
    case Banned = 16;
}

enum ESteamPartyBeaconLocationType: int
{
    case _Invalid = 0;
    case _ChatGroup = 1;
    case _Max = 2;
}

enum ESteamPartyBeaconLocationData: int
{
    case Invalid = 0;
    case Name = 1;
    case IconURLSmall = 2;
    case IconURLMedium = 3;
    case IconURLLarge = 4;
}

enum ERemoteStoragePlatform: int
{
    case None = 0;
    case Windows = 1;
    case OSX = 2;
    case PS3 = 4;
    case Linux = 8;
    case Switch = 16;
    case Android = 32;
    case IOS = 64;
    case All = -1;
}

enum ERemoteStoragePublishedFileVisibility: int
{
    case Public = 0;
    case FriendsOnly = 1;
    case Private = 2;
    case Unlisted = 3;
}

enum EWorkshopFileType: int
{
    case First = 0;

    const Community = self::First;
    case Microtransaction = 1;
    case Collection = 2;
    case Art = 3;
    case Video = 4;
    case Screenshot = 5;
    case Game = 6;
    case Software = 7;
    case Concept = 8;
    case WebGuide = 9;
    case IntegratedGuide = 10;
    case Merch = 11;
    case ControllerBinding = 12;
    case SteamworksAccessInvite = 13;
    case SteamVideo = 14;
    case GameManagedItem = 15;
    case Clip = 16;
    case Max = 17;
}

enum EWorkshopVote: int
{
    case Unvoted = 0;
    case For = 1;
    case Against = 2;
    case Later = 3;
}

enum EWorkshopFileAction: int
{
    case Played = 0;
    case Completed = 1;
}

enum EWorkshopEnumerationType: int
{
    case RankedByVote = 0;
    case Recent = 1;
    case Trending = 2;
    case FavoritesOfFriends = 3;
    case VotedByFriends = 4;
    case ContentByFriends = 5;
    case RecentFromFollowedUsers = 6;
}

enum EWorkshopVideoProvider: int
{
    case None = 0;
    case Youtube = 1;
}

enum EUGCReadAction: int
{
    case EUGCRead_ContinueReadingUntilFinished = 0;
    case EUGCRead_ContinueReading = 1;
    case EUGCRead_Close = 2;
}

enum ERemoteStorageLocalFileChange: int
{
    case _Invalid = 0;
    case _FileUpdated = 1;
    case _FileDeleted = 2;
}

enum ERemoteStorageFilePathType: int
{
    case _Invalid = 0;
    case _Absolute = 1;
    case _APIFilename = 2;
}

enum ELeaderboardDataRequest: int
{
    case Global = 0;
    case GlobalAroundUser = 1;
    case Friends = 2;
    case Users = 3;
}

enum ELeaderboardSortMethod: int
{
    case None = 0;
    case Ascending = 1;
    case Descending = 2;
}

enum ELeaderboardDisplayType: int
{
    case None = 0;
    case Numeric = 1;
    case TimeSeconds = 2;
    case TimeMilliSeconds = 3;
}

enum ELeaderboardUploadScoreMethod: int
{
    case None = 0;
    case KeepBest = 1;
    case ForceUpdate = 2;
}

enum EP2PSessionError: int
{
    case None = 0;
    case NoRightsToApp = 2;
    case Timeout = 4;
    case NotRunningApp_DELETED = 1;
    case DestinationNotLoggedIn_DELETED = 3;
    case Max = 5;
}

enum EP2PSend: int
{
    case Unreliable = 0;
    case UnreliableNoDelay = 1;
    case Reliable = 2;
    case ReliableWithBuffering = 3;
}

enum ESNetSocketState: int
{
    case Invalid = 0;
    case Connected = 1;
    case Initiated = 10;
    case LocalCandidatesFound = 11;
    case ReceivedRemoteCandidates = 12;
    case ChallengeHandshake = 15;
    case Disconnecting = 21;
    case LocalDisconnect = 22;
    case TimeoutDuringConnect = 23;
    case RemoteEndDisconnected = 24;
    case ConnectionBroken = 25;
}

enum ESNetSocketConnectionType: int
{
    case NotConnected = 0;
    case UDP = 1;
    case UDPRelay = 2;
}

enum EVRScreenshotType: int
{
    case _None = 0;
    case _Mono = 1;
    case _Stereo = 2;
    case _MonoCubemap = 3;
    case _MonoPanorama = 4;
    case _StereoPanorama = 5;
}

enum AudioPlayback_Status: int
{
    case AudioPlayback_Undefined = 0;
    case AudioPlayback_Playing = 1;
    case AudioPlayback_Paused = 2;
    case AudioPlayback_Idle = 3;
}

enum EHTTPMethod: int
{
    case Invalid = 0;
    case GET = 1;
    case HEAD = 2;
    case POST = 3;
    case PUT = 4;
    case DELETE = 5;
    case OPTIONS = 6;
    case PATCH = 7;
}

enum EHTTPStatusCode: int
{
    case Invalid = 0;
    case _100Continue = 100;
    case _101SwitchingProtocols = 101;
    case _200OK = 200;
    case _201Created = 201;
    case _202Accepted = 202;
    case _203NonAuthoritative = 203;
    case _204NoContent = 204;
    case _205ResetContent = 205;
    case _206PartialContent = 206;
    case _300MultipleChoices = 300;
    case _301MovedPermanently = 301;
    case _302Found = 302;
    case _303SeeOther = 303;
    case _304NotModified = 304;
    case _305UseProxy = 305;
    case _307TemporaryRedirect = 307;
    case _308PermanentRedirect = 308;
    case _400BadRequest = 400;
    case _401Unauthorized = 401;
    case _402PaymentRequired = 402;
    case _403Forbidden = 403;
    case _404NotFound = 404;
    case _405MethodNotAllowed = 405;
    case _406NotAcceptable = 406;
    case _407ProxyAuthRequired = 407;
    case _408RequestTimeout = 408;
    case _409Conflict = 409;
    case _410Gone = 410;
    case _411LengthRequired = 411;
    case _412PreconditionFailed = 412;
    case _413RequestEntityTooLarge = 413;
    case _414RequestURITooLong = 414;
    case _415UnsupportedMediaType = 415;
    case _416RequestedRangeNotSatisfiable = 416;
    case _417ExpectationFailed = 417;
    case _4xxUnknown = 418;
    case _421MisdirectedRequest = 421;
    case _422UnprocessableContent = 422;
    case _423Locked = 423;
    case _424FailedDependency = 424;
    case _425TooEarly = 425;
    case _426UpgradeRequired = 426;
    case _428PreconditionRequired = 428;
    case _429TooManyRequests = 429;
    case _431RequestHeaderFieldsTooLarge = 431;
    case _444ConnectionClosed = 444;
    case _451UnavailableForLegalReasons = 451;
    case _500InternalServerError = 500;
    case _501NotImplemented = 501;
    case _502BadGateway = 502;
    case _503ServiceUnavailable = 503;
    case _504GatewayTimeout = 504;
    case _505HTTPVersionNotSupported = 505;
    case _506VariantAlsoNegotiates = 506;
    case _507InsufficientStorage = 507;
    case _508LoopDetected = 508;
    case _510NotExtended = 510;
    case _511NetworkAuthenticationRequired = 511;
    case _5xxUnknown = 599;
}

enum EInputSourceMode: int
{
    case _None = 0;
    case _Dpad = 1;
    case _Buttons = 2;
    case _FourButtons = 3;
    case _AbsoluteMouse = 4;
    case _RelativeMouse = 5;
    case _JoystickMove = 6;
    case _JoystickMouse = 7;
    case _JoystickCamera = 8;
    case _ScrollWheel = 9;
    case _Trigger = 10;
    case _TouchMenu = 11;
    case _MouseJoystick = 12;
    case _MouseRegion = 13;
    case _RadialMenu = 14;
    case _SingleButton = 15;
    case _Switches = 16;
}

enum EInputActionOrigin: int
{
    case _None = 0;
    case _SteamController_A = 1;
    case _SteamController_B = 2;
    case _SteamController_X = 3;
    case _SteamController_Y = 4;
    case _SteamController_LeftBumper = 5;
    case _SteamController_RightBumper = 6;
    case _SteamController_LeftGrip = 7;
    case _SteamController_RightGrip = 8;
    case _SteamController_Start = 9;
    case _SteamController_Back = 10;
    case _SteamController_LeftPad_Touch = 11;
    case _SteamController_LeftPad_Swipe = 12;
    case _SteamController_LeftPad_Click = 13;
    case _SteamController_LeftPad_DPadNorth = 14;
    case _SteamController_LeftPad_DPadSouth = 15;
    case _SteamController_LeftPad_DPadWest = 16;
    case _SteamController_LeftPad_DPadEast = 17;
    case _SteamController_RightPad_Touch = 18;
    case _SteamController_RightPad_Swipe = 19;
    case _SteamController_RightPad_Click = 20;
    case _SteamController_RightPad_DPadNorth = 21;
    case _SteamController_RightPad_DPadSouth = 22;
    case _SteamController_RightPad_DPadWest = 23;
    case _SteamController_RightPad_DPadEast = 24;
    case _SteamController_LeftTrigger_Pull = 25;
    case _SteamController_LeftTrigger_Click = 26;
    case _SteamController_RightTrigger_Pull = 27;
    case _SteamController_RightTrigger_Click = 28;
    case _SteamController_LeftStick_Move = 29;
    case _SteamController_LeftStick_Click = 30;
    case _SteamController_LeftStick_DPadNorth = 31;
    case _SteamController_LeftStick_DPadSouth = 32;
    case _SteamController_LeftStick_DPadWest = 33;
    case _SteamController_LeftStick_DPadEast = 34;
    case _SteamController_Gyro_Move = 35;
    case _SteamController_Gyro_Pitch = 36;
    case _SteamController_Gyro_Yaw = 37;
    case _SteamController_Gyro_Roll = 38;
    case _SteamController_Reserved0 = 39;
    case _SteamController_Reserved1 = 40;
    case _SteamController_Reserved2 = 41;
    case _SteamController_Reserved3 = 42;
    case _SteamController_Reserved4 = 43;
    case _SteamController_Reserved5 = 44;
    case _SteamController_Reserved6 = 45;
    case _SteamController_Reserved7 = 46;
    case _SteamController_Reserved8 = 47;
    case _SteamController_Reserved9 = 48;
    case _SteamController_Reserved10 = 49;
    case _PS4_X = 50;
    case _PS4_Circle = 51;
    case _PS4_Triangle = 52;
    case _PS4_Square = 53;
    case _PS4_LeftBumper = 54;
    case _PS4_RightBumper = 55;
    case _PS4_Options = 56;
    case _PS4_Share = 57;
    case _PS4_LeftPad_Touch = 58;
    case _PS4_LeftPad_Swipe = 59;
    case _PS4_LeftPad_Click = 60;
    case _PS4_LeftPad_DPadNorth = 61;
    case _PS4_LeftPad_DPadSouth = 62;
    case _PS4_LeftPad_DPadWest = 63;
    case _PS4_LeftPad_DPadEast = 64;
    case _PS4_RightPad_Touch = 65;
    case _PS4_RightPad_Swipe = 66;
    case _PS4_RightPad_Click = 67;
    case _PS4_RightPad_DPadNorth = 68;
    case _PS4_RightPad_DPadSouth = 69;
    case _PS4_RightPad_DPadWest = 70;
    case _PS4_RightPad_DPadEast = 71;
    case _PS4_CenterPad_Touch = 72;
    case _PS4_CenterPad_Swipe = 73;
    case _PS4_CenterPad_Click = 74;
    case _PS4_CenterPad_DPadNorth = 75;
    case _PS4_CenterPad_DPadSouth = 76;
    case _PS4_CenterPad_DPadWest = 77;
    case _PS4_CenterPad_DPadEast = 78;
    case _PS4_LeftTrigger_Pull = 79;
    case _PS4_LeftTrigger_Click = 80;
    case _PS4_RightTrigger_Pull = 81;
    case _PS4_RightTrigger_Click = 82;
    case _PS4_LeftStick_Move = 83;
    case _PS4_LeftStick_Click = 84;
    case _PS4_LeftStick_DPadNorth = 85;
    case _PS4_LeftStick_DPadSouth = 86;
    case _PS4_LeftStick_DPadWest = 87;
    case _PS4_LeftStick_DPadEast = 88;
    case _PS4_RightStick_Move = 89;
    case _PS4_RightStick_Click = 90;
    case _PS4_RightStick_DPadNorth = 91;
    case _PS4_RightStick_DPadSouth = 92;
    case _PS4_RightStick_DPadWest = 93;
    case _PS4_RightStick_DPadEast = 94;
    case _PS4_DPad_North = 95;
    case _PS4_DPad_South = 96;
    case _PS4_DPad_West = 97;
    case _PS4_DPad_East = 98;
    case _PS4_Gyro_Move = 99;
    case _PS4_Gyro_Pitch = 100;
    case _PS4_Gyro_Yaw = 101;
    case _PS4_Gyro_Roll = 102;
    case _PS4_DPad_Move = 103;
    case _PS4_Reserved1 = 104;
    case _PS4_Reserved2 = 105;
    case _PS4_Reserved3 = 106;
    case _PS4_Reserved4 = 107;
    case _PS4_Reserved5 = 108;
    case _PS4_Reserved6 = 109;
    case _PS4_Reserved7 = 110;
    case _PS4_Reserved8 = 111;
    case _PS4_Reserved9 = 112;
    case _PS4_Reserved10 = 113;
    case _XBoxOne_A = 114;
    case _XBoxOne_B = 115;
    case _XBoxOne_X = 116;
    case _XBoxOne_Y = 117;
    case _XBoxOne_LeftBumper = 118;
    case _XBoxOne_RightBumper = 119;
    case _XBoxOne_Menu = 120;
    case _XBoxOne_View = 121;
    case _XBoxOne_LeftTrigger_Pull = 122;
    case _XBoxOne_LeftTrigger_Click = 123;
    case _XBoxOne_RightTrigger_Pull = 124;
    case _XBoxOne_RightTrigger_Click = 125;
    case _XBoxOne_LeftStick_Move = 126;
    case _XBoxOne_LeftStick_Click = 127;
    case _XBoxOne_LeftStick_DPadNorth = 128;
    case _XBoxOne_LeftStick_DPadSouth = 129;
    case _XBoxOne_LeftStick_DPadWest = 130;
    case _XBoxOne_LeftStick_DPadEast = 131;
    case _XBoxOne_RightStick_Move = 132;
    case _XBoxOne_RightStick_Click = 133;
    case _XBoxOne_RightStick_DPadNorth = 134;
    case _XBoxOne_RightStick_DPadSouth = 135;
    case _XBoxOne_RightStick_DPadWest = 136;
    case _XBoxOne_RightStick_DPadEast = 137;
    case _XBoxOne_DPad_North = 138;
    case _XBoxOne_DPad_South = 139;
    case _XBoxOne_DPad_West = 140;
    case _XBoxOne_DPad_East = 141;
    case _XBoxOne_DPad_Move = 142;
    case _XBoxOne_LeftGrip_Lower = 143;
    case _XBoxOne_LeftGrip_Upper = 144;
    case _XBoxOne_RightGrip_Lower = 145;
    case _XBoxOne_RightGrip_Upper = 146;
    case _XBoxOne_Share = 147;
    case _XBoxOne_Reserved6 = 148;
    case _XBoxOne_Reserved7 = 149;
    case _XBoxOne_Reserved8 = 150;
    case _XBoxOne_Reserved9 = 151;
    case _XBoxOne_Reserved10 = 152;
    case _XBox360_A = 153;
    case _XBox360_B = 154;
    case _XBox360_X = 155;
    case _XBox360_Y = 156;
    case _XBox360_LeftBumper = 157;
    case _XBox360_RightBumper = 158;
    case _XBox360_Start = 159;
    case _XBox360_Back = 160;
    case _XBox360_LeftTrigger_Pull = 161;
    case _XBox360_LeftTrigger_Click = 162;
    case _XBox360_RightTrigger_Pull = 163;
    case _XBox360_RightTrigger_Click = 164;
    case _XBox360_LeftStick_Move = 165;
    case _XBox360_LeftStick_Click = 166;
    case _XBox360_LeftStick_DPadNorth = 167;
    case _XBox360_LeftStick_DPadSouth = 168;
    case _XBox360_LeftStick_DPadWest = 169;
    case _XBox360_LeftStick_DPadEast = 170;
    case _XBox360_RightStick_Move = 171;
    case _XBox360_RightStick_Click = 172;
    case _XBox360_RightStick_DPadNorth = 173;
    case _XBox360_RightStick_DPadSouth = 174;
    case _XBox360_RightStick_DPadWest = 175;
    case _XBox360_RightStick_DPadEast = 176;
    case _XBox360_DPad_North = 177;
    case _XBox360_DPad_South = 178;
    case _XBox360_DPad_West = 179;
    case _XBox360_DPad_East = 180;
    case _XBox360_DPad_Move = 181;
    case _XBox360_Reserved1 = 182;
    case _XBox360_Reserved2 = 183;
    case _XBox360_Reserved3 = 184;
    case _XBox360_Reserved4 = 185;
    case _XBox360_Reserved5 = 186;
    case _XBox360_Reserved6 = 187;
    case _XBox360_Reserved7 = 188;
    case _XBox360_Reserved8 = 189;
    case _XBox360_Reserved9 = 190;
    case _XBox360_Reserved10 = 191;
    case _Switch_A = 192;
    case _Switch_B = 193;
    case _Switch_X = 194;
    case _Switch_Y = 195;
    case _Switch_LeftBumper = 196;
    case _Switch_RightBumper = 197;
    case _Switch_Plus = 198;
    case _Switch_Minus = 199;
    case _Switch_Capture = 200;
    case _Switch_LeftTrigger_Pull = 201;
    case _Switch_LeftTrigger_Click = 202;
    case _Switch_RightTrigger_Pull = 203;
    case _Switch_RightTrigger_Click = 204;
    case _Switch_LeftStick_Move = 205;
    case _Switch_LeftStick_Click = 206;
    case _Switch_LeftStick_DPadNorth = 207;
    case _Switch_LeftStick_DPadSouth = 208;
    case _Switch_LeftStick_DPadWest = 209;
    case _Switch_LeftStick_DPadEast = 210;
    case _Switch_RightStick_Move = 211;
    case _Switch_RightStick_Click = 212;
    case _Switch_RightStick_DPadNorth = 213;
    case _Switch_RightStick_DPadSouth = 214;
    case _Switch_RightStick_DPadWest = 215;
    case _Switch_RightStick_DPadEast = 216;
    case _Switch_DPad_North = 217;
    case _Switch_DPad_South = 218;
    case _Switch_DPad_West = 219;
    case _Switch_DPad_East = 220;
    case _Switch_ProGyro_Move = 221;
    case _Switch_ProGyro_Pitch = 222;
    case _Switch_ProGyro_Yaw = 223;
    case _Switch_ProGyro_Roll = 224;
    case _Switch_DPad_Move = 225;
    case _Switch_Reserved1 = 226;
    case _Switch_Reserved2 = 227;
    case _Switch_Reserved3 = 228;
    case _Switch_Reserved4 = 229;
    case _Switch_Reserved5 = 230;
    case _Switch_Reserved6 = 231;
    case _Switch_Reserved7 = 232;
    case _Switch_Reserved8 = 233;
    case _Switch_Reserved9 = 234;
    case _Switch_Reserved10 = 235;
    case _Switch_RightGyro_Move = 236;
    case _Switch_RightGyro_Pitch = 237;
    case _Switch_RightGyro_Yaw = 238;
    case _Switch_RightGyro_Roll = 239;
    case _Switch_LeftGyro_Move = 240;
    case _Switch_LeftGyro_Pitch = 241;
    case _Switch_LeftGyro_Yaw = 242;
    case _Switch_LeftGyro_Roll = 243;
    case _Switch_LeftGrip_Lower = 244;
    case _Switch_LeftGrip_Upper = 245;
    case _Switch_RightGrip_Lower = 246;
    case _Switch_RightGrip_Upper = 247;
    case _Switch_JoyConButton_N = 248;
    case _Switch_JoyConButton_E = 249;
    case _Switch_JoyConButton_S = 250;
    case _Switch_JoyConButton_W = 251;
    case _Switch_Reserved15 = 252;
    case _Switch_Reserved16 = 253;
    case _Switch_Reserved17 = 254;
    case _Switch_Reserved18 = 255;
    case _Switch_Reserved19 = 256;
    case _Switch_Reserved20 = 257;
    case _PS5_X = 258;
    case _PS5_Circle = 259;
    case _PS5_Triangle = 260;
    case _PS5_Square = 261;
    case _PS5_LeftBumper = 262;
    case _PS5_RightBumper = 263;
    case _PS5_Option = 264;
    case _PS5_Create = 265;
    case _PS5_Mute = 266;
    case _PS5_LeftPad_Touch = 267;
    case _PS5_LeftPad_Swipe = 268;
    case _PS5_LeftPad_Click = 269;
    case _PS5_LeftPad_DPadNorth = 270;
    case _PS5_LeftPad_DPadSouth = 271;
    case _PS5_LeftPad_DPadWest = 272;
    case _PS5_LeftPad_DPadEast = 273;
    case _PS5_RightPad_Touch = 274;
    case _PS5_RightPad_Swipe = 275;
    case _PS5_RightPad_Click = 276;
    case _PS5_RightPad_DPadNorth = 277;
    case _PS5_RightPad_DPadSouth = 278;
    case _PS5_RightPad_DPadWest = 279;
    case _PS5_RightPad_DPadEast = 280;
    case _PS5_CenterPad_Touch = 281;
    case _PS5_CenterPad_Swipe = 282;
    case _PS5_CenterPad_Click = 283;
    case _PS5_CenterPad_DPadNorth = 284;
    case _PS5_CenterPad_DPadSouth = 285;
    case _PS5_CenterPad_DPadWest = 286;
    case _PS5_CenterPad_DPadEast = 287;
    case _PS5_LeftTrigger_Pull = 288;
    case _PS5_LeftTrigger_Click = 289;
    case _PS5_RightTrigger_Pull = 290;
    case _PS5_RightTrigger_Click = 291;
    case _PS5_LeftStick_Move = 292;
    case _PS5_LeftStick_Click = 293;
    case _PS5_LeftStick_DPadNorth = 294;
    case _PS5_LeftStick_DPadSouth = 295;
    case _PS5_LeftStick_DPadWest = 296;
    case _PS5_LeftStick_DPadEast = 297;
    case _PS5_RightStick_Move = 298;
    case _PS5_RightStick_Click = 299;
    case _PS5_RightStick_DPadNorth = 300;
    case _PS5_RightStick_DPadSouth = 301;
    case _PS5_RightStick_DPadWest = 302;
    case _PS5_RightStick_DPadEast = 303;
    case _PS5_DPad_North = 304;
    case _PS5_DPad_South = 305;
    case _PS5_DPad_West = 306;
    case _PS5_DPad_East = 307;
    case _PS5_Gyro_Move = 308;
    case _PS5_Gyro_Pitch = 309;
    case _PS5_Gyro_Yaw = 310;
    case _PS5_Gyro_Roll = 311;
    case _PS5_DPad_Move = 312;
    case _PS5_LeftGrip = 313;
    case _PS5_RightGrip = 314;
    case _PS5_LeftFn = 315;
    case _PS5_RightFn = 316;
    case _PS5_Reserved5 = 317;
    case _PS5_Reserved6 = 318;
    case _PS5_Reserved7 = 319;
    case _PS5_Reserved8 = 320;
    case _PS5_Reserved9 = 321;
    case _PS5_Reserved10 = 322;
    case _PS5_Reserved11 = 323;
    case _PS5_Reserved12 = 324;
    case _PS5_Reserved13 = 325;
    case _PS5_Reserved14 = 326;
    case _PS5_Reserved15 = 327;
    case _PS5_Reserved16 = 328;
    case _PS5_Reserved17 = 329;
    case _PS5_Reserved18 = 330;
    case _PS5_Reserved19 = 331;
    case _PS5_Reserved20 = 332;
    case _SteamDeck_A = 333;
    case _SteamDeck_B = 334;
    case _SteamDeck_X = 335;
    case _SteamDeck_Y = 336;
    case _SteamDeck_L1 = 337;
    case _SteamDeck_R1 = 338;
    case _SteamDeck_Menu = 339;
    case _SteamDeck_View = 340;
    case _SteamDeck_LeftPad_Touch = 341;
    case _SteamDeck_LeftPad_Swipe = 342;
    case _SteamDeck_LeftPad_Click = 343;
    case _SteamDeck_LeftPad_DPadNorth = 344;
    case _SteamDeck_LeftPad_DPadSouth = 345;
    case _SteamDeck_LeftPad_DPadWest = 346;
    case _SteamDeck_LeftPad_DPadEast = 347;
    case _SteamDeck_RightPad_Touch = 348;
    case _SteamDeck_RightPad_Swipe = 349;
    case _SteamDeck_RightPad_Click = 350;
    case _SteamDeck_RightPad_DPadNorth = 351;
    case _SteamDeck_RightPad_DPadSouth = 352;
    case _SteamDeck_RightPad_DPadWest = 353;
    case _SteamDeck_RightPad_DPadEast = 354;
    case _SteamDeck_L2_SoftPull = 355;
    case _SteamDeck_L2 = 356;
    case _SteamDeck_R2_SoftPull = 357;
    case _SteamDeck_R2 = 358;
    case _SteamDeck_LeftStick_Move = 359;
    case _SteamDeck_L3 = 360;
    case _SteamDeck_LeftStick_DPadNorth = 361;
    case _SteamDeck_LeftStick_DPadSouth = 362;
    case _SteamDeck_LeftStick_DPadWest = 363;
    case _SteamDeck_LeftStick_DPadEast = 364;
    case _SteamDeck_LeftStick_Touch = 365;
    case _SteamDeck_RightStick_Move = 366;
    case _SteamDeck_R3 = 367;
    case _SteamDeck_RightStick_DPadNorth = 368;
    case _SteamDeck_RightStick_DPadSouth = 369;
    case _SteamDeck_RightStick_DPadWest = 370;
    case _SteamDeck_RightStick_DPadEast = 371;
    case _SteamDeck_RightStick_Touch = 372;
    case _SteamDeck_L4 = 373;
    case _SteamDeck_R4 = 374;
    case _SteamDeck_L5 = 375;
    case _SteamDeck_R5 = 376;
    case _SteamDeck_DPad_Move = 377;
    case _SteamDeck_DPad_North = 378;
    case _SteamDeck_DPad_South = 379;
    case _SteamDeck_DPad_West = 380;
    case _SteamDeck_DPad_East = 381;
    case _SteamDeck_Gyro_Move = 382;
    case _SteamDeck_Gyro_Pitch = 383;
    case _SteamDeck_Gyro_Yaw = 384;
    case _SteamDeck_Gyro_Roll = 385;
    case _SteamDeck_Reserved1 = 386;
    case _SteamDeck_Reserved2 = 387;
    case _SteamDeck_Reserved3 = 388;
    case _SteamDeck_Reserved4 = 389;
    case _SteamDeck_Reserved5 = 390;
    case _SteamDeck_Reserved6 = 391;
    case _SteamDeck_Reserved7 = 392;
    case _SteamDeck_Reserved8 = 393;
    case _SteamDeck_Reserved9 = 394;
    case _SteamDeck_Reserved10 = 395;
    case _SteamDeck_Reserved11 = 396;
    case _SteamDeck_Reserved12 = 397;
    case _SteamDeck_Reserved13 = 398;
    case _SteamDeck_Reserved14 = 399;
    case _SteamDeck_Reserved15 = 400;
    case _SteamDeck_Reserved16 = 401;
    case _SteamDeck_Reserved17 = 402;
    case _SteamDeck_Reserved18 = 403;
    case _SteamDeck_Reserved19 = 404;
    case _SteamDeck_Reserved20 = 405;
    case _Horipad_M1 = 406;
    case _Horipad_M2 = 407;
    case _Horipad_L4 = 408;
    case _Horipad_R4 = 409;
    case _LenovoLegionGo_A = 410;
    case _LenovoLegionGo_B = 411;
    case _LenovoLegionGo_X = 412;
    case _LenovoLegionGo_Y = 413;
    case _LenovoLegionGo_LB = 414;
    case _LenovoLegionGo_RB = 415;
    case _LenovoLegionGo_Menu = 416;
    case _LenovoLegionGo_View = 417;
    case _LenovoLegionGo_LeftPad_Touch = 418;
    case _LenovoLegionGo_LeftPad_Swipe = 419;
    case _LenovoLegionGo_LeftPad_Click = 420;
    case _LenovoLegionGo_LeftPad_DPadNorth = 421;
    case _LenovoLegionGo_LeftPad_DPadSouth = 422;
    case _LenovoLegionGo_LeftPad_DPadWest = 423;
    case _LenovoLegionGo_LeftPad_DPadEast = 424;
    case _LenovoLegionGo_RightPad_Touch = 425;
    case _LenovoLegionGo_RightPad_Swipe = 426;
    case _LenovoLegionGo_RightPad_Click = 427;
    case _LenovoLegionGo_RightPad_DPadNorth = 428;
    case _LenovoLegionGo_RightPad_DPadSouth = 429;
    case _LenovoLegionGo_RightPad_DPadWest = 430;
    case _LenovoLegionGo_RightPad_DPadEast = 431;
    case _LenovoLegionGo_LT_SoftPull = 432;
    case _LenovoLegionGo_LT = 433;
    case _LenovoLegionGo_RT_SoftPull = 434;
    case _LenovoLegionGo_RT = 435;
    case _LenovoLegionGo_LeftStick_Move = 436;
    case _LenovoLegionGo_LS = 437;
    case _LenovoLegionGo_LeftStick_DPadNorth = 438;
    case _LenovoLegionGo_LeftStick_DPadSouth = 439;
    case _LenovoLegionGo_LeftStick_DPadWest = 440;
    case _LenovoLegionGo_LeftStick_DPadEast = 441;
    case _LenovoLegionGo_RightStick_Move = 442;
    case _LenovoLegionGo_RS = 443;
    case _LenovoLegionGo_RightStick_DPadNorth = 444;
    case _LenovoLegionGo_RightStick_DPadSouth = 445;
    case _LenovoLegionGo_RightStick_DPadWest = 446;
    case _LenovoLegionGo_RightStick_DPadEast = 447;
    case _LenovoLegionGo_Y1 = 448;
    case _LenovoLegionGo_Y2 = 449;
    case _LenovoLegionGo_DPad_Move = 450;
    case _LenovoLegionGo_DPad_North = 451;
    case _LenovoLegionGo_DPad_South = 452;
    case _LenovoLegionGo_DPad_West = 453;
    case _LenovoLegionGo_DPad_East = 454;
    case _LenovoLegionGo_Gyro_Move = 455;
    case _LenovoLegionGo_Gyro_Pitch = 456;
    case _LenovoLegionGo_Gyro_Yaw = 457;
    case _LenovoLegionGo_Gyro_Roll = 458;
    case _LenovoLegionGo_Reserved1 = 459;
    case _LenovoLegionGo_Reserved2 = 460;
    case _LenovoLegionGo_Reserved3 = 461;
    case _LenovoLegionGo_Reserved4 = 462;
    case _LenovoLegionGo_Reserved5 = 463;
    case _LenovoLegionGo_Reserved6 = 464;
    case _LenovoLegionGo_Reserved7 = 465;
    case _LenovoLegionGo_Reserved8 = 466;
    case _LenovoLegionGo_Reserved9 = 467;
    case _LenovoLegionGo_Reserved10 = 468;
    case _LenovoLegionGo_Reserved11 = 469;
    case _LenovoLegionGo_Reserved12 = 470;
    case _LenovoLegionGo_Reserved13 = 471;
    case _LenovoLegionGo_Reserved14 = 472;
    case _LenovoLegionGo_Reserved15 = 473;
    case _LenovoLegionGo_Reserved16 = 474;
    case _LenovoLegionGo_Reserved17 = 475;
    case _LenovoLegionGo_Reserved18 = 476;
    case _LenovoLegionGo_Reserved19 = 477;
    case _LenovoLegionGo_Reserved20 = 478;
    case _Generic_L4 = 479;
    case _Generic_R4 = 480;
    case _Generic_L5 = 481;
    case _Generic_R5 = 482;
    case _Generic_PL = 483;
    case _Generic_PR = 484;
    case _Generic_C = 485;
    case _Generic_Z = 486;
    case _Generic_MISC1 = 487;
    case _Generic_MISC2 = 488;
    case _Generic_MISC3 = 489;
    case _Generic_MISC4 = 490;
    case _Generic_MISC5 = 491;
    case _Generic_MISC6 = 492;
    case _Generic_MISC7 = 493;
    case _Generic_MISC8 = 494;
    case _Count = 495;
    case _MaximumPossibleValue = 32767;
}

enum EXboxOrigin: int
{
    case _A = 0;
    case _B = 1;
    case _X = 2;
    case _Y = 3;
    case _LeftBumper = 4;
    case _RightBumper = 5;
    case _Menu = 6;
    case _View = 7;
    case _LeftTrigger_Pull = 8;
    case _LeftTrigger_Click = 9;
    case _RightTrigger_Pull = 10;
    case _RightTrigger_Click = 11;
    case _LeftStick_Move = 12;
    case _LeftStick_Click = 13;
    case _LeftStick_DPadNorth = 14;
    case _LeftStick_DPadSouth = 15;
    case _LeftStick_DPadWest = 16;
    case _LeftStick_DPadEast = 17;
    case _RightStick_Move = 18;
    case _RightStick_Click = 19;
    case _RightStick_DPadNorth = 20;
    case _RightStick_DPadSouth = 21;
    case _RightStick_DPadWest = 22;
    case _RightStick_DPadEast = 23;
    case _DPad_North = 24;
    case _DPad_South = 25;
    case _DPad_West = 26;
    case _DPad_East = 27;
    case _Count = 28;
}

enum ESteamControllerPad: int
{
    case _Left = 0;
    case _Right = 1;
}

enum EControllerHapticLocation: int
{
    case _Left = 1;
    case _Right = 2;
    case _Both = 3;
}

enum EControllerHapticType: int
{
    case _Off = 0;
    case _Tick = 1;
    case _Click = 2;
}

enum ESteamInputType: int
{
    case _Unknown = 0;
    case _SteamController = 1;
    case _XBox360Controller = 2;
    case _XBoxOneController = 3;
    case _GenericGamepad = 4;
    case _PS4Controller = 5;
    case _AppleMFiController = 6;
    case _AndroidController = 7;
    case _SwitchJoyConPair = 8;
    case _SwitchJoyConSingle = 9;
    case _SwitchProController = 10;
    case _MobileTouch = 11;
    case _PS3Controller = 12;
    case _PS5Controller = 13;
    case _SteamDeckController = 14;
    case _Count = 15;
    case _MaximumPossibleValue = 255;
}

enum ESteamInputConfigurationEnableType: int
{
    case _None = 0;
    case _Playstation = 1;
    case _Xbox = 2;
    case _Generic = 4;
    case _Switch = 8;
}

enum ESteamInputLEDFlag: int
{
    case _SetColor = 0;
    case _RestoreUserDefault = 1;
}

enum ESteamInputGlyphSize: int
{
    case _Small = 0;
    case _Medium = 1;
    case _Large = 2;
    case _Count = 3;
}

enum ESteamInputGlyphStyle: int
{
    case ESteamInputGlyphStyle_Knockout = 0;
    case ESteamInputGlyphStyle_Light = 1;
    case ESteamInputGlyphStyle_Dark = 2;
    case ESteamInputGlyphStyle_NeutralColorABXY = 16;
    case ESteamInputGlyphStyle_SolidABXY = 32;
}

enum ESteamInputActionEventType: int
{
    case ESteamInputActionEventType_DigitalAction = 0;
    case ESteamInputActionEventType_AnalogAction = 1;
}

enum EControllerActionOrigin: int
{
    case _None = 0;
    case _A = 1;
    case _B = 2;
    case _X = 3;
    case _Y = 4;
    case _LeftBumper = 5;
    case _RightBumper = 6;
    case _LeftGrip = 7;
    case _RightGrip = 8;
    case _Start = 9;
    case _Back = 10;
    case _LeftPad_Touch = 11;
    case _LeftPad_Swipe = 12;
    case _LeftPad_Click = 13;
    case _LeftPad_DPadNorth = 14;
    case _LeftPad_DPadSouth = 15;
    case _LeftPad_DPadWest = 16;
    case _LeftPad_DPadEast = 17;
    case _RightPad_Touch = 18;
    case _RightPad_Swipe = 19;
    case _RightPad_Click = 20;
    case _RightPad_DPadNorth = 21;
    case _RightPad_DPadSouth = 22;
    case _RightPad_DPadWest = 23;
    case _RightPad_DPadEast = 24;
    case _LeftTrigger_Pull = 25;
    case _LeftTrigger_Click = 26;
    case _RightTrigger_Pull = 27;
    case _RightTrigger_Click = 28;
    case _LeftStick_Move = 29;
    case _LeftStick_Click = 30;
    case _LeftStick_DPadNorth = 31;
    case _LeftStick_DPadSouth = 32;
    case _LeftStick_DPadWest = 33;
    case _LeftStick_DPadEast = 34;
    case _Gyro_Move = 35;
    case _Gyro_Pitch = 36;
    case _Gyro_Yaw = 37;
    case _Gyro_Roll = 38;
    case _PS4_X = 39;
    case _PS4_Circle = 40;
    case _PS4_Triangle = 41;
    case _PS4_Square = 42;
    case _PS4_LeftBumper = 43;
    case _PS4_RightBumper = 44;
    case _PS4_Options = 45;
    case _PS4_Share = 46;
    case _PS4_LeftPad_Touch = 47;
    case _PS4_LeftPad_Swipe = 48;
    case _PS4_LeftPad_Click = 49;
    case _PS4_LeftPad_DPadNorth = 50;
    case _PS4_LeftPad_DPadSouth = 51;
    case _PS4_LeftPad_DPadWest = 52;
    case _PS4_LeftPad_DPadEast = 53;
    case _PS4_RightPad_Touch = 54;
    case _PS4_RightPad_Swipe = 55;
    case _PS4_RightPad_Click = 56;
    case _PS4_RightPad_DPadNorth = 57;
    case _PS4_RightPad_DPadSouth = 58;
    case _PS4_RightPad_DPadWest = 59;
    case _PS4_RightPad_DPadEast = 60;
    case _PS4_CenterPad_Touch = 61;
    case _PS4_CenterPad_Swipe = 62;
    case _PS4_CenterPad_Click = 63;
    case _PS4_CenterPad_DPadNorth = 64;
    case _PS4_CenterPad_DPadSouth = 65;
    case _PS4_CenterPad_DPadWest = 66;
    case _PS4_CenterPad_DPadEast = 67;
    case _PS4_LeftTrigger_Pull = 68;
    case _PS4_LeftTrigger_Click = 69;
    case _PS4_RightTrigger_Pull = 70;
    case _PS4_RightTrigger_Click = 71;
    case _PS4_LeftStick_Move = 72;
    case _PS4_LeftStick_Click = 73;
    case _PS4_LeftStick_DPadNorth = 74;
    case _PS4_LeftStick_DPadSouth = 75;
    case _PS4_LeftStick_DPadWest = 76;
    case _PS4_LeftStick_DPadEast = 77;
    case _PS4_RightStick_Move = 78;
    case _PS4_RightStick_Click = 79;
    case _PS4_RightStick_DPadNorth = 80;
    case _PS4_RightStick_DPadSouth = 81;
    case _PS4_RightStick_DPadWest = 82;
    case _PS4_RightStick_DPadEast = 83;
    case _PS4_DPad_North = 84;
    case _PS4_DPad_South = 85;
    case _PS4_DPad_West = 86;
    case _PS4_DPad_East = 87;
    case _PS4_Gyro_Move = 88;
    case _PS4_Gyro_Pitch = 89;
    case _PS4_Gyro_Yaw = 90;
    case _PS4_Gyro_Roll = 91;
    case _XBoxOne_A = 92;
    case _XBoxOne_B = 93;
    case _XBoxOne_X = 94;
    case _XBoxOne_Y = 95;
    case _XBoxOne_LeftBumper = 96;
    case _XBoxOne_RightBumper = 97;
    case _XBoxOne_Menu = 98;
    case _XBoxOne_View = 99;
    case _XBoxOne_LeftTrigger_Pull = 100;
    case _XBoxOne_LeftTrigger_Click = 101;
    case _XBoxOne_RightTrigger_Pull = 102;
    case _XBoxOne_RightTrigger_Click = 103;
    case _XBoxOne_LeftStick_Move = 104;
    case _XBoxOne_LeftStick_Click = 105;
    case _XBoxOne_LeftStick_DPadNorth = 106;
    case _XBoxOne_LeftStick_DPadSouth = 107;
    case _XBoxOne_LeftStick_DPadWest = 108;
    case _XBoxOne_LeftStick_DPadEast = 109;
    case _XBoxOne_RightStick_Move = 110;
    case _XBoxOne_RightStick_Click = 111;
    case _XBoxOne_RightStick_DPadNorth = 112;
    case _XBoxOne_RightStick_DPadSouth = 113;
    case _XBoxOne_RightStick_DPadWest = 114;
    case _XBoxOne_RightStick_DPadEast = 115;
    case _XBoxOne_DPad_North = 116;
    case _XBoxOne_DPad_South = 117;
    case _XBoxOne_DPad_West = 118;
    case _XBoxOne_DPad_East = 119;
    case _XBox360_A = 120;
    case _XBox360_B = 121;
    case _XBox360_X = 122;
    case _XBox360_Y = 123;
    case _XBox360_LeftBumper = 124;
    case _XBox360_RightBumper = 125;
    case _XBox360_Start = 126;
    case _XBox360_Back = 127;
    case _XBox360_LeftTrigger_Pull = 128;
    case _XBox360_LeftTrigger_Click = 129;
    case _XBox360_RightTrigger_Pull = 130;
    case _XBox360_RightTrigger_Click = 131;
    case _XBox360_LeftStick_Move = 132;
    case _XBox360_LeftStick_Click = 133;
    case _XBox360_LeftStick_DPadNorth = 134;
    case _XBox360_LeftStick_DPadSouth = 135;
    case _XBox360_LeftStick_DPadWest = 136;
    case _XBox360_LeftStick_DPadEast = 137;
    case _XBox360_RightStick_Move = 138;
    case _XBox360_RightStick_Click = 139;
    case _XBox360_RightStick_DPadNorth = 140;
    case _XBox360_RightStick_DPadSouth = 141;
    case _XBox360_RightStick_DPadWest = 142;
    case _XBox360_RightStick_DPadEast = 143;
    case _XBox360_DPad_North = 144;
    case _XBox360_DPad_South = 145;
    case _XBox360_DPad_West = 146;
    case _XBox360_DPad_East = 147;
    case _SteamV2_A = 148;
    case _SteamV2_B = 149;
    case _SteamV2_X = 150;
    case _SteamV2_Y = 151;
    case _SteamV2_LeftBumper = 152;
    case _SteamV2_RightBumper = 153;
    case _SteamV2_LeftGrip_Lower = 154;
    case _SteamV2_LeftGrip_Upper = 155;
    case _SteamV2_RightGrip_Lower = 156;
    case _SteamV2_RightGrip_Upper = 157;
    case _SteamV2_LeftBumper_Pressure = 158;
    case _SteamV2_RightBumper_Pressure = 159;
    case _SteamV2_LeftGrip_Pressure = 160;
    case _SteamV2_RightGrip_Pressure = 161;
    case _SteamV2_LeftGrip_Upper_Pressure = 162;
    case _SteamV2_RightGrip_Upper_Pressure = 163;
    case _SteamV2_Start = 164;
    case _SteamV2_Back = 165;
    case _SteamV2_LeftPad_Touch = 166;
    case _SteamV2_LeftPad_Swipe = 167;
    case _SteamV2_LeftPad_Click = 168;
    case _SteamV2_LeftPad_Pressure = 169;
    case _SteamV2_LeftPad_DPadNorth = 170;
    case _SteamV2_LeftPad_DPadSouth = 171;
    case _SteamV2_LeftPad_DPadWest = 172;
    case _SteamV2_LeftPad_DPadEast = 173;
    case _SteamV2_RightPad_Touch = 174;
    case _SteamV2_RightPad_Swipe = 175;
    case _SteamV2_RightPad_Click = 176;
    case _SteamV2_RightPad_Pressure = 177;
    case _SteamV2_RightPad_DPadNorth = 178;
    case _SteamV2_RightPad_DPadSouth = 179;
    case _SteamV2_RightPad_DPadWest = 180;
    case _SteamV2_RightPad_DPadEast = 181;
    case _SteamV2_LeftTrigger_Pull = 182;
    case _SteamV2_LeftTrigger_Click = 183;
    case _SteamV2_RightTrigger_Pull = 184;
    case _SteamV2_RightTrigger_Click = 185;
    case _SteamV2_LeftStick_Move = 186;
    case _SteamV2_LeftStick_Click = 187;
    case _SteamV2_LeftStick_DPadNorth = 188;
    case _SteamV2_LeftStick_DPadSouth = 189;
    case _SteamV2_LeftStick_DPadWest = 190;
    case _SteamV2_LeftStick_DPadEast = 191;
    case _SteamV2_Gyro_Move = 192;
    case _SteamV2_Gyro_Pitch = 193;
    case _SteamV2_Gyro_Yaw = 194;
    case _SteamV2_Gyro_Roll = 195;
    case _Switch_A = 196;
    case _Switch_B = 197;
    case _Switch_X = 198;
    case _Switch_Y = 199;
    case _Switch_LeftBumper = 200;
    case _Switch_RightBumper = 201;
    case _Switch_Plus = 202;
    case _Switch_Minus = 203;
    case _Switch_Capture = 204;
    case _Switch_LeftTrigger_Pull = 205;
    case _Switch_LeftTrigger_Click = 206;
    case _Switch_RightTrigger_Pull = 207;
    case _Switch_RightTrigger_Click = 208;
    case _Switch_LeftStick_Move = 209;
    case _Switch_LeftStick_Click = 210;
    case _Switch_LeftStick_DPadNorth = 211;
    case _Switch_LeftStick_DPadSouth = 212;
    case _Switch_LeftStick_DPadWest = 213;
    case _Switch_LeftStick_DPadEast = 214;
    case _Switch_RightStick_Move = 215;
    case _Switch_RightStick_Click = 216;
    case _Switch_RightStick_DPadNorth = 217;
    case _Switch_RightStick_DPadSouth = 218;
    case _Switch_RightStick_DPadWest = 219;
    case _Switch_RightStick_DPadEast = 220;
    case _Switch_DPad_North = 221;
    case _Switch_DPad_South = 222;
    case _Switch_DPad_West = 223;
    case _Switch_DPad_East = 224;
    case _Switch_ProGyro_Move = 225;
    case _Switch_ProGyro_Pitch = 226;
    case _Switch_ProGyro_Yaw = 227;
    case _Switch_ProGyro_Roll = 228;
    case _Switch_RightGyro_Move = 229;
    case _Switch_RightGyro_Pitch = 230;
    case _Switch_RightGyro_Yaw = 231;
    case _Switch_RightGyro_Roll = 232;
    case _Switch_LeftGyro_Move = 233;
    case _Switch_LeftGyro_Pitch = 234;
    case _Switch_LeftGyro_Yaw = 235;
    case _Switch_LeftGyro_Roll = 236;
    case _Switch_LeftGrip_Lower = 237;
    case _Switch_LeftGrip_Upper = 238;
    case _Switch_RightGrip_Lower = 239;
    case _Switch_RightGrip_Upper = 240;
    case _PS4_DPad_Move = 241;
    case _XBoxOne_DPad_Move = 242;
    case _XBox360_DPad_Move = 243;
    case _Switch_DPad_Move = 244;
    case _PS5_X = 245;
    case _PS5_Circle = 246;
    case _PS5_Triangle = 247;
    case _PS5_Square = 248;
    case _PS5_LeftBumper = 249;
    case _PS5_RightBumper = 250;
    case _PS5_Option = 251;
    case _PS5_Create = 252;
    case _PS5_Mute = 253;
    case _PS5_LeftPad_Touch = 254;
    case _PS5_LeftPad_Swipe = 255;
    case _PS5_LeftPad_Click = 256;
    case _PS5_LeftPad_DPadNorth = 257;
    case _PS5_LeftPad_DPadSouth = 258;
    case _PS5_LeftPad_DPadWest = 259;
    case _PS5_LeftPad_DPadEast = 260;
    case _PS5_RightPad_Touch = 261;
    case _PS5_RightPad_Swipe = 262;
    case _PS5_RightPad_Click = 263;
    case _PS5_RightPad_DPadNorth = 264;
    case _PS5_RightPad_DPadSouth = 265;
    case _PS5_RightPad_DPadWest = 266;
    case _PS5_RightPad_DPadEast = 267;
    case _PS5_CenterPad_Touch = 268;
    case _PS5_CenterPad_Swipe = 269;
    case _PS5_CenterPad_Click = 270;
    case _PS5_CenterPad_DPadNorth = 271;
    case _PS5_CenterPad_DPadSouth = 272;
    case _PS5_CenterPad_DPadWest = 273;
    case _PS5_CenterPad_DPadEast = 274;
    case _PS5_LeftTrigger_Pull = 275;
    case _PS5_LeftTrigger_Click = 276;
    case _PS5_RightTrigger_Pull = 277;
    case _PS5_RightTrigger_Click = 278;
    case _PS5_LeftStick_Move = 279;
    case _PS5_LeftStick_Click = 280;
    case _PS5_LeftStick_DPadNorth = 281;
    case _PS5_LeftStick_DPadSouth = 282;
    case _PS5_LeftStick_DPadWest = 283;
    case _PS5_LeftStick_DPadEast = 284;
    case _PS5_RightStick_Move = 285;
    case _PS5_RightStick_Click = 286;
    case _PS5_RightStick_DPadNorth = 287;
    case _PS5_RightStick_DPadSouth = 288;
    case _PS5_RightStick_DPadWest = 289;
    case _PS5_RightStick_DPadEast = 290;
    case _PS5_DPad_Move = 291;
    case _PS5_DPad_North = 292;
    case _PS5_DPad_South = 293;
    case _PS5_DPad_West = 294;
    case _PS5_DPad_East = 295;
    case _PS5_Gyro_Move = 296;
    case _PS5_Gyro_Pitch = 297;
    case _PS5_Gyro_Yaw = 298;
    case _PS5_Gyro_Roll = 299;
    case _XBoxOne_LeftGrip_Lower = 300;
    case _XBoxOne_LeftGrip_Upper = 301;
    case _XBoxOne_RightGrip_Lower = 302;
    case _XBoxOne_RightGrip_Upper = 303;
    case _XBoxOne_Share = 304;
    case _SteamDeck_A = 305;
    case _SteamDeck_B = 306;
    case _SteamDeck_X = 307;
    case _SteamDeck_Y = 308;
    case _SteamDeck_L1 = 309;
    case _SteamDeck_R1 = 310;
    case _SteamDeck_Menu = 311;
    case _SteamDeck_View = 312;
    case _SteamDeck_LeftPad_Touch = 313;
    case _SteamDeck_LeftPad_Swipe = 314;
    case _SteamDeck_LeftPad_Click = 315;
    case _SteamDeck_LeftPad_DPadNorth = 316;
    case _SteamDeck_LeftPad_DPadSouth = 317;
    case _SteamDeck_LeftPad_DPadWest = 318;
    case _SteamDeck_LeftPad_DPadEast = 319;
    case _SteamDeck_RightPad_Touch = 320;
    case _SteamDeck_RightPad_Swipe = 321;
    case _SteamDeck_RightPad_Click = 322;
    case _SteamDeck_RightPad_DPadNorth = 323;
    case _SteamDeck_RightPad_DPadSouth = 324;
    case _SteamDeck_RightPad_DPadWest = 325;
    case _SteamDeck_RightPad_DPadEast = 326;
    case _SteamDeck_L2_SoftPull = 327;
    case _SteamDeck_L2 = 328;
    case _SteamDeck_R2_SoftPull = 329;
    case _SteamDeck_R2 = 330;
    case _SteamDeck_LeftStick_Move = 331;
    case _SteamDeck_L3 = 332;
    case _SteamDeck_LeftStick_DPadNorth = 333;
    case _SteamDeck_LeftStick_DPadSouth = 334;
    case _SteamDeck_LeftStick_DPadWest = 335;
    case _SteamDeck_LeftStick_DPadEast = 336;
    case _SteamDeck_LeftStick_Touch = 337;
    case _SteamDeck_RightStick_Move = 338;
    case _SteamDeck_R3 = 339;
    case _SteamDeck_RightStick_DPadNorth = 340;
    case _SteamDeck_RightStick_DPadSouth = 341;
    case _SteamDeck_RightStick_DPadWest = 342;
    case _SteamDeck_RightStick_DPadEast = 343;
    case _SteamDeck_RightStick_Touch = 344;
    case _SteamDeck_L4 = 345;
    case _SteamDeck_R4 = 346;
    case _SteamDeck_L5 = 347;
    case _SteamDeck_R5 = 348;
    case _SteamDeck_DPad_Move = 349;
    case _SteamDeck_DPad_North = 350;
    case _SteamDeck_DPad_South = 351;
    case _SteamDeck_DPad_West = 352;
    case _SteamDeck_DPad_East = 353;
    case _SteamDeck_Gyro_Move = 354;
    case _SteamDeck_Gyro_Pitch = 355;
    case _SteamDeck_Gyro_Yaw = 356;
    case _SteamDeck_Gyro_Roll = 357;
    case _SteamDeck_Reserved1 = 358;
    case _SteamDeck_Reserved2 = 359;
    case _SteamDeck_Reserved3 = 360;
    case _SteamDeck_Reserved4 = 361;
    case _SteamDeck_Reserved5 = 362;
    case _SteamDeck_Reserved6 = 363;
    case _SteamDeck_Reserved7 = 364;
    case _SteamDeck_Reserved8 = 365;
    case _SteamDeck_Reserved9 = 366;
    case _SteamDeck_Reserved10 = 367;
    case _SteamDeck_Reserved11 = 368;
    case _SteamDeck_Reserved12 = 369;
    case _SteamDeck_Reserved13 = 370;
    case _SteamDeck_Reserved14 = 371;
    case _SteamDeck_Reserved15 = 372;
    case _SteamDeck_Reserved16 = 373;
    case _SteamDeck_Reserved17 = 374;
    case _SteamDeck_Reserved18 = 375;
    case _SteamDeck_Reserved19 = 376;
    case _SteamDeck_Reserved20 = 377;
    case _Switch_JoyConButton_N = 378;
    case _Switch_JoyConButton_E = 379;
    case _Switch_JoyConButton_S = 380;
    case _Switch_JoyConButton_W = 381;
    case _PS5_LeftGrip = 382;
    case _PS5_RightGrip = 383;
    case _PS5_LeftFn = 384;
    case _PS5_RightFn = 385;
    case _Horipad_M1 = 386;
    case _Horipad_M2 = 387;
    case _Horipad_L4 = 388;
    case _Horipad_R4 = 389;
    case _LenovoLegionGo_A = 390;
    case _LenovoLegionGo_B = 391;
    case _LenovoLegionGo_X = 392;
    case _LenovoLegionGo_Y = 393;
    case _LenovoLegionGo_LB = 394;
    case _LenovoLegionGo_RB = 395;
    case _LenovoLegionGo_Menu = 396;
    case _LenovoLegionGo_View = 397;
    case _LenovoLegionGo_LeftPad_Touch = 398;
    case _LenovoLegionGo_LeftPad_Swipe = 399;
    case _LenovoLegionGo_LeftPad_Click = 400;
    case _LenovoLegionGo_LeftPad_DPadNorth = 401;
    case _LenovoLegionGo_LeftPad_DPadSouth = 402;
    case _LenovoLegionGo_LeftPad_DPadWest = 403;
    case _LenovoLegionGo_LeftPad_DPadEast = 404;
    case _LenovoLegionGo_RightPad_Touch = 405;
    case _LenovoLegionGo_RightPad_Swipe = 406;
    case _LenovoLegionGo_RightPad_Click = 407;
    case _LenovoLegionGo_RightPad_DPadNorth = 408;
    case _LenovoLegionGo_RightPad_DPadSouth = 409;
    case _LenovoLegionGo_RightPad_DPadWest = 410;
    case _LenovoLegionGo_RightPad_DPadEast = 411;
    case _LenovoLegionGo_LT_SoftPull = 412;
    case _LenovoLegionGo_LT = 413;
    case _LenovoLegionGo_RT_SoftPull = 414;
    case _LenovoLegionGo_RT = 415;
    case _LenovoLegionGo_LeftStick_Move = 416;
    case _LenovoLegionGo_LS = 417;
    case _LenovoLegionGo_LeftStick_DPadNorth = 418;
    case _LenovoLegionGo_LeftStick_DPadSouth = 419;
    case _LenovoLegionGo_LeftStick_DPadWest = 420;
    case _LenovoLegionGo_LeftStick_DPadEast = 421;
    case _LenovoLegionGo_RightStick_Move = 422;
    case _LenovoLegionGo_RS = 423;
    case _LenovoLegionGo_RightStick_DPadNorth = 424;
    case _LenovoLegionGo_RightStick_DPadSouth = 425;
    case _LenovoLegionGo_RightStick_DPadWest = 426;
    case _LenovoLegionGo_RightStick_DPadEast = 427;
    case _LenovoLegionGo_Y1 = 428;
    case _LenovoLegionGo_Y2 = 429;
    case _LenovoLegionGo_DPad_Move = 430;
    case _LenovoLegionGo_DPad_North = 431;
    case _LenovoLegionGo_DPad_South = 432;
    case _LenovoLegionGo_DPad_West = 433;
    case _LenovoLegionGo_DPad_East = 434;
    case _LenovoLegionGo_Gyro_Move = 435;
    case _LenovoLegionGo_Gyro_Pitch = 436;
    case _LenovoLegionGo_Gyro_Yaw = 437;
    case _LenovoLegionGo_Gyro_Roll = 438;
    case _LenovoLegionGo_Reserved1 = 439;
    case _LenovoLegionGo_Reserved2 = 440;
    case _LenovoLegionGo_Reserved3 = 441;
    case _LenovoLegionGo_Reserved4 = 442;
    case _LenovoLegionGo_Reserved5 = 443;
    case _LenovoLegionGo_Reserved6 = 444;
    case _LenovoLegionGo_Reserved7 = 445;
    case _LenovoLegionGo_Reserved8 = 446;
    case _LenovoLegionGo_Reserved9 = 447;
    case _LenovoLegionGo_Reserved10 = 448;
    case _LenovoLegionGo_Reserved11 = 449;
    case _LenovoLegionGo_Reserved12 = 450;
    case _LenovoLegionGo_Reserved13 = 451;
    case _LenovoLegionGo_Reserved14 = 452;
    case _LenovoLegionGo_Reserved15 = 453;
    case _LenovoLegionGo_Reserved16 = 454;
    case _LenovoLegionGo_Reserved17 = 455;
    case _LenovoLegionGo_Reserved18 = 456;
    case _LenovoLegionGo_Reserved19 = 457;
    case _LenovoLegionGo_Reserved20 = 458;
    case _Generic_L4 = 459;
    case _Generic_R4 = 460;
    case _Generic_L5 = 461;
    case _Generic_R5 = 462;
    case _Generic_PL = 463;
    case _Generic_PR = 464;
    case _Generic_C = 465;
    case _Generic_Z = 466;
    case _Generic_MISC1 = 467;
    case _Generic_MISC2 = 468;
    case _Generic_MISC3 = 469;
    case _Generic_MISC4 = 470;
    case _Generic_MISC5 = 471;
    case _Generic_MISC6 = 472;
    case _Generic_MISC7 = 473;
    case _Generic_MISC8 = 474;
    case _Count = 475;
    case _MaximumPossibleValue = 32767;
}

enum ESteamControllerLEDFlag: int
{
    case _SetColor = 0;
    case _RestoreUserDefault = 1;
}

enum EUGCMatchingUGCType: int
{
    case _Items = 0;
    case _Items_Mtx = 1;
    case _Items_ReadyToUse = 2;
    case _Collections = 3;
    case _Artwork = 4;
    case _Videos = 5;
    case _Screenshots = 6;
    case _AllGuides = 7;
    case _WebGuides = 8;
    case _IntegratedGuides = 9;
    case _UsableInGame = 10;
    case _ControllerBindings = 11;
    case _GameManagedItems = 12;
    case _All = -1;
}

enum EUserUGCList: int
{
    case _Published = 0;
    case _VotedOn = 1;
    case _VotedUp = 2;
    case _VotedDown = 3;
    case _WillVoteLater = 4;
    case _Favorited = 5;
    case _Subscribed = 6;
    case _UsedOrPlayed = 7;
    case _Followed = 8;
}

enum EUserUGCListSortOrder: int
{
    case _CreationOrderDesc = 0;
    case _CreationOrderAsc = 1;
    case _TitleAsc = 2;
    case _LastUpdatedDesc = 3;
    case _SubscriptionDateDesc = 4;
    case _VoteScoreDesc = 5;
    case _ForModeration = 6;
}

enum EUGCQuery: int
{
    case _RankedByVote = 0;
    case _RankedByPublicationDate = 1;
    case _AcceptedForGameRankedByAcceptanceDate = 2;
    case _RankedByTrend = 3;
    case _FavoritedByFriendsRankedByPublicationDate = 4;
    case _CreatedByFriendsRankedByPublicationDate = 5;
    case _RankedByNumTimesReported = 6;
    case _CreatedByFollowedUsersRankedByPublicationDate = 7;
    case _NotYetRated = 8;
    case _RankedByTotalVotesAsc = 9;
    case _RankedByVotesUp = 10;
    case _RankedByTextSearch = 11;
    case _RankedByTotalUniqueSubscriptions = 12;
    case _RankedByPlaytimeTrend = 13;
    case _RankedByTotalPlaytime = 14;
    case _RankedByAveragePlaytimeTrend = 15;
    case _RankedByLifetimeAveragePlaytime = 16;
    case _RankedByPlaytimeSessionsTrend = 17;
    case _RankedByLifetimePlaytimeSessions = 18;
    case _RankedByLastUpdatedDate = 19;
}

enum EItemUpdateStatus: int
{
    case Invalid = 0;
    case PreparingConfig = 1;
    case PreparingContent = 2;
    case UploadingContent = 3;
    case UploadingPreviewFile = 4;
    case CommittingChanges = 5;
}

enum EItemState: int
{
    case None = 0;
    case Subscribed = 1;
    case LegacyItem = 2;
    case Installed = 4;
    case NeedsUpdate = 8;
    case Downloading = 16;
    case DownloadPending = 32;
    case DisabledLocally = 64;
}

enum EItemStatistic: int
{
    case _NumSubscriptions = 0;
    case _NumFavorites = 1;
    case _NumFollowers = 2;
    case _NumUniqueSubscriptions = 3;
    case _NumUniqueFavorites = 4;
    case _NumUniqueFollowers = 5;
    case _NumUniqueWebsiteViews = 6;
    case _ReportScore = 7;
    case _NumSecondsPlayed = 8;
    case _NumPlaytimeSessions = 9;
    case _NumComments = 10;
    case _NumSecondsPlayedDuringTimePeriod = 11;
    case _NumPlaytimeSessionsDuringTimePeriod = 12;
}

enum EItemPreviewType: int
{
    case _Image = 0;
    case _YouTubeVideo = 1;
    case _Sketchfab = 2;
    case _EnvironmentMap_HorizontalCross = 3;
    case _EnvironmentMap_LatLong = 4;
    case _Clip = 5;
    case _ReservedMax = 255;
}

enum EUGCContentDescriptorID: int
{
    case EUGCContentDescriptor_NudityOrSexualContent = 1;
    case EUGCContentDescriptor_FrequentViolenceOrGore = 2;
    case EUGCContentDescriptor_AdultOnlySexualContent = 3;
    case EUGCContentDescriptor_GratuitousSexualContent = 4;
    case EUGCContentDescriptor_AnyMatureContent = 5;
}

enum ESteamItemFlags: int
{
    case ESteamItemNoTrade = 1;
    case ESteamItemRemoved = 256;
    case ESteamItemConsumed = 512;
}

enum ETimelineGameMode: int
{
    case _Invalid = 0;
    case _Playing = 1;
    case _Staging = 2;
    case _Menus = 3;
    case _LoadingScreen = 4;
    case _Max = 5;
}

enum ETimelineEventClipPriority: int
{
    case _Invalid = 0;
    case _None = 1;
    case _Standard = 2;
    case _Featured = 3;
}

enum EParentalFeature: int
{
    case EFeatureInvalid = 0;
    case EFeatureStore = 1;
    case EFeatureCommunity = 2;
    case EFeatureProfile = 3;
    case EFeatureFriends = 4;
    case EFeatureNews = 5;
    case EFeatureTrading = 6;
    case EFeatureSettings = 7;
    case EFeatureConsole = 8;
    case EFeatureBrowser = 9;
    case EFeatureParentalSetup = 10;
    case EFeatureLibrary = 11;
    case EFeatureTest = 12;
    case EFeatureSiteLicense = 13;
    case EFeatureKioskMode_Deprecated = 14;
    case EFeatureBlockAlways = 15;
    case EFeatureDesktop = 16;
    case EFeatureMax = 17;
}

enum ESteamDeviceFormFactor: int
{
    case Unknown = 0;
    case Phone = 1;
    case Tablet = 2;
    case Computer = 3;
    case TV = 4;
    case VRHeadset = 5;
}

enum ERemotePlayInputType: int
{
    case ERemotePlayInputUnknown = 0;
    case ERemotePlayInputMouseMotion = 1;
    case ERemotePlayInputMouseButtonDown = 2;
    case ERemotePlayInputMouseButtonUp = 3;
    case ERemotePlayInputMouseWheel = 4;
    case ERemotePlayInputKeyDown = 5;
    case ERemotePlayInputKeyUp = 6;
}

enum ERemotePlayMouseButton: int
{
    case Left = 1;
    case Right = 2;
    case Middle = 16;
    case X1 = 32;
    case X2 = 64;
}

enum ERemotePlayMouseWheelDirection: int
{
    case ERemotePlayMouseWheelUp = 1;
    case ERemotePlayMouseWheelDown = 2;
    case ERemotePlayMouseWheelLeft = 3;
    case ERemotePlayMouseWheelRight = 4;
}

enum ERemotePlayScancode: int
{
    case Unknown = 0;
    case A = 4;
    case B = 5;
    case C = 6;
    case D = 7;
    case E = 8;
    case F = 9;
    case G = 10;
    case H = 11;
    case I = 12;
    case J = 13;
    case K = 14;
    case L = 15;
    case M = 16;
    case N = 17;
    case O = 18;
    case P = 19;
    case Q = 20;
    case R = 21;
    case S = 22;
    case T = 23;
    case U = 24;
    case V = 25;
    case W = 26;
    case X = 27;
    case Y = 28;
    case Z = 29;
    case _1 = 30;
    case _2 = 31;
    case _3 = 32;
    case _4 = 33;
    case _5 = 34;
    case _6 = 35;
    case _7 = 36;
    case _8 = 37;
    case _9 = 38;
    case _0 = 39;
    case Return = 40;
    case Escape = 41;
    case Backspace = 42;
    case Tab = 43;
    case Space = 44;
    case Minus = 45;
    case Equals = 46;
    case LeftBracket = 47;
    case RightBracket = 48;
    case Backslash = 49;
    case Semicolon = 51;
    case Apostrophe = 52;
    case Grave = 53;
    case Comma = 54;
    case Period = 55;
    case Slash = 56;
    case CapsLock = 57;
    case F1 = 58;
    case F2 = 59;
    case F3 = 60;
    case F4 = 61;
    case F5 = 62;
    case F6 = 63;
    case F7 = 64;
    case F8 = 65;
    case F9 = 66;
    case F10 = 67;
    case F11 = 68;
    case F12 = 69;
    case Insert = 73;
    case Home = 74;
    case PageUp = 75;
    case Delete = 76;
    case End = 77;
    case PageDown = 78;
    case Right = 79;
    case Left = 80;
    case Down = 81;
    case Up = 82;
    case KeypadDivide = 84;
    case KeypadMultiply = 85;
    case KeypadMinus = 86;
    case KeypadPlus = 87;
    case KeypadEnter = 88;
    case Keypad1 = 89;
    case Keypad2 = 90;
    case Keypad3 = 91;
    case Keypad4 = 92;
    case Keypad5 = 93;
    case Keypad6 = 94;
    case Keypad7 = 95;
    case Keypad8 = 96;
    case Keypad9 = 97;
    case Keypad0 = 98;
    case KeypadPeriod = 99;
    case LeftControl = 224;
    case LeftShift = 225;
    case LeftAlt = 226;
    case LeftGUI = 227;
    case RightControl = 228;
    case RightShift = 229;
    case RightALT = 230;
    case RightGUI = 231;
}

enum ERemotePlayKeyModifier: int
{
    case None = 0;
    case LeftShift = 1;
    case RightShift = 2;
    case LeftControl = 64;
    case RightControl = 128;
    case LeftAlt = 256;
    case RightAlt = 512;
    case LeftGUI = 1024;
    case RightGUI = 2048;
    case NumLock = 4096;
    case CapsLock = 8192;
    case Mask = 65535;
}

enum ESteamNetworkingAvailability: int
{
    case _CannotTry = -102;
    case _Failed = -101;
    case _Previously = -100;
    case _Retrying = -10;
    case _NeverTried = 1;
    case _Waiting = 2;
    case _Attempting = 3;
    case _Current = 100;
    case _Unknown = 0;
    case __Force32bit = 2147483647;
}

enum ESteamNetworkingIdentityType: int
{
    case _Invalid = 0;
    case _SteamID = 16;
    case _XboxPairwiseID = 17;
    case _SonyPSN = 18;
    case _IPAddress = 1;
    case _GenericString = 2;
    case _GenericBytes = 3;
    case _UnknownType = 4;
    case __Force32bit = 2147483647;
}

enum ESteamNetworkingFakeIPType: int
{
    case _Invalid = 0;
    case _NotFake = 1;
    case _GlobalIPv4 = 2;
    case _LocalIPv4 = 3;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingConnectionState: int
{
    case _None = 0;
    case _Connecting = 1;
    case _FindingRoute = 2;
    case _Connected = 3;
    case _ClosedByPeer = 4;
    case _ProblemDetectedLocally = 5;
    case _FinWait = -1;
    case _Linger = -2;
    case _Dead = -3;
    case __Force32Bit = 2147483647;
}

enum ESteamNetConnectionEnd: int
{
    case _Invalid = 0;
    case _App_Min = 1000;

    const _App_Generic = self::_App_Min;
    case _App_Max = 1999;
    case _AppException_Min = 2000;

    const _AppException_Generic = self::_AppException_Min;
    case _AppException_Max = 2999;
    case _Local_Min = 3000;
    case _Local_OfflineMode = 3001;
    case _Local_ManyRelayConnectivity = 3002;
    case _Local_HostedServerPrimaryRelay = 3003;
    case _Local_NetworkConfig = 3004;
    case _Local_Rights = 3005;
    case _Local_P2P_ICE_NoPublicAddresses = 3006;
    case _Local_Max = 3999;
    case _Remote_Min = 4000;
    case _Remote_Timeout = 4001;
    case _Remote_BadCrypt = 4002;
    case _Remote_BadCert = 4003;
    case _Remote_BadProtocolVersion = 4006;
    case _Remote_P2P_ICE_NoPublicAddresses = 4007;
    case _Remote_Max = 4999;
    case _Misc_Min = 5000;
    case _Misc_Generic = 5001;
    case _Misc_InternalError = 5002;
    case _Misc_Timeout = 5003;
    case _Misc_SteamConnectivity = 5005;
    case _Misc_NoRelaySessionsToClient = 5006;
    case _Misc_P2P_Rendezvous = 5008;
    case _Misc_P2P_NAT_Firewall = 5009;
    case _Misc_PeerSentNoConnection = 5010;
    case _Misc_Max = 5999;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingConfigScope: int
{
    case ESteamNetworkingConfig_Global = 1;
    case ESteamNetworkingConfig_SocketsInterface = 2;
    case ESteamNetworkingConfig_ListenSocket = 3;
    case ESteamNetworkingConfig_Connection = 4;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingConfigDataType: int
{
    case ESteamNetworkingConfig_Int32 = 1;
    case ESteamNetworkingConfig_Int64 = 2;
    case ESteamNetworkingConfig_Float = 3;
    case ESteamNetworkingConfig_String = 4;
    case ESteamNetworkingConfig_Ptr = 5;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingConfigValue: int
{
    case ESteamNetworkingConfig_Invalid = 0;
    case ESteamNetworkingConfig_TimeoutInitial = 24;
    case ESteamNetworkingConfig_TimeoutConnected = 25;
    case ESteamNetworkingConfig_SendBufferSize = 9;
    case ESteamNetworkingConfig_RecvBufferSize = 47;
    case ESteamNetworkingConfig_RecvBufferMessages = 48;
    case ESteamNetworkingConfig_RecvMaxMessageSize = 49;
    case ESteamNetworkingConfig_RecvMaxSegmentsPerPacket = 50;
    case ESteamNetworkingConfig_ConnectionUserData = 40;
    case ESteamNetworkingConfig_SendRateMin = 10;
    case ESteamNetworkingConfig_SendRateMax = 11;
    case ESteamNetworkingConfig_NagleTime = 12;
    case ESteamNetworkingConfig_IP_AllowWithoutAuth = 23;
    case ESteamNetworkingConfig_IPLocalHost_AllowWithoutAuth = 52;
    case ESteamNetworkingConfig_MTU_PacketSize = 32;
    case ESteamNetworkingConfig_MTU_DataSize = 33;
    case ESteamNetworkingConfig_Unencrypted = 34;
    case ESteamNetworkingConfig_SymmetricConnect = 37;
    case ESteamNetworkingConfig_LocalVirtualPort = 38;
    case ESteamNetworkingConfig_DualWifi_Enable = 39;
    case ESteamNetworkingConfig_EnableDiagnosticsUI = 46;
    case ESteamNetworkingConfig_SendTimeSincePreviousPacket = 59;
    case ESteamNetworkingConfig_FakePacketLoss_Send = 2;
    case ESteamNetworkingConfig_FakePacketLoss_Recv = 3;
    case ESteamNetworkingConfig_FakePacketLag_Send = 4;
    case ESteamNetworkingConfig_FakePacketLag_Recv = 5;
    case ESteamNetworkingConfig_FakePacketJitter_Send_Avg = 53;
    case ESteamNetworkingConfig_FakePacketJitter_Send_Max = 54;
    case ESteamNetworkingConfig_FakePacketJitter_Send_Pct = 55;
    case ESteamNetworkingConfig_FakePacketJitter_Recv_Avg = 56;
    case ESteamNetworkingConfig_FakePacketJitter_Recv_Max = 57;
    case ESteamNetworkingConfig_FakePacketJitter_Recv_Pct = 58;
    case ESteamNetworkingConfig_FakePacketReorder_Send = 6;
    case ESteamNetworkingConfig_FakePacketReorder_Recv = 7;
    case ESteamNetworkingConfig_FakePacketReorder_Time = 8;
    case ESteamNetworkingConfig_FakePacketDup_Send = 26;
    case ESteamNetworkingConfig_FakePacketDup_Recv = 27;
    case ESteamNetworkingConfig_FakePacketDup_TimeMax = 28;
    case ESteamNetworkingConfig_PacketTraceMaxBytes = 41;
    case ESteamNetworkingConfig_FakeRateLimit_Send_Rate = 42;
    case ESteamNetworkingConfig_FakeRateLimit_Send_Burst = 43;
    case ESteamNetworkingConfig_FakeRateLimit_Recv_Rate = 44;
    case ESteamNetworkingConfig_FakeRateLimit_Recv_Burst = 45;
    case ESteamNetworkingConfig_OutOfOrderCorrectionWindowMicroseconds = 51;
    case ESteamNetworkingConfig_Callback_ConnectionStatusChanged = 201;
    case ESteamNetworkingConfig_Callback_AuthStatusChanged = 202;
    case ESteamNetworkingConfig_Callback_RelayNetworkStatusChanged = 203;
    case ESteamNetworkingConfig_Callback_MessagesSessionRequest = 204;
    case ESteamNetworkingConfig_Callback_MessagesSessionFailed = 205;
    case ESteamNetworkingConfig_Callback_CreateConnectionSignaling = 206;
    case ESteamNetworkingConfig_Callback_FakeIPResult = 207;
    case ESteamNetworkingConfig_P2P_STUN_ServerList = 103;
    case ESteamNetworkingConfig_P2P_Transport_ICE_Enable = 104;
    case ESteamNetworkingConfig_P2P_Transport_ICE_Penalty = 105;
    case ESteamNetworkingConfig_P2P_Transport_SDR_Penalty = 106;
    case ESteamNetworkingConfig_P2P_TURN_ServerList = 107;
    case ESteamNetworkingConfig_P2P_TURN_UserList = 108;
    case ESteamNetworkingConfig_P2P_TURN_PassList = 109;
    case ESteamNetworkingConfig_P2P_Transport_ICE_Implementation = 110;
    case ESteamNetworkingConfig_SDRClient_ConsecutitivePingTimeoutsFailInitial = 19;
    case ESteamNetworkingConfig_SDRClient_ConsecutitivePingTimeoutsFail = 20;
    case ESteamNetworkingConfig_SDRClient_MinPingsBeforePingAccurate = 21;
    case ESteamNetworkingConfig_SDRClient_SingleSocket = 22;
    case ESteamNetworkingConfig_SDRClient_ForceRelayCluster = 29;
    case ESteamNetworkingConfig_SDRClient_DevTicket = 30;
    case ESteamNetworkingConfig_SDRClient_ForceProxyAddr = 31;
    case ESteamNetworkingConfig_SDRClient_FakeClusterPing = 36;
    case ESteamNetworkingConfig_SDRClient_LimitPingProbesToNearestN = 60;
    case ESteamNetworkingConfig_LogLevel_AckRTT = 13;
    case ESteamNetworkingConfig_LogLevel_PacketDecode = 14;
    case ESteamNetworkingConfig_LogLevel_Message = 15;
    case ESteamNetworkingConfig_LogLevel_PacketGaps = 16;
    case ESteamNetworkingConfig_LogLevel_P2PRendezvous = 17;
    case ESteamNetworkingConfig_LogLevel_SDRRelayPings = 18;
    case ESteamNetworkingConfig_ECN = 999;
    case ESteamNetworkingConfig_SDRClient_EnableTOSProbes = 998;
    case ESteamNetworkingConfig_DELETED_EnumerateDevVars = 35;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingGetConfigValueResult: int
{
    case ESteamNetworkingGetConfigValue_BadValue = -1;
    case ESteamNetworkingGetConfigValue_BadScopeObj = -2;
    case ESteamNetworkingGetConfigValue_BufferTooSmall = -3;
    case ESteamNetworkingGetConfigValue_OK = 1;
    case ESteamNetworkingGetConfigValue_OKInherited = 2;
    case __Force32Bit = 2147483647;
}

enum ESteamNetworkingSocketsDebugOutputType: int
{
    case _None = 0;
    case _Bug = 1;
    case _Error = 2;
    case _Important = 3;
    case _Warning = 4;
    case _Msg = 5;
    case _Verbose = 6;
    case _Debug = 7;
    case _Everything = 8;
    case __Force32Bit = 2147483647;
}

enum ESteamAPIInitResult: int
{
    case _OK = 0;
    case _FailedGeneric = 1;
    case _NoSteamClient = 2;
    case _VersionMismatch = 3;
}

enum EServerMode: int
{
    case eServerModeInvalid = 0;
    case eServerModeNoAuthentication = 1;
    case eServerModeAuthentication = 2;
    case eServerModeAuthenticationAndSecure = 3;
}

final class SteamConsts
{
    const k_uAppIdInvalid = 0x0;

    const k_uDepotIdInvalid = 0x0;

    const k_uAPICallInvalid = 0x0;

    const k_uAccountIdInvalid = 0;

    const k_ulPartyBeaconIdInvalid = 0;

    const k_HAuthTicketInvalid = 0;

    const k_unSteamAccountIDMask = 0xFFFFFFF;

    const k_unSteamAccountInstanceMask = 0x000FFFF;

    const k_unSteamUserDefaultInstance = 1;

    const k_cchGameExtraInfoMax = 64;

    const k_cchMaxSteamErrMsg = 1024;

    const k_cchMaxFriendsGroupName = 64;

    const k_cFriendsGroupLimit = 100;

    const k_FriendsGroupID_Invalid = -1;

    const k_cEnumerateFollowersMax = 50;

    const k_usFriendGameInfoQueryPort_NotInitialized = 0xFFF;

    const k_usFriendGameInfoQueryPort_Error = 0xFFFE;

    const k_cubChatMetadataMax = 8192;

    const k_cbMaxGameServerGameDir = 32;

    const k_cbMaxGameServerMapName = 32;

    const k_cbMaxGameServerGameDescription = 64;

    const k_cbMaxGameServerName = 64;

    const k_cbMaxGameServerTags = 128;

    const k_cbMaxGameServerGameData = 2048;

    const HSERVERQUERY_INVALID = 0xFFFFFFF;

    const k_unFavoriteFlagNone = 0x00;

    const k_unFavoriteFlagFavorite = 0x01;

    const k_unFavoriteFlagHistory = 0x02;

    const k_unMaxCloudFileChunkSize = 100 * 1024 * 1024;

    const k_PublishedFileIdInvalid = 0;

    const k_UGCHandleInvalid = ~0;

    const k_PublishedFileUpdateHandleInvalid = ~0;

    const k_UGCFileStreamHandleInvalid = ~0;

    const k_cchPublishedDocumentTitleMax = 128 + 1;

    const k_cchPublishedDocumentDescriptionMax = 8000;

    const k_cchPublishedDocumentChangeDescriptionMax = 8000;

    const k_unEnumeratePublishedFilesMaxResults = 50;

    const k_cchTagListMax = 1024 + 1;

    const k_cchFilenameMax = 260;

    const k_cchPublishedFileURLMax = 256;

    const k_cubAppProofOfPurchaseKeyMax = 240;

    const k_nScreenshotMaxTaggedUsers = 32;

    const k_nScreenshotMaxTaggedPublishedFiles = 32;

    const k_cubUFSTagTypeMax = 255;

    const k_cubUFSTagValueMax = 255;

    const k_ScreenshotThumbWidth = 200;

    const k_UGCQueryHandleInvalid = ~0;

    const k_UGCUpdateHandleInvalid = ~0;

    const kNumUGCResultsPerPage = 50;

    const k_cchDeveloperMetadataMax = 5000;

    const INVALID_HTMLBROWSER = 0;

    const k_SteamItemInstanceIDInvalid = ~0;

    const k_SteamInventoryResultInvalid = -1;

    const k_SteamInventoryUpdateHandleInvalid = ~0;

    const k_unMaxTimelinePriority = 1000;

    const k_unTimelinePriority_KeepCurrentValue = 1000000;

    const k_flMaxTimelineEventDuration = 600.;

    const k_cchMaxPhaseIDLength = 64;

    const k_HSteamNetConnection_Invalid = 0;

    const k_HSteamListenSocket_Invalid = 0;

    const k_HSteamNetPollGroup_Invalid = 0;

    const k_cchMaxSteamNetworkingErrMsg = 1024;

    const k_cchSteamNetworkingMaxConnectionCloseReason = 128;

    const k_cchSteamNetworkingMaxConnectionDescription = 128;

    const k_cchSteamNetworkingMaxConnectionAppName = 32;

    const k_nSteamNetworkConnectionInfoFlags_Unauthenticated = 1;

    const k_nSteamNetworkConnectionInfoFlags_Unencrypted = 2;

    const k_nSteamNetworkConnectionInfoFlags_LoopbackBuffers = 4;

    const k_nSteamNetworkConnectionInfoFlags_Fast = 8;

    const k_nSteamNetworkConnectionInfoFlags_Relayed = 16;

    const k_nSteamNetworkConnectionInfoFlags_DualWifi = 32;

    const k_cbMaxSteamNetworkingSocketsMessageSizeSend = 512 * 1024;

    const k_nSteamNetworkingSend_Unreliable = 0;

    const k_nSteamNetworkingSend_NoNagle = 1;

    const k_nSteamNetworkingSend_UnreliableNoNagle = k_nSteamNetworkingSend_Unreliable | k_nSteamNetworkingSend_NoNagle;

    const k_nSteamNetworkingSend_NoDelay = 4;

    const k_nSteamNetworkingSend_UnreliableNoDelay = k_nSteamNetworkingSend_Unreliable | k_nSteamNetworkingSend_NoDelay | k_nSteamNetworkingSend_NoNagle;

    const k_nSteamNetworkingSend_Reliable = 8;

    const k_nSteamNetworkingSend_ReliableNoNagle = k_nSteamNetworkingSend_Reliable | k_nSteamNetworkingSend_NoNagle;

    const k_nSteamNetworkingSend_UseCurrentThread = 16;

    const k_nSteamNetworkingSend_AutoRestartBrokenSession = 32;

    const k_cchMaxSteamNetworkingPingLocationString = 1024;

    const k_nSteamNetworkingPing_Failed = -1;

    const k_nSteamNetworkingPing_Unknown = -2;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_Default = -1;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_Disable = 0;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_Relay = 1;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_Private = 2;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_Public = 4;

    const k_nSteamNetworkingConfig_P2P_Transport_ICE_Enable_All = 0x7FFFFFF;

    const k_SteamDatagramPOPID_dev = (100 << 16) | (101 << 8) | 118;

    const STEAMGAMESERVER_QUERY_PORT_SHARED = 0xFFF;

    const MASTERSERVERUPDATERPORT_USEGAMESOCKETSHARE = STEAMGAMESERVER_QUERY_PORT_SHARED;

    const k_cbSteamDatagramMaxSerializedTicket = 512;

    const k_cbMaxSteamDatagramGameCoordinatorServerLoginAppData = 2048;

    const k_cbMaxSteamDatagramGameCoordinatorServerLoginSerialized = 4096;

    const k_cbSteamNetworkingSocketsFakeUDPPortRecommendedMTU = 1200;

    const k_cbSteamNetworkingSocketsFakeUDPPortMaxMessageSize = 4096;
}
