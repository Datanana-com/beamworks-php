<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Inventory;
use DatananaCom\BeamworksPhp\Dto\InventoryItem;
use DatananaCom\BeamworksPhp\Dto\InventoryResultHandle;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\EResult;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeInventoryFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
{
    return new class($overrides, $cdataValues) implements SteamFFIInterface
    {
        public array $calls = [];

        private int $cdataCallCount = 0;

        public function __construct(
            private array $overrides,
            private array $cdataValues,
        ) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];

            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamInventory_v003' => 'mock_self_ptr',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            $value = $this->cdataValues[$this->cdataCallCount] ?? 0;
            $this->cdataCallCount++;

            return (object) ['cdata' => $value];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return is_string($cdata) ? $cdata : '';
        }

        public function newBuffer(string $bytes): mixed
        {
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

/** @param array<int, array{fn: string, args: array<int, mixed>}> $calls */
function invCall(array $calls, string $fn): ?array
{
    return array_values(array_filter($calls, fn ($c) => $c['fn'] === $fn))[0] ?? null;
}

describe('Inventory', function () {
    describe('getAllItems()', function () {
        it('returns a valid handle from the out-param', function () {
            $ffi = makeInventoryFfi(
                overrides: ['SteamAPI_ISteamInventory_GetAllItems' => fn () => 1],
                cdataValues: [7],
            );
            $handle = (new Inventory($ffi))->getAllItems();

            expect($handle)->toBeInstanceOf(InventoryResultHandle::class)
                ->and($handle->handle)->toBe(7)
                ->and($handle->isValid())->toBeTrue();
        });

        it('returns null when the request cannot start', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetAllItems' => fn () => 0]);
            expect((new Inventory($ffi))->getAllItems())->toBeNull();
        });
    });

    describe('getResultStatus()', function () {
        it('maps the raw EResult int to the enum (OK)', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetResultStatus' => fn () => 1]);
            expect((new Inventory($ffi))->getResultStatus(new InventoryResultHandle(7)))->toBe(EResult::OK);
        });

        it('reports Pending until the result is ready', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetResultStatus' => fn () => 22]);
            expect((new Inventory($ffi))->getResultStatus(new InventoryResultHandle(7)))->toBe(EResult::Pending);
        });
    });

    describe('getResultItems()', function () {
        it('returns null when the result is not ready (size query fails)', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetResultItems' => fn () => 0]);
            expect((new Inventory($ffi))->getResultItems(new InventoryResultHandle(7)))->toBeNull();
        });

        it('returns an empty array for a ready-but-empty result', function () {
            // size query succeeds, reported count = 0
            $ffi = makeInventoryFfi(
                overrides: ['SteamAPI_ISteamInventory_GetResultItems' => fn () => 1],
                cdataValues: [0],
            );
            expect((new Inventory($ffi))->getResultItems(new InventoryResultHandle(7)))->toBe([]);
        });
    });

    describe('result handle ops', function () {
        it('getResultTimestamp() returns an int', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetResultTimestamp' => fn () => 1700000000]);
            expect((new Inventory($ffi))->getResultTimestamp(new InventoryResultHandle(7)))->toBe(1700000000);
        });

        it('checkResultSteamID() passes the handle + steamId and maps to bool', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_CheckResultSteamID' => fn () => 1]);
            $inv = new Inventory($ffi);

            expect($inv->checkResultSteamID(new InventoryResultHandle(7), 76561198000000001))->toBeTrue();

            $call = invCall($ffi->calls, 'SteamAPI_ISteamInventory_CheckResultSteamID');
            expect($call['args'][1])->toBe(7)
                ->and($call['args'][2])->toBe(76561198000000001);
        });

        it('destroyResult() calls the flat fn with the handle', function () {
            $ffi = makeInventoryFfi();
            (new Inventory($ffi))->destroyResult(new InventoryResultHandle(7));

            $call = invCall($ffi->calls, 'SteamAPI_ISteamInventory_DestroyResult');
            expect($call)->not->toBeNull()
                ->and($call['args'][1])->toBe(7);
        });
    });

    describe('getItemsByID()', function () {
        it('returns null when the flat fn fails', function () {
            // Empty id list: count=0 skips the CData array fill (the mock newCdata
            // is not array-writable) and still reaches the $ok === 0 branch.
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetItemsByID' => fn () => 0]);
            expect((new Inventory($ffi))->getItemsByID([]))->toBeNull();
        });
    });

    describe('getResultItems() fill-fail', function () {
        it('returns null when the fill call fails after a successful size query', function () {
            $n = 0;
            $ffi = makeInventoryFfi(
                overrides: [
                    'SteamAPI_ISteamInventory_GetResultItems' => function () use (&$n) {
                        return ++$n === 1 ? 1 : 0; // size-query OK, fill-call fails
                    },
                ],
                cdataValues: [4], // size uint32 reports 4 items
            );
            expect((new Inventory($ffi))->getResultItems(new InventoryResultHandle(7)))->toBeNull();
        });
    });

    describe('item definitions', function () {
        it('loadItemDefinitions() maps non-zero to true', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_LoadItemDefinitions' => fn () => 1]);
            expect((new Inventory($ffi))->loadItemDefinitions())->toBeTrue();
        });

        it('getItemDefinitionIds() returns [] when none are loaded', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetItemDefinitionIDs' => fn () => 0]);
            expect((new Inventory($ffi))->getItemDefinitionIds())->toBe([]);
        });

        it('getItemDefinitionIds() returns [] when size query reports zero definitions', function () {
            $ffi = makeInventoryFfi(
                overrides: ['SteamAPI_ISteamInventory_GetItemDefinitionIDs' => fn () => 1],
                cdataValues: [0], // size = 0
            );
            expect((new Inventory($ffi))->getItemDefinitionIds())->toBe([]);
        });

        it('getItemDefinitionIds() returns [] when the fill call fails', function () {
            $n = 0;
            $ffi = makeInventoryFfi(
                overrides: [
                    'SteamAPI_ISteamInventory_GetItemDefinitionIDs' => function () use (&$n) {
                        return ++$n === 1 ? 1 : 0; // size-query OK, fill-call fails
                    },
                ],
                cdataValues: [3], // size = 3
            );
            expect((new Inventory($ffi))->getItemDefinitionIds())->toBe([]);
        });

        it('getItemDefinitionProperty() returns null for an unknown property', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_GetItemDefinitionProperty' => fn () => 0]);
            expect((new Inventory($ffi))->getItemDefinitionProperty(100, 'name'))->toBeNull();
        });

        it('getItemDefinitionProperty() returns empty string when buffer size is zero', function () {
            $ffi = makeInventoryFfi(
                overrides: ['SteamAPI_ISteamInventory_GetItemDefinitionProperty' => fn () => 1],
                cdataValues: [0], // bufferSize = 0
            );
            expect((new Inventory($ffi))->getItemDefinitionProperty(100, 'name'))->toBe('');
        });

        it('getItemDefinitionProperty() returns null when the fill call fails', function () {
            $n = 0;
            $ffi = makeInventoryFfi(
                overrides: [
                    'SteamAPI_ISteamInventory_GetItemDefinitionProperty' => function () use (&$n) {
                        return ++$n === 1 ? 1 : 0; // size-query OK, fill-call fails
                    },
                ],
                cdataValues: [8], // bufferSize = 8
            );
            expect((new Inventory($ffi))->getItemDefinitionProperty(100, 'name'))->toBeNull();
        });
    });

    describe('consumeItem()', function () {
        it('passes itemId + quantity and returns a handle', function () {
            $ffi = makeInventoryFfi(
                overrides: ['SteamAPI_ISteamInventory_ConsumeItem' => fn () => 1],
                cdataValues: [7],
            );
            $handle = (new Inventory($ffi))->consumeItem(42, 3);

            expect($handle?->isValid())->toBeTrue();

            $call = invCall($ffi->calls, 'SteamAPI_ISteamInventory_ConsumeItem');
            // args: [self, &out, itemConsume, quantity]
            expect($call['args'][2])->toBe(42)
                ->and($call['args'][3])->toBe(3);
        });

        it('returns null when the request cannot start', function () {
            $ffi = makeInventoryFfi(['SteamAPI_ISteamInventory_ConsumeItem' => fn () => 0]);
            expect((new Inventory($ffi))->consumeItem(42, 1))->toBeNull();
        });
    });
});

describe('InventoryResultHandle', function () {
    it('treats the -1 sentinel as invalid', function () {
        expect((new InventoryResultHandle(-1))->isValid())->toBeFalse()
            ->and((new InventoryResultHandle(0))->isValid())->toBeTrue()
            ->and((new InventoryResultHandle(7))->isValid())->toBeTrue();
    });
});

describe('InventoryItem flags', function () {
    it('decodes ESteamItemFlags bits', function () {
        $consumed = new InventoryItem(1, 100, 5, 512);
        expect($consumed->isConsumed())->toBeTrue()
            ->and($consumed->isRemoved())->toBeFalse()
            ->and($consumed->isNoTrade())->toBeFalse();

        $noTradeRemoved = new InventoryItem(1, 100, 5, 1 | 256);
        expect($noTradeRemoved->isNoTrade())->toBeTrue()
            ->and($noTradeRemoved->isRemoved())->toBeTrue()
            ->and($noTradeRemoved->isConsumed())->toBeFalse();

        $none = new InventoryItem(1, 100, 5, 0);
        expect($none->isConsumed())->toBeFalse()
            ->and($none->isRemoved())->toBeFalse()
            ->and($none->isNoTrade())->toBeFalse();
    });
});
