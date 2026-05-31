<?php

declare(strict_types=1);

/**
 * Integration tests for SteamFFI::load() — the real load path (path resolution,
 * CdefPreprocessor, FFI::cdef, library auto-detection) that the wrap()-based
 * contract suite bypasses.
 *
 * Linux-only and shim-dependent: the successful loads use a *minimal* cdef
 * declaring only symbols the fake shim exports, because FFI::cdef() resolves
 * every declared symbol eagerly on all platforms — feeding it the full
 * generated header against the fake shim would fail on the first unresolved
 * function.
 */

use DatananaCom\BeamworksPhp\Exception\SteamLibraryNotFoundException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;

$fakeShim = dirname(__DIR__).'/Fixtures/libsteam_api_fake.so';
$realCdef = dirname(__DIR__, 2).'/generated/steam_api.cdef.h';

// cdef containing only functions the fake shim actually exports.
$minimalCdef = "void SteamAPI_Shutdown(void);\nunsigned int SteamAPI_GetHSteamPipe(void);\n";

beforeEach(function () use ($fakeShim, $minimalCdef): void {
    SteamFFI::reset();
    putenv('STEAMWORKS_LIB_PATH');

    if (PHP_OS_FAMILY !== 'Linux' || ! file_exists($fakeShim)) {
        test()->markTestSkipped('SteamFFI::load() integration requires the Linux fake shim (make -C tests/Fixtures)');
    }

    $this->tmpCdef = (string) tempnam(sys_get_temp_dir(), 'cdef');
    file_put_contents($this->tmpCdef, $minimalCdef);
});

afterEach(function (): void {
    SteamFFI::reset();
    putenv('STEAMWORKS_LIB_PATH');

    if (isset($this->tmpCdef) && file_exists($this->tmpCdef)) {
        unlink($this->tmpCdef);
    }
});

it('loads with explicit cdef and lib paths and exposes the FFI handle', function () use ($fakeShim): void {
    $ffi = SteamFFI::load($this->tmpCdef, $fakeShim);

    expect($ffi)->toBeInstanceOf(SteamFFI::class)
        ->and($ffi->ffi())->toBeInstanceOf(FFI::class)
        ->and($ffi->call('SteamAPI_GetHSteamPipe'))->toBe(1);
});

it('returns the existing singleton on a repeated load', function () use ($fakeShim): void {
    $first = SteamFFI::load($this->tmpCdef, $fakeShim);
    $second = SteamFFI::load(); // args ignored once the singleton exists

    expect($second)->toBe($first);
});

it('resolves the library from STEAMWORKS_LIB_PATH when no path is given', function () use ($fakeShim): void {
    putenv("STEAMWORKS_LIB_PATH={$fakeShim}");

    $ffi = SteamFFI::load($this->tmpCdef, null);

    expect($ffi)->toBeInstanceOf(SteamFFI::class);
});

it('throws SteamLibraryNotFoundException for an explicit missing lib path', function () use ($realCdef): void {
    expect(fn () => SteamFFI::load($realCdef, '/no/such/libsteam_api.so'))
        ->toThrow(SteamLibraryNotFoundException::class);
});

it('throws SteamLibraryNotFoundException when auto-detection finds nothing', function () use ($realCdef): void {
    // No explicit path, no env var, and no library in generated/bin or the
    // consumer project root — auto-detection must fail loudly.
    expect(fn () => SteamFFI::load($realCdef, null))
        ->toThrow(SteamLibraryNotFoundException::class);
});
