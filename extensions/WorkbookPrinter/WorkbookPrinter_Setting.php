<?php

namespace Extensions\WorkbookPrinter;

use App\Actions\Extension\ExtensionConfigTrait;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportPageComponents\BaseLayout;

class WorkbookPrinter_Setting extends Component
{
    use ExtensionConfigTrait;

    public bool $enable_export2pdf = false;
    public bool $enable_compileworkbook = false;
    public bool $enable_printworkbook = false;

    public function mount()
    {
        $this->enable_export2pdf = $this->excludeIdentifierHasNot('workbook_export_to_pdf');
        $this->enable_compileworkbook = $this->excludeIdentifierHasNot('page_compile_workbook');
        $this->enable_printworkbook = $this->excludeIdentifierHasNot('workbook_print_workbook');
    }

    public function toggleExport2Pdf()
    {
        if (!$this->enable_export2pdf) {
            $this->excludeIdentifierSet('workbook_export_to_pdf');
        } else {
            $this->excludeIdentifierUnset('workbook_export_to_pdf');
        }
    }

    public function toggleCompileWorkbook()
    {
        if (!$this->enable_compileworkbook) {
            $this->excludeIdentifierSet('page_compile_workbook');
        } else {
            $this->excludeIdentifierUnset('page_compile_workbook');
        }
    }

    public function togglePrintWorkbook()
    {
        if (!$this->enable_printworkbook) {
            $this->excludeIdentifierSet('workbook_print_workbook');
        } else {
            $this->excludeIdentifierUnset('workbook_print_workbook');
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return <<<'blade'
            <div>
                <livewire:extension.setting ns="WorkbookPrinter" />

                <div class="flex flex-col gap-4">
                    <label class="flex items-start gap-3">
                        <x-switch wire:model="enable_printworkbook" wire:change="togglePrintWorkbook" />
                        <div class="flex flex-col">
                            {{ __('Enable Print Workbook') }}
                            <span class="text-main-500">{{ __('This option allows users to print the workbook by opening it in a new tab.') }}</span>
                        </div>
                    </label>
                    </label>

                    <label class="flex items-start gap-3">
                        <x-switch wire:model="enable_export2pdf" wire:change="toggleExport2Pdf" />
                        <div class="flex flex-col">
                            {{ __('Enable Workbook Export To PDF') }}
                            <span class="text-main-500">{{ __('This option allows users to export the workbook to PDF and download it.') }}</span>
                        </div>
                    </label>
                    </label>

                    <label class="flex items-start gap-3">
                        <x-switch wire:model="enable_compileworkbook" wire:change="toggleCompileWorkbook" />
                        <div class="flex flex-col">
                            {{ __('Enable Compile Workbook') }}
                            <span class="text-main-500">{{ __('This feature allows users to select multiple workbooks and compile them into a single workbook') }}</span>
                        </div>
                    </label>
                    </label>
                </div>
            </div>
        blade;
    }
}