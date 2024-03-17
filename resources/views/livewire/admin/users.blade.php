<div class="py-7">
    <x-slot name="header">
        <x-mixed.page-title>{{ __('All Users') }}</x-mixed.page-title>
    </x-slot>

    @if ($users->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
        </div>
    @else
        <div class="flex flex-col gap-0">
            <section>
                <form wire:submit="search_user">
                    <div class="inline-flex max-w-full items-center gap-3 bg-white dark:bg-main-950 pl-3 rounded-lg">
                        <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="18" fill="currentColor"><path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12zm6.32-1.094l3.58 3.58a1 1 0 1 1-1.415 1.413l-3.58-3.58a8 8 0 1 1 1.414-1.414z"></path></svg>
                        <span class="text-main-500">{{ __('username:') }}</span>
                        <x-input wire:model="input_search" />
                    </div>
                </form>
            </section>

            <x-scrollable class="pt-6">
                <x-table cols="11" extra-class-header="pr-[55px]">
                    <x-slot:header>
                        <span class="px-2 col-span-2">{{ __('Name') }}</span>
                        <span class="px-2 col-span-2">{{ __('Username') }}</span>
                        <span class="px-2 col-span-2">{{ __('Email') }}</span>
                        <span class="px-2 col-span-2 text-right">{{ __('Token left') }}</span>
                        <span class="px-2 col-span-1 text-right">{{ __('Role') }}</span>
                        <span class="px-2 col-span-2 text-right">{{ __('Registered at') }}</span>
                    </x-slot:header>

                    <x-slot:pagination>
                        {{ $users->links() }}
                    </x-slot:pagination>

                    @foreach($users as $user)
                        <x-table-row wire:key="user-row-{{ $user->id }}" cols="11" href="{{ route('user.profile', ['username' => $user->username]) }}">
                            <div class="px-2 col-span-2 flex gap-3 items-center text-main-500  group-hover:text-accent-500">
                                <figure class="rounded-full overflow-hidden w-6 h-6">
                                    <img class="w-6 h-6 object-cover" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                </figure>
                                <span class="grow whitespace-nowrap truncate">{{ $user->name }}</span>
                            </div>
                            <div class="px-2 col-span-2 truncate group-hover:text-accent-500">{{ $user->username }}</div>
                            <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500">
                                @if (\App\Helpers\Helper::IsDemoMode())
                                    {{ \App\Helpers\Helper::ObfuscateString($user->email, 4, 5) }}
                                @else
                                    {{ $user->email }}
                                @endif
                            </div>
                            <div class="px-2 col-span-2 truncate text-main-500 text-right">{{ $user->token->token_formatted }} {{ __('tokens') }}</div>
                            <div class="px-2 col-span-1 truncate text-main-500  text-right">
                                {{ implode(',', $user->roles->map(fn ($role) => $role->role)->toArray()) }}
                            </div>
                            <div class="px-2 col-span-2 truncate text-main-500 text-right">{{ $user->created_at_long }}</div>

                            <x-slot:actions>
                                <button wire:click="gift_token_for({{ $user->id }})" class="hover:text-accent-500 px-3" title="{{ __('Gift token for user') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 -2 24 24" width="23" fill="currentColor"><path d="M9 20v-8h6v6a2 2 0 0 1-2 2H9zM7 6v4H1a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h.535A4 4 0 0 1 8 1.354 4 4 0 0 1 14.465 6H15a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9V6H7zm0 14H3a2 2 0 0 1-2-2v-6h6v8zM7 6V4a2 2 0 1 0-2 2h2zm2 0h2a2 2 0 1 0-2-2v2z"></path></svg>
                                </button>
                            </x-slot:actions>
                        </x-table-row>
                    @endforeach
                </x-table>
            </x-scrollable>
        </div>
    @endif

    <x-dialog-modal wire:model="gift_token_dialog">
        <x-slot name="title">{{ __('Give Token to:') }} {{ $gift_name }} ({{ $gift_username }})</x-slot>
        <x-slot name="content">
            <x-scrollable>
                <x-table cols="8" class="text-base">
                    <x-slot:header>
                        <span class="px-2 col-span-2 text-left">{{ __('Name') }}</span>
                        <span class="px-2 col-span-3 text-left">{{ __('Token') }}</span>
                        <span class="px-2 col-span-2 text-right">{{ __('Price') }}</span>
                        <span class="px-2 col-span-1 text-right"></span>
                    </x-slot:header>

                    @foreach ($tokens as $token)
                        <x-table-row cols="8" wire:key="paywall-token-price-{{ $token->id }}">
                            <div class="px-2 col-span-2 text-left">{{ $token->name }}</div>
                            <div class="px-2 col-span-3 text-left">{{ $token->token_formatted }}</div>
                            <div class="px-2 col-span-2 text-right">
                                <span class="line-through">
                                    @if (!is_null($token->discount_price))
                                        <span class="line-through text-main-400 dark:text-main-600">{{ $token->price_origin_formatted }}</span>
                                        {{ $token->price_discount_formatted }}
                                    @else
                                        {{ $token->price_origin_formatted }}
                                    @endif
                                </span>
                                <span class="ml-1">{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::CurrencySymbol) }}0</span>
                            </div>
                            <div class="px-2 col-span-1 text-right">
                                @if ($gift_token_id === $token->id && $gift_sending)
                                <span class="relative top-0.5 inline-block animate-spin">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1.5 -2.5 24 24" width="18" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                </span>
                                @elseif ($gift_token_id === $token->id && $gift_sent)
                                <span class="relative top-0.5 inline-block text-green-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="24" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                                </span>
                                @else
                                <x-button-primary wire:click="gift_token_send({{ $token->id }})" size="xs" class="px-2">{{ __('Send') }}</x-button-primary>
                                @endif
                            </div>
                        </x-table-row>
                    @endforeach
                </x-table>
            </x-scrollable>
        </x-slot>
        <x-slot name="footer">
            <div class="flex justify-between w-full items-center">
                <span class="text-main-400 dark:text-main-600 hidden sm:block">{{ __('Press') }} <code>ESC</code> {{ __('to cancel') }}</span>
            </div>
        </x-slot>
    </x-dialog-modal>
</div>
