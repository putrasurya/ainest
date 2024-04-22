<?php

namespace Extensions\WorkbookPrinter;

use App\Attributes\ExtWorkbookTool;
use App\Models\Workbook;
use Livewire\Component;

class WorkbookPrinter {

    #[ExtWorkbookTool(id: 'workbook_export_to_pdf', label: 'Export to PDF')]
    public function export_to_pdf(Component $component, Workbook $workbook) 
    {
        $component->dispatch('openUrlInNewTab', route('e.workbook-printer.export-pdf-workbook', ['workbook_id' => $workbook->id]));
    }

    #[ExtWorkbookTool(id: 'workbook_print_workbook', label: 'Print Workbook')]
    public function print_workbook(Component $component, Workbook $workbook) 
    {
        $component->dispatch('openUrlInNewTab', route('e.workbook-printer.print-workbook', ['workbook_id' => $workbook->id]));
    }
}