<div>
    @foreach($prompt->input_name as $index=>$name)
        <div class="mb-4">
            <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
            <x-input id="{{ $name }}" type="text" autocomplete="{{ $name.$index.$prompt->id }}" class="w-full mt-2" />
        </div>
    @endforeach

    <button wire:click="mock_result" class="w-[200px] bg-slate-200 rounded-md py-2 px-4 mt-3">Generate</button>
</div>
