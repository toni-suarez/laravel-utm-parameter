<?php

declare(strict_types=1);

namespace Suarez\UtmParameter;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UtmParameter
{
    /**
     * Bag containing all UTM parameters.
     *
     * @var array<string, string>|null
     */
    public ?array $parameters;

    /**
     * Session key used to store UTM parameters.
     */
    public string $sessionKey;

    /**
     * @param  array<string, string>  $parameters
     */
    public function __construct(array $parameters = [])
    {
        $sessionKey = config('utm-parameter.session_key', 'utm');
        $this->sessionKey = is_string($sessionKey) && $sessionKey !== '' ? $sessionKey : 'utm';
        $this->parameters = $parameters;
    }

    /**
     * Bootstrap UtmParameter for the given request.
     */
    public function boot(Request $request): self
    {
        $this->parameters = $this->useRequestOrSession($request);

        return $this;
    }

    /**
     * Resolve whether UTM parameters should come from the request or the session.
     *
     * @return array<string, string>
     */
    public function useRequestOrSession(Request $request): array
    {
        $requestParameters = $this->getParameter($request);
        $sessionParameters = $this->all();

        if ($requestParameters === []) {
            return $sessionParameters;
        }

        if ($sessionParameters === []) {
            session([$this->sessionKey => $requestParameters]);

            return $requestParameters;
        }

        if ((bool) config('utm-parameter.override_utm_parameters', false)) {
            $mergedParameters = array_merge($sessionParameters, $requestParameters);
            session([$this->sessionKey => $mergedParameters]);

            return $mergedParameters;
        }

        return $sessionParameters;
    }

    /**
     * Retrieve all stored UTM parameters.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        $parameters = session($this->sessionKey);

        if (! is_array($parameters)) {
            return [];
        }

        return array_filter(
            $parameters,
            fn ($value, $key): bool => is_string($key) && is_string($value),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * Retrieve a UTM parameter by key.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        $parameters = $this->all();
        $key = $this->ensureUtmPrefix($key);

        if (! array_key_exists($key, $parameters) || ! is_string($parameters[$key])) {
            return $default;
        }

        return $parameters[$key];
    }

    /**
     * Determine if a UTM parameter exists (and optionally matches the given value).
     */
    public function has(string $key, ?string $value = null): bool
    {
        $parameter = $this->get($key);

        if ($parameter === null) {
            return false;
        }

        if ($value !== null) {
            return $parameter === $value;
        }

        return true;
    }

    /**
     * Determine if a UTM parameter contains the given substring.
     */
    public function contains(string $key, string $value): bool
    {
        if ($value === '') {
            return false;
        }

        $parameter = $this->get($key);

        if ($parameter === null) {
            return false;
        }

        return Str::contains($parameter, $value);
    }

    /**
     * Clear and remove the stored UTM parameters from the session.
     */
    public function clear(): bool
    {
        session()->forget($this->sessionKey);
        $this->parameters = [];

        return true;
    }

    /**
     * Extract and sanitize allowed UTM parameters from the request.
     *
     * @return array<string, string>
     */
    protected function getParameter(Request $request): array
    {
        $allowedKeys = config('utm-parameter.allowed_utm_parameters', [
            'utm_source',
            'utm_medium',
            'utm_campaign',
            'utm_term',
            'utm_content',
            'utm_campaign_id',
        ]);

        if (! is_array($allowedKeys)) {
            $allowedKeys = [];
        }

        $maxLengthConfig = config('utm-parameter.max_value_length', 255);
        $maxLength = is_int($maxLengthConfig) && $maxLengthConfig > 0 ? $maxLengthConfig : null;

        return collect($request->input())
            ->filter(fn ($value, $key): bool => $this->isAllowedParameter($key, $value, $allowedKeys))
            ->mapWithKeys(fn ($value, string $key): array => [
                htmlspecialchars($key, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') => $this->sanitizeValue($value, $maxLength),
            ])
            ->filter(fn (string $value): bool => $value !== '')
            ->all();
    }

    /**
     * Determine whether the given request entry is an allowed scalar UTM parameter.
     *
     * @param  mixed  $key
     * @param  mixed  $value
     * @param  array<int, mixed>  $allowedKeys
     */
    protected function isAllowedParameter($key, $value, array $allowedKeys): bool
    {
        return is_string($key)
            && Str::startsWith($key, 'utm_')
            && in_array($key, $allowedKeys, true)
            && (is_string($value) || is_int($value) || is_float($value));
    }

    /**
     * Strip control characters, truncate, and HTML-escape a UTM parameter value.
     *
     * @param  string|int|float  $value
     */
    protected function sanitizeValue($value, ?int $maxLength): string
    {
        $cleaned = preg_replace('/[\x00-\x1F\x7F]+/', '', (string) $value) ?? '';
        $cleaned = trim($cleaned);

        if ($maxLength !== null) {
            $cleaned = mb_substr($cleaned, 0, $maxLength, 'UTF-8');
        }

        if ($cleaned === '') {
            return '';
        }

        return htmlspecialchars($cleaned, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Ensure the key starts with the 'utm_' prefix.
     */
    protected function ensureUtmPrefix(string $key): string
    {
        return Str::startsWith($key, 'utm_') ? $key : 'utm_'.$key;
    }
}
