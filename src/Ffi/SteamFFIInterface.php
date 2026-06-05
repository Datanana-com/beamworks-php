<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Ffi;

interface SteamFFIInterface
{
    public function call(string $fn, mixed ...$args): mixed;

    /**
     * Escape hatch — returns the underlying \FFI instance.
     * Never call this from outside SteamFFI itself.
     *
     * @return object \FFI at runtime
     */
    public function ffi(): object;

    /**
     * Allocate a new CData object of the given C type declaration.
     * Wraps ffi()->new() so callers never reference \FFI directly.
     */
    public function newCdata(string $type): mixed;

    /**
     * Return a pointer to the given CData value.
     * Wraps \FFI::addr().
     */
    public function addr(mixed $cdata): mixed;

    /**
     * Convert a C string buffer (char * or char[N]) to a PHP string.
     * Wraps \FFI::string().
     */
    public function toString(mixed $cdata): string;

    /**
     * Allocate a C char buffer and copy the given bytes into it. The result is a
     * CData char[] that decays to a char* / void* when passed as a call argument.
     * Binary-safe — NUL bytes in $bytes are preserved. Use for void* in-params.
     */
    public function newBuffer(string $bytes): mixed;

    /**
     * Read exactly $length bytes from a C buffer into a PHP string.
     * Binary-safe — unlike toString() this does NOT stop at the first NUL byte.
     */
    public function readBytes(mixed $cdata, int $length): string;
}
