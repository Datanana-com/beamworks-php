<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Ffi;

use DatananaCom\BeamworksPhp\Exception\SteamCdefException;
use DatananaCom\BeamworksPhp\Exception\SteamLibraryNotFoundException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class SteamFFI implements SteamFFIInterface
{
    private static ?self $instance = null;

    private \FFI $ffi;

    private function __construct(\FFI $ffi, private readonly LoggerInterface $logger)
    {
        $this->ffi = $ffi;
    }

    /**
     * Load and return the singleton SteamFFI instance.
     *
     * @param  string|null  $cdefPath  Path to preprocessed cdef header. Defaults to generated/steam_api.cdef.h.
     * @param  string|null  $libPath  Path to the Steam shared library. Auto-resolved if null.
     *
     * @throws SteamLibraryNotFoundException on 32-bit PHP or missing library
     * @throws SteamCdefException on missing or invalid cdef header
     */
    public static function load(
        ?string $cdefPath = null,
        ?string $libPath = null,
        ?LoggerInterface $logger = null,
    ): self {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $logger ??= new NullLogger;

        if (PHP_INT_SIZE !== 8) {
            throw new SteamLibraryNotFoundException('SteamFFI requires 64-bit PHP; 32-bit is not supported.');
        }

        $projectRoot = dirname(__DIR__, 2);

        if ($cdefPath === null) {
            $cdefPath = $projectRoot.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'steam_api.cdef.h';
        }

        if (! file_exists($cdefPath)) {
            throw new SteamCdefException(
                "cdef header not found at: {$cdefPath}. This file ships with the package — "
                .'reinstall via Composer, or run bin/codegen if developing beamworks-php from source.',
            );
        }

        $libPath = self::resolveLibPath($libPath, $projectRoot, $logger);

        $preprocessor = new CdefPreprocessor;
        $cdef = $preprocessor->process((string) file_get_contents($cdefPath));
        $violations = $preprocessor->validate($cdef);
        if ($violations !== []) {
            $logger->error('cdef C++ syntax violations: {violations}', ['violations' => implode(', ', $violations)]);
            throw new SteamCdefException('cdef contains C++ syntax: '.implode(', ', $violations));
        }

        $ffi = \FFI::cdef($cdef, $libPath);
        $logger->debug('SteamFFI cdef loaded');
        self::$instance = new self($ffi, $logger);

        return self::$instance;
    }

    /** @internal Reset the singleton (for testing only) */
    public static function reset(): void
    {
        self::$instance = null;
    }

    /**
     * Wrap an existing \FFI instance (for contract / unit testing only).
     * Bypasses all file loading and lib resolution.
     *
     * @internal
     */
    public static function wrap(\FFI $ffi): self
    {
        $instance = new self($ffi, new NullLogger);
        self::$instance = $instance;

        return $instance;
    }

    /** Call a flat Steam function by name. */
    public function call(string $fn, mixed ...$args): mixed
    {
        return ($this->ffi->$fn)(...$args);
    }

    /** Raw FFI handle escape hatch — use only when the typed wrappers fall short. */
    public function ffi(): object
    {
        return $this->ffi;
    }

    /** Allocate a new CData value of the given C type (wraps ffi()->new()). */
    public function newCdata(string $type): mixed
    {
        return $this->ffi->new($type);
    }

    /** Return a pointer to the given CData value (wraps \FFI::addr()). */
    public function addr(mixed $cdata): mixed
    {
        return \FFI::addr($cdata);
    }

    /** Convert a C string buffer to a PHP string (wraps \FFI::string()). */
    public function toString(mixed $cdata): string
    {
        // PHP FFI may auto-convert const char* returns to PHP strings;
        // handle both CData pointers and already-converted strings.
        if (is_string($cdata)) {
            return $cdata;
        }

        return \FFI::string($cdata);
    }

    /**
     * Allocate a char[] buffer and copy the bytes in (wraps \FFI::memcpy).
     * char[0] is illegal in FFI, so empty payloads still get a 1-byte buffer;
     * callers pass the real length (0) to the C function separately.
     */
    public function newBuffer(string $bytes): mixed
    {
        $len = strlen($bytes);
        $buffer = $this->ffi->new('char['.max(1, $len).']');
        if ($len > 0) {
            \FFI::memcpy($buffer, $bytes, $len);
        }

        return $buffer;
    }

    /** Read exactly $length bytes from a buffer, NUL-safe (wraps \FFI::string()). */
    public function readBytes(mixed $cdata, int $length): string
    {
        if ($length <= 0) {
            return '';
        }

        return \FFI::string($cdata, $length);
    }

    /**
     * Resolve the library path from explicit arg, environment, or platform auto-detection.
     *
     * @throws SteamLibraryNotFoundException if the library cannot be located
     */
    private static function resolveLibPath(?string $libPath, string $projectRoot, LoggerInterface $logger): string
    {
        if ($libPath !== null) {
            if (! file_exists($libPath)) {
                throw new SteamLibraryNotFoundException(
                    "Steam library not found at: {$libPath}. Check the path, or drop the redistributable "
                    .'(steam_api64.dll on Windows, libsteam_api.so on Linux) next to your composer.json '
                    .'or point STEAMWORKS_LIB_PATH at it.',
                );
            }

            $logger->debug('Steam library resolved: {path}', ['path' => $libPath]);

            return $libPath;
        }

        $envPath = getenv('STEAMWORKS_LIB_PATH');
        if ($envPath !== false && $envPath !== '') {
            $logger->debug('Steam library resolved via STEAMWORKS_LIB_PATH: {path}', ['path' => $envPath]);

            return $envPath;
        }

        $detected = self::detectLibPath($projectRoot);
        if ($detected === null) {
            throw new SteamLibraryNotFoundException(
                'Steam library not found. Drop the redistributable in your project root '.
                '(steam_api64.dll on Windows, libsteam_api.so on Linux), or set the STEAMWORKS_LIB_PATH env var.',
            );
        }

        $logger->debug('Steam library resolved via auto-detection: {path}', ['path' => $detected]);

        return $detected;
    }

    /**
     * Return the platform-appropriate library path, or null if not found.
     *
     * Thin delegate to {@see LibraryPathResolver::resolve()}; the resolver holds
     * the testable detection logic (OS family injected so every platform arm is
     * reachable in unit tests).
     */
    private static function detectLibPath(string $projectRoot): ?string
    {
        return LibraryPathResolver::resolve($projectRoot, strtolower(PHP_OS_FAMILY));
    }
}
