# Architecture

beamworks-php is built as three strict layers. Code always flows top-to-bottom; **no layer may
skip the one below it**, and userland code must never reach below `SteamApi\*`.

## Layer diagram

```
SteamClient          ← init/shutdown, Fiber pump, PSR-14 dispatch, exception mapping
    │
SteamApi\*           ← typed PHP wrappers per interface (User, Friends, UserStats, …)
    │                   returns DTOs from src/Dto/; marshals strings/pointers
SteamFFI             ← raw FFI::cdef handle; exposes ->call() and ->ffi() escape hatch
    │
generated/           ← codegen output: cdef header, PHP enums, CallbackRegistry
                        (committed + ships in Composer tarballs — never hand-edit)
```

---

## Layer 1 — `SteamFFI` (`src/Ffi/`)

`SteamFFI` is the only class that touches `\FFI` directly. It loads the cdef header produced by
`bin/codegen`, initialises `FFI::cdef()` with the platform-appropriate Steam library, and exposes
a small, safe API to the layers above:

| Method | Purpose |
|---|---|
| `SteamFFI::load(?string $cdefPath, ?string $libPath, ?LoggerInterface $logger): self` | Singleton factory. Resolves paths from `generated/`, the `STEAMWORKS_LIB_PATH` env var, or explicit arguments. Logs resolution path at `debug` level. |
| `->call(string $fn, mixed ...$args): mixed` | Invoke a flat Steam function by name. |
| `->ffi(): object` | Raw `\FFI` escape hatch — use only when the typed wrappers fall short. |
| `->newCdata(string $type): mixed` | Allocate a C value (`\FFI::new()`). |
| `->addr(mixed $cdata): mixed` | Take a pointer to a C value (`\FFI::addr()`). |
| `->toString(mixed $cdata): string` | Convert a C string buffer to a PHP string (`\FFI::string()`). |
| `->newBuffer(string $bytes): mixed` | Allocate a C `char[]` buffer and copy `$bytes` into it (binary-safe, NUL bytes preserved). Use for `void*` in-parameters. |
| `->readBytes(mixed $cdata, int $length): string` | Read exactly `$length` bytes from a C buffer; NUL-safe (unlike `toString()` which stops at the first NUL). |

`SteamFFI::load()` also runs `CdefPreprocessor` over the header before passing it to `FFI::cdef()`.
The preprocessor strips `#include`, `#pragma`, `#define`, and C/C++ comments — anything that
`FFI::cdef` cannot parse. It then validates the result and throws `SteamCdefException` if any C++
syntax (classes, namespaces, default arguments) survives. Missing library throws
`SteamLibraryNotFoundException`.

**Library resolution order:**
1. Explicit `$libPath` argument.
2. `STEAMWORKS_LIB_PATH` environment variable.
3. `generated/bin/` — populated by `bin/sync-sdk` (library-local, dev/CI path; checks `libsteam_api.so` / `steam_api64.dll` / `libsteam_api.dylib` per platform).
4. Consumer project root — the directory containing `vendor/` (found by walking up the install path); user drops the library file alongside their `composer.json`.
5. Consumer project root `sdk/` subtree — `sdk/redistributable_bin/win64/` (Windows), `sdk/redistributable_bin/linux64/` (Linux), `sdk/redistributable_bin/` (macOS); matches the standard Valve redistributable layout.

---

## Layer 2 — `SteamApi\*` (`src/Api/`)

One class per Steam interface. Each class receives a `SteamFFIInterface` at construction, calls
the matching accessor function (e.g. `SteamAPI_SteamUser_v023`) to get the opaque interface
pointer, and then wraps every method as a typed PHP method.

Responsibilities of this layer:
- Allocate `CData` buffers for out-parameters via `$ffi->newCdata()`.
- Marshal PHP strings to C strings and vice versa.
- Return **DTOs** from `src/Dto/` instead of raw `CData` (e.g. `SteamId`, `AuthTicketHandle`).
- Convert `uint8_t` booleans to PHP `bool`.
- Return `null` for methods that signal "not found" via a false/zero return code.

Currently implemented interfaces:

| Class | Steam interface | Key methods |
|---|---|---|
| `Api\User` | `ISteamUser` | `getSteamId()`, `isLoggedOn()`, `getAuthTicketForWebApi()` |
| `Api\Friends` | `ISteamFriends` | `getPersonaName()`, `getFriendPersonaName()`, `getFriendCount()`, `getFriends()` |
| `Api\UserStats` | `ISteamUserStats` | `getStatInt()`, `getStatFloat()`, `setStatInt()`, `setStatFloat()`, `setAchievement()`, `clearAchievement()`, `getAchievement()`, `storeStats()`, `requestUserStats()` |
| `Api\Apps` | `ISteamApps` | `isSubscribed()`, `isAppInstalled()`, `isDlcInstalled()`, `getAppBuildId()`, `getCurrentGameLanguage()`, `getCurrentBetaName()` |
| `Api\Utils` | `ISteamUtils` | `getAppId()`, `getServerRealTime()`, `getSecondsSinceAppActive()`, `isOverlayEnabled()`, `getCurrentBatteryPower()`, `getIpCountry()`, `getSteamUiLanguage()` |
| `Api\RemoteStorage` | `ISteamRemoteStorage` | `fileWrite()`, `fileRead()`, `fileDelete()`, `getQuota()`, `getFileNameAndSize()`, `setCloudEnabledForApp()` |
| `Api\Inventory` | `ISteamInventory` | `getAllItems()`, `getResultItems()`, `getResultStatus()`, `destroyResult()`, `consumeItem()`, `getItemDefinitionProperty()` |
| `Api\Ugc` | `ISteamUGC` | `subscribeItem()`, `unsubscribeItem()`, `getSubscribedItems()`, `getItemState()`, `downloadItem()`, `createQueryAllUgcRequest()`, `sendQueryUgcRequest()`, `createItem()`, `submitItemUpdate()`, `setUserItemVote()` |
| `Api\Input` | `ISteamInput` | `init()`, `getConnectedControllers()`, `getActionSetHandle()`, `activateActionSet()`, `getDigitalActionData()`, `getAnalogActionData()`, `triggerVibration()`, `setLEDColor()`, `getInputTypeForHandle()` |
| `Api\Screenshots` | `ISteamScreenshots` | `writeScreenshot()`, `addScreenshotToLibrary()`, `triggerScreenshot()`, `hookScreenshots()`, `setLocation()`, `tagUser()` |
| `Api\Music` | `ISteamMusic` | `isEnabled()`, `isPlaying()`, `getPlaybackStatus()`, `play()`, `pause()`, `playNext()`, `getVolume()`, `setVolume()` |
| `Api\RemotePlay` | `ISteamRemotePlay` | `getSessionCount()`, `getSessionIds()`, `getSessionSteamId()`, `getSessionClientName()`, `getSessionClientResolution()`, `sendRemotePlayTogetherInvite()` |
| `Api\Timeline` | `ISteamTimeline` | `setTimelineGameMode()`, `addInstantaneousEvent()`, `addRangeEvent()`, `startGamePhase()`, `addGamePhaseTag()`, `setGamePhaseAttribute()`, `doesEventRecordingExist()` |
| `Api\ParentalSettings` | `ISteamParentalSettings` | `isParentalLockEnabled()`, `isAppBlocked()`, `isFeatureBlocked()` |

---

## Layer 3 — `SteamClient` (`src/SteamClient.php`)

The user-facing entry point. Responsibilities:

- **`SteamClient::create(?EventDispatcherInterface, ?SteamFFIInterface, ?LoggerInterface)`** —
  factory; wires FFI and dispatcher together. Logger is forwarded to `SteamFFI::load()` when
  auto-resolving FFI.
- **`->init(int $appId)`** — writes `steam_appid.txt` if absent, calls `SteamAPI_InitFlat`,
  enables manual dispatch mode, and registers a shutdown hook. Throws `SteamInitException` on
  failure.
- **`->start(int $intervalMs = 16)`** — spawns a PHP `Fiber` that loops: run one frame, suspend,
  repeat. The caller drives the loop by calling `->tick()`.
- **`->tick()`** — resume the Fiber by one frame. Use this in Octane / daemon event loops where
  you own the scheduler.
- **`->stop()`** — signals the Fiber to exit cleanly on its next resume.
- **`->shutdown()`** — calls `->stop()` then `SteamAPI_Shutdown`. Idempotent. Clears cached wrappers.
- **`->user()` / `->friends()` / `->stats()` / `->apps()` / `->utils()` / `->remoteStorage()` /
  `->inventory()` / `->ugc()` / `->input()` / `->screenshots()` / `->music()` / `->remotePlay()` /
  `->timeline()` / `->parentalSettings()`** — typed `SteamApi\*` wrappers, built lazily from the
  client's own FFI handle and cached. These are how userland reaches Layer 2 — consumers never
  construct wrappers or touch `SteamFFI` themselves. They throw `SteamException` if called before
  `->init()`.

The callback pump inside the Fiber calls Valve's manual dispatch API on every frame:

```
SteamAPI_ManualDispatch_RunFrame
    └─ while GetNextCallback
           ├─ resolve pending CallResultHandles
           ├─ dispatch SteamCallbackEvent via PSR-14
           └─ FreeLastCallback
```

PSR-14 is the sole mechanism for delivering callbacks to userland. The bundled
`SteamEventDispatcher` is a minimal implementation of both `EventDispatcherInterface` and
`ListenerProviderInterface`; any PSR-14-compliant dispatcher (Symfony, League, etc.) can be
injected instead.

---

## Generated artifacts (`generated/`)

`generated/` is produced by `bin/sync-sdk` + `bin/codegen`. The PHP + cdef artifacts
(`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) **are** committed
to git **and** bundled into the Composer tarballs published to Packagist — this is what lets
`composer require` work without running codegen, so end-users get the pre-built artefacts without SDK
access. Only `generated/bin` and `generated/steam_api.json` are gitignored. Never hand-edit —
regenerate via `bin/sync-sdk` + `bin/codegen`. Three files:

| File | Purpose |
|---|---|
| `steam_api.cdef.h` | Preprocessed C header for `FFI::cdef`. No C++ syntax, no macros. |
| `SteamTypes.php` | PHP backed enums + constants mirroring `EResult`, `k_iCallbackXxx`, etc. |
| `CallbackRegistry.php` | `int callbackId => string structName` map used by the pump dispatcher. |

The codegen source of truth is `steam_api.json` from the SDK. See [sdk-sync.md](sdk-sync.md).

---

## Exception hierarchy (`src/Exception/`)

All library exceptions extend `SteamException extends \RuntimeException`. Existing
`catch (\RuntimeException)` blocks continue to work.

| Exception | Thrown by | Condition |
|---|---|---|
| `SteamLibraryNotFoundException` | `SteamFFI::load()` | 32-bit PHP, explicit lib path missing, auto-detect failed |
| `SteamCdefException` | `SteamFFI::load()` | cdef header missing or contains C++ syntax after preprocessing |
| `SteamInitException` | `SteamClient::init()` | `SteamAPI_InitFlat` returns non-zero |
| `SteamCallResultException` | `CallResultHandle::await()` | pump called `reject()` on the handle |

---

## `SteamCallbackId` enum (`src/Events/`)

A PHP 8.1 backed `enum SteamCallbackId: int` exposing the stable, well-known callback IDs. Use
instead of magic integers in listener code:

```php
if ($event->callbackId === SteamCallbackId::UserStatsReceived->value) { ... }
```

Values mirror the SDK constants and rarely change between SDK versions. The full set of callback
IDs for generated structs is in `Generated\CallbackRegistry`.

---

## Golden rules

1. **Never call FFI directly from userland.** All FFI access goes through `SteamApi\*` wrappers.
   If a wrapper does not exist yet, add one rather than reaching through to `SteamFFI::ffi()`.

2. **Never hand-edit anything under `generated/`.** The PHP + cdef artifacts (`SteamTypes.php`,
   `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) **are** committed to git and
   ship in the published Composer tarballs — this is what lets `composer require` work without
   running codegen. (Only `generated/bin` and `generated/steam_api.json` are gitignored.) Modify
   codegen templates in `bin/codegen` or type-mapping logic in `src/Codegen/`, then re-run
   `bin/codegen`.

3. **Every new flat function binding needs all four artefacts:** a DTO in `src/Dto/`, an `Api`
   method, a unit test, and a round-trip case in the single fake-shim contract suite.

4. **Callbacks are events.** No polling loops in userland code. Subscribe to
   `SteamCallbackEvent` (or a typed subclass) via the PSR-14 dispatcher.

5. **No Steam Web API.** The Steam Web API is out of scope. Use direct HTTP clients or
   `xPaw/steamid` in the consuming application.
