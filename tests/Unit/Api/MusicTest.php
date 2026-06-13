<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Music;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\AudioPlayback_Status;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeMusicFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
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
                'SteamAPI_SteamMusic_v001' => 'mock_self_ptr',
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

describe('Music', function () {
    describe('isEnabled()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_BIsEnabled' => fn () => 1]);
            $music = new Music($ffi);

            expect($music->isEnabled())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_BIsEnabled' => fn () => 0]);
            $music = new Music($ffi);

            expect($music->isEnabled())->toBeFalse();
        });
    });

    describe('isPlaying()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_BIsPlaying' => fn () => 1]);
            $music = new Music($ffi);

            expect($music->isPlaying())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_BIsPlaying' => fn () => 0]);
            $music = new Music($ffi);

            expect($music->isPlaying())->toBeFalse();
        });
    });

    describe('getPlaybackStatus()', function () {
        it('returns AudioPlayback_Playing when FFI returns 1', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetPlaybackStatus' => fn () => 1]);
            $music = new Music($ffi);

            expect($music->getPlaybackStatus())->toBe(AudioPlayback_Status::AudioPlayback_Playing);
        });

        it('returns AudioPlayback_Paused when FFI returns 2', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetPlaybackStatus' => fn () => 2]);
            $music = new Music($ffi);

            expect($music->getPlaybackStatus())->toBe(AudioPlayback_Status::AudioPlayback_Paused);
        });

        it('returns AudioPlayback_Idle when FFI returns 3', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetPlaybackStatus' => fn () => 3]);
            $music = new Music($ffi);

            expect($music->getPlaybackStatus())->toBe(AudioPlayback_Status::AudioPlayback_Idle);
        });

        it('returns AudioPlayback_Undefined when FFI returns 0', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetPlaybackStatus' => fn () => 0]);
            $music = new Music($ffi);

            expect($music->getPlaybackStatus())->toBe(AudioPlayback_Status::AudioPlayback_Undefined);
        });

        it('throws SteamException for unknown status value', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetPlaybackStatus' => fn () => 99]);
            $music = new Music($ffi);

            expect(fn () => $music->getPlaybackStatus())->toThrow(SteamException::class);
        });
    });

    describe('play()', function () {
        it('calls SteamAPI_ISteamMusic_Play with self pointer', function () {
            $ffi = makeMusicFfi();
            $music = new Music($ffi);
            $music->play();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamMusic_Play'))[0] ?? null;
            expect($call)->not->toBeNull();
            expect($call['args'][0])->toBe('mock_self_ptr');
        });
    });

    describe('pause()', function () {
        it('calls SteamAPI_ISteamMusic_Pause with self pointer', function () {
            $ffi = makeMusicFfi();
            $music = new Music($ffi);
            $music->pause();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamMusic_Pause'))[0] ?? null;
            expect($call)->not->toBeNull();
            expect($call['args'][0])->toBe('mock_self_ptr');
        });
    });

    describe('playPrevious()', function () {
        it('calls SteamAPI_ISteamMusic_PlayPrevious with self pointer', function () {
            $ffi = makeMusicFfi();
            $music = new Music($ffi);
            $music->playPrevious();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamMusic_PlayPrevious'))[0] ?? null;
            expect($call)->not->toBeNull();
            expect($call['args'][0])->toBe('mock_self_ptr');
        });
    });

    describe('playNext()', function () {
        it('calls SteamAPI_ISteamMusic_PlayNext with self pointer', function () {
            $ffi = makeMusicFfi();
            $music = new Music($ffi);
            $music->playNext();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamMusic_PlayNext'))[0] ?? null;
            expect($call)->not->toBeNull();
            expect($call['args'][0])->toBe('mock_self_ptr');
        });
    });

    describe('setVolume()', function () {
        it('forwards the volume float to FFI', function () {
            $ffi = makeMusicFfi();
            $music = new Music($ffi);
            $music->setVolume(0.75);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamMusic_SetVolume'))[0] ?? null;
            expect($call)->not->toBeNull();
            expect($call['args'][0])->toBe('mock_self_ptr');
            expect($call['args'][1])->toBe(0.75);
        });
    });

    describe('getVolume()', function () {
        it('returns the volume as float', function () {
            $ffi = makeMusicFfi(['SteamAPI_ISteamMusic_GetVolume' => fn () => 0.5]);
            $music = new Music($ffi);

            expect($music->getVolume())->toBe(0.5);
        });
    });
});
