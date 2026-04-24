<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use Psr\EventDispatcher\StoppableEventInterface;

describe('SteamEventDispatcher', function () {
    it('dispatches an event to a registered listener', function () {
        $dispatcher = new SteamEventDispatcher;
        $received = null;

        $dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $e) use (&$received): void {
            $received = $e;
        });

        $event = new SteamCallbackEvent(101, 'SomeStruct');
        $dispatcher->dispatch($event);

        expect($received)->toBe($event);
    });

    it('dispatches to multiple listeners in registration order', function () {
        $dispatcher = new SteamEventDispatcher;
        $order = [];

        $dispatcher->addListener(SteamCallbackEvent::class, function () use (&$order): void {
            $order[] = 1;
        });
        $dispatcher->addListener(SteamCallbackEvent::class, function () use (&$order): void {
            $order[] = 2;
        });
        $dispatcher->addListener(SteamCallbackEvent::class, function () use (&$order): void {
            $order[] = 3;
        });

        $dispatcher->dispatch(new SteamCallbackEvent(1, 'X'));

        expect($order)->toBe([1, 2, 3]);
    });

    it('returns the event object from dispatch()', function () {
        $dispatcher = new SteamEventDispatcher;
        $event = new SteamCallbackEvent(42, 'Foo');

        $returned = $dispatcher->dispatch($event);

        expect($returned)->toBe($event);
    });

    it('does not call listeners for different event classes', function () {
        $dispatcher = new SteamEventDispatcher;
        $called = false;

        $dispatcher->addListener(SteamCallbackEvent::class, function () use (&$called): void {
            $called = true;
        });

        $dispatcher->dispatch(new stdClass); // different class

        expect($called)->toBeFalse();
    });

    it('stops propagation when StoppableEventInterface::isPropagationStopped() returns true', function () {
        $dispatcher = new SteamEventDispatcher;
        $order = [];

        $stoppable = new class implements StoppableEventInterface
        {
            private bool $stopped = false;

            public function stop(): void
            {
                $this->stopped = true;
            }

            public function isPropagationStopped(): bool
            {
                return $this->stopped;
            }
        };

        $dispatcher->addListener($stoppable::class, function ($e) use (&$order): void {
            $order[] = 1;
            $e->stop();
        });
        $dispatcher->addListener($stoppable::class, function () use (&$order): void {
            $order[] = 2;
        });

        $dispatcher->dispatch($stoppable);

        expect($order)->toBe([1]);
    });

    it('getListenersForEvent() returns registered listeners for the event class', function () {
        $dispatcher = new SteamEventDispatcher;
        $l1 = fn () => null;
        $l2 = fn () => null;

        $dispatcher->addListener(SteamCallbackEvent::class, $l1);
        $dispatcher->addListener(SteamCallbackEvent::class, $l2);

        $listeners = iterator_to_array($dispatcher->getListenersForEvent(new SteamCallbackEvent(1, 'X')));

        expect($listeners)->toBe([$l1, $l2]);
    });

    it('getListenersForEvent() returns empty iterable when no listeners registered', function () {
        $dispatcher = new SteamEventDispatcher;

        $listeners = iterator_to_array($dispatcher->getListenersForEvent(new SteamCallbackEvent(1, 'X')));

        expect($listeners)->toBe([]);
    });
});
