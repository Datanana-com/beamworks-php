<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Progress of an in-flight Workshop item update (Ugc::getItemUpdateProgress()).
 *
 * $status is the raw EItemUpdateStatus int (0 = Invalid, i.e. no update running;
 * 1..5 = preparing/uploading/committing). $bytesTotal is 0 until Steam knows the
 * upload size; progressFraction() guards that. Byte counts are uint64 read as
 * PHP ints (only wrap past ~8 EB — never for real uploads).
 */
final readonly class ItemUpdateProgress
{
    public function __construct(
        public int $status,
        public int $bytesProcessed,
        public int $bytesTotal,
    ) {}

    /** True while an update is actively running (status is not Invalid). */
    public function isUpdating(): bool
    {
        return $this->status !== 0;
    }

    /** Upload progress in the range 0.0–1.0 (0.0 while the total is unknown). */
    public function progressFraction(): float
    {
        return $this->bytesTotal > 0 ? $this->bytesProcessed / $this->bytesTotal : 0.0;
    }
}
