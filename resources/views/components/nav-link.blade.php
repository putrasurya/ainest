@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-main-400 dark:border-main-600 text-sm font-medium leading-5 text-main-900 dark:text-main-100 focus:outline-none focus:border-main-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-main-500 dark:text-main-400 hover:text-main-700 dark:hover:text-main-300 hover:border-main-300 dark:hover:border-main-700 focus:outline-none focus:text-main-700 dark:focus:text-main-300 focus:border-main-300 dark:focus:border-main-700 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
