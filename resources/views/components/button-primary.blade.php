@props(['size'])

@php
    $size = [
        'xs' => 'p-0.5 px-1 text-sm',
        'sm' => 'p-1 px-2',
        'md' => 'p-2 px-4',
        'lg' => 'p-3 px-5'
    ][ $size ?? 'md' ]
@endphp

<button {{ $attributes->merge(['class' => 'disabled:opacity-70 bg-cyan-500 hover:bg-cyan-600 rounded-lg text-white focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 focus:outline-none transition ease-in-out '.$size]) }}>
    {{ $slot }}
</button>
