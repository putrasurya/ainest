@props(['size'])

@php
    $size = [
        'xs' => 'p-0.5 px-1 text-sm',
        'sm' => 'p-1 px-2',
        'md' => 'p-2 px-4',
        'lg' => 'p-3 px-5'
    ][ $size ?? 'md' ]
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center bg-slate-700 dark:bg-slate-200 border border-transparent rounded-md font-medium text-sm text-white dark:text-slate-800 tracking-wider hover:bg-slate-700 dark:hover:bg-white focus:bg-slate-700 dark:focus:bg-white active:bg-slate-900 dark:active:bg-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 transition ease-in-out duration-150 '.$size]) }}>
    {{ $slot }}
</button>
