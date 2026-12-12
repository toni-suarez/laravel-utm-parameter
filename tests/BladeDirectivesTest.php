<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Orchestra\Testbench\TestCase;
use Suarez\UtmParameter\Facades\UtmParameter;
use Suarez\UtmParameter\Providers\UtmParameterServiceProvider;

class BladeDirectivesTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [UtmParameterServiceProvider::class];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $request = Request::create('/test', 'GET', [
            'utm_source' => 'newsletter',
            'utm_campaign' => 'weekly-digest',
        ]);

        UtmParameter::boot($request);
    }

    protected function tearDown(): void
    {
        UtmParameter::clear();

        parent::tearDown();
    }

    public function test_has_utm_directive(): void
    {
        $matched = Blade::render("@hasUtm('source') yes @else no @endhasUtm");
        $matchedValue = Blade::render("@hasUtm('source', 'newsletter') yes @else no @endhasUtm");
        $mismatched = Blade::render("@hasUtm('source', 'google') yes @else no @endhasUtm");

        $this->assertSame('yes', trim($matched));
        $this->assertSame('yes', trim($matchedValue));
        $this->assertSame('no', trim($mismatched));
    }

    public function test_has_not_utm_directive(): void
    {
        $missingKey = Blade::render("@hasNotUtm('term') yes @else no @endhasNotUtm");
        $differentValue = Blade::render("@hasNotUtm('source', 'google') yes @else no @endhasNotUtm");
        $matchingValue = Blade::render("@hasNotUtm('source', 'newsletter') yes @else no @endhasNotUtm");

        $this->assertSame('yes', trim($missingKey));
        $this->assertSame('yes', trim($differentValue));
        $this->assertSame('no', trim($matchingValue));
    }

    public function test_contains_utm_directive(): void
    {
        $matched = Blade::render("@containsUtm('campaign', 'weekly') yes @else no @endcontainsUtm");
        $mismatched = Blade::render("@containsUtm('campaign', 'black-friday') yes @else no @endcontainsUtm");

        $this->assertSame('yes', trim($matched));
        $this->assertSame('no', trim($mismatched));
    }

    public function test_contains_not_utm_directive(): void
    {
        $mismatched = Blade::render("@containsNotUtm('campaign', 'black-friday') yes @else no @endcontainsNotUtm");
        $matched = Blade::render("@containsNotUtm('campaign', 'weekly') yes @else no @endcontainsNotUtm");

        $this->assertSame('yes', trim($mismatched));
        $this->assertSame('no', trim($matched));
    }
}
