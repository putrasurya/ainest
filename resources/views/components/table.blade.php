@props(['cols', 'extraClassHeader'])

<section class="w-[700px] md:w-full pr-5 sm:pr-6 md:pr-0 pl-5 sm:pl-6 md:pl-0">
    <div>
        <header class="grid grid-cols-{{ $cols }} px-2 py-2 text-sm bg-slate-200 dark:bg-slate-800 rounded-t-lg text-slate-500 {{ $extraClassHeader ?? '' }}">
            {{ $header }}
        </header>

        <section class="w-full">
            {{ $slot }}
        </section>
    </div>

    @if (isset($pagination))
        <footer class="sm:pl-3 sm:pr-11 mt-5">
            {{ $pagination }}
        </footer>
    @endif
</section>
