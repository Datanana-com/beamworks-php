<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp;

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
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Exception\SteamInitException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\CallbackRegistry;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class SteamClient
{
    /**
     * SteamAPICallCompleted_t callback id (k_iSteamAPICallCompleted). In manual
     * dispatch every async CallResult surfaces under this id, NOT under the real
     * result's callback id (e.g. UserStatsReceived_t = 1101).
     */
    private const STEAM_API_CALL_COMPLETED = 703;

    /** Default client-side CallResult timeout (ms); Steam delivers no timeout itself. */
    private const CALL_RESULT_TIMEOUT_MS = 30000;

    private bool $initialized = false;

    /** @var \Fiber<void, void, void, void>|null */
    private ?\Fiber $fiber = null;

    private bool $stopRequested = false;

    /** @var array<int|string, CallResultHandle> key = stringified SteamAPICall_t (PHP coerces numeric strings to int keys) */
    private array $pendingCallResults = [];

    /** @var array<int|string, float> key = stringified SteamAPICall_t, value = monotonic deadline (seconds) */
    private array $callResultDeadlines = [];

    // Lazily built API wrappers, vended by the accessors below. Cleared on
    // shutdown() so a re-init rebuilds them against fresh interface pointers.
    private ?User $user = null;

    private ?Friends $friends = null;

    private ?UserStats $userStats = null;

    private ?Apps $apps = null;

    private ?Utils $utils = null;

    private ?RemoteStorage $remoteStorage = null;

    private ?Inventory $inventory = null;

    private ?Music $music = null;

    private ?Timeline $timeline = null;

    private ?Input $input = null;

    private ?Screenshots $screenshots = null;

    private ?ParentalSettings $parentalSettings = null;

    private ?RemotePlay $remotePlay = null;

    private ?Ugc $ugc = null;

    public function __construct(
        private readonly SteamFFIInterface $ffi,
        private readonly EventDispatcherInterface $dispatcher,
        private readonly LoggerInterface $logger = new NullLogger,
    ) {}

    /**
     * Factory: create a SteamClient with auto-resolved FFI + optional dispatcher.
     */
    public static function create(
        ?EventDispatcherInterface $dispatcher = null,
        ?SteamFFIInterface $ffi = null,
        ?LoggerInterface $logger = null,
    ): self {
        $logger ??= new NullLogger;

        return new self(
            $ffi ?? SteamFFI::load(logger: $logger),
            $dispatcher ?? new SteamEventDispatcher,
            $logger,
        );
    }

    /**
     * Initialize the Steam API.
     *
     * Writes steam_appid.txt to CWD if not present (dev convenience).
     * Calls SteamAPI_InitFlat. Registers shutdown hook for SteamAPI_Shutdown.
     *
     * @throws SteamInitException if Steam init fails
     */
    public function init(int $appId): void
    {
        if ($this->initialized) {
            return;
        }

        $this->logger->info('Steam init starting', ['appId' => $appId]);

        $appIdFile = getcwd().DIRECTORY_SEPARATOR.'steam_appid.txt';
        if (! file_exists($appIdFile)) {
            file_put_contents($appIdFile, (string) $appId);
        }

        $errMsg = $this->ffi->newCdata('char[1024]');
        $result = $this->ffi->call('SteamAPI_InitFlat', $this->ffi->addr($errMsg));

        // ESteamAPIInitResult: 0 = k_ESteamAPIInitResult_OK
        if ($result !== 0) {
            $msg = $this->ffi->toString($errMsg);
            $this->logger->error('Steam init failed: {msg}', ['msg' => $msg]);
            throw new SteamInitException("SteamAPI_InitFlat failed: {$msg}");
        }

        $this->ffi->call('SteamAPI_ManualDispatch_Init');
        $this->initialized = true;
        $this->logger->info('Steam init OK');

        register_shutdown_function(function (): void {
            $this->shutdown();
        });
    }

    /**
     * Shut down the Steam API explicitly.
     * Safe to call multiple times (idempotent).
     */
    public function shutdown(): void
    {
        if (! $this->initialized) {
            return;
        }

        $this->stop();
        $this->ffi->call('SteamAPI_Shutdown');
        $this->initialized = false;

        // Drop cached wrappers; their interface pointers are stale after shutdown.
        $this->user = null;
        $this->friends = null;
        $this->userStats = null;
        $this->apps = null;
        $this->utils = null;
        $this->remoteStorage = null;
        $this->inventory = null;
        $this->music = null;
        $this->timeline = null;
        $this->input = null;
        $this->screenshots = null;
        $this->parentalSettings = null;
        $this->remotePlay = null;
        $this->ugc = null;

        $this->logger->info('Steam shutdown');
    }

    /**
     * Check if app is launched via Steam; exit(0) if Steam needs to relaunch it.
     * Returns false normally (app was launched correctly).
     */
    public function restartAppIfNecessary(int $appId): bool
    {
        $result = $this->ffi->call('SteamAPI_RestartAppIfNecessary', $appId);

        if ($result !== 0) {
            exit(0);
        }

        return false;
    }

    /**
     * Start the Fiber-based callback pump.
     * Idempotent — subsequent calls are no-ops if the pump is already running.
     */
    public function start(int $intervalMs = 16): void
    {
        if ($this->fiber !== null) {
            return;
        }

        $this->stopRequested = false;

        $this->fiber = new \Fiber(function (): void {
            $pipe = $this->ffi->call('SteamAPI_GetHSteamPipe');

            while (! $this->stopRequested) {
                $this->drainCallbacks($pipe);
                \Fiber::suspend();
            }
        });

        $this->fiber->start();
        $this->logger->info('Steam pump started');
    }

    /**
     * Advance the pump by one frame.
     * For Octane/daemon users who own their own event loop.
     */
    public function tick(): void
    {
        if ($this->fiber !== null && $this->fiber->isSuspended()) {
            $this->fiber->resume();
        }
    }

    /**
     * Stop the Fiber pump cleanly.
     */
    public function stop(): void
    {
        $this->stopRequested = true;

        // Resume once more to allow the fiber loop condition to exit cleanly
        if ($this->fiber !== null && $this->fiber->isSuspended()) {
            $this->fiber->resume();
        }

        $this->fiber = null;

        // Reject any still-pending CallResults so awaiting Fibers don't deadlock.
        foreach ($this->pendingCallResults as $key => $handle) {
            $handle->reject('pump stopped');
            unset($this->pendingCallResults[$key], $this->callResultDeadlines[$key]);
        }

        $this->logger->info('Steam pump stopped');
    }

    public function isInitialized(): bool
    {
        return $this->initialized;
    }

    /**
     * Typed wrapper for the Steam User interface (identity, login, auth tickets).
     * Built lazily on first access and cached. Call init() first.
     */
    public function user(): User
    {
        $this->assertReady('user()');

        return $this->user ??= new User($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Friends interface (persona names, friend list).
     * Built lazily on first access and cached. Call init() first.
     */
    public function friends(): Friends
    {
        $this->assertReady('friends()');

        return $this->friends ??= new Friends($this->ffi);
    }

    /**
     * Typed wrapper for the Steam UserStats interface (stats, achievements).
     * Built lazily on first access and cached. Call init() first.
     */
    public function stats(): UserStats
    {
        $this->assertReady('stats()');

        return $this->userStats ??= new UserStats($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Apps interface (DLC, ownership, language).
     * Built lazily on first access and cached. Call init() first.
     */
    public function apps(): Apps
    {
        $this->assertReady('apps()');

        return $this->apps ??= new Apps($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Utils interface (overlay, app id, country).
     * Built lazily on first access and cached. Call init() first.
     */
    public function utils(): Utils
    {
        $this->assertReady('utils()');

        return $this->utils ??= new Utils($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Cloud interface (cloud-save file storage).
     * Built lazily on first access and cached. Call init() first.
     */
    public function remoteStorage(): RemoteStorage
    {
        $this->assertReady('remoteStorage()');

        return $this->remoteStorage ??= new RemoteStorage($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Inventory service (items, item definitions).
     * Built lazily on first access and cached. Call init() first.
     */
    public function inventory(): Inventory
    {
        $this->assertReady('inventory()');

        return $this->inventory ??= new Inventory($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Music interface (remote control of the Steam music player).
     * Built lazily on first access and cached. Call init() first.
     */
    public function music(): Music
    {
        $this->assertReady('music()');

        return $this->music ??= new Music($this->ffi);
    }

    /**
     * Typed wrapper for ISteamTimeline — game timeline events and phases (recording/clips).
     * Built lazily on first access and cached. Call init() first.
     */
    public function timeline(): Timeline
    {
        $this->assertReady('timeline()');

        return $this->timeline ??= new Timeline($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Input interface (controllers, action sets, haptics).
     * Built lazily on first access and cached. Call init() first.
     */
    public function input(): Input
    {
        $this->assertReady('input()');

        return $this->input ??= new Input($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Screenshots interface (capture, tagging, library).
     * Built lazily on first access and cached. Call init() first.
     */
    public function screenshots(): Screenshots
    {
        $this->assertReady('screenshots()');

        return $this->screenshots ??= new Screenshots($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Parental Settings interface (family-view blocks).
     * Built lazily on first access and cached. Call init() first.
     */
    public function parentalSettings(): ParentalSettings
    {
        $this->assertReady('parentalSettings()');

        return $this->parentalSettings ??= new ParentalSettings($this->ffi);
    }

    /**
     * Typed wrapper for the Steam Remote Play interface (session info, Remote Play Together).
     * Built lazily on first access and cached. Call init() first.
     */
    public function remotePlay(): RemotePlay
    {
        $this->assertReady('remotePlay()');

        return $this->remotePlay ??= new RemotePlay($this->ffi);
    }

    /**
     * Typed wrapper for Steam Workshop (subscribed-item consumption + downloads).
     * Built lazily on first access and cached. Call init() first.
     */
    public function ugc(): Ugc
    {
        $this->assertReady('ugc()');

        return $this->ugc ??= new Ugc($this->ffi);
    }

    /**
     * Guard: the interface accessors a wrapper calls in its constructor return
     * valid pointers only after SteamAPI_Init has run.
     *
     * @throws SteamException if init() has not been called
     */
    private function assertReady(string $what): void
    {
        if (! $this->initialized) {
            throw new SteamException(
                "Call init() before accessing {$what} — Steam interfaces are unavailable until the API is initialized.",
            );
        }
    }

    /**
     * Register an async CallResult handle so the pump can resolve it when the
     * matching SteamAPICallCompleted_t (id 703) arrives. The handle is keyed by
     * its SteamAPICall_t; without registration await() would hang forever.
     *
     * @param  int  $timeoutMs  client-side timeout; the handle is rejected with
     *                          'timeout' if no result arrives in this window.
     */
    public function registerCallResult(CallResultHandle $handle, int $timeoutMs = self::CALL_RESULT_TIMEOUT_MS): CallResultHandle
    {
        $key = (string) $handle->callId;
        $this->pendingCallResults[$key] = $handle;
        $this->callResultDeadlines[$key] = microtime(true) + ($timeoutMs / 1000);

        return $handle;
    }

    private function drainCallbacks(mixed $pipe): void
    {
        $this->sweepCallResultTimeouts();

        $this->ffi->call('SteamAPI_ManualDispatch_RunFrame', $pipe);

        $callbackMsg = $this->ffi->newCdata('CallbackMsg_t');

        while ($this->ffi->call('SteamAPI_ManualDispatch_GetNextCallback', $pipe, $this->ffi->addr($callbackMsg)) !== 0) {
            $callbackId = (int) $callbackMsg->m_iCallback;

            // A completed async CallResult surfaces as SteamAPICallCompleted_t (703);
            // resolve it BEFORE FreeLastCallback frees the buffer m_pubParam points into.
            if ($callbackId === self::STEAM_API_CALL_COMPLETED) {
                $this->resolveApiCall($pipe, $callbackMsg);
            }

            $structName = class_exists(CallbackRegistry::class)
                ? CallbackRegistry::getStruct($callbackId)
                : null;

            $this->logger->debug('Steam callback', ['id' => $callbackId, 'struct' => $structName ?? 'Unknown']);

            $event = new SteamCallbackEvent($callbackId, $structName ?? 'Unknown', $callbackMsg);
            $this->dispatcher->dispatch($event);

            $this->ffi->call('SteamAPI_ManualDispatch_FreeLastCallback', $pipe);
        }
    }

    /**
     * Unwrap a SteamAPICallCompleted_t envelope, match it to a pending handle by
     * its SteamAPICall_t, fetch the typed result via GetAPICallResult, and
     * resolve (or reject on IOFailure) that exact handle. Matching on the
     * SteamAPICall_t — not the callback id — keeps concurrent calls of the same
     * type from cross-resolving.
     */
    private function resolveApiCall(mixed $pipe, mixed $callbackMsg): void
    {
        // Escape hatch: deref the uint8_t* envelope as SteamAPICallCompleted_t*.
        // SteamFFIInterface has no typed cast() wrapper yet (adding one ripples to
        // every mock implementer); use the raw \FFI handle here.
        // @phpstan-ignore-next-line (cast() lives on \FFI, not the object return type)
        $completed = $this->ffi->ffi()->cast('SteamAPICallCompleted_t*', $callbackMsg->m_pubParam);

        $hAsyncCall = $completed->m_hAsyncCall;
        $key = (string) $hAsyncCall;

        $handle = $this->pendingCallResults[$key] ?? null;
        if ($handle === null) {
            // Another subsystem's CallResult (or one we never registered) — ignore.
            return;
        }

        $realCallbackId = (int) $completed->m_iCallback;
        $cubParam = (int) $completed->m_cubParam;

        // m_cubParam is backend-controlled; a zero/negative size would build char[0],
        // which PHP FFI rejects. Treat a non-positive payload as a failed result.
        if ($cubParam <= 0) {
            unset($this->pendingCallResults[$key], $this->callResultDeadlines[$key]);
            $handle->reject('empty CallResult payload');

            return;
        }

        // The envelope's real callback id should equal what the handle expected; a
        // mismatch signals a mis-registration. Log it, but still resolve — the
        // SteamAPICall_t match is authoritative and this path is unverified live.
        if ($realCallbackId !== $handle->expectedCallbackId) {
            $this->logger->warning('CallResult callback id mismatch', [
                'expected' => $handle->expectedCallbackId,
                'actual' => $realCallbackId,
            ]);
        }

        $buffer = $this->ffi->newCdata("char[{$cubParam}]");
        $failed = $this->ffi->newCdata('uint8_t');

        $ok = $this->ffi->call(
            'SteamAPI_ManualDispatch_GetAPICallResult',
            $pipe,
            $hAsyncCall,
            $this->ffi->addr($buffer),
            $cubParam,
            $realCallbackId,
            $this->ffi->addr($failed),
        );

        unset($this->pendingCallResults[$key], $this->callResultDeadlines[$key]);

        if ($ok === 0 || $failed->cdata !== 0) {
            $handle->reject('IOFailure (Steam backend)');

            return;
        }

        $handle->resolve($buffer);
    }

    /** Reject and drop any pending CallResult whose client-side deadline elapsed. */
    private function sweepCallResultTimeouts(): void
    {
        $now = microtime(true);

        foreach ($this->callResultDeadlines as $key => $deadline) {
            if ($deadline <= $now) {
                $this->pendingCallResults[$key]->reject('timeout');
                unset($this->pendingCallResults[$key], $this->callResultDeadlines[$key]);
            }
        }
    }
}
