<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Events;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\EventDispatcher\ListenerProviderInterface;
use Psr\EventDispatcher\StoppableEventInterface;

final class SteamEventDispatcher implements EventDispatcherInterface, ListenerProviderInterface
{
    /** @var array<string, list<callable(object): mixed>> */
    private array $listeners = [];

    /** @param callable(object): mixed $listener */
    public function addListener(string $eventClass, callable $listener): void
    {
        $this->listeners[$eventClass][] = $listener;
    }

    public function dispatch(object $event): object
    {
        $listeners = $this->listeners[$event::class] ?? [];
        foreach ($listeners as $listener) {
            if ($event instanceof StoppableEventInterface && $event->isPropagationStopped()) {
                break;
            }
            $listener($event);
        }

        return $event;
    }

    /** @return iterable<callable> */
    public function getListenersForEvent(object $event): iterable
    {
        return $this->listeners[$event::class] ?? [];
    }
}
