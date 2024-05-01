<section>
    <x-slot name="header">
        <div class="flex justify-between">
            <x-mixed.page-title>
                {{ __($title) }}
            </x-mixed.page-title>

            @if (isset($is_update) && $is_update)
                <a href="{{ route('prompt.page', ['id' => $id]) }}" class="flex gap-1 items-center text-main-500 hover:text-cyan-500">
                    <span>{{ __('Use AI') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6.5 24 24" width="24" fill="currentColor"><path d="M7.828 2.414H2.243a1 1 0 1 1 0-2h8a.997.997 0 0 1 1 1v8a1 1 0 0 1-2 0V3.828l-6.779 6.779A1 1 0 0 1 1.05 9.192l6.778-6.778z"></path></svg>
                </a>
            @endif
        </div>
    </x-slot>

    @if ($is_deleted)
        <div class="mt-12">
            <div class="w-full col-span-6 py-5 px-5 border-2 border-red-500 rounded-lg bg-main-100 dark:bg-main-950">
                <strong class="mb-2 block text-red-500">{{ __('The AI has been successfully removed.') }}</strong>
                <p class="">{{ __('Your AI has been removed and it will no longer be visible within this application.') }}</p>
            </div>
        </div>
    @else
        <form wire:submit="save" class="py-7">

            @foreach ($extension_forms[App\Enums\ExtPromptFormLocation::BeforeGeneralSection->value] as [$_title, $_description, $_form])
            <div wire:key="{{ App\Enums\ExtPromptFormLocation::BeforeGeneralSection->value }}--{{ $_form }}">
                <x-section>
                    <x-slot name="title">
                        {{ __($_title) }}
                    </x-slot>

                    <x-slot name="description">
                        {{ __($_description) }}
                    </x-slot>

                    <x-slot name="form">
                        <div class="col-span-6">
                            @include($_form)
                        </div>
                    </x-slot>
                </x-section>
                <x-section-border />
            </div>
            @endforeach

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

            @foreach ($extension_forms[App\Enums\ExtPromptFormLocation::AfterGeneralSection->value] as [$_title, $_description, $_form])
            <div wire:key="{{ App\Enums\ExtPromptFormLocation::AfterGeneralSection->value }}--{{ $_form }}">
                <x-section>
                    <x-slot name="title">
                        {{ __($_title) }}
                    </x-slot>

                    <x-slot name="description">
                        {{ __($_description) }}
                    </x-slot>

                    <x-slot name="form">
                        <div class="col-span-6">
                            @include($_form)
                        </div>
                    </x-slot>
                </x-section>
                <x-section-border />
            </div>
            @endforeach

            <x-mixed.prompt-ai-type-form :ai_type="$ai_type" :is_update="isset($is_update) && true === $is_update" />

            @if ($ai_type === \App\Enums\AiTypeEnum::Text || $ai_type === \App\Enums\AiTypeEnum::Image)
                <x-mixed.prompt-user-input-form :form="$form" :appx_prompt_token_size="$appx_prompt_token_size" />
            @endif

            @if ($ai_type === \App\Enums\AiTypeEnum::Chat)
                <x-mixed.prompt-ai-chat-training-form :form="$form" :appx_prompt_token_size="$appx_prompt_token_size" />
            @endif

            <x-section-border />

            @foreach ($extension_forms[App\Enums\ExtPromptFormLocation::BeforeTagsSection->value] as [$_title, $_description, $_form])
            <div wire:key="{{ App\Enums\ExtPromptFormLocation::BeforeTagsSection->value }}--{{ $_form }}">
                <x-section>
                    <x-slot name="title">
                        {{ __($_title) }}
                    </x-slot>

                    <x-slot name="description">
                        {{ __($_description) }}
                    </x-slot>

                    <x-slot name="form">
                        <div class="col-span-6">
                            @include($_form)
                        </div>
                    </x-slot>
                </x-section>
                <x-section-border />
            </div>
            @endforeach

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
                        <x-textarea wire:model="form.prompt_tags" placeholder="{{ __('Place your tags here, seperate by comma. Example: blogging, coding, fun') }}" rows="2" class="mt-1 block w-full" />
                        <x-input-error for="form.prompt_tags" class="mt-2" />
                    </div>
                </x-slot>
            </x-section>

            <x-section-border />

            @foreach ($extension_forms[App\Enums\ExtPromptFormLocation::AfterTagsSection->value] as [$_title, $_description, $_form])
            <div wire:key="{{ App\Enums\ExtPromptFormLocation::AfterTagsSection->value }}--{{ $_form }}">
                <x-section>
                    <x-slot name="title">
                        {{ __($_title) }}
                    </x-slot>

                    <x-slot name="description">
                        {{ __($_description) }}
                    </x-slot>

                    <x-slot name="form">
                        <div class="col-span-6">
                            @include($_form)
                        </div>
                    </x-slot>
                </x-section>
                <x-section-border />
            </div>
            @endforeach

            <x-section class="mt-7 sm:mt-0">
                <x-slot name="title">
                    {{ __('Submission') }}
                </x-slot>

                <x-slot name="description">
                    {{ __('Publish or Save changes') }}
                </x-slot>

                <x-slot name="plain">
                    <div class="col-span-6">
                        <label class="flex items-center gap-3">
                            <input wire:model="form.is_private" type="checkbox" />
                            <span>{{ __('Set my AI to private (accessible exclusively to you for personal use)') }}</span>
                        </label>
                    </div>
                    <div class="col-span-6">
                        @if ($errors->has('restriction'))
                            <div class="text-red-500 block pb-3">{{ $errors->first('restriction') }}</div>
                        @endif
                        <div class="flex gap-4 items-center">
                            <x-button-primary type="submit" size="lg" class="max-w-[200px] w-full">{{ __('Submit') }}</x-button-primary>
                            @if (isset($is_saved) && true === $is_saved)
                                <span class="flex gap-1 text-main-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                                    {{ __('Saved') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </x-slot>
            </x-section>
        </form>

        @if (\App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::AllowAiDeletion))
        <div class="mt-6 mb-7">
            <x-section class="mt-8 sm:mt-0">
                <x-slot:title>{{ __('') }}</x-slot:title>
                <x-slot:description>{{ __('') }}</x-slot:description>
                <x-slot:plain>
                    <div class="w-full col-span-6 py-5 px-5 border-2 border-red-500 rounded-lg bg-main-100 dark:bg-main-950">
                        <strong class="mb-2 block text-red-500">{{ __('Danger section') }}</strong>
                        <p class="mb-5">{{ __('Implementing this action will result in a soft delete. Your AI will no longer be visible within this application, however, all data associated with your AI will remain in the database.') }}</p>
                        <x-button-danger type="button" wire:click="deactivate" wire:confirm="{{ __('You are going to delete your AI, continue?') }}" type="submit">{{ __('Execute AI deletion') }}</x-button-danger>
                    </div>
                </x-slot:plain>
            </x-section>
        </div>
        @endif

    @endif
</section>
