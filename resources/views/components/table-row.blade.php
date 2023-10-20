@props(['cols', 'href', 'extraClass'])

@php
    $css_class = implode(" ", [
        "grid grow grid-cols-$cols px-2 py-3 items-end",
        "bg-white dark:bg-slate-900 dark:group-even:bg-slate-900",
        "border-b border-slate-200 dark:border-slate-800 group-last:border-0 group-last:rounded-b-lg group-first:rounded-t-lg",
        "group-hover:bg-slate-100 dark:group-hover:bg-slate-950 group-hover:text-cyan-600 dark:group-hover:text-cyan-400",
        $extraClass ?? "",
    ]);
@endphp

@if (isset($href))
    <div class="relative flex items-center group w-full">
        <a wire:navigate href="{{ $href }}" class="{{ $css_class }}">
            {{ $slot }}
        </a>

        @isset($actions)
            {{ $actions }}
        @endisset
    </div>
@else
    <div class="relative flex items-center group w-full">
        <div class="{{ $css_class }}">
            {{ $slot }}
        </div>
    </div>
@endif
