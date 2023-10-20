<div class="py-7">
    <x-slot name="header">
        <x-mixed.page-title>Dashboard</x-mixed.page-title>
    </x-slot>

    <section class="grid grid-cols-4 gap-7">
        <div class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">Total Users</h3>
            <strong class="text-2xl">1,234</strong>
        </div>
        <div class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">AIs Created</h3>
            <strong class="text-2xl">2.3 Million</strong>
        </div>
        <div class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">AIs Used</h3>
            <strong class="text-2xl">1.23 Million</strong>
        </div>
        <div class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">Total Income</h3>
            <strong class="text-2xl">$2,300</strong>
        </div>
    </section>

    @php
        $options = base64_encode(json_encode([
            "xAxis" => [
                "type" => "category",
                "data" => ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
            ],
            "yAxis" => ["type" => "value"],
            "series" => [
                ["data" => [150, 230, 224, 218, 135, 147, 260], "type" => "line"],
            ]
        ]));
    @endphp

    <section class="grid grid-cols-2 gap-7 mt-7">
        <div x-init="window.LineEcharts($refs.chart1, '{{ $options }}')" class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">New users this month</h3>
            <div x-ref="chart1" class="w-full h-64"></div>
        </div>
        <div x-init="window.LineEcharts($refs.chart2, '{{ $options }}')" class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">Income this month</h3>
            <div x-ref="chart2" class="w-full h-64"></div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-7 mt-7">
        <div x-init="window.LineEcharts($refs.chart3, '{{ $options }}')" class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">New AIs this month</h3>
            <div x-ref="chart3" class="w-full h-64"></div>
        </div>
        <div x-init="window.LineEcharts($refs.chart4, '{{ $options }}')" class="col-span-1 py-3 px-4 bg-white dark:bg-slate-900 rounded-xl">
            <h3 class="text-slate-500">AIs used this month</h3>
            <div x-ref="chart4" class="w-full h-64"></div>
        </div>
    </section>
</div>
