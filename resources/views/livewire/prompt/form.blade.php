<section>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __($title) }}
        </x-mixed.page-title>
    </x-slot>

    <form wire:submit="save" class="py-7">
        <x-section>
            <x-slot name="title">
                {{ __('General') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Provide information about your AI') }}
            </x-slot>

            <x-slot name="form">
                    <div class="col-span-6">
                        <x-label value="{{ __('Title') }}" />
                        <x-input wire:model="form.title" type="text" class="mt-1 block w-full" />
                        <x-input-error for="form.title" class="mt-2" />
                    </div>
                    <div class="col-span-6">
                        <x-label value="{{ __('Description') }}" />
                        <x-editor-small wire:model="form.description" class="mt-1 bg-white dark:bg-main-950 rounded-md" />
                        <x-input-error for="form.description" class="mt-2" />
                    </div>
            </x-slot>
        </x-section>

        <x-section-border />

        @if (!isset($is_update))
            <x-mixed.prompt-ai-type-form :ai_type="$ai_type" />
        @endif

        @if ($ai_type === \App\Enums\AiTypeEnum::Text || $ai_type === \App\Enums\AiTypeEnum::Image)
            <x-mixed.prompt-user-input-form :form="$form" />
        @endif

        <x-section-border />

        <x-section class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('Tags') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Tags will enhance the discoverability of your AI for other users') }}
            </x-slot>

            <x-slot name="form">
                <div class="col-span-6">
                    <x-label value="{{ __('Prompt Tags') }}" />
                    <x-textarea wire:model="form.prompt_tags" placeholder="Place your tags here, seperate by comma. Example: blogging, coding, fun" rows="2" class="mt-1 block w-full" />
                    <x-input-error for="form.prompt_tags" class="mt-2" />
                </div>
            </x-slot>
        </x-section>

        <x-section-border />

        <x-section class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('Publish my AI') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Are you ready to publish your prompt?') }}
            </x-slot>

            <x-slot name="plain">
                <div class="col-span-6 flex gap-4 items-center">
                    <x-button-primary type="submit" size="lg" class="max-w-[200px] w-full">Save & Publish</x-button-primary>
                    @if (isset($is_saved) && true === $is_saved)
                        <span class="flex gap-1 text-main-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                            Saved
                        </span>
                    @endif
                </div>
            </x-slot>
        </x-section>
    </form>
</section>
