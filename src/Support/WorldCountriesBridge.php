<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Oc\WorldCountries\WorldCountries;

final class WorldCountriesBridge
{
    public function __construct(
        private readonly WorldCountries $worldCountries,
    ) {
    }

    public function countriesCollection(): Collection
    {
        if (! config('world-countries.cache')) {
            return collect($this->worldCountries->countries());
        }

        return Cache::remember(
            'world-countries.countries',
            (int) config('world-countries.cache_ttl', 86400),
            fn () => collect($this->worldCountries->countries()),
        );
    }

    public function regionsCollection(string $country): Collection
    {
        $normalizedCountry = strtoupper($country);

        if (! config('world-countries.cache')) {
            return collect($this->worldCountries->regions($normalizedCountry));
        }

        return Cache::remember(
            'world-countries.regions.'.$normalizedCountry,
            (int) config('world-countries.cache_ttl', 86400),
            fn () => collect($this->worldCountries->regions($normalizedCountry)),
        );
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->worldCountries->{$name}(...$arguments);
    }
}
