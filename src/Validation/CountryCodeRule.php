<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Validation;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Oc\WorldCountries\WorldCountries;

final class CountryCodeRule implements ValidationRule
{
    public function __construct(
        private readonly ?WorldCountries $worldCountries = null,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $worldCountries = $this->worldCountries ?? app(WorldCountries::class);

        if (! is_scalar($value) || ! $worldCountries->hasCountry((string) $value)) {
            $fail('The selected country code is invalid.');
        }
    }
}
