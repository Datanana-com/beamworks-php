<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Events;

enum SteamCallbackId: int
{
    case GetAuthSessionTicketResponse = 163;
    case PersonaStateChange = 304;
    case UserStatsReceived = 1101;
    case UserStatsStored = 1102;
    case UserAchievementStored = 1103;
    case NumberOfCurrentPlayers = 1107;
    case GlobalAchievementPercentagesReady = 1110;
    case RemoteStorageSubscribePublishedFileResult = 1313;
    case RemoteStorageUnsubscribePublishedFileResult = 1315;
    case SteamUGCQueryCompleted = 3401;
    case CreateItemResult = 3403;
    case SubmitItemUpdateResult = 3404;
    case UserFavoriteItemsListChanged = 3407;
    case SetUserItemVoteResult = 3408;
    case GetUserItemVoteResult = 3409;
    case StartPlaytimeTrackingResult = 3410;
    case StopPlaytimeTrackingResult = 3411;
    case AddUGCDependencyResult = 3412;
    case RemoveUGCDependencyResult = 3413;
    case SteamTimelineGamePhaseRecordingExists = 6001;
    case SteamTimelineEventRecordingExists = 6002;
}
