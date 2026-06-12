<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests;

use Oc\WorldCountries\WorldCountries;

final class DependencyInjectionTest extends TestCase
{
    public function test_it_resolves_world_countries_via_constructor_injection(): void
    {
        $controller = $this->app->make(SampleController::class);

        $countries = $controller->index();

        $this->assertNotEmpty($countries);
        $this->assertContainsOnlyInstancesOf(\Oc\WorldCountries\DTOs\Country::class, $countries);
    }
}

final class SampleController
{
    public function __construct(
        private readonly WorldCountries $worldCountries,
    ) {
    }

    public function index(): array
    {
        return $this->worldCountries->countries();
    }
}
