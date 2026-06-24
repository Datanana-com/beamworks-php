<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Ffi\LibraryPathResolver;

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

/** Platform library filename LibraryPathResolver looks for, per injected OS. */
function libNameFor(string $os): string
{
    return match ($os) {
        'windows' => 'steam_api64.dll',
        'linux' => 'libsteam_api.so',
        'darwin' => 'libsteam_api.dylib',
        default => '',
    };
}

/** sdk/ redistributable_bin sub-path (relative to consumer root) for an OS. */
function sdkSubPathFor(string $os): string
{
    $lib = libNameFor($os);

    return match ($os) {
        'windows' => 'sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.'win64'.DIRECTORY_SEPARATOR.$lib,
        'linux' => 'sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.'linux64'.DIRECTORY_SEPARATOR.$lib,
        'darwin' => 'sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.$lib,
        default => '',
    };
}

/** Create a unique temp directory tree and register it for teardown. */
function makeTempRoot(object $ctx, string $prefix): string
{
    $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.$prefix.uniqid('', true);
    mkdir($root, 0777, true);
    $ctx->tempRoots[] = $root;

    return $root;
}

/** mkdir -p the parent of $file, then create $file. Returns $file. */
function touchAt(string $file): string
{
    $dir = dirname($file);
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    file_put_contents($file, '');

    return $file;
}

/** Recursively remove a temp directory tree. */
function rmTreeResolver(string $dir): void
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

// ---------------------------------------------------------------------------
// Setup / teardown
// ---------------------------------------------------------------------------

beforeEach(function (): void {
    $this->tempRoots = [];
});

afterEach(function (): void {
    foreach ($this->tempRoots as $root) {
        rmTreeResolver($root);
    }
});

// ---------------------------------------------------------------------------
// resolve(): platform candidate selection
// ---------------------------------------------------------------------------

describe('LibraryPathResolver::resolve() platform candidates', function (): void {

    it('finds the windows candidate (steam_api64.dll) under generated/bin', function (): void {
        $root = makeTempRoot($this, 'bw_res_win_');
        $expected = touchAt($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'steam_api64.dll');

        expect(LibraryPathResolver::resolve($root, 'windows'))->toBe($expected);
    });

    it('finds the linux candidate (libsteam_api.so) under generated/bin', function (): void {
        $root = makeTempRoot($this, 'bw_res_linux_');
        $expected = touchAt($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'libsteam_api.so');

        expect(LibraryPathResolver::resolve($root, 'linux'))->toBe($expected);
    });

    it('finds the darwin candidate (libsteam_api.dylib) under generated/bin', function (): void {
        $root = makeTempRoot($this, 'bw_res_darwin_');
        $expected = touchAt($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'libsteam_api.dylib');

        expect(LibraryPathResolver::resolve($root, 'darwin'))->toBe($expected);
    });

    it('returns null for an unsupported OS family (empty candidates)', function (): void {
        // Even with a matching-looking file present, an unsupported OS yields no
        // candidates and short-circuits to null before any filesystem lookup.
        $root = makeTempRoot($this, 'bw_res_unsup_');
        touchAt($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'libsteam_api.so');

        expect(LibraryPathResolver::resolve($root, 'solaris'))->toBeNull();
    });

});

// ---------------------------------------------------------------------------
// resolve(): search-order locations
// ---------------------------------------------------------------------------

describe('LibraryPathResolver::resolve() search order', function (): void {

    it('returns the generated/bin path when the library lives there', function (): void {
        $root = makeTempRoot($this, 'bw_gen_');
        $expected = touchAt($root.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.libNameFor('linux'));

        expect(LibraryPathResolver::resolve($root, 'linux'))->toBe($expected);
    });

    it('falls back to the consumer project root (the vendor/ parent)', function (): void {
        // Standard Composer layout: <consumerRoot>/vendor/datanana-com/beamworks-php
        $consumerRoot = makeTempRoot($this, 'bw_consumer_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        // No generated/bin lib; drop the DLL next to the consumer's composer.json.
        $expected = touchAt($consumerRoot.DIRECTORY_SEPARATOR.libNameFor('linux'));

        expect(LibraryPathResolver::resolve($pkgRoot, 'linux'))->toBe($expected);
    });

    it('finds the library inside the sdk/ subtree (win64) for windows', function (): void {
        $consumerRoot = makeTempRoot($this, 'bw_sdk_win_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        $expected = touchAt($consumerRoot.DIRECTORY_SEPARATOR.sdkSubPathFor('windows'));

        expect(LibraryPathResolver::resolve($pkgRoot, 'windows'))->toBe($expected);
    });

    it('finds the library inside the sdk/ subtree (linux64) for linux', function (): void {
        $consumerRoot = makeTempRoot($this, 'bw_sdk_linux_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        $expected = touchAt($consumerRoot.DIRECTORY_SEPARATOR.sdkSubPathFor('linux'));

        expect(LibraryPathResolver::resolve($pkgRoot, 'linux'))->toBe($expected);
    });

    it('finds the library inside the sdk/ subtree (bare redistributable_bin) for darwin', function (): void {
        $consumerRoot = makeTempRoot($this, 'bw_sdk_darwin_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        $expected = touchAt($consumerRoot.DIRECTORY_SEPARATOR.sdkSubPathFor('darwin'));

        expect(LibraryPathResolver::resolve($pkgRoot, 'darwin'))->toBe($expected);
    });

    it('returns null when no library is present anywhere', function (): void {
        // Valid consumer layout, but no lib in generated/bin, root, or sdk/.
        $consumerRoot = makeTempRoot($this, 'bw_empty_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        expect(LibraryPathResolver::resolve($pkgRoot, 'linux'))->toBeNull();
    });

});

// ---------------------------------------------------------------------------
// findConsumerRoot()
// ---------------------------------------------------------------------------

describe('LibraryPathResolver::findConsumerRoot()', function (): void {

    it('resolves the standard vendor/datanana-com/beamworks-php layout to the project root', function (): void {
        $consumerRoot = makeTempRoot($this, 'bw_fcr_std_');
        $pkgRoot = $consumerRoot.DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR.'datanana-com'.DIRECTORY_SEPARATOR.'beamworks-php';
        mkdir($pkgRoot, 0777, true);

        expect(LibraryPathResolver::findConsumerRoot($pkgRoot))->toBe($consumerRoot);
    });

    it('walks up to a vendor/ ancestor for a non-standard layout', function (): void {
        // dirname($libraryRoot, 2) is NOT a vendor/ dir here, so the standard
        // branch misses; the walk-up loop then finds the vendor/ sibling above.
        $consumerRoot = makeTempRoot($this, 'bw_fcr_walk_');
        mkdir($consumerRoot.DIRECTORY_SEPARATOR.'vendor', 0777, true);

        // libraryRoot a couple of levels deep, none of whose 2-up is 'vendor'.
        $libraryRoot = $consumerRoot.DIRECTORY_SEPARATOR.'packages'.DIRECTORY_SEPARATOR.'beamworks'.DIRECTORY_SEPARATOR.'src';
        mkdir($libraryRoot, 0777, true);

        expect(LibraryPathResolver::findConsumerRoot($libraryRoot))->toBe($consumerRoot);
    });

    it('returns null when no vendor/ directory exists within five parent levels', function (): void {
        $root = makeTempRoot($this, 'bw_fcr_none_');
        $libraryRoot = $root.DIRECTORY_SEPARATOR.'a'.DIRECTORY_SEPARATOR.'b';
        mkdir($libraryRoot, 0777, true);

        expect(LibraryPathResolver::findConsumerRoot($libraryRoot))->toBeNull();
    });

});
