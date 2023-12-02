<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Prompt;
use App\Models\PromptResult;
use App\Models\TokenInvoice;
use App\Models\TokenPricing;
use App\Models\UserToken;
use App\Models\UserTokenLog;
use App\Models\Workbook;
use App\Policies\AiUsageLimitPolicy;
use App\Policies\PromptHistoryPolicy;
use App\Policies\PromptPolicy;
use App\Policies\WorkbookPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
        Prompt::class => PromptPolicy::class,
        PromptResult::class => PromptHistoryPolicy::class,
        Workbook::class => WorkbookPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('use-prompt', [AiUsageLimitPolicy::class, 'UserHasToken']);
    }
}
