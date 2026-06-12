<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Validation;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Oc\WorldCountries\WorldCountries;

final class RegionCodeRule implements ValidationRule
{
    public function __construct(
        private readonly ?string $countryCode,
        private readonly ?WorldCountries $worldCountries = null,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->countryCode === null || $this->countryCode === '') {
            $fail('A country code is required to validate the region code.');

            return;
        }

        $worldCountries = $this->worldCountries ?? app(WorldCountries::class);

        if (! is_scalar($value) || ! $worldCountries->hasRegion($this->countryCode, (string) $value)) {
            $fail('The selected region code is invalid for the given country.');
        }
    }
}
