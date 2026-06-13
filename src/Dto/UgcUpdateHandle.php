<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Opaque handle to a Workshop item update in progress
 * (ISteamUGC StartItemUpdate → SetItem* → SubmitItemUpdate).
 *
 * $value is a uint64 (UGCUpdateHandle_t) surfaced as a wraparound int — treat it
 * as opaque (equality / pass-through only, never math). The invalid sentinel
 * k_UGCUpdateHandleInvalid (0xffffffffffffffff) reads back as -1.
 */
final readonly class UgcUpdateHandle
{
    public function __construct(public int $value) {}

    public function isValid(): bool
    {
        return $this->value !== -1;
    }
}
