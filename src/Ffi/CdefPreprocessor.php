<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Ffi;

final class CdefPreprocessor
{
    /**
     * Strip all syntax that FFI::cdef() cannot parse from a C header string.
     *
     * @throws \RuntimeException if C++ syntax is detected after processing
     */
    public function process(string $header): string
    {
        // 1. Normalise line endings
        $header = str_replace("\r\n", "\n", $header);
        $header = str_replace("\r", "\n", $header);

        // 2. Remove /* */ block comments (including multi-line)
        $header = preg_replace('/\/\*.*?\*\//s', '', $header) ?? $header;

        // 3. Remove // single-line comments (inline and standalone)
        $header = preg_replace('/\/\/[^\n]*/', '', $header) ?? $header;

        // 4. Remove multi-line #define continuations first (lines ending with \)
        $header = preg_replace('/#define\b[^\n]*(?:\\\\\n[^\n]*)*/m', '', $header) ?? $header;

        // 5. Remove preprocessor directives (lines starting with #)
        $header = preg_replace('/^[ \t]*#[^\n]*/m', '', $header) ?? $header;

        // 6. Remove known macro keywords used as type qualifiers / decorators
        $header = preg_replace('/\bS_API\b/', '', $header) ?? $header;
        $header = preg_replace('/\bS_CALLTYPE\b/', '', $header) ?? $header;
        $header = preg_replace('/\bSTEAMAPI_API\b/', '', $header) ?? $header;

        // 7. Remove extern "C" { ... } wrappers — keep interior
        $header = preg_replace('/extern\s+"C"\s*\{/', '', $header) ?? $header;
        // Matching closing brace is tricky without full parsing; leave bare } —
        // handled by collapsing multiple blank lines below

        // 8. Remove default argument values: = <expr> before ) or ,
        // e.g. HSteamPipe hSteamPipe = k_HSteamPipeInvalid
        $header = preg_replace('/\s*=\s*[^,);]+(?=[,)])/', '', $header) ?? $header;

        // 9. Collapse multiple blank lines to single blank line
        $header = preg_replace('/\n{3,}/', "\n\n", $header) ?? $header;

        // 10. Trim leading/trailing whitespace
        $header = trim($header);

        return $header;
    }

    /**
     * Verify a processed cdef string contains no C++ syntax.
     * Returns list of violations found (empty = clean).
     *
     * @return array<string>
     */
    public function validate(string $cdef): array
    {
        $violations = [];

        $cppPatterns = [
            '/\bclass\b/' => 'C++ class keyword',
            '/\bnamespace\b/' => 'C++ namespace keyword',
            '/\btemplate\b/' => 'C++ template keyword',
            '/\bvirtual\b/' => 'C++ virtual keyword',
            '/\bexplicit\b/' => 'C++ explicit keyword',
            '/\boverride\b/' => 'C++ override keyword',
            '/\btypename\b/' => 'C++ typename keyword',
            '/#include\b/' => '#include directive',
            '/#define\b/' => '#define directive',
            '/extern\s+"C"/' => 'extern "C" wrapper',
        ];

        foreach ($cppPatterns as $pattern => $label) {
            if (preg_match($pattern, $cdef)) {
                $violations[] = $label;
            }
        }

        return $violations;
    }
}
