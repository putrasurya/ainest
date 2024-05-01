<div class="py-7">
    <x-slot:header>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-button-secondary size="sm" button-type="anchor" href="{{ route('admin.pricing') }}">
                    <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="32" fill="currentColor"><path d="M3.414 7.657l3.95 3.95A1 1 0 0 1 5.95 13.02L.293 7.364a.997.997 0 0 1 0-1.414L5.95.293a1 1 0 1 1 1.414 1.414l-3.95 3.95H13a1 1 0 0 1 0 2H3.414z"></path></svg>
                </x-button-secondary>
                <x-mixed.page-title>{{ $page_title }}</x-mixed.page-title>
            </div>
        </div>
    </x-slot:header>

    @if (\App\Helpers\Helper::IsSettingsLocked())
    <x-box-yellow class="mb-8">
        {{ __("Settings is locked. Please update your .ENV file to enable settings.") }}
    </x-box-yellow>
    @endif

    <form wire:submit="submit">
        <x-section>
            <x-slot:title>{{ __('Pricing Name') }}</x-slot:title>
            <x-slot:description>
                {{ __('The pricing names are not visible to the user; they are exclusively utilized by the admin.') }}
            </x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Name') }}" />
                    <x-input wire:model="form.name" type="text" class="mt-1 block w-full" />
                    <x-input-error for="form.name" class="mt-2" />
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>{{ __('Token') }}</x-slot:title>
            <x-slot:description>
                {{ __('Please indicate the number of tokens a user will receive.') }}
            </x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Tokens') }}" />
                    <x-input wire:model="form.token" type="text" class="mt-1 block w-full" />
                    <x-input-error for="form.token" class="mt-2" />
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>{{ __('Price') }}</x-slot:title>
            <x-slot:description>{{ __('Provide price and also discount price') }}</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Price') }}" />
                    <div class="flex gap-2 items-center">
                        <span class="text-lg font-bold text-main-500">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencyCode) }}</span>
                        <span class="text-lg font-bold">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencySymbol) }}</span>
                        <x-input wire:model="form.price" type="text" class="mt-1 block w-full text-right" />
                        <span class="text-lg font-bold">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::NumberDecimalSeparator) }}</span>
                        <x-input wire:model="form.price_decimal" type="text" class="mt-1 block w-[60px]" />
                    </div>
                    <x-input-error for="form.price" class="mt-2" />
                    <x-input-error for="form.price_decimal" class="mt-2" />
                </div>
                <div class="col-span-6 lg:col-span-3 self-center"></div>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Discount Price') }}" />
                    <div class="flex gap-2 items-center">
                        <span class="text-lg font-bold text-main-500">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencyCode) }}</span>
                        <span class="text-lg font-bold">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencySymbol) }}</span>
                        <x-input wire:model="form.discount_price" type="text" class="mt-1 block w-full text-right" />
                        <span class="text-lg font-bold">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::NumberDecimalSeparator) }}</span>
                        <x-input wire:model="form.discount_price_decimal" type="text" class="mt-1 block w-[60px]" />
                    </div>
                    <x-input-error for="form.discount_price" class="mt-2" />
                    <x-input-error for="form.discount_price_decimal" class="mt-2" />
                </div>
                <div class="col-span-6 lg:col-span-3 self-center sm:mt-5">
                    <div class="flex items-center gap-3 text-sm text-yellow-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="46" fill="currentColor"><path d="M10 20C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0-10a1 1 0 0 1 1 1v5a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm0-1a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                        <span>{{ __('Exclude the discounted price by leaving the field empty if you decide not to apply a discount.') }}</span>
                    </div>
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Settings</x-slot:title>
            <x-slot:description>{{ __('Setup the pricing highlight') }}</x-slot:description>
            <x-slot:form>
                <div class="w-full col-span-6">
                    <label class="flex items-start md:items-center gap-4">
                        <input type="checkbox" wire:model="form.highlight" class="rounded bg-white dark:bg-main-950">
                        <span>{{ __('Emphasize the pricing using the accent color') }}</span>
                    </label>
                    <x-input-error for="form.highlight" class="mt-2" />
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>{{ __('Submission') }}</x-slot:title>
            <x-slot:description>{{ __('Perform Save & Publish') }}</x-slot:description>
            <x-slot:form>
                <div class="w-full col-span-6">
                    <x-button-primary type="submit">{{ $submit_text }}</x-button-primary>
                </div>
            </x-slot:form>
        </x-section>
    </form>

    @if ($is_updating)
    <div>
        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>{{ __('Deactivation') }}</x-slot:title>
            <x-slot:description>{{ __('Kindly ensure you are familiar with the required actions') }}</x-slot:description>
            <x-slot:plain>
                <div class="w-full col-span-6 py-5 px-5 border-2 border-red-500 rounded-lg bg-main-100 dark:bg-main-950">
                    <p class="mb-5">{{ __('Click the button below to deactivate the token pricing. This action performs a soft delete, preserving the data associated with the token pricing while removing it as an option for future purchases') }}</p>
                    <x-button-danger wire:click="deactivate" wire:confirm.prompt="{{ __('Continue deactivate token pricing? Type pricing name to confirm') }}|{{ $form->name }}" type="submit">{{ __('Deactivate Token Pricing') }}</x-button-danger>
                </div>
            </x-slot:plain>
        </x-section>
    </div>
    @endif
</div>
