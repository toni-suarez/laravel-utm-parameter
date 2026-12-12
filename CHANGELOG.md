# Changelog

Here is a look at what has changed across releases of **Laravel UTM-Parameters** over time.

## [13.2.0] - 2026-12-12

### Improved
- Added `declare(strict_types=1);`, complete type hints, and `#[Override]` attributes across source files and tests.
- Added an optional `$default` fallback parameter to `UtmParameter::get()` and `get_utm()`.
- Used `scoped()` binding in `UtmParameterServiceProvider` for safer long-running / Laravel Octane request lifecycles.
- Hardened request parsing and session reading against non-scalar query values (e.g. arrays or empty values), control characters, and corrupted session data.
- Added `max_value_length` configuration option (default `255`) to prevent oversized payloads and session bloat.
- Guarded `contains()` / `contains_utm()` against empty substring needles (`''`) and fixed Blade directive closures (`containsUtm` / `containsNotUtm`) via first-class callables.
- Synced default `allowed_utm_parameters` fallback in `UtmParameter::getParameter()` with `utm_campaign_id` from the config file.
- Expanded test coverage with dedicated middleware and Blade directive tests.
- Refreshed `README.md` and `CHANGELOG.md` with clearer examples and a warmer tone.

## [13.1.0] - 2026-04-16

### Changed
- Updated GitHub Actions test workflow for PHP 8.3 & 8.4 and Laravel 13.

## [13.0.0] - 2026-04-16

### Added
- Support for Laravel 13 (`illuminate/support` & `illuminate/contracts` `^13.0`).

## [12.0.0] - 2025-02-25

### Added
- Support for Laravel 12 and updated dependencies and CI workflows.

## [11.1.1] - 2024-06-21

### Fixed
- Fixed static vs. non-static method compatibility in `UtmParameter`.

## [11.1.0] - 2024-06-21

### Added
- Added the `UtmParameter` facade for direct access and manual `boot($request)` usage.

## [11.0.4] - 2024-06-21

### Added
- Added `allowed_utm_parameters` configuration option and tests.
- Added tests for `session_key` configuration.

## [11.0.3] - 2024-06-21

### Added
- Added `session_key` configuration option to customize where UTM parameters live in the session.

## [11.0.2] - 2024-06-20

### Added
- Added `contains()` method, `contains_utm()` / `contains_not_utm()` helpers, and `@containsUtm` / `@containsNotUtm` Blade directives.

### Improved
- Refined configuration comments and documentation.

## [11.0.1] - 2024-06-19

### Added
- Added `UtmParameter::clear()` to reset stored UTM parameters from the session.

### Improved
- General code cleanup, expanded tests, and updated `README.md`.

## [11.0.0] - 2024-03-16

### Added
- Support for Laravel 11.

## [1.3.0] - 2024-03-13

### Added
- Added Laravel 11 compatibility before moving to major version parity with Laravel releases.

## [1.2.1] - 2023-03-08

### Added
- Added Blade directives (`@hasUtm`, `@hasNotUtm`).

## [1.2.0] - 2023-02-16

### Added
- Added Laravel 10 support and updated PHPUnit / Orchestra Testbench setup.

## [1.1.0] - 2022-02-11

### Added
- Added Laravel 9 support and initial code style fixes.

## [1.0.0] - 2022-01-15

### Added
- Initial release of Laravel UTM-Parameters.
