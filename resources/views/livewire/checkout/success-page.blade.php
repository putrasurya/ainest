<div class="p-7 text-center text-main-500">
    <figure class="inline-block">
        <x-placeholder-happy-checked class="text-accent-500 w-96"/>
    </figure>

    <h1 class="text-lg mt-2">{{ __('Thank you!') }}</h1>
    <p class="mt-1">{{ __('Your token purchase was successful. Enjoy the Journey!') }}</p>

    <x-button-primary button-type="anchor" wire:navigate class="mt-5" href="{{ route('lists.explore') }}">{{ __('Go To Explore') }}</x-button-primary>
</div>
