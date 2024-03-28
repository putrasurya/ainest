@props(['class' => ''])

<div class="px-3.5 py-2 pr-4 bg-slate-300 text-slate-900 rounded-md border-l-8 border-l-slate-900 {{ $class }}">
    {{ $slot }}
</div>
