<div class="py-7">
    <x-slot:header>
        <x-mixed.page-title>Settings</x-mixed.page-title>
    </x-slot:header>

    <form wire:submit="save_theme">
        <x-section card>
            <x-slot:title>Theme</x-slot:title>
            <x-slot:description>Setup app main and accent color</x-slot:description>
            <x-slot:form>
                <div class="col-span-3">
                    <x-label for="main_color">Main Color</x-label>
                    <x-select wire:model="main_color" class="w-full mt-2">
                        <option value="slate">Slate</option>
                        <option value="gray">Gray</option>
                        <option value="zinc">Zinc</option>
                        <option value="neutral">Neutral</option>
                        <option value="stone">Stone</option>
                    </x-select>
                    <x-input-error for="main_color" />
                </div>
                <div class="col-span-3">
                    <x-label for="accent_color">Accent Color</x-label>
                    <x-select wire:model="accent_color" class="w-full mt-2">
                        <option value="red">Slate</option>
                        <option value="orange">Orange</option>
                        <option value="amber">Amber</option>
                        <option value="yellow">Yellow</option>
                        <option value="lime">Lime</option>
                        <option value="green">Green</option>
                        <option value="emerald">Emerald</option>
                        <option value="teal">Teal</option>
                        <option value="cyan">Cyan</option>
                        <option value="sky">Sky</option>
                        <option value="blue">Blue</option>
                        <option value="indigo">Indigo</option>
                        <option value="violet">Violet</option>
                        <option value="purple">Purple</option>
                        <option value="fuchsia">Fuchsia</option>
                        <option value="pink">Pink</option>
                        <option value="rose">Rose</option>
                    </x-select>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">Save Theme</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_logo_and_background">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>Logo & Background</x-slot:title>
            <x-slot:description>Customize app logos for individual platforms and themes, along with setting up authentication background images.</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label for="desktop_logo_light">Desktop Logo (Light Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_light->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_light }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="desktop_logo_dark">Desktop Logo (Dark Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_dark->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_dark }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_light">Mobile Logo (Light Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_light->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_light }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_dark">Mobile Logo (Dark Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_dark->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_dark }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="authentication_background">Authentication Background Image</x-label>
                        <x-input-secondary type="file" wire:model="file_authentication_background" class="mt-2 p-2" />
                        <x-input-error for="file_authentication_background" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_authentication_background)
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $file_authentication_background->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $url_authentication_background }}" alt="App desktop logo light theme">
                        @endif
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_landing_page">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>Landing Page</x-slot:title>
            <x-slot:description>Settings for Landing Page</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 flex flex-col gap-5">
                    <div>
                        <label class="flex gap-3 items-center">
                            <input type="checkbox" wire:model="landing_page_is_login_page">
                            <span>Use login page as Landing page</span>
                        </label>
                    </div>
                    <div>
                        <x-label>Custom landing page blade path file</x-label>
                        <x-input-secondary wire:model="landing_page_custom_path" class="w-full mt-2" />
                        <x-input-error for="landing_page_custom_path" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['landing_page'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_number_and_format">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>Number & Currency</x-slot:title>
            <x-slot:description>Configure currency, numbers, and formatting. Updates to currency codes or symbols will be applied to new user plans. The currency of user plans is persistent, ensuring it does not impact the existing currency of active user plans</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label>Currency Code</x-label>
                        <x-input-secondary wire:model="currency_code" class="w-full mt-2" />
                        <x-input-error for="currency_code" />
                    </div>
                    <div class="col-span-1">
                        <x-label>Currency Symbol</x-label>
                        <x-input-secondary wire:model="currency_symbol" class="w-full mt-2" />
                        <x-input-error for="currency_symbol" />
                    </div>
                    <div class="col-span-1">
                        <x-label>Thousands Separator</x-label>
                        <x-input-secondary wire:model="thousands_separator" class="w-full mt-2" />
                        <x-input-error for="thousands_separator" />
                    </div>
                    <div class="col-span-1">
                        <x-label>Decimal Separator</x-label>
                        <x-input-secondary wire:model="decimal_separator" class="w-full mt-2" />
                        <x-input-error for="decimal_separator" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['number_and_currency'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_payment_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>Payment Channel</x-slot:title>
            <x-slot:description>Configure payment channels, instances, and API keys for payments.</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Payment Channel</x-label>
                        <x-input-secondary class="w-full mt-2" readonly="readonly" value="{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::PaymentChannelName) }}" />
                    </div>
                    <div class="col-span-2">
                        <x-label>Payment Instance Path</x-label>
                        <x-input-secondary class="w-full mt-2" readonly="readonly" value="{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::PaymentChannelInstance) }}" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Public Key</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="payment_channel_pk" />
                        <x-input-error for="payment_channel_pk" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Secret Key</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="payment_channel_sk" />
                        <x-input-error for="payment_channel_sk" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['payment_setting'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_membership_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>Membership Limit Meters</x-slot:title>
            <x-slot:description>Set membership AI usage limit meters, allowing you to toggle user restrictions based on words, tokens, or both. Additionally, customize the visibility settings for these meters</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>AI usage limit by words</x-label>
                        <x-select class="w-full mt-2" wire:model="quota_words_active">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </x-select>
                        <x-input-error for="quota_words_active" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Words usage visibility</x-label>
                        <x-select class="w-full mt-2" wire:model="quota_words_visibility">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </x-select>
                        <x-input-error for="quota_words_visibility" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>AI usage limit by tokens</x-label>
                        <x-select class="w-full mt-2" wire:model="quota_tokens_active">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </x-select>
                        <x-input-error for="quota_tokens_active" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Tokens usage visibility</x-label>
                        <x-select class="w-full mt-2" wire:model="quota_tokens_visibility">
                            <option value="true">True</option>
                            <option value="false">False</option>
                        </x-select>
                        <x-input-error for="quota_tokens_visibility" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['membership_setting'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_openai_setting">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>OpenAI</x-slot:title>
            <x-slot:description>OpenAI API key, organization and timeout settings</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2">
                        <x-label>API Token</x-label>
                        <x-input-secondary class="w-full mt-2" type="password" wire:model="openai_api_token" />
                        <x-input-error for="openai_api_token" />
                    </div>
                    <div class="col-span-2">
                        <x-label>Organization</x-label>
                        <x-input-secondary class="w-full mt-2" wire:model="openai_organization" />
                        <x-input-error for="openai_organization" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Timeout</x-label>
                        <x-input-secondary class="w-full mt-2" type="number" wire:model="openai_timeout" />
                        <x-input-error for="openai_timeout" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['openai_setting'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_ai_model_and_token">
        <x-section class="mt-7 sm:mt-0" card>
            <x-slot:title>GPT Model & Image Token</x-slot:title>
            <x-slot:description>Select the GPT model of your choice and configure the cost settings for the AI image generator.</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-2 gap-5">
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Text Model (Content Generator)</x-label>
                        <x-select wire:model="gpt_text_model" class="w-full mt-2">
                            <option value="gpt-4">GPT 4</option>
                            <option value="gpt-3.5-turbo">GPT 3.5 Turbo</option>
                        </x-select>
                        <x-input-error for="gpt_text_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Chat Model (AI Assistant)</x-label>
                        <x-select wire:model="gpt_chat_model" class="w-full mt-2">
                            <option value="gpt-4">GPT 4</option>
                            <option value="gpt-3.5-turbo">GPT 3.5 Turbo</option>
                        </x-select>
                        <x-input-error for="gpt_chat_model" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Token cost for image 256x256</x-label>
                        <x-input-secondary type="number" wire:model="token_image_256x256" class="w-full mt-2" />
                        <x-input-error for="token_image_256x256" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Token cost for image 512x512</x-label>
                        <x-input-secondary type="number" wire:model="token_image_512x512" class="w-full mt-2" />
                        <x-input-error for="token_image_512x512" />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <x-label>Token cost for image 1024x1024</x-label>
                        <x-input-secondary type="number" wire:model="token_image_1024x1024" class="w-full mt-2" />
                        <x-input-error for="token_image_1024x1024" />
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                @if ($saved_states['ai_model_and_token_setting'])
                    <span class="text-main-500 mr-5">Saved.</span>
                @endif
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <x-section class="mt-7 sm:mt-0" card>
        <x-slot:title>Link Storage</x-slot:title>
        <x-slot:description>Troubleshoot Link Storage</x-slot:description>
        <x-slot:form>
            <div class="col-span-6">
                Click the button below to troubleshoot if images are not appearing. This issue may be attributed to the storage not being linked to the public folder yet.
                <div class="mt-3 flex gap-5 items-center">
                    <x-button type="button" wire:click="troubleshoot_link_storage">Link Storage</x-button>
                    @if ($saved_states['troubleshoot_link_storage'])
                        <span class="text-main-500">Done.</span>
                    @endif
                </div>
            </div>
        </x-slot:form>
    </x-section>
</div>
