<div>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __('My Workbook') }}
        </x-mixed.page-title>
    </x-slot>

    @if ($is_page_table)
        <livewire:workbook.table />
    @endif

    @if ($is_page_editor)
        <livewire:workbook.editor :workbook_id="$workbook_id" />
    @endif
</div>
