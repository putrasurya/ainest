@props(['form','appx_prompt_token_size'])

<div>
    <x-section card class="mt-7 sm:mt-0">
        <x-slot name="title">
            {{ __('AI Agent Name') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Give your AI a name') }}
        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 flex flex-col gap-7">
                <x-input-secondary wire:model="form.ai_agent_name" placeholder="{{ __('Agent Name') }}" type="text" class="block w-full" />
                <x-input-error for="form.ai_agent_name" class="mt-2" />
            </div>
        </x-slot>
    </x-section>

    <x-section-border />

    <x-section card class="mt-7 sm:mt-0">
        <x-slot name="title">
            {{ __('Pre-set Conversations') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Establish pre-set conversations for the AI. When a user interacts with the AI, these messages will be the first to be sent to the AI') }}
        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 flex flex-col gap-7">
                <x-input-error for="form.chat_training_set_roles" class="mt-2" />
                <x-input-error for="form.chat_training_set_contents" class="mt-2" />

                @foreach($form->chat_training_set_roles as $index=>$name)
                    <div wire:key="user-input-{{ $index }}" class="flex items-start gap-3">
                        <span class="mt-2 bg-main-200 dark:bg-main-950 rounded px-1">#{{ $index+1 }}</span>
                        <div class="flex gap-4 flex-col flex-grow">
                            <div class="flex items-start gap-4">
                                <div class="max-w-3xl">
                                    <div class="inline-block rounded-md bg-main-300 dark:bg-main-800 border border-main-200 dark:border-main-800">
                                        <x-select wire:model="form.chat_training_set_roles.{{ $index }}">
                                            <option value="system">{{ __('Role: System') }}</option>
                                            <option value="user">{{ __('Role: User') }}</option>
                                            <option value="assistant">{{ __('Role: Assistant') }}</option>
                                        </x-select>
                                    </div>
                                    <x-input-error for="form.chat_training_set_roles.{{ $index }}" class="mt-2" />
                                </div>
                                <div class="grow">
                                    <x-input-secondary wire:model="form.chat_training_set_contents.{{ $index }}" placeholder="" type="text" class="block w-full" />
                                    <x-input-error for="form.chat_training_set_contents.{{ $index }}" class="mt-2" />
                                </div>
                            </div>
                        </div>
                        @if (count($form->chat_training_set_roles) > 1)
                            <button type="button" wire:click="remove_training({{ $index }})" class="mt-2 bg-red-200 dark:bg-red-800 hover:bg-red-300 dark:hover:bg-red-700 rounded px-2">&times;</button>
                        @endif
                    </div>

                    @if(count($form->chat_training_set_roles) > 1 && $index < count($form->chat_training_set_roles)-1)
                        <div class="bg-main-100 dark:bg-main-800 h-1 block -ml-6 -mr-6"></div>
                    @endif
                @endforeach
            </div>
        </x-slot>

        <x-slot name="actions">
            <div class="w-full flex justify-between items-center">
                <!-- <div class="text-sm mt-2">
                    <span class="font-serif">
                        <em>{{ __('Appx Training Token size') }}</em> ≈ {{ \App\Helpers\Helper::NumberFormat($appx_prompt_token_size) }} 
                    </span>
                </div> -->
                <x-button-secondary wire:click="add_training" class="px-3">{{ __('+ Add More') }}</x-button-secondary>
            </div>
        </x-slot>
    </x-section>
</div>
