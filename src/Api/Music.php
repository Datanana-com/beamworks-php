<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\AudioPlayback_Status;

final class Music
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamMusic_v001');
    }

    public function isEnabled(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamMusic_BIsEnabled', $this->self) !== 0;
    }

    public function isPlaying(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamMusic_BIsPlaying', $this->self) !== 0;
    }

    public function getPlaybackStatus(): AudioPlayback_Status
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamMusic_GetPlaybackStatus', $this->self);

        return AudioPlayback_Status::tryFrom($raw)
            ?? throw new SteamException("GetPlaybackStatus returned unknown AudioPlayback_Status: {$raw}");
    }

    public function play(): void
    {
        $this->ffi->call('SteamAPI_ISteamMusic_Play', $this->self);
    }

    public function pause(): void
    {
        $this->ffi->call('SteamAPI_ISteamMusic_Pause', $this->self);
    }

    public function playPrevious(): void
    {
        $this->ffi->call('SteamAPI_ISteamMusic_PlayPrevious', $this->self);
    }

    public function playNext(): void
    {
        $this->ffi->call('SteamAPI_ISteamMusic_PlayNext', $this->self);
    }

    public function setVolume(float $volume): void
    {
        $this->ffi->call('SteamAPI_ISteamMusic_SetVolume', $this->self, $volume);
    }

    public function getVolume(): float
    {
        return (float) $this->ffi->call('SteamAPI_ISteamMusic_GetVolume', $this->self);
    }
}
