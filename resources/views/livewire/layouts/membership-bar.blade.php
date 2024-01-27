<div class="flex gap-3 flex-col sm:flex-row">
    <div class="flex flex-row grow gap-2">
        <div class="grow flex gap-4 items-center">
            @if ($this->pricing_exists)
            <x-button-primary wire:click="$dispatch('show-paywall')" size="sm"
                              class="w-full sm:w-auto rounded-xl px-3">
                {{ __('Buy') }}
            </x-button-primary>
            @endif

            <span class="leading-tight whitespace-nowrap">
                <small class="text-main-500 block text-xs">{{ __('Token left') }}</small>
                {{ $user->token->token_formatted }}
            </span>
        </div>

        <div class="-mt-1 sm:mr-1 md:hidden self-end flex gap-4">
            <livewire:layouts.light-dark-bar/>
            <livewire:layouts.language-preference/>
        </div>
    </div>
</div>
