<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Screenshots;
use DatananaCom\BeamworksPhp\Dto\ScreenshotHandle;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeScreenshotsFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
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
                'SteamAPI_SteamScreenshots_v003' => 'mock_self_ptr',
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

describe('Screenshots', function () {
    describe('writeScreenshot()', function () {
        it('returns a ScreenshotHandle wrapping the raw return value', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_WriteScreenshot' => fn () => 5]);
            $handle = (new Screenshots($ffi))->writeScreenshot('rgb', 1, 1);

            expect($handle)->toBeInstanceOf(ScreenshotHandle::class)
                ->and($handle->handle)->toBe(5)
                ->and($handle->isValid())->toBeTrue();
        });

        it('returns an invalid handle when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            $handle = (new Screenshots($ffi))->writeScreenshot('rgb', 1, 1);

            expect($handle->isValid())->toBeFalse();
        });

        it('passes cubRGB as strlen($rgb) and forwards width/height', function () {
            $rgb = str_repeat('x', 12);
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->writeScreenshot($rgb, 4, 1);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_WriteScreenshot'))[0];
            expect($call['args'][1])->toBe($rgb) // newBuffer passthrough
                ->and($call['args'][2])->toBe(12)  // cubRGB
                ->and($call['args'][3])->toBe(4)   // width
                ->and($call['args'][4])->toBe(1);  // height
        });
    });

    describe('addScreenshotToLibrary()', function () {
        it('returns a ScreenshotHandle wrapping the raw return value', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_AddScreenshotToLibrary' => fn () => 3]);
            $handle = (new Screenshots($ffi))->addScreenshotToLibrary('a.png', null, 16, 16);

            expect($handle->handle)->toBe(3)
                ->and($handle->isValid())->toBeTrue();
        });

        it('passes null thumbnail through unchanged', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->addScreenshotToLibrary('a.png', null, 16, 16);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_AddScreenshotToLibrary'))[0];
            expect($call['args'][2])->toBeNull();
        });

        it('forwards a non-null thumbnail filename', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->addScreenshotToLibrary('a.png', 'thumb.png', 16, 16);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_AddScreenshotToLibrary'))[0];
            expect($call['args'][2])->toBe('thumb.png');
        });
    });

    describe('triggerScreenshot()', function () {
        it('calls the flat function and does not throw', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->triggerScreenshot();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_TriggerScreenshot'))[0] ?? null;
            expect($call)->not->toBeNull();
        });
    });

    describe('hookScreenshots()', function () {
        it('passes 1 when true', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->hookScreenshots(true);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_HookScreenshots'))[0];
            expect($call['args'][1])->toBe(1);
        });

        it('passes 0 when false', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->hookScreenshots(false);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_HookScreenshots'))[0];
            expect($call['args'][1])->toBe(0);
        });
    });

    describe('isScreenshotsHooked()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_IsScreenshotsHooked' => fn () => 1]);
            expect((new Screenshots($ffi))->isScreenshotsHooked())->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            expect((new Screenshots($ffi))->isScreenshotsHooked())->toBeFalse();
        });
    });

    describe('setLocation()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_SetLocation' => fn () => 1]);
            expect((new Screenshots($ffi))->setLocation(new ScreenshotHandle(7), 'level1'))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            expect((new Screenshots($ffi))->setLocation(new ScreenshotHandle(7), 'level1'))->toBeFalse();
        });

        it('forwards the handle value and location string', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->setLocation(new ScreenshotHandle(7), 'level1');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_SetLocation'))[0];
            expect($call['args'][1])->toBe(7)
                ->and($call['args'][2])->toBe('level1');
        });
    });

    describe('tagUser()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_TagUser' => fn () => 1]);
            expect((new Screenshots($ffi))->tagUser(new ScreenshotHandle(7), new SteamId(1)))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            expect((new Screenshots($ffi))->tagUser(new ScreenshotHandle(7), new SteamId(1)))->toBeFalse();
        });

        it('forwards handle value and SteamId value', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->tagUser(new ScreenshotHandle(7), new SteamId(76561198000000001));

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_TagUser'))[0];
            expect($call['args'][1])->toBe(7)
                ->and($call['args'][2])->toBe(76561198000000001);
        });
    });

    describe('tagPublishedFile()', function () {
        it('returns true when FFI returns 1', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_TagPublishedFile' => fn () => 1]);
            expect((new Screenshots($ffi))->tagPublishedFile(new ScreenshotHandle(7), 999))->toBeTrue();
        });

        it('returns false when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            expect((new Screenshots($ffi))->tagPublishedFile(new ScreenshotHandle(7), 999))->toBeFalse();
        });

        it('forwards handle value and publishedFileId', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->tagPublishedFile(new ScreenshotHandle(7), 999);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_TagPublishedFile'))[0];
            expect($call['args'][1])->toBe(7)
                ->and($call['args'][2])->toBe(999);
        });
    });

    describe('addVRScreenshotToLibrary()', function () {
        it('returns a ScreenshotHandle wrapping the raw return value', function () {
            $ffi = makeScreenshotsFfi(['SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary' => fn () => 9]);
            $handle = (new Screenshots($ffi))->addVRScreenshotToLibrary(0, 'a.png', 'vr.png');

            expect($handle->handle)->toBe(9)
                ->and($handle->isValid())->toBeTrue();
        });

        it('returns an invalid handle when FFI returns 0', function () {
            $ffi = makeScreenshotsFfi();
            $handle = (new Screenshots($ffi))->addVRScreenshotToLibrary(0, 'a.png', 'vr.png');

            expect($handle->isValid())->toBeFalse();
        });

        it('forwards type, filename, and vrFilename', function () {
            $ffi = makeScreenshotsFfi();
            (new Screenshots($ffi))->addVRScreenshotToLibrary(2, 'flat.png', 'stereo.png');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary'))[0];
            expect($call['args'][1])->toBe(2)
                ->and($call['args'][2])->toBe('flat.png')
                ->and($call['args'][3])->toBe('stereo.png');
        });
    });
});
