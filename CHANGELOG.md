# Changelog

Here is a look at what has changed across releases of **Laravel UTM-Parameters** over time.

## [8.1.0] - 2026-12-12

### Added
- Added full feature parity with newer branches on Laravel 8 (`^8.0`) and PHP `^7.4|^8.0`:
  - `config/utm-parameter.php` (`override_utm_parameters`, `session_key`, `allowed_utm_parameters`, `max_value_length`).
  - `UtmParameter` facade, `UtmParameter::clear()`, `contains()` / `contains_utm()` / `contains_not_utm()`, and `@containsUtm` / `@containsNotUtm` Blade directives.
  - Optional `$default` fallback parameter on `UtmParameter::get()` and `get_utm()`.

### Improved
- Updated middleware and service provider to read and persist session-based UTM parameters safely (using `scoped()` when available and `singleton()` on Laravel `< 8.37`).
- Hardened request parsing and session reading against non-scalar query values (e.g. arrays or empty values), control characters, oversized values, and corrupted session data.
- Expanded test coverage with dedicated middleware and Blade directive tests.
- Modernized CI workflow, added `.gitattributes`, and refreshed `README.md` and `CHANGELOG.md` with clearer Laravel 8 / PHP 7.4 examples and security docs.

## [8.0] - 2024-03-16

### Added
- Dedicated `8.x` branch for Laravel 8 support.

## [1.1.0] - 2022-02-11

### Added
- Added Laravel 9 support and initial code style fixes.

## [1.0.0] - 2022-01-15

### Added
- Initial release of Laravel UTM-Parameters.
