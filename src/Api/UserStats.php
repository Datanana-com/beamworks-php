<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class UserStats
{
    /** Callback ID for UserStatsReceived_t = 1101 */
    private const CALLBACK_USER_STATS_RECEIVED = 1101;

    private mixed $self;

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamUserStats_v013');
    }

    /**
     * Request stats for a specific user (async — use CallResultHandle).
     */
    public function requestUserStats(int $steamId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamUserStats_RequestUserStats', $this->self, $steamId);

        return new CallResultHandle((int) $callId, self::CALLBACK_USER_STATS_RECEIVED);
    }

    public function getStatInt(string $name): ?int
    {
        $data = $this->ffi->newCdata('int32_t');
        $ok = $this->ffi->call('SteamAPI_ISteamUserStats_GetStatInt32', $this->self, $name, $this->ffi->addr($data));
        if ($ok === 0) {
            return null;
        }

        return (int) $data->cdata;
    }

    public function getStatFloat(string $name): ?float
    {
        $data = $this->ffi->newCdata('float');
        $ok = $this->ffi->call('SteamAPI_ISteamUserStats_GetStatFloat', $this->self, $name, $this->ffi->addr($data));
        if ($ok === 0) {
            return null;
        }

        return (float) $data->cdata;
    }

    /**
     * Returns null if achievement name is unknown; true/false if achieved.
     */
    public function getAchievement(string $name): ?bool
    {
        $achieved = $this->ffi->newCdata('uint8_t');
        $ok = $this->ffi->call('SteamAPI_ISteamUserStats_GetAchievement', $this->self, $name, $this->ffi->addr($achieved));
        if ($ok === 0) {
            return null;
        }

        return $achieved->cdata !== 0;
    }

    public function setAchievement(string $name): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUserStats_SetAchievement', $this->self, $name) !== 0;
    }

    public function clearAchievement(string $name): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUserStats_ClearAchievement', $this->self, $name) !== 0;
    }

    /**
     * Commit stat/achievement changes to Steam servers.
     * Must call after setAchievement() / setStatInt() / setStatFloat().
     */
    public function storeStats(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUserStats_StoreStats', $this->self) !== 0;
    }
}
