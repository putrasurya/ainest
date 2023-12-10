@props(['prompts'])

<section {!! $attributes->merge(['class' => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5']) !!}>
    @foreach($prompts as $prompt)
        <livewire:prompt.card wire:key="prompt-lists-card-{{ $prompt->id }}" :prompt="$prompt" class="col-span-1" />
    @endforeach

    @if (count($prompts) === 0)
        <div class="text-center col-span-full flex flex-col text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 dark:text-main-700 w-full sm:w-96" />
            <h3 class="md:text-xl mt-5 mb-8">{{ __('This user does not have any prompts') }}</h3>
        </div>
    @endif
</section>
