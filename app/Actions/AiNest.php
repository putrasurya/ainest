<?php

namespace App\Actions;

use App\Attributes\ExtPage;
use App\Enums\RouteLevelEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\ExtensionReflection;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Controller;
use App\Http\Middleware\HasAdminRole;
use App\Http\Middleware\UserApiAccessHasCreatePermission;
use App\Http\Middleware\UserApiAccessHasDeletePermission;
use App\Http\Middleware\UserApiAccessHasReadPermission;
use App\Http\Middleware\UserApiAccessHasUpdatePermission;
use App\Http\Middleware\UserHasApiAccess;
use App\Http\Middleware\UserPageOwnership;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Extension;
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
use Livewire;
use Livewire\Component;

class AiNest
{
    public static function DefineRoutes(): void
    {
        app()->setLocale(WebConfig::String(WebConfigEnum::LangMain));

        $prefix = WebConfig::String(WebConfigEnum::AppPrefix);
        $landing_page_is_login_page = WebConfig::Boolean(WebConfigEnum::AppLandingPageIsLoginPage);
        $landing_page_custom_path = WebConfig::String(WebConfigEnum::AppLandingPageCustomFilePath);
        $all_extensions = ExtensionReflection::GetExtensionsClasses();
        $active_extensions = ExtensionReflection::GetActiveExtensionsClasses();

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
         * Routes setup for the extensions that is Public level
         */
        foreach ($active_extensions as $extension) {
            foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPage::class) as $page) {
                if ($page['attribute']->route_level !== RouteLevelEnum::Public) continue;
                if (is_subclass_of($page['class'], Component::class)) {
                    Route::get("$prefix/e/{$page['attribute']->route_path}", $page['class'])->name('e.' . $page['attribute']->route_name);
                    Livewire::component($page['livewire_class'], $page['class']);
                }
                if (is_subclass_of($page['class'], Controller::class)) {
                    Route::get("$prefix/e/{$page['attribute']->route_path}", $page['class'] . '@index')->name('e.' . $page['attribute']->route_name);
                }
            }
        }

        /**
         * Routes for the App
         */
        Route::middleware([
            'auth:sanctum',
            config('jetstream.auth_session'),
            'verified',
        ])->group(function () use ($prefix, $active_extensions, $all_extensions) {
            Route::get($prefix . '/my', Lists::class)->name('lists.my');
            Route::get($prefix . '/favorite', Lists::class)->name('lists.favorite');
            Route::get($prefix . '/explore', Lists::class)->name('lists.explore');
            Route::get($prefix . '/explore/tags/{tag}', Lists::class)->name('lists.explore.tags');
            Route::get($prefix . '/prompt/create', FormCreate::class)->name('prompt.create');
            Route::get($prefix . '/prompt/update/{id}', FormUpdate::class)->name('prompt.update');
            Route::get($prefix . '/prompt/{id}', PromptPage::class)->name('prompt.page');
            Route::get($prefix . '/prompt/{id}/discussion', PromptPage::class)->name('prompt.page.discussion');
            Route::get($prefix . '/prompt/{id}/history', PromptPage::class)->name('prompt.page.history');
            Route::get($prefix . '/prompt/{id}/history/{result_id}', PromptPage::class)->name('prompt.page.result');
            Route::get($prefix . '/u/{username}', Profile::class)->name('user.profile');
            Route::get($prefix . '/u/{username}/following', Profile::class)->name('user.profile.following');
            Route::get($prefix . '/u/{username}/follower', Profile::class)->name('user.profile.follower');
            Route::get($prefix . '/u/{username}/purchase', Profile::class)->name('user.profile.purchase')->middleware(UserPageOwnership::class);
            Route::get($prefix . '/workbook', Workbook::class)->name('workbook');
            Route::get($prefix . '/workbook/editor/{workbook_id}', Workbook::class)->name('workbook.editor');
            Route::get($prefix . '/gallery', Gallery::class)->name('gallery');
            Route::get($prefix . '/checkout/success/{invoice_id}', SuccessPage::class)->name('checkout.success');
            Route::get($prefix . '/checkout/cancel/{invoice_id}', CancelPage::class)->name('checkout.cancel');

            /**
             * Routes setup for the extensions that is User level
             */
            foreach ($active_extensions as $extension) {
                foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPage::class) as $page) {
                    if ($page['attribute']->route_level !== RouteLevelEnum::User) continue;
                    if (is_subclass_of($page['class'], Component::class)) {
                        Route::get("$prefix/e/{$page['attribute']->route_path}", $page['class'])->name('e.' . $page['attribute']->route_name);
                        Livewire::component($page['livewire_class'], $page['class']);
                    }
                    if (is_subclass_of($page['class'], Controller::class)) {
                        Route::get("$prefix/e/{$page['attribute']->route_path}", $page['class'] . '@index')->name('e.' . $page['attribute']->route_name);
                    }
                }
            }

            /**
             * Routes for admin role
             */
            Route::middleware(HasAdminRole::class)->group(function () use ($prefix, $active_extensions, $all_extensions) {
                Route::get($prefix . '/admin/dashboard', Dashboard::class)->name('admin.dashboard');
                Route::get($prefix . '/admin/users', Users::class)->name('admin.users');
                Route::get($prefix . '/admin/income', Income::class)->name('admin.income');
                Route::get($prefix . '/admin/pricing', Pricing::class)->name('admin.pricing');
                Route::get($prefix . '/admin/pricing/add', PricingForm::class)->name('admin.pricing.add');
                Route::get($prefix . '/admin/pricing/edit/{token_id}', PricingForm::class)->name('admin.pricing.edit');
                Route::get($prefix . '/admin/settings', Settings::class)->name('admin.settings');
                Route::get($prefix . '/admin/update', Update::class)->name('admin.update');
                Route::get($prefix . '/admin/extension', Extension::class)->name('admin.extension');

                /**
                 * Routes setup for the extensions setting
                 */
                foreach ($all_extensions as $extension) {
                    Route::get("$prefix/admin/extension/" . Helper::CCDC($extension) . "/setting", "Extensions\\$extension\\$extension" . '_Setting')->name("admin.extension." . Helper::CCDC($extension) . ".setting");
                    Livewire::component('extensions.' . Helper::CCDC($extension) . '.' . Helper::CCDC($extension) . '_-setting', "Extensions\\$extension\\$extension" . '_Setting');
                }

                /**
                 * Routes setup for the extensions that is Admin level
                 */
                foreach ($active_extensions as $extension) {
                    foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPage::class) as $page) {
                        if ($page['attribute']->route_level !== RouteLevelEnum::Admin) continue;
                        if (is_subclass_of($page['class'], Component::class)) {
                            Route::get("$prefix/admin/e/{$page['attribute']->route_path}", $page['class'])->name('e.' . $page['attribute']->route_name);
                            Livewire::component($page['livewire_class'], $page['class']);
                        }
                        if (is_subclass_of($page['class'], Controller::class)) {
                            Route::get("$prefix/e/{$page['attribute']->route_path}", $page['class'] . '@index')->name('e.' . $page['attribute']->route_name);
                        }
                    }
                }
            });
        });
    }

    public static function DefineApiRoutes(): void
    {
        Route::middleware([
            'auth:sanctum',
            UserHasApiAccess::class
        ])->group(function () {
            Route::get('/v1/list/my', 'App\Http\Controllers\api\AiList@my')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/list/favorite', 'App\Http\Controllers\api\AiList@favorite')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/list/explore', 'App\Http\Controllers\api\AiList@explore')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/list/explore/tag', 'App\Http\Controllers\api\AiList@tag')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/list/saved_tags', 'App\Http\Controllers\api\AiList@saved_tags')->middleware([UserApiAccessHasReadPermission::class]);
            Route::post('/v1/ai/use', 'App\Http\Controllers\api\Ai@use')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::get('/v1/ai/history', 'App\Http\Controllers\api\Ai@history')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/ai/result', 'App\Http\Controllers\api\Ai@result')->middleware([UserApiAccessHasReadPermission::class]);
            Route::patch('/v1/ai/result/flag_set', 'App\Http\Controllers\api\Ai@result_flag_set')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasUpdatePermission::class]);
            Route::patch('/v1/ai/result/flag_unset', 'App\Http\Controllers\api\Ai@result_flag_unset')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasUpdatePermission::class]);
            Route::post('/v1/ai/result/save_to_workbook', 'App\Http\Controllers\api\Ai@result_save_to_workbook')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::post('/v1/ai/result/save_to_gallery', 'App\Http\Controllers\api\Ai@result_save_to_gallery')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::get('/v1/ai/discussion', 'App\Http\Controllers\api\Ai@discussion')->middleware([UserApiAccessHasReadPermission::class]);
            Route::post('/v1/ai/discussion/like_set', 'App\Http\Controllers\api\Ai@discussion_like_set')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::post('/v1/ai/discussion/like_unset', 'App\Http\Controllers\api\Ai@discussion_like_unset')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::post('/v1/ai/discussion/reply', 'App\Http\Controllers\api\Ai@discussion_reply')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasCreatePermission::class]);
            Route::get('/v1/workbook', 'App\Http\Controllers\api\Workbook@workbook')->middleware([UserApiAccessHasReadPermission::class]);
            Route::post('/v1/workbook/update', 'App\Http\Controllers\api\Workbook@workbook_update')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasUpdatePermission::class]);
            Route::delete('/v1/workbook/delete', 'App\Http\Controllers\api\Workbook@workbook_delete')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasDeletePermission::class]);
            Route::patch('/v1/workbook/bookmark_set', 'App\Http\Controllers\api\Workbook@workbook_bookmark_set')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasUpdatePermission::class]);
            Route::patch('/v1/workbook/bookmark_unset', 'App\Http\Controllers\api\Workbook@workbook_bookmark_unset')->middleware([UserApiAccessHasReadPermission::class, UserApiAccessHasUpdatePermission::class]);
            Route::get('/v1/gallery', 'App\Http\Controllers\api\Other@gallery')->middleware([UserApiAccessHasReadPermission::class]);
            Route::get('/v1/token', 'App\Http\Controllers\api\Other@token')->middleware([UserApiAccessHasReadPermission::class]);
        });
    }
}
