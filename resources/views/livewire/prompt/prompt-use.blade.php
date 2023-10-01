<div>
    @foreach($prompt->input_name as $index=>$name)
        <div class="mb-4">
            <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
            <x-input id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-1" />
            <x-input-error for="{{ $name }}" class="mt-1" />
        </div>
    @endforeach

    <div class="flex items-center gap-4 pt-3">
        <button wire:click="mock_result" class="w-[200px] disabled:opacity-50 bg-cyan-500 hover:bg-cyan-600 rounded-lg py-2 px-4 text-white">Generate</button>
        <span wire:loading class="text-slate-400 grow">Generating your content...</span>
    </div>
</div>
