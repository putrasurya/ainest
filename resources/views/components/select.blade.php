<select {{ $attributes->merge(["class" => "py-2.5 bg-main-50 dark:bg-main-950 rounded-md border-0 text-sm focus:border-none focus:ring-accent-500"]) }}>
    {{ $slot }}
</select>
