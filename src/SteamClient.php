<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp;

use DatananaCom\BeamworksPhp\Ffi\SteamFFI;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class SteamClient
{
    private static bool $initialized = false;

    private static ?SteamFFIInterface $ffi = null;

    private function __construct() {}

    /**
     * Initialize the Steam API.
     *
     * Writes steam_appid.txt to CWD if not present (dev convenience).
     * Calls SteamAPI_InitFlat. Registers shutdown hook for SteamAPI_Shutdown.
     *
     * @throws \RuntimeException if Steam init fails
     */
    public static function init(int $appId, ?SteamFFIInterface $ffi = null): void
    {
        if (self::$initialized) {
            return;
        }

        $ffi = $ffi ?? SteamFFI::load();
        self::$ffi = $ffi;

        $appIdFile = getcwd() . DIRECTORY_SEPARATOR . 'steam_appid.txt';
        if (!file_exists($appIdFile)) {
            file_put_contents($appIdFile, (string) $appId);
        }

        $errMsg = $ffi->newCdata('char[1024]');
        $result = $ffi->call('SteamAPI_InitFlat', $ffi->addr($errMsg));

        // ESteamAPIInitResult: 0 = k_ESteamAPIInitResult_OK
        if ($result !== 0) {
            $msg = $ffi->toString($errMsg);
            throw new \RuntimeException("SteamAPI_InitFlat failed: {$msg}");
        }

        register_shutdown_function(static function (): void {
            self::shutdown();
        });

        $ffi->call('SteamAPI_ManualDispatch_Init');

        self::$initialized = true;
    }

    /**
     * Shut down the Steam API explicitly.
     * Safe to call multiple times (idempotent).
     */
    public static function shutdown(): void
    {
        if (!self::$initialized) {
            return;
        }

        self::$ffi?->call('SteamAPI_Shutdown');
        self::$initialized = false;
        self::$ffi = null;
    }

    /**
     * Check if app is launched via Steam; exit(0) if Steam needs to relaunch it.
     * Returns false normally (app was launched correctly).
     */
    public static function restartAppIfNecessary(int $appId, ?SteamFFIInterface $ffi = null): bool
    {
        $ffi = $ffi ?? SteamFFI::load();
        $result = $ffi->call('SteamAPI_RestartAppIfNecessary', $appId);

        if ($result !== 0) {
            exit(0);
        }

        return false;
    }

    /** @internal for testing */
    public static function reset(): void
    {
        self::$initialized = false;
        self::$ffi = null;
    }
}
