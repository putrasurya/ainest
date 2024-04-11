@props(['fontsize' => 'text-xs'])

<span {{ $attributes->merge(['class' => $fontsize.' rounded font-semibold px-1 py-0.5']) }}>{{ $slot }}</span>