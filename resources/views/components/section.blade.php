<div {{ $attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="mt-5 md:mt-0 md:col-span-2">
        @if (isset($form))
            <div class="{{ $attributes->get('card') ? 'px-4 py-5 bg-white dark:bg-slate-900 sm:p-6' : '' }}  {{ isset($actions) ? 'sm:rounded-tl-md sm:rounded-tr-md' : 'sm:rounded-md' }}">
                <div class="grid grid-cols-6 gap-6">
                    {{ $form }}
                </div>
            </div>
        @endif

        @if (isset($plain))
            <div class="{{ isset($actions) ? 'sm:rounded-tl-md sm:rounded-tr-md' : 'sm:rounded-md' }}">
                <div class="grid grid-cols-6 gap-6">
                    {{ $plain }}
                </div>
            </div>
        @endif

        @if (isset($actions))
            <div class="flex items-center justify-end px-4 py-3 bg-slate-100 dark:bg-slate-950 text-right sm:px-6 sm:rounded-bl-md sm:rounded-br-md">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
