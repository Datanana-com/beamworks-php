<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Handle to an async Steam Inventory result (SteamInventoryResult_t).
 *
 * Returned synchronously by Inventory queries/mutations; the underlying data is
 * ready only once Inventory::getResultStatus() reports EResult::OK (a
 * SteamInventoryResultReady_t callback fires on completion). The caller MUST
 * release it via Inventory::destroyResult().
 */
final readonly class InventoryResultHandle
{
    /** k_SteamInventoryResultInvalid */
    private const INVALID = -1;

    public function __construct(public int $handle) {}

    public function isValid(): bool
    {
        return $this->handle !== self::INVALID;
    }
}
