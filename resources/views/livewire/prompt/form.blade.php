<section>
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __($title) }}
        </x-mixed.page-title>
    </x-slot>

    <form wire:submit="save" class="py-7">
        <x-section>
            <x-slot name="title">
                {{ __('Prompt Information') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Provide information about your prompt') }}
            </x-slot>

            <x-slot name="form">
                    <div class="col-span-6">
                        <x-label value="{{ __('Prompt Title') }}" />
                        <x-input wire:model="form.title" type="text" class="mt-1 block w-full" />
                        <x-input-error for="form.title" class="mt-2" />
                    </div>
                    <div class="col-span-6">
                        <x-label value="{{ __('Prompt Description') }}" />
                        <x-editor-small wire:model="form.description" class="mt-1 bg-white dark:bg-slate-950 rounded-md" />
                        <x-input-error for="form.description" class="mt-2" />
                    </div>
            </x-slot>
        </x-section>

        <x-section-border />

        <x-section card class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('User Input') }}
            </x-slot>

            <x-slot name="description">
                {{ __('User will input to your prompt, and the result of the input can you use into your prompt editor') }}
            </x-slot>

            <x-slot name="form">
                <div class="col-span-6 flex flex-col gap-7">
                    <x-input-error for="form.input_name" class="mt-2" />
                    <x-input-error for="form.input_label" class="mt-2" />

                    @foreach($form->input_name as $index=>$name)
                        <div class="flex gap-5">
                            <div class="flex flex-col gap-4 items-center">
                                <span class="bg-slate-200 dark:bg-slate-950 rounded px-1">#{{ $index+1 }}</span>
                                <button wire:click="remove_input({{ $index }})" class="bg-red-200 dark:bg-red-800 hover:bg-red-300 dark:hover:bg-red-700 rounded px-2">&times;</button>
                            </div>
                            <div class="flex gap-4 flex-col flex-grow">
                                <div>
                                    <x-label value="{{ __('Name') }}" />
                                    <div x-data="{ text: '{{ $form->input_name[$index] }}', copied: false }" x-cloak class="flex gap-2 md:gap-5 flex-col md:flex-row md:items-center text-slate-500 font-medium">
                                        <x-input-secondary x-model="text" wire:model="form.input_name.{{ $index }}" type="text" class="mt-1 block w-full max-w-xs" />
                                        <button type="button"
                                                x-show="text.trim() !== ''"
                                                x-on:click="copyText('&lcub;&lcub; '+text+' &rcub;&rcub;'); copied=true;"
                                                x-on:blur="copied=false"
                                                class="flex items-center gap-2 cursor-pointer whitespace-nowrap">
                                            <span>
                                                &lcub;&lcub;
                                                <span x-text="text"></span>
                                                &rcub;&rcub;
                                            </span>
                                            <svg xmlns="http://www.w3.org/2000/svg" x-show="copied" class="text-green-500" viewBox="-5 -7 24 24" width="18" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" x-show="!copied" viewBox="-3 -2 24 24" width="15" fill="currentColor"><path d="M6 15H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3h3l3 3v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-3zm0-2V7a2 2 0 0 1 2-2h2V2H2v11h4zm8.172-6H8v11h8V8.828L14.172 7z"></path></svg>
                                        </button>
                                    </div>
                                    <x-input-error for="form.input_name.{{ $index }}" class="mt-2" />
                                </div>

                                <div>
                                    <x-label value="{{ __('Label') }}" />
                                    <x-input-secondary wire:model="form.input_label.{{ $index }}" type="text" class="mt-1 block w-full" />
                                    <x-input-error for="form.input_label.{{ $index }}" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        @if(count($form->input_name) > 1 && $index < count($form->input_name)-1)
                            <div class="bg-slate-100 dark:bg-slate-800 h-1 block -ml-6 -mr-6"></div>
                        @endif
                    @endforeach
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button-secondary wire:click="add_input" class="px-3">+ Add more input</x-button-secondary>
            </x-slot>
        </x-section>

        <x-section-border />

        <x-section class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('Prompt Editor') }}
            </x-slot>

            <x-slot name="description">
                This is where you construct your prompt, you can use the user input by wrapping it inside double curly bracket, <span class="whitespace-nowrap">example: &lcub;&lcub; subject &rcub;&rcub;</span>
            </x-slot>

            <x-slot name="form">
                <div class="col-span-6">
                    <x-textarea wire:model="form.prompt" rows="7" resize placeholder="Prompt example:&#10;&#10;I run a blog aimed at &lcub;&lcub; audience &rcub;&rcub; about &lcub;&lcub; topic &rcub;&rcub;. Come up with 10 ideas that I could write about on my blog. For each idea, suggest 3 different titles." class="block w-full" />
                    <x-input-error for="form.prompt" class="mt-2" />
                </div>
            </x-slot>
        </x-section>

        <x-section-border />

        <x-section class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('Prompt Tags') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Tags will enhance the discoverability of your prompt for other users') }}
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
                {{ __('Publish my Prompt') }}
            </x-slot>

            <x-slot name="description">
                {{ __('Are you ready to publish your prompt?') }}
            </x-slot>

            <x-slot name="plain">
                <div class="col-span-6">
                    <x-button-primary type="submit" size="lg" class="max-w-[200px] w-full">Save & Publish</x-button-primary>
                </div>
            </x-slot>
        </x-section>
    </form>
</section>
