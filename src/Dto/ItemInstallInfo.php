<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * On-disk install details for a subscribed Workshop item
 * (from Ugc::getItemInstallInfo()).
 *
 * $folder is read into a fixed 1024-byte buffer; paths longer than that are
 * truncated (the flat API offers no size renegotiation for this call).
 * $sizeOnDisk is a uint64 surfaced as a wraparound int — treat as opaque.
 */
final readonly class ItemInstallInfo
{
    public function __construct(
        public int $sizeOnDisk,
        public string $folder,
        public int $timestamp,
    ) {}
}
