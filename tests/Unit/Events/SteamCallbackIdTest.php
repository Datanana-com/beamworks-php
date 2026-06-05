<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Events\SteamCallbackId;

describe('SteamCallbackId', function () {
    it('has the correct integer values from the SDK spec', function () {
        expect(SteamCallbackId::GetAuthSessionTicketResponse->value)->toBe(163);
        expect(SteamCallbackId::PersonaStateChange->value)->toBe(304);
        expect(SteamCallbackId::UserStatsReceived->value)->toBe(1101);
        expect(SteamCallbackId::UserStatsStored->value)->toBe(1102);
        expect(SteamCallbackId::UserAchievementStored->value)->toBe(1103);
        expect(SteamCallbackId::NumberOfCurrentPlayers->value)->toBe(1107);
        expect(SteamCallbackId::GlobalAchievementPercentagesReady->value)->toBe(1110);
        expect(SteamCallbackId::RemoteStorageSubscribePublishedFileResult->value)->toBe(1313);
        expect(SteamCallbackId::RemoteStorageUnsubscribePublishedFileResult->value)->toBe(1315);
    });

    it('resolves from integer via from()', function () {
        expect(SteamCallbackId::from(1101))->toBe(SteamCallbackId::UserStatsReceived);
        expect(SteamCallbackId::from(163))->toBe(SteamCallbackId::GetAuthSessionTicketResponse);
    });

    it('returns null via tryFrom() for unknown callback IDs', function () {
        expect(SteamCallbackId::tryFrom(9999))->toBeNull();
    });
});
