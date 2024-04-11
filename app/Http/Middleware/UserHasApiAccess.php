<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Jetstream\Jetstream;

class UserHasApiAccess 
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Jetstream::hasApiFeatures() && Helper::HasApiAccess()) {
            return $next($request);
        }

        return response()->json(['message' => 'Api feature is not available'], 404);
    }
}
