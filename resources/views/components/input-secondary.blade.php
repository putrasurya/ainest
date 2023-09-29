@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none border-none bg-slate-100 focus:ring-slate-300 focus:bg-white focus:ring-2 rounded-md']) !!}>
