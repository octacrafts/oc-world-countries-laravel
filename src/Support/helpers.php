<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Oc\LaravelWorldCountries\Support\WorldCountriesBridge;

if (! function_exists('collectCountries')) {
    function collectCountries(): Collection
    {
        return app(WorldCountriesBridge::class)->countriesCollection();
    }
}

if (! function_exists('collectRegions')) {
    function collectRegions(string $country): Collection
    {
        return app(WorldCountriesBridge::class)->regionsCollection($country);
    }
}
