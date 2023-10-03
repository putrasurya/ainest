<div>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __('Prompt Collections') }}
        </x-mixed.page-title>
    </x-slot>

    <section class="px-7 pb-10 pt-10 grid grid-cols-4 gap-5">
        <h2 class="col-span-4">My Prompts</h2>
        @foreach($prompts as $prompt)
            <livewire:prompt.card :prompt="$prompt" class="col-span-1" />
        @endforeach
    </section>

    <section class="px-7 pb-10 grid grid-cols-4 gap-5">
        <h2 class="col-span-4">Favorite Prompts</h2>
        @foreach($prompt_favorites as $prompt)
            <livewire:prompt.card :prompt="$prompt" class="col-span-1" />
        @endforeach
    </section>
</div>
