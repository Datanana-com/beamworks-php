<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\Exception\SteamCallResultException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\SteamClient;
use Psr\Log\AbstractLogger;

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

/**
 * Build a SteamFFIInterface mock whose callback queue is controlled via
 * $queue->items (array<int> of callback IDs consumed in FIFO order).
 *
 * addr() is a passthrough so GetNextCallback can write m_iCallback directly
 * into the stdClass returned by newCdata(), matching the real FFI pattern.
 */
function makePumpFfi(object $queue): SteamFFIInterface
{
    return new class($queue) implements SteamFFIInterface
    {
        public function __construct(private readonly object $queue) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            return match ($fn) {
                'SteamAPI_GetHSteamPipe' => 1,
                'SteamAPI_ManualDispatch_RunFrame',
                'SteamAPI_ManualDispatch_FreeLastCallback' => 0,
                'SteamAPI_ManualDispatch_GetNextCallback' => $this->fillNextCallback($args),
                default => 0,
            };
        }

        /** Pop one ID from the queue, write it into the CallbackMsg stub, return 1; or return 0 when empty. */
        private function fillNextCallback(array $args): int
        {
            if (empty($this->queue->items)) {
                return 0;
            }

            $id = array_shift($this->queue->items);

            // $args[1] is addr($callbackMsg). Since addr() is a passthrough, this IS
            // the same stdClass that drainCallbacks() reads m_iCallback from.
            if (isset($args[1]) && is_object($args[1])) {
                $args[1]->m_iCallback = $id;
            }

            return 1;
        }

        public function ffi(): object
        {
            return new stdClass;
        }

        public function newCdata(string $type): mixed
        {
            $obj = new stdClass;
            $obj->m_iCallback = 0;

            return $obj;
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;  // passthrough — lets fillNextCallback mutate the original object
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

/**
 * Create a fully-wired (client, queue, collector) triple for pump tests.
 *
 * - $queue->items: populate before tick() to feed callbacks into the drain.
 * - $collector->events: all SteamCallbackEvent instances dispatched so far.
 */
function makePumpCollector(): array
{
    $queue = (object) ['items' => []];
    $collector = (object) ['events' => []];

    $dispatcher = new SteamEventDispatcher;
    $dispatcher->addListener(
        SteamCallbackEvent::class,
        static function (SteamCallbackEvent $e) use ($collector): void {
            $collector->events[] = $e;
        },
    );

    $client = new SteamClient(makePumpFfi($queue), $dispatcher);

    return [$client, $queue, $collector];
}

// ---------------------------------------------------------------------------
// Tests
// ---------------------------------------------------------------------------

describe('SteamClient callback pump — PSR-14 dispatch', function () {

    // ------------------------------------------------------------------
    // Scenario 1: empty queue
    // ------------------------------------------------------------------

    it('tick() with empty queue dispatches no events', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();  // first drain — empty
        $client->tick();   // second drain — still empty

        expect($collector->events)->toBeEmpty();
    });

    // ------------------------------------------------------------------
    // Scenario 2: one known callback
    // ------------------------------------------------------------------

    it('tick() with one known callback ID dispatches the correct SteamCallbackEvent', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();         // first drain — empty, Fiber suspends
        $queue->items = [101];    // 101 => SteamServersConnected_t
        $client->tick();          // second drain — consumes [101]

        expect($collector->events)->toHaveCount(1);
        expect($collector->events[0]->callbackId)->toBe(101);
        expect($collector->events[0]->structName)->toBe('SteamServersConnected_t');
    });

    // ------------------------------------------------------------------
    // Scenario 3: unknown callback ID (graceful skip → dispatched as Unknown)
    // ------------------------------------------------------------------

    it('tick() with unknown callback ID dispatches SteamCallbackEvent with struct Unknown', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();
        $queue->items = [99999];  // no entry in CallbackRegistry
        $client->tick();

        expect($collector->events)->toHaveCount(1);
        expect($collector->events[0]->callbackId)->toBe(99999);
        expect($collector->events[0]->structName)->toBe('Unknown');
    });

    // ------------------------------------------------------------------
    // Scenario 4: start() spawns Fiber and the pump is functional
    // ------------------------------------------------------------------

    it('start() spawns a Fiber that dispatches callbacks queued before the first drain', function () {
        [$client, $queue, $collector] = makePumpCollector();

        // Queue before start() so the Fiber's first drain picks them up
        $queue->items = [101];
        $client->start();  // Fiber runs to first Fiber::suspend() — drains [101]

        expect($collector->events)->toHaveCount(1);
        expect($collector->events[0]->callbackId)->toBe(101);
    });

    // ------------------------------------------------------------------
    // Additional: multiple callbacks in one frame
    // ------------------------------------------------------------------

    it('tick() drains all queued callbacks in a single frame', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();
        $queue->items = [101, 304, 704];  // SteamServersConnected_t, PersonaStateChange_t, SteamShutdown_t
        $client->tick();

        expect($collector->events)->toHaveCount(3);
        expect($collector->events[0]->callbackId)->toBe(101);
        expect($collector->events[1]->callbackId)->toBe(304);
        expect($collector->events[2]->callbackId)->toBe(704);
    });

    // ------------------------------------------------------------------
    // Additional: pump works across multiple ticks
    // ------------------------------------------------------------------

    it('Fiber pump accumulates dispatches across multiple ticks', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();

        $queue->items = [101];
        $client->tick();

        $queue->items = [304];
        $client->tick();

        expect($collector->events)->toHaveCount(2);
        expect($collector->events[0]->callbackId)->toBe(101);
        expect($collector->events[1]->callbackId)->toBe(304);
    });

    // ------------------------------------------------------------------
    // Additional: stop() halts the pump
    // ------------------------------------------------------------------

    it('stop() prevents further dispatch even when items are queued', function () {
        [$client, $queue, $collector] = makePumpCollector();

        $client->start();
        $client->stop();

        $queue->items = [101];
        $client->tick();  // no-op — no Fiber running

        expect($collector->events)->toBeEmpty();
    });

    // ------------------------------------------------------------------
    // Additional: RunFrame called once per tick, FreeLastCallback once per callback
    // ------------------------------------------------------------------

    it('RunFrame is called once per drain and FreeLastCallback once per delivered callback', function () {
        $queue = (object) ['items' => [101, 304]];
        $runFrameHits = 0;
        $freeHits = 0;

        $ffi = new class($queue, $runFrameHits, $freeHits) implements SteamFFIInterface
        {
            public function __construct(
                private readonly object $queue,
                private int &$runFrameHits,
                private int &$freeHits,
            ) {}

            public function call(string $fn, mixed ...$args): mixed
            {
                return match ($fn) {
                    'SteamAPI_GetHSteamPipe' => 1,
                    'SteamAPI_ManualDispatch_RunFrame' => (function () {
                        $this->runFrameHits++;

                        return 0;
                    })(),
                    'SteamAPI_ManualDispatch_FreeLastCallback' => (function () {
                        $this->freeHits++;

                        return 0;
                    })(),
                    'SteamAPI_ManualDispatch_GetNextCallback' => $this->fillNext($args),
                    default => 0,
                };
            }

            private function fillNext(array $args): int
            {
                if (empty($this->queue->items)) {
                    return 0;
                }
                $id = array_shift($this->queue->items);
                if (isset($args[1]) && is_object($args[1])) {
                    $args[1]->m_iCallback = $id;
                }

                return 1;
            }

            public function ffi(): object
            {
                return new stdClass;
            }

            public function newCdata(string $type): mixed
            {
                $o = new stdClass;
                $o->m_iCallback = 0;

                return $o;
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

        $client = new SteamClient($ffi, new SteamEventDispatcher);
        $client->start();  // drains [101, 304] — 1 RunFrame, 2 FreeLast

        expect($runFrameHits)->toBe(1);
        expect($freeHits)->toBe(2);
    });
});

// ---------------------------------------------------------------------------
// CallResult resolution (SteamAPICallCompleted_t / id 703)
// ---------------------------------------------------------------------------

/**
 * Build an FFI mock that emits exactly one SteamAPICallCompleted_t (id 703)
 * envelope, then resolves it via GetAPICallResult.
 *
 * $cfg fields:
 *  - asyncCall:  SteamAPICall_t carried in the envelope (matched against handles)
 *  - realCb:     m_iCallback inside the envelope (e.g. 1101 UserStatsReceived_t)
 *  - cub:        m_cubParam (result struct size)
 *  - getOk:      what GetAPICallResult returns (1 success / 0 failure)
 *  - failed:     what GetAPICallResult writes to pbFailed (0 ok / 1 IOFailure)
 */
function makeCallResultPumpFfi(object $cfg): SteamFFIInterface
{
    return new class($cfg) implements SteamFFIInterface
    {
        public function __construct(private readonly object $cfg) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            return match ($fn) {
                'SteamAPI_GetHSteamPipe' => 1,
                'SteamAPI_ManualDispatch_GetNextCallback' => $this->fillNext($args),
                'SteamAPI_ManualDispatch_GetAPICallResult' => $this->cfg->getOk,
                default => 0,
            };
        }

        /** Emit one 703 envelope, then drain. */
        private function fillNext(array $args): int
        {
            if (! empty($this->cfg->drained)) {
                return 0;
            }
            $this->cfg->drained = true;

            $msg = $args[1];
            if (is_object($msg)) {
                $msg->m_iCallback = 703;
                $msg->m_pubParam = 'envelope-ptr'; // opaque; cast() ignores it
            }

            return 1;
        }

        public function ffi(): object
        {
            // The pump casts m_pubParam to SteamAPICallCompleted_t*; hand back a
            // stub carrying the envelope fields the pump reads.
            $cfg = $this->cfg;

            return new class($cfg)
            {
                public function __construct(private readonly object $cfg) {}

                public function cast(string $type, mixed $ptr): object
                {
                    return (object) [
                        'm_hAsyncCall' => $this->cfg->asyncCall,
                        'm_iCallback' => $this->cfg->realCb,
                        'm_cubParam' => $this->cfg->cub,
                    ];
                }
            };
        }

        public function newCdata(string $type): mixed
        {
            // uint8_t is the pbFailed flag; seed it with the configured value.
            if ($type === 'uint8_t') {
                return (object) ['cdata' => $this->cfg->failed];
            }

            $obj = new stdClass;
            $obj->m_iCallback = 0;

            return $obj;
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

describe('SteamClient callback pump — CallResult resolution', function () {
    it('resolves the matching handle on a 703 envelope and removes it', function () {
        $cfg = (object) [
            'asyncCall' => 12345,
            'realCb' => 1101,
            'cub' => 24,
            'getOk' => 1,
            'failed' => 0,
            'drained' => false,
        ];
        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher);

        $handle = new CallResultHandle(12345, 1101);
        $client->registerCallResult($handle);

        $client->start(); // first drain consumes the 703 envelope

        expect($handle->isReady())->toBeTrue();

        // Already resolved (not rejected) → await() returns without throwing.
        $fiber = new Fiber(fn () => $handle->await());
        $fiber->start();
        expect($fiber->isTerminated())->toBeTrue();
    });

    it('does NOT cross-resolve a concurrent handle of the same callback type', function () {
        $cfg = (object) [
            'asyncCall' => 12345, // only this call completes
            'realCb' => 1101,
            'cub' => 24,
            'getOk' => 1,
            'failed' => 0,
            'drained' => false,
        ];
        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher);

        $matching = new CallResultHandle(12345, 1101);
        $other = new CallResultHandle(67890, 1101); // same type, different SteamAPICall_t
        $client->registerCallResult($matching);
        $client->registerCallResult($other);

        $client->start();

        expect($matching->isReady())->toBeTrue()
            ->and($other->isReady())->toBeFalse();
    });

    it('rejects the handle with IOFailure when pbFailed is set', function () {
        $cfg = (object) [
            'asyncCall' => 12345,
            'realCb' => 1101,
            'cub' => 24,
            'getOk' => 1,
            'failed' => 1, // Steam backend signalled failure
            'drained' => false,
        ];
        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher);

        $handle = new CallResultHandle(12345, 1101);
        $client->registerCallResult($handle);

        $client->start();

        expect($handle->isReady())->toBeTrue();

        $fiber = new Fiber(fn () => $handle->await());
        expect(fn () => $fiber->start())
            ->toThrow(SteamCallResultException::class, 'IOFailure');
    });

    it('ignores a 703 envelope whose SteamAPICall_t was never registered', function () {
        $cfg = (object) [
            'asyncCall' => 99999, // no handle registered for this id
            'realCb' => 1101,
            'cub' => 24,
            'getOk' => 1,
            'failed' => 0,
            'drained' => false,
        ];
        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher);

        $handle = new CallResultHandle(12345, 1101);
        $client->registerCallResult($handle);

        $client->start(); // 703 for 99999 — must not touch our handle

        expect($handle->isReady())->toBeFalse();
    });

    it('rejects with "empty CallResult payload" when the result size is non-positive', function () {
        $cfg = (object) [
            'asyncCall' => 12345,
            'realCb' => 1101,
            'cub' => 0, // m_cubParam <= 0 -> char[0] is illegal; treat as failure
            'getOk' => 1,
            'failed' => 0,
            'drained' => false,
        ];
        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher);

        $handle = new CallResultHandle(12345, 1101);
        $client->registerCallResult($handle);

        $client->start();

        expect($handle->isReady())->toBeTrue();

        $fiber = new Fiber(fn () => $handle->await());
        expect(fn () => $fiber->start())
            ->toThrow(SteamCallResultException::class, 'empty CallResult payload');
    });

    it('logs a warning but still resolves when the envelope callback id mismatches the handle', function () {
        $cfg = (object) [
            'asyncCall' => 12345,
            'realCb' => 9999, // envelope reports 9999...
            'cub' => 24,
            'getOk' => 1,
            'failed' => 0,
            'drained' => false,
        ];

        $logger = new class extends AbstractLogger
        {
            /** @var list<string> */
            public array $warnings = [];

            public function log($level, string|Stringable $message, array $context = []): void
            {
                if ((string) $level === 'warning') {
                    $this->warnings[] = (string) $message;
                }
            }
        };

        $client = new SteamClient(makeCallResultPumpFfi($cfg), new SteamEventDispatcher, $logger);

        $handle = new CallResultHandle(12345, 1101); // ...but the handle expected 1101
        $client->registerCallResult($handle);

        $client->start();

        // The SteamAPICall_t match is authoritative, so the handle still resolves.
        expect($handle->isReady())->toBeTrue()
            ->and($logger->warnings)->toContain('CallResult callback id mismatch');

        $fiber = new Fiber(fn () => $handle->await());
        $fiber->start();
        expect($fiber->isTerminated())->toBeTrue(); // resolved, not rejected
    });
});
