<div class="static">
    @if ($this->show_paywall)
        <div class="fixed w-screen h-screen inset-0 z-50 flex min-h-screen justify-center items-center px-10">
            <section class="relative text-center z-50 text-slate-500 bg-slate-100 dark:bg-slate-900 rounded-2xl shadow-2xl py-7 px-10 pb-8">
                <button wire:click="closing_paywall" class="absolute top-3 right-3 hover:text-slate-600 dark:hover:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="35" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                </button>

                {{--TODO: hardcoded text should in configuration--}}
                <h1 class="text-lg">Choose Your Plan</h1>
                <p>Embark on your journey to become part of our vibrant community</p>

                <div class="flex gap-5 flex-col md:flex-row items-center justify-center text-left mt-5 text-slate-950 dark:text-slate-50">
                    @foreach ($plans as $plan)
                        <div wire:key="membership-plan-{{ $plan->id }}"
                             class="py-3 pb-5 px-6 bg-slate-300 dark:bg-slate-700 text-slate-800 dark:text-slate-200 rounded-xl w-[210px]">
                            <header class="text-xl font-medium">{{ $plan->name }}</header>
                            <p class="{{ $plan->is_recommended ? 'text-cyan-600 dark:text-cyan-400' : 'text-slate-600 dark:text-slate-400' }}">{{ $plan->description }}</p>

                            <div class="py-3">
                                @if (!is_null($plan->discount_price))
                                    <div class="inline-flex gap-1 items-center relative text-slate-400 dark:text-slate-600">
                                        <span class="text-md">{{ $plan->currency_symbol }}</span>
                                        <strong class="text-xl">{{ $plan->price }}</strong>
{{--                                        <span class="italic text-sm">/ duration</span>--}}
                                        <div class="bg-slate-600 dark:bg-slate-400 h-0.5 block w-full absolute top-50 mt-0.5"></div>
                                    </div>
                                    <div class="inline-flex gap-1 items-center">
                                        <span class="text-xl">{{ $plan->currency_symbol }}</span>
                                        <strong class="text-3xl">{{ $plan->discount_price }}</strong>
{{--                                        <span class="italic">/ duration</span>--}}
                                    </div>
                                @else
                                    <div class="inline-flex gap-1 items-center">
                                        <span class="text-xl">{{ $plan->currency_symbol }}</span>
                                        <strong class="text-3xl">{{ $plan->price }}</strong>
{{--                                        <span class="italic">/ duration</span>--}}
                                    </div>
                                @endif
                            </div>

                            <ul>
                                <li>For {{ $plan->duration_count }} {{ $plan->duration_metric }}</li>
                                @if (Config::get('promptforge.membership.quota_word_limit'))
                                    <li>{{ App\Helpers\Helper::NumberFormat($plan->words_quota) }} words</li>
                                @endif
                                @if (Config::get('promptforge.membership.quota_token_limit'))
                                    <li>{{ App\Helpers\Helper::NumberFormat($plan->tokens_quota) }} tokens</li>
                                @endif
                            </ul>

                            @if ($plan->is_recommended)
                                <x-button-primary
                                    wire:click="purchase({{ $plan->id }})"
                                    :disabled="!$plan->user_can_purchase(Auth::user())"
                                    class="mt-5">Choose Plan</x-button-primary>
                            @else
                                <x-button-secondary
                                    wire:click="purchase({{ $plan->id }})"
                                    :disabled="!$plan->user_can_purchase(Auth::user())"
                                    class="mt-5 border border-slate-200 dark:border-slate-800">Choose Plan</x-button-secondary>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="fixed inset-0 z-10 bg-slate-500 opacity-50"></div>
        </div>
    @endif
</div>
