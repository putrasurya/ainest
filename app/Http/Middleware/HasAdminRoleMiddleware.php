<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasAdminRoleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (false === Auth::user()->is_admin()) {
            return redirect(route('lists.explore'));
        }

        return $next($request);
    }
}
