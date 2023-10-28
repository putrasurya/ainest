@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none bg-main-50 dark:bg-main-950 border border-main-200 dark:border-main-800 focus:border-transparent focus:ring-accent-500 focus:bg-white focus:ring-2 rounded-md']) !!}>
