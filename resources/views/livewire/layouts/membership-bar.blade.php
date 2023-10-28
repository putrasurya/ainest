
<div class="flex gap-3 flex-col sm:flex-row">
    @if ($user->is_membership())
        @if (Config::get('promptforge.membership.quota_word_limit_visibility'))
            <span class="border-b-2 border-slate-200 dark:border-slate-800 flex items-center justify-center px-3 gap-2 rounded-xl text-sm {{ $membership->words_used >= $plan->words_quota ? 'text-red-500' : 'text-slate-500' }}">
                <span class="whitespace-nowrap">{{ $membership->words_used_formatted }} / {{ $plan->words_quota_formatted }}</span>
                <span>Words</span>
            </span>
        @endif
        @if (Config::get('promptforge.membership.quota_token_limit_visibility'))
            <span class="border-b-2 border-slate-200 dark:border-slate-800 flex items-center justify-center px-3 gap-2 rounded-xl text-sm {{ $membership->tokens_used >= $plan->tokens_quota ? 'text-red-500' : 'text-slate-500' }}">
                <span class="whitespace-nowrap">{{ $membership->tokens_used_formatted }} / {{ $plan->tokens_quota_formatted }}</span>
                <span>Tokens</span>
            </span>
        @endif
        <div class="flex flex-row grow gap-0">
            <div class="grow">
                <x-button-primary wire:click="$dispatch('show-paywall')" size="sm" class="w-full sm:w-auto rounded-xl px-3">{{ $plan->name }}</x-button-primary>
            </div>
            <div class="-mt-1 sm:mr-1 md:hidden self-end">
                <livewire:layouts.light-dark-bar />
            </div>
        </div>
    @endif

    @if ($user->is_fresh_user())
        <x-button-primary class="px-3 py-1 rounded-xl" wire:click="$dispatch('show-paywall')">Buy Plan</x-button-primary>
    @endif
</div>
