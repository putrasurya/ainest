<?php

namespace App\Livewire\Admin\Widgets;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MonthlyUserGrowth extends Component
{
    public string $class;
    public string $options;
    public string $current_month;

    private array $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    private array $values = [];

    public function mount(): void
    {
        $this->populate_number();

        $this->options = base64_encode(json_encode([
            "xAxis" => [
                "type" => "category",
                "data" => $this->months,
            ],
            "yAxis" => ["type" => "value"],
            "series" => [
                [
                    "data" => $this->values,
                    "type" => "line",
                    "smooth" => true
                ],
            ]
        ]));
    }

    private function populate_number(): void
    {
        $monthlyUserGrowth = DB::table('users')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as user_count')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('year', 'month')
            ->get();

        for ($month = 1; $month <= 12; $month++) {
            if ((int)date('m') >= $month) {
                $this->values[] = 0;
            } else {
                $this->values[] = null;
            }
        }

        foreach ($monthlyUserGrowth as $userGrowth) {
            $this->values[-1 + $userGrowth->month] = $userGrowth->user_count;
        }
    }

    public function render(): string
    {
        return <<<'blade'
        <div class="{{ $class }}">
            <div x-init="window.GenericEcharts($refs.chart1, '{{ $options }}')" class="py-3 px-4 bg-white dark:bg-main-900 rounded-xl">
                <h3 class="text-main-500">{{ __('Total user growth in year') }} {{ date('Y') }}</h3>
                <div x-ref="chart1" class="w-full h-64"></div>
            </div>
        </div>
        blade;
    }
}
