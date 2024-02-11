<div class="py-7">
    <x-slot:header>
        <x-mixed.page-title>{{ __('My Gallery') }}</x-mixed.page-title>
    </x-slot:header>

    @if ($galleries->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
        </div>
    @else
        <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7">
            @foreach ($galleries as $image)
                <li wire:key="{{ $image->url }}" class="col-span-1">
                    <img class="object-cover rounded-md w-full" src="{{ $image->url }}" alt="{{ $image->name }}" loading="lazy">
                    <div class="flex gap-3 justify-between items-center text-main-500 text-sm pt-2">
                        <span class="grow truncate">{{ $image->name }}</span>
                        <span>{{ $image->size }}</span>
                    </div>
                    <div class="flex gap-3 justify-between items-center text-main-500 text-sm pt-2">
                        <div class="flex gap-3 items-center">
                            <button x-data="{ copied: false, loading: false }" x-cloak @click="loading=true; await copyImage('{{ $image->url }}'); copied=true;loading=false;" class="text-sm flex items-center gap-1 hover:text-accent-600 dark:hover:text-accent-400">
                                <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" x-show="loading" viewBox="-1.5 -2.5 24 24" width="18" fill="currentColor"><path d="M17.83 4.194l.42-1.377a1 1 0 1 1 1.913.585l-1.17 3.825a1 1 0 0 1-1.248.664l-3.825-1.17a1 1 0 1 1 .585-1.912l1.672.511A7.381 7.381 0 0 0 3.185 6.584l-.26.633a1 1 0 1 1-1.85-.758l.26-.633A9.381 9.381 0 0 1 17.83 4.194zM2.308 14.807l-.327 1.311a1 1 0 1 1-1.94-.484l.967-3.88a1 1 0 0 1 1.265-.716l3.828.954a1 1 0 0 1-.484 1.941l-1.786-.445a7.384 7.384 0 0 0 13.216-1.792 1 1 0 1 1 1.906.608 9.381 9.381 0 0 1-5.38 5.831 9.386 9.386 0 0 1-11.265-3.328z"></path></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" x-show="!loading && copied" class="text-green-500" viewBox="-5 -7 24 24" width="20" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" x-show="!loading && !copied" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 15H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3h3l3 3v10a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-3zm0-2V7a2 2 0 0 1 2-2h2V2H2v11h4zm8.172-6H8v11h8V8.828L14.172 7z"></path></svg>
                                <span>{{ __('Copy') }}</span>
                            </button>

                            <a href="{{ $image->url }}" target="_blank" class="text-sm flex items-center hover:text-accent-600 dark:hover:text-accent-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M8 6.641l1.121-1.12a1 1 0 0 1 1.415 1.413L7.707 9.763a.997.997 0 0 1-1.414 0L3.464 6.934A1 1 0 1 1 4.88 5.52L6 6.641V1a1 1 0 1 1 2 0v5.641zM1 12h12a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2z"></path></svg>
                                <span class="hidden sm:block">{{ __('Download') }}</span>
                            </a>
                        </div>

                        <a wire:navigate href="{{ route('prompt.page', ['id' => $image->prompt_id]) }}" class="flex items-center text-main-500 hover:text-cyan-500">
                            <span>{{ __('AI') }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6.5 24 24" width="24" fill="currentColor"><path d="M7.828 2.414H2.243a1 1 0 1 1 0-2h8a.997.997 0 0 1 1 1v8a1 1 0 0 1-2 0V3.828l-6.779 6.779A1 1 0 0 1 1.05 9.192l6.778-6.778z"></path></svg>
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="pt-5">
            {{ $galleries->links() }}
        </div>
    @endif
</div>
