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
                                <span class="bg-main-200 dark:bg-main-950 rounded px-1">#{{ $index+1 }}</span>
                                <button wire:click="remove_input({{ $index }})" class="bg-red-200 dark:bg-red-800 hover:bg-red-300 dark:hover:bg-red-700 rounded px-2">&times;</button>
                            </div>
                            <div class="flex gap-4 flex-col flex-grow">
                                <div>
                                    <x-label class="flex gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -3 24 24" width="20" fill="currentColor"><path d="M3.19 9.345a.97.97 0 0 1 1.37 0 .966.966 0 0 1 0 1.367l-2.055 2.052a1.932 1.932 0 0 0 0 2.735 1.94 1.94 0 0 0 2.74 0l4.794-4.787a.966.966 0 0 0 0-1.367.966.966 0 0 1 0-1.368.97.97 0 0 1 1.37 0 2.898 2.898 0 0 1 0 4.103l-4.795 4.787a3.879 3.879 0 0 1-5.48 0 3.864 3.864 0 0 1 0-5.47L3.19 9.344zm11.62-.69a.97.97 0 0 1-1.37 0 .966.966 0 0 1 0-1.367l2.055-2.052a1.932 1.932 0 0 0 0-2.735 1.94 1.94 0 0 0-2.74 0L7.962 7.288a.966.966 0 0 0 0 1.367.966.966 0 0 1 0 1.368.97.97 0 0 1-1.37 0 2.898 2.898 0 0 1 0-4.103l4.795-4.787a3.879 3.879 0 0 1 5.48 0 3.864 3.864 0 0 1 0 5.47L14.81 8.656z"></path></svg>
                                        <span>Hook Name</span>
                                    </x-label>
                                    <div x-data="{ text: '{{ $form->input_name[$index] }}', copied: false }" x-cloak class="flex gap-2 mt-1 md:gap-5 flex-col md:flex-row md:items-center text-main-500 font-medium">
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
                                    <span class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="20" fill="currentColor"><path d="M12.238 5.472L3.2 14.51l-.591 2.016 1.975-.571 9.068-9.068-1.414-1.415zM13.78 3.93l1.414 1.414 1.318-1.318a.5.5 0 0 0 0-.707l-.708-.707a.5.5 0 0 0-.707 0L13.781 3.93zm3.439-2.732l.707.707a2.5 2.5 0 0 1 0 3.535L5.634 17.733l-4.22 1.22a1 1 0 0 1-1.237-1.241l1.248-4.255 12.26-12.26a2.5 2.5 0 0 1 3.535 0z"></path></svg>
                                        User Input
                                    </span>

                                    <div class="grow mt-3">
                                        <x-input-secondary wire:model="form.input_label.{{ $index }}" placeholder="Label" type="text" class="block w-full" />
                                        <x-input-error for="form.input_label.{{ $index }}" class="mt-2" />
                                    </div>

                                    <div class="flex items-start gap-4 mt-3">
                                        <div>
                                            <div class="inline-block mt-1 rounded-md bg-main-300 dark:bg-main-800 border border-main-200 dark:border-main-800">
                                                <x-select wire:model="form.input_type.{{ $index }}">
                                                    <option value=""></option>
                                                    <option value="text">Text</option>
                                                    <option value="textarea">Textarea</option>
                                                    <option value="dropdown">Dropdown</option>
                                                </x-select>
                                            </div>
                                            <x-input-error for="form.input_type.{{ $index }}" class="mt-2" />
                                        </div>
                                        <div class="grow">
                                            <x-input-secondary wire:model="form.input_options.{{ $index }}" placeholder="" type="text" class="mt-1 block w-full" />
                                            <x-input-error for="form.input_options.{{ $index }}" class="mt-2" />
                                            <span class="mt-1 text-sm text-main-400 block text-right">dropdown options seperated by comma, eg: red, blue, green</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(count($form->input_name) > 1 && $index < count($form->input_name)-1)
                            <div class="bg-main-100 dark:bg-main-800 h-1 block -ml-6 -mr-6"></div>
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
