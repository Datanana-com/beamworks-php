<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Exception\SteamCdefException;
use DatananaCom\BeamworksPhp\Exception\SteamLibraryNotFoundException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

/** Write a minimal valid cdef to a temp file and return its path. */
function makeTempCdef(string $content = 'typedef int foo;'): string
{
    $path = tempnam(sys_get_temp_dir(), 'beamworks_cdef_');
    file_put_contents($path, $content);

    return $path;
}

// ---------------------------------------------------------------------------
// Setup / teardown
// ---------------------------------------------------------------------------

beforeEach(function (): void {
    SteamFFI::reset();
    $this->tempFiles = [];
});

afterEach(function (): void {
    SteamFFI::reset();
    foreach ($this->tempFiles as $f) {
        if (file_exists($f)) {
            unlink($f);
        }
    }
});

// ---------------------------------------------------------------------------
// Tests
// ---------------------------------------------------------------------------

describe('SteamFFI::load()', function (): void {

    it('throws SteamLibraryNotFoundException on 32-bit PHP', function (): void {
        // We cannot actually run on 32-bit PHP, so we verify the guard text
        // exists in the source rather than executing it.
        $source = file_get_contents(
            dirname(__DIR__, 3).'/src/Ffi/SteamFFI.php',
        );
        expect($source)
            ->toContain('PHP_INT_SIZE !== 8')
            ->toContain('32-bit is not supported');
    });

    it('throws SteamCdefException when cdef header is missing', function (): void {
        expect(fn () => SteamFFI::load('/nonexistent/steam_api.cdef.h', '/fake/lib.so'))
            ->toThrow(SteamCdefException::class, 'not found');
    });

    it('cdef error message names the missing path and suggests bin/codegen', function (): void {
        $caught = null;
        try {
            SteamFFI::load('/nonexistent/steam_api.cdef.h', '/fake/lib.so');
        } catch (SteamCdefException $e) {
            $caught = $e;
        }

        expect($caught)->not->toBeNull();
        expect($caught->getMessage())
            ->toContain('/nonexistent/steam_api.cdef.h')
            ->toContain('bin/codegen');
    });

    it('throws SteamLibraryNotFoundException when explicit lib path does not exist', function (): void {
        $cdef = makeTempCdef();
        $this->tempFiles[] = $cdef;

        expect(fn () => SteamFFI::load($cdef, '/nonexistent/libsteam_api.so'))
            ->toThrow(SteamLibraryNotFoundException::class, 'not found');
    });

    it('lib error message names the missing path and points to consumer remedies', function (): void {
        $cdef = makeTempCdef();
        $this->tempFiles[] = $cdef;

        $caught = null;
        try {
            SteamFFI::load($cdef, '/nonexistent/libsteam_api.so');
        } catch (SteamLibraryNotFoundException $e) {
            $caught = $e;
        }

        expect($caught)->not->toBeNull();
        expect($caught->getMessage())
            ->toContain('/nonexistent/libsteam_api.so')
            ->toContain('STEAMWORKS_LIB_PATH')
            ->not->toContain('bin/sync-sdk');
    });

    it('throws SteamException when no lib path is found via auto-detection', function (): void {
        $cdef = makeTempCdef();
        $this->tempFiles[] = $cdef;

        $prev = getenv('STEAMWORKS_LIB_PATH');
        putenv('STEAMWORKS_LIB_PATH=');

        try {
            // Use an isolated project root that has no generated/bin/ tree
            // by relying on an obviously absent directory; fall through to
            // the "not found" error when STEAMWORKS_LIB_PATH is also empty.
            $result = null;
            $exception = null;
            try {
                // Pass null for lib so auto-detection runs; on machines that
                // have the real SDK under generated/bin/ this will instead
                // fail at FFI::cdef — accept either SteamException subtype.
                SteamFFI::load($cdef, null);
            } catch (RuntimeException $e) {
                $exception = $e;
            }
            expect($exception)->not->toBeNull();
        } finally {
            if ($prev !== false) {
                putenv("STEAMWORKS_LIB_PATH={$prev}");
            } else {
                putenv('STEAMWORKS_LIB_PATH');
            }
        }
    })->skip('Requires absence of generated/bin/ and real FFI extension; run manually');

});

describe('SteamFFI::reset()', function (): void {

    it('sets the singleton instance to null', function (): void {
        $ref = new ReflectionClass(SteamFFI::class);
        $prop = $ref->getProperty('instance');

        SteamFFI::reset();

        expect($prop->getValue(null))->toBeNull();
    });

    it('does not throw when called with no prior load', function (): void {
        SteamFFI::reset();
        expect(true)->toBeTrue(); // reaching here means no exception was thrown
    });

    it('allows a subsequent load() to re-run all validation after reset', function (): void {
        // Both calls must throw (cdef missing) — confirming the second load()
        // is not short-circuited by a cached null from the first.
        expect(fn () => SteamFFI::load('/nonexistent/a.h', '/fake/lib.so'))
            ->toThrow(SteamCdefException::class);

        SteamFFI::reset();

        expect(fn () => SteamFFI::load('/nonexistent/b.h', '/fake/lib.so'))
            ->toThrow(SteamCdefException::class);
    });

});

describe('SteamFFI::ffi()', function (): void {

    it('returns an instance of FFI')->skip('Requires a real Steam shared library; run as a contract test');

});
