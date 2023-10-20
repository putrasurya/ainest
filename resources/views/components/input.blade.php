@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none border-none bg-white dark:bg-slate-950 focus:ring-cyan-500 focus:ring-2 rounded-md']) !!}>
