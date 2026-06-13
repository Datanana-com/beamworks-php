<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Opaque handle to a UGC catalog query in flight
 * (ISteamUGC Create*Query* → SendQueryUGCRequest → Get*Result → ReleaseQueryUGCRequest).
 *
 * $value is a uint64 (UGCQueryHandle_t) surfaced as a wraparound int — treat it
 * as opaque (equality / pass-through only, never math). The invalid sentinel
 * k_UGCQueryHandleInvalid (0xffffffffffffffff) reads back as -1.
 */
final readonly class UgcQueryHandle
{
    public function __construct(public int $value) {}

    public function isValid(): bool
    {
        return $this->value !== -1;
    }
}
