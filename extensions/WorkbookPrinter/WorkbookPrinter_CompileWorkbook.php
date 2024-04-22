<?php

namespace Extensions\WorkbookPrinter;

use App\Attributes\ExtPage;
use App\Enums\RouteLevelEnum;
use App\Models\Workbook;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[ExtPage(
    id: 'page_compile_workbook',
    route_path: 'workbook-printer/compile-workbook',
    route_name: 'workbook-printer.compile-workbook',
    route_level: RouteLevelEnum::User,
    link_group: 'Tools',
    link_svg_icon: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M16 14h1a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h1V9h12v5zM4 4V0h12v4h1a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3h-1v4H4v-4H3a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1zm2 14h8v-7H6v7zM6 4h8V2H6v2z"></path></svg>',
    link_label: 'Compile Workbook',
)]
class WorkbookPrinter_CompileWorkbook extends Component
{
    public Collection $workbooks;

    public array $workbook_titles = [];
    public $selectedWorkbook = [];
    public string $title = '';

    public function mount()
    {
        $this->workbooks = Workbook::where('user_id', auth()->user()->id)->orderBy('title', 'asc')->get();
        $this->workbook_titles = $this->workbooks->pluck('title', 'id')->toArray();
    }

    public function compileToPdf()
    {
        if ($this->ValidateFails()) {
            return;
        }

        $this->dispatch('openUrlInNewTab', route('e.workbook-printer.export-pdf-workbook', [
            'workbook_ids' => implode(',', $this->selectedWorkbook),
            'title' => $this->title,
        ]));
    }

    public function compileToPage()
    {
        if ($this->ValidateFails()) {
            return;
        }

        $this->dispatch('openUrlInNewTab', route('e.workbook-printer.print-workbook', [
            'workbook_ids' => implode(',', $this->selectedWorkbook),
            'title' => $this->title,
        ]));
    }

    private function ValidateFails()
    {
        $validate = Validator::make(
            ['title' => $this->title, 'selectedWorkbook' => $this->selectedWorkbook], 
            ['title' => 'required|max:200', 'selectedWorkbook' => 'required|array|min:1'],
            [
                'selectedWorkbook' => __('Please select at least one workbook'),
                'title' => __('Title is required'),
            ],
        );

        if ($validate->fails()) {
            $this->setErrorBag($validate->errors());
            return true;
        }

        return false;
    }

    public function asdf()
    {
        $this->resetErrorBag();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return <<<'blade'
            <div class="py-7">
                <slot:header>
                    <x-mixed.page-title>Compile Workbook</x-mixed.page-title>
                </slot:header>

                <section class="mt-6">
                    <span>{{ __('Select workbooks below to compile') }}</span>
                    <div class="flex flex-col gap-2 mt-2">
                        @foreach ($workbooks as $workbook)
                        <div class="px-3 py-2 bg-main-100 dark:bg-main-700 p-4 rounded">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" value="{{ $workbook->id }}" wire:model="selectedWorkbook" wire:change="asdf">
                                {{ $workbook->title }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section class="mt-6 bg-white dark:bg-main-900 p-3 rounded-lg">
                    <ul class="mb-2 w-full block">
                        @foreach ($selectedWorkbook as $k => $workbookId)
                        <li wire:key="selected-workbook-id-{{ $workbookId }}" class="flex gap-2 items-center w-full mb-1">
                            <span class="w-6 h-3 text-xs inline-block text-center bg-main-500 rounded text-white">{{ $k+1 }}</span>
                            <span class="grow truncate">{{ $workbook_titles[$workbookId] }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <x-input-secondary class="w-full mb-3" wire:model="title" label="Title" placeholder="{{ __('Enter title for the compiled workbook') }}" />
                    <div class="flex items-center gap-3">
                        <x-button-secondary wire:click="compileToPdf">{{ __('Download as PDF') }}</x-button-secondary>
                        <span>or</span>
                        <x-button-secondary wire:click="compileToPage">{{ __('Open in a new tab') }}</x-button-secondary>
                    </div>
                    <div class="flex flex-col gap-1 mt-2">
                        <x-input-error class="mt-4" for="title" />
                        <x-input-error class="mt-1" for="selectedWorkbook" />
                    </div>
                </section>
            </div>
        blade;
    }
}
