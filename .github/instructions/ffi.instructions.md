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
3. `generated/bin/` — populated by `bin/sync-sdk` (`libsteam_api.so` / `steam_api64.dll` / `libsteam_api.dylib`)
4. Consumer project root — file dropped next to `composer.json`
5. Consumer project root `sdk/redistributable_bin/{platform}/` subtree (`win64/`, `linux64/`, or bare for darwin)
6. Throw `SteamLibraryNotFoundException` with actionable message

## Platform detection

`PHP_OS_FAMILY` is lowercased via `strtolower`: `'linux'` → `.so`, `'windows'` → `.dll`, `'darwin'` → `.dylib`.

## 32-bit guard

`PHP_INT_SIZE !== 8` → throw `SteamLibraryNotFoundException('SteamFFI requires 64-bit PHP; 32-bit is not supported.')`.

## FFI::cdef vs FFI::load

Use `FFI::cdef($cdefString, $libPath)` — NOT `FFI::load()`.
Reason: `FFI::load()` requires `#define FFI_SCOPE` annotation; our cdef string is generated at runtime.

## SteamFFIInterface (`src/Ffi/SteamFFIInterface.php`)

ALL FFI interaction goes through this interface. Api classes and SteamClient MUST NOT call `\FFI::` directly.
Methods: `call(string $fn, mixed ...$args)`, `ffi(): \FFI`, `newCdata(string $type): \FFI\CData`, `addr(\FFI\CData $data): \FFI\CData`, `toString(\FFI\CData $ptr): string`, `newBuffer(string $bytes): mixed` (allocate binary-safe `char[]` buffer for `void*` in-params; NUL bytes preserved), `readBytes(mixed $cdata, int $length): string` (NUL-safe read of exactly `$length` bytes from a C buffer).

## Out-parameter pattern

```php
$out = $ffi->newCdata('uint64_t');
$ffi->call('SteamAPI_ISteamUser_GetSteamID', $this->self, $ffi->addr($out));
$result = (int) $out->cdata;
```
