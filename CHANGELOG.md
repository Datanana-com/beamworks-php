# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.1.0] - 2026-06-29

### Added

- `Ugc` API wrapper (Steam Workshop). Subscribe lifecycle: `subscribeItem()` /
  `unsubscribeItem()` (async `CallResultHandle`), `getNumSubscribedItems()`,
  `getSubscribedItems()`, `getNumDownloadedItems()`, `getDownloadedItems()`,
  `getItemState()`, `getItemInstallInfo()`, `getItemDownloadInfo()`,
  `downloadItem()`, and `suspendDownloads()`. Catalog query:
  `createQueryUserUgcRequest()`, `createQueryAllUgcRequest()`,
  `createQueryUgcDetailsRequest()`, the filter setters (`setSearchText()`,
  `setMatchAnyTag()`, `addRequiredTag()`, `addExcludedTag()`,
  `addRequiredKeyValueTag()`, `setReturnLongDescription()`, `setReturnMetadata()`,
  `setReturnKeyValueTags()`, `setLanguage()`, `setAllowCachedResponse()`),
  `sendQueryUgcRequest()`, the result getters (`getQueryUgcResult()`,
  `getQueryUgcPreviewUrl()`, `getQueryUgcMetadata()`, `getQueryUgcNumTags()`,
  `getQueryUgcTag()`, `getQueryUgcStatistic()`, `getQueryUgcNumKeyValueTags()`,
  `getQueryUgcKeyValueTag()`, `getQueryFirstUgcKeyValueTag()`,
  `getQueryUgcChildren()`), and `releaseQueryUgcRequest()`. Item
  creation/publishing: `createItem()`, `startItemUpdate()`, `setItemTitle()` /
  `setItemDescription()` / `setItemUpdateLanguage()` / `setItemMetadata()` /
  `setItemVisibility()` / `setItemContent()` / `setItemPreview()` /
  `setItemTags()`, `addItemKeyValueTag()`, `removeItemKeyValueTags()`,
  `submitItemUpdate()`, `getItemUpdateProgress()`. Engagement: `setUserItemVote()`
  / `getUserItemVote()`, `addItemToFavorites()` / `removeItemFromFavorites()`,
  `addDependency()` / `removeDependency()`, and playtime tracking
  (`startPlaytimeTracking()`, `stopPlaytimeTracking()`,
  `stopPlaytimeTrackingForAllItems()`).
- `ItemState` (EItemState flag helpers), `ItemInstallInfo`, `ItemDownloadInfo`
  (`progressFraction()`/`isComplete()`), `ItemUpdateProgress`, `UgcDetails`,
  `UgcQueryHandle`, `UgcUpdateHandle`, and `UgcKeyValueTag` DTOs.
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
- `Music` API wrapper (Steam Music remote): `isEnabled()`, `isPlaying()`,
  `getPlaybackStatus()`, `play()` / `pause()` / `playPrevious()` / `playNext()`,
  `setVolume()` / `getVolume()`, plus the `SteamClient::music()` lazy accessor.
- `Input` API wrapper (Steam Input controllers): lifecycle (`init()`,
  `shutdown()`, `runFrame()`, `setInputActionManifestFilePath()`, `hasNewData()`),
  `getConnectedControllers()`, action sets + layers (`getActionSetHandle()`,
  `activateActionSet()`, `getCurrentActionSet()`, `activateActionSetLayer()`,
  `deactivateActionSetLayer()`, `deactivateAllActionSetLayers()`,
  `getActiveActionSetLayers()`), digital/analog actions
  (`getDigitalActionHandle()`, `getDigitalActionData()`, `getAnalogActionHandle()`,
  `getAnalogActionData()`, `stopAnalogActionMomentum()`), haptics/LED
  (`triggerVibration()`, `setLEDColor()`), `getInputTypeForHandle()`, and
  `showBindingPanel()`. `AnalogActionData` and `DigitalActionData` DTOs, plus the
  `SteamClient::input()` lazy accessor.
- `Screenshots` API wrapper: `writeScreenshot()`, `addScreenshotToLibrary()`,
  `triggerScreenshot()`, `hookScreenshots()`, `isScreenshotsHooked()`,
  `setLocation()`, `tagUser()`, `tagPublishedFile()`, and
  `addVRScreenshotToLibrary()`. `ScreenshotHandle` DTO, plus the
  `SteamClient::screenshots()` lazy accessor.
- `ParentalSettings` API wrapper: `isParentalLockEnabled()`,
  `isParentalLockLocked()`, `isAppBlocked()`, `isAppInBlockList()`,
  `isFeatureBlocked()`, and `isFeatureInBlockList()`, plus the
  `SteamClient::parentalSettings()` lazy accessor.
- `RemotePlay` API wrapper (Remote Play / Remote Play Together):
  `getSessionCount()`, `getSessionId()`, `getSessionIds()`, `getSessionSteamId()`,
  `getSessionGuestId()`, `getSessionClientName()`, `getSessionClientFormFactor()`,
  `getSessionClientResolution()`, `isSessionRemotePlayTogether()`,
  `showRemotePlayTogetherUI()`, and `sendRemotePlayTogetherInvite()`.
  `RemotePlayResolution` DTO, plus the `SteamClient::remotePlay()` lazy accessor.
- `Timeline` API wrapper: `setTimelineGameMode()`, `setTimelineTooltip()` /
  `clearTimelineTooltip()`, events (`addInstantaneousEvent()`, `addRangeEvent()`,
  `startRangeEvent()` / `updateRangeEvent()` / `endRangeEvent()`, `removeEvent()`),
  game phases (`startGamePhase()` / `endGamePhase()`, `setGamePhaseId()`,
  `addGamePhaseTag()`, `setGamePhaseAttribute()`), overlay openers
  (`openOverlayToGamePhase()`, `openOverlayToTimelineEvent()`), and async recording
  queries (`doesEventRecordingExist()`, `doesGamePhaseRecordingExist()`), plus the
  `SteamClient::timeline()` lazy accessor.
- `SteamCallbackId::SteamTimelineGamePhaseRecordingExists` (6001) and
  `SteamTimelineEventRecordingExists` (6002) enum cases.
- `Friends` method backfill: `getPersonaState()`, `getFriendPersonaState()`,
  `getFriendRelationship()`, `getFriendGamePlayed()` (returns the new
  `FriendGameInfo` DTO), `hasFriend()`, `activateGameOverlay()`,
  `activateGameOverlayToUser()`, `activateGameOverlayToWebPage()`,
  `requestUserInformation()`, `setRichPresence()`, `clearRichPresence()`,
  `getFriendRichPresence()`, and `inviteUserToGame()`.
- `User` method backfill: `getAuthSessionTicket()` (returns the new
  `AuthSessionTicket` DTO) and `cancelAuthTicket()`.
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
- `LibraryPathResolver` extracted from `SteamFFI` into its own class
  (`src/Ffi/LibraryPathResolver.php`) for testability; the observable behaviour of
  `SteamFFI::load()` is unchanged.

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

[Unreleased]: https://github.com/datanana-com/beamworks-php/compare/v1.1.0...HEAD
[1.1.0]: https://github.com/datanana-com/beamworks-php/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/datanana-com/beamworks-php/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/datanana-com/beamworks-php/releases/tag/v1.0.0
