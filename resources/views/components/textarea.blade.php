@props(['disabled' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none bg-slate-50 dark:bg-slate-950 border-none focus:ring-cyan-500 focus:ring-2 rounded-md']) !!}></textarea>
