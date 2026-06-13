<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Apps;
use DatananaCom\BeamworksPhp\Api\Friends;
use DatananaCom\BeamworksPhp\Api\Input;
use DatananaCom\BeamworksPhp\Api\Inventory;
use DatananaCom\BeamworksPhp\Api\Music;
use DatananaCom\BeamworksPhp\Api\ParentalSettings;
use DatananaCom\BeamworksPhp\Api\RemotePlay;
use DatananaCom\BeamworksPhp\Api\RemoteStorage;
use DatananaCom\BeamworksPhp\Api\Screenshots;
use DatananaCom\BeamworksPhp\Api\Timeline;
use DatananaCom\BeamworksPhp\Api\Ugc;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Api\Utils;
use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\Exception\SteamCallResultException;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Exception\SteamInitException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\SteamClient;
use Psr\Log\NullLogger;

// ---------------------------------------------------------------------------
// Test helpers
// ---------------------------------------------------------------------------

/**
 * Build an anonymous SteamFFIInterface mock.
 *
 * @param  array<string, mixed>  $returnMap  fn name => return value
 * @param  array<string, int>  $callCounts  mutable reference for call counting
 */
function makeFfi(array $returnMap = [], array &$callCounts = []): SteamFFIInterface
{
    return new class($returnMap, $callCounts) implements SteamFFIInterface
    {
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
            return new stdClass;
        }

        public function newCdata(string $type): mixed
        {
            return new stdClass;
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return '';
        }

        public function newBuffer(string $bytes): mixed
        {
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }
    };
}

function makeClient(array $returnMap = [], array &$callCounts = []): SteamClient
{
    return new SteamClient(makeFfi($returnMap, $callCounts), new SteamEventDispatcher);
}

// ---------------------------------------------------------------------------
// Tests
// ---------------------------------------------------------------------------

describe('SteamClient::create()', function () {
    it('wires injected ffi, dispatcher, and logger without touching SteamFFI::load()', function () {
        // All three deps supplied -> the ?? fallbacks (incl. SteamFFI::load(),
        // which needs a real library) are never evaluated.
        $client = SteamClient::create(new SteamEventDispatcher, makeFfi(), new NullLogger);

        expect($client)->toBeInstanceOf(SteamClient::class)
            ->and($client->isInitialized())->toBeFalse();
    });
});

describe('SteamClient::restartAppIfNecessary()', function () {
    it('returns false (and does not exit) when Steam reports the app launched correctly', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_RestartAppIfNecessary' => 0], $calls);

        expect($client->restartAppIfNecessary(480))->toBeFalse();
        expect($calls['SteamAPI_RestartAppIfNecessary'] ?? 0)->toBe(1);
    });
});

describe('SteamClient::init()', function () {
    it('writes steam_appid.txt to the CWD when it is absent', function () {
        $tmp = sys_get_temp_dir().DIRECTORY_SEPARATOR.'bw_appid_'.uniqid();
        mkdir($tmp);
        $prevCwd = getcwd();
        chdir($tmp);

        try {
            $client = makeClient(['SteamAPI_InitFlat' => 0]);
            $client->init(480);

            $appIdFile = $tmp.DIRECTORY_SEPARATOR.'steam_appid.txt';
            expect(file_exists($appIdFile))->toBeTrue()
                ->and(file_get_contents($appIdFile))->toBe('480');
        } finally {
            chdir($prevCwd !== false ? $prevCwd : sys_get_temp_dir());
            @unlink($tmp.DIRECTORY_SEPARATOR.'steam_appid.txt');
            @rmdir($tmp);
        }
    });

    it('is idempotent — SteamAPI_InitFlat called only once on double init', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);

        $client->init(480);
        $client->init(480);

        expect($calls['SteamAPI_InitFlat'] ?? 0)->toBe(1);
    });

    it('calls SteamAPI_ManualDispatch_Init after successful init', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);

        $client->init(480);

        expect($calls['SteamAPI_ManualDispatch_Init'] ?? 0)->toBe(1);
    });

    it('throws SteamInitException when SteamAPI_InitFlat returns non-zero', function () {
        $ffi = new class implements SteamFFIInterface
        {
            public function call(string $fn, mixed ...$args): mixed
            {
                return $fn === 'SteamAPI_InitFlat' ? 1 : 0;
            }

            public function ffi(): object
            {
                return new stdClass;
            }

            public function newCdata(string $type): mixed
            {
                return new stdClass;
            }

            public function addr(mixed $cdata): mixed
            {
                return $cdata;
            }

            public function toString(mixed $cdata): string
            {
                return 'Steam not running';
            }

            public function newBuffer(string $bytes): mixed
            {
                return $bytes;
            }

            public function readBytes(mixed $cdata, int $length): string
            {
                return '';
            }
        };

        $client = new SteamClient($ffi, new SteamEventDispatcher);

        expect(fn () => $client->init(480))
            ->toThrow(SteamInitException::class, 'SteamAPI_InitFlat failed');
    });
});

describe('SteamClient::shutdown()', function () {
    it('is a no-op when not yet initialized', function () {
        $client = makeClient();
        $client->shutdown();
        expect(true)->toBeTrue();
    });

    it('calls SteamAPI_Shutdown exactly once on first call', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);

        $client->init(480);
        $client->shutdown();

        expect($calls['SteamAPI_Shutdown'] ?? 0)->toBe(1);
    });

    it('is idempotent — SteamAPI_Shutdown not called twice on double shutdown', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);

        $client->init(480);
        $client->shutdown();
        $client->shutdown();

        expect($calls['SteamAPI_Shutdown'] ?? 0)->toBe(1);
    });
});

describe('SteamClient::isInitialized()', function () {
    it('returns false before init', function () {
        $client = makeClient();
        expect($client->isInitialized())->toBeFalse();
    });

    it('returns true after successful init', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);
        expect($client->isInitialized())->toBeTrue();
    });

    it('returns false after shutdown', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);
        $client->shutdown();
        expect($client->isInitialized())->toBeFalse();
    });
});

describe('SteamClient pump (Fiber)', function () {
    it('start() is idempotent — fiber and pipe obtained only once on double start', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);
        $client->init(480);

        $client->start();
        $client->start(); // second call is a no-op

        expect($calls['SteamAPI_GetHSteamPipe'] ?? 0)->toBe(1);
    });

    it('tick() is a no-op when no fiber is running', function () {
        $client = makeClient();
        $client->tick(); // must not throw
        expect(true)->toBeTrue();
    });

    it('stop() clears the fiber so start() creates a new one', function () {
        $calls = [];
        $client = makeClient(['SteamAPI_InitFlat' => 0], $calls);
        $client->init(480);

        $client->start();
        $client->stop();
        $client->start(); // new fiber after stop

        expect($calls['SteamAPI_GetHSteamPipe'] ?? 0)->toBe(2);
    });
});

describe('SteamClient::registerCallResult()', function () {
    it('returns the same handle it was given', function () {
        $client = makeClient();
        $handle = new CallResultHandle(12345, 1101);

        expect($client->registerCallResult($handle))->toBe($handle);
    });

    it('rejects all pending handles on stop() so awaiters do not deadlock', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);

        $handle = new CallResultHandle(12345, 1101);
        $client->registerCallResult($handle);

        expect($handle->isReady())->toBeFalse();

        $client->start();
        $client->stop();

        expect($handle->isReady())->toBeTrue();
    });

    it('rejects a handle whose client-side timeout has elapsed on the next drain', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);

        $handle = new CallResultHandle(12345, 1101);
        // Zero timeout → deadline is now → swept on the first drain frame.
        $client->registerCallResult($handle, timeoutMs: 0);

        $client->start(); // first drain runs the timeout sweep

        expect($handle->isReady())->toBeTrue();

        $fiber = new Fiber(fn () => $handle->await());
        expect(fn () => $fiber->start())
            ->toThrow(SteamCallResultException::class, 'CallResult failed: timeout');
    });
});

describe('SteamClient API wrapper accessors', function () {
    it('throws before init() so stale interface pointers can never be used', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);

        expect(fn () => $client->user())
            ->toThrow(SteamException::class, 'Call init() before accessing user()');
    });

    it('vends each typed wrapper after init()', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);

        expect($client->user())->toBeInstanceOf(User::class)
            ->and($client->friends())->toBeInstanceOf(Friends::class)
            ->and($client->stats())->toBeInstanceOf(UserStats::class)
            ->and($client->apps())->toBeInstanceOf(Apps::class)
            ->and($client->utils())->toBeInstanceOf(Utils::class)
            ->and($client->remoteStorage())->toBeInstanceOf(RemoteStorage::class)
            ->and($client->inventory())->toBeInstanceOf(Inventory::class)
            ->and($client->music())->toBeInstanceOf(Music::class)
            ->and($client->timeline())->toBeInstanceOf(Timeline::class)
            ->and($client->input())->toBeInstanceOf(Input::class)
            ->and($client->screenshots())->toBeInstanceOf(Screenshots::class)
            ->and($client->parentalSettings())->toBeInstanceOf(ParentalSettings::class)
            ->and($client->remotePlay())->toBeInstanceOf(RemotePlay::class)
            ->and($client->ugc())->toBeInstanceOf(Ugc::class);
    });

    it('caches the wrapper instance across calls', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);

        expect($client->stats())->toBe($client->stats());
    });

    it('rebuilds wrappers after shutdown + re-init', function () {
        $client = makeClient(['SteamAPI_InitFlat' => 0]);
        $client->init(480);
        $first = $client->user();

        $client->shutdown();
        $client->init(480);

        expect($client->user())->not->toBe($first);
    });
});
