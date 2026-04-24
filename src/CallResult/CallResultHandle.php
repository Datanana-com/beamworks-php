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
     * Suspend the current Fiber until this call result is resolved.
     * Must be called from within a Fiber (e.g. inside a SteamClient::start() pump).
     *
     * @throws SteamCallResultException if the call failed
     * @throws \FiberError if called outside a Fiber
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
