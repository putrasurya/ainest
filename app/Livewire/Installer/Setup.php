<?php

namespace App\Livewire\Installer;

use App\Actions\Fortify\PasswordValidationRules;
use App\Helpers\Helper;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Setup extends Component
{
    use PasswordValidationRules;

    public int $index = 0;
    public array $steps = [
        0 => 'PHP Modules', 
        1 => 'Database',
        2 => 'Admin Account',
        3 => 'OpenAI & Model',
        4 => 'SMTP Email Sender',
        5 => 'Others'
    ];
    public bool $installing = false;
    public string $installing_status = '';

    public string $box_text = '';
    public bool $box_error = false;
    public bool $box_show = false;

    public string $db_host = '127.0.0.1';
    public string $db_port = '3306';
    public string $db_schema = '';
    public string $db_username = '';
    public string $db_password = '';

    public string $admin_email = '';
    public string $admin_username = '';
    public string $admin_name = '';
    public string $password = '';
    public string $password_confirmation = '';

    public string $openai_api_token = '';
    public string $openai_organization = '';
    public string $openai_timeout = '60';
    public string $gpt_text_model = 'gpt-4';
    public string $gpt_chat_model = 'gpt-4';
    public string $gpt_image_model = 'dall-e-2';
    public string $token_image_256x256 = '7000';
    public string $token_image_512x512 = '12000';
    public string $token_image_1024x1024 = '17000';

    public string $app_name = 'AI Nest';
    public string $app_url = '';
    public string $main_color = 'slate';
    public string $accent_color = 'cyan';
    public string $currency_code = 'USD';
    public string $currency_symbol = '$';
    public string $thousands_separator = ',';
    public string $decimal_separator = '.';
    public string $new_user_initial_token = '10000';

    public string $smtp_host = 'mydomain.com';
    public string $smtp_port = '465';
    public string $smtp_username = 'no-reply@mydomain.com';
    public string $smtp_password = '';

    public array $mod_required = [
        'fileinfo',
        'gd',
        'mbstring',
        'openssl',
        'pdo',
        'tokenizer',
        'xml',
        'json',
        'ctype',
        'zip',
        'curl',
        'intl'
    ];
    public array $mod_availabilities = [];
    public bool $mod_required_pass = true;


    public function mount(): void
    {
        $this->check_required_mods();
    }

    public function validate_and_test_connection(): void
    {
        $validate = $this->validate([
            'db_host' => 'required',
            'db_port' => 'required|numeric',
            'db_schema' => 'required',
            'db_username' => 'required',
        ]);
        if (!$validate) return;

        try {
            $this->box_text = Helper::TestDBConnection($this->db_host, $this->db_port, $this->db_schema, $this->db_username, $this->db_password);
            $this->box_error = false;
        } catch (\Exception $exception) {
            $this->box_error = true;
            $this->box_text = $exception->getMessage();
        } finally {
            $this->box_show = true;
        }
    }

    public function check_required_mods(): void 
    {
        $results = Helper::AreModulesAvailable($this->mod_required);

        foreach ($results as $moduleName => $isAvailable) {
            $this->mod_availabilities[$moduleName] = $isAvailable;
            if (!$isAvailable) {
                $this->mod_required_pass = false;
            }        
        }
    }

    public function next(): void
    {
        if (1 === $this->index) {
            $this->validate_and_test_connection();
            if ($this->box_error && $this->box_show) return;
        }

        if (2 === $this->index) {
            $validate = $this->validate([
                'admin_name' => ['required', 'string', 'max:255'],
                'admin_username' => ['required', 'min:3', 'max:20', 'alpha_dash'],
                'admin_email' => ['required', 'string', 'email', 'max:255'],
                'password' => $this->passwordRules(),
            ]);
            if (!$validate) return;
        }

        if (3 === $this->index) {
            $validate = $this->validate([
                'openai_api_token' => 'required',
                'openai_timeout' => 'required|numeric',
                'gpt_text_model' => 'required',
                'gpt_chat_model' => 'required',
                'gpt_image_model' => 'required',
                'token_image_256x256' => 'required|numeric',
                'token_image_512x512' => 'required|numeric',
                'token_image_1024x1024' => 'required|numeric',
            ]);
            if (!$validate) return;
        }

        if (5 === $this->index) {
            $validate = $this->validate([
                'app_name' => 'required',
                'app_url' => 'required|url',
                'main_color' => 'required',
                'accent_color' => 'required',
                'currency_code' => 'required',
                'currency_symbol' => 'required',
                'thousands_separator' => 'required',
                'decimal_separator' => 'required',
                'new_user_initial_token' => 'required|numeric'
            ]);
            if (!$validate) return;
        }

        if (count($this->steps) === ($this->index+1)) {
            $this->js('$wire.run_installation()');
            return;
        }

        $this->index++;
        $this->reset('box_show', 'box_text', 'box_error');
    }

    public function prev(): void
    {
        if ($this->index === 0) return;
        $this->index--;
    }

    public function run_installation(): void
    {
        $this->installing = true;
        $this->installing_status = 'Saving configuration to environment file';
        $this->js('$wire.step_saving_env()');
    }

    public function step_saving_env(): void
    {
        $this->saving_configuration_to_env_file();
        $this->saving_admin_data();
        $this->redirect('/install/installing');
    }

    #[Layout('layouts.installer')]
    public function render()
    {
        return view('livewire.installer.setup');
    }

    protected function saving_configuration_to_env_file(): void
    {
        Helper::ModifyEnvFile('APP_NAME', $this->app_name);
        Helper::ModifyEnvFile('APP_URL', $this->app_url);
        Helper::ModifyEnvFile('APP_DEBUG', 'false');
        Helper::ModifyEnvFile('DB_CONNECTION', 'mysql');
        Helper::ModifyEnvFile('DB_HOST', $this->db_host);
        Helper::ModifyEnvFile('DB_PORT', $this->db_port);
        Helper::ModifyEnvFile('DB_DATABASE', $this->db_schema);
        Helper::ModifyEnvFile('DB_USERNAME', $this->db_username);
        Helper::ModifyEnvFile('DB_PASSWORD', $this->db_password);
        Helper::ModifyEnvFile('AINEST_CURRENCY_CODE', $this->currency_code);
        Helper::ModifyEnvFile('AINEST_CURRENCY_SYMBOL', $this->currency_symbol);
        Helper::ModifyEnvFile('AINEST_NUMBER_DECIMAL_SEPARATOR', $this->decimal_separator);
        Helper::ModifyEnvFile('AINEST_NUMBER_THOUSAND_SEPARATOR', $this->thousands_separator);
        Helper::ModifyEnvFile('AINEST_APP_MAIN_COLOR', $this->main_color);
        Helper::ModifyEnvFile('AINEST_APP_ACCENT_COLOR', $this->accent_color);
        Helper::ModifyEnvFile('AINEST_OPENAI_API_TOKEN', $this->openai_api_token);
        Helper::ModifyEnvFile('AINEST_OPENAI_ORGANIZATION', $this->openai_organization);
        Helper::ModifyEnvFile('AINEST_OPENAI_TIMEOUT', $this->openai_timeout);
        Helper::ModifyEnvFile('AINEST_OPENAI_TEXT_MODEL', $this->gpt_text_model);
        Helper::ModifyEnvFile('AINEST_OPENAI_CHAT_MODEL', $this->gpt_chat_model);
        Helper::ModifyEnvFile('AINEST_OPENAI_IMAGE_MODEL', $this->gpt_image_model);
        Helper::ModifyEnvFile('AINEST_OPENAI_IMAGE_TOKEN_256', $this->token_image_256x256);
        Helper::ModifyEnvFile('AINEST_OPENAI_IMAGE_TOKEN_512', $this->token_image_512x512);
        Helper::ModifyEnvFile('AINEST_OPENAI_IMAGE_TOKEN_1024', $this->token_image_1024x1024);
        Helper::ModifyEnvFile('AINEST_OTHER_NEW_USER_INITIAL_TOKEN', $this->new_user_initial_token);
        Helper::ModifyEnvFile('MAIL_HOST', $this->smtp_host);
        Helper::ModifyEnvFile('MAIL_PORT', $this->smtp_port);
        Helper::ModifyEnvFile('MAIL_USERNAME', $this->smtp_username);
        Helper::ModifyEnvFile('MAIL_PASSWORD', $this->smtp_password);
        Helper::ModifyEnvFile('MAIL_FROM_ADDRESS', $this->smtp_username);

        // Clear the configuration cache to apply the changes
        Artisan::call('config:clear');
    }

    protected function saving_admin_data(): void
    {
        file_put_contents(base_path('.tmp_admin_data'), json_encode([
            'admin_username' => $this->admin_username,
            'admin_email' => $this->admin_email,
            'admin_name' => $this->admin_name,
            'admin_password' => $this->password
        ]));
    }
}
