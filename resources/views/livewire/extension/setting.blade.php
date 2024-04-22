<div class="py-7">
    <x-mixed.page-title>
        <div class="flex justify-between items-end">
            <header class="flex items-center gap-3">
                <a href="{{ route('admin.extension') }}" class="hover:text-black dark:hover:text-white">
                    {{ __('Extension') }}
                </a>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="20" fill="currentColor">
                    <path d="M10.586 5.657l-3.95-3.95A1 1 0 0 1 8.05.293l5.657 5.657a.997.997 0 0 1 0 1.414L8.05 13.021a1 1 0 1 1-1.414-1.414l3.95-3.95H1a1 1 0 1 1 0-2h9.586z"></path>
                </svg>
                <span class="flex gap-2 items-center">
                    <svg class="{{ $enabled ? 'text-green-500':'text-gray-500' }}" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -1.5 24 24" width="15" fill="currentColor">
                        <path d="M10 20.565c-5.523 0-10-4.477-10-10s4.477-10 10-10 10 4.477 10 10-4.477 10-10 10z"></path>
                    </svg>
                    {{ $extension->name }}
                </span>
            </header>

            <div class="flex gap-4 items-end">
                <small>{{ $extension->ext_version }}</small>
                <x-switch wire:model="enabled" wire:change="update_enabled()" />
            </div>
        </div>
    </x-mixed.page-title>

    <section class="mt-6">
        @if (!Composer\Semver\Semver::satisfies(Helper::GetVersion(), $extension->ainest_version))
        <x-box-red class="mb-5">{{ __('This extension is not compatible with the current version of AiNest.') }}</x-box-red>
        @endif
        <p>{{ $extension->description }}</p>
    </section>
</div>