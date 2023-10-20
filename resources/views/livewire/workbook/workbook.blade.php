<div>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __('My Workbook') }}
        </x-mixed.page-title>
    </x-slot>

    @if ($is_page_table)
        <div class="overflow-x-auto py-6 -mr-5 sm:-mr-6 md:-mr-0 -ml-5 sm:-ml-6 md:-ml-0">
            <livewire:workbook.table />
        </div>
    @endif

    @if ($is_page_editor)
        <livewire:workbook.editor :workbook_id="$workbook_id" />
    @endif
</div>
