@props(['size', 'buttonType', 'disabled'])

@php
$size = [
    'xs' => 'p-0.5 px-1 text-sm gap-0.5',
    'sm' => 'p-1 px-2 gap-1',
    'md' => 'p-2 px-4 gap-1.5',
    'lg' => 'p-3 px-5 gap-2'
][ $size ?? 'md' ];

$tag = [
    'anchor' => 'a',
    'button' => 'button'
][ $buttonType ?? 'button' ];

$disabled = [
    true => ' disabled ',
    false => ''
][ $disabled ?? false ];
@endphp

<{{ $tag }} {{ $tag === 'a' ? 'wire:navigate' : '' }} {{ $disabled }} {{ $attributes->merge(['type' => 'button', 'class' => 'cursor-pointer inline-flex items-center justify-center disabled:opacity-70 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-md text-slate-800 dark:text-slate-200 focus:ring-2 focus:ring-offset-2 focus:ring-slate-300 dark:focus:ring-slate-700 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed transition ease-in-out '.$size])->whereDoesntStartWith(['wire:navigate', 'disabled']) }}>
    {{ $slot }}
</{{ $tag }}>

