<div class="py-7 pb-12">
    <x-slot:header>
        <x-mixed.page-title>{{ __('Extension') }}</x-mixed.page-title>
    </x-slot:header>

    <section>
        <x-scrollable class="pt-6">
            <x-table cols="8">
                <x-slot:header>
                    <span class="px-2 col-span-2">{{ __('Name') }}</span>
                    <span class="px-2 col-span-4">{{ __('Description') }}</span>
                    <span class="px-2 col-span-1 text-right">{{ __('Extension Version') }}</span>
                    <span class="px-2 col-span-1 text-right">{{ __('AiNest Version') }}</span>
                </x-slot:header>

                @foreach($extensions as $name => $extension)
                <a href="{{ route('admin.extension.'.\App\Helpers\Helper::CCDC($name).'.setting') }}">
                    <x-table-row wire:key="extension-{{ $extension->name }}">
                        <div class="px-2 col-span-2 truncate flex gap-3 items-center">
                            <svg class="{{ $configs[$name]->enabled ? 'text-green-500':'text-gray-500' }}" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -1.5 24 24" width="15" fill="currentColor">
                                <path d="M10 20.565c-5.523 0-10-4.477-10-10s4.477-10 10-10 10 4.477 10 10-4.477 10-10 10z"></path>
                            </svg>
                            {{ $extension->name }}
                        </div>
                        <div class="px-2 col-span-4 truncate">{{ $extension->description }}</div>
                        <div class="px-2 col-span-1 text-right truncate">{{ $extension->ext_version }}</div>
                        <div class="px-2 col-span-1 text-right truncate">
                            @if (!Composer\Semver\Semver::satisfies($ainest_version, $extension->ainest_version))
                            <span class="text-red-500">{{ $extension->ainest_version }}</span>
                            @else
                            {{ $extension->ainest_version }}
                            @endif
                        </div>
                    </x-table-row>
                </a>
                @endforeach
            </x-table>
        </x-scrollable>
    </section>
</div>