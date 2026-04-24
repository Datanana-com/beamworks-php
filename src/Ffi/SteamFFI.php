<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Ffi;

final class SteamFFI implements SteamFFIInterface
{
    private static ?self $instance = null;

    private \FFI $ffi;

    private function __construct(\FFI $ffi)
    {
        $this->ffi = $ffi;
    }

    /**
     * Load and return the singleton SteamFFI instance.
     *
     * @param  string|null  $cdefPath  Path to preprocessed cdef header. Defaults to generated/steam_api.cdef.h.
     * @param  string|null  $libPath  Path to the Steam shared library. Auto-resolved if null.
     *
     * @throws \RuntimeException on 32-bit PHP, missing cdef, missing library, or invalid cdef content
     */
    public static function load(?string $cdefPath = null, ?string $libPath = null): self
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        if (PHP_INT_SIZE !== 8) {
            throw new \RuntimeException('SteamFFI requires 64-bit PHP; 32-bit is not supported.');
        }

        $projectRoot = dirname(__DIR__, 2);

        if ($cdefPath === null) {
            $cdefPath = $projectRoot.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'steam_api.cdef.h';
        }

        if (! file_exists($cdefPath)) {
            throw new \RuntimeException("cdef header not found at: {$cdefPath}. Run bin/codegen first.");
        }

        $libPath = self::resolveLibPath($libPath, $projectRoot);

        $preprocessor = new CdefPreprocessor;
        $cdef = $preprocessor->process((string) file_get_contents($cdefPath));
        $violations = $preprocessor->validate($cdef);
        if ($violations !== []) {
            throw new \RuntimeException('cdef contains C++ syntax: '.implode(', ', $violations));
        }

        $ffi = \FFI::cdef($cdef, $libPath);
        self::$instance = new self($ffi);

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
        $instance = new self($ffi);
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
     * Resolve the library path from explicit arg, environment, or platform auto-detection.
     *
     * @throws \RuntimeException if the library cannot be located
     */
    private static function resolveLibPath(?string $libPath, string $projectRoot): string
    {
        if ($libPath !== null) {
            if (! file_exists($libPath)) {
                throw new \RuntimeException(
                    "Steam library not found at: {$libPath}. Check the path or run bin/sync-sdk.",
                );
            }

            return $libPath;
        }

        $envPath = getenv('STEAMWORKS_LIB_PATH');
        if ($envPath !== false && $envPath !== '') {
            return $envPath;
        }

        $detected = self::detectLibPath($projectRoot);
        if ($detected === null) {
            throw new \RuntimeException(
                'Steam library not found. Set STEAMWORKS_LIB_PATH or run bin/sync-sdk.',
            );
        }

        return $detected;
    }

    /** Return the platform-appropriate library path under generated/bin/, or null if absent. */
    private static function detectLibPath(string $projectRoot): ?string
    {
        $binDir = $projectRoot.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin';
        $map = [
            'linux' => $binDir.DIRECTORY_SEPARATOR.'libsteam_api.so',
            'windows' => $binDir.DIRECTORY_SEPARATOR.'steam_api64.dll',
            'darwin' => $binDir.DIRECTORY_SEPARATOR.'libsteam_api.dylib',
        ];
        $os = strtolower(PHP_OS_FAMILY);
        $candidate = $map[$os] ?? null;

        return ($candidate !== null && file_exists($candidate)) ? $candidate : null;
    }
}
