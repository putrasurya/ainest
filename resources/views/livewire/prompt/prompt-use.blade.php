<div>
    @foreach($prompt->input_name as $index=>$name)
        <div class="mb-4">
            <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
            <x-input id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-1" />
            <x-input-error for="{{ $name }}" class="mt-1" />
        </div>
    @endforeach

    <div class="flex items-center gap-4 pt-3">
        <x-button-primary wire:click="generate_result" class="max-w-[200px] w-full">Generate</x-button-primary>
        <span wire:loading class="text-slate-400 grow">Generating your content...</span>
    </div>
</div>
