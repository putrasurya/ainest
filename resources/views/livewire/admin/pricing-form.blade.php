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

    <form wire:submit="submit">
        <x-section>
            <x-slot:title>Plan Naming</x-slot:title>
            <x-slot:description>The plan names will generally be concise, accompanied by a brief description. For instance, "Pro" is short for "Professional."</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Name') }}" />
                    <x-input wire:model="form.name" type="text" class="mt-1 block w-full" placeholder="eg, Pro" />
                    <x-input-error for="form.name" class="mt-2" />
                </div>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Short Description') }}" />
                    <x-input wire:model="form.description" type="text" class="mt-1 block w-full" placeholder="eg, Professional" />
                    <x-input-error for="form.description" class="mt-2" />
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Plan Quota</x-slot:title>
            <x-slot:description>Provide quota for words & tokens</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Words Quota') }}" />
                    <x-input wire:model="form.words_quota" type="text" class="mt-1 block w-full" />
                    <x-input-error for="form.words_quota" class="mt-2" />

                    <div class="mt-3 flex flex-col gap-1">
                        <div class="flex items-center gap-1 text-sm text-{{ $quota_words_active ? 'green' : 'red' }}-500">
                            @if ($quota_words_active)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="24" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                            @endif
                            <span>Applied to meet the limit meter</span>
                        </div>
                        <div class="flex items-center gap-1 text-sm text-{{ $quota_words_visible ? 'green' : 'red' }}-500">
                            @if ($quota_words_visible)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="24" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                            @endif
                            <span>Visible in the user interface</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Tokens Quota') }}" />
                    <x-input wire:model="form.tokens_quota" type="text" class="mt-1 block w-full" />
                    <x-input-error for="form.tokens_quota" class="mt-2" />

                    <div class="mt-3 flex flex-col gap-1">
                        <div class="flex items-center gap-1 text-sm text-{{ $quota_tokens_active ? 'green' : 'red' }}-500">
                            @if ($quota_tokens_active)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="24" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                            @endif
                            <span>Applied to meet the limit meter</span>
                        </div>
                        <div class="flex items-center gap-1 text-sm text-{{ $quota_tokens_visible ? 'green' : 'red' }}-500">
                            @if ($quota_tokens_visible)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="24" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                            @endif
                            <span>Visible in the user interface</span>
                        </div>
                    </div>
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Price & Duration</x-slot:title>
            <x-slot:description>Provide duration info, price and also discount price</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 lg:col-span-3">
                    <x-label value="{{ __('Duration') }}" />
                    <div class="flex gap-2">
                        <x-input wire:model="form.duration_count" type="text" class="mt-1 block w-full text-right" />
                        <label class="mt-1 block w-full">
                            <x-select wire:model="form.duration_metric" class="w-full">
                                <option value=""></option>
                                <option value="day">Day</option>
                                <option value="week">Week</option>
                                <option value="month">Month</option>
                                <option value="year">Year</option>
                            </x-select>
                        </label>
                    </div>
                    <x-input-error for="form.duration_count" class="mt-2" />
                    <x-input-error for="form.duration_metric" class="mt-2" />
                </div>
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
                <div class="col-span-6 lg:col-span-3 self-center">
                    <div class="flex items-center gap-3 text-sm text-yellow-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="46" fill="currentColor"><path d="M10 20C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm0-10a1 1 0 0 1 1 1v5a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm0-1a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                        <span>Omit the discounted price by leaving the field blank if you choose not to apply a discount</span>
                    </div>
                </div>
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
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Plan Settings</x-slot:title>
            <x-slot:description>Setup the plan highlight and repeat order rule</x-slot:description>
            <x-slot:form>
                <div class="w-full col-span-6">
                    <label class="flex items-start md:items-center gap-4">
                        <input type="checkbox" wire:model="form.highlight" class="rounded bg-white dark:bg-main-950">
                        <span>Emphasize the plan using the accent color</span>
                    </label>
                    <x-input-error for="form.highlight" class="mt-2" />
                </div>
                <div class="w-full col-span-6">
                    <label class="flex items-start md:items-center gap-4">
                        <input type="checkbox" wire:model="form.can_repeat_order" class="rounded bg-white dark:bg-main-950">
                        <span>Enable repeat orders without waiting for the duration to elapse</span>
                    </label>
                    <x-input-error for="form.can_repeat_order" class="mt-2" />
                </div>
            </x-slot:form>
        </x-section>

        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Submission</x-slot:title>
            <x-slot:description>Perform Save & Publish</x-slot:description>
            <x-slot:form>
                <div class="w-full col-span-6">
                    <x-button-primary type="submit">{{ $submit_text }}</x-button-primary>
                </div>
            </x-slot:form>
        </x-section>
    </form>

    @if ($is_updating)
        <x-section-border />

        <x-section class="mt-8 sm:mt-0">
            <x-slot:title>Deactivation</x-slot:title>
            <x-slot:description>Kindly ensure you are familiar with the required actions</x-slot:description>
            <x-slot:plain>
                <div class="w-full col-span-6 py-5 px-5 border-2 border-red-500 rounded-lg bg-main-100 dark:bg-main-950">
                    <p class="mb-5">Click the button below to deactivate the user plan. This action performs a soft delete, preserving the data associated with the user plan while removing it as an option for future purchases</p>
                    <x-button-danger wire:click="deactivate" wire:confirm.prompt="Continue deactivate user plan? Type plan name to confirm|{{ $form->name }}" type="submit">Deactivate User Plan</x-button-danger>
                </div>
            </x-slot:plain>
        </x-section>
    @endif
</div>
