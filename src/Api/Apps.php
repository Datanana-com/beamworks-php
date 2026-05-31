<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class Apps
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamApps_v009');
    }

    public function isSubscribed(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamApps_BIsSubscribed', $this->self) !== 0;
    }

    public function isAppInstalled(int $appId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamApps_BIsAppInstalled', $this->self, $appId) !== 0;
    }

    public function isDlcInstalled(int $appId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamApps_BIsDlcInstalled', $this->self, $appId) !== 0;
    }

    public function getAppBuildId(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamApps_GetAppBuildId', $this->self);
    }

    public function getCurrentGameLanguage(): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamApps_GetCurrentGameLanguage', $this->self);

        return $this->ffi->toString($raw);
    }

    /**
     * Returns null if there is no active beta branch.
     */
    public function getCurrentBetaName(): ?string
    {
        $buffer = $this->ffi->newCdata('char[256]');
        // Pass the char[256] directly: a C array decays to char* at the call
        // boundary. addr($buffer) would instead yield char(*)[256], which the
        // flat fn (expecting char*) rejects.
        $ok = $this->ffi->call('SteamAPI_ISteamApps_GetCurrentBetaName', $this->self, $buffer, 256);
        if ($ok === 0) {
            return null;
        }

        return $this->ffi->toString($buffer);
    }
}
