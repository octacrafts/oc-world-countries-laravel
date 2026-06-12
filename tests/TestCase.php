<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests;

use Oc\LaravelWorldCountries\LaravelWorldCountriesServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelWorldCountriesServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'WorldCountries' => \Oc\LaravelWorldCountries\Facades\WorldCountries::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('world-countries.cache_ttl', 86400);
    }
}
