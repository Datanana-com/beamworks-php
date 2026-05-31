---
applyTo: "tests/**"
---

# Testing

## Unit tests (`tests/Unit/`)

No FFI. No live Steam. No compiled shim required.
Mock `SteamFFIInterface` with anonymous class or Mockery. Reset state in `afterEach`.

```php
$ffi = new class implements SteamFFIInterface {
    public function call(string $fn, mixed ...$args): mixed { return null; }
    public function ffi(): \FFI { throw new \LogicException('not real'); }
    public function newCdata(string $type): \FFI\CData { /* stub */ }
    public function addr(\FFI\CData $data): \FFI\CData { /* stub */ }
    public function toString(\FFI\CData $ptr): string { return ''; }
};
```

Covers: codegen logic, TypeMap, Overrides, CdefPreprocessor, Api methods, DTO factories.

## Contract tests (`tests/Contract/`)

Require: `generated/steam_api.cdef.h` + compiled fake shim (`tests/Fixtures/libsteam_api_fake.so`
on Linux, `tests/Fixtures/steam_api_fake.dll` on Windows).
Skip gracefully when absent:

```php
if (!file_exists('tests/Fixtures/libsteam_api_fake.so')) {
    test()->skip('fake shim not compiled — run: make -C tests/Fixtures');
}
```

Validate: cdef loads without error, accessor calls return non-null pointer, method calls return deterministic values from shim.

## Fake shim

`tests/Fixtures/libsteam_fake.c` — minimal stub implementations returning hardcoded values.
`tests/Fixtures/Makefile` — compiles to `libsteam_api_fake.so` (Linux) / `libsteam_api_fake.dylib`
(macOS) / `steam_api_fake.dll` (Windows).
Compile: `make -C tests/Fixtures`. Required before running contract suite.

## Smoke test

`bin/steamworks-smoke 480` — requires real Steam client + Spacewar (appid 480). NOT in CI. Manual only.

## Coverage

`composer test:coverage` — xdebug required; enforces ≥80% min; HTML + clover output.
`composer test:coverage-ci` — clover XML only; used in CI gate.

## phpunit.xml suites

- `unit` → `tests/Unit/`
- `contract` → `tests/Contract/`

## Pest conventions

- Use `describe()` + `it()` blocks
- `beforeEach` / `afterEach` for setup/teardown
- `expect($val)->toBe()` preferred over `assertEquals`
- Dataset-driven tests with `it()->with([])`
