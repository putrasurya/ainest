@props(['cols', 'href', 'extraClass'])
@aware(['cols'])

@php
    $css_class = implode(" ", [
        "grid grow grid-cols-$cols px-2 py-3 items-end",
        "bg-white dark:bg-main-900 dark:group-even:bg-main-900",
        "border-b border-main-200 dark:border-main-800 group-last:border-0 group-last:rounded-b-lg group-first:rounded-t-lg",
        "group-hover:bg-main-100 dark:group-hover:bg-main-950 group-hover:text-accent-600 dark:group-hover:text-accent-400",
        $extraClass ?? "",
    ]);
@endphp

@if (isset($href))
    <div class="relative flex items-center group w-full">
        @isset($heading)
            {{ $heading }}
        @endisset

        <a wire:navigate href="{{ $href }}" class="{{ $css_class }}">
            {{ $slot }}
        </a>

        @isset($actions)
            {{ $actions }}
        @endisset
    </div>
@else
    <div class="relative flex items-center group w-full">
        @isset($heading)
            {{ $heading }}
        @endisset

        <div class="{{ $css_class }}">
            {{ $slot }}
        </div>

        @isset($actions)
            {{ $actions }}
        @endisset
    </div>
@endif
