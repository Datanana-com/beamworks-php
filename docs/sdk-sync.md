# SDK Sync and Codegen

## Why the SDK is gitignored

The Steamworks SDK is only available through the
[Steamworks partner portal](https://partner.steamgames.com/) and is subject to Valve's own license.
Partner-only headers and JSON descriptors must not be committed to a public repository.

The `sdk/` directory (a local development copy) is listed in `.gitignore`. The `generated/` PHP +
cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`, `steam_api.cdef.h`, `sdk-version.json`)
**are** committed to git and shipped in the Composer tarballs published to Packagist — this is what
lets `composer require` work without running codegen, so end-users who install the package get the
pre-built artifacts without needing SDK access themselves. Only `generated/bin` and
`generated/steam_api.json` are gitignored. Never hand-edit `generated/` — regenerate via
`bin/sync-sdk` + `bin/codegen`.

---

## Getting the SDK

1. Log in to the [Steamworks partner portal](https://partner.steamgames.com/).
2. Navigate to **SDK Downloads** and download the current release (1.64, March 2026 or later).
3. Extract the archive — you will have a directory containing `public/`, `redistributable_bin/`,
   `Readme.txt`, and other files.

That extracted directory is your SDK root, referred to below as `/path/to/sdk`.

---

## Step 1 — `bin/sync-sdk`

```bash
php bin/sync-sdk --sdk-path=/path/to/sdk

# or via environment variable
STEAMWORKS_SDK_PATH=/path/to/sdk php bin/sync-sdk
```

`bin/sync-sdk` validates that the SDK root contains the required paths
(`public/steam/steam_api.json`, `public/steam/steam_api_flat.h`, `redistributable_bin/`) and then:

1. Writes `generated/sdk-version.json` with the SDK version string, a SHA-256 fingerprint of
   `steam_api.json`, and the sync timestamp:
   ```json
   {
     "sdk_version": "1.64",
     "json_sha256": "abc123…",
     "synced_at": "2026-03-15T10:00:00+00:00"
   }
   ```
2. Copies `public/steam/steam_api.json` to `generated/steam_api.json`.
3. Copies the platform redistributable binaries to `generated/bin/`:
   - `redistributable_bin/win64/steam_api64.dll` → `generated/bin/steam_api64.dll`
   - `redistributable_bin/linux64/libsteam_api.so` → `generated/bin/libsteam_api.so`
   - `redistributable_bin/osx/libsteam_api.dylib` → `generated/bin/libsteam_api.dylib`

   Binaries that are not present in the SDK (e.g. macOS on a Linux-only SDK package) are silently
   skipped with a notice.

After `bin/sync-sdk` completes, run `bin/codegen`.

---

## Step 2 — `bin/codegen`

```bash
php bin/codegen
```

`bin/codegen` reads `generated/steam_api.json` (falling back to `sdk/public/steam/steam_api.json`
if the generated copy is absent) and emits three files:

### `generated/steam_api.cdef.h`

A clean C header suitable for `FFI::cdef`. Includes:
- Hardcoded lifecycle declarations (`SteamAPI_InitFlat`, `SteamAPI_Shutdown`, manual dispatch
  functions, `CallbackMsg_t`, etc.).
- `typedef` declarations derived from the JSON `typedefs` array, with C++ types translated via
  `TypeMap`.
- `typedef enum` blocks for every entry in the JSON `enums` array.
- `typedef struct` blocks for `structs` and `callback_structs`.
- Interface accessor function prototypes (e.g. `SteamAPI_SteamUser_v023`).
- Flat method prototypes for every interface method (first parameter is always `void* self`).

No `#include`, `#pragma`, `#define`, C++ syntax, or comments survive into the output.

### `generated/SteamTypes.php`

PHP backed enums (`:int`) mirroring every entry in the JSON `enums` array and a `SteamConsts`
class with every entry in the JSON `consts` array. Duplicate enum values are emitted as `const`
aliases pointing to the first case rather than causing a parse error.

### `generated/CallbackRegistry.php`

A `CallbackRegistry::MAP` constant and `getStruct(int $callbackId): ?string` helper used by the
pump dispatcher to convert a raw `m_iCallback` integer into the struct name (e.g. `1101 →
'UserStatsReceived_t'`).

---

## Type mapping (`src/Codegen/TypeMap.php`)

`TypeMap::resolve()` translates C types that cannot be expressed directly in a `FFI::cdef` header:

| C type | FFI-safe replacement | Reason |
|---|---|---|
| `bool` | `uint8_t` | PHP FFI handles C `bool` inconsistently across platforms |
| `CSteamID` | `uint64_t` | C++ class; flattened to its underlying integer |
| `CGameID` | `uint64_t` | Same as above |
| `uint64_steamid` | `uint64_t` | SDK typedef alias |
| `uint64_gameid` | `uint64_t` | SDK typedef alias |
| `ISteamXxx *` | `void *` | C++ interface pointer; opaque in the flat API |
| C++ references (`&`) | pointers (`*`) | References are not valid in C headers |

All other types (including `const char *`, `char[N]`, `int32_t`, etc.) pass through unchanged.

---

## Exclusion overrides (`src/Codegen/Overrides.php`)

Some functions and structs in `steam_api.json` must be excluded from codegen output:

- **Functions**: deprecated APIs, Valve-internal utilities, or methods whose flat signature
  differs from what the binary actually exports.
- **Structs**: structs where the JSON field layout disagrees with the binary ABI (e.g.
  `SteamNetworkPingLocation_t` which contains an opaque blob).

To add an exclusion, edit the appropriate constant in `src/Codegen/Overrides.php`:

```php
// src/Codegen/Overrides.php

private const EXCLUDED_FUNCTIONS = [
    'SteamAPI_ISteamClient_GetISteamGenericInterface', // example: Valve-internal
];

private const EXCLUDED_STRUCTS = [
    'SteamNetworkPingLocation_t', // example: JSON layout disagrees with binary
];
```

Run `php bin/codegen` after any change to `Overrides.php` to regenerate the header.

---

## Tracking SDK version

`generated/sdk-version.json` records which SDK version was last synced. Commit this file to your
consuming application's repository (not to beamworks-php itself) so the version is reproducible.

To verify the current sync state:

```bash
cat generated/sdk-version.json
```

To re-sync after downloading a newer SDK:

```bash
php bin/sync-sdk --sdk-path=/path/to/new-sdk
php bin/codegen
```

The SHA-256 fingerprint in `sdk-version.json` makes it straightforward to detect a stale sync in
CI: compare the recorded hash against `sha256sum sdk/public/steam/steam_api.json`.
