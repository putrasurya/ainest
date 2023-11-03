<?php

namespace App\Providers;

use App\Models\PromptDiscussion;
use App\Observers\PromptDiscussionObserver;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PromptDiscussion::observe(PromptDiscussionObserver::class);

        Router::macro('isWith', function ($name, $parameters) {
            return url()->current() === route($name, $parameters);
        });
    }
}
