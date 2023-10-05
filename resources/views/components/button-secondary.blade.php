@props(['size', 'buttonType'])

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
][ $buttonType ?? 'button' ]
@endphp

<{{ $tag }} {{ $tag === 'a' ? 'wire:navigate' : '' }} {{ $attributes->merge(['type' => 'button', 'class' => 'cursor-pointer inline-flex items-center justify-center disabled:opacity-70 bg-slate-200 hover:bg-slate-300 rounded-md text-slate-800 focus:ring-2 focus:ring-offset-2 focus:ring-slate-300 focus:outline-none transition ease-in-out '.$size])->whereDoesntStartWith('wire:navigate') }}>
    {{ $slot }}
</{{ $tag }}>

