<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Live download progress for a Workshop item (from Ugc::getItemDownloadInfo()).
 *
 * $bytesTotal is 0 until Steam knows the download size; the helpers guard that.
 * Both are real byte quantities (safe to compare/divide); they are uint64 read as
 * PHP ints, which would only wrap past ~8 EB — never for real Workshop content.
 */
final readonly class ItemDownloadInfo
{
    public function __construct(
        public int $bytesDownloaded,
        public int $bytesTotal,
    ) {}

    /** Download progress in the range 0.0–1.0 (0.0 while the total is unknown). */
    public function progressFraction(): float
    {
        return $this->bytesTotal > 0 ? $this->bytesDownloaded / $this->bytesTotal : 0.0;
    }

    public function isComplete(): bool
    {
        return $this->bytesTotal > 0 && $this->bytesDownloaded >= $this->bytesTotal;
    }
}
