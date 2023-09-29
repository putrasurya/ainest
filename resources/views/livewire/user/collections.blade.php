<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Prompt Collections') }}
        </h2>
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
