<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Suarez\UtmParameter\Facades\UtmParameter as UtmParameterFacade;
use Suarez\UtmParameter\UtmParameter;

class UtmParameterServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/utm-parameter.php', 'utm-parameter');

        if (method_exists($this->app, 'scoped')) {
            $this->app->scoped(UtmParameter::class, fn (): UtmParameter => new UtmParameter);
        } else {
            $this->app->singleton(UtmParameter::class, fn (): UtmParameter => new UtmParameter);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes(
                [__DIR__.'/../config/utm-parameter.php' => config_path('utm-parameter.php')],
                'utm-parameter'
            );
        }

        Blade::if('hasUtm', fn (string $key, ?string $value = null): bool => has_utm($key, $value));
        Blade::if('hasNotUtm', fn (string $key, ?string $value = null): bool => has_not_utm($key, $value));
        Blade::if('containsUtm', fn (string $key, string $value): bool => contains_utm($key, $value));
        Blade::if('containsNotUtm', fn (string $key, string $value): bool => contains_not_utm($key, $value));

        AliasLoader::getInstance()->alias('UtmParameter', UtmParameterFacade::class);
    }
}
