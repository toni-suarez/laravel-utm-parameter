<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Facades;

use Illuminate\Support\Facades\Facade;
use Override;

/**
 * @method static \Suarez\UtmParameter\UtmParameter boot(\Illuminate\Http\Request $request)
 * @method static array<string, string> useRequestOrSession(\Illuminate\Http\Request $request)
 * @method static array<string, string> all()
 * @method static string|null get(string $key, ?string $default = null)
 * @method static bool has(string $key, ?string $value = null)
 * @method static bool contains(string $key, string $value)
 * @method static bool clear()
 *
 * @see \Suarez\UtmParameter\UtmParameter
 */
class UtmParameter extends Facade
{
    #[Override]
    protected static function getFacadeAccessor(): string
    {
        return \Suarez\UtmParameter\UtmParameter::class;
    }
}
