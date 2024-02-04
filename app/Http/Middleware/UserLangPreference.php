<?php

namespace App\Http\Middleware;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLangPreference
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && WebConfig::Boolean(WebConfigEnum::LangUserHasPreference)) {
            app()->setLocale(auth()->user()->state->language);
        }

        return $next($request);
    }
}
