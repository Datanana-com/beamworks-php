<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\FriendGameInfo;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EActivateGameOverlayToWebPageMode;
use DatananaCom\BeamworksPhp\Generated\EFriendRelationship;
use DatananaCom\BeamworksPhp\Generated\EPersonaState;

final class Friends
{
    /** EFriendFlags: k_EFriendFlagImmediate = 4 */
    public const FRIEND_FLAG_IMMEDIATE = 4;

    private mixed $self;

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamFriends_v018');
    }

    public function getPersonaName(): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamFriends_GetPersonaName', $this->self);

        return $this->ffi->toString($raw);
    }

    public function getFriendPersonaName(SteamId $friendId): string
    {
        $raw = $this->ffi->call(
            'SteamAPI_ISteamFriends_GetFriendPersonaName',
            $this->self,
            $friendId->value,
        );

        return $this->ffi->toString($raw);
    }

    public function getFriendCount(int $flags = self::FRIEND_FLAG_IMMEDIATE): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamFriends_GetFriendCount', $this->self, $flags);
    }

    /**
     * Returns SteamId at position $index in the friend list filtered by $flags.
     */
    public function getFriendByIndex(int $index, int $flags = self::FRIEND_FLAG_IMMEDIATE): SteamId
    {
        $raw = $this->ffi->call('SteamAPI_ISteamFriends_GetFriendByIndex', $this->self, $index, $flags);

        return SteamId::fromInt((int) $raw);
    }

    /**
     * Returns all friends as array of SteamId.
     *
     * @return list<SteamId>
     */
    public function getFriends(int $flags = self::FRIEND_FLAG_IMMEDIATE): array
    {
        $count = $this->getFriendCount($flags);
        $friends = [];
        for ($i = 0; $i < $count; $i++) {
            $friends[] = $this->getFriendByIndex($i, $flags);
        }

        return $friends;
    }

    // ── Persona / relationship state ────────────────────────────────────────

    /** The local user's current persona (online) state. */
    public function getPersonaState(): EPersonaState
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamFriends_GetPersonaState', $this->self);

        return EPersonaState::tryFrom($raw) ?? throw new SteamException("Unknown EPersonaState value: {$raw}");
    }

    /** The local user's relationship with another user (friend / blocked / pending / …). */
    public function getFriendRelationship(SteamId $steamId): EFriendRelationship
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamFriends_GetFriendRelationship', $this->self, $steamId->value);

        return EFriendRelationship::tryFrom($raw) ?? throw new SteamException("Unknown EFriendRelationship value: {$raw}");
    }

    /** A friend's current persona (online) state. */
    public function getFriendPersonaState(SteamId $steamId): EPersonaState
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamFriends_GetFriendPersonaState', $this->self, $steamId->value);

        return EPersonaState::tryFrom($raw) ?? throw new SteamException("Unknown EPersonaState value: {$raw}");
    }

    /** What game a friend is currently playing, or null if they are not in a game. */
    public function getFriendGamePlayed(SteamId $steamId): ?FriendGameInfo
    {
        $info = $this->ffi->newCdata('FriendGameInfo_t');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamFriends_GetFriendGamePlayed',
            $this->self,
            $steamId->value,
            $this->ffi->addr($info),
        );

        return $ok === 0 ? null : FriendGameInfo::fromCdata($info);
    }

    /** Whether the user has the given relationship flags with another user. */
    public function hasFriend(SteamId $steamId, int $friendFlags = self::FRIEND_FLAG_IMMEDIATE): bool
    {
        return $this->ffi->call('SteamAPI_ISteamFriends_HasFriend', $this->self, $steamId->value, $friendFlags) !== 0;
    }

    // ── Overlay ─────────────────────────────────────────────────────────────

    /** Open the Steam overlay to a named dialog ("friends", "community", "players", "settings", …). */
    public function activateGameOverlay(string $dialog): void
    {
        $this->ffi->call('SteamAPI_ISteamFriends_ActivateGameOverlay', $this->self, $dialog);
    }

    /** Open the overlay to a dialog focused on a specific user ("steamid", "chat", "jointrade", …). */
    public function activateGameOverlayToUser(string $dialog, SteamId $steamId): void
    {
        $this->ffi->call('SteamAPI_ISteamFriends_ActivateGameOverlayToUser', $this->self, $dialog, $steamId->value);
    }

    /** Open the Steam overlay browser to a URL. */
    public function activateGameOverlayToWebPage(
        string $url,
        EActivateGameOverlayToWebPageMode $mode = EActivateGameOverlayToWebPageMode::_Default,
    ): void {
        $this->ffi->call('SteamAPI_ISteamFriends_ActivateGameOverlayToWebPage', $this->self, $url, $mode->value);
    }

    // ── Rich presence / invites ─────────────────────────────────────────────

    /**
     * Request name/avatar data for a not-yet-cached user. Returns true if the data
     * is being fetched (a PersonaStateChange_t callback will fire); false if it is
     * already available.
     */
    public function requestUserInformation(SteamId $steamId, bool $requireNameOnly): bool
    {
        return $this->ffi->call('SteamAPI_ISteamFriends_RequestUserInformation', $this->self, $steamId->value, $requireNameOnly ? 1 : 0) !== 0;
    }

    /** Set a rich-presence key/value visible to friends (empty value clears the key). */
    public function setRichPresence(string $key, string $value): bool
    {
        return $this->ffi->call('SteamAPI_ISteamFriends_SetRichPresence', $this->self, $key, $value) !== 0;
    }

    /** Clear all of the local user's rich-presence key/values. */
    public function clearRichPresence(): void
    {
        $this->ffi->call('SteamAPI_ISteamFriends_ClearRichPresence', $this->self);
    }

    /** A friend's rich-presence value for $key ("" when unset). */
    public function getFriendRichPresence(SteamId $steamId, string $key): string
    {
        $raw = $this->ffi->call('SteamAPI_ISteamFriends_GetFriendRichPresence', $this->self, $steamId->value, $key);

        return $this->ffi->toString($raw);
    }

    /** Invite a friend to the user's game via a connect string. */
    public function inviteUserToGame(SteamId $steamId, string $connectString): bool
    {
        return $this->ffi->call('SteamAPI_ISteamFriends_InviteUserToGame', $this->self, $steamId->value, $connectString) !== 0;
    }
}
