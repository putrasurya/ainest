<div class="grid grid-cols-3 gap-5 items-stretch">
    <h2 class="text-lg col-span-3">Putra's Prompts</h2>
    @foreach($prompts as $prompt)
        <livewire:prompt.card :prompt="$prompt" class="col-span-1" />
    @endforeach
</div>
