# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html). The version is defined in `package.json`; see
"Releasing" in `README.md`. Releases up to v9.0.0 are described in the
[GitHub releases](https://github.com/scify/Crowdsourcing-Platform/releases).

## [Unreleased]

### Added

- The footers (both themes and the backoffice) show the short hash of the deployed commit next to the version, for
  example `9.0.0 (abc1234)`. The deploy writes the full hash to the file `REVISION`; without it, the app reads
  `.git`.

### Changed

- The version shown in the footers comes from `package.json`. The `.env` setting `APP_VERSION` is no longer used:
  remove it.
- Node.js 22 is no longer supported: `engines` and `devEngines` allow Node.js 24.22.1+ and 26.12.1+. Node.js 22 ships
  npm 10, which does not meet the required npm 11.19.1.
- `composer.json` sets `minimum-stability: stable` and fails `composer audit` on abandoned packages. DDEV 1.25.6 or
  newer is required, for Composer 2.11.
- The CI and security workflows call `scify/.github` v0.4.0 by commit SHA.

### Fixed

- With `APP_ENV=local`, the app no longer stops at boot with `Class "Barryvdh\Debugbar\ServiceProvider" not found`.

### Security

- Updated `laravel/framework` (13.46.0), `phpseclib/phpseclib` (4.0.4), `guzzlehttp/psr7`, `league/commonmark`,
  `nesbot/carbon`, `laravel/pint` and `vlucas/phpdotenv` to versions with security fixes.

[Unreleased]: https://github.com/scify/Crowdsourcing-Platform/compare/v9.0.0...HEAD
