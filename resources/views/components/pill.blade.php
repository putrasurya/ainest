@props(['class' => ''])

<span class="uppercase py-1 px-3 text-xs relative inline text-center text-accent-500 bg-main-100 dark:bg-main-950 rounded-xl {{ $class }}">
    {{ $slot }}
</span>