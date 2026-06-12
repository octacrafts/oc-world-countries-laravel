<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Validation;

use Illuminate\Support\Facades\Validator;
use Oc\LaravelWorldCountries\Tests\TestCase;
use Oc\LaravelWorldCountries\Validation\CountryCodeRule;

final class CountryCodeRuleTest extends TestCase
{
    public function test_it_passes_for_valid_country_code(): void
    {
        $validator = Validator::make(
            ['country' => 'PK'],
            ['country' => ['required', new CountryCodeRule()]],
        );

        $this->assertTrue($validator->passes());
    }

    public function test_it_fails_for_invalid_country_code(): void
    {
        $validator = Validator::make(
            ['country' => 'ZZ'],
            ['country' => ['required', new CountryCodeRule()]],
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'The selected country code is invalid.',
            $validator->errors()->first('country'),
        );
    }
}
