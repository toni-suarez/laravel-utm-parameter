<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Override;
use Suarez\UtmParameter\Facades\UtmParameter as UtmParameterFacade;
use Suarez\UtmParameter\UtmParameter;

class UtmParameterServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/utm-parameter.php', 'utm-parameter');

        $this->app->scoped(UtmParameter::class, fn (): UtmParameter => new UtmParameter);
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

        Blade::if('hasUtm', has_utm(...));
        Blade::if('hasNotUtm', has_not_utm(...));
        Blade::if('containsUtm', contains_utm(...));
        Blade::if('containsNotUtm', contains_not_utm(...));

        AliasLoader::getInstance()->alias('UtmParameter', UtmParameterFacade::class);
    }
}
