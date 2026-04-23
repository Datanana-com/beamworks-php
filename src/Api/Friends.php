<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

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
}
