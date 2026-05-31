<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\CallResult;

use DatananaCom\BeamworksPhp\Exception\SteamCallResultException;

final class CallResultHandle
{
    private bool $ready = false;

    private mixed $result = null;

    private ?string $error = null;

    public function __construct(
        public readonly int|float $callId, // SteamAPICall_t (uint64)
        public readonly int $expectedCallbackId,
    ) {}

    /** @internal Used by the pump to resolve this handle */
    public function resolve(mixed $result): void
    {
        $this->result = $result;
        $this->ready = true;
    }

    /** @internal Used by the pump to reject this handle */
    public function reject(string $error): void
    {
        $this->error = $error;
        $this->ready = true;
    }

    public function isReady(): bool
    {
        return $this->ready;
    }

    /**
     * Block until this call result is resolved, then return the result struct.
     *
     * If the handle is already resolved — drive the pump with SteamClient::tick()
     * until isReady() is true — this returns immediately and may be called from
     * anywhere. If it is NOT yet ready it suspends the current Fiber via
     * Fiber::suspend(), so in that case it must run inside a Fiber that a scheduler
     * resumes after the pump resolves the handle.
     *
     * The handle must have been registered via SteamClient::registerCallResult();
     * an unregistered handle never resolves.
     *
     * @throws SteamCallResultException if the call failed or timed out
     * @throws \FiberError if not ready and called outside a Fiber
     */
    public function await(): mixed
    {
        while (! $this->ready) {
            \Fiber::suspend();
        }
        if ($this->error !== null) {
            throw new SteamCallResultException("CallResult failed: {$this->error}");
        }

        return $this->result;
    }
}
