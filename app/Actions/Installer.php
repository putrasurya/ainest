<?php

namespace App\Actions;

use App\Livewire\Installer\Installing;
use App\Livewire\Installer\Setup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

class Installer
{
    /**
     * @throws \Exception
     */
    public static function VerifyIfNeedToRunInstaller(): bool
    {
        if (!file_exists(base_path('.env'))) {
            if (!file_exists(base_path('.env.example'))) {
                throw new \Exception('.env.example file not found');
            }
            copy(base_path('.env.example'), base_path('.env'));
            Artisan::call('key:generate');
            return true;
        }

        $env = file_get_contents(base_path('.env'));
        return str_contains($env, 'AINEST_RUN_INSTALLER=true');
    }

    public static function DefineRoutes(): void
    {
        Route::get('/', fn () => redirect('/install/setup'));
        Route::get('/install/setup', Setup::class);
        Route::get('/install/installing', Installing::class);
    }
}
