# beamworks-php — PHP FFI bindings for Valve's Steamworks SDK

Use Steamworks from PHP 8.5+ with zero C extensions — just PHP's built-in `ext-ffi` and the
redistributable Steamworks SDK binaries.

## Requirements

- PHP 8.5+ (64-bit only — 32-bit is not supported)
- `ext-ffi` enabled
- Steamworks SDK 1.64 — requires [Steamworks partner access](https://partner.steamgames.com/)
- Linux x64 or Windows x64 (macOS best-effort)

## Installation

```bash
composer require datanana-com/beamworks-php
```

## Setup

The package **ships the prebuilt cdef header, PHP enums, and callback registry** in `generated/`
(committed to the repo and included in the Composer tarball). As a consumer you do **not** run
codegen — those artifacts are already there.

The only thing you must supply is the **Steam redistributable binary** (Valve's redistribution
policy forbids bundling it). Make it available in any one of these ways:

```bash
# Option A — drop the redistributable in your project root (next to composer.json)
#   Windows: steam_api64.dll
#   Linux:   libsteam_api.so
#   macOS:   libsteam_api.dylib

# Option B — point an env var at the binary explicitly
export STEAMWORKS_LIB_PATH=/abs/path/to/steam_api64.dll

# Option C — keep the SDK's redistributable_bin/ layout under sdk/ in your project root
#   sdk/redistributable_bin/win64/steam_api64.dll  (Windows)
#   sdk/redistributable_bin/linux64/libsteam_api.so  (Linux)
```

`SteamFFI::load()` resolves the library in this order: an explicit path argument →
`STEAMWORKS_LIB_PATH` → auto-detection (project root, then the `sdk/` subtree above).

> **Note:** `bin/sync-sdk` and `bin/codegen` are **dev-only** tools for regenerating `generated/`
> against a new SDK release. They are excluded from the Composer tarball and consumers never run
> them. See [SDK Sync and Codegen](#sdk-sync-and-codegen) below.

## Usage

### Identity and login check

```php
use DatananaCom\BeamworksPhp\SteamClient;
use DatananaCom\BeamworksPhp\Api\User;
use DatananaCom\BeamworksPhp\Ffi\SteamFFI;

$client = SteamClient::create();
$client->init(480); // 480 = Spacewar dev appid

$ffi = SteamFFI::load();
$user = new User($ffi);

if ($user->isLoggedOn()) {
    echo "Logged in as SteamID: " . $user->getSteamId() . "\n";
}
```

### Unlock an achievement

```php
use DatananaCom\BeamworksPhp\Api\UserStats;

$stats = new UserStats($ffi);
$stats->setAchievement('ACH_WIN_ONE_GAME');
$stats->storeStats(); // commit to Steam servers
```

### Listen to callbacks (PSR-14)

```php
use DatananaCom\BeamworksPhp\Events\SteamCallbackEvent;
use DatananaCom\BeamworksPhp\Events\SteamCallbackId;
use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\SteamClient;

$dispatcher = new SteamEventDispatcher();
$dispatcher->addListener(SteamCallbackEvent::class, function (SteamCallbackEvent $event): void {
    if ($event->callbackId === SteamCallbackId::UserStatsReceived->value) {
        echo "Stats received for user\n";
    }
});

$client = SteamClient::create($dispatcher);
$client->init(480);
$client->start(); // spawns Fiber pump

// In your event loop:
while (true) {
    $client->tick();
    usleep(16_000); // ~60 fps
}
```

### Error handling

All exceptions extend `SteamException` (itself a `\RuntimeException`), so existing
`catch (\RuntimeException)` blocks still work. For finer-grained handling:

```php
use DatananaCom\BeamworksPhp\Exception\SteamInitException;
use DatananaCom\BeamworksPhp\Exception\SteamLibraryNotFoundException;

try {
    $client->init(480);
} catch (SteamLibraryNotFoundException $e) {
    // SDK binary not found — run bin/sync-sdk
} catch (SteamInitException $e) {
    // Steam not running or appId invalid
}
```

### Logging (PSR-3)

Pass any PSR-3 logger to observe init, pump, and callback dispatch:

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('steam');
$logger->pushHandler(new StreamHandler('php://stderr'));

$client = SteamClient::create(logger: $logger);
```

## API coverage

| Steam interface | Status      | Wrapper                          |
|-----------------|-------------|----------------------------------|
| User            | Implemented | `DatananaCom\BeamworksPhp\Api\User` |
| Friends         | Implemented | `DatananaCom\BeamworksPhp\Api\Friends` |
| UserStats       | Implemented | `DatananaCom\BeamworksPhp\Api\UserStats` |
| Apps            | Implemented | `DatananaCom\BeamworksPhp\Api\Apps` |
| Utils           | Implemented | `DatananaCom\BeamworksPhp\Api\Utils` |
| RemoteStorage   | Roadmap     | —                                |
| Inventory       | Roadmap     | —                                |
| UGC             | Roadmap     | —                                |
| Input           | Roadmap     | —                                |

## Architecture

Three layers, each building on the one below. Never skip a layer.

```
SteamClient          ← init/shutdown, Fiber pump, PSR-14 dispatch, exception mapping
    │
SteamApi\*           ← typed PHP wrappers per interface (User, Friends, UserStats, …)
    │                   returns DTOs from src/Dto/; marshals strings/pointers
SteamFFI             ← raw FFI::cdef handle; exposes ->call() and ->ffi() escape hatch
    │
generated/           ← codegen output: cdef header, PHP enums, CallbackRegistry
                        (committed + shipped — never hand-edit; regenerate via bin/codegen)
```

See [docs/architecture.md](docs/architecture.md) for a detailed description of each layer and the
golden rules that govern them.

## Development

```bash
# Run the full test suite (unit + contract tests)
composer test

# Run only unit tests
composer test:unit

# Run only contract tests
composer test:contract

# Generate an HTML coverage report (requires Xdebug or PCOV)
composer test:coverage

# Fix code style with Laravel Pint
composer lint

# Check code style without modifying files
composer lint:check

# Run PHPStan static analysis
composer analyse

# Full CI gate (lint:check + analyse + test:coverage-ci)
composer ci
```

## SDK Sync and Codegen

The cdef header, PHP enums, and callback registry in `generated/` are **committed to the repo and
shipped in the Composer tarball** — that is what lets the package work out of the box. The two
commands below are **dev-only**: you run them when bumping to a new SDK release to regenerate those
artifacts, not as part of normal consumer setup.

1. `bin/sync-sdk` copies `steam_api.json` and the redistributable binaries from your local SDK
   into `generated/` and writes `generated/sdk-version.json` with the version and a SHA-256
   fingerprint of the JSON source.
2. `bin/codegen` reads `generated/steam_api.json` and emits three files:
   - `generated/steam_api.cdef.h` — clean C header for `FFI::cdef`
   - `generated/SteamTypes.php` — PHP backed enums + constants mirroring the SDK
   - `generated/CallbackRegistry.php` — `callbackId → struct name` map used by the pump

See [docs/sdk-sync.md](docs/sdk-sync.md) for the full workflow and how to add exclusion overrides.

## Testing

**Unit tests** live in `tests/Unit/` and require no FFI, no Steam client, and no SDK binaries.
They cover codegen, type mapping, the cdef preprocessor, and the callback registry.

**Contract tests** live in `tests/Contract/`. They load a fake `libsteam_api` shim (compiled from
`tests/Fixtures/libsteam_fake.c` via `make -C tests/Fixtures`) that returns deterministic values,
validating that the cdef loads and that call round-trips work without a live Steam client.

**Smoke test** (`php bin/steamworks-smoke 480`) requires a real Steam client with Spacewar
(appid 480) already running. It is not run in CI — use it for local end-to-end validation only.

See [docs/callback-guide.md](docs/callback-guide.md) for callback and `CallResultHandle` usage.

## License

GPL-3.0-or-later — see [LICENSE](LICENSE).

> **Steamworks SDK**: You must obtain the SDK through the
> [Steamworks partner portal](https://partner.steamgames.com/). The SDK headers and binaries are
> subject to Valve's own license terms and must not be redistributed as part of this package.
> The redistributable binaries (e.g. `steam_api64.dll`, `libsteam_api.so`) may be bundled with
> your own application per Valve's redistribution guidelines.
