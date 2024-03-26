@props(['ai_type', 'is_update' => false])

<div>
    <x-section class="mt-7 sm:mt-0">
        <x-slot name="title">
            {{ __('AI Type') }}
        </x-slot>

        <x-slot name="description">
            {{ __('What kind of AI you want to make') }}
        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 grid grid-cols-2 md:grid-cols-6 xl:grid-cols-8 gap-4">
                @if ($is_update)
                    @if ($ai_type === \App\Enums\AiTypeEnum::Text)
                        <div class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="18" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
                                {{ __('Text') }}
                            </span>
                            <small class="truncate">{{ __('AI Content Generator') }}</small>
                        </div>
                    @endif

                    @if ($ai_type === \App\Enums\AiTypeEnum::Chat)
                        <div class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="18" fill="currentColor"><path d="M5.978 14.969a.38.38 0 0 1 .002-.033l-.002.033zm.001-.167a1.36 1.36 0 0 0 .001.003v-.003zm.04 1.9c2.678-2.462 3.007-2.656 3.793-2.734C13.364 13.615 16 11.01 16 8.004c0-3.26-3.085-6.003-7-6.003S2 4.745 2 8.004c0 1.893 1.175 3.767 3.054 4.957.783.495.958 1.117.941 1.778a2.548 2.548 0 0 1-.009.15c.022.33.032.92.033 1.814zm3.99-.743c-.185.018-1.625 1.276-4.32 3.774a1 1 0 0 1-1.68-.742c.02-2.362.011-3.709-.024-4.04-.018-.173.032-.28 0-.3C1.708 13.212 0 10.775 0 8.005 0 3.584 4.03 0 9 0s9 3.584 9 8.004c0 4.117-3.495 7.509-7.99 7.955z"></path><circle cx="12" cy="8" r="2"></circle><circle cx="6" cy="8" r="2"></circle></svg>
                                {{ __('Assistant') }}
                            </span>
                            <small class="truncate">{{ __('Chatting AI Assistant') }}</small>
                        </div>
                    @endif

                    @if ($ai_type === \App\Enums\AiTypeEnum::Image)
                        <div class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="18" fill="currentColor"><path d="M18 8.503V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3.504l4.39-7.322a3 3 0 0 1 4.69-.582L18 8.503zm0 2.823l-3.828-3.814a1 1 0 0 0-1.563.195L8.836 14H17a1 1 0 0 0 1-1v-1.674zM3 0h14a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm3 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                                {{ __('Image') }}
                            </span>
                            <small class="truncate">{{ __('AI Image Generator') }}</small>
                        </div>
                    @endif
                @else
                    @if ($ai_type === \App\Enums\AiTypeEnum::Text)
                        <x-button-primary wire:click="set_ai_type('text')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="18" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
                                {{ __('Text') }}
                            </span>
                            <small class="truncate">{{ __('AI Content Generator') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('text')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-primary>
                    @else
                        <x-button-secondary wire:click="set_ai_type('text')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="18" fill="currentColor"><path d="M3 0h10a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm0 2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3zm2 1h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2zm0 12h2a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2zm0-4h6a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2z"></path></svg>
                                {{ __('Text') }}
                            </span>
                            <small class="truncate">{{ __('AI Content Generator') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('text')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-secondary>
                    @endif

                    @if ($ai_type === \App\Enums\AiTypeEnum::Chat)
                        <x-button-primary wire:click="set_ai_type('chat')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="18" fill="currentColor"><path d="M5.978 14.969a.38.38 0 0 1 .002-.033l-.002.033zm.001-.167a1.36 1.36 0 0 0 .001.003v-.003zm.04 1.9c2.678-2.462 3.007-2.656 3.793-2.734C13.364 13.615 16 11.01 16 8.004c0-3.26-3.085-6.003-7-6.003S2 4.745 2 8.004c0 1.893 1.175 3.767 3.054 4.957.783.495.958 1.117.941 1.778a2.548 2.548 0 0 1-.009.15c.022.33.032.92.033 1.814zm3.99-.743c-.185.018-1.625 1.276-4.32 3.774a1 1 0 0 1-1.68-.742c.02-2.362.011-3.709-.024-4.04-.018-.173.032-.28 0-.3C1.708 13.212 0 10.775 0 8.005 0 3.584 4.03 0 9 0s9 3.584 9 8.004c0 4.117-3.495 7.509-7.99 7.955z"></path><circle cx="12" cy="8" r="2"></circle><circle cx="6" cy="8" r="2"></circle></svg>
                                {{ __('Assistant') }}
                            </span>
                            <small class="truncate">{{ __('AI Chatting Assistant') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('chat')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-primary>
                    @else
                        <x-button-secondary wire:click="set_ai_type('chat')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="18" fill="currentColor"><path d="M5.978 14.969a.38.38 0 0 1 .002-.033l-.002.033zm.001-.167a1.36 1.36 0 0 0 .001.003v-.003zm.04 1.9c2.678-2.462 3.007-2.656 3.793-2.734C13.364 13.615 16 11.01 16 8.004c0-3.26-3.085-6.003-7-6.003S2 4.745 2 8.004c0 1.893 1.175 3.767 3.054 4.957.783.495.958 1.117.941 1.778a2.548 2.548 0 0 1-.009.15c.022.33.032.92.033 1.814zm3.99-.743c-.185.018-1.625 1.276-4.32 3.774a1 1 0 0 1-1.68-.742c.02-2.362.011-3.709-.024-4.04-.018-.173.032-.28 0-.3C1.708 13.212 0 10.775 0 8.005 0 3.584 4.03 0 9 0s9 3.584 9 8.004c0 4.117-3.495 7.509-7.99 7.955z"></path><circle cx="12" cy="8" r="2"></circle><circle cx="6" cy="8" r="2"></circle></svg>
                                {{ __('Assistant') }}
                            </span>
                            <small class="truncate">{{ __('AI Chatting Assistant') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('chat')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-secondary>
                    @endif

                    @if ($ai_type === \App\Enums\AiTypeEnum::Image)
                        <x-button-primary wire:click="set_ai_type('image')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="18" fill="currentColor"><path d="M18 8.503V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3.504l4.39-7.322a3 3 0 0 1 4.69-.582L18 8.503zm0 2.823l-3.828-3.814a1 1 0 0 0-1.563.195L8.836 14H17a1 1 0 0 0 1-1v-1.674zM3 0h14a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm3 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                                {{ __('Image') }}
                            </span>
                            <small class="truncate">{{ __('AI Image Generator') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('image')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-primary>
                    @else
                        <x-button-secondary wire:click="set_ai_type('image')" class="relative overflow-hidden col-span-2 gap-0 text-left items-center flex-col">
                            <span class="block font-medium flex gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="18" fill="currentColor"><path d="M18 8.503V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3.504l4.39-7.322a3 3 0 0 1 4.69-.582L18 8.503zm0 2.823l-3.828-3.814a1 1 0 0 0-1.563.195L8.836 14H17a1 1 0 0 0 1-1v-1.674zM3 0h14a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3zm3 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                                {{ __('Image') }}
                            </span>
                            <small class="truncate">{{ __('AI Image Generator') }}</small>
                            <div wire:loading.flex wire:target="set_ai_type('image')" class="absolute inset-0 bg-white/50 flex text-main-800 grow w-full justify-center items-center">
                                <span>
                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                            </div>
                        </x-button-secondary>
                    @endif
                @endif
            </div>

            @if (!$is_update)
            <div class="col-span-6 flex items-center gap-1.5">
                <div>
                    <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -3 24 24" width="18" fill="currentColor"><path d="M12.8 1.613l6.701 11.161c.963 1.603.49 3.712-1.057 4.71a3.213 3.213 0 0 1-1.743.516H3.298C1.477 18 0 16.47 0 14.581c0-.639.173-1.264.498-1.807L7.2 1.613C8.162.01 10.196-.481 11.743.517c.428.276.79.651 1.057 1.096zm-2.22.839a1.077 1.077 0 0 0-1.514.365L2.365 13.98a1.17 1.17 0 0 0-.166.602c0 .63.492 1.14 1.1 1.14H16.7c.206 0 .407-.06.581-.172a1.164 1.164 0 0 0 .353-1.57L10.933 2.817a1.12 1.12 0 0 0-.352-.365zM10 14a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm0-9a1 1 0 0 1 1 1v4a1 1 0 0 1-2 0V6a1 1 0 0 1 1-1z"></path></svg>
                </div>
                <small class="grow text-main-500">{{ __('Please be aware that you are only able to select the type of AI once. This option, once chosen, cannot be altered.') }}</small>
            </div>
            @endif
        </x-slot>
    </x-section>

    <x-section-border />
</div>
