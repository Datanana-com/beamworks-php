<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class Utils
{
    private mixed $self;

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamUtils_v010');
    }

    public function getAppId(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUtils_GetAppID', $this->self);
    }

    /**
     * Returns Steam server time as a Unix epoch timestamp (RTime32, seconds).
     */
    public function getServerRealTime(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUtils_GetServerRealTime', $this->self);
    }

    public function getSecondsSinceAppActive(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUtils_GetSecondsSinceAppActive', $this->self);
    }

    public function isOverlayEnabled(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUtils_IsOverlayEnabled', $this->self) !== 0;
    }

    /**
     * Returns battery charge percent (0-100), or 255 when on AC power.
     */
    public function getCurrentBatteryPower(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamUtils_GetCurrentBatteryPower', $this->self);
    }

    public function getIpCountry(): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamUtils_GetIPCountry', $this->self);

        return $this->ffi->toString($raw);
    }

    public function getSteamUiLanguage(): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamUtils_GetSteamUILanguage', $this->self);

        return $this->ffi->toString($raw);
    }
}
