<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Ffi;

/**
 * Platform-aware Steamworks shared-library locator.
 *
 * Split out of SteamFFI so the OS-family arms, the sdk/ subtree search, and the
 * vendor walk-up can be exercised in unit tests without a live FFI extension or
 * the real repo layout. The OS family is injected rather than read from
 * PHP_OS_FAMILY so every platform branch is reachable on any host.
 */
final class LibraryPathResolver
{
    /**
     * Return the platform-appropriate library path, or null if not found.
     *
     * @param  string  $projectRoot  Library root (this package's own root).
     * @param  string  $os  Lower-case OS family (e.g. 'windows', 'linux', 'darwin').
     *
     * Search order:
     *   1. generated/bin/  — populated by bin/sync-sdk (library-local, dev/CI)
     *   2. Consumer project root — user drops the DLL next to their composer.json
     *   3. Consumer project root sdk/ subtree — common SDK directory structure
     */
    public static function resolve(string $projectRoot, string $os): ?string
    {
        $candidates = match ($os) {
            'windows' => ['steam_api64.dll'],
            'linux' => ['libsteam_api.so'],
            'darwin' => ['libsteam_api.dylib'],
            default => [],
        };

        if ($candidates === []) {
            return null;
        }

        $lib = $candidates[0];

        // 1. generated/bin/ (populated by bin/sync-sdk)
        $fromGenerated = $projectRoot.DIRECTORY_SEPARATOR.'generated'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.$lib;
        if (file_exists($fromGenerated)) {
            return $fromGenerated;
        }

        // 2 & 3. Consumer project root (5 levels up when installed via Composer:
        //        vendor/datanana-com/beamworks-php/src/Ffi → project root)
        $consumerRoot = self::findConsumerRoot($projectRoot);
        if ($consumerRoot !== null) {
            // 2. DLL directly in consumer project root
            $fromRoot = $consumerRoot.DIRECTORY_SEPARATOR.$lib;
            if (file_exists($fromRoot)) {
                return $fromRoot;
            }

            // 3. Inside sdk/ subtree (redistributable_bin layout)
            $sdkSubPaths = match ($os) {
                'windows' => ['sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.'win64'.DIRECTORY_SEPARATOR.$lib],
                'linux' => ['sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.'linux64'.DIRECTORY_SEPARATOR.$lib],
                'darwin' => ['sdk'.DIRECTORY_SEPARATOR.'redistributable_bin'.DIRECTORY_SEPARATOR.$lib],
                default => [],
            };
            foreach ($sdkSubPaths as $sub) {
                $path = $consumerRoot.DIRECTORY_SEPARATOR.$sub;
                if (file_exists($path)) {
                    return $path;
                }
            }
        }

        return null;
    }

    /**
     * Walk up from the library root to find the consumer project root
     * (the directory that contains the vendor/ folder).
     * Returns null if not installed via Composer or the structure is unexpected.
     */
    public static function findConsumerRoot(string $libraryRoot): ?string
    {
        // Standard Composer layout: vendor/datanana-com/beamworks-php
        $candidate = dirname($libraryRoot, 2); // vendor/
        $parent = dirname($candidate);       // project root

        if (is_dir($candidate) && basename($candidate) === 'vendor' && is_dir($parent)) {
            return $parent;
        }

        // Non-standard vendor-dir: walk up looking for a vendor/ sibling
        $dir = $libraryRoot;
        for ($i = 0; $i < 5; $i++) {
            $dir = dirname($dir);
            if (is_dir($dir.DIRECTORY_SEPARATOR.'vendor')) {
                return $dir;
            }
        }

        return null;
    }
}
