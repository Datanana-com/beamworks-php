# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `Ugc` API wrapper (Steam Workshop, consumer subset): `subscribeItem()` /
  `unsubscribeItem()` (async `CallResultHandle`), `getNumSubscribedItems()`,
  `getSubscribedItems()`, `getNumDownloadedItems()`, `getDownloadedItems()`,
  `getItemState()`, `getItemInstallInfo()`, `getItemDownloadInfo()`,
  `downloadItem()`, and `suspendDownloads()`. The catalog query API and item
  creation/publishing stay out of scope.
- `ItemState` (EItemState flag helpers), `ItemInstallInfo`, and `ItemDownloadInfo`
  (`progressFraction()`/`isComplete()`) DTOs.
- `SteamClient::ugc()` lazy accessor.
- `SteamCallbackId::RemoteStorageSubscribePublishedFileResult` (1313) and
  `RemoteStorageUnsubscribePublishedFileResult` (1315) enum cases.
- `Inventory` API wrapper (Steam Inventory): `getAllItems()`, `getItemsByID()`,
  `getResultStatus()` (returns the `EResult` enum), `getResultItems()`,
  `getResultTimestamp()`, `checkResultSteamID()`, `destroyResult()`,
  `loadItemDefinitions()`, `getItemDefinitionIds()`, `getItemDefinitionProperty()`,
  and `consumeItem()`. Microtransactions, property updates, exchange/transfer/trade,
  serialize/deserialize, and promo-eligibility stay out of scope.
- `InventoryItem` (with `isConsumed()`/`isRemoved()`/`isNoTrade()` flag helpers) and
  `InventoryResultHandle` DTOs.
- `SteamClient::inventory()` lazy accessor.
- `RemoteStorage` API wrapper (Steam Cloud): `fileWrite()` / `fileRead()`
  (binary-safe, NUL-byte preserving), `fileExists()`, `filePersisted()`,
  `fileDelete()`, `fileForget()`, `getFileSize()`, `getFileTimestamp()`,
  `getFileCount()`, `getFileNameAndSize()`, `getQuota()`, and the per-app cloud
  toggles. Workshop/UGC publishing stays out of scope (belongs to the UGC
  interface).
- `RemoteStorageFile` and `RemoteStorageQuota` DTOs.
- `SteamClient::remoteStorage()` lazy accessor.
- `SteamFFIInterface::newBuffer()` / `readBytes()` — binary-safe `void *`
  marshalling helpers (length-aware, so binary saves are not truncated at the
  first NUL byte).

### Changed

- **License changed from GPL-3.0-or-later to MIT.** Valve's open-source
  distribution guidance names GPL the "best-known example" of a license
  incompatible with the Steamworks SDK, so a game shipped on Steam could not
  have linked the GPL-licensed library. MIT is on Valve's list of compatible
  permissive licenses and matches Steamworks.NET and Facepunch.Steamworks. Added
  a `NOTICE` file carving out the Valve-derived `generated/` artifacts (which
  remain under Valve's SDK terms) and clarifying that runtime binaries are not
  redistributed.

## [1.0.1] - 2026-05-31

### Added

- `SteamClient::user()`, `friends()`, `stats()`, `apps()`, `utils()` — lazy, cached
  accessors that vend the typed API wrappers from the client's own FFI handle, so
  consumers no longer hand-wire `new User($ffi)` or touch the `SteamFFI` layer.

### Changed

- Consumer-facing docs rewritten around the facade: README quickstart, badges, TOC,
  requirements / binary-placement / exception tables, and ASCII lifecycle + callback
  diagrams. Maintainer-only workflow moved out of the README.
- `SteamFFI::load()` errors now point to consumer remedies (drop the redistributable
  or set `STEAMWORKS_LIB_PATH`) instead of the dev-only `bin/sync-sdk` / `bin/codegen`.

### Fixed

- `docs/architecture.md` listed `Apps`/`Utils` methods that do not exist.
- README error-handling example wrapped only `init()`, missing the exception thrown by
  `create()`; both are now inside the `try`.
- Composer dist tarball no longer ships maintainer/agent docs, dev configs, or the
  635 KB codegen-only `resources/steam_api.json` (expanded `export-ignore`).

## [1.0.0] - 2026-05-31

Initial release.

### Added

- `Apps` API wrapper (DLC, ownership, install dir, build/language queries).
- `Utils` API wrapper (overlay, app ID, IP country, language).
- `UserStats::setStatInt()` and `UserStats::setStatFloat()`.
- Classmap autoload for generated enums.

### Fixed

- Async `CallResult` resolution, including reject and timeout handling.
- README setup instructions.
- Coverage gate enforcement in CI.
- Stale agent docs.

[Unreleased]: https://github.com/datanana-com/beamworks-php/compare/v1.0.1...HEAD
[1.0.1]: https://github.com/datanana-com/beamworks-php/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/datanana-com/beamworks-php/releases/tag/v1.0.0
