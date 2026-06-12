<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Support;

use Illuminate\Support\Facades\Cache;
use Oc\LaravelWorldCountries\Support\WorldCountriesBridge;
use Oc\LaravelWorldCountries\Tests\TestCase;
use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\DTOs\Region;

final class WorldCountriesBridgeTest extends TestCase
{
    public function test_countries_collection_returns_country_dtos(): void
    {
        $bridge = $this->app->make(WorldCountriesBridge::class);

        $collection = $bridge->countriesCollection();

        $this->assertNotEmpty($collection);
        $this->assertInstanceOf(Country::class, $collection->first());
    }

    public function test_regions_collection_returns_region_dtos(): void
    {
        $bridge = $this->app->make(WorldCountriesBridge::class);

        $collection = $bridge->regionsCollection('PK');

        $this->assertNotEmpty($collection);
        $this->assertInstanceOf(Region::class, $collection->first());
    }

    public function test_global_helper_collect_countries(): void
    {
        $collection = collectCountries();

        $this->assertTrue($collection->pluck('name')->contains('Pakistan'));
    }

    public function test_global_helper_collect_regions(): void
    {
        $collection = collectRegions('PK');

        $this->assertTrue($collection->pluck('name')->contains('Punjab'));
    }

    public function test_countries_collection_uses_cache_when_enabled(): void
    {
        config(['world-countries.cache' => true]);

        Cache::shouldReceive('remember')
            ->once()
            ->with('world-countries.countries', 86400, \Closure::class)
            ->andReturnUsing(static fn ($key, $ttl, $callback) => $callback());

        $bridge = $this->app->make(WorldCountriesBridge::class);

        $collection = $bridge->countriesCollection();

        $this->assertNotEmpty($collection);
    }
}
