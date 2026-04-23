<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Codegen\Overrides;

describe('Overrides', function () {
    it('returns false for non-excluded functions by default', function () {
        expect(Overrides::isFunctionExcluded('SteamAPI_ISteamUser_GetSteamID'))->toBeFalse();
        expect(Overrides::isFunctionExcluded('SteamAPI_ISteamFriends_GetPersonaName'))->toBeFalse();
    });

    it('returns false for non-excluded structs by default', function () {
        expect(Overrides::isStructExcluded('SteamServersConnected_t'))->toBeFalse();
        expect(Overrides::isStructExcluded('SteamIPAddress_t'))->toBeFalse();
    });
});
