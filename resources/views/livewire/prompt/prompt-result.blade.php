<div>
    <header class="flex flex-col sm:flex-row justify-between gap-4 sm:items-center">
        <a wire:navigate href="{{ route('prompt.page.history', ['id' => $prompt->id]) }}" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="27" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
            <span>{{ __('History') }}</span>
        </a>

        <div class="flex gap-7 justify-between items-end">
            @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Text)
                <button wire:click="show_workbook_form_dialog" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                    @if ($is_saved)
                        <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="20" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
                    <span>{{ __('Save to Workbook') }}</span>
                </button>

                <button x-data="{ copied: false }" x-cloak @click="copyEditor('#result-editor .tiptap'); copied = true" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="copied" class="text-green-500" viewBox="-5 -7 24 24" width="20" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="!copied" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 15H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3h3l3 3v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-3zm0-2V7a2 2 0 0 1 2-2h2V2H2v11h4zm8.172-6H8v11h8V8.828L14.172 7z"></path></svg>
                    <span>{{ __('Copy') }}</span>
                </button>
            @endif

            @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
                <button wire:click="show_gallery_form_dialog" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                    @if ($is_saved)
                        <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M2 8v10h12V8H2zm2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-2v4a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2zm2 0h8a2 2 0 0 1 2 2v4h2V2H6v4zm0 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path><path d="M7 6a3 3 0 1 1 6 0h-2a1 1 0 0 0-2 0H7zm1.864 13.518l2.725-4.672a1 1 0 0 1 1.6-.174l1.087 1.184 1.473-1.354-1.088-1.183a3 3 0 0 0-4.8.52L7.136 18.51l1.728 1.007zm6.512-12.969a2.994 2.994 0 0 1 3.285.77l1.088 1.183-1.473 1.354-1.087-1.184A1 1 0 0 0 16 8.457V8c0-.571-.24-1.087-.624-1.451z"></path></svg>
                    <span>{{ __('Save to Gallery') }}</span>
                </button>

                <button x-data="{ copied: false, loading: false }" x-cloak @click="loading=true; await copyImage('{{ $result->result }}'); copied=true;loading=false;" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" x-show="loading" viewBox="-1.5 -2.5 24 24" width="18" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="!loading && copied" class="text-green-500" viewBox="-5 -7 24 24" width="20" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="!loading && !copied" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 15H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3h3l3 3v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-3zm0-2V7a2 2 0 0 1 2-2h2V2H2v11h4zm8.172-6H8v11h8V8.828L14.172 7z"></path></svg>
                    <span>{{ __('Copy') }}</span>
                </button>

                <a href="{{ $result->result }}" target="_blank" class="text-md flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M8 6.641l1.121-1.12a1 1 0 0 1 1.415 1.413L7.707 9.763a.997.997 0 0 1-1.414 0L3.464 6.934A1 1 0 1 1 4.88 5.52L6 6.641V1a1 1 0 1 1 2 0v5.641zM1 12h12a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2z"></path></svg>
                    <span>{{ __('Download') }}</span>
                </a>
            @endif
        </div>
    </header>

    @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Text)
        <div>
            <x-editor-large wire:model="result_content" class="mt-5" id="result-editor">
                <x-slot name="buttons">
                    <div class="flex items-center">
                        <livewire:prompt.button-marked :result_id="$result->id" :is_marked="$result->marked" />
                        <span class="hidden md:text-xs lg:text-base md:flex text-main-400 dark:text-main-600 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M11 9h4a1 1 0 0 1 0 2h-5a1 1 0 0 1-1-1V4a1 1 0 1 1 2 0v5zm-1 11C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"></path></svg>
                            <span>{{ $result->created_at_long }}</span>
                        </span>
                    </div>
                </x-slot>
            </x-editor-large>

            <div class="mt-5 text-main-500 flex gap-3">
                <figure class="text-main-400 dark:text-main-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M10 20C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0-10a1 1 0 0 1 1 1v5a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm0-1a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                </figure>
                <p class="text-sm grow">
                    {{ __('Use the editor above if you wish to make a note or modify some text. Then, click \'Save to Workbook\' to store the changes. Your alterations do not affect the original result, and you can revert to the history page to view the initial outcome.') }}
                </p>
            </div>
        </div>
    @endif

    @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Image)
        <div class="mt-5 max-h-96 w-full rounded-xl text-center bg-black overflow-hidden">
            <img src="{{ $result->result }}" alt="{{ $prompt->title }}" class="object-contain max-h-96 w-full inline-block" loading="lazy">
        </div>
    @endif

    @if ($prompt->ai_type === \App\Enums\AiTypeEnum::Chat)
        <x-mixed.chatbox class="mb-4 mt-5" :conversation="$conversation" :agent_name="$prompt->ai_agent_name" />
    @endif

    @if ($prompt->ai_type !== \App\Enums\AiTypeEnum::Chat)
        <div class="bg-white dark:bg-main-900 rounded-lg p-3 mt-7">
            <h3 class="text-lg mb-3">{{ __('User Input Log:') }}</h3>
            <ul class="flex flex-col gap-3">
                @foreach($result->user_input_log as $subject => $input)
                    @if ('__image_upload__' !== $subject)
                        <li>
                            <strong>{{ $subject }}</strong>
                            <span class="block">» {{ $input }}</span>
                        </li>
                    @else
                        <li>
                            <strong>{{ __('Uploaded Image') }}</strong>
                            <a href="{{ url($input) }}" target="_blank">
                                <img src="{{ url($input) }}" class="object-contain w-28 h-28 bg-black rounded-lg mt-2">
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
            <h3 class="text-lg mt-3 mb-3">{{ __('Information:') }}</h3>
            <ul class="flex flex-col gap-3">
                <li>
                    <strong>{{ __('Model was used') }}</strong>
                    <span class="block">» {{ $result->gpt_model }}</span>
                </li>
                <li>
                    <strong>{{ __('Token consumed') }}</strong>
                    <span class="block">» {{ \App\Helpers\Helper::NumberFormat($result->total_tokens) }}</span>
                </li>
            </ul>
        </div>
    @endif

    <x-dialog-modal wire:model="workbook_form_dialog">
        <x-slot name="title">{{ __('Workbook Title') }}</x-slot>
        <x-slot name="content">
            <x-input-secondary wire:model="workbook_title" class="w-full" placeholder="{{ __('Write your workbook title here...') }}" />
            <x-input-error for="title" class="mt-2"></x-input-error>
        </x-slot>
        <x-slot name="footer">
            <div class="flex justify-between w-full items-center">
                <span class="text-main-400 dark:text-main-600 hidden sm:block">{{ __('Press') }} <code>ESC</code> {{ __('to cancel') }}</span>
                <x-button-primary wire:click="save_to_workbook" class="max-w-[200px] w-full">{{ __('Save to Workbook') }}</x-button-primary>
            </div>
        </x-slot>
    </x-dialog-modal>

    <x-dialog-modal wire:model="gallery_form_dialog">
        <x-slot name="title">{{ __('Name') }}</x-slot>
        <x-slot name="content">
            <x-input-secondary wire:model="image_name" class="w-full" placeholder="{{ __('Write your image name here...') }}" />
        </x-slot>
        <x-slot name="footer">
            <div class="flex justify-between w-full items-center">
                <span class="text-main-400 dark:text-main-600 hidden sm:block">{{ __('Press') }} <code>ESC</code> {{ __('to cancel') }}</span>
                <x-button-primary wire:click="save_to_gallery" class="max-w-[200px] w-full">{{ __('Save to Gallery') }}</x-button-primary>
            </div>
        </x-slot>
    </x-dialog-modal>
</div>

<script>
</script>
