@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none border-none focus:ring-slate-300 focus:ring-2 rounded-md']) !!}>
