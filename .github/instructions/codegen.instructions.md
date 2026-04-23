---
applyTo: "src/Codegen/**,bin/codegen,bin/sync-sdk"
---

# Codegen

## JSON schema

Source: `sdk/public/steam/steam_api.json`. Top-level keys: `callback_structs` `consts` `enums` `interfaces` `structs` `typedefs`.

## Interface methods

`interfaces[].methods[]` omits `self` pointer. Codegen injects `void* self` as first arg always.
Accessor: `interfaces[].accessors[].name_flat` → flat C function returning `void*` for that interface.

## Global functions (hardcoded, NOT in JSON)

`SteamAPI_InitFlat`, `SteamAPI_Shutdown`, `SteamAPI_ManualDispatch_Init`, `SteamAPI_ManualDispatch_RunFrame`, `SteamAPI_ManualDispatch_GetNextCallback`, `SteamAPI_ManualDispatch_FreeLastCallback`, `SteamAPI_ManualDispatch_GetAPICallResult`, `SteamAPI_GetHSteamPipe`.

## TypeMap rules (`src/Codegen/TypeMap.php`)

- `bool` → `uint8_t` (PHP FFI bool inconsistent)
- `CSteamID`, `CGameID` → `uint64_t`
- `ISteamXxx*` → `void*`
- `T&` → `T*` (reference params become pointers)
- `const char*` → unchanged; PHP side uses `FFI::string()`
- nested C++ enums → `int32_t`; emit PHP backed enum with same values
- `char[N]` → verbatim

## Array field syntax

JSON: `"type": "uint8 [16]"` → C: `uint8_t fieldname[16]` (inject field name between base type and bracket).

## Duplicate enum values

PHP backed enum cannot have duplicate values → emit duplicate as `const` alias instead.
Example: `EResult::k_EResultOK = 1` duplicated → `const k_EResultOK2 = 1;` outside enum body.

## Overrides.php (`src/Codegen/Overrides.php`)

- `EXCLUDED_FUNCTIONS[]`: deprecated/Valve-internal flat functions to skip in cdef
- `EXCLUDED_STRUCTS[]`: structs where JSON layout disagrees with reality
- `STRUCT_OVERRIDES[]`: hand-correct field layout mismatches
- Add entry when codegen produces broken cdef or wrong struct size; always document why in comment

## Emitted files (`generated/`)

1. `steam_api.cdef.h` — clean C for `FFI::cdef`; no C++, no macros, no includes
2. `SteamTypes.php` — PHP enums + constants mirroring `EResult`, `k_iCallbackXxx`, etc.
3. `CallbackRegistry.php` — `[callbackId => structName]` map for pump dispatcher

## Golden-file tests

Fixture: `tests/Fixtures/steam_api_fixture.json` (pinned snapshot, not real SDK).
TypeMapTest, CodegenTest use fixture; assert exact output matches golden string.
Regenerate golden: delete expected string, run test once with `--update-snapshots` (Pest).
