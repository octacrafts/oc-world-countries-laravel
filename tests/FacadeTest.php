<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests;

use Oc\LaravelWorldCountries\Facades\WorldCountries;

final class FacadeTest extends TestCase
{
    public function test_facade_delegates_to_core_package(): void
    {
        $country = WorldCountries::country('PK');

        $this->assertNotNull($country);
        $this->assertSame('Pakistan', $country->name);
        $this->assertSame('PAK', $country->alpha3);
    }

    public function test_facade_returns_regions(): void
    {
        $regions = WorldCountries::regions('PK');

        $this->assertNotEmpty($regions);
    }

    public function test_facade_countries_collection_plucks_names(): void
    {
        $names = WorldCountries::countriesCollection()->pluck('name');

        $this->assertTrue($names->contains('Pakistan'));
    }

    public function test_facade_regions_collection_plucks_names(): void
    {
        $names = WorldCountries::regionsCollection('PK')->pluck('name');

        $this->assertTrue($names->contains('Punjab'));
    }
}
