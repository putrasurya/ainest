<div>
    @if ($this->show_paywall)
        <div class="fixed inset-0 z-50 flex min-h-screen justify-center items-center">
            <section class="relative text-center z-50 text-slate-300 bg-slate-500 rounded-2xl shadow-2xl py-7 px-10">
                <button wire:click="closing_paywall" class="absolute top-3 right-3 hover:text-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6 24 24" width="35" fill="currentColor"><path d="M7.314 5.9l3.535-3.536A1 1 0 1 0 9.435.95L5.899 4.485 2.364.95A1 1 0 1 0 .95 2.364l3.535 3.535L.95 9.435a1 1 0 1 0 1.414 1.414l3.535-3.535 3.536 3.535a1 1 0 1 0 1.414-1.414L7.314 5.899z"></path></svg>
                </button>

                {{--TODO: hardcoded text should in configuration--}}
                <h1 class="text-lg">Subscription Plan</h1>
                <p>Embark on your journey to become part of our vibrant community</p>

                <div class="flex gap-5 items-center justify-center text-left mt-5 text-slate-50">
                    @foreach ($plans as $plan)
                        <div wire:key="membership-plan-{{ $plan->id }}"
                             class="py-3 pb-5 px-6 bg-slate-50 text-slate-600 rounded-xl w-[210px]">
                            <header class="text-xl font-medium">{{ $plan->name }}</header>
                            <p class="{{ $plan->is_recommended ? 'text-cyan-600' : 'text-slate-400' }}">{{ $plan->description }}</p>

                            <div class="py-3">
                                @if (!is_null($plan->discount_price))
                                    <div class="inline-flex gap-1 items-center relative text-slate-400">
                                        {{--TODO: change to model attribute getter--}}
                                        <span class="text-md">$</span>
                                        <strong class="text-xl">{{ $plan->price }}</strong>
                                        <span class="italic text-sm">/ month</span>
                                        <div class="bg-slate-400 h-0.5 block w-full absolute top-50 mt-0.5"></div>
                                    </div>
                                    <div class="inline-flex gap-1 items-center">
                                        {{--TODO: change to model attribute getter--}}
                                        <span class="text-xl">$</span>
                                        <strong class="text-3xl">{{ $plan->discount_price }}</strong>
                                        <span class="italic">/ month</span>
                                    </div>
                                @else
                                    <div class="inline-flex gap-1 items-center">
                                        {{--TODO: change to model attribute getter--}}
                                        <span class="text-xl">$</span>
                                        <strong class="text-3xl">{{ $plan->price }}</strong>
                                        <span class="italic">/ month</span>
                                    </div>
                                @endif
                            </div>

                            <ul>
                                {{--TODO: number formatter should in config--}}
                                <li>{{ number_format($plan->words_quota) }} words</li>
                                <li>{{ number_format($plan->tokens_quota) }} tokens</li>
                            </ul>

                            @if ($plan->is_recommended)
                                <x-button-primary
                                    wire:click="purchase({{ $plan->id }})"
                                    :disabled="!$plan->user_can_purchase(Auth::user())"
                                    class="mt-5">Get Started</x-button-primary>
                            @else
                                <x-button-secondary
                                    wire:click="purchase({{ $plan->id }})"
                                    :disabled="!$plan->user_can_purchase(Auth::user())"
                                    class="mt-5">Get Started</x-button-secondary>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="fixed inset-0 z-10 bg-slate-500 opacity-50"></div>
        </div>
    @endif
</div>
