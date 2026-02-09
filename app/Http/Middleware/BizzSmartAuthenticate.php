<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BizzSmartAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! $request->session()->has('bizzsmart_token')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
