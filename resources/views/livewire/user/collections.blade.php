<div>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __('Prompt Collections') }}
        </x-mixed.page-title>
    </x-slot>

    <h2 class="col-span-4">My Prompts</h2>
    <x-mixed.prompts-list :prompts="Auth::user()->prompts" />

    <h2 class="col-span-4">My adf</h2>
    <x-mixed.prompts-list :prompts="Auth::user()->prompt_favorites" />
</div>
