<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Commands;

use Illuminate\Console\Command;
use Oc\WorldCountries\WorldCountries;

class WorldCountriesRegionsCommand extends Command
{
    protected $signature = 'world-countries:regions {country : The ISO 3166-1 alpha-2 or alpha-3 country code}';

    protected $description = 'Display all regions for a country';

    public function handle(WorldCountries $worldCountries): int
    {
        $countryCode = (string) $this->argument('country');

        if (! $worldCountries->hasCountry($countryCode)) {
            $this->components->error('Country not found: '.$countryCode);

            return self::FAILURE;
        }

        $regions = $worldCountries->regions($countryCode);

        if ($regions === []) {
            $this->components->warn('No regions found for country: '.$countryCode);

            return self::SUCCESS;
        }

        $rows = array_map(
            static fn ($region) => [$region->code, $region->name, $region->type],
            $regions,
        );

        $this->table(['Code', 'Name', 'Type'], $rows);

        return self::SUCCESS;
    }
}
