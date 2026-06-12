<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Commands;

use Oc\LaravelWorldCountries\Tests\TestCase;

final class CountryCommandTest extends TestCase
{
    public function test_it_displays_country_details_for_alpha2(): void
    {
        $this->artisan('world-countries:country', ['code' => 'PK'])
            ->expectsOutputToContain('Pakistan')
            ->expectsOutputToContain('PK')
            ->expectsOutputToContain('PAK')
            ->expectsOutputToContain('586')
            ->assertExitCode(0);
    }

    public function test_it_displays_country_details_for_alpha3(): void
    {
        $this->artisan('world-countries:country', ['code' => 'PAK'])
            ->expectsOutputToContain('Pakistan')
            ->expectsOutputToContain('PK')
            ->assertExitCode(0);
    }

    public function test_it_fails_for_unknown_country(): void
    {
        $this->artisan('world-countries:country', ['code' => 'ZZ'])
            ->expectsOutputToContain('Country not found: ZZ')
            ->assertExitCode(1);
    }
}
