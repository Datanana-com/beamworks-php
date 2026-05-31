<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\CallResult\CallResultHandle;
use DatananaCom\BeamworksPhp\Exception\SteamCallResultException;

describe('CallResultHandle', function () {
    it('isReady() returns false on construction', function () {
        $handle = new CallResultHandle(12345, 101);
        expect($handle->isReady())->toBeFalse();
    });

    it('isReady() returns true after resolve()', function () {
        $handle = new CallResultHandle(12345, 101);
        $handle->resolve('some result');
        expect($handle->isReady())->toBeTrue();
    });

    it('isReady() returns true after reject()', function () {
        $handle = new CallResultHandle(12345, 101);
        $handle->reject('something went wrong');
        expect($handle->isReady())->toBeTrue();
    });

    it('await() returns the resolved value inside a Fiber', function () {
        $handle = new CallResultHandle(99, 202);
        $handle->resolve('my data');

        $fiber = new Fiber(function () use ($handle): mixed {
            return $handle->await();
        });

        $result = $fiber->start();

        // Fiber should be terminated (not suspended) since handle was already ready
        expect($fiber->isTerminated())->toBeTrue();
        expect($fiber->getReturn())->toBe('my data');
    });

    it('await() throws SteamCallResultException after reject() inside a Fiber', function () {
        $handle = new CallResultHandle(99, 202);
        $handle->reject('API call failed');

        $fiber = new Fiber(function () use ($handle): void {
            $handle->await();
        });

        expect(fn () => $fiber->start())
            ->toThrow(SteamCallResultException::class, 'CallResult failed: API call failed');
    });

    it('exposes callId and expectedCallbackId as readonly properties', function () {
        $handle = new CallResultHandle(777, 303);
        expect($handle->callId)->toBe(777);
        expect($handle->expectedCallbackId)->toBe(303);
    });

    it('accepts a float callId (uint64 SteamAPICall_t above PHP_INT_MAX)', function () {
        // SteamAPICall_t is uint64; values past PHP_INT_MAX arrive as float and
        // must round-trip unchanged so the pump's string key stays stable.
        $raw = 9.2233720368548e18;
        $handle = new CallResultHandle($raw, 1101);
        expect($handle->callId)->toBe($raw)
            ->and((string) $handle->callId)->toBe((string) $raw);
    });

    it('await() suspends until resolved when handle is not yet ready', function () {
        $handle = new CallResultHandle(1, 1);

        $fiber = new Fiber(function () use ($handle): mixed {
            return $handle->await();
        });

        $fiber->start(); // will suspend inside await() since not ready
        expect($fiber->isSuspended())->toBeTrue();

        $handle->resolve('late result');
        $fiber->resume(); // should now complete

        expect($fiber->isTerminated())->toBeTrue();
        expect($fiber->getReturn())->toBe('late result');
    });
});
