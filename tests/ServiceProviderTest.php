<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests;

use Oc\LaravelWorldCountries\Support\WorldCountriesBridge;
use Oc\WorldCountries\WorldCountries;

final class ServiceProviderTest extends TestCase
{
    public function test_it_registers_world_countries_as_singleton(): void
    {
        $first = $this->app->make(WorldCountries::class);
        $second = $this->app->make(WorldCountries::class);

        $this->assertInstanceOf(WorldCountries::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_it_registers_bridge_as_singleton(): void
    {
        $first = $this->app->make(WorldCountriesBridge::class);
        $second = $this->app->make(WorldCountriesBridge::class);

        $this->assertInstanceOf(WorldCountriesBridge::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_bridge_delegates_to_registered_world_countries_instance(): void
    {
        $worldCountries = $this->app->make(WorldCountries::class);
        $bridge = $this->app->make(WorldCountriesBridge::class);

        $this->assertEquals(
            $worldCountries->country('PK'),
            $bridge->country('PK'),
        );
        $this->assertSame('Pakistan', $bridge->country('PK')?->name);
    }

    public function test_it_merges_configuration(): void
    {
        $this->assertFalse(config('world-countries.cache'));
        $this->assertSame(86400, config('world-countries.cache_ttl'));
    }
}
