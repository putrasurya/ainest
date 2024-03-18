<div class="py-7">
    <x-slot name="header">
        <div class="flex items-end justify-between">
            <x-mixed.page-title>{{ __('Dashboard') }}</x-mixed.page-title>
            <span class="text-main-500">{{ __('v'.\App\Helpers\Helper::GetVersion()) }}</span>
        </div>
    </x-slot>

    <section class="grid grid-cols-4 gap-7">
        <livewire:admin.widgets.total-users lazy class="col-span-2 sm:col-span-1" />
        <livewire:admin.widgets.total-ai-created lazy class="col-span-2 sm:col-span-1" />
        <livewire:admin.widgets.total-ai-used lazy class="col-span-2 sm:col-span-1" />
        <livewire:admin.widgets.total-income lazy class="col-span-2 sm:col-span-1" />
    </section>

    <section class="grid grid-cols-2 gap-7 mt-7">
        <livewire:admin.widgets.monthly-new-user lazy class="col-span-2 sm:col-span-1" />
        <livewire:admin.widgets.monthly-user-growth lazy class="col-span-2 sm:col-span-1" />
    </section>

    <section class="grid grid-cols-2 gap-7 mt-7">
        <livewire:admin.widgets.daily-new-ai lazy class="col-span-2 sm:col-span-1" />
        <livewire:admin.widgets.daily-used-ai lazy class="col-span-2 sm:col-span-1" />
    </section>
</div>
