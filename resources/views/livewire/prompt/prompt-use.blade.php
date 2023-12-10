<div>
    <div class="flex items-center gap-1 mb-7 text-main-400 dark:text-main-500">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="15" fill="currentColor"><path d="M6 3h8a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H6zm2 2h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1zm1 2v2h2V9H9zM6 0a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V1a1 1 0 0 1 1-1zM1 5h2a1 1 0 1 1 0 2H1a1 1 0 1 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM1 9h2a1 1 0 1 1 0 2H1a1 1 0 0 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM1 13h2a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2zm16 0h2a1 1 0 0 1 0 2h-2a1 1 0 0 1 0-2zM6 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1zm8-16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0V1a1 1 0 0 1 1-1zm0 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1zM10 0a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0V1a1 1 0 0 1 1-1zm0 16a1 1 0 0 1 1 1v2a1 1 0 0 1-2 0v-2a1 1 0 0 1 1-1z"></path></svg>

        @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Text)
            <small>{{ __('Powered by OpenAI, Model:') }} <span class="uppercase">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::OpenAiModelText) }}</span></small>
        @endif

        @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
            <small>{{ __('Powered by OpenAI, Model:') }} <span class="uppercase">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::OpenAiModelImage) }}</span></small>
        @endif
    </div>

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
                <label for="image_dimension" class="block">{{ __('Image Size') }}</label>
                <x-select id="image_dimension" wire:model="image_size" type="text" class="w-full mt-1">
                    @foreach (\App\Enums\ImageSizeEnum::cases() as $case)
                        <option value="{{ $case->value }}">
                            {{ $case->value }} - {{ \App\Enums\ImageSizeEnum::GetTokenCostFormatted($case) }} {{ __('tokens') }}
                        </option>
                    @endforeach
                </x-select>
                <x-input-error for="image_dimension" class="mt-1" />
            </div>
        @endif

        <x-input-error for="openai" class="mt-3" />

        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-3">
            <x-button-primary type="submit" class="max-w-[200px] w-full">{{ __('Get Result') }}</x-button-primary>
            <span wire:loading class="text-main-400 grow">{{ __('Waiting for result...') }}</span>
        </div>
    </form>
</div>
