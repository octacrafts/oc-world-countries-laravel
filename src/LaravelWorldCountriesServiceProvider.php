<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries;

use Illuminate\Support\ServiceProvider;
use Oc\LaravelWorldCountries\Commands\WorldCountriesCountryCommand;
use Oc\LaravelWorldCountries\Commands\WorldCountriesInfoCommand;
use Oc\LaravelWorldCountries\Commands\WorldCountriesRegionsCommand;
use Oc\LaravelWorldCountries\Support\WorldCountriesBridge;
use Oc\WorldCountries\WorldCountries;

class LaravelWorldCountriesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/world-countries.php',
            'world-countries',
        );

        $this->app->singleton(
            WorldCountries::class,
            fn () => new WorldCountries(),
        );

        $this->app->singleton(
            WorldCountriesBridge::class,
            fn ($app) => new WorldCountriesBridge($app->make(WorldCountries::class)),
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/world-countries.php' => config_path('world-countries.php'),
            ], 'world-countries-config');

            $this->commands([
                WorldCountriesInfoCommand::class,
                WorldCountriesCountryCommand::class,
                WorldCountriesRegionsCommand::class,
            ]);
        }
    }
}
