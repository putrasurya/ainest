@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-base text-main-700 dark:text-main-300']) }}>
    {{ $value ?? $slot }}
</label>
