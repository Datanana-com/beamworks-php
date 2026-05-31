# Contributing

Thanks for your interest in **beamworks-php** — PHP 8.5+ FFI bindings for Valve's
Steamworks SDK.

## Development setup

Requirements:

- PHP 8.5+ (64-bit only)
- `ext-ffi` enabled
- [Composer](https://getcomposer.org/)

Install the dev dependencies:

```bash
composer install
```

A local copy of the Steamworks SDK is required to generate the FFI artifacts (see below).
The SDK is **not** bundled — obtain it through the
[Steamworks partner portal](https://partner.steamgames.com/).

## Regenerating from an SDK

The `generated/` PHP + cdef artifacts (`SteamTypes.php`, `CallbackRegistry.php`,
`steam_api.cdef.h`, `sdk-version.json`) are committed to git and ship in the Composer tarball —
this is what lets `composer require` work without running codegen. Only `generated/bin` and
`generated/steam_api.json` are gitignored. Never hand-edit `generated/` — produce it with the
two-step workflow:

```bash
# 1. Copy SDK artifacts into generated/ and write generated/sdk-version.json
php bin/sync-sdk --sdk-path=/path/to/steamworks-sdk

# 2. Regenerate the cdef header, PHP enums, and callback registry
php bin/codegen
```

Never hand-edit anything under `generated/`. To change codegen output, edit the templates
and maps in `src/Codegen/` and re-run `php bin/codegen`.

## Tests, lint, and static analysis

```bash
composer test            # full suite (unit + contract)
composer test:unit       # unit tests only (no FFI required)
composer test:contract   # fake-shim contract tests
composer test:coverage   # coverage report; enforces the coverage gate
composer lint            # auto-fix style (Laravel Pint)
composer lint:check      # style check only (does not modify files)
composer analyse         # PHPStan static analysis
composer ci              # lint:check + analyse + coverage (the CI gate)
```

Run `composer ci` before opening a pull request — it mirrors the CI gate.

## Commit convention

Commits follow [Conventional Commits](https://www.conventionalcommits.org/):

```
<type>(<scope>): <summary>
```

Keep the summary to 50 characters or fewer. Allowed types: `feat`, `fix`, `refactor`,
`perf`, `docs`, `test`, `chore`, `build`, `ci`, `style`, `revert`.

## Architecture

beamworks-php is built in three strict layers — `SteamClient` → `SteamApi\*` → `SteamFFI`,
sitting on top of the codegen output in `generated/`. Code flows top to bottom only; never
skip a layer. Read [docs/architecture.md](docs/architecture.md) before adding new bindings.
