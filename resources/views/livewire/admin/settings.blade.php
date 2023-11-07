<div class="py-7">
    <x-slot:header>
        <x-mixed.page-title>Settings</x-mixed.page-title>
    </x-slot:header>

    <form wire:submit="save_theme">
        <x-section card>
            <x-slot:title>Theme</x-slot:title>
            <x-slot:description>Setup app main and accent color</x-slot:description>
            <x-slot:form>
                <div class="col-span-3">
                    <x-label for="main_color">Main Color</x-label>
                    <x-select wire:model="main_color" class="w-full mt-2">
                        <option value="slate">Slate</option>
                        <option value="gray">Gray</option>
                        <option value="zinc">Zinc</option>
                        <option value="neutral">Neutral</option>
                        <option value="stone">Stone</option>
                    </x-select>
                    <x-input-error for="main_color" />
                </div>
                <div class="col-span-3">
                    <x-label for="accent_color">Accent Color</x-label>
                    <x-select wire:model="accent_color" class="w-full mt-2">
                        <option value="red">Slate</option>
                        <option value="orange">Orange</option>
                        <option value="amber">Amber</option>
                        <option value="yellow">Yellow</option>
                        <option value="lime">Lime</option>
                        <option value="green">Green</option>
                        <option value="emerald">Emerald</option>
                        <option value="teal">Teal</option>
                        <option value="cyan">Cyan</option>
                        <option value="sky">Sky</option>
                        <option value="blue">Blue</option>
                        <option value="indigo">Indigo</option>
                        <option value="violet">Violet</option>
                        <option value="purple">Purple</option>
                        <option value="fuchsia">Fuchsia</option>
                        <option value="pink">Pink</option>
                        <option value="rose">Rose</option>
                    </x-select>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">Save Theme</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />

    <form wire:submit="save_logo_and_background">
        <x-section card>
            <x-slot:title>Logo & Background</x-slot:title>
            <x-slot:description>Setup app logo and background</x-slot:description>
            <x-slot:form>
                <div class="col-span-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="col-span-1">
                        <x-label for="desktop_logo_light">Desktop Logo (Light Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_light->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_light }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="desktop_logo_dark">Desktop Logo (Dark Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_desktop_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_desktop_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_desktop_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_desktop_logo_dark->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_desktop_logo_dark }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_light">Mobile Logo (Light Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_light" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_light" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_light)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_light->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_light }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="mobile_logo_dark">Mobile Logo (Dark Theme)</x-label>
                        <x-input-secondary type="file" wire:model="file_mobile_logo_dark" class="mt-2 p-2" />
                        <x-input-error for="file_mobile_logo_dark" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_mobile_logo_dark)
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $file_mobile_logo_dark->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-14 w-full object-contain rounded-md" src="{{ $url_mobile_logo_dark }}" alt="App desktop logo light theme">
                        @endif
                    </div>

                    <div class="col-span-2">
                        <div class="w-full h-0.5 bg-main-100/50 dark:bg-main-950/50"></div>
                    </div>

                    <div class="col-span-1">
                        <x-label for="authentication_background">Authentication Background Image</x-label>
                        <x-input-secondary type="file" wire:model="file_authentication_background" class="mt-2 p-2" />
                        <x-input-error for="file_authentication_background" />
                    </div>

                    <div class="col-span-1 bg-main-100 dark:bg-main-950 py-4 px-4 rounded-xl">
                        @if ($file_authentication_background)
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $file_authentication_background->temporaryUrl() }}" alt="App desktop logo light theme">
                        @else
                            <img class="h-52 w-full object-contain rounded-md" src="{{ $url_authentication_background }}" alt="App desktop logo light theme">
                        @endif
                    </div>
                </div>
            </x-slot:form>
            <x-slot:actions>
                <x-button type="submit">Save Changes</x-button>
            </x-slot:actions>
        </x-section>
    </form>

    <x-section-border />
</div>
