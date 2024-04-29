<?php

namespace App\Providers;

use App\Attributes\ExtComponent;
use App\Helpers\ExtensionReflection;
use App\Models\PromptDiscussion;
use App\Models\Webconfigs;
use App\Observers\PromptDiscussionObserver;
use App\Observers\WebConfigObserver;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Livewire;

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
        Webconfigs::observe(WebConfigObserver::class);

        Router::macro('isWith', function ($name, $parameters) {
            return url()->current() === route($name, $parameters);
        });

        $this->loadViewsFrom(base_path('extensions'), 'blade_extension');
        $this->loadExtensionComponents();
    }

    private function loadExtensionComponents()
    {
        foreach (ExtensionReflection::GetActiveExtensionsClasses() as $extension) {
            foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtComponent::class, true) as $class) {
                Livewire::component($class['livewire_class'], $class['class']);
            }
        }
    }
}
