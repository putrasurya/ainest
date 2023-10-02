@props(['size'])

@php
$size = [
    'xs' => 'p-0.5 px-1 text-sm',
    'sm' => 'p-1 px-2',
    'md' => 'p-2 px-4',
    'lg' => 'p-3 px-5'
][ $size ?? 'md' ]
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => 'bg-slate-200 hover:bg-slate-300 rounded-md text-slate-800 '.$size]) }}>
    {{ $slot }}
</button>
