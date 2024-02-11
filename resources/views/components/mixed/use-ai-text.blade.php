@props(["prompt", "image_upload"])

<div>
    <x-mixed.powered-by type="text" />

    <form wire:submit="generate_result">
        @foreach($prompt->input_name as $index=>$name)
            @if ('text' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-input id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-2" />
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
            @if ('textarea' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-textarea id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-2" />
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
            @if ('dropdown' === $prompt->input_type[$index])
                <div class="mb-4">
                    <label for="{{ $name }}" class="block">{{ $prompt->input_label[$index] }}</label>
                    <x-select id="{{ $name }}" wire:model="user_input.{{ $name }}" type="text" class="w-full mt-2">
                        <option value=""></option>
                        @foreach (explode(",",$prompt->input_options[$index]) as $option)
                            <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="{{ $name }}" class="mt-1" />
                </div>
            @endif
        @endforeach

        @if ($this->can_use_image)
            <div class="mb-4">
                <label for="image_upload">{{ __('Upload Image') }}</label>
                <div class="grid grid-cols-4 gap-4 mt-2">
                    @if ($image_upload)
                        <div class="col-span-1">
                            <img class="w-full h-20 object-contain rounded-lg bg-black" src="{{ $this->image_upload_url }}">
                        </div>
                        <x-image-upload class="col-span-3 rounded-md" wireModel="image_upload" />
                    @else
                        <x-image-upload class="col-span-4 rounded-md" wireModel="image_upload" />
                    @endif
                </div>
                <x-input-error for="image_upload" class="mt-1" />
            </div>
        @endif

        <x-input-error for="openai" class="mt-3" />

        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-3">
            <x-button-primary type="submit" class="max-w-[200px] w-full">{{ __('Get Result') }}</x-button-primary>
            <div wire:loading class="grow">
                <x-loading-send />
            </div>
        </div>
    </form>
</div>
