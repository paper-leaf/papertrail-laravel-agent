# Changelog

All notable changes to this package are documented here. This project follows [Semantic Versioning](https://semver.org/).

## 1.4.0 - 2026-12-14

### Fixed
- `/dependencies` now includes `require-dev` packages. A `require_dev`/`require-dev` mismatch had been silently dropping them.
- The `route.group_name` config value is now respected (the routes file read `route.group-name`).
- Package versions are always reported as strings. The previous SQLite-backed model could turn a version like `2.0` into a number.

### Changed
- Dropped the `calebporzio/sushi` dependency and the `ComposerPackage` model. Package data is read directly from Composer's files, so the agent no longer needs the `pdo_sqlite` extension or writes a cache file to `storage/`.
- Declared the supported framework versions (`illuminate/*` 10–13).
- Config can be published with `php artisan vendor:publish --tag=papertrail-agent-config`.

### Removed
- Unused methods on `PackagesService` (`runArtisan`, `horizonStatus`, `envStatus`, `composerDescription`, `composerVersion`, `composerInstalled`, `checkPackage`, `isInstalled`, `userInstalledPackages`).
- Committed `composer.lock` and `vendor/` autoload files.

### Added
- Test suite (PHPUnit and Testbench) and a GitHub Actions workflow.
- README.
