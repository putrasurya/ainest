@props(['class' => ''])

<div class="px-3.5 py-2 pr-4 bg-red-300 text-red-900 rounded-md border-l-8 border-l-red-900 {{ $class }}">
    {{ $slot }}
</div>
