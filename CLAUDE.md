# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Agent Convention

**Always start with `/caveman ultra`** — ultra-compressed communication (~75% token reduction) while preserving all technical substance.

**Bootstrap chain**: see [`AGENTS.md`](AGENTS.md) for the universal agent contract and reading order (`AGENTS.md` → `.github/copilot-instructions.md` → relevant `.github/instructions/*.instructions.md` → `SESSION_HANDOFF.md` if present).

## Project Overview

**beamworks-php**: PHP 8.5+ FFI bindings for Valve's Steamworks SDK (flat C API).
- **Package**: `datanana-com/beamworks-php` (PSR-4 `DatananaCom\BeamworksPhp\`)
- **Type**: Library exposing Steam functionality (user identity, friends, stats, achievements)
- **Key constraint**: No C extensions; uses PHP's built-in `ext-ffi` + redistributable SDK binaries
- **Platforms**: Linux x64, Windows x64, macOS (best-effort)
- **PHP minimum**: 8.5; must be 64-bit

## Commands

All scripts in `bin/`, dependencies via Composer.

```bash
# Test
composer test                           # full suite (unit + contract)
composer test:unit                      # unit tests only (no FFI)
composer test:contract                  # fake-shim tests
composer test -- --filter=ClassName     # single test class
composer test:coverage                  # coverage report; enforces ≥80%
composer test:coverage-ci               # coverage + clover.xml for CI

# Lint + analyze
composer lint                           # auto-fix style (Pint)
composer lint:check                     # style check only (CI safe)
composer analyse                        # PHPStan level 8

# CI gate
composer ci                             # lint:check + analyse + test:coverage-ci

# SDK + codegen
php bin/sync-sdk --sdk-path=/path/to/sdk    # pull SDK into generated/
php bin/codegen                         # regenerate generated/ from steam_api.json
make -C tests/Fixtures                  # compile fake libsteam shim (C)

# Smoke test (requires live Steam client + Spacewar appid 480)
php bin/steamworks-smoke 480
```

## Architecture — Three Strict Layers

**Golden rule**: Code flows top→bottom only. Never skip a layer.

```
SteamClient          ← init/shutdown, Fiber pump, PSR-14 dispatch
    ↓
SteamApi\*           ← typed wrappers per interface (User, Friends, UserStats, Apps, Utils)
    ↓                  returns DTOs; marshals strings/pointers
SteamFFI             ← raw FFI::cdef; ->call(), ->ffi() escape hatch
    ↓
generated/           ← codegen output (committed + shipped; never hand-edit)
```

### Layer 1: `SteamFFI` (`src/Ffi/`)

Singleton that wraps `\FFI` directly. Methods:
- `SteamFFI::load(?cdefPath, ?libPath, ?LoggerInterface)` — resolves paths, runs `CdefPreprocessor`, loads cdef + lib; throws `SteamLibraryNotFoundException` / `SteamCdefException`
- `->call(string $fn, ...$args)` — invoke flat Steam function by name
- `->newCdata(string $type)` — allocate C value
- `->addr($cdata)`, `->toString($cdata)` — take pointer, convert C string

**CdefPreprocessor**: Strips `#include`, `#pragma`, `#define`, comments. Validates no C++ syntax survives.

### Layer 2: `SteamApi\*` (`src/Api/`, `src/Dto/`)

One class per Steam interface. Each:
- Receives `SteamFFI` at construction
- Calls accessor (e.g. `SteamAPI_SteamUser_v023`) to get interface pointer
- Wraps methods as typed PHP methods

Responsibilities:
- Allocate `CData` buffers for out-params
- Marshal PHP ↔ C strings
- Return **DTOs** (not raw `CData`): `SteamId`, `AuthTicketHandle`, etc.
- Convert `uint8_t` bool → PHP `bool`
- Return `null` for "not found" signals

Implemented interfaces:
- `User`: `getSteamId()`, `isLoggedOn()`, `getAuthTicketForWebApi()`
- `Friends`: `getPersonaName()`, `getFriendPersonaName()`, `getFriendCount()`
- `UserStats`: `getStatInt()`, `setAchievement()`, `storeStats()`, etc.
- `Apps`: `isSubscribed()`, `isDlcInstalled()`, `getAppBuildId()`, `getCurrentGameLanguage()`, etc.
- `Utils`: `getAppId()`, `getIpCountry()`, `isOverlayEnabled()`, `getSteamUiLanguage()`, etc.
- `RemoteStorage`: `fileWrite()`, `fileRead()` (binary-safe), `getQuota()`, `getFileNameAndSize()`, cloud-enable toggles, etc. (cloud-file subset; Workshop/UGC excluded)
- `Inventory`: `getAllItems()`, `getResultItems()`, item definitions, `consumeItem()` (result-handle async; no await)
- `Ugc`: subscribe/unsubscribe, `getSubscribedItems()`, item state/install/download info, `downloadItem()`; catalog query (`createQuery*`, filter setters, `sendQueryUgcRequest()`, `getQueryUgc*()`, `releaseQueryUgcRequest()`); item creation/publishing (`createItem()`, `startItemUpdate()`, `setItem*()`, `setItemTags()`, `submitItemUpdate()`, `getItemUpdateProgress()`); engagement (`setUserItemVote()`/`getUserItemVote()`, `addItemToFavorites()`/`removeItemFromFavorites()`, `addDependency()`/`removeDependency()`)
- `Input`: `getConnectedControllers()`, action-set + digital/analog action handles + data, `triggerVibration()`, `setLEDColor()`, `getInputTypeForHandle()`
- `Screenshots`: `writeScreenshot()`, `addScreenshotToLibrary()`, `triggerScreenshot()`, `hookScreenshots()`, `setLocation()`, `tagUser()`, etc.
- `Music`: `isPlaying()`, `getPlaybackStatus()`, `play()`/`pause()`/`playNext()`, `setVolume()`/`getVolume()`
- `RemotePlay`: `getSessionIds()`, `getSessionSteamId()`, `getSessionClientName()`, `getSessionClientResolution()`, `sendRemotePlayTogetherInvite()`, etc.
- `Timeline`: `setTimelineGameMode()`, `addInstantaneousEvent()`/`addRangeEvent()`, game-phase tags + attributes, overlay openers
- `ParentalSettings`: `isParentalLockEnabled()`, `isAppBlocked()`, `isFeatureBlocked()`, etc.

### Layer 3: `SteamClient` (`src/SteamClient.php`)

User-facing entry point. Responsibilities:
- `SteamClient::create(?EventDispatcher, ?SteamFFI, ?LoggerInterface)` — factory; logger forwarded to FFI::load()
- `->init(int $appId)` — write `steam_appid.txt`, call `SteamAPI_InitFlat`, enable manual dispatch; throws `SteamInitException`
- `->start(int $intervalMs = 16)` — spawn Fiber pump
- `->tick()` — resume Fiber one frame; drive loop manually (Octane/daemon mode)
- `->shutdown()` — graceful shutdown + `SteamAPI_Shutdown`

**Callback pump** (inside Fiber): Manual dispatch mode (`SteamAPI_ManualDispatch_RunFrame`, `GetNextCallback`, `FreeLastCallback`). Dispatches as PSR-14 `SteamCallbackEvent`. Only mechanism to deliver callbacks to userland.

### Generated Artifacts (`generated/`)

Produced by `bin/sync-sdk` + `bin/codegen`. The PHP + cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) are committed to git and ship in the Composer tarball — this is what lets `composer require` work without running codegen. Only `generated/bin` and `generated/steam_api.json` are gitignored. Never hand-edit — regenerate via `bin/sync-sdk` + `bin/codegen`.

| File | Purpose |
|------|---------|
| `steam_api.cdef.h` | Preprocessed C header for `FFI::cdef` (no C++, no macros) |
| `SteamTypes.php` | PHP enums + constants (`EResult`, `k_iCallbackXxx`, etc.) |
| `CallbackRegistry.php` | `callbackId → struct name` map for pump dispatcher |

Source of truth: `steam_api.json` from SDK.

## Golden Rules

1. **Never call FFI from userland** — always through `SteamApi\*` wrappers. If wrapper missing, add one instead of reaching through `SteamFFI::ffi()`.

2. **Never hand-edit or commit `generated/`** — modify codegen templates in `src/Codegen/` or `bin/codegen`, re-run `bin/codegen`.

3. **Every new flat function binding needs**:
   - DTO in `src/Dto/` (only when the return is composite)
   - Method in `src/Api/`
   - Unit test in `tests/Unit/Api/`
   - Covered by a round-trip case in the contract suite (single `tests/Contract/SteamFFIContractTest.php`, not one stub per binding)

4. **Callbacks are events** — no polling in userland. Subscribe to `SteamCallbackEvent` via PSR-14 `EventDispatcherInterface`.

5. **No Steam Web API** — out of scope. Use direct HTTP or `xPaw/steamid` in consuming app.

## When to Work Where

| Task | Where | Reference |
|------|-------|-----------|
| Add new Steam interface binding | `src/Api/`, `src/Dto/`, tests | `.github/instructions/api-wrappers.instructions.md` |
| Fix codegen output | `src/Codegen/TypeMap.php` or `Overrides.php`, re-run `bin/codegen` | `.github/instructions/codegen.instructions.md` |
| Fix FFI load/preprocessor | `src/Ffi/` | `.github/instructions/ffi.instructions.md` |
| Add new callback event | `src/Events/` | `.github/instructions/callbacks.instructions.md` |
| Bump SDK version | `bin/sync-sdk` + `bin/codegen` | `.github/instructions/sdk-sync.instructions.md` |

## Commit Convention

Conventional Commits: `<type>(<scope>): <summary>` ≤50 chars.

Types: `feat`, `fix`, `refactor`, `perf`, `docs`, `test`, `chore`, `build`, `ci`, `style`, `revert`.

Always append trailer:
```
Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>
```

Use `/caveman-commit` skill to generate.

## Codegen Details

**Type mapping** (`src/Codegen/TypeMap.php`):
- `bool` → `uint8_t` (PHP FFI bug with C bool)
- `CSteamID`, `CGameID` → `uint64_t`
- `const char *` → unchanged; use `FFI::string()` in PHP
- Nested C++ enums → `int32_t` + PHP enum
- `char[N]` → unchanged

**Edge cases** (`src/Codegen/Overrides.php`): `EXCLUDED_FUNCTIONS` (deprecated/Valve-internal flat functions to skip) and `EXCLUDED_STRUCTS` (structs excluded when the JSON layout disagrees with reality).

## Testing Strategy

- **Unit tests** (`tests/Unit/`): No FFI. Coverage: codegen, preprocessor, type map, callback registry.
- **Contract tests** (`tests/Contract/`): Fake `libsteam_api` shim (compiled from `tests/Fixtures/libsteam_fake.c`) returns deterministic values. Single `SteamFFIContractTest.php` validates cdef loads and round-trips all bindings without live Steam client.
- **Smoke test** (`bin/steamworks-smoke 480`): Requires live Steam client + Spacewar (appid 480). Local validation only, not in CI.

## Session Continuity

If `SESSION_HANDOFF.md` exists in repo root:
1. Read it before making changes
2. Contains: current task, completed steps, next steps, blockers
3. Update or create after work completes with current state

If no handoff exists, start from `git status` and `git log --oneline -10`.

## Api Interface Roadmap

Scope = **client-facing** Steam features. The SDK exposes 33 interfaces / ~913
methods; most are dedicated-server, networking, or matchmaking infra that are
**non-goals** here. Target surface ≈ 14 interfaces.

**Implemented** (core methods wrapped; not yet full per-interface coverage):
`User`, `Friends`, `UserStats`, `Apps`, `Utils`, `RemoteStorage` (cloud-file subset),
`Inventory` (read flow + item definitions + consume; result-handle/callback async, no await),
`Ugc` (Workshop: subscribe lifecycle + downloads + catalog query + item creation/publishing + engagement — votes/favorites/dependencies; only the niche query getters below remain),
`Input` (controller core: action sets + layers, digital/analog action data, haptics, LED, input type; glyphs/origins/motion/legacy-haptics deferred),
`Screenshots`, `Music`, `ParentalSettings` (full surface),
`RemotePlay` (session info + guest id + Remote Play Together invite; avatars/cursor/input-injection deferred),
`Timeline` (full surface — events + game phases + overlay + recording-exists queries; 18/18).

The ~14-interface client-facing target is met — **no new interfaces remain**.

**Method-level backfill** (separate track from new interfaces): a high-value pass
has been run across the thin wrappers and is complete —
`Friends` (persona/relationship state, rich presence, overlay, game-played,
invites — 17/78), `User` (auth session tickets + cancel — 5/33), `Ugc`
(key-value-tag getters, children, playtime tracking), `Input` (active action-set
layers + stop analog momentum), `RemotePlay` (guest id), `Timeline` (recording
queries — now full). What remains is deliberately deferred as **demand-driven**:
deprecated/legacy methods, and the heavy-infra families — Friends clan-chat /
avatar-image, Input glyph PNGs / action origins / motion, RemotePlay avatar
images + cursor/input-injection, UGC additional-previews / content-descriptors.
Fill these only as a consumer needs them, not speculatively.

**Non-goals** (out of scope; candidates for a future separate package): dedicated
server (`GameServer`, `GameServerStats`); networking (`NetworkingSockets`,
`NetworkingUtils`, `Networking`, `NetworkingMessages`); matchmaking/lobbies
(`Matchmaking`, `MatchmakingServers` + response interfaces); browser/HTTP
(`HTMLSurface`, `HTTP` — use PHP curl, see golden rule 5); `Parties`, `Video`.
`ISteamClient` is the internal factory accessor, never a user-facing wrapper.

## SDK & Generated Artifacts

- `sdk/` — gitignored; local dev copy, never committed
- `generated/` — PHP + cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) are committed to git and ship in the Composer tarball, so `composer require` works without running codegen; only `generated/bin` and `generated/steam_api.json` are gitignored; produced by `bin/sync-sdk` + `bin/codegen`; never hand-edit
- SDK version tracked in `generated/sdk-version.json`
- Targets: Linux x64 + Windows x64; macOS best-effort; no 32-bit PHP

## Namespace Map

- `DatananaCom\BeamworksPhp\Ffi\` — `SteamFFI`, `CdefPreprocessor`, `SteamFFIInterface`, `LibraryPathResolver`
- `DatananaCom\BeamworksPhp\Codegen\` — `TypeMap`, `Overrides`, codegen script logic
- `DatananaCom\BeamworksPhp\Api\` — one class per Steam interface
- `DatananaCom\BeamworksPhp\Dto\` — value objects returned by Api wrappers
- `DatananaCom\BeamworksPhp\Events\` — `SteamCallbackEvent`, `SteamEventDispatcher`, `SteamCallbackId` enum
- `DatananaCom\BeamworksPhp\Exception\` — `SteamException` base + `SteamInitException`, `SteamLibraryNotFoundException`, `SteamCdefException`, `SteamCallResultException`
- `DatananaCom\BeamworksPhp\CallResult\` — `CallResultHandle` for async returns
- `DatananaCom\BeamworksPhp\Generated\` — `SteamTypes`, `CallbackRegistry` (codegen output)
- `DatananaCom\BeamworksPhp\` — `SteamClient` (user-facing entry point)
