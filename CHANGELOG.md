# Changelog

Here is a look at what has changed across releases of **Laravel UTM-Parameters** over time.

## [9.2.0] - 2026-12-12

### Improved
- Added `declare(strict_types=1);` and complete type hints across source files and tests.
- Added an optional `$default` fallback parameter to `UtmParameter::get()` and `get_utm()`.
- Used `scoped()` binding in `UtmParameterServiceProvider` for safer long-running / Laravel Octane request lifecycles.
- Hardened request parsing and session reading against non-scalar query values (e.g. arrays or empty values), control characters, and corrupted session data.
- Added `max_value_length` configuration option (default `255`) to prevent oversized payloads and session bloat.
- Guarded `contains()` / `contains_utm()` against empty substring needles (`''`) and aligned Blade directive signatures (`containsUtm` / `containsNotUtm`) with their helper functions.
- Synced default `allowed_utm_parameters` fallback in `UtmParameter::getParameter()` with `utm_campaign_id` from the config file.
- Expanded test coverage with dedicated middleware and Blade directive tests.
- Modernized CI workflow, added `.gitattributes`, and refreshed `README.md` and `CHANGELOG.md` with clearer Laravel 9 examples and security docs.

## [9.1.1] - 2024-06-21

### Fixed
- Fixed static vs. non-static method compatibility in `UtmParameter`.

## [9.1.0] - 2024-06-21

### Added
- Added the `UtmParameter` facade, `UtmParameter::clear()`, `contains()` / `contains_utm()` / `contains_not_utm()`, `@containsUtm` / `@containsNotUtm`, `session_key`, and `allowed_utm_parameters`.

## [9.0.0] - 2024-03-16

### Added
- Support for Laravel 9 under the `9.x` release line.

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
