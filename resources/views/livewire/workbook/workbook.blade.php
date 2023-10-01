<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('My Workbook') }}
        </h2>
    </x-slot>

    @if ($is_table)
        <livewire:workbook.table />
    @endif

    @if ($is_editor)
        <livewire:workbook.editor :workbook_id="$workbook_id" />
    @endif
</div>
