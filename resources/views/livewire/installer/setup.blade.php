<div>
    <header class="flex items-center justify-between mb-9">
        <figure>
            <img class="h-10" src="{{ url('images/desktop_light.svg') }}" alt="{{ __('AiNest Installer') }}">
        </figure>
        <div class="flex gap-3">
            @foreach ($steps as $key => $step)
                @if ($key === $index)
                    <a class="text-xl text-main-500 bg-main-100 rounded-full text-center w-auto px-2 pr-5 h-9 relative whitespace-nowrap flex gap-3 items-center">
                        <span class="text-2xl text-white font-bold rounded-full w-6 h-6 bg-accent-500">{{ 1+$key }}</span>
                        <small>{{ $step }}</small>
                    </a>
                @else
                    <a class="text-xl text-main-500 bg-main-100 rounded-full w-9 h-9 relative whitespace-nowrap flex gap-3 items-center justify-center">{{ 1+$key }}</a>
                @endif
            @endforeach
        </div>
    </header>

    <div class="p-10 bg-white rounded-2xl">
        @if (0 === $index)
            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('Required PHP Modules') }}
            </header>
            <div class="grid grid-cols-3 gap-5">
                @foreach ($mod_availabilities as $mod => $available)
                <div wire:key="{{ $mod }}" class="flex gap-3 items-center">
                    <span class="col-span-1">
                        @if ($available)
                            <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                        @else
                            <svg class="text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="24" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                        @endif
                    </span>
                    <span class="col-span-1">{{ $mod }}</span>
                </div>
                @endforeach

                <x-box-slate class="col-span-3 mt-3">
                    {{ __('If you are not sure how to install PHP modules, please contact your hosting provider for assistance.') }}
                    {{ __('If all the required PHP modules are available, click the "Next" button to continue.') }}
                </x-box-slate>
            </div>
        @endif

        @if (1 === $index)
            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('Database') }}
            </header>
            <div class="grid grid-cols-6 gap-5">
                <div class="col-span-2">
                    <x-label>{{ __('Host') }}</x-label>
                    <x-input-secondary wire:model="db_host" class="w-full mt-1" />
                    <x-input-error for="db_host" class="mt-1" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Port') }}</x-label>
                    <x-input-secondary wire:model="db_port" class="w-full mt-1" />
                    <x-input-error for="db_port" class="mt-1" />
                </div>
                <div class="col-span-3">
                    <x-label>{{ __('Database Name') }}</x-label>
                    <x-input-secondary wire:model="db_schema" class="w-full mt-1" />
                    <x-input-error for="db_schema" class="mt-1" />
                </div>
                <div class="col-span-2">
                    <x-label>{{ __('Username') }}</x-label>
                    <x-input-secondary wire:model="db_username" class="w-full mt-1" />
                    <x-input-error for="db_username" class="mt-1" />
                </div>
                <div class="col-span-2">
                    <x-label>{{ __('Password') }}</x-label>
                    <x-input-secondary wire:model="db_password" class="w-full mt-1" type="password" />
                    <x-input-error for="db_password" class="mt-1" />
                </div>
                <div class="col-span-2 justify-self-start">
                    <x-button wire:click="validate_and_test_connection" class="mt-7">{{ __('Test Connection') }}</x-button>
                </div>
            </div>
        @endif

        @if (2 === $index)
            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('Admin Account') }}
            </header>
            <div class="col-span-6 grid grid-cols-2 gap-5">
                <div class="col-span-2">
                    <x-label>{{ __('Admin Email') }}</x-label>
                    <x-input-secondary class="w-full mt-2" type="email" wire:model="admin_email" />
                    <x-input-error class="mt-1" for="admin_email" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Username') }}</x-label>
                    <x-input-secondary class="w-full mt-2" wire:model="admin_username" />
                    <x-input-error class="mt-1" for="admin_username" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Full Name') }}</x-label>
                    <x-input-secondary class="w-full mt-2" wire:model="admin_name" />
                    <x-input-error class="mt-1" for="admin_name" />
                </div>
                <div class="col-span-1 sm:col-span-1">
                    <x-label>{{ __('Password') }}</x-label>
                    <x-input-secondary type="password" class="w-full mt-2" type="password" wire:model="password" />
                    <x-input-error class="mt-1" for="password" />
                </div>
                <div class="col-span-1 sm:col-span-1">
                    <x-label>{{ __('Confirm Password') }}</x-label>
                    <x-input-secondary type="password" class="w-full mt-2" type="password" wire:model="password_confirmation" />
                    <x-input-error class="mt-1" for="password_confirmation" />
                </div>
            </div>
        @endif

        @if (3 === $index)
            <section>
                <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                    <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                    {{ __('OpenAI Setup') }}
                </header>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label>{{ __('API Token') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="openai_api_token" />
                        <x-input-error class="mt-1" for="openai_api_token" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Organization') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="openai_organization" />
                        <x-input-error class="mt-1" for="openai_organization" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Timeout') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="number" wire:model="openai_timeout" />
                        <x-input-error class="mt-1" for="openai_timeout" />
                    </div>
                </div>

                <hr class="my-10" />

                <header class="mb-10 text-xl text-main-500 flex gap-4 items-center">
                    <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                    {{ __('Model & Image Token Cost') }}
                </header>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Text Model (Content Generator)') }}</x-label>
                        <x-select wire:model="gpt_text_model" class="w-full mt-2">
                            <option value="gpt-4-vision-preview">{{ __('GPT 4 Vision (Preview)') }}</option>
                            <option value="gpt-4">{{ __('GPT 4') }}</option>
                            <option value="gpt-3.5-turbo">{{ __('GPT 3.5 Turbo') }}</option>
                        </x-select>
                        <x-input-error class="mt-1" for="gpt_text_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Chat Model (AI Assistant)') }}</x-label>
                        <x-select wire:model="gpt_chat_model" class="w-full mt-2">
                            <option value="gpt-4">GPT 4</option>
                            <option value="gpt-3.5-turbo">GPT 3.5 Turbo</option>
                        </x-select>
                        <x-input-error class="mt-1" for="gpt_chat_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Image Model (Image Generator)') }}</x-label>
                        <x-select wire:model="gpt_image_model" class="w-full mt-2">
                            <option value="dall-e-2">DALL-E 2</option>
                            <option value="dall-e-3">DALL-E 3</option>
                        </x-select>
                        <x-input-error class="mt-1" for="gpt_image_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 256x256') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_256x256" class="w-full mt-2" />
                        <x-input-error class="mt-1" for="token_image_256x256" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 512x512') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_512x512" class="w-full mt-2" />
                        <x-input-error class="mt-1" for="token_image_512x512" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 1024x1024') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_1024x1024" class="w-full mt-2" />
                        <x-input-error class="mt-1" for="token_image_1024x1024" />
                    </div>
                </div>
            </section>
        @endif

        @if (4 === $index)
            <section>
                <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                    <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                    {{ __('SMTP Email Sender Setup') }}
                </header>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label>{{ __('Host') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="smtp_host" />
                        <x-input-error class="mt-1" for="smtp_host" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Port') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="smtp_port" />
                        <x-input-error class="mt-1" for="smtp_port" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Username') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="smtp_username" />
                        <x-input-error class="mt-1" for="smtp_username" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Password') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="smtp_password" />
                        <x-input-error class="mt-1" for="smtp_password" />
                    </div>
                </div>
                <div class="px-4 py-2 bg-yellow-50 border border-yellow-400 text-yellow-700 rounded-lg mt-7">
                    {{ __('While this step isn\'t essential and you have the option to bypass it, you can manually configure your SMTP account by simply editing the .ENV file found in your /laravel installation folder.') }}
                </div>
            </section>
        @endif

        @if (5 === $index)
            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('App Name, App Url & Color Schema') }}
            </header>
            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-1">
                    <x-label>{{ __('App Name') }}</x-label>
                    <x-input-secondary wire:model="app_name" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="app_name" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('App Url') }}</x-label>
                    <x-input-secondary wire:model="app_url" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="app_url" />
                </div>
                <div class="col-span-2 grid grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label for="main_color">{{ __('Main Color') }}</x-label>
                        <x-select wire:model="main_color" class="w-full mt-2">
                            <option value="slate">{{ __('Slate') }}</option>
                            <option value="gray">{{ __('Gray') }}</option>
                            <option value="zinc">{{ __('Zinc') }}</option>
                            <option value="neutral">{{ __('Neutral') }}</option>
                            <option value="stone">{{ __('Stone') }}</option>
                        </x-select>
                        <x-input-error class="mt-1" for="main_color" />
                    </div>
                    <div class="col-span-1">
                        <x-label for="accent_color">{{ __('Accent Color') }}</x-label>
                        <x-select wire:model="accent_color" class="w-full mt-2">
                            <option value="red">{{ __('Slate') }}</option>
                            <option value="orange">{{ __('Orange') }}</option>
                            <option value="amber">{{ __('Amber') }}</option>
                            <option value="yellow">{{ __('Yellow') }}</option>
                            <option value="lime">{{ __('Lime') }}</option>
                            <option value="green">{{ __('Green') }}</option>
                            <option value="emerald">{{ __('Emerald') }}</option>
                            <option value="teal">{{ __('Teal') }}</option>
                            <option value="cyan">{{ __('Cyan') }}</option>
                            <option value="sky">{{ __('Sky') }}</option>
                            <option value="blue">{{ __('Blue') }}</option>
                            <option value="indigo">{{ __('Indigo') }}</option>
                            <option value="violet">{{ __('Violet') }}</option>
                            <option value="purple">{{ __('Purple') }}</option>
                            <option value="fuchsia">{{ __('Fuchsia') }}</option>
                            <option value="pink">{{ __('Pink') }}</option>
                            <option value="rose">{{ __('Rose') }}</option>
                        </x-select>
                    </div>
                </div>
            </div>

            <hr class="my-10" />

            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('New User Initial Token') }}
            </header>
            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-1">
                    <x-label>{{ __('Token For New User') }}</x-label>
                    <x-input-secondary wire:model="new_user_initial_token" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="new_user_initial_token" />
                </div>
            </div>

            <hr class="my-10" />

            <header class="mb-10 -mt-2 text-xl text-main-500 flex gap-4 items-center">
                <span class="w-4 h-4 bg-accent-500 rounded-full"></span>
                {{ __('Number & Currency') }}
            </header>
            <div class="col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="col-span-1">
                    <x-label>{{ __('Currency Code') }}</x-label>
                    <x-input-secondary wire:model="currency_code" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="currency_code" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Currency Symbol') }}</x-label>
                    <x-input-secondary wire:model="currency_symbol" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="currency_symbol" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Thousands Separator') }}</x-label>
                    <x-input-secondary wire:model="thousands_separator" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="thousands_separator" />
                </div>
                <div class="col-span-1">
                    <x-label>{{ __('Decimal Separator') }}</x-label>
                    <x-input-secondary wire:model="decimal_separator" class="w-full mt-2" />
                    <x-input-error class="mt-1" for="decimal_separator" />
                </div>
            </div>
        @endif
    </div>

    @if ($box_show)
        @if ($box_error)
            <div class="my-8 py-3 px-5 bg-red-50 border border-red-400 text-red-800 rounded-lg">
                {{ $box_text }}
            </div>
        @else
            <div class="my-8 py-3 px-5 bg-green-50 border border-green-400 text-green-800 rounded-lg">
                {{ $box_text }}
            </div>
        @endif
    @endif

    @if ($installing)
        <div class="my-8 py-3 px-5 bg-orange-50 border border-orange-400 text-orange-800 rounded-lg">
            <header class="w-full grow font-bold text-red-500">{{ __('Do not close or refresh the browser. Installation is in progress.') }}</header>
            <div class="flex gap-3 mt-5">
                <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="18" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                <span>{{ $installing_status }}</span>
            </div>
        </div>
    @endif

    @if (!$installing)
        <footer class="flex justify-between items-center mt-8">
            <x-button-secondary wire:click="prev" type="button" class="pr-7">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
                {{ __('Previous') }}
            </x-button-secondary>
            <span wire:loading class="animate-spin">
                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="24" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                </span>
            <x-button-primary wire:click="next" type="button" class="pl-7">
                {{ count($steps)-1 === $index ? __('Start Installation') : __('Next') }}
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M10.586 5.657l-3.95-3.95A1 1 0 0 1 8.05.293l5.657 5.657a.997.997 0 0 1 0 1.414L8.05 13.021a1 1 0 1 1-1.414-1.414l3.95-3.95H1a1 1 0 1 1 0-2h9.586z"></path></svg>
            </x-button-primary>
        </footer>
    @endif
</div>
