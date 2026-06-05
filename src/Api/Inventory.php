<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\InventoryItem;
use DatananaCom\BeamworksPhp\Dto\InventoryResultHandle;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EResult;

/**
 * Typed wrapper for the Steam Inventory service (ISteamInventory).
 *
 * Scope is the client read flow plus item definitions and the common consume
 * mutation. Microtransactions, property updates, exchange/transfer/trade,
 * serialize/deserialize, and promo-eligibility are intentionally out of scope.
 *
 * Async model: queries/mutations return a {@see InventoryResultHandle}
 * synchronously, but the data is ready only once getResultStatus() reports
 * EResult::OK (a SteamInventoryResultReady_t callback fires on completion —
 * subscribe via the SteamCallbackEvent pump, or poll getResultStatus()). This
 * is NOT the SteamAPICall_t / CallResult model, so there is no await().
 *
 * Every handle-returning method allocates a result the caller MUST release with
 * destroyResult() — these are not garbage collected by Steam.
 */
final class Inventory
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamInventory_v003');
    }

    /**
     * Request the full inventory. Returns a result handle (caller must
     * destroyResult() it), or null if the request could not be started.
     */
    public function getAllItems(): ?InventoryResultHandle
    {
        $out = $this->ffi->newCdata('SteamInventoryResult_t');
        $ok = $this->ffi->call('SteamAPI_ISteamInventory_GetAllItems', $this->self, $this->ffi->addr($out));
        if ($ok === 0) {
            return null;
        }

        return new InventoryResultHandle((int) $out->cdata);
    }

    /**
     * Request a specific set of item instances by id.
     *
     * @param  list<int>  $instanceIds  SteamItemInstanceID_t values
     */
    public function getItemsByID(array $instanceIds): ?InventoryResultHandle
    {
        $count = count($instanceIds);
        $ids = null;
        if ($count > 0) {
            $ids = $this->ffi->newCdata("SteamItemInstanceID_t[{$count}]");
            $i = 0;
            foreach ($instanceIds as $id) {
                $ids[$i++] = $id;
            }
        }

        $out = $this->ffi->newCdata('SteamInventoryResult_t');
        $ok = $this->ffi->call('SteamAPI_ISteamInventory_GetItemsByID', $this->self, $this->ffi->addr($out), $ids, $count);
        if ($ok === 0) {
            return null;
        }

        return new InventoryResultHandle((int) $out->cdata);
    }

    /**
     * Status of a result handle. EResult::Pending until the result is ready.
     *
     * @throws SteamException if Steam returns a status code outside the known
     *                        EResult set (a cdef/SDK mismatch — never expected).
     */
    public function getResultStatus(InventoryResultHandle $handle): EResult
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamInventory_GetResultStatus', $this->self, $handle->handle);

        return EResult::tryFrom($raw)
            ?? throw new SteamException("GetResultStatus returned an unknown EResult: {$raw}");
    }

    /**
     * Items in a ready result.
     * Returns null if the result is not ready (pending/invalid); an empty array
     * for a ready-but-empty inventory; otherwise the list of items.
     *
     * @return list<InventoryItem>|null
     */
    public function getResultItems(InventoryResultHandle $handle): ?array
    {
        $size = $this->ffi->newCdata('uint32_t');

        // Size query: a NULL items array asks Steam to report only the count.
        $ok = $this->ffi->call(
            'SteamAPI_ISteamInventory_GetResultItems',
            $this->self,
            $handle->handle,
            null,
            $this->ffi->addr($size),
        );
        if ($ok === 0) {
            return null; // not ready / invalid handle
        }

        $count = (int) $size->cdata;
        if ($count === 0) {
            return [];
        }

        $array = $this->ffi->newCdata("SteamItemDetails_t[{$count}]");
        $ok = $this->ffi->call(
            'SteamAPI_ISteamInventory_GetResultItems',
            $this->self,
            $handle->handle,
            $array,
            $this->ffi->addr($size),
        );
        if ($ok === 0) {
            return null;
        }

        $items = [];
        for ($i = 0; $i < $count; $i++) {
            $items[] = new InventoryItem(
                (int) $array[$i]->m_itemId,
                (int) $array[$i]->m_iDefinition,
                (int) $array[$i]->m_unQuantity,
                (int) $array[$i]->m_unFlags,
            );
        }

        return $items;
    }

    /** Server time the result was generated, as a Unix epoch timestamp (seconds). */
    public function getResultTimestamp(InventoryResultHandle $handle): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamInventory_GetResultTimestamp', $this->self, $handle->handle);
    }

    /** Verify a result belongs to the expected user (e.g. when received from a peer). */
    public function checkResultSteamID(InventoryResultHandle $handle, int $steamId): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInventory_CheckResultSteamID', $this->self, $handle->handle, $steamId) !== 0;
    }

    /** Release a result handle. Always call this once done with a handle. */
    public function destroyResult(InventoryResultHandle $handle): void
    {
        $this->ffi->call('SteamAPI_ISteamInventory_DestroyResult', $this->self, $handle->handle);
    }

    /** Load item definitions from Steam. Result arrives via SteamInventoryDefinitionUpdate_t. */
    public function loadItemDefinitions(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInventory_LoadItemDefinitions', $this->self) !== 0;
    }

    /**
     * All known item-definition ids. Empty array if definitions are not loaded.
     *
     * @return list<int> SteamItemDef_t values
     */
    public function getItemDefinitionIds(): array
    {
        $size = $this->ffi->newCdata('uint32_t');
        $ok = $this->ffi->call('SteamAPI_ISteamInventory_GetItemDefinitionIDs', $this->self, null, $this->ffi->addr($size));
        if ($ok === 0) {
            return [];
        }

        $count = (int) $size->cdata;
        if ($count === 0) {
            return [];
        }

        $array = $this->ffi->newCdata("SteamItemDef_t[{$count}]");
        $ok = $this->ffi->call('SteamAPI_ISteamInventory_GetItemDefinitionIDs', $this->self, $array, $this->ffi->addr($size));
        if ($ok === 0) {
            return [];
        }

        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = (int) $array[$i];
        }

        return $ids;
    }

    /**
     * A named property of an item definition (e.g. "name", "tradable").
     * Returns null if the property is unset/unknown.
     */
    public function getItemDefinitionProperty(int $definitionId, string $name): ?string
    {
        $size = $this->ffi->newCdata('uint32_t');
        $ok = $this->ffi->call(
            'SteamAPI_ISteamInventory_GetItemDefinitionProperty',
            $this->self,
            $definitionId,
            $name,
            null,
            $this->ffi->addr($size),
        );
        if ($ok === 0) {
            return null;
        }

        $bufferSize = (int) $size->cdata; // includes the NUL terminator
        if ($bufferSize <= 0) {
            return '';
        }

        $buffer = $this->ffi->newCdata("char[{$bufferSize}]");
        $ok = $this->ffi->call(
            'SteamAPI_ISteamInventory_GetItemDefinitionProperty',
            $this->self,
            $definitionId,
            $name,
            $buffer,
            $this->ffi->addr($size),
        );
        if ($ok === 0) {
            return null;
        }

        return $this->ffi->toString($buffer);
    }

    /**
     * Consume (decrement) an owned item. Returns a result handle (caller must
     * destroyResult() it), or null if the request could not be started.
     */
    public function consumeItem(int $itemInstanceId, int $quantity): ?InventoryResultHandle
    {
        $out = $this->ffi->newCdata('SteamInventoryResult_t');
        $ok = $this->ffi->call('SteamAPI_ISteamInventory_ConsumeItem', $this->self, $this->ffi->addr($out), $itemInstanceId, $quantity);
        if ($ok === 0) {
            return null;
        }

        return new InventoryResultHandle((int) $out->cdata);
    }
}
