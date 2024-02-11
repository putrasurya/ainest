<?php

namespace App\Livewire\Admin\Widgets;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MonthlyNewUser extends Component
{
    public string $class;
    public string $options;
    public string $current_month;

    private array $dates = [];
    private array $values = [];

    public function mount(): void
    {
        $this->populate_number();

        $this->options = base64_encode(json_encode([
            "xAxis" => [
                "type" => "category",
                "data" => $this->dates,
            ],
            "yAxis" => ["type" => "value"],
            "series" => [
                [
                    "data" => $this->values,
                    "type" => "bar",
                    "barMaxWidth" => 20,
                    "itemStyle" => [
                        "emphasis" => [
                            "barBorderRadius" => [12, 12]
                        ],
                        "normal" => [
                            "barBorderRadius" => [12, 12, 0, 0]
                        ]
                    ]
                ],
            ]
        ]));
    }

    private function populate_number(): void
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $dailyNewUsers = DB::table('users')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as new_users'))
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('date')
            ->get();

        $currentDate = $startOfMonth;
        $this->current_month = $currentDate->format('F');

        while ($currentDate->lte($endOfMonth)) {
            $this->dates[] = $currentDate->format('j');

            $has_value = false;
            foreach ($dailyNewUsers as $dailyUser) {
                if ($dailyUser->date === $currentDate->format('Y-m-d')) {
                    $this->values[] = $dailyUser->new_users;
                    $has_value = true;
                    break;
                }
            }

            if (!$has_value) {
                $this->values[] = $currentDate->format('d') > date('d') ? null : 0;
            }

            $currentDate->addDay();
        }
    }

    public function render(): string
    {
        return <<<'blade'
        <div class="{{ $class }}">
            <div x-init="window.GenericEcharts($refs.chart1, '{{ $options }}')" class="py-3 px-4 bg-white dark:bg-main-900 rounded-xl">
                <h3 class="text-main-500">{{ __('New user in') }} {{ $current_month }} {{ date('Y') }}</h3>
                <div x-ref="chart1" class="w-full h-64"></div>
            </div>
        </div>
        blade;
    }
}
