<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class UserStats
{
    private mixed $self;

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamUserStats_v013');
    }

    /**
     * Request stats for a specific user. Asynchronous: returns a CallResultHandle
     * that resolves once Steam delivers the result.
     *
     * The handle MUST be registered with the running SteamClient or it never
     * resolves (await() would hang). registerCallResult() returns the same handle:
     *
     *     $handle = $client->registerCallResult($userStats->requestUserStats($steamId));
     *     while (! $handle->isReady()) {
     *         $client->tick();
     *         usleep(16_000);
     *     }
     *     $result = $handle->await(); // returns the raw result buffer, or throws on failure/timeout
     */
    public function requestUserStats(int $steamId): CallResultHandle
    {
        // Keep the raw SteamAPICall_t (uint64) — do NOT (int) cast: values above
        // PHP_INT_MAX surface as float and an int cast would corrupt the map key.
        $callId = $this->ffi->call('SteamAPI_ISteamUserStats_RequestUserStats', $this->self, $steamId);

        return new CallResultHandle($callId, SteamCallbackId::UserStatsReceived->value);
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

    public function setStatInt(string $name, int $value): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUserStats_SetStatInt32', $this->self, $name, $value) !== 0;
    }

    public function setStatFloat(string $name, float $value): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUserStats_SetStatFloat', $this->self, $name, $value) !== 0;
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
