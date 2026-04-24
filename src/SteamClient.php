<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp;

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\Exception\SteamInitException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\CallbackRegistry;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class SteamClient
{
    private bool $initialized = false;

    /** @var \Fiber<void, void, void, void>|null */
    private ?\Fiber $fiber = null;

    private bool $stopRequested = false;

    /** @var array<string, CallResultHandle> key = stringified SteamAPICall_t */
    private array $pendingCallResults = [];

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
        $this->logger->info('Steam pump stopped');
    }

    public function isInitialized(): bool
    {
        return $this->initialized;
    }

    private function drainCallbacks(mixed $pipe): void
    {
        $this->ffi->call('SteamAPI_ManualDispatch_RunFrame', $pipe);

        $callbackMsg = $this->ffi->newCdata('CallbackMsg_t');

        while ($this->ffi->call('SteamAPI_ManualDispatch_GetNextCallback', $pipe, $this->ffi->addr($callbackMsg)) !== 0) {
            $callbackId = (int) $callbackMsg->m_iCallback;

            $this->resolveCallResults($callbackId, $callbackMsg);

            $structName = class_exists(CallbackRegistry::class)
                ? CallbackRegistry::getStruct($callbackId)
                : null;

            $this->logger->debug('Steam callback', ['id' => $callbackId, 'struct' => $structName ?? 'Unknown']);

            $event = new SteamCallbackEvent($callbackId, $structName ?? 'Unknown', $callbackMsg);
            $this->dispatcher->dispatch($event);

            $this->ffi->call('SteamAPI_ManualDispatch_FreeLastCallback', $pipe);
        }
    }

    private function resolveCallResults(int $callbackId, mixed $callbackMsg): void
    {
        foreach ($this->pendingCallResults as $key => $handle) {
            if ($handle->expectedCallbackId === $callbackId) {
                $handle->resolve($callbackMsg);
                unset($this->pendingCallResults[$key]);
            }
        }
    }
}
