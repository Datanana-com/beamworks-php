<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\SteamClient;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

// ---------------------------------------------------------------------------
// Test helpers
// ---------------------------------------------------------------------------

/**
 * Build an anonymous SteamFFIInterface mock.
 *
 * @param array<string, mixed> $returnMap  fn name => return value
 * @param array<string, int>   $callCounts mutable reference for call counting
 */
function makeFfi(array $returnMap = [], array &$callCounts = []): SteamFFIInterface
{
    return new class ($returnMap, $callCounts) implements SteamFFIInterface {
        /** @param array<string, mixed> $returnMap */
        public function __construct(
            private readonly array $returnMap,
            private array &$callCounts,
        ) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->callCounts[$fn] = ($this->callCounts[$fn] ?? 0) + 1;

            return $this->returnMap[$fn] ?? 0;
        }

        public function ffi(): object
        {
            // Never called by SteamClient — escape hatch only
            return new stdClass();
        }

        public function newCdata(string $type): mixed
        {
            // Dummy allocation — SteamClient passes this straight to addr()
            return new stdClass();
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return '';
        }
    };
}

// ---------------------------------------------------------------------------
// Tests
// ---------------------------------------------------------------------------

beforeEach(function () {
    SteamClient::reset();
});

afterEach(function () {
    SteamClient::reset();
});

describe('SteamClient::init()', function () {
    it('is idempotent — SteamAPI_InitFlat called only once on double init', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);
        SteamClient::init(480, $ffi);

        expect($calls['SteamAPI_InitFlat'] ?? 0)->toBe(1);
    });

    it('calls SteamAPI_ManualDispatch_Init after successful init', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);

        expect($calls['SteamAPI_ManualDispatch_Init'] ?? 0)->toBe(1);
    });

    it('throws RuntimeException when SteamAPI_InitFlat returns non-zero', function () {
        $ffi = new class implements SteamFFIInterface {
            public function call(string $fn, mixed ...$args): mixed
            {
                return $fn === 'SteamAPI_InitFlat' ? 1 : 0;
            }

            public function ffi(): object { return new stdClass(); }

            public function newCdata(string $type): mixed { return new stdClass(); }

            public function addr(mixed $cdata): mixed { return $cdata; }

            public function toString(mixed $cdata): string { return 'Steam not running'; }
        };

        expect(fn () => SteamClient::init(480, $ffi))
            ->toThrow(\RuntimeException::class, 'SteamAPI_InitFlat failed');
    });
});

describe('SteamClient::shutdown()', function () {
    it('is a no-op when not yet initialized', function () {
        SteamClient::shutdown();
        expect(true)->toBeTrue();
    });

    it('calls SteamAPI_Shutdown exactly once on first call', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);
        SteamClient::shutdown();

        expect($calls['SteamAPI_Shutdown'] ?? 0)->toBe(1);
    });

    it('is idempotent — SteamAPI_Shutdown not called twice on double shutdown', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);
        SteamClient::shutdown();
        SteamClient::shutdown();

        expect($calls['SteamAPI_Shutdown'] ?? 0)->toBe(1);
    });
});

describe('SteamClient::reset()', function () {
    it('clears initialized state so shutdown is a no-op afterward', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);
        SteamClient::reset();

        // After reset, shutdown must not call SteamAPI_Shutdown (state is gone)
        SteamClient::shutdown();

        expect($calls['SteamAPI_Shutdown'] ?? 0)->toBe(0);
    });

    it('allows re-initialization after reset', function () {
        $calls = [];
        $ffi = makeFfi(['SteamAPI_InitFlat' => 0], $calls);

        SteamClient::init(480, $ffi);
        SteamClient::reset();
        SteamClient::init(480, $ffi);

        expect($calls['SteamAPI_InitFlat'] ?? 0)->toBe(2);
    });
});

