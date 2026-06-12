<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Facades;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;
use Oc\LaravelWorldCountries\Support\WorldCountriesBridge;
use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\DTOs\Region;

/**
 * @method static list<Country> countries()
 * @method static ?Country country(string $alpha2)
 * @method static ?Country countryByAlpha3(string $alpha3)
 * @method static bool hasCountry(string $code)
 * @method static list<Region> regions(string $countryCode)
 * @method static ?Region region(string $countryCode, string $regionCode)
 * @method static bool hasRegion(string $countryCode, string $regionCode)
 * @method static list<Country> searchCountries(string $query)
 * @method static list<Region> searchRegions(string $countryCode, string $query)
 * @method static array<string, string> countryOptions()
 * @method static array<string, string> regionOptions(string $countryCode)
 * @method static Collection countriesCollection()
 * @method static Collection regionsCollection(string $country)
 *
 * @see WorldCountriesBridge
 */
class WorldCountries extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WorldCountriesBridge::class;
    }
}
