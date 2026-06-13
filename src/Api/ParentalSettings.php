<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EParentalFeature;

final class ParentalSettings
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamParentalSettings_v001');
    }

    public function isParentalLockEnabled(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsParentalLockEnabled', $this->self) !== 0;
    }

    public function isParentalLockLocked(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsParentalLockLocked', $this->self) !== 0;
    }

    public function isAppBlocked(int $appId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsAppBlocked', $this->self, $appId) !== 0;
    }

    public function isAppInBlockList(int $appId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsAppInBlockList', $this->self, $appId) !== 0;
    }

    public function isFeatureBlocked(EParentalFeature $feature): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsFeatureBlocked', $this->self, $feature->value) !== 0;
    }

    public function isFeatureInBlockList(EParentalFeature $feature): bool
    {
        return $this->ffi->call('SteamAPI_ISteamParentalSettings_BIsFeatureInBlockList', $this->self, $feature->value) !== 0;
    }
}
