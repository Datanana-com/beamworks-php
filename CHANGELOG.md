# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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

## [1.0.0]

Initial release. To be dated at tag time.

[Unreleased]: https://github.com/datanana-com/beamworks-php/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/datanana-com/beamworks-php/releases/tag/v1.0.0
