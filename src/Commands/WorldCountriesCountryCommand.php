<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Commands;

use Illuminate\Console\Command;
use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\WorldCountries;

class WorldCountriesCountryCommand extends Command
{
    protected $signature = 'world-countries:country {code : The ISO 3166-1 alpha-2 or alpha-3 country code}';

    protected $description = 'Display details for a country';

    public function handle(WorldCountries $worldCountries): int
    {
        $code = (string) $this->argument('code');

        $country = strlen($code) === 3
            ? $worldCountries->countryByAlpha3($code)
            : $worldCountries->country($code);

        if (! $country instanceof Country) {
            $this->components->error('Country not found: '.$code);

            return self::FAILURE;
        }

        $this->line($country->name);
        $this->line($country->alpha2);
        $this->line($country->alpha3);
        $this->line($country->numeric);

        return self::SUCCESS;
    }
}
