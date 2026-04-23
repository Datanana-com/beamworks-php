# Callback Guide

Steam callbacks are asynchronous notifications pushed from the Steam client to your application
(e.g. "stats loaded", "auth ticket ready"). beamworks-php delivers them as PSR-14 events via a
Fiber-based pump that uses Valve's **manual dispatch mode** — the correct non-C++ path for flat
API consumers.

---

## Manual dispatch mode

Valve provides two callback dispatch strategies. The simpler one (`SteamAPI_RunCallbacks`) relies
on the C++ callback registration system and does not work through the flat API. Manual dispatch is
the correct path:

```
SteamAPI_ManualDispatch_Init()         // called once after SteamAPI_InitFlat

// on each frame:
SteamAPI_ManualDispatch_RunFrame(pipe)
while GetNextCallback(pipe, &msg):
    handle(msg)
    FreeLastCallback(pipe)
```

`SteamClient::init()` calls `SteamAPI_ManualDispatch_Init` automatically, so you never need to
call it yourself.

---

## How the pump works

`SteamClient::start()` spawns a PHP `Fiber`. On every `tick()` call the Fiber runs one drain cycle:

1. `SteamAPI_ManualDispatch_RunFrame` — tell the Steam client to queue any pending callbacks.
2. Loop `SteamAPI_ManualDispatch_GetNextCallback` until the queue is empty.  For each callback:
   - Read `m_iCallback` (the callback ID integer).
   - Check whether any pending `CallResultHandle` is waiting for this ID and resolve it.
   - Look up the struct name in `CallbackRegistry` (e.g. `1101 → 'UserStatsReceived_t'`).
   - Construct a `SteamCallbackEvent` and dispatch it via the PSR-14 dispatcher.
   - Call `SteamAPI_ManualDispatch_FreeLastCallback` to release the buffer.
3. Suspend the Fiber — control returns to the caller until the next `tick()`.

---

## Listening to callbacks with `SteamEventDispatcher`

The bundled `SteamEventDispatcher` is a minimal PSR-14 implementation. Register listeners before
starting the pump:

```php
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\SteamClient;

$dispatcher = new SteamEventDispatcher();

// Listen to ALL callbacks
$dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $event): void {
    echo "Callback #{$event->callbackId}: {$event->structName}\n";
});

$client = SteamClient::create($dispatcher);
$client->init(480);
$client->start();

while (true) {
    $client->tick();
    usleep(16_000);
}
```

You can also inject any PSR-14-compliant dispatcher (Symfony EventDispatcher, League Event, etc.)
instead of the bundled one:

```php
use Symfony\Component\EventDispatcher\EventDispatcher;

$dispatcher = new EventDispatcher();
$dispatcher->addListener(SteamCallbackEvent::class, $myListener);

$client = SteamClient::create($dispatcher);
```

---

## Filtering by callback ID

All callbacks arrive as `SteamCallbackEvent`. Distinguish them by `callbackId` or `structName`:

```php
$dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $event): void {
    if ($event->callbackId === 1101) { // UserStatsReceived_t
        echo "Stats loaded for game.\n";
    }
});
```

### Common callback IDs

| Struct name | ID | Triggered by |
|---|---|---|
| `UserStatsReceived_t` | 1101 | `UserStats::requestUserStats()` completing |
| `UserStatsStored_t` | 1102 | `UserStats::storeStats()` completing |
| `UserAchievementStored_t` | 1103 | Achievement successfully stored |
| `GetAuthSessionTicketResponse_t` | 163 | `User::getAuthTicketForWebApi()` ready |

---

## Listening for stats loaded

`UserStats::requestUserStats()` is asynchronous — it returns a `CallResultHandle` and the actual
stats are only available after the `UserStatsReceived_t` callback fires.

```php
use DatananaCom\BeamworksPhp\Api\UserStats;
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\SteamClient;

$dispatcher = new SteamEventDispatcher();
$dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $event) use ($ffi): void {
    if ($event->callbackId !== 1101) {
        return;
    }

    // Stats are now available — read them
    $stats = new UserStats($ffi);
    $wins = $stats->getStatInt('NumWins');
    echo "Wins: {$wins}\n";
});

$client = SteamClient::create($dispatcher);
$client->init(480);

$stats = new UserStats($ffi);
$handle = $stats->requestUserStats($steamId); // kick off the async request

$client->start();

while (true) {
    $client->tick();
    usleep(16_000);
}
```

---

## `CallResultHandle` and `await()`

Some Steam calls return a `SteamAPICall_t` handle that resolves to a result struct later. These
are wrapped as `CallResultHandle`:

```php
$handle = $stats->requestUserStats($steamId);
// $handle->isReady() === false immediately after the call

// Later, once the pump has delivered the callback:
// $handle->isReady() === true
```

If you are writing code that runs **inside a Fiber** (e.g. a coroutine in your own game loop),
you can use `await()` to suspend until the result is ready:

```php
// Must be called from within a Fiber
$result = $handle->await(); // suspends this Fiber; resumes when the callback fires
```

`await()` throws a `\RuntimeException` if the call result arrives with a failure flag, and a
`\FiberError` if called outside a Fiber context.

> **Note:** `await()` works because the pump Fiber and your code Fiber share the same thread.
> When your Fiber suspends via `await()`, the pump Fiber can run and eventually resolve the handle,
> at which point `await()` wakes back up. This only works if both Fibers are driven by the same
> scheduler (e.g. the `tick()` loop).

---

## Auth ticket example

```php
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\SteamClient;

$dispatcher = new SteamEventDispatcher();
$dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $event): void {
    if ($event->callbackId !== 163) { // GetAuthSessionTicketResponse_t
        return;
    }
    echo "Auth ticket is ready.\n";
    // The raw CData struct is available at $event->rawData if you need to inspect it directly.
});

$client = SteamClient::create($dispatcher);
$client->init(480);

$user = new User($ffi);
$ticketHandle = $user->getAuthTicketForWebApi('myservice'); // kicks off the async request

$client->start();

while (true) {
    $client->tick();
    usleep(16_000);
}
```

---

## Stopping the pump

Call `$client->stop()` to signal the Fiber to exit cleanly on its next resume, or
`$client->shutdown()` to stop the pump **and** call `SteamAPI_Shutdown`. Both are idempotent.

```php
$client->stop();    // stops pump, Steam API stays active
$client->shutdown(); // stops pump + SteamAPI_Shutdown
```

A shutdown hook registered in `init()` ensures `shutdown()` is called automatically at PHP
process exit, so explicit teardown is only required if you need to control timing precisely.
