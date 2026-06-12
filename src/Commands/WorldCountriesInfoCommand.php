<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Commands;

use Composer\InstalledVersions;
use Illuminate\Console\Command;
use Oc\WorldCountries\WorldCountries;

class WorldCountriesInfoCommand extends Command
{
    protected $signature = 'world-countries:info';

    protected $description = 'Display world countries package information';

    public function handle(WorldCountries $worldCountries): int
    {
        $countriesCount = count($worldCountries->countries());

        $regionsCount = 0;

        foreach ($worldCountries->countries() as $country) {
            $regionsCount += count($worldCountries->regions($country->alpha2));
        }

        $version = InstalledVersions::getPrettyVersion('oc/world-countries') ?? 'unknown';

        $this->components->info('Countries Loaded: '.$countriesCount);
        $this->components->info('Regions Loaded: '.$regionsCount);
        $this->components->info('Package Version: '.$version);

        return self::SUCCESS;
    }
}
