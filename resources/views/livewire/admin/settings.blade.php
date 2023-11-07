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
</div>
