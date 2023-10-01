<?php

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
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/collections', \App\Livewire\User\Collections::class)->name('app.collections');

    Route::get('/prompt/create', \App\Livewire\Prompt\FormCreate::class)->name('prompt.create');
    Route::get('/prompt/update/{id}', \App\Livewire\Prompt\FormUpdate::class)->name('prompt.update');
    Route::get('/prompt/{id}', \App\Livewire\Prompt\PromptPage::class)->name('prompt.page');
    Route::get('/prompt/{id}/discussion', \App\Livewire\Prompt\PromptPage::class)->name('prompt.page.discussion');
    Route::get('/prompt/{id}/history', \App\Livewire\Prompt\PromptPage::class)->name('prompt.page.history');
    Route::get('/prompt/{id}/history/{result_id}', \App\Livewire\Prompt\PromptPage::class)->name('prompt.page.result');

    Route::get('/u/{username}', \App\Livewire\User\Profile::class)->name('user.profile');
    Route::get('/u/{username}/following', \App\Livewire\User\Profile::class)->name('user.profile.following');
    Route::get('/u/{username}/follower', \App\Livewire\User\Profile::class)->name('user.profile.follower');

    Route::get('/workbook', \App\Livewire\Workbook\Workbook::class)->name('workbook');
    Route::get('/workbook/{page}', \App\Livewire\Workbook\Workbook::class)->name('workbook.pagination');
    Route::get('/workbook/editor/{workbook_id}', \App\Livewire\Workbook\Workbook::class)->name('workbook.editor');
});
