<x-app-layout>
    <x-slot name="header">
        <h2 class="font-medium text-xl text-main-800 dark:text-main-200 leading-tight">
            {{ __('API Tokens') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10">
            @livewire('api.api-token-manager')
        </div>
            
        <livewire:user.api-documentation />
    </div>
</x-app-layout>
