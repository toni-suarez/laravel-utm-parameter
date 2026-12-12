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

    protected function renderBlade(string $template): string
    {
        $compiled = Blade::compileString($template);

        ob_start();
        eval('?>'.$compiled);

        return trim((string) ob_get_clean());
    }

    public function test_has_utm_directive(): void
    {
        $matched = $this->renderBlade("@hasUtm('source') yes @else no @endhasUtm");
        $matchedValue = $this->renderBlade("@hasUtm('source', 'newsletter') yes @else no @endhasUtm");
        $mismatched = $this->renderBlade("@hasUtm('source', 'google') yes @else no @endhasUtm");

        $this->assertSame('yes', $matched);
        $this->assertSame('yes', $matchedValue);
        $this->assertSame('no', $mismatched);
    }

    public function test_has_not_utm_directive(): void
    {
        $missingKey = $this->renderBlade("@hasNotUtm('term') yes @else no @endhasNotUtm");
        $differentValue = $this->renderBlade("@hasNotUtm('source', 'google') yes @else no @endhasNotUtm");
        $matchingValue = $this->renderBlade("@hasNotUtm('source', 'newsletter') yes @else no @endhasNotUtm");

        $this->assertSame('yes', $missingKey);
        $this->assertSame('yes', $differentValue);
        $this->assertSame('no', $matchingValue);
    }

    public function test_contains_utm_directive(): void
    {
        $matched = $this->renderBlade("@containsUtm('campaign', 'weekly') yes @else no @endcontainsUtm");
        $mismatched = $this->renderBlade("@containsUtm('campaign', 'black-friday') yes @else no @endcontainsUtm");

        $this->assertSame('yes', $matched);
        $this->assertSame('no', $mismatched);
    }

    public function test_contains_not_utm_directive(): void
    {
        $mismatched = $this->renderBlade("@containsNotUtm('campaign', 'black-friday') yes @else no @endcontainsNotUtm");
        $matched = $this->renderBlade("@containsNotUtm('campaign', 'weekly') yes @else no @endcontainsNotUtm");

        $this->assertSame('yes', $mismatched);
        $this->assertSame('no', $matched);
    }
}
