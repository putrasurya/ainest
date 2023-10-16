
<div class="flex gap-3 flex-col sm:flex-row">
    @if ($user->is_membership())
        <span class="border-b-2 border-slate-200 flex items-center justify-center px-3 gap-2 rounded-xl text-sm {{ $membership->words_used >= $plan->words_quota ? 'text-red-500' : 'text-slate-500' }}">
            <span class="whitespace-nowrap">{{ $membership->words_used_formatted }} / {{ $plan->words_quota_formatted }}</span>
            <span>Words</span>
        </span>
        <span class="border-b-2 border-slate-200 flex items-center justify-center px-3 gap-2 rounded-xl text-sm {{ $membership->tokens_used >= $plan->tokens_quota ? 'text-red-500' : 'text-slate-500' }}">
            <span class="whitespace-nowrap">{{ $membership->tokens_used_formatted }} / {{ $plan->tokens_quota_formatted }}</span>
            <span>Tokens</span>
        </span>
        <x-button-primary wire:click="$dispatch('show-paywall')" size="sm" class="rounded-xl px-3">{{ $plan->name }}</x-button-primary>
    @endif

    @if ($user->is_fresh_user())
        <x-button-primary class="px-3 py-1 rounded-xl" wire:click="$dispatch('show-paywall')">Buy Plan</x-button-primary>
    @endif
</div>
