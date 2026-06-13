<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\RemotePlayResolution;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ESteamDeviceFormFactor;

final class RemotePlay
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamRemotePlay_v004');
    }

    public function getSessionCount(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionCount', $this->self);
    }

    /** Returns the RemotePlaySessionID_t (uint32) for the session at the given index. */
    public function getSessionId(int $index): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionID', $this->self, $index);
    }

    /**
     * Convenience: collect all active session IDs.
     *
     * @return list<int>
     */
    public function getSessionIds(): array
    {
        $count = $this->getSessionCount();
        if ($count === 0) {
            return [];
        }

        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->getSessionId($i);
        }

        return $ids;
    }

    /** Returns the Steam identity of the player on the given session. */
    public function getSessionSteamId(int $sessionId): SteamId
    {
        $raw = $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionSteamID', $this->self, $sessionId);

        return new SteamId((int) $raw);
    }

    /** Returns the Remote Play Together guest id for the session (0 if not a guest session). */
    public function getSessionGuestId(int $sessionId): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionGuestID', $this->self, $sessionId);
    }

    /**
     * Returns the client device name for the given session, or '' if the session
     * id is not valid (Steam returns a NULL pointer for an unknown session).
     */
    public function getSessionClientName(int $sessionId): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionClientName', $this->self, $sessionId);

        // PHP FFI converts a NULL const char* return to PHP null (not a CData
        // pointer); feeding that to FFI::string() is a fatal TypeError.
        return $raw === null ? '' : $this->ffi->toString($raw);
    }

    /**
     * Returns the form factor of the device hosting the given session.
     *
     * @throws SteamException if the SDK returns an unrecognised ESteamDeviceFormFactor value.
     */
    public function getSessionClientFormFactor(int $sessionId): ESteamDeviceFormFactor
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamRemotePlay_GetSessionClientFormFactor', $this->self, $sessionId);

        return ESteamDeviceFormFactor::tryFrom($raw)
            ?? throw new SteamException("GetSessionClientFormFactor returned unknown ESteamDeviceFormFactor: {$raw}");
    }

    /**
     * Returns the display resolution of the Remote Play client, or null when not available.
     */
    public function getSessionClientResolution(int $sessionId): ?RemotePlayResolution
    {
        $x = $this->ffi->newCdata('int32_t');
        $y = $this->ffi->newCdata('int32_t');

        $ok = $this->ffi->call(
            'SteamAPI_ISteamRemotePlay_BGetSessionClientResolution',
            $this->self,
            $sessionId,
            $this->ffi->addr($x),
            $this->ffi->addr($y),
        );

        if ($ok === 0) {
            return null;
        }

        return new RemotePlayResolution((int) $x->cdata, (int) $y->cdata);
    }

    /** Returns true when this session was started via Remote Play Together. */
    public function isSessionRemotePlayTogether(int $sessionId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemotePlay_BSessionRemotePlayTogether', $this->self, $sessionId) !== 0;
    }

    /** Opens the Remote Play Together invite UI. Returns false if the overlay is unavailable. */
    public function showRemotePlayTogetherUI(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemotePlay_ShowRemotePlayTogetherUI', $this->self) !== 0;
    }

    /** Sends a Remote Play Together invite to a friend. */
    public function sendRemotePlayTogetherInvite(SteamId $friend): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemotePlay_BSendRemotePlayTogetherInvite', $this->self, $friend->value) !== 0;
    }
}
