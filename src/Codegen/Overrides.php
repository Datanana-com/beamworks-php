<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Codegen;

final class Overrides
{
    /**
     * Flat function names to exclude from codegen output.
     * Add deprecated, Valve-internal, or layout-unsafe functions here.
     *
     * @var list<string>
     */
    private const EXCLUDED_FUNCTIONS = [
        // Requires Sony DualSense ScePadTriggerEffectParam type not in Steam SDK JSON
        'SteamAPI_ISteamInput_SetDualSenseTriggerEffect',
    ];

    /**
     * Struct names where JSON field layout disagrees with binary reality.
     *
     * @var list<string>
     */
    private const EXCLUDED_STRUCTS = [];

    public static function isFunctionExcluded(string $flatName): bool
    {
        // @phpstan-ignore-next-line (list is intentionally empty until populated)
        return in_array($flatName, self::EXCLUDED_FUNCTIONS, true);
    }

    public static function isStructExcluded(string $structName): bool
    {
        // @phpstan-ignore-next-line (list is intentionally empty until populated)
        return in_array($structName, self::EXCLUDED_STRUCTS, true);
    }
}
