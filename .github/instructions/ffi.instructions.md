---
applyTo: "src/Ffi/**"
---

# FFI Layer

## CdefPreprocessor (`src/Ffi/CdefPreprocessor.php`)

Strips everything `FFI::cdef` rejects:
- `#include ...` lines
- `#pragma ...` lines
- `#define ...` lines
- `// ...` single-line comments
- `/* ... */` block comments (multiline)
- C++ syntax: `class`, `namespace`, `template`, `virtual`, `extern "C"`, `S_API`, `S_CALLTYPE`
- Default argument values in function signatures

Must have unit tests. Input: raw generated header. Output: pure C struct+function declarations.

## Forbidden in cdef string

`class` `namespace` `template` `virtual` `extern "C"` `S_API` `S_CALLTYPE` default args.
If any leak through: preprocessor bug — add failing test, then fix strip rule.

## SteamFFI load order

1. Explicit `$libPath` constructor arg
2. `STEAMWORKS_LIB_PATH` env var
3. `generated/bin/libsteam_api.so` (linux) / `steam_api64.dll` (windows) / `libsteam_api.dylib` (darwin)
4. Throw `SteamFFIException` with actionable message listing all tried paths

## Platform detection

`PHP_OS_FAMILY`: `'Linux'` → `.so`, `'Windows'` → `.dll`, `'Darwin'` → `.dylib`.

## 32-bit guard

`PHP_INT_SIZE !== 8` → throw `SteamFFIException("beamworks-php requires 64-bit PHP; PHP_INT_SIZE=" . PHP_INT_SIZE)`.

## FFI::cdef vs FFI::load

Use `FFI::cdef($cdefString, $libPath)` — NOT `FFI::load()`.
Reason: `FFI::load()` requires `#define FFI_SCOPE` annotation; our cdef string is generated at runtime.

## SteamFFIInterface (`src/Ffi/SteamFFIInterface.php`)

ALL FFI interaction goes through this interface. Api classes and SteamClient MUST NOT call `\FFI::` directly.
Methods: `call(string $fn, mixed ...$args)`, `ffi(): \FFI`, `newCdata(string $type): \FFI\CData`, `addr(\FFI\CData $data): \FFI\CData`, `toString(\FFI\CData $ptr): string`.

## Out-parameter pattern

```php
$out = $ffi->newCdata('uint64_t');
$ffi->call('SteamAPI_ISteamUser_GetSteamID', $this->self, $ffi->addr($out));
$result = (int) $out->cdata;
```
