@props(['prompts'])

<section {!! $attributes->merge(['class' => 'grid grid-cols-4 gap-5']) !!}>
    @foreach($prompts as $prompt)
        <livewire:prompt.card wire:key="{{ $prompt->id }}" :prompt="$prompt" class="col-span-1" />
    @endforeach
</section>
