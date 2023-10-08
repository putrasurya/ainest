<aside x-data="{ minimize: false }"
        class="relative z-50 w-[280px] bg-slate-100 border-r border-slate-300"
        :class="minimize ? 'sm:w-[80px]' : 'sm:w-[280px]'">

    <button @click="minimize = !minimize" class="absolute w-6 h-6 -right-3 top-5 bg-slate-50 hover:bg-slate-200 rounded-full border border-slate-300 text-slate-400 flex items-center justify-center">
        <svg :class="minimize && 'hidden'" class="-ml-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="-8 -5 24 24" width="18" fill="currentColor"><path d="M2.757 7l4.95 4.95a1 1 0 1 1-1.414 1.414L.636 7.707a1 1 0 0 1 0-1.414L6.293.636A1 1 0 0 1 7.707 2.05L2.757 7z"></path></svg>
        <svg :class="!minimize && 'hidden'" class="-mr-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="-8 -5 24 24" width="18" fill="currentColor"><path d="M5.314 7.071l-4.95-4.95A1 1 0 0 1 1.778.707l5.657 5.657a1 1 0 0 1 0 1.414l-5.657 5.657a1 1 0 0 1-1.414-1.414l4.95-4.95z"></path></svg>
    </button>


    <nav
        class="p-4 pb-10 flex flex-col gap-9"
        :class="minimize ? 'items-center justify-center' : 'px-10'">

        <div class="shrink-0 flex items-center">
            <a href="{{ route('lists.explore') }}">
                <figure :class="minimize && 'hidden'">
                    <x-application-mark />
                </figure>
                <figure :class="!minimize && 'hidden'">
                    <x-application-logo />
                </figure>
            </a>
        </div>

        <x-button-secondary wire:navigate button-type="anchor" href="{{ route('prompt.create') }}">
            <svg :class="!minimize && '-ml-2'" xmlns="http://www.w3.org/2000/svg" viewBox="-4.5 -4.5 24 24" width="24" fill="currentColor"><path d="M8.9 6.9v-5a1 1 0 1 0-2 0v5h-5a1 1 0 1 0 0 2h5v5a1 1 0 1 0 2 0v-5h5a1 1 0 1 0 0-2h-5z"></path></svg>
            <span x-show="!minimize">Create Prompt</span>
        </x-button-secondary>

        <div role="navigation"
                class="flex flex-col gap-4"
                :class="minimize && 'justify-center items-center'">

            <strong x-show="!minimize" class="block text-sm text-slate-400 tracking-wider uppercase">User</strong>
            <svg x-show="minimize" class="text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>

            <nav
                class="flex flex-col gap-4 text-slate-500"
                :class="minimize && 'items-center justify-center'">
                <a
                    wire:navigate
                    href="{{ route('lists.explore') }}"
                    class="{{ Route::is('lists.explore') ? 'text-cyan-500 font-medium' : '' }} flex gap-3 items-center"
                    :class="minimize && 'group relative'">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="24" fill="currentColor"><path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12zm6.32-1.094l3.58 3.58a1 1 0 1 1-1.415 1.413l-3.58-3.58a8 8 0 1 1 1.414-1.414z"></path></svg>
                    <span :class="!minimize ? '' : 'whitespace-nowrap absolute left-full bg-slate-100 pl-2 py-2 pr-3 rounded-r-xl hidden group-hover:block'">Explore</span>
                </a>
                <a
                    wire:navigate
                    href="{{ route('lists.my') }}"
                    class="{{ Route::is('lists.my') ? 'text-cyan-500 font-medium' : '' }} flex gap-3 items-center"
                    :class="minimize && 'group relative'">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -3 24 24" width="24" fill="currentColor"><path d="M2.079 15.921c.815.816 5.102-.95 8.997-4.845 3.895-3.895 5.66-8.182 4.845-8.997-.815-.816-5.102.95-8.997 4.845-3.895 3.895-5.66 8.182-4.845 8.997zM.694 17.306c-1.91-1.912.258-7.18 4.845-11.767S15.394-1.217 17.306.694c1.91 1.912-.258 7.18-4.845 11.767S2.606 19.217.694 17.306z"></path><path d="M6.924 11.076c3.895 3.895 8.182 5.66 8.997 4.845.816-.815-.95-5.102-4.845-8.997-3.895-3.895-8.182-5.66-8.997-4.845-.816.815.95 5.102 4.845 8.997zm-1.385 1.385C.952 7.874-1.217 2.606.694.694c1.912-1.91 7.18.258 11.767 4.845s6.756 9.855 4.845 11.767c-1.912 1.91-7.18-.258-11.767-4.845z"></path><circle cx="9" cy="9" r="2"></circle></svg>
                    <span :class="!minimize ? '' : 'whitespace-nowrap absolute left-full bg-slate-100 pl-2 py-2 pr-3 rounded-r-xl hidden group-hover:block'">My Prompts</span>
                </a>
                <a
                    wire:navigate
                    href="{{ route('lists.favorite') }}"
                    class="{{ Route::is('lists.favorite') ? 'text-cyan-500 font-medium' : '' }} flex gap-3 items-center"
                    :class="minimize && 'group relative'">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="24" fill="currentColor"><path d="M3.636 7.208L10 13.572l6.364-6.364a3 3 0 1 0-4.243-4.243L10 5.086l-2.121-2.12a3 3 0 0 0-4.243 4.242zM9.293 1.55l.707.707.707-.707a5 5 0 1 1 7.071 7.071l-7.07 7.071a1 1 0 0 1-1.415 0l-7.071-7.07a5 5 0 1 1 7.07-7.071z"></path></svg>
                    <span :class="!minimize ? '' : 'whitespace-nowrap absolute left-full bg-slate-100 pl-2 py-2 pr-3 rounded-r-xl hidden group-hover:block'">Favorites</span>
                </a>
                <a
                    wire:navigate
                    href="{{ route('workbook') }}"
                    class="{{ Route::is('workbook') ? 'text-cyan-500 font-medium' : '' }} flex gap-3 items-center"
                    :class="minimize && 'group relative'">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="24" fill="currentColor"><path d="M5 18v2H3v-2H0V0h11a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5zM3 2H2v14h1V2zm2 0v14h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H5zm1 2h5v2H6V4zm0 3h5v2H6V7z"></path></svg>
                    <span :class="!minimize ? '' : 'whitespace-nowrap absolute left-full bg-slate-100 pl-2 py-2 pr-3 rounded-r-xl hidden group-hover:block'">Workbook</span>
                </a>
            </nav>
        </div>

        <div role="navigation"
             class="flex flex-col gap-4"
             :class="minimize && 'justify-center items-center'">

            <strong x-show="!minimize" class="block text-sm text-slate-400 tracking-wider uppercase">Saved Tags</strong>
            <svg x-show="minimize" class="text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>

            <nav class="flex flex-col items-start gap-4 text-slate-500"
                :class="!minimize && 'overflow-hidden'">
                @foreach ($saved_tags as $tags)
                    <a
                        wire:key="{{ $tags->id }}"
                        wire:navigate
                        href="{{ route('lists.explore.tags', ['tag' => $tags->tag]) }}"
                        class="{{ Route::isWith('lists.explore.tags', $tags->tag) ? 'text-cyan-500 font-medium' : '' }} flex gap-3 items-center"
                        :class="minimize && 'group relative'">
                        <svg class="flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M6 6v2h2V6H6zm0-2h2V1a1 1 0 1 1 2 0v3h3a1 1 0 0 1 0 2h-3v2h3a1 1 0 0 1 0 2h-3v3a1 1 0 0 1-2 0v-3H6v3a1 1 0 0 1-2 0v-3H1a1 1 0 1 1 0-2h3V6H1a1 1 0 1 1 0-2h3V1a1 1 0 1 1 2 0v3z"></path></svg>
                        <span :class="!minimize ? '' : 'absolute left-full bg-slate-100 pl-2 py-2 pr-3 rounded-r-xl hidden group-hover:block'">{{ $tags->tag }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        {{ time() }}
    </nav>
</aside>
