<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Timeline;
use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ETimelineEventClipPriority;
use DatananaCom\BeamworksPhp\Generated\ETimelineGameMode;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeTimelineFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
{
    return new class($overrides, $cdataValues) implements SteamFFIInterface
    {
        public array $calls = [];

        private int $cdataCallCount = 0;

        public function __construct(private array $overrides, private array $cdataValues) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];
            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamTimeline_v004' => 'mock_self_ptr',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            $value = $this->cdataValues[$this->cdataCallCount] ?? 0;
            $this->cdataCallCount++;

            return (object) ['cdata' => $value];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return is_string($cdata) ? $cdata : '';
        }

        public function newBuffer(string $bytes): mixed
        {
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

/** @param array<int, array{fn: string, args: array<int, mixed>}> $calls */
function timelineCall(array $calls, string $fn): ?array
{
    return array_values(array_filter($calls, fn ($c) => $c['fn'] === $fn))[0] ?? null;
}

describe('Timeline', function () {
    describe('setTimelineGameMode()', function () {
        it('forwards the enum value', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->setTimelineGameMode(ETimelineGameMode::_Playing);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_SetTimelineGameMode');
            expect($call['args'][1])->toBe(1);
        });
    });

    describe('setTimelineTooltip()', function () {
        it('forwards description and offset', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->setTimelineTooltip('desc', 2.5);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_SetTimelineTooltip');
            expect($call['args'][1])->toBe('desc')
                ->and($call['args'][2])->toBe(2.5);
        });
    });

    describe('clearTimelineTooltip()', function () {
        it('forwards the offset', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->clearTimelineTooltip(-1.0);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_ClearTimelineTooltip');
            expect($call['args'][1])->toBe(-1.0);
        });
    });

    describe('addInstantaneousEvent()', function () {
        it('returns int-cast handle and forwards all args', function () {
            $ffi = makeTimelineFfi(['SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent' => fn () => 42]);
            $handle = (new Timeline($ffi))->addInstantaneousEvent('t', 'd', 'i', 5, 0.0, ETimelineEventClipPriority::_Standard);

            expect($handle)->toBe(42);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_AddInstantaneousTimelineEvent');
            expect($call['args'][1])->toBe('t')
                ->and($call['args'][2])->toBe('d')
                ->and($call['args'][3])->toBe('i')
                ->and($call['args'][4])->toBe(5)
                ->and($call['args'][5])->toBe(0.0)
                ->and($call['args'][6])->toBe(ETimelineEventClipPriority::_Standard->value);
        });

        it('returns 0 when shim returns 0', function () {
            $ffi = makeTimelineFfi();
            expect((new Timeline($ffi))->addInstantaneousEvent('t', 'd', 'i', 1, 0.0, ETimelineEventClipPriority::_None))->toBe(0);
        });
    });

    describe('addRangeEvent()', function () {
        it('returns int-cast handle and forwards duration', function () {
            $ffi = makeTimelineFfi(['SteamAPI_ISteamTimeline_AddRangeTimelineEvent' => fn () => 7]);
            $handle = (new Timeline($ffi))->addRangeEvent('t', 'd', 'i', 1, 0.0, 3.5, ETimelineEventClipPriority::_Standard);

            expect($handle)->toBe(7);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_AddRangeTimelineEvent');
            expect($call['args'][6])->toBe(3.5)
                ->and($call['args'][7])->toBe(ETimelineEventClipPriority::_Standard->value);
        });
    });

    describe('startRangeEvent()', function () {
        it('returns int-cast handle', function () {
            $ffi = makeTimelineFfi(['SteamAPI_ISteamTimeline_StartRangeTimelineEvent' => fn () => 99]);
            $handle = (new Timeline($ffi))->startRangeEvent('t', 'd', 'i', 2, 1.0, ETimelineEventClipPriority::_Featured);

            expect($handle)->toBe(99);
        });
    });

    describe('updateRangeEvent()', function () {
        it('forwards the event handle and clip priority', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->updateRangeEvent(55, 't', 'd', 'i', 3, ETimelineEventClipPriority::_Standard);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_UpdateRangeTimelineEvent');
            expect($call['args'][1])->toBe(55)
                ->and($call['args'][6])->toBe(ETimelineEventClipPriority::_Standard->value);
        });
    });

    describe('endRangeEvent()', function () {
        it('forwards event handle and end offset', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->endRangeEvent(55, 4.0);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_EndRangeTimelineEvent');
            expect($call['args'][1])->toBe(55)
                ->and($call['args'][2])->toBe(4.0);
        });
    });

    describe('removeEvent()', function () {
        it('forwards event handle', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->removeEvent(77);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_RemoveTimelineEvent');
            expect($call['args'][1])->toBe(77);
        });
    });

    describe('startGamePhase() / endGamePhase()', function () {
        it('calls the void fns without error', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->startGamePhase();
            (new Timeline($ffi))->endGamePhase();

            expect(timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_StartGamePhase'))->not->toBeNull();
        });
    });

    describe('setGamePhaseId()', function () {
        it('forwards the phase id string', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->setGamePhaseId('phase-abc');

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_SetGamePhaseID');
            expect($call['args'][1])->toBe('phase-abc');
        });
    });

    describe('addGamePhaseTag()', function () {
        it('forwards all four args', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->addGamePhaseTag('name', 'icon', 'group', 10);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_AddGamePhaseTag');
            expect($call['args'][1])->toBe('name')
                ->and($call['args'][2])->toBe('icon')
                ->and($call['args'][3])->toBe('group')
                ->and($call['args'][4])->toBe(10);
        });
    });

    describe('setGamePhaseAttribute()', function () {
        it('forwards group, value, and priority', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->setGamePhaseAttribute('grp', 'val', 5);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_SetGamePhaseAttribute');
            expect($call['args'][1])->toBe('grp')
                ->and($call['args'][2])->toBe('val')
                ->and($call['args'][3])->toBe(5);
        });
    });

    describe('openOverlayToGamePhase()', function () {
        it('forwards the phase id', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->openOverlayToGamePhase('phase-xyz');

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_OpenOverlayToGamePhase');
            expect($call['args'][1])->toBe('phase-xyz');
        });
    });

    describe('openOverlayToTimelineEvent()', function () {
        it('forwards the event handle', function () {
            $ffi = makeTimelineFfi();
            (new Timeline($ffi))->openOverlayToTimelineEvent(123);

            $call = timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_OpenOverlayToTimelineEvent');
            expect($call['args'][1])->toBe(123);
        });
    });

    describe('recording-exists queries (async)', function () {
        it('doesEventRecordingExist carries SteamTimelineEventRecordingExists, an uncast callId, and the event handle', function () {
            // uint64 SteamAPICall_t above PHP_INT_MAX arrives as a float; must not be (int) cast.
            $raw = 9.2233720368548e18;
            $ffi = makeTimelineFfi(['SteamAPI_ISteamTimeline_DoesEventRecordingExist' => fn () => $raw]);

            $handle = (new Timeline($ffi))->doesEventRecordingExist(777);

            expect($handle)->toBeInstanceOf(CallResultHandle::class)
                ->and($handle->callId)->toBe($raw)
                ->and($handle->expectedCallbackId)->toBe(6002);
            expect(timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_DoesEventRecordingExist')['args'][1])->toBe(777);
        });

        it('doesGamePhaseRecordingExist carries SteamTimelineGamePhaseRecordingExists and the phase id', function () {
            $ffi = makeTimelineFfi(['SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist' => fn () => 5]);

            $handle = (new Timeline($ffi))->doesGamePhaseRecordingExist('phase-abc');

            expect($handle->expectedCallbackId)->toBe(6001);
            expect(timelineCall($ffi->calls, 'SteamAPI_ISteamTimeline_DoesGamePhaseRecordingExist')['args'][1])->toBe('phase-abc');
        });
    });
});
