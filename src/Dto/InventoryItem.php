<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * One item instance from a Steam Inventory result (SteamItemDetails_t).
 *
 * $itemId is a SteamItemInstanceID_t (uint64) — treat it as an opaque handle.
 * Values above PHP_INT_MAX surface as a wraparound (possibly negative) int; do
 * not do arithmetic on it, only equality / pass-through.
 */
final readonly class InventoryItem
{
    public function __construct(
        public int $itemId,
        public int $definitionId,
        public int $quantity,
        public int $flags,
    ) {}

    /** k_ESteamItemNoTrade — item cannot be traded or sold. */
    public function isNoTrade(): bool
    {
        return ($this->flags & 1) !== 0;
    }

    /** k_ESteamItemRemoved — item was destroyed/consumed and is reported for the last time. */
    public function isRemoved(): bool
    {
        return ($this->flags & 256) !== 0;
    }

    /** k_ESteamItemConsumed — item quantity was decreased by this result. */
    public function isConsumed(): bool
    {
        return ($this->flags & 512) !== 0;
    }
}
