<?php

declare(strict_types=1);

use Suarez\UtmParameter\Facades\UtmParameter;

if (! function_exists('get_all_utm')) {
    /**
     * Retrieve all stored UTM parameters.
     *
     * @return array<string, string>
     */
    function get_all_utm(): array
    {
        return UtmParameter::all();
    }
}

if (! function_exists('get_utm')) {
    /**
     * Retrieve a single UTM parameter by key.
     */
    function get_utm(string $key, ?string $default = null): ?string
    {
        return UtmParameter::get($key, $default);
    }
}

if (! function_exists('has_utm')) {
    /**
     * Determine if a UTM parameter exists (and optionally matches a value).
     */
    function has_utm(string $key, ?string $value = null): bool
    {
        return UtmParameter::has($key, $value);
    }
}

if (! function_exists('has_not_utm')) {
    /**
     * Determine if a UTM parameter does not exist (or does not match a value).
     */
    function has_not_utm(string $key, ?string $value = null): bool
    {
        return ! UtmParameter::has($key, $value);
    }
}

if (! function_exists('contains_utm')) {
    /**
     * Determine if a UTM parameter contains the given substring.
     */
    function contains_utm(string $key, string $value): bool
    {
        return UtmParameter::contains($key, $value);
    }
}

if (! function_exists('contains_not_utm')) {
    /**
     * Determine if a UTM parameter does not contain the given substring.
     */
    function contains_not_utm(string $key, string $value): bool
    {
        return ! UtmParameter::contains($key, $value);
    }
}
