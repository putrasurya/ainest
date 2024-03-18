@props(['class' => ''])

<div class="overflow-x-auto pb-6 -mr-5 sm:-mr-6 md:-mr-0 -ml-5 sm:-ml-6 md:-ml-0 {{ $class }}">
    <div class="max-w-0 md:max-w-full">
        {{ $slot }}
    </div>
</div>
