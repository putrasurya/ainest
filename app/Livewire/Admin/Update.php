<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\TokenInvoice;
use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;

class Update extends Component
{
    use WithPagination;
    use WithFileUploads;

    public bool $showModal = false;
    public array $files = [];
    public $zipFile;

    public string $installing_file = '';
    public string $file_name = '';
    public string $file_size = '';
    public string $file_version = '';

    public bool $step_1 = false;
    public bool $step_2 = false;
    public bool $step_3 = false;
    public bool $step_4 = false;
    public bool $step_1_running = false;
    public bool $step_2_running = false;
    public bool $step_3_running = false;
    public bool $step_4_running = false;

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.update');
    }

    public function mount()
    {
        $this->refreshFiles();
    }

    public function saveUpload()
    {
        if (Helper::IsSettingsLocked()) return;
        $validate = $this->validate([
            'zipFile' => 'required|file|mimes:zip|max:102400', // 100MB Max
        ]);
        if (!$validate) {
            $this->reset('zipFile');
            return;
        }

        $this->zipFile->storeAs('updates', $this->zipFile->getClientOriginalName());
        $this->reset('zipFile');
        $this->refreshFiles();
    }

    public function refreshFiles()
    {
        $this->files = collect(\Storage::disk('local')->files('updates'))->map(function ($file) {
            return [
                'name' => basename($file),
                'size' => Helper::GetReadableFileSize(\Storage::disk('local')->size($file)),
                'version' => Helper::GetVersionFromZip(\Storage::disk('local')->path($file)),
            ];
        })->toArray();
    }

    public function deleteZipFile(string $file)
    {
        if (Helper::IsSettingsLocked()) return;
        \Storage::disk('local')->delete("updates/$file");
        $this->refreshFiles();
    }

    public function closeInstall()
    {
        $this->showModal = false;
    }

    public function installing(string $file)
    {
        if (Helper::IsSettingsLocked()) return;
        $this->resetErrorBag();

        try {
            $version_target = Helper::GetVersionFromZip(\Storage::disk('local')->path("updates/$file"));
            $version_current = Helper::GetVersion();

            if (version_compare($version_target, $version_current, '<')) {
                // set error bag to "exception" and show it to UI
                $this->addError('exception', __('You are trying to install an older version of the application. Please make sure you are installing a newer version or same version.'));
                // reset the error bag
                return;
            }

            $this->installing_file = $file;
            $this->reset('step_1', 'step_2', 'step_3', 'step_4', 'step_1_running', 'step_2_running', 'step_3_running', 'step_4_running');
            $this->reset('file_name', 'file_size', 'file_version');

            $this->file_name = $file;
            $this->file_size = Helper::GetReadableFileSize(\Storage::disk('local')->size("updates/$file"));
            $this->file_version = Helper::GetVersionFromZip(\Storage::disk('local')->path("updates/$file"));

            $this->showModal = true;
            $this->step_1 = true;
            $this->step_1_running = true;
            $this->js('$wire.run_step_1()');
        }
        catch (\Throwable $exception) {
            // set error bag to "exception" and show it to UI
            $this->addError('exception', $exception->getMessage());
            // reset the error bag
        }
    }

    public function run_step_1()
    {
        if (Helper::IsSettingsLocked()) return;
        $this->showModal = true;
        $this->step_2 = true;
        $this->step_2_running = true;
        $this->step_1_running = false;
        $this->js('$wire.run_step_2()');

        // get the file for $this->installing_file
        $zipFile = \Storage::disk('local')->path("updates/{$this->installing_file}");
        // extract the zip file
        Helper::ExtractZipFile($zipFile, base_path('temp_update'));
        // recuresively copy the files from temp_update to the root
        Helper::CopyDirectory(base_path('temp_update'), base_path());
        // remove the temp_update directory
        Helper::RemoveDirectory(base_path('temp_update'));
    }

    public function run_step_2()
    {
        $this->showModal = true;
        $this->step_3 = true;
        $this->step_3_running = true;
        $this->step_2_running = false;
        $this->js('$wire.run_step_3()');

        Artisan::call('migrate');
    }

    public function run_step_3()
    {
        $this->showModal = true;
        $this->step_4 = true;
        $this->step_4_running = true;
        $this->step_3_running = false;
        $this->js('$wire.run_step_4()');

        Artisan::call('route:clear');
        sleep(3); // sleep for 1 second to make sure the cache is cleared (if it's not cleared yet
        Artisan::call('config:clear');
        sleep(3); // sleep for 1 second to make sure the cache is cleared (if it's not cleared yet
        Artisan::call('cache:clear');

        try {
            Artisan::call('storage:link');
        } catch (\Throwable $exception) {
            // Some provider might not enable the symlink, and we want to prevent it from crashing.
            // The documentation to solve this issue is included in documentation
        }
    }

    public function run_step_4()
    {
        $this->showModal = true;
        $this->step_4_running = false;
    }
}
