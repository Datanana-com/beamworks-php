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
   - If it is a completed CallResult (`SteamAPICallCompleted_t`, id `703`), match it to a
     registered `CallResultHandle` by its `SteamAPICall_t` and resolve that handle.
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

## Loading another user's stats

`UserStats::requestUserStats()` is asynchronous. It returns a `CallResultHandle` that the running
`SteamClient` must register; the result is delivered as a one-shot **CallResult** (not a broadcast
event), so drive the pump until the handle is ready rather than listening for a callback ID.

```php
use DatananaCom\BeamworksPhp\SteamClient;

$client = SteamClient::create();
$client->init(480);

$stats = $client->stats();
$steamId = 76561197960287930; // the user whose stats you want to load

// requestUserStats() is a CallResult: register the returned handle so the pump can
// resolve it (registerCallResult() returns the same handle), then drive tick().
$handle = $client->registerCallResult($stats->requestUserStats($steamId));

$client->start();
while (! $handle->isReady()) {
    $client->tick();
    usleep(16_000);
}

$handle->await(); // throws on failure/timeout; returns the raw UserStatsReceived_t buffer
$wins = $stats->getStatInt('NumWins'); // stats are now cached client-side
echo "Wins: {$wins}\n";
```

---

## `CallResultHandle` and `await()`

Some Steam calls return a `SteamAPICall_t` handle that resolves to a result struct later. These
are wrapped as `CallResultHandle`. **Register the handle with the client** or it never resolves:

```php
// Continues the example above ($client initialized, $stats = $client->stats(), $steamId set):
$handle = $client->registerCallResult($stats->requestUserStats($steamId));
// $handle->isReady() === false immediately after the call

// Drive the pump until the result arrives:
while (! $handle->isReady()) {
    $client->tick();
    usleep(16_000);
}
// $handle->isReady() === true

$result = $handle->await(); // ready now → returns the raw result buffer
```

Once the handle is ready, `await()` returns immediately and can be called from anywhere. If you
call `await()` **before** it is ready, it suspends the current Fiber via `Fiber::suspend()`, so in
that case it must run inside a Fiber that a scheduler resumes after the pump resolves the handle.

`await()` throws a `SteamCallResultException` if the call failed or timed out, and a `\FiberError`
if it is not yet ready and called outside a Fiber.

> **Note:** the simplest, most portable pattern is the poll-until-ready loop above
> (`tick()` until `isReady()`, then `await()`). The bare in-Fiber `await()` only wakes up if your
> code Fiber and the pump are driven by the same external scheduler; if you are unsure, prefer the
> explicit drive loop. A **registered** handle whose call never completes is rejected after the
> client-side timeout (default 30s), so `await()` will not hang. An **unregistered** handle is never
> tracked and never resolves — always register before awaiting.

---

## Auth ticket example

```php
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

$ticketHandle = $client->user()->getAuthTicketForWebApi('myservice'); // kicks off the async request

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
