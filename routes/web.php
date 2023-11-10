<?php

use App\Http\Middleware\HasAdminRole;
use App\Http\Middleware\UserPageOwnership;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Income;
use App\Livewire\Admin\Pricing;
use App\Livewire\Admin\PricingForm;
use App\Livewire\Admin\Settings;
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
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('frontpage.welcome');
})->name('root');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/my', Lists::class)->name('lists.my');
    Route::get('/favorite', Lists::class)->name('lists.favorite');
    Route::get('/explore', Lists::class)->name('lists.explore');
    Route::get('/explore/tags/{tag}', Lists::class)->name('lists.explore.tags');

    Route::get('/prompt/create', FormCreate::class)->name('prompt.create');
    Route::get('/prompt/update/{id}', FormUpdate::class)->name('prompt.update');
    Route::get('/prompt/{id}', PromptPage::class)->name('prompt.page');
    Route::get('/prompt/{id}/discussion', PromptPage::class)->name('prompt.page.discussion');
    Route::get('/prompt/{id}/history', PromptPage::class)->name('prompt.page.history');
    Route::get('/prompt/{id}/history/{result_id}', PromptPage::class)->name('prompt.page.result');

    Route::get('/u/{username}', Profile::class)->name('user.profile');
    Route::get('/u/{username}/following', Profile::class)->name('user.profile.following');
    Route::get('/u/{username}/follower', Profile::class)->name('user.profile.follower');
    Route::get('/u/{username}/purchase', Profile::class)->name('user.profile.purchase')->middleware(UserPageOwnership::class);

    Route::get('/workbook', Workbook::class)->name('workbook');
    Route::get('/workbook/editor/{workbook_id}', Workbook::class)->name('workbook.editor');

    Route::get('/gallery', Gallery::class)->name('gallery');

    Route::get('/checkout/success/{invoice_id}', SuccessPage::class)->name('checkout.success');
    Route::get('/checkout/cancel/{invoice_id}', CancelPage::class)->name('checkout.cancel');

    /**
     * Routes for admin role
     */
    Route::middleware(HasAdminRole::class)->group(function () {
        Route::get('/admin/dashboard', Dashboard::class)->name('admin.dashboard');
        Route::get('/admin/users', Users::class)->name('admin.users');
        Route::get('/admin/income', Income::class)->name('admin.income');
        Route::get('/admin/pricing', Pricing::class)->name('admin.pricing');
        Route::get('/admin/pricing/add', PricingForm::class)->name('admin.pricing.add');
        Route::get('/admin/pricing/edit/{plan_id}', PricingForm::class)->name('admin.pricing.edit');
        Route::get('/admin/settings', Settings::class)->name('admin.settings');
    });
});
