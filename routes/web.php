<?php

use App\Livewire\Checkout\CancelPage;
use App\Livewire\Checkout\SuccessPage;
use App\Livewire\Lists;
use App\Livewire\Prompt\FormCreate;
use App\Livewire\Prompt\FormUpdate;
use App\Livewire\Prompt\PromptPage;
use App\Livewire\User\Profile;
use App\Livewire\Workbook\Workbook;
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
    return view('welcome');
})->name('root');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('lists.explore');
    });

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
    Route::get('/u/{username}/purchase', Profile::class)->name('user.profile.purchase');

    Route::get('/workbook', Workbook::class)->name('workbook');
    Route::get('/workbook/editor/{workbook_id}', Workbook::class)->name('workbook.editor');

    Route::get('/checkout/success/{invoice_id}', SuccessPage::class)->name('checkout.success');
    Route::get('/checkout/cancel/{invoice_id}', CancelPage::class)->name('checkout.cancel');

    /**
     * Routes for admin role
     */
    Route::middleware('role.admin')->group(function () {
        Route::get('/admin/dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
        Route::get('/admin/users', \App\Livewire\Admin\Users::class)->name('admin.users');
        Route::get('/admin/monetization', \App\Livewire\Admin\Monetization::class)->name('admin.monetization');
        Route::get('/admin/settings', \App\Livewire\Admin\Settings::class)->name('admin.settings');
    });
});
