<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Codegen;

final class TypeMap
{
    private const DIRECT = [
        'bool'           => 'uint8_t',
        'CSteamID'       => 'uint64_t',
        'CGameID'        => 'uint64_t',
        'uint64_steamid' => 'uint64_t',
        'uint64_gameid'  => 'uint64_t',
    ];

    public static function resolve(string $type): string
    {
        $trimmed = trim($type);

        // C++ reference -> pointer
        if (str_contains($trimmed, '&')) {
            return self::resolve(str_replace('&', '*', $trimmed));
        }

        // C++ interface pointer -> void *
        if (self::isCppInterfacePointer($trimmed)) {
            return 'void *';
        }

        // Direct token substitution (whole word match)
        foreach (self::DIRECT as $from => $to) {
            // Use word boundary replacement to avoid partial matches
            $replaced = preg_replace('/\b' . preg_quote($from, '/') . '\b/', $to, $trimmed);
            if ($replaced !== $trimmed) {
                return $replaced;
            }
        }

        return $trimmed;
    }

    public static function isCppInterfacePointer(string $type): bool
    {
        // Matches types like "ISteamUser *", "ISteamFriends *", etc.
        return (bool) preg_match('/\bISteam\w+\s*\*/', trim($type));
    }
}
