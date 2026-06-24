# Plan: beamworks-php — PHP FFI bindings for Steamworks SDK

> **HISTORICAL — superseded.** This is the original planning doc. The project has
> since shipped past most of these phases and several decisions changed. For the
> current state, read `CLAUDE.md`, `AGENTS.md`, and `.github/copilot-instructions.md`
> first — they are authoritative; this file is kept for context only. Load-bearing
> facts below have been reconciled to actual code state where they would otherwise
> mislead, but the phase narrative is not a description of the present.

## TL;DR
Build an open-source PHP library (`beamworks-php`) that wraps Valve's flat C API via PHP FFI.
Use Valve's own `steam_api.json` (shipped in the SDK) as the single source of truth — it fully
describes flat methods, callback structs, enums, and typedefs. Codegen does 95% of the work;
manual curation only handles a few known edge cases. Keep the SDK itself out of the repo
(licensing), ship a sync script that pulls a local SDK and emits cleaned artifacts into the
`generated/` folder. Ship a thin OO facade on top for ergonomics.

## Recommended architecture

Three layers:
1. **Low-level (`SteamFFI`)** — raw `FFI::cdef` handle + generated cdef string. 1:1 with flat API.
2. **Mid-level (`SteamApi\*`)** — typed PHP classes per interface (`Inventory`, `User`, `UGC`, `Friends`, …) that wrap flat calls, marshal strings/pointers, and expose PHP-idiomatic return values.
3. **High-level (`SteamClient`)** — `init()`, `shutdown()`, callback pump (event loop + dispatcher), PSR-3 logging, exception mapping.

## Dev Tooling

Dev dependencies locked before Phase 1 begins:

| Tool | Purpose | Config |
|---|---|---|
| `pestphp/pest ^3` | Unit + contract test runner | `tests/Pest.php`, suites in `composer.json` |
| `laravel/pint ^1` | Code style (PHP-CS-Fixer wrapper) | `pint.json` — preset: laravel, strict_types, alpha imports |
| `phpstan/phpstan ^2.1` | Static analysis | `phpstan.neon` — level 8, src/ only, parallel |

Run commands:
- `composer test` — full suite
- `composer test:unit` / `composer test:contract` — targeted
- `composer lint` — auto-fix style
- `composer lint:check` — CI style check (no writes)
- `composer analyse` — PHPStan static analysis
- `composer ci` — lint:check + analyse + test (full CI gate)

> Note: actual dev dep is `phpstan/phpstan ^2.1` (no Laravel/larastan transitive deps). The original larastan plan was dropped.

## Phases

### Phase 1 — SDK sync tooling (no FFI yet)

*Goal: reproducible, SDK-version-aware codegen inputs.*

1. Create repo `beamworks-php` (Composer package, PSR-4 `DatananaCom\BeamworksPhp\`).
2. `bin/sync-sdk` PHP script — args: `--sdk-path=/path/to/sdk` (or env `STEAMWORKS_SDK_PATH`).
   - Validates the path contains `public/steam/steam_api.json` + `steam_api_flat.h` + `redistributable_bin/`.
   - Reads SDK version from `Readme.txt` (regex) and writes `generated/sdk-version.json` (version, hash of json, timestamp).
   - Copies `steam_api.json` → `generated/steam_api.json` (canonical input for codegen).
   - Copies redistributable binaries (`steam_api64.dll`, `libsteam_api.so`, `libsteam_api.dylib`) → `generated/bin/` so FFI can load them without hunting for Steam install path.
3. `generated/` PHP + cdef artifacts are **committed to git and ship in the Composer tarball** (only `generated/bin` and `generated/steam_api.json` are gitignored). `.sdk-cache/` (optional local SDK extraction dir) is gitignored.
4. Ship SDK-sync GitHub Action (manual trigger) that:
   - Downloads SDK from partner URL using a secret (`STEAMWORKS_PARTNER_COOKIE`) — workflow runs only on maintainer fork, never forks.
   - Runs `bin/sync-sdk` + `bin/codegen` (phase 2).
   - Opens PR titled `chore(sdk): bump to vX.Y` with only the generated diff + updated `sdk-version.json`.
   - This keeps SDK binaries/headers out of git history but lets contributors without partner access still consume published releases (Composer tarball includes `generated/`).

### Phase 2 — Codegen from `steam_api.json`

*Goal: produce a clean, FFI-consumable cdef string and PHP stubs from the JSON manifest.*

1. `bin/codegen` walks `steam_api.json` (top-level keys: `typedefs`, `enums`, `consts`, `structs`, `callback_structs`, `methods`, `interfaces`).
2. Emit three artifacts:
   - `generated/steam_api.cdef.h` — clean C header: typedefs → enums → structs → callback structs → flat function prototypes. No C++ syntax (no `class`, no default args, no namespaces), no includes.
   - `generated/SteamTypes.php` — PHP enum classes + constants mirroring `EResult`, `k_iCallbackXxx`, etc.
   - `generated/CallbackRegistry.php` — `callbackId => struct name` map used by the pump to dispatch results.
3. Type mapping table (canonical, in `src/Codegen/TypeMap.php`):
   - `bool` → `uint8_t` (PHP FFI treats C `bool` inconsistently across platforms; force width).
   - `CSteamID`, `CGameID` → `uint64_t` (POD wrappers in SDK).
   - `const char *` → `const char *` (leave as-is; PHP FFI handles `FFI::string`).
   - Nested C++ enums → flatten to `int32_t` + emit PHP enum with the same values.
   - `char[N]` → `char[N]` (keep fixed arrays verbatim).
4. Edge-case allowlist (maintained by hand in `src/Codegen/Overrides.php`):
   - Functions the JSON describes but we refuse to expose (deprecated, Valve-internal).
   - Structs where JSON layout disagrees with reality (rare; track in tests).
5. Unit tests: parse `steam_api.json` fixture, assert codegen emits expected substring for each category (one golden-file test per artifact).

### Phase 3 — Low-level FFI wrapper

*Goal: load the DLL, hold the FFI handle, expose raw flat calls.*

1. `DatananaCom\BeamworksPhp\Ffi\SteamFFI` — singleton-ish wrapper. `::load(string $cdefPath = null, string $libPath = null)`.
2. Resolves `libPath` in order: explicit arg → `STEAMWORKS_LIB_PATH` env → `generated/bin/` for current OS → error.
3. Uses `FFI::load()` against a **preprocessed** header (strip `#include`, `#pragma`, `#define`, `//` and `/* */` comments in a tiny preprocessor class — cdef is strict). Preprocessor ships as `src/Ffi/CdefPreprocessor.php`, covered by unit tests.
4. Exposes `->call(string $fn, mixed ...$args)` and `->ffi()` escape hatch.
5. Platform guards: throw with actionable message when running on unsupported arch (e.g. 32-bit PHP).

### Phase 4 — Init / shutdown / process contract

*Goal: correct Steamworks lifecycle from a PHP CLI process.*

1. `SteamClient::init(int $appId)`:
   - Writes `steam_appid.txt` next to the PHP script if absent (dev-only; warn in prod).
   - Calls `SteamAPI_InitFlat` (newer SDKs) or `SteamAPI_Init` fallback — version-detect from `steam_api.json`.
   - Registers shutdown hook (`register_shutdown_function`) calling `SteamAPI_Shutdown`.
2. `SteamClient::restartAppIfNecessary(int $appId)` — wraps the flat function; exits process with code 0 if Steam needs to relaunch.
3. Document that PHP must run as a child of Steam, or with `steam_appid.txt` present for local dev (standard Steamworks contract).

### Phase 5 — Callback pump (Fiber-based, PSR-14 dispatch)

*Goal: async Steamworks results reach PHP userland via Fibers + PSR-14.*

1. Use **manual dispatch mode** (`SteamAPI_ManualDispatch_Init` / `RunFrame` / `GetNextCallback` / `FreeLastCallback`) — Valve's recommended non-C++ path (used by `steamworks-rs`, Godot).
2. `SteamClient::start(int $intervalMs = 16)` — spawns a `Fiber` that loops:
   - `ManualDispatch_RunFrame`
   - drain `GetNextCallback` until empty
   - for each: hydrate DTO → build `SteamCallbackEvent` → `$dispatcher->dispatch($event)`
   - `FreeLastCallback`
   - suspend for `$intervalMs` via `Fiber::suspend()`; host loop resumes on timer (NativePHP's Electron main loop is Fiber-friendly; CLI uses `usleep` wrapper).
3. `SteamClient::tick()` — explicit drain for Octane/daemon users who own their loop (`start()` is optional).
4. `SteamClient::stop()` — cancels the Fiber cleanly.
5. **CallResult** (`SteamAPICall_t`): returns a `CallResultHandle` with `await()` (Fiber-suspending) and `isReady()`. Resolved inside the same pump when the matching callback id + call id arrives.
6. **PSR-14 dispatcher** is injected via constructor (`EventDispatcherInterface`). If none provided, instantiate bundled `DatananaCom\BeamworksPhp\Events\SteamEventDispatcher` (a no-deps PSR-14 implementation).
7. Callbacks surface as a **single** `DatananaCom\BeamworksPhp\Events\SteamCallbackEvent` carrying a `SteamCallbackId` enum value — there is **no** event class per callback struct. Codegen emits only three files (`steam_api.cdef.h`, `SteamTypes.php`, `CallbackRegistry.php`); the registry maps `callbackId → struct name` for the pump.
8. Listener registration uses the user's dispatcher (or the bundled one exposes `addListener(string $eventClass, callable $listener)`).

### Phase 6 — Mid-level typed API

*Goal: PHP-idiomatic wrappers for generic reference-game needs (no banana-game tie-in).*

Priority order:
1. `User` — `getSteamId()`, `getAuthTicketForWebApi()`.
2. `Friends` — `getPersonaName()`, `getFriendPersonaName()`.
3. `UserStats` — `requestCurrentStats()`, `setAchievement()`, `storeStats()`, `getStat()`.
4. `Apps` + `Utils` — DLC ownership, app language, overlay toggle, current IP country.
5. `RemoteStorage` — `fileWrite()`, `fileRead()`, `fileDelete()`, cloud quota.
6. `Inventory` — `getAllItems()`, `getResultItems()`, `consumeItem()`, `exchangeItems()`, `getItemDefinitionIds()`.
7. `UGC` — Workshop queries + item create/update/submit.
8. `Input` — controller (lowest priority).

Each wrapper lives in `src/Api/{Name}.php`, fully typed, returns DTOs from `src/Dto/`.

### Phase 7 — Testing & mocking

1. Unit tests (Pest/PHPUnit) for codegen, preprocessor, type map, callback registry — no FFI required.
2. Contract tests: spin up a fake `libsteam_api` shim (tiny C file compiled to `.so`/`.dll` in CI) returning deterministic values. `tests/Fixtures/libsteam_fake.c` + `Makefile`. Validates FFI cdef actually loads + basic calls dispatch correctly without a Steam runtime.
3. Integration smoke test: CLI command `bin/steamworks-smoke` that does `init → getPersonaName → tick → shutdown`. Runs locally against a real Steam client with `STEAMWORKS_APP_ID=480` (Spacewar). Not in CI.
4. Document the "Spacewar dev appid" workflow in README.

### Phase 8 — Packaging & distribution

1. `composer.json`: PHP `^8.5`, `ext-ffi`, suggests `nativephp/electron`.
2. Publish `1.0.0-alpha` to Packagist once phases 1–6 pass with real Steam smoke test.
3. Release artifact includes pre-generated `generated/steam_api.cdef.h` + `generated/Callback*.php` + `generated/bin/steam_api64.*` — Composer installers get a working library without needing partner SDK access.
4. Version scheme: `LIB_MAJOR.LIB_MINOR.PATCH` with metadata `+sdk<version>` (e.g. `0.3.1+sdk1.62`).
5. License: MIT for the PHP code (see `composer.json` / `LICENSE`). MIT matches Valve's open-source-distribution guidance (permissive licenses are compatible; GPL/copyleft is named incompatible) and the precedent of Steamworks.NET + Facepunch.Steamworks. The Valve-derived `generated/` artifacts (cdef header + enum/constant values) ship in the tarball under Valve's SDK terms, carved out in `NOTICE`; runtime binaries (`steam_api64.dll`, `libsteam_api.so`) are NOT redistributed.

### Phase 9 — Documentation

1. `README.md` — 3 code samples: auth ticket fetch, inventory list, achievement unlock.
2. `docs/architecture.md` — the three-layer model + pump loop diagram.
3. `docs/sdk-sync.md` — how to regenerate, how to add an override.
4. `docs/callback-guide.md` — subscribe pattern, DTO reference, common callbacks.
5. `docs/nativephp-guide.md` — pump integration inside an Electron event loop (explicit reason this library exists).

### Phase 10 — Agentic workflow scaffolding

*Goal: the repo is agent-friendly from day one — Copilot, Claude Code, Codex, and any subagent should land in context fast without re-reading the codebase.*

Repo root:
- `AGENTS.md` — universal agent contract (mirrors `banana-game/AGENTS.md`): think-before-coding, simplicity, surgical changes, goal-driven execution. **Also acts as the cross-tool entry point** (Claude Code, Codex, Gemini, Copilot all read root-level AGENTS.md) — includes a "Start here" section with the reading order: AGENTS.md (you are here) → `.github/copilot-instructions.md` → relevant `.github/instructions/*.instructions.md` for the task → `SESSION_HANDOFF.md` if present. Codegen-specific addendum: "Never hand-edit files under `generated/` — always modify codegen templates and re-run `bin/codegen`."
- `CODEOWNERS` — `/src/Codegen/ @<maintainer>`, `/generated/ @<maintainer>` so PRs touching generated output require explicit review.

`.github/` layout:
- `copilot-instructions.md` — stack summary (PHP 8.5, FFI, PSR-14), four-layer model (FFI → Api → Client → Events), golden rules:
  1. Never call FFI directly from userland — always through `SteamApi\*` wrappers.
  2. Never hand-edit anything under `generated/` (PHP + cdef artifacts are committed + shipped; only `generated/bin` and `generated/steam_api.json` are gitignored) or `.sdk-cache/`.
  3. Every new flat function binding needs: DTO, Api method, unit test, and fake-shim contract test.
  4. Callbacks are events — no polling loops in userland; subscribe via PSR-14.
  5. No Steam Web API calls in this library (out of scope).
- `instructions/` (applyTo globs):
  - `codegen.instructions.md` → `src/Codegen/**,bin/codegen` — JSON schema walkthrough, type-map rules, golden-file test workflow.
  - `ffi.instructions.md` → `src/Ffi/**` — cdef preprocessor rules, cross-platform lib resolution, 32-bit guards.
  - `api-wrappers.instructions.md` → `src/Api/**,src/Dto/**` — pattern template for adding a new interface wrapper.
  - `callbacks.instructions.md` → `src/Events/**` — event class layout, CallResult await pattern.
  - `testing.instructions.md` → `tests/**` — fake-shim compile, golden files, Spacewar smoke test.
  - `sdk-sync.instructions.md` → `bin/sync-sdk,.github/workflows/sdk-bump.yml` — partner-cookie secret handling, PR convention.
- `prompts/` (slash-invocable):
  - `/new-interface` — scaffolds a new `src/Api/{Name}.php` + DTOs + tests for a given interface name.
  - `/add-callback` — adds an event class + registers in `CallbackRegistry` overrides.
  - `/bump-sdk` — runs sync-sdk + codegen locally and summarizes the diff.
  - `/fake-shim-add` — appends a stub to `tests/Fixtures/libsteam_fake.c` for a new flat function.
- `agents/` (custom modes, optional):
  - `binding-scaffolder.agent.md` — specialised for phase 6 interface additions; restricted toolset (read/write src/Api, src/Dto, tests/).
  - `sdk-bumper.agent.md` — specialised for phase 1 SDK syncs; can touch `bin/`, `.github/workflows/`, and invoke `sync-sdk`.
- `skills/` (domain packs):
  - `ffi-cdef-hygiene/SKILL.md` — rules for keeping cdef headers FFI-parser-safe (no C++, no macros, width-explicit typedefs).
  - `steam-callback-layout/SKILL.md` — how to transcribe `STEAM_CALLBACK_BEGIN` blocks into DTOs when JSON is ambiguous.
  - `psr14-dispatching/SKILL.md` — listener registration patterns, priority ordering, stop-propagation semantics.
- `workflows/`:
  - `ci.yml` — composer test + PHPStan + Pint + fake-shim contract tests.
  - `sdk-bump.yml` — manual dispatch, partner-cookie secret, opens auto-PR.
  - `release.yml` — tag-driven, builds Composer archive with `generated/` included.

Session continuity:
- `SESSION_HANDOFF.md` template at repo root (mirrors workbench pattern) — short "where we left off" doc for cross-tool continuity. Referenced from `AGENTS.md` "Start here" section.

Issue/PR templates:
- `.github/ISSUE_TEMPLATE/new-binding.yml` — "Add binding for `ISteamXxx::Method`" with required fields (flat fn name, params, callback if any).
- `.github/ISSUE_TEMPLATE/sdk-bump.yml` — "Bump to SDK vX.Y" checklist.
- `.github/pull_request_template.md` — checklist: generated files untouched by hand, tests updated, AGENTS.md rules honoured.

## Scope — included

- Flat API coverage for the 7 interfaces above.
- Callback + CallResult handling via manual dispatch.
- Linux + Windows x64. macOS best-effort.
- Automated SDK bump workflow via committed `generated/` artifacts (only `generated/bin` and `generated/steam_api.json` are gitignored).

## Scope — excluded

- C++ interface bindings (impossible via FFI — see phase 2).
- Steam Web API (use `xPaw/steamid` / direct HTTP).
- Server-side Steamworks (`steam_gameserver.h`) — not needed by banana-game.
- GameCoordinator / networking sockets — out of scope for idle clicker.
- 32-bit PHP / Alpine musl (Steamworks only ships glibc builds).

## Relevant files / references

- `banana-game/Builds/sdk/public/steam/steam_api.json` — codegen source of truth.
- `banana-game/Builds/sdk/public/steam/steam_api_flat.h` — human-readable cross-check.
- `banana-game/Builds/sdk/public/steam/steamtypes.h` — only used to sanity-check JSON typedefs.
- `banana-game/Builds/sdk/redistributable_bin/` — runtime binaries to copy into `generated/bin/`.
- Reference implementations to study: `steamworks-rs` (manual dispatch loop), `GodotSteam` (callback struct layouts).

## Verification

1. `composer test` — unit tests for codegen, preprocessor, type map pass.
2. `php bin/sync-sdk --sdk-path=...` then `php bin/codegen` — regenerates artifacts deterministically (hash stable across runs).
3. `make -C tests/Fixtures` + contract tests — FFI loads fake shim, cdef parses, calls round-trip.
4. `php bin/steamworks-smoke 480` with Spacewar running — returns non-empty persona name, achievement set succeeds, shutdown clean (exit 0).
5. `SDK bump` GH Action against a new SDK version — produces PR with generated diff only, CI green on the PR.
6. Composer install in a fresh NativePHP project, wire up pump inside Electron main process, fire a test callback — end-to-end proof.

## Decisions (locked in)

1. **Repo:** Datanana org, **private until v1**, open-source on first stable tag.
2. **SDK binaries:** ship `generated/bin/steam_api64.dll` + `libsteam_api.so` in Composer tarball (Valve permits redistribution of redistributable binaries).
3. **Pump loop:** **Fiber-based background pump from 1.0**. `SteamClient::start(intervalMs: 16)` spawns a Fiber that drives **manual dispatch** (`SteamAPI_ManualDispatch_RunFrame` → drain `GetNextCallback` → `FreeLastCallback`) on an interval. **Never `SteamAPI_RunCallbacks`** — the non-C++ path does not use it (see `callbacks.instructions.md`). User can still opt into manual `tick()` for Octane/daemon loops. Drop the "sync-only 1.0 / Fiber 1.1" split.
4. **Callback style:** **PSR-14 dispatcher is the primary API** (`Psr\EventDispatcher\EventDispatcherInterface`). No parallel `on()` method — callbacks are plain PHP event objects dispatched via the injected PSR-14 dispatcher. Ship a bundled minimal dispatcher (`SteamEventDispatcher`) as the default when none is injected so the library works out of the box without extra deps.
5. **banana-game:** no integration intent. Side project only. Interface priority becomes **generic reference-game order** instead of banana-game-driven:
   - `User` + `Friends` (identity / display)
   - `UserStats` (achievements — every game needs these)
   - `Apps` + `Utils` (DLC checks, overlay, app language)
   - `RemoteStorage` (cloud saves)
   - `Inventory` (item-based games)
   - `UGC` (Workshop)
   - `Input` (controller) — lowest priority.

## Commit Convention

All commits use **Conventional Commits** format. Use the `caveman-commit` Copilot skill to generate messages.

Format: `<type>(<scope>): <imperative summary>` — subject ≤50 chars, hard cap 72.

Types: `feat`, `fix`, `refactor`, `perf`, `docs`, `test`, `chore`, `build`, `ci`, `style`, `revert`.

Body only when *why* is non-obvious, for breaking changes, or migration notes. Wrap at 72 chars.

Co-authored-by trailer required on all Copilot-generated commits:
```
Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>
```

Invoke with `/caveman-commit` or ask Copilot to "write a commit".

## Agent Conventions

- **Caveman mode is base**: all Copilot sessions start in caveman ultra mode (`/caveman`). Reduces token usage ~75% while keeping technical accuracy.
- **Instruction files compressed**: any `.md` file under `.github/` that pertains to agent instructions is written in or compressed to caveman format using `/caveman-compress`. Saves input tokens on every session load.
- **Reading order for agents**: `.github/copilot-instructions.md` → relevant `.github/instructions/*.instructions.md` for the task at hand.
