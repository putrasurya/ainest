@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none border-none bg-white dark:bg-main-950 focus:ring-accent-500 focus:ring-2 rounded-md']) !!}>
