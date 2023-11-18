<?php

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

try {
    if (\App\Actions\Installer::VerifyIfNeedToRunInstaller()) {
        \App\Actions\Installer::DefineRoutes();
    } else {
        \App\Actions\AiNest::DefineRoutes();
    }
} catch (Exception $e) {
    dd($e);
}
