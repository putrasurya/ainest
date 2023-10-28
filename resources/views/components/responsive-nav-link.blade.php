@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full pl-3 pr-4 py-2 border-l-4 border-main-400 dark:border-main-600 text-left text-base font-medium text-main-700 dark:text-main-300 bg-main-50 dark:bg-main-900/50 focus:outline-none focus:text-main-800 dark:focus:text-main-200 focus:bg-main-100 dark:focus:bg-main-900 focus:border-main-700 dark:focus:border-main-300 transition duration-150 ease-in-out'
            : 'block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-main-600 dark:text-main-400 hover:text-main-800 dark:hover:text-main-200 hover:bg-main-50 dark:hover:bg-main-950 hover:border-main-300 dark:hover:border-main-700 focus:outline-none focus:text-main-800 dark:focus:text-main-200 focus:bg-main-50 dark:focus:bg-main-950 focus:border-main-300 dark:focus:border-main-700 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
