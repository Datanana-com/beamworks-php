# beamworks-php — Copilot Instructions

PHP 8.5 FFI bindings for Valve's Steamworks SDK flat C API. Package `datanana-com/beamworks-php`, PSR-4 `DatananaCom\BeamworksPhp\`.

## Commands

```bash
composer test                          # full suite
composer test:unit                     # unit tests only (no FFI)
composer test:contract                 # fake-shim contract tests
composer test -- --filter=TypeMapTest  # single test class
composer lint                          # auto-fix code style
composer lint:check                    # style check only (CI safe)
composer analyse                       # PHPStan level 8 static analysis
composer ci                            # full CI gate: lint:check + analyse + test:coverage-ci
composer test:coverage        # coverage report (xdebug required); enforces 80% min
composer test:coverage-ci     # coverage + clover XML only; used in CI gate
php bin/sync-sdk --sdk-path=/path/to/sdk  # pull SDK artifacts into generated/
php bin/codegen                        # regenerate generated/ from steam_api.json
make -C tests/Fixtures                 # compile fake libsteam shim
php bin/steamworks-smoke 480           # smoke test vs live Steam (Spacewar appid)
```

## Commit Convention

Conventional Commits. Use `/caveman-commit` to generate.

Format: `<type>(<scope>): <summary>` ≤50 chars.
Types: feat fix refactor perf docs test chore build ci style revert.
Body only when why non-obvious or breaking change.
Always append trailer on Copilot commits:
`Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>`

## Agent Conventions

- Caveman mode base: start every session `/caveman`. ~75% token reduction.
- Instruction files: written/compressed in caveman format via `/caveman-compress`.
- Never hand-edit `generated/` — modify codegen templates, re-run `bin/codegen`.

## Architecture

Three layers, each building on one below. **Never skip a layer.**

```
SteamClient          ← init/shutdown, Fiber pump, PSR-14 dispatch, exception mapping
    │
SteamApi\*           ← typed PHP wrappers per interface (User, Friends, UserStats, Apps, Utils, …)
    │                   returns DTOs from src/Dto/; marshals strings/pointers
SteamFFI             ← raw FFI::cdef handle; exposes ->call() and ->ffi() escape hatch
    │
generated/           ← codegen output: cdef header, PHP enums, CallbackRegistry
                        (committed + shipped in tarball — never hand-edit)
```

Key namespaces:
- `DatananaCom\BeamworksPhp\Ffi\` — `SteamFFI`, `CdefPreprocessor`
- `DatananaCom\BeamworksPhp\Codegen\` — `TypeMap`, `Overrides`, codegen script logic
- `DatananaCom\BeamworksPhp\Api\` — one class per Steam interface (`User`, `Friends`, `UserStats`, `Apps`, `Utils`, …)
- `DatananaCom\BeamworksPhp\Dto\` — plain value objects returned by Api wrappers
- `DatananaCom\BeamworksPhp\Events\` — `SteamCallbackEvent`, `SteamEventDispatcher`, `SteamCallbackId` enum (PSR-14)
- `DatananaCom\BeamworksPhp\` — `SteamClient` (user-facing entry point)

## Codegen

`sdk/public/steam/steam_api.json` — **single source of truth**. Top-level keys:
`callback_structs`, `consts`, `enums`, `interfaces`, `structs`, `typedefs`.

`bin/codegen` emits three files into `generated/`:
1. `steam_api.cdef.h` — clean C header for `FFI::cdef` (no C++, no macros, no includes)
2. `SteamTypes.php` — PHP enum classes + constants mirroring `EResult`, `k_iCallbackXxx`, etc.
3. `CallbackRegistry.php` — `callbackId => struct name` map used by pump dispatcher

**Type mapping** (`src/Codegen/TypeMap.php`):
| C type | FFI-safe replacement |
|---|---|
| `bool` | `uint8_t` (PHP FFI handles C `bool` inconsistently) |
| `CSteamID`, `CGameID` | `uint64_t` |
| `const char *` | `const char *` (unchanged; use `FFI::string()` in PHP) |
| nested C++ enums | `int32_t` + PHP enum with same values |
| `char[N]` | `char[N]` (verbatim) |

**Edge cases** (`src/Codegen/Overrides.php`): allowlist of functions to exclude (deprecated/Valve-internal) and structs where JSON layout disagrees with reality.

## Golden Rules

1. **Never call FFI directly from userland** — always through `SteamApi\*` wrappers.
2. **Never hand-edit anything under `generated/`** — modify codegen templates, re-run `bin/codegen`. The PHP + cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) **are** committed to git and ship in the Composer tarball (only `generated/bin` and `generated/steam_api.json` are gitignored).
3. **Every new flat function binding needs**: DTO in `src/Dto/` (only when return is composite), `Api` method, unit test, and a round-trip case in the contract suite (`tests/Contract/SteamFFIContractTest.php`).
4. **Callbacks are events** — no polling loops in userland; subscribe via PSR-14 `EventDispatcherInterface`.
5. **No Steam Web API** — out of scope; use direct HTTP or `xPaw/steamid` in consuming app.

## Callback Pump

Valve **manual dispatch mode** (`SteamAPI_ManualDispatch_Init` / `RunFrame` / `GetNextCallback` / `FreeLastCallback`) — correct non-C++ path. Never use `SteamAPI_RunCallbacks` directly.

`SteamClient::start(int $intervalMs = 16)` spawns PHP **Fiber** draining callback queue, dispatching PSR-14 events. `SteamClient::tick()` — explicit drain for Octane/daemon users owning their loop.

**PSR-14 is primary API.** Bundled `SteamEventDispatcher` used when no `EventDispatcherInterface` injected.

## SDK & Generated Artifacts

- `sdk/` — gitignored; local dev copy, never committed.
- `generated/` — the PHP + cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`) are committed to git and ship in the Composer tarball, so `composer require` works without running codegen; only `generated/bin` and `generated/steam_api.json` are gitignored; produced by `bin/sync-sdk` + `bin/codegen`; never hand-edit.
- SDK version: 1.64 (March 2026). Tracked in `generated/sdk-version.json`.
- Targets: Linux x64 + Windows x64. macOS best-effort. No 32-bit PHP, no Alpine musl.

## Api Interface Priority

Order for new `src/Api/` wrappers:
1. `User` — identity, auth tickets
2. `Friends` — persona names
3. `UserStats` — achievements, stats
4. `Apps` / `Utils` — DLC, overlay, language
5. `RemoteStorage` — cloud saves
6. `Inventory` — item-based features
7. `UGC` — Workshop
8. `Input` — controller (lowest)

## Testing

- **Unit tests** (no FFI): codegen, preprocessor, type map, callback registry. Fixture: snapshot of `steam_api.json`.
- **Contract tests**: fake `libsteam_api` shim (`tests/Fixtures/libsteam_fake.c`, compiled via `Makefile`) returns deterministic values — validates cdef loads and calls round-trip without live Steam client. Single `SteamFFIContractTest.php` round-trips all bindings.
- **Smoke test** (`bin/steamworks-smoke 480`): requires live Steam client + Spacewar (appid 480). Not run in CI.

## CdefPreprocessor

`src/Ffi/CdefPreprocessor.php` strips everything `FFI::cdef` cannot parse: `#include`, `#pragma`, `#define`, `//` comments, `/* */` comments. Must be covered by unit tests. Cdef string must never contain C++ syntax (`class`, default args, namespaces).
