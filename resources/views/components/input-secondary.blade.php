@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 focus:border-transparent focus:ring-cyan-500 focus:bg-white focus:ring-2 rounded-md']) !!}>
