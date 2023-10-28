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

<{{ $tag }} {{ $tag === 'a' ? 'wire:navigate' : '' }} {{ $disabled }} {{ $attributes->merge(['class' => 'inline-flex items-center justify-center disabled:opacity-70 bg-accent-500 hover:bg-accent-600 rounded-lg text-white focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 focus:outline-none transition ease-in-out '.$size])->whereDoesntStartWith(['wire:navigate', 'disabled']) }}>
    {{ $slot }}
</{{ $tag }}>
