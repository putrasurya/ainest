<?php

namespace Extensions\WorkbookPrinter;

use App\Attributes\ExtPage;
use App\Enums\RouteLevelEnum;
use App\Http\Controllers\Controller;
use App\Models\Workbook;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Blade;

#[ExtPage(
    id: 'page_export_to_pdf_workbook',
    route_path: 'workbook-printer/export-pdf-workbook',
    route_name: 'workbook-printer.export-pdf-workbook',
    route_level: RouteLevelEnum::User,
    hidden_page: true
)]
class WorkbookPrinter_PdfPage extends Controller
{
    public string $workbook_id;
    public string $workbook_ids;
    public string $title;

    public Workbook $workbook;
    public Collection $workbooks;

    public function index()
    {
        // get query param 'workbook_id'
        $this->workbook_id = request()->query('workbook_id') ?? '';
        $this->workbook_ids = request()->query('workbook_ids') ?? '';
        $this->title = request()->query('title') ?? 'Print Workbook';
        $this->mount();

        $html = $this->render();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($this->title . '.pdf');
    }

    public function mount()
    {
        if (!empty($this->workbook_ids)) {
            $workbookIds = explode(',', $this->workbook_ids);
            $this->workbooks = Workbook::where('user_id', auth()->user()->id)
                ->whereIn('id', $workbookIds)
                ->orderByRaw("FIELD(id, '".implode('\',\'', $workbookIds)."')")
                ->get();
        } else {
            $this->workbook = Workbook::where('user_id', auth()->user()->id)->findOrFail($this->workbook_id);
            $this->title = $this->workbook->title;
        }
    }

    public function render()
    {
        $html = '
        <!DOCTYPE html>
        <head>
        <style>
            body {
                margin: 0;
                border: none;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
                font-family: Arial, sans-serif;
            }

            h2 {
                font-size: 1.5em;
                margin-top: 20mm;
            }

            h2:first-child {
                margin-top: 10mm;
            }
        </style>
        </head>
        <body>';

        if (!empty($this->workbook_ids)) {
            foreach ($this->workbooks as $workbook) {
                $html .= '<h2>' . $workbook->title . '</h2>';
                $html .= $workbook->content;
            }
        } else {
            $html .= '<h2>' . $this->workbook->title . '</h2>';
            $html .= $this->workbook->content;
        }

        $html .= '</body></html>';

        return $html;
    }
}
