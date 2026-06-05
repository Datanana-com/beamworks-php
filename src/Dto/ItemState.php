<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Decoded EItemState bitflags for a Workshop item (from Ugc::getItemState()).
 *
 * A backed enum cannot represent combined flags (e.g. Subscribed|Installed), so
 * this is a value object with bit-test helpers — mirroring InventoryItem.
 */
final readonly class ItemState
{
    public function __construct(public int $bitfield) {}

    public function isSubscribed(): bool
    {
        return ($this->bitfield & 1) !== 0;
    }

    public function isLegacyItem(): bool
    {
        return ($this->bitfield & 2) !== 0;
    }

    public function isInstalled(): bool
    {
        return ($this->bitfield & 4) !== 0;
    }

    public function needsUpdate(): bool
    {
        return ($this->bitfield & 8) !== 0;
    }

    public function isDownloading(): bool
    {
        return ($this->bitfield & 16) !== 0;
    }

    public function isDownloadPending(): bool
    {
        return ($this->bitfield & 32) !== 0;
    }

    public function isDisabledLocally(): bool
    {
        return ($this->bitfield & 64) !== 0;
    }
}
