<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ETimelineEventClipPriority;
use DatananaCom\BeamworksPhp\Generated\ETimelineGameMode;

/**
 * Typed wrapper for ISteamTimeline — game timeline events and phases.
 *
 * TimelineEventHandle_t values are uint64 surfaced as wraparound (possibly
 * negative) ints — treat them as opaque handles (equality / pass-through only).
 *
 * doesEventRecordingExist / doesGamePhaseRecordingExist are async — each returns
 * a CallResultHandle resolving to the matching *RecordingExists_t result.
 */
final class Timeline
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamTimeline_v004');
    }

    public function setTimelineGameMode(ETimelineGameMode $mode): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_SetTimelineGameMode', $this->self, $mode->value);
    }

    public function setTimelineTooltip(string $description, float $startOffsetSeconds): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_SetTimelineTooltip', $this->self, $description, $startOffsetSeconds);
    }

    public function clearTimelineTooltip(float $startOffsetSeconds): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_ClearTimelineTooltip', $this->self, $startOffsetSeconds);
    }

    /** Returns a TimelineEventHandle_t (opaque uint64 as wraparound int). */
    public function addInstantaneousEvent(
        string $title,
        string $description,
        string $icon,
        int $iconPriority,
        float $startOffsetSeconds,
        ETimelineEventClipPriority $possibleClip,
    ): int {
        return (int) $this->ffi->call(
            'SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent',
            $this->self,
            $title,
            $description,
            $icon,
            $iconPriority,
            $startOffsetSeconds,
            $possibleClip->value,
        );
    }

    /** Returns a TimelineEventHandle_t (opaque uint64 as wraparound int). */
    public function addRangeEvent(
        string $title,
        string $description,
        string $icon,
        int $iconPriority,
        float $startOffsetSeconds,
        float $duration,
        ETimelineEventClipPriority $possibleClip,
    ): int {
        return (int) $this->ffi->call(
            'SteamAPI_ISteamTimeline_AddRangeTimelineEvent',
            $this->self,
            $title,
            $description,
            $icon,
            $iconPriority,
            $startOffsetSeconds,
            $duration,
            $possibleClip->value,
        );
    }

    /** Returns a TimelineEventHandle_t (opaque uint64 as wraparound int). */
    public function startRangeEvent(
        string $title,
        string $description,
        string $icon,
        int $priority,
        float $startOffsetSeconds,
        ETimelineEventClipPriority $possibleClip,
    ): int {
        return (int) $this->ffi->call(
            'SteamAPI_ISteamTimeline_StartRangeTimelineEvent',
            $this->self,
            $title,
            $description,
            $icon,
            $priority,
            $startOffsetSeconds,
            $possibleClip->value,
        );
    }

    public function updateRangeEvent(
        int $event,
        string $title,
        string $description,
        string $icon,
        int $priority,
        ETimelineEventClipPriority $possibleClip,
    ): void {
        $this->ffi->call(
            'SteamAPI_ISteamTimeline_UpdateRangeTimelineEvent',
            $this->self,
            $event,
            $title,
            $description,
            $icon,
            $priority,
            $possibleClip->value,
        );
    }

    public function endRangeEvent(int $event, float $endOffsetSeconds): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_EndRangeTimelineEvent', $this->self, $event, $endOffsetSeconds);
    }

    public function removeEvent(int $event): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_RemoveTimelineEvent', $this->self, $event);
    }

    public function startGamePhase(): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_StartGamePhase', $this->self);
    }

    public function endGamePhase(): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_EndGamePhase', $this->self);
    }

    public function setGamePhaseId(string $phaseId): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_SetGamePhaseID', $this->self, $phaseId);
    }

    public function addGamePhaseTag(string $tagName, string $tagIcon, string $tagGroup, int $priority): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_AddGamePhaseTag', $this->self, $tagName, $tagIcon, $tagGroup, $priority);
    }

    public function setGamePhaseAttribute(string $attributeGroup, string $attributeValue, int $priority): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_SetGamePhaseAttribute', $this->self, $attributeGroup, $attributeValue, $priority);
    }

    public function openOverlayToGamePhase(string $phaseId): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_OpenOverlayToGamePhase', $this->self, $phaseId);
    }

    public function openOverlayToTimelineEvent(int $event): void
    {
        $this->ffi->call('SteamAPI_ISteamTimeline_OpenOverlayToTimelineEvent', $this->self, $event);
    }

    /**
     * Async: does a recording exist for the given timeline event? Resolves to
     * SteamTimelineEventRecordingExists_t. Register the handle with the running
     * SteamClient or await() never resolves.
     */
    public function doesEventRecordingExist(int $eventHandle): CallResultHandle
    {
        // uint64 SteamAPICall_t — do NOT (int) cast.
        $callId = $this->ffi->call('SteamAPI_ISteamTimeline_DoesEventRecordingExist', $this->self, $eventHandle);

        return new CallResultHandle($callId, SteamCallbackId::SteamTimelineEventRecordingExists->value);
    }

    /**
     * Async: does a recording exist for the given game-phase id? Resolves to
     * SteamTimelineGamePhaseRecordingExists_t.
     */
    public function doesGamePhaseRecordingExist(string $phaseId): CallResultHandle
    {
        $callId = $this->ffi->call('SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist', $this->self, $phaseId);

        return new CallResultHandle($callId, SteamCallbackId::SteamTimelineGamePhaseRecordingExists->value);
    }
}
