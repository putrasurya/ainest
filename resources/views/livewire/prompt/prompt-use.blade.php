<div>
    <form wire:submit="generate_result">
        @foreach($prompt->input_name as $index=>$name)
            @if ('text' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-input id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-1" />
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
            @if ('textarea' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-textarea id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-1" />
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
            @if ('dropdown' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-select id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-1">
                        <option value=""></option>
                        @foreach (explode(",",$prompt->input_options[$index]) as $option)
                            <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
        @endforeach

        @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
            <div class="mb-4">
                <label for="image_dimension" class="block">Image Size</label>
                <x-select id="image_dimension" wire:model="image_size" type="text" class="w-full mt-1">
                    @foreach (\App\Enums\ImageSizeEnum::cases() as $case)
                        <option value="{{ $case->value }}">
                            {{ $case->value }} - {{ \App\Enums\ImageSizeEnum::GetTokenCostFormatted($case) }} tokens
                        </option>
                    @endforeach
                </x-select>
                <x-input-error for="image_dimension" class="mt-1" />
            </div>
        @endif

        <x-input-error for="openai" class="mt-3" />

        <div class="flex items-center gap-4 pt-3">
            <x-button-primary type="submit" class="max-w-[200px] w-full">Get Result</x-button-primary>
            <span wire:loading class="text-main-400 grow">Waiting for result...</span>
        </div>
    </form>
</div>
