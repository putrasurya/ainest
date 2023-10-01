@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none bg-slate-50 border border-slate-200 focus:border-transparent focus:ring-cyan-500 focus:bg-white focus:ring-2 rounded-md']) !!}>
