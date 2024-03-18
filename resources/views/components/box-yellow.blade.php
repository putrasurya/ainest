@props(['class' => ''])

<div class="px-3.5 py-2 pr-4 bg-yellow-500 text-yellow-900 rounded-md border-l-8 border-l-yellow-900 {{ $class }}">
    {{ $slot }}
</div>
