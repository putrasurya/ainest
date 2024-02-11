@props(["wireModel", "class"])

<div x-data="{ isDragging: false }"
     x-on:dragover.window="isDragging = true"
     x-on:dragleave.window="isDragging = false"
     x-on:drop.window="isDragging = false"
     class="relative w-full h-20 border-dashed border-2 bg-main-50 dark:bg-main-950 border-main-400 dark:border-main-600 dark:hover:border-accent-500 hover:border-accent-500 {{ $class }}"
     :class="{ 'bg-accent-50 border-accent-500 dark:bg-accent-900': isDragging }">
    <input type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" wire:model="{{ $wireModel }}" />
    <div class="flex items-center justify-center h-full p-5 text-center">
        <span class="text-main-500">{{ __('Drag and drop an image here, or click to select an image.') }}</span>
    </div>
</div>