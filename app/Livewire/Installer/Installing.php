<?php

namespace App\Livewire\Installer;

use App\Helpers\Helper;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class Installing extends Component
{
    public bool $installing = true;
    public string $installing_status = '';

    public string $admin_email;
    public string $admin_username;
    public string $admin_password;
    public string $admin_name;

    /**
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    public function mount(): void
    {
        $admin_data = json_decode(file_get_contents(base_path('.tmp_admin_data')));

        $this->admin_email = $admin_data->admin_email;
        $this->admin_name = $admin_data->admin_name;
        $this->admin_username = $admin_data->admin_username;
        $this->admin_password = $admin_data->admin_password;

        $this->installing_status = 'Running database migration';
        $this->js('$wire.step_running_migration()');
    }

    public function step_running_migration(): void
    {
        $this->running_migration();
        $this->installing_status = 'Creating admin account';
        $this->js('$wire.step_create_admin()');
    }

    public function step_create_admin(): void
    {
        $this->create_admin_account();
        $this->installing_status = 'Finishing. Redirecting you to home page';
        $this->js('$wire.step_finishing()');
    }

    public function step_finishing(): void
    {
        $this->finish_and_redirect_to_homepage();
    }

    #[Layout('layouts.installer')]
    public function render()
    {
        return view('livewire.installer.installing');
    }

    protected function running_migration(): void
    {
        Artisan::call('migrate');
    }

    protected function create_admin_account(): void
    {
        $user = User::create([
            'name' => $this->admin_name,
            'username' => $this->admin_username,
            'email' => $this->admin_email,
            'password' => Hash::make($this->admin_password),
        ]);
        UserRole::create([
            'role_id' => 1,
            'user_id' => $user->id
        ]);
        unlink(base_path('.tmp_admin_data'));
    }

    protected function finish_and_redirect_to_homepage(): void
    {
        Helper::ModifyEnvFile('AINEST_RUN_INSTALLER', 'false');
        Helper::ModifyEnvFile('SESSION_DRIVER', 'database');

        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        try {
            Artisan::call('storage:link');
        } catch (\Exception $exception) {
            // Some provider might not enable the symlink, and we want to prevent it from crashing.
            // The documentation to solve this issue is included in documentation
        }

        $this->redirect('/');
    }
}
