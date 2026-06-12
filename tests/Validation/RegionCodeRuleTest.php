<?php

declare(strict_types=1);

namespace Oc\LaravelWorldCountries\Tests\Validation;

use Illuminate\Support\Facades\Validator;
use Oc\LaravelWorldCountries\Tests\TestCase;
use Oc\LaravelWorldCountries\Validation\RegionCodeRule;

final class RegionCodeRuleTest extends TestCase
{
    public function test_it_passes_for_valid_region_code(): void
    {
        $validator = Validator::make(
            ['region' => 'PB'],
            ['region' => ['required', new RegionCodeRule('PK')]],
        );

        $this->assertTrue($validator->passes());
    }

    public function test_it_fails_for_invalid_region_code(): void
    {
        $validator = Validator::make(
            ['region' => 'XX'],
            ['region' => ['required', new RegionCodeRule('PK')]],
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'The selected region code is invalid for the given country.',
            $validator->errors()->first('region'),
        );
    }

    public function test_it_fails_when_country_code_is_missing(): void
    {
        $validator = Validator::make(
            ['region' => 'PB'],
            ['region' => ['required', new RegionCodeRule(null)]],
        );

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'A country code is required to validate the region code.',
            $validator->errors()->first('region'),
        );
    }
}
