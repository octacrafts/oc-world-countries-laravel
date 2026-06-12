<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Commands;

use Oc\LaravelWorldCountries\Tests\TestCase;
use Oc\WorldCountries\WorldCountries;

final class InfoCommandTest extends TestCase
{
    public function test_it_displays_package_info(): void
    {
        $worldCountries = $this->app->make(WorldCountries::class);
        $countriesCount = count($worldCountries->countries());

        $regionsCount = 0;

        foreach ($worldCountries->countries() as $country) {
            $regionsCount += count($worldCountries->regions($country->alpha2));
        }

        $this->artisan('world-countries:info')
            ->expectsOutputToContain('Countries Loaded: '.$countriesCount)
            ->expectsOutputToContain('Regions Loaded: '.$regionsCount)
            ->expectsOutputToContain('Package Version:')
            ->assertExitCode(0);
    }
}
