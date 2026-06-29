---
applyTo: "src/Events/**,src/CallResult/**"
---

# Callbacks + CallResults

## Manual dispatch mode (ONLY correct path)

Init once: `SteamAPI_ManualDispatch_Init()`.
Each tick:
1. `SteamAPI_ManualDispatch_RunFrame($hSteamPipe)`
2. Loop `SteamAPI_ManualDispatch_GetNextCallback($hSteamPipe, &$callbackMsg)` while returns true
3. For each: lookup `callbackId` in `CallbackRegistry::MAP`, unpack struct, dispatch PSR-14 event
4. `SteamAPI_ManualDispatch_FreeLastCallback($hSteamPipe)` after each callback

**NEVER call `SteamAPI_RunCallbacks` directly.** Non-C++ path does not use it.

## SteamCallbackEvent (`src/Events/SteamCallbackEvent.php`)

Fields: `int $callbackId`, `string $structName`, `mixed $rawData = null`.
Dispatched for every callback. Typed sub-events may be dispatched additionally per struct.

## SteamEventDispatcher (`src/Events/SteamEventDispatcher.php`)

Bundled dispatcher. `addListener(class-string $eventClass, callable $listener)`.
Supports `StoppableEventInterface` — stops propagation when `isPropagationStopped()` returns true.
Used by default; replaced by injecting `EventDispatcherInterface` into `SteamClient`.

## PSR-14 primary API

`SteamClient` accepts `EventDispatcherInterface` in constructor. All callbacks dispatched through it.
Consumer: construct and wire before `create()`:
```php
$disp = new SteamEventDispatcher();
$disp->addListener(SteamCallbackEvent::class, fn($e) => ...);
$client = SteamClient::create(dispatcher: $disp);
```

## CallResultHandle (`src/CallResult/CallResultHandle.php`)

Returned for Api methods that yield `SteamAPICall_t`.
`await()`: suspends current Fiber until `ManualDispatch_GetAPICallResult` resolves; throws on failure.
ONLY call `await()` from within Fiber context (inside `SteamClient::start()` or `tick()` callback).
Never await inline inside Api method — return handle to caller.

## Callback IDs

Defined in `generated/CallbackRegistry.php` as `MAP` array: `[int $id => string $structName]`.
Source of truth: `steam_api.json` → `callback_structs[].id`.
Never hardcode callback IDs in `src/` — always reference `CallbackRegistry::MAP`.
