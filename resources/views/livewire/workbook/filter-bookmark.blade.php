<div class="rounded-md {{ $only_bookmark ? '' : '' }}">
    @if ($only_bookmark)
        <x-button-secondary wire:click="toggle_bookmark" size="xs" class="">
            <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="17" fill="currentColor"><path d="M3 0h8a3 3 0 0 1 3 3v15a2 2 0 0 1-3.348 1.477L7.674 16.76a1 1 0 0 0-1.348 0l-2.978 2.717A2 2 0 0 1 0 18V3a3 3 0 0 1 3-3z"></path></svg>
            <span>{{ __('show all') }}</span>
        </x-button-secondary>
    @else
        <x-button-secondary wire:click="toggle_bookmark" size="xs" class="">
            <svg class="text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="17" fill="currentColor"><path d="M3 0h8a3 3 0 0 1 3 3v15a2 2 0 0 1-3.348 1.477L7.674 16.76a1 1 0 0 0-1.348 0l-2.978 2.717A2 2 0 0 1 0 18V3a3 3 0 0 1 3-3z"></path></svg>
            <span>{{ __('only bookmark') }}</span>
        </x-button-secondary>
    @endif
</div>
