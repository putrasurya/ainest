<?php

namespace Extensions\WorkbookPrinter;

use App\Attributes\ExtPage;
use App\Enums\RouteLevelEnum;
use App\Models\Workbook;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[ExtPage(
    id: 'page_printable_workbook', 
    route_path: 'workbook-printer/print-workbook', 
    route_name: 'workbook-printer.print-workbook', 
    route_level: RouteLevelEnum::User,
    hidden_page: true)]
class WorkbookPrinter_PrintablePage extends Component
{
    #[Url]
    public string $workbook_id;
    #[Url]
    public string $workbook_ids;
    #[Url]
    public string $title = 'Print Workbook';

    public Workbook $workbook;
    public Collection $workbooks;

    public function mount()
    {
        if (isset($this->workbook_ids)) {
            $workbookIds = explode(',', $this->workbook_ids);
            $this->workbooks = Workbook::where('user_id', auth()->user()->id)
                ->whereIn('id', $workbookIds)
                ->orderByRaw("FIELD(id, '".implode('\',\'', $workbookIds)."')")
                ->get();
            return;
        }
        $this->workbook = Workbook::where('user_id', auth()->user()->id)->findOrFail($this->workbook_id);
        $this->title = $this->workbook->title;
    }

    #[Layout('layouts.blank')]
    public function render()
    {
        return <<<'blade'
            <div>
                <x-slot:head>
                    <title>{{ $title }}</title>
                    <style>
                        html {
                            background: #eee;
                        }

                        body {
                            width: 210mm;
                            height: 297mm;
                            margin: 0 auto;
                            border: 1px solid #D3D3D3;
                            border-radius: 5px;
                            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
                            box-sizing: border-box;
                            padding: 20mm;
                            font-family: Arial, sans-serif;
                            background: #fff;
                        }

                        @media print {
                            body {
                                margin: 0;
                                border: none;
                                border-radius: 0;
                                box-shadow: none;
                                padding: 0;
                                font-family: Arial, sans-serif;
                            }
                        }

                        @page {
                            size: A4;
                            margin: 10mm 20mm;
                            font-family: Arial, sans-serif;
                        }

                        h2 {
                            font-size: 1.5em;
                            margin-top: 10mm;
                        }

                        h2:not(:first-child) {
                            margin-top: 15mm;
                        }
                    </style>
                </x-slot:head>

                @if (isset($workbooks))
                    @foreach ($workbooks as $workbook)
                        <h2>{{ $workbook->title }}</h2>
                        {!! $workbook->content !!}
                    @endforeach
                @else
                    <h2>{{ $workbook->title }}</h2>
                    {!! $workbook->content !!}
                @endif
            </div>
        blade;
    }
}