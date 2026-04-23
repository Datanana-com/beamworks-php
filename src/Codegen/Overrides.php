<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Codegen;

final class Overrides
{
    /**
     * Flat function names to exclude from codegen output.
     * Add deprecated, Valve-internal, or layout-unsafe functions here.
     *
     * @var array<string>
     */
    private const EXCLUDED_FUNCTIONS = [
        // Example: 'SteamAPI_ISteamClient_GetISteamGenericInterface',
    ];

    /**
     * Struct names where JSON field layout disagrees with binary reality.
     *
     * @var array<string>
     */
    private const EXCLUDED_STRUCTS = [
        // Example: 'SteamNetworkPingLocation_t',
    ];

    public static function isFunctionExcluded(string $flatName): bool
    {
        return in_array($flatName, self::EXCLUDED_FUNCTIONS, true);
    }

    public static function isStructExcluded(string $structName): bool
    {
        return in_array($structName, self::EXCLUDED_STRUCTS, true);
    }
}
