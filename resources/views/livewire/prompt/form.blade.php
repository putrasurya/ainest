<section>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __($title) }}
        </h2>
    </x-slot>

    <form wire:submit="save" class="py-7 sm:px-6">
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
                        <x-input wire:model="form.title" type="text" class="mt-1 block w-full" autocomplete="prompt_title" />
                        <x-input-error for="form.title" class="mt-2" />
                    </div>
                    <div class="col-span-6">
                        <x-label value="{{ __('Prompt Description') }}" />
                        <x-editor-small wire:model="form.description" class="mt-1" />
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
                                <span class="bg-slate-200 rounded px-1">#{{ $index+1 }}</span>
                                <button wire:click="remove_input({{ $index }})" class="bg-red-200 hover:bg-red-300 rounded px-2">&times;</button>
                            </div>
                            <div class="flex gap-4 flex-col flex-grow">
                                <div>
                                    <x-label value="{{ __('Name') }}" />
                                    <x-input-secondary wire:model="form.input_name.{{ $index }}" type="text" class="mt-1 block w-full max-w-xs" autocomplete="input_name" />
                                    <x-input-error for="form.input_name.{{ $index }}" class="mt-2" />
                                </div>
                                <div>
                                    <x-label value="{{ __('Label') }}" />
                                    <x-input-secondary wire:model="form.input_label.{{ $index }}" type="text" class="mt-1 block w-full" autocomplete="input_label" />
                                    <x-input-error for="form.input_label.{{ $index }}" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        @if(count($form->input_name) > 1 && $index < count($form->input_name)-1)
                            <div class="bg-slate-100 h-1 block -ml-6 -mr-6"></div>
                        @endif
                    @endforeach
                </div>
            </x-slot>

            <x-slot name="actions">
                <button wire:click="add_input" class="bg-slate-200 hover:bg-slate-300 py-2 px-3 rounded-md">+ Add more input</button>
            </x-slot>
        </x-section>

        <x-section-border />

        <x-section class="mt-7 sm:mt-0">
            <x-slot name="title">
                {{ __('Prompt Editor') }}
            </x-slot>

            <x-slot name="description">
                {!! __('This is where you construct your prompt, you can use the user input by mark it wrap it inside double curly bracket, example: &lcub;&lcub; subject &rcub;&rcub;') !!}
            </x-slot>

            <x-slot name="form">
                <div class="col-span-6">
                    <x-textarea wire:model="form.prompt" class="block w-full" rows="7" />
                    <x-input-error for="form.prompt" class="mt-2" />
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
                    <button type="submit" class="block w-full sm:max-w-[250px] bg-slate-200 hover:bg-slate-300 p-3 rounded">Save & Publish</button>
                </div>
            </x-slot>
        </x-section>
    </form>
</section>
