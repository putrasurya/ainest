<div class="py-7">

    <form wire:submit="update_workbook">
        <header class="flex justify-between items-center">
            <a wire:navigate href="{{ route('workbook') }}" class="text-md flex items-center gap-1 hover:text-accent-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="27" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
                <span>{{ __('Back') }}</span>
            </a>

            <div class="flex gap-7 items-center">
                <button type="submit" class="text-md flex items-center gap-1 hover:text-accent-600">
                    @if ($is_saved)
                        <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="20" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
                    <span class="hidden sm:block">{{ __('Save Workbook') }}</span>
                    <span class="sm:hidden">{{ __('Save') }}</span>
                </button>

                <button type="button" x-data="{ copied: false }" x-cloak @click="copyEditor('#workbook-editor .tiptap'); copied = true" class="text-md flex items-center gap-1 hover:text-accent-600">
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="copied" class="text-green-500" viewBox="-5 -7 24 24" width="20" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" x-show="!copied" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 15H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3h3l3 3v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-3zm0-2V7a2 2 0 0 1 2-2h2V2H2v11h4zm8.172-6H8v11h8V8.828L14.172 7z"></path></svg>
                    <span class="hidden md:inline">{{ __('Copy') }}</span>
                </button>

                @if (count($ext_buttons) > 0)
                    <x-dropdown>
                        <x-slot:trigger>
                            <button type='button' class="hover:text-accent-600 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -1 24 24" width="20" fill="currentColor"><path d="M2 8.654l2.813 2.822 6.332-6.35-2.814-2.823-6.332 6.35zm4.441 8.128l2.11-2.117a.993.993 0 0 1 1.408 0 1 1 0 0 1 0 1.411l-2.11 2.117a1 1 0 0 1 0 1.411L6.44 21.015a.993.993 0 0 1-1.407 0l-1.407-1.41a1 1 0 0 1 0-1.412l1.407-1.411a.993.993 0 0 1 1.407 0zm9.146-6.35l6.331-6.35-1.407-1.412-6.331 6.35c-.777-.78-.912-1.907-.302-2.52L19.406.956c.61-.612 1.735-.477 2.512.303l1.407 1.41c.778.78.913 1.909.302 2.52l-5.528 5.545c-.61.612-1.735.477-2.512-.303zm-.924 3.866L9.738 9.36l-.704.706 4.925 4.939.704-.706zm1.407 1.412l-.704.705 1.759 1.764c.194.195.51.195.703 0a.5.5 0 0 0 0-.705L16.07 15.71zM2.06 5.77a1.5 1.5 0 0 1 .291-1.704l1.407-1.41a1.49 1.49 0 0 1 1.699-.293L6.924.892a1.986 1.986 0 0 1 2.814 0l2.814 2.823a2 2 0 0 1 0 2.822l-1.407 1.411 8.09 8.114a2.5 2.5 0 0 1 0 3.528 2.482 2.482 0 0 1-3.517 0l-8.09-8.114-1.408 1.411c-.777.78-2.037.78-2.814 0L.592 10.065a2 2 0 0 1 0-2.823l1.467-1.47z"></path></svg>
                                <span class="hidden md:inline">Tools</span>
                            </button>
                        </x-slot:trigger>

                        <x-slot:content>
                            @foreach ($ext_buttons as $classmethod => $label)
                            <button type='button' class="w-full px-2 py-1 hover:bg-main-100 hover:dark:bg-main-900" wire:click="invoke_button_tool('{{ $classmethod }}')">{{ $label }}</button>
                            @endforeach
                        </x-slot:content>
                    </x-dropdown>
                @endif
            </div>
        </header>

        <div class="mt-7">
            <div>
                <div class="flex items-center">
                    <x-input wire:model="form.title" placeholder="{{ __('Workbook Title') }}" type="text" class="mt-1 block w-full max-w-2xl" />
                    <livewire:workbook.button-bookmark wire:key="{{$workbook->id}}" :workbook_id="$workbook->id" :bookmarked="$workbook->bookmarked" />
                </div>
                <x-input-error for="form.title" class="mt-2" />
            </div>

            <x-editor-large wire:model="form.content" class="mt-5" id="workbook-editor">
                <x-slot name="buttons">
                    <span class="hidden sm:flex text-main-400 flex items-center gap-1">
                        <span>{{ __('Last update at') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M11 9h4a1 1 0 0 1 0 2h-5a1 1 0 0 1-1-1V4a1 1 0 1 1 2 0v5zm-1 11C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"></path></svg>
                        <span>{{ $workbook->created_at_long }}</span>
                    </span>
                </x-slot>
            </x-editor-large>
        </div>

        <div class="mt-5 text-right w-full flex justify-end pr-5">
            <button wire:click="toggle_delete_modal" class="text-md flex items-center gap-1 text-red-500 hover:text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 2V1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-.133l-.68 10.2a3 3 0 0 1-2.993 2.8H5.826a3 3 0 0 1-2.993-2.796L2.137 7H2a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h4zm10 2H2v1h14V4zM4.141 7l.687 10.068a1 1 0 0 0 .998.932h6.368a1 1 0 0 0 .998-.934L13.862 7h-9.72zM7 8a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm4 0a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1z"></path></svg>
                <span>{{ __('Delete Workbook') }}</span>
            </button>

        </div>
    </form>

    @if (!is_null($workbook->prompt->id))
        <footer class="justify-center mt-7">
            <h3 class="text-lg mb-3"># {{ __('AI used') }}</h3>
            <livewire:prompt.card :prompt="$workbook->prompt" class="max-w-sm" />
        </footer>
    @endif

    {{--TODO: use cancel button instead of esc--}}
    <x-dialog-modal wire:model="delete_modal">
        <x-slot:title>{{ __('Delete Confirmation') }}</x-slot:title>
        <x-slot:content>
            <p><strong>{{ __('Workbook:') }}</strong> {{ $workbook->title }}</p>
            <span class="text-red-500">{{ __('Your action cannot be undone, continue deletion?') }}</span>
        </x-slot:content>
        <x-slot:footer>
            <div class="flex justify-between w-full items-center">
                <span class="text-main-400 hidden sm:block">{{ __('Press') }} <code>ESC</code> {{ __('to cancel') }}</span>
                <x-button-danger wire:click="delete_workbook" class="text-red-500 hover:text-red-700">{{ __('Delete Workbook') }}</x-button-danger>
            </div>
        </x-slot:footer>
    </x-dialog-modal>
</div>
