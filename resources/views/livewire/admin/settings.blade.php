<div class="py-7 pb-12">
    <x-slot:header>
        <x-mixed.page-title>{{ __('Settings') }}</x-mixed.page-title>
    </x-slot:header>

    <form wire:submit="save_theme">
        <x-section card>
            <x-slot:title>{{ __('Theme') }}</x-slot:title>
            <x-slot:description>{{ __('Setup app main and accent color') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-3">
                    <x-label for="main_color">{{ __('Main Color') }}</x-label>
                    <x-select wire:model="main_color" class="w-full mt-2">
                        <option value="slate">{{ __('Slate') }}</option>
                        <option value="gray">{{ __('Gray') }}</option>
                        <option value="zinc">{{ __('Zinc') }}</option>
                        <option value="neutral">{{ __('Neutral') }}</option>
                        <option value="stone">{{ __('Stone') }}</option>
                    </x-select>
                    <x-input-error for="main_color" />
                </div>
                <div class="col-span-3">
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
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">{{ __('Save Theme') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_logo_and_background">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Logo & Background') }}</x-slot:title>
            <x-slot:description>{{ __('Customize app logos for individual platforms and themes, along with setting up authentication background images.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label for="desktop_logo_light">{{ __('Desktop Logo (Light Mode)') }}</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_light->temporaryUrl() }}" alt="{{ __('App desktop logo light mode') }}">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_light }}" alt="{{ __('App desktop logo light mode') }}">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="desktop_logo_dark">{{ __('Desktop Logo (Dark Mode)') }}</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_dark->temporaryUrl() }}" alt="{{ __('App desktop logo dark mode') }}">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_dark }}" alt="{{ __('App desktop logo dark mode') }}">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_light">{{ __('Mobile Logo (Light Mode)') }}</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_light->temporaryUrl() }}" alt="{{ __('App mobile logo light mode') }}">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_light }}" alt="{{ __('App mobile logo light mode') }}">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_dark">{{ __('Mobile Logo (Dark Mode)') }}</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_dark->temporaryUrl() }}" alt="{{ __('App mobile logo dark mode') }}">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_dark }}" alt="{{ __('App mobile logo dark mode') }}">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="authentication_background">{{ __('Authentication Background Image') }}</x-label>
                        <x-input-secondary type="file" wire:model="file_authentication_background" class="mt-2 p-2" />
                        <x-input-error for="file_authentication_background" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_authentication_background)
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $file_authentication_background->temporaryUrl() }}" alt="{{ __('Auth background image') }}">
                        @else
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $url_authentication_background }}" alt="{{ __('Auth background image') }}">
                        @endif
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_landing_page">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Landing Page') }}</x-slot:title>
            <x-slot:description>{{ __('Settings for Landing Page') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 flex flex-col gap-5">
                    <div>
                        <label class="flex gap-3 items-center">
                            <input type="checkbox" wire:model="landing_page_is_login_page">
                            <span>{{ __('Use login page as Landing page') }}</span>
                        </label>
                    </div>
                    <div>
                        <x-label>{{ __('Custom landing page blade path file') }}</x-label>
                        <x-input-secondary wire:model="landing_page_custom_path" class="w-full mt-2" />
                        <x-input-error for="landing_page_custom_path" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['landing_page'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_number_and_format">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Number & Currency') }}</x-slot:title>
            <x-slot:description>{{ __('Configure currency, numbers, and formatting. Updates to currency codes or symbols will be applied to new user plans. The currency of user plans is persistent, ensuring it does not impact the existing currency of active user plans') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label>{{ __('Currency Code') }}</x-label>
                        <x-input-secondary wire:model="currency_code" class="w-full mt-2" />
                        <x-input-error for="currency_code" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Currency Symbol') }}</x-label>
                        <x-input-secondary wire:model="currency_symbol" class="w-full mt-2" />
                        <x-input-error for="currency_symbol" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Thousands Separator') }}</x-label>
                        <x-input-secondary wire:model="thousands_separator" class="w-full mt-2" />
                        <x-input-error for="thousands_separator" />
                    </div>
                    <div class="col-span-1">
                        <x-label>{{ __('Decimal Separator') }}</x-label>
                        <x-input-secondary wire:model="decimal_separator" class="w-full mt-2" />
                        <x-input-error for="decimal_separator" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['number_and_currency'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_payment_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Payment Channel') }}</x-slot:title>
            <x-slot:description>{{ __('Configure payment channels, instances, and API keys for payments.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Payment Channel') }}</x-label>
                        <x-input-secondary class="w-full mt-2" readonly="readonly" value="{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::PaymentChannelName) }}" />
                    </div>
                    <div class="col-span-2">
                        <x-label>{{ __('Payment Instance Path') }}</x-label>
                        <x-input-secondary class="w-full mt-2" readonly="readonly" value="{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::PaymentChannelInstance) }}" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Public Key') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="payment_channel_pk" />
                        <x-input-error for="payment_channel_pk" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Secret Key') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="payment_channel_sk" />
                        <x-input-error for="payment_channel_sk" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['payment_setting'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>


    <x-section-border />

    <form wire:submit="save_openai_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('OpenAI') }}</x-slot:title>
            <x-slot:description>{{ __('OpenAI API key, organization and timeout settings') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2">
                        <x-label>{{ __('API Token') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="openai_api_token" />
                        <x-input-error for="openai_api_token" />
                    </div>
                    <div class="col-span-2">
                        <x-label>{{ __('Organization') }}</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="openai_organization" />
                        <x-input-error for="openai_organization" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Timeout') }}</x-label>
                        <x-input-secondary class="w-full mt-2" type="number" wire:model="openai_timeout" />
                        <x-input-error for="openai_timeout" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['openai_setting'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_ai_model_and_token">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('GPT Model & Image Token') }}</x-slot:title>
            <x-slot:description>{{ __('Select the GPT model of your choice and configure the cost settings for the AI image generator.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Text Model (Content Generator)') }}</x-label>
                        <x-select wire:model="gpt_text_model" class="w-full mt-2">
                            <option value="gpt-4">{{ __('GPT 4') }}</option>
                            <option value="gpt-3.5-turbo">{{ __('GPT 3.5 Turbo') }}</option>
                        </x-select>
                        <x-input-error for="gpt_text_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Chat Model (AI Assistant)') }}</x-label>
                        <x-select wire:model="gpt_chat_model" class="w-full mt-2">
                            <option value="gpt-4">{{ __('GPT 4') }}</option>
                            <option value="gpt-3.5-turbo">{{ __('GPT 3.5 Turbo') }}</option>
                        </x-select>
                        <x-input-error for="gpt_chat_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 256x256') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_256x256" class="w-full mt-2" />
                        <x-input-error for="token_image_256x256" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 512x512') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_512x512" class="w-full mt-2" />
                        <x-input-error for="token_image_512x512" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Token cost for image 1024x1024') }}</x-label>
                        <x-input-secondary type="number" wire:model="token_image_1024x1024" class="w-full mt-2" />
                        <x-input-error for="token_image_1024x1024" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['ai_model_and_token_setting'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>



    <x-section-border />

    <form wire:submit="save_new_user_initial_token">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('New User Initial Token') }}</x-slot:title>
            <x-slot:description>{{ __('Every time a new user joins, they will receive an initial token to access the AI based on this configuration.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Initial Token for New User') }}</x-label>
                        <x-input-secondary type="number" wire:model="new_user_initial_token" class="w-full mt-2" />
                        <x-input-error for="new_user_initial_token" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['new_user_initial_token'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>
</div>
