<div>
    @if ($user_has_preference)
        <x-select wire:model="current_lang" wire:change="change_lang($event.target.value)">
            @foreach ($langs as $lang)
            <option value="{{ $lang }}">{{ strtoupper($lang) }}</option>
            @endforeach
        </x-select>
    @endif
</div>