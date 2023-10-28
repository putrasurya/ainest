@props(['disabled' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'outline-none bg-main-50 dark:bg-main-950 border-none focus:ring-accent-500 focus:ring-2 rounded-md']) !!}></textarea>
