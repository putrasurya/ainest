<?php

namespace App\Actions;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\HasAdminRole;
use App\Http\Middleware\UserPageOwnership;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Income;
use App\Livewire\Admin\Pricing;
use App\Livewire\Admin\PricingForm;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Update;
use App\Livewire\Admin\Users;
use App\Livewire\Checkout\CancelPage;
use App\Livewire\Checkout\SuccessPage;
use App\Livewire\Gallery\Gallery;
use App\Livewire\Lists;
use App\Livewire\Prompt\FormCreate;
use App\Livewire\Prompt\FormUpdate;
use App\Livewire\Prompt\PromptPage;
use App\Livewire\User\Profile;
use App\Livewire\Workbook\Workbook;
use Illuminate\Support\Facades\Route;

class AiNest
{
    public static function DefineRoutes(): void
    {
        app()->setLocale(WebConfig::String(WebConfigEnum::LangMain));

        $prefix = WebConfig::String(WebConfigEnum::AppPrefix);
        $landing_page_is_login_page = WebConfig::Boolean(WebConfigEnum::AppLandingPageIsLoginPage);
        $landing_page_custom_path = WebConfig::String(WebConfigEnum::AppLandingPageCustomFilePath);

        if ($prefix !== '') $prefix = "/$prefix";

        Route::get($prefix . '/', function () use ($prefix, $landing_page_is_login_page, $landing_page_custom_path) {
            if ($landing_page_is_login_page) return redirect("$prefix/login");
            return view($landing_page_custom_path);
        })->name('root');

        /**
         * Routes for Social Media login
         */
        Route::get('/login/{provider}', [LoginController::class, 'redirectToProvider'])->name('social.login');
        Route::get('/login/{provider}/callback', [LoginController::class, 'handleProviderCallback'])->name('social.callback');

        /**
         * Routes for the App
         */
        Route::middleware([
            'auth:sanctum',
            config('jetstream.auth_session'),
            'verified',
        ])->group(function () use ($prefix) {
            Route::get($prefix.'/my', Lists::class)->name('lists.my');
            Route::get($prefix.'/favorite', Lists::class)->name('lists.favorite');
            Route::get($prefix.'/explore', Lists::class)->name('lists.explore');
            Route::get($prefix.'/explore/tags/{tag}', Lists::class)->name('lists.explore.tags');
            Route::get($prefix.'/prompt/create', FormCreate::class)->name('prompt.create');
            Route::get($prefix.'/prompt/update/{id}', FormUpdate::class)->name('prompt.update');
            Route::get($prefix.'/prompt/{id}', PromptPage::class)->name('prompt.page');
            Route::get($prefix.'/prompt/{id}/discussion', PromptPage::class)->name('prompt.page.discussion');
            Route::get($prefix.'/prompt/{id}/history', PromptPage::class)->name('prompt.page.history');
            Route::get($prefix.'/prompt/{id}/history/{result_id}', PromptPage::class)->name('prompt.page.result');
            Route::get($prefix.'/u/{username}', Profile::class)->name('user.profile');
            Route::get($prefix.'/u/{username}/following', Profile::class)->name('user.profile.following');
            Route::get($prefix.'/u/{username}/follower', Profile::class)->name('user.profile.follower');
            Route::get($prefix.'/u/{username}/purchase', Profile::class)->name('user.profile.purchase')->middleware(UserPageOwnership::class);
            Route::get($prefix.'/workbook', Workbook::class)->name('workbook');
            Route::get($prefix.'/workbook/editor/{workbook_id}', Workbook::class)->name('workbook.editor');
            Route::get($prefix.'/gallery', Gallery::class)->name('gallery');
            Route::get($prefix.'/checkout/success/{invoice_id}', SuccessPage::class)->name('checkout.success');
            Route::get($prefix.'/checkout/cancel/{invoice_id}', CancelPage::class)->name('checkout.cancel');

            /**
             * Routes for admin role
             */
            Route::middleware(HasAdminRole::class)->group(function () use ($prefix) {
                Route::get($prefix.'/admin/dashboard', Dashboard::class)->name('admin.dashboard');
                Route::get($prefix.'/admin/users', Users::class)->name('admin.users');
                Route::get($prefix.'/admin/income', Income::class)->name('admin.income');
                Route::get($prefix.'/admin/pricing', Pricing::class)->name('admin.pricing');
                Route::get($prefix.'/admin/pricing/add', PricingForm::class)->name('admin.pricing.add');
                Route::get($prefix.'/admin/pricing/edit/{token_id}', PricingForm::class)->name('admin.pricing.edit');
                Route::get($prefix.'/admin/settings', Settings::class)->name('admin.settings');
                Route::get($prefix.'/admin/update', Update::class)->name('admin.update');
            });
        });
    }
}
