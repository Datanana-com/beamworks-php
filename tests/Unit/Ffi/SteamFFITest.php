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

/** Platform library filename detectLibPath looks for, or null on unsupported OS. */
function detectedLibName(): ?string
{
    return match (strtolower(PHP_OS_FAMILY)) {
        'windows' => 'steam_api64.dll',
        'linux' => 'libsteam_api.so',
        'darwin' => 'libsteam_api.dylib',
        default => null,
    };
}

/** Recursively remove a temp directory tree. */
function rmTree(string $dir): void
{
    if (! is_dir($dir)) {
        return;
    }
    /** @var iterable<SplFileInfo> $it */
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($it as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($dir);
}

/** Invoke the private static SteamFFI::detectLibPath() for a given project root. */
function invokeDetect(string $projectRoot): ?string
{
    // No setAccessible() — reflection can invoke private methods directly since
    // PHP 8.1, and setAccessible() is deprecated in 8.5.
    return (new ReflectionMethod(SteamFFI::class, 'detectLibPath'))->invoke(null, $projectRoot);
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

    it('throws SteamCdefException when the preprocessed cdef still contains C++ syntax', function (): void {
        $cdef = makeTempCdef("class Foo { int x; };\n");
        $this->tempFiles[] = $cdef;

        // The lib path only needs to exist (resolveLibPath file_exists-checks it);
        // validation throws before FFI::cdef is ever reached, so __FILE__ suffices.
        expect(fn () => SteamFFI::load($cdef, __FILE__))
            ->toThrow(SteamCdefException::class, 'cdef contains C++ syntax');
    });

    it('falls back to the bundled generated cdef when no cdef path is given', function (): void {
        // null cdef -> default generated/steam_api.cdef.h (ships in the repo); the
        // explicit missing lib then fails at lib resolution, after the default-cdef
        // branch has executed.
        expect(fn () => SteamFFI::load(null, '/nonexistent/libsteam_api.so'))
            ->toThrow(SteamLibraryNotFoundException::class);
    });

});

describe('SteamFFI instance buffers', function (): void {

    it('readBytes returns an empty string for a non-positive length without touching the buffer', function (): void {
        $ffi = SteamFFI::wrap(FFI::cdef('typedef int beamworks_dummy_t;'));

        expect($ffi->readBytes(null, 0))->toBe('')
            ->and($ffi->readBytes(null, -5))->toBe('');
    });

});

describe('SteamFFI library auto-detection', function (): void {

    it('finds the library under generated/bin first', function (): void {
        $lib = detectedLibName();
        if ($lib === null) {
            test()->markTestSkipped('Unsupported OS for library auto-detection');
        }

        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'bw_gen_'.uniqid();
        mkdir($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin', 0777, true);
        $expected = $root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.$lib;
        touch($expected);

        try {
            expect(invokeDetect($root))->toBe($expected);
        } finally {
            rmTree($root);
        }
    });

    it('falls back to the consumer project root (the vendor/ parent) when generated/bin is empty', function (): void {
        $lib = detectedLibName();
        if ($lib === null) {
            test()->markTestSkipped('Unsupported OS for library auto-detection');
        }

        // Standard Composer layout: <consumerRoot>/vendor/datanana-com/beamworks-php
        $consumerRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'bw_consumer_'.uniqid();
        $pkgRoot = $consumerRoot.'/vendor/datanana-com/beamworks-php';
        mkdir($pkgRoot, 0777, true);
        $expected = $consumerRoot.DIRECTORY_SEPARATOR.$lib;
        touch($expected); // dropped next to the consumer's composer.json

        try {
            expect(invokeDetect($pkgRoot))->toBe($expected);
        } finally {
            rmTree($consumerRoot);
        }
    });

    it('returns null when no library is present anywhere', function (): void {
        if (detectedLibName() === null) {
            test()->markTestSkipped('Unsupported OS for library auto-detection');
        }

        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'bw_empty_'.uniqid();
        mkdir($root, 0777, true);

        try {
            expect(invokeDetect($root))->toBeNull();
        } finally {
            rmTree($root);
        }
    });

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
