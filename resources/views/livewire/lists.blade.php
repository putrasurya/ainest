<div class="p-7 py-10">
    <x-slot name="header">
        <x-mixed.page-title>
            {{ __($title) }}
        </x-mixed.page-title>
    </x-slot>

    <x-mixed.prompts-list :prompts="$prompts" />
</div>
