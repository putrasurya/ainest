<div class="py-7 pb-12">
    <x-slot:header>
        <x-mixed.page-title>{{ __('Settings') }}</x-mixed.page-title>
    </x-slot:header>

    @if (\App\Helpers\Helper::IsSettingsLocked())
    <x-box-yellow class="mb-8">
        {{ __("Settings is locked. Please update your .ENV file to enable settings.") }}
    </x-box-yellow>
    @endif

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
                        <x-input-secondary type="file" accept="image/*" wire:model="file_desktop_logo_light" class="mt-2 p-2" />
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
                        <x-input-secondary type="file" accept="image/*" wire:model="file_desktop_logo_dark" class="mt-2 p-2" />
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
                        <x-input-secondary type="file" accept="image/*" wire:model="file_mobile_logo_light" class="mt-2 p-2" />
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
                        <x-input-secondary type="file" accept="image/*" wire:model="file_mobile_logo_dark" class="mt-2 p-2" />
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
                        <x-input-secondary type="file" accept="image/*" wire:model="file_authentication_background" class="mt-2 p-2" />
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

    <form wire:submit="save_3rd_party_login">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('3rd Party Login') }}</x-slot:title>
            <x-slot:description>{{ __('Enable or Disable 3rd Party Login Options') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="col-span-2">
                        <x-box-yellow>
                            {{ __('The checkboxes you see below are specifically created to turn on or turn off the login button on the user interface. Before setting up the Client ID and Secret Key for each provider, you first need to modify the .env file. Please check the guidance document for more detailed instructions on how to set up logins through third parties.') }}
                        </x-box-yellow>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="login_with_google">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="28" fill="currentColor"><path d="M7.188 9.034a2.972 2.972 0 0 0 .028 2.01 2.973 2.973 0 0 0 4.285 1.522 2.98 2.98 0 0 0 1.283-1.522H10.11V9.066h4.803a5.005 5.005 0 0 1-1.783 4.833A5 5 0 1 1 10 5c1.213.001 2.326.433 3.191 1.152l-1.62 1.326a2.974 2.974 0 0 0-4.384 1.557h.001z"></path><path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0 2C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path></svg>
                            <span>{{ __('Login with Google') }}</span>
                        </label>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="login_with_facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="28" fill="currentColor"><path d="M8.695 6.937v1.377H7.687v1.683h1.008V15h2.072V9.997h1.39s.131-.807.194-1.69h-1.576v-1.15c0-.173.226-.404.45-.404h1.128V5h-1.535C8.644 5 8.695 6.685 8.695 6.937z"></path><path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0 2C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path></svg>
                            <span>{{ __('Login with Facebook') }}</span>
                        </label>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="login_with_linkedin">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="28" fill="currentColor"><path d="M15 11.13v3.697h-2.143v-3.45c0-.866-.31-1.457-1.086-1.457-.592 0-.945.398-1.1.784-.056.138-.071.33-.071.522v3.601H8.456s.029-5.842 0-6.447H10.6v.913l-.014.021h.014v-.02c.285-.44.793-1.066 1.932-1.066 1.41 0 2.468.922 2.468 2.902zM6.213 5.271C5.48 5.271 5 5.753 5 6.385c0 .62.466 1.115 1.185 1.115h.014c.748 0 1.213-.496 1.213-1.115-.014-.632-.465-1.114-1.199-1.114zm-1.086 9.556h2.144V8.38H5.127v6.447z"></path><path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0 2C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path></svg>
                            <span>{{ __('Login with LinkedIn') }}</span>
                        </label>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="login_with_twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="28" fill="currentColor"><path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0 2C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10z"></path><path d="M15 6.947c-.368.16-.763.27-1.178.318.424-.25.748-.646.902-1.117-.398.231-.836.4-1.304.49A2.06 2.06 0 0 0 11.923 6c-1.133 0-2.051.905-2.051 2.02 0 .158.018.312.053.46a5.854 5.854 0 0 1-4.228-2.11 1.982 1.982 0 0 0-.278 1.015c0 .7.363 1.32.913 1.681a2.076 2.076 0 0 1-.93-.253v.025a2.03 2.03 0 0 0 1.646 1.98 2.108 2.108 0 0 1-.927.034 2.049 2.049 0 0 0 1.916 1.403 4.156 4.156 0 0 1-2.548.864c-.165 0-.328-.01-.489-.028A5.863 5.863 0 0 0 8.144 14c3.774 0 5.837-3.078 5.837-5.748l-.007-.262A4.063 4.063 0 0 0 15 6.947z"></path></svg>
                            <span>{{ __('Login with Twitter') }}</span>
                        </label>
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['3rd_party_login'])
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
                            <option value="gpt-4-vision-preview">{{ __('GPT 4 Vision (Preview)') }}</option>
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
                        <x-label>{{ __('Image Model (Image Generator)') }}</x-label>
                        <x-select wire:model="gpt_image_model" class="w-full mt-2">
                            <option value="dall-e-2">{{ __('DALL-E 2') }}</option>
                            <option value="dall-e-3">{{ __('DALL-E 3') }}</option>
                        </x-select>
                        <x-input-error for="gpt_image_model" />
                    </div>
                    <hr class="col-span-2 border-main-200 dark:border-main-800 my-3" />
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

    <form wire:submit="save_language_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Language') }}</x-slot:title>
            <x-slot:description>{{ __('Languages Setting.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('App Main Language') }}</x-label>
                        <x-select wire:model="app_lang" class="w-full mt-2">
                            <option value=""></option>
                            @foreach ($langs as $lang)
                            <option value="{{ $lang }}">{{ Locale::getDisplayLanguage($lang) }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="app_lang" />
                    </div>
                    <hr class="col-span-2 border-main-300 dark:border-main-800">
                    <div class="col-span-2">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="app_lang_user_has_preference">
                            <span>{{ __('Tick this option to let user has language preference') }}</span>
                        </label>
                        <x-input-error for="app_lang_user_has_preference" />
                    </div>
                    <hr class="col-span-2 border-main-300 dark:border-main-800">
                </div>

                <div class="col-span-6">
                    <div class="gap-7 items-center flex">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-end gap-3 max-w-[350px]">
                                <div class="grow">
                                    <div class="w-full flex justify-between items-center text-sm mb-0.5">
                                        <span>{{ __('Language Code:') }}</span>
                                        <a href="https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes" target="_blank" class="flex gap-0.5 items-center hover:underline text-xs">
                                            <span>ISO 639-1</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6.5 24 24" width="15" fill="currentColor"><path d="M7.828 2.414H2.243a1 1 0 1 1 0-2h8a.997.997 0 0 1 1 1v8a1 1 0 0 1-2 0V3.828l-6.779 6.779A1 1 0 0 1 1.05 9.192l6.778-6.778z"></path></svg>
                                        </a>
                                    </div>
                                    <x-input-secondary wire:model="new_lang_code" class="w-full py-1 text-right uppercase" />
                                </div>
                                <div class="self-end">
                                    <x-button wire:click="add_lang" class="py-1.5">{{ __('Add') }}</x-button>
                                </div>
                            </div>
                            <x-input-error for="new_lang_code" />
                        </div>
                        <div class="grow text-center text-sm text-main-500 italic leading-6">
                            <p>{{ __('We are using OpenAI to generate translation.') }}</p>
                            @if ($is_generating_translation)
                            <div>
                                <p class="inline-flex gap-2 items-center">
                                    <svg class="animate-pulse" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M11.525 14h4.385l-1.993-4.954L11.525 14zm5.19 2h-6.156l-1.658 3.435a1 1 0 0 1-1.802-.87l5.017-10.388a2 2 0 0 1 3.656.123l4.156 10.327a1 1 0 0 1-1.856.746L16.715 16zM1 0h8a1 1 0 1 1 0 2H1a1 1 0 1 1 0-2zm0 5a1 1 0 1 1 0-2h7.003a2 2 0 0 1 1.736 2.992c-.945 1.654-1.993 2.844-3.165 3.554-1.472.893-3.32 1.372-5.537 1.453a1 1 0 1 1-.074-1.998c1.898-.07 3.419-.464 4.574-1.165C6.384 7.323 7.213 6.382 8.003 5H1z"></path></svg>
                                    <span class="animate-pulse" wire:stream="translating_progress_stream"></span>
                                    <svg class="text-accent-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                                </p>
                                <p class="text-sm text-red-500">{{ __('Do not close the browser. This process might take several minutes.') }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <hr class="col-span-2 border-main-300 dark:border-main-800 my-7">

                    <x-table cols='6' class="border border-main-300 dark:border-main-700 rounded-lg mt-3">
                        <x-slot:header>
                            <span class="px-2 col-span-2">{{ __('Code') }}</span>
                            <span class="px-2 col-span-3">{{ __('Name') }}</span>
                            <span class="px-2 col-span-1 text-right">{{ __('RTL') }}</span>
                        </x-slot:header>   

                        @foreach ($weblangs as $lang)
                        <x-table-row>
                            <div class="px-2 col-span-2">{{ $lang->code }}</div>
                            <div class="px-2 col-span-3">{{ $lang->name }}</div>
                            <div class="px-2 col-span-1 text-right">
                                <label>
                                    <input type="checkbox" 
                                        {{ $lang->rtl ? 'checked' : ''}}
                                        wire:change="lang_rtl_change($event.target.checked, '{{ $lang->code }}')">
                                </label>
                            </div>
                        </x-table-row>
                        @endforeach
                    </x-table>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <div class="flex justify-between w-full items-center">
                    <div class="flex items-center gap-5">
                        <button type='button' wire:click="sync_languages" class="hover:underline cursor-pointer flex gap-3 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="20" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                            <span>{{ __('Sync Languages') }}</span>
                        </button>
                    </div>
                    <div>
                        @if ($saved_states['save_language_setting'])
                            <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                        @endif
                        <x-button type="submit">{{ __('Save Changes') }}</x-button>
                    </div>
                </div>
            </x-slot:actions>
        </x-section>
    </form>


    <x-section-border />

    <form wire:submit="save_other_settings">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Others') }}</x-slot:title>
            <x-slot:description>{{ __('Other Configuration.') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span>{{ __('Every time a new user joins, they will receive an initial token to access the AI based on this configuration.') }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>{{ __('Initial Token for New User') }}</x-label>
                        <x-input-secondary type="number" wire:model="new_user_initial_token" class="w-full mt-2" />
                        <x-input-error for="new_user_initial_token" />
                    </div>
                </div>
                <hr class="border-main-300 dark:border-main-800">
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span>{{ __('When this feature is enabled, while users may not be able to create new AIs, they can still edit existing AIs that they have previously created.') }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="flex gap-3 items-center cursor-pointer">
                            <input type="checkbox" wire:model="only_admin_can_create_ai">
                            <span>{{ __('Tick this option if you prefer only an Admin to have the ability to create an AI.') }}</span>
                        </label>
                        <x-input-error for="new_user_initial_token" />
                    </div>
                </div>
                <hr class="border-main-300 dark:border-main-800">
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span>{{ __("Whether you're looking to enable API access") }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex flex-col gap-3">
                            <label for="api_access" class="flex gap-2.5 items-center">
                                <input type="radio" value="0" name="api_access" wire:model="api_access" />
                                <span>{{ __('Turn Off') }}</span>
                            </label>
                            <label for="api_access" class="flex gap-2.5 items-center">
                                <input type="radio" value="1" name="api_access" wire:model="api_access" />
                                <span>{{ __('Turn On for All user') }}</span>
                            </label>
                            <label for="api_access" class="flex gap-2.5 items-center">
                                <input type="radio" value="2" name="api_access" wire:model="api_access" />
                                <span>{{ __('Turn On only for Admin user') }}</span>
                            </label>
                        </div>
                        <x-input-error for="api_access" />
                    </div>
                </div>
                <hr class="border-main-300 dark:border-main-800">
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span>{{ __("If you enable users to delete their AI, it will be a soft delete. All data associated with the AI, such as prompts, result history, and discussions, will remain in the database") }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex flex-col gap-3">
                            <label for="allow_ai_deletion" class="flex gap-2.5 items-center">
                                <input type="checkbox" value="0" name="allow_ai_deletion" wire:model="allow_ai_deletion" />
                                <span>{{ __('Permit users to remove their AI') }}</span>
                            </label>
                        </div>
                        <x-input-error for="allow_ai_deletion" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['other_settings'])
                    <span class="text-main-500 mr-5">{{ __('Saved.') }}</span>
                @endif
                <x-button type="submit">{{ __('Save Changes') }}</x-button>
            </x-slot:actions>
        </x-section>
    </form>


    <x-section-border />

    <div>
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>{{ __('Manual Buttons') }}</x-slot:title>
            <x-slot:description>{{ __('Use these buttons when needed') }}</x-slot:description>
            <x-slot:plain>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block">{{ __('Use this to update to latest DB structure') }}</span>
                        <code class='text-xs py-1 px-2 rounded bg-main-100 dark:bg-main-950'>» php artisan migrate</code>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex w-full gap-3 items-center">
                            <x-button wire:click='artisan_migrate' class="whitespace-nowrap">Run DB Update</x-button>
                            <svg wire:loading wire:target='artisan_migrate' class="text-accent-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block">{{ __('Use this button to clear routing cache') }}</span>
                        <code class='text-xs py-1 px-2 rounded bg-main-100 dark:bg-main-950'>» php artisan route:clear</code>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex w-full gap-3 items-center">
                            <x-button wire:click='artisan_route_clear' class="whitespace-nowrap">Clear Route Cache</x-button>
                            <svg wire:loading wire:target='artisan_route_clear' class="text-accent-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block">{{ __('Use this button to clear config cache') }}</span>
                        <code class='text-xs py-1 px-2 rounded bg-main-100 dark:bg-main-950'>» php artisan config:cache</code>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex w-full gap-3 items-center">
                            <x-button wire:click='artisan_config_clear' class="whitespace-nowrap">Clear Config Cache</x-button>
                            <svg wire:loading wire:target='artisan_config_clear' class="text-accent-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block">{{ __('Use this button to clear app cache') }}</span>
                        <code class='text-xs py-1 px-2 rounded bg-main-100 dark:bg-main-950'>» php artisan cache:clear</code>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <div class="flex w-full gap-3 items-center">
                            <x-button wire:click='artisan_cache_clear' class="whitespace-nowrap">Clear App Cache</x-button>
                            <svg wire:loading wire:target='artisan_cache_clear' class="text-accent-500 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="17" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                        </div>
                    </div>
                </div>
            </x-slot:plain>
        </x-section>
    </div>
</div>
