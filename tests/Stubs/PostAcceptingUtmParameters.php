<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Tests\Stubs;

use Illuminate\Http\Request;
use Suarez\UtmParameter\Middleware\UtmParameters;

class PostAcceptingUtmParameters extends UtmParameters
{
    protected function shouldAcceptUtmParameter(Request $request): bool
    {
        return $request->isMethod('GET') || $request->isMethod('POST');
    }
}
