<?php

declare(strict_types=1);

namespace Suarez\UtmParameter\Middleware;

use Closure;
use Illuminate\Http\Request;
use Suarez\UtmParameter\Facades\UtmParameter;

class UtmParameters
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): mixed  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($this->shouldAcceptUtmParameter($request)) {
            UtmParameter::boot($request);
        }

        return $next($request);
    }

    /**
     * Determine whether the given request should accept UTM parameters.
     */
    protected function shouldAcceptUtmParameter(Request $request): bool
    {
        return $request->isMethod('GET');
    }
}
