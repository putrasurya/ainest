<label x-cloak x-data="{ active: {{ $attributes->has('checked') ? 'true' : 'false' }} }" x-modelable="active" {{ $attributes }} class="flex items-center cursor-pointer">
    <div class="relative">
        <input type="checkbox" class="sr-only" x-model="active" :checked="active">
        <div x-bind:class="{ 'bg-gray-500': !active, 'bg-accent-500': active }" class="block w-11 h-6 rounded-full"></div>
        <div x-bind:class="{ 'left-1': !active, 'right-1': active }" class="dot absolute top-1 bg-white w-4 h-4 rounded-full transition"></div>
    </div>
</label>