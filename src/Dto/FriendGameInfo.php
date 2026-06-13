<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * The game a friend is currently playing (Friends::getFriendGamePlayed()).
 *
 * $gameId (a CGameID) and $lobbySteamId (a CSteamID) are uint64 wraparound ints —
 * opaque, equality only. $gameIp is a uint32 host-order IPv4 address; the ports
 * are uint16. A zero $gameIp/$gamePort means the friend is in a game but not on a
 * joinable server.
 */
final readonly class FriendGameInfo
{
    public function __construct(
        public int $gameId,
        public int $gameIp,
        public int $gamePort,
        public int $queryPort,
        public int $lobbySteamId,
    ) {}

    public static function fromCdata(mixed $d): self
    {
        return new self(
            (int) $d->m_gameID,
            (int) $d->m_unGameIP,
            (int) $d->m_usGamePort,
            (int) $d->m_usQueryPort,
            (int) $d->m_steamIDLobby,
        );
    }
}
