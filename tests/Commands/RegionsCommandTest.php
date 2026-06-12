<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Commands;

use Oc\LaravelWorldCountries\Tests\TestCase;

final class RegionsCommandTest extends TestCase
{
    public function test_it_displays_regions_for_country(): void
    {
        $this->artisan('world-countries:regions', ['country' => 'PK'])
            ->expectsOutputToContain('Punjab')
            ->expectsOutputToContain('Province')
            ->assertExitCode(0);
    }

    public function test_it_fails_for_unknown_country(): void
    {
        $this->artisan('world-countries:regions', ['country' => 'ZZ'])
            ->expectsOutputToContain('Country not found: ZZ')
            ->assertExitCode(1);
    }
}
