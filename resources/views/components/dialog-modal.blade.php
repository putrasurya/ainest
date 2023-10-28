@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-4">
        <div class="text-lg font-medium text-main-900 dark:text-main-100">
            {{ $title }}
        </div>

        <div class="mt-4 text-sm text-main-600 dark:text-main-400">
            {{ $content }}
        </div>
    </div>

    <div class="flex flex-row justify-end px-6 py-4 bg-main-100 dark:bg-main-800 text-right">
        {{ $footer }}
    </div>
</x-modal>
