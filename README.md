# Laravel UTM-Parameters

[![Latest Version on Packagist](https://img.shields.io/packagist/v/suarez/laravel-utm-parameter.svg?style=flat-square)](https://packagist.org/packages/suarez/laravel-utm-parameter)
[![Fix Code Style](https://github.com/toni-suarez/laravel-utm-parameter/actions/workflows/lint.yml/badge.svg?branch=main)](https://github.com/toni-suarez/laravel-utm-parameter/actions/workflows/lint.yml)
[![Test PHP 8.x](https://github.com/toni-suarez/laravel-utm-parameter/actions/workflows/tests-php8.yml/badge.svg?branch=main)](https://github.com/toni-suarez/laravel-utm-parameter/actions/workflows/tests-php8.yml)
[![Packagist Downloads](https://img.shields.io/packagist/dt/suarez/laravel-utm-parameter)](https://packagist.org/packages/suarez/laravel-utm-parameter)
![GitHub](https://img.shields.io/github/license/toni-suarez/laravel-utm-parameter)
[![Statamic Addon](https://img.shields.io/badge/https%3A%2F%2Fstatamic.com%2Faddons%2Ftoni-suarez%2Futm-parameter?style=flat-square&logo=statamic&logoColor=rgb(255%2C%2038%2C%20158)&label=Statamic&link=https%3A%2F%2Fstatamic.com%2Faddons%2Ftoni-suarez%2Futm-parameter)](https://statamic.com/addons/toni-suarez/utm-parameter)

A lightweight, session-based way to remember where your visitors came from and tailor your Laravel app to them — without passing query strings around from page to page.

```blade
@hasUtm('source', 'newsletter')
  <p>Welcome back! Here is a little extra for our newsletter readers.</p>
@endhasUtm
```

When someone lands on your site with `?utm_source=newsletter&utm_campaign=spring-launch`, the package captures the allowed UTM parameters and tucks them safely into the session. As that person browses around your app, you can check their campaign data from Blade templates, controllers, routes, or anywhere else in your code.

---

## Requirements

- PHP `8.2` or higher
- Laravel `11.x`

Using another version of Laravel? Check the matching branch (`13.x` / `12.x` for newer releases, or `10.x`–`8.x` for older releases) or follow the [Installation Guide for Laravel 10 and below](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Installation-Guide-(Laravel-8.x-to-10.x)).

## Installation

Install the package in your Laravel project via Composer:

```bash
composer require suarez/laravel-utm-parameter
```

If you'd like to tweak the defaults, publish the configuration file:

```bash
php artisan vendor:publish --tag="utm-parameter"
```

### Registering the Middleware

To capture UTM parameters automatically on incoming `GET` requests, add `UtmParameters::class` to the `web` middleware group in `bootstrap/app.php`:

```php
use Suarez\UtmParameter\Middleware\UtmParameters;

return Application::configure(basePath: dirname(__DIR__))
    // ...
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            UtmParameters::class,
            // keep your existing middleware here...
        ]);
    })
    // ...
```

Prefer applying it only to specific routes? Here's how to [set up a middleware alias](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Installation-Guide#step-3-alias-configuration-optional).

### Using the Facade Manually

If you'd rather not register the middleware globally, you can boot the package right where you need it using the `UtmParameter` facade. Once `boot($request)` has run, the stored parameters are available across the rest of the session:

```php
use Illuminate\Http\Request;
use Suarez\UtmParameter\Facades\UtmParameter;

class LandingController
{
    public function index(Request $request)
    {
        UtmParameter::boot($request);

        return view('landing');
    }
}

class CheckoutController
{
    public function show()
    {
        $source = UtmParameter::get('source');

        // ...
    }
}
```

## Configuration

The `config/utm-parameter.php` file lets you shape how parameters are stored and filtered:

```php
<?php

return [
    /*
     * Control Overwriting UTM Parameters (default: false)
     *
     * Decide how new UTM parameters should behave during an active session:
     *
     * - Enabled (true): Incoming UTM parameters overwrite matching session values.
     * - Disabled (false): The visitor's original UTM parameters stay intact for the session.
     */
    'override_utm_parameters' => false,

    /*
     * Session Key for UTM Parameters (default: 'utm')
     *
     * The session key used to store and read UTM parameters. If your app
     * already uses 'utm' for something else, feel free to change this to
     * any string key that fits your project.
     */
    'session_key' => 'utm',

    /*
     * Allowed UTM Parameters
     *
     * Only parameters listed here are captured and stored in the session.
     * Any key without the 'utm_' prefix is ignored, even if listed below.
     *
     * Example: To only keep the classic trio (source, medium, and campaign):
     *
     * 'allowed_utm_parameters' => [
     *     'utm_source',
     *     'utm_medium',
     *     'utm_campaign',
     * ],
     */
    'allowed_utm_parameters' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'utm_campaign_id',
    ],

    /*
     * Maximum Parameter Value Length (default: 255)
     *
     * Incoming UTM values are trimmed and truncated to this character length
     * before being stored in the session, helping prevent oversized payloads
     * or session bloat. Set to null to disable length truncation.
     */
    'max_value_length' => 255,
];
```

## Security

The package is designed defensively out of the box:

- **Strict allow-listing**: Only scalar `utm_` keys explicitly listed in `allowed_utm_parameters` are accepted; arrays, `null`, empty values, and unknown keys are ignored.
- **Input hygiene**: ASCII control characters are stripped, values are trimmed and capped at `max_value_length` (255 characters by default), and keys/values are HTML-escaped with `htmlspecialchars()`.
- **Request isolation**: The service uses Laravel's `scoped()` container binding so state never leaks across requests in Laravel Octane or other long-running workers.
- **Session resilience**: Non-array or mixed session payloads are safely filtered before use.

Just keep one golden rule in mind: **visitors can always edit their own URLs**. Use UTM parameters for attribution and personalization — never for authentication, authorization, raw SQL, or unvalidated `redirect()` targets.

## Usage

Every helper and facade method accepts keys either with or without the `utm_` prefix — so `'source'` and `'utm_source'` work the exact same way.

### `get_all_utm()`

Grab all stored UTM parameters as an associative array:

```php
$parameters = get_all_utm();
// e.g. ['utm_source' => 'newsletter', 'utm_campaign' => 'spring-launch']
```

Or via the facade: `UtmParameter::all()`.

### `get_utm()`

Fetch a single UTM parameter, with an optional fallback value when it isn't set:

```blade
<p>You found us via {{ get_utm('source', 'direct') }}</p>
```

```php
public function resolveChannel(): string
{
    return match (get_utm('source')) {
        'bing' => Bing::class,
        'google' => Google::class,
        'duckduckgo' => DuckDuckGo::class,
        'newsletter' => Newsletter::class,
        default => OrganicTraffic::class,
    };
}

Route::get('/', function () {
    return match (get_utm('source')) {
        'newsletter' => view('newsletter'),
        default => view('welcome'),
    };
});
```

Or via the facade: `UtmParameter::get('source', 'direct')`.

### `has_utm()` & `has_not_utm()`

Check whether a parameter is present — or whether it matches a specific value:

- `has_utm($key, $value = null)` / `@hasUtm($key, $value = null)`
- `has_not_utm($key, $value = null)` / `@hasNotUtm($key, $value = null)`

```blade
@hasUtm('source', 'corporate-partner')
  <div>Welcome! Here are your partner perks.</div>
@endhasUtm

@hasNotUtm('term')
  <p>No search term was recorded for this visit.</p>
@endhasNotUtm
```

```php
if (has_utm('campaign', 'special-sale')) {
    return redirect('/special-sale');
}

if (has_not_utm('campaign', 'newsletter')) {
    session()->flash('notice', 'Did you know we have a newsletter?');
}
```

### `contains_utm()` & `contains_not_utm()`

Need to match part of a parameter value instead of the whole string? Use `contains`:

- `contains_utm($key, $value)` / `@containsUtm($key, $value)`
- `contains_not_utm($key, $value)` / `@containsNotUtm($key, $value)`

```blade
@containsUtm('campaign', 'weekly')
  <div>Enjoy this week's curated picks.</div>
@endcontainsUtm

@containsNotUtm('campaign', 'sales')
  <p>Regular storefront view.</p>
@endcontainsNotUtm
```

```php
if (contains_utm('campaign', 'weekly')) {
    return redirect('/weekly-highlights');
}

if (contains_not_utm('campaign', 'sale')) {
    session()->flash('notice', 'Did you know we have a newsletter?');
}
```

### Clearing Stored Parameters

Whenever you want to wipe the stored UTM parameters for the current session (for instance, after a conversion is recorded), call `clear()`:

```php
UtmParameter::clear();
```

## Extending the Middleware

Out of the box, the middleware only inspects `GET` requests. If your app also receives UTM parameters on other requests (such as `POST` landing forms), you can extend `UtmParameters` and override `shouldAcceptUtmParameter`:

```bash
php artisan make:middleware CustomUtmMiddleware
```

```php
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Suarez\UtmParameter\Middleware\UtmParameters;

class CustomUtmMiddleware extends UtmParameters
{
    /**
     * Determine whether the given request should accept UTM parameters.
     */
    protected function shouldAcceptUtmParameter(Request $request): bool
    {
        return $request->isMethod('GET') || $request->isMethod('POST');
    }
}
```

Then register your custom middleware in `bootstrap/app.php`:

```php
use App\Http\Middleware\CustomUtmMiddleware;

->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        CustomUtmMiddleware::class,
        // other middleware...
    ]);
})
```

## Testing & Code Style

If you'd like to run the test suite or code style checks locally:

```bash
composer test
composer lint
```

## Resources

Looking for more ideas or deeper walkthroughs? Browse the [wiki pages](https://github.com/toni-suarez/laravel-utm-parameter/wiki):

- [Installation Guide](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Installation-Guide)
- [Installation Guide (Laravel 8.x to 10.x)](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Installation-Guide-(Laravel-8.x-to-10.x))
- [How it works](https://github.com/toni-suarez/laravel-utm-parameter/wiki/How-it-works)
- [Limitations](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Limitations)
- [Advanced Usage](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Advanced-Usage)
- [Blade Usage](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Blade-Usage)
- [Usage via Facade or Helper Class](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Usage-via-Facade-or-Helper-Class)

### Inspirations

- [Use Case: A/B Testing](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use-Case:-A-B-Testing)
- [Use Case: Different Styles for Social Media](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use-Case:-Different-Styles-for-Social-Media)
- [Use Case: Lead Attribution](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use-Case:-Lead-Attribution)
- [Use Case: Social Media Tracking](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use-Case:-Social-Media-Tracking)
- [Use‐Case: Newsletter Redirect on Product Detail Page](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use%E2%80%90Case:-Newsletter-Redirect-on-Product-Detail-Page)
- [Use‐Case: Offline Marketing Integration](https://github.com/toni-suarez/laravel-utm-parameter/wiki/Use%E2%80%90Case:-Offline-Marketing-Integration)

## Contributing

Spot a bug, have an idea for a helper, or just want to polish the docs? Issues and pull requests are always warmly welcome.

---

## License

Laravel UTM-Parameters is open-sourced software licensed under the [MIT license](LICENSE.md).
