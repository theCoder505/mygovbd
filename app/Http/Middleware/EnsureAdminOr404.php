<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminOr404
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check() || (int) auth()->user()->role !== 1) {
            abort(404);
        }

        return $next($request);
    }
}
