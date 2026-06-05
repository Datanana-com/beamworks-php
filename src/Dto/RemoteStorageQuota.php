<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Steam Cloud storage quota for the current app, as returned by
 * RemoteStorage::getQuota().
 */
final readonly class RemoteStorageQuota
{
    public function __construct(
        public int $totalBytes,
        public int $availableBytes,
    ) {}

    /** Bytes currently consumed (total minus available). */
    public function usedBytes(): int
    {
        return $this->totalBytes - $this->availableBytes;
    }
}
