@props(['cols', 'extraClassHeader', 'class' => 'w-[700px]'])

{{--
    RESERVED TAILWIND GRID COLUMNS CLASS
    grid-cols-1
    grid-cols-2
    grid-cols-3
    grid-cols-4
    grid-cols-5
    grid-cols-6
    grid-cols-7
    grid-cols-8
    grid-cols-9
    grid-cols-10
    grid-cols-11
    grid-cols-12
    grid-cols-none
--}}

<section class="{{ $class }} md:w-full pr-5 sm:pr-6 md:pr-0 pl-5 sm:pl-6 md:pl-0">
    <div>
        <header class="grid grid-cols-{{ $cols }} px-2 py-2 text-sm bg-main-200 dark:bg-main-800 rounded-t-lg text-main-500 {{ $extraClassHeader ?? '' }}">
            {{ $header }}
        </header>

        <section class="w-full">
            {{ $slot }}
        </section>
    </div>

    @if (isset($pagination))
        <footer class="mt-5 {{ $extraClassHeader ?? '' }}">
            {{ $pagination }}
        </footer>
    @endif
</section>
