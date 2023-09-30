<div>
    <section class="flex flex-col gap-1 mb-7">
        <x-editor-small wire:model="form.comment" placeholder="Share your thoughts and join the discussion..." class="bg-white rounded-lg">
            <x-slot name="buttons">
                <button wire:click="post_comment" class="bg-slate-200 py-1 px-6 rounded-md hover:bg-slate-300">Post</button>
            </x-slot>
        </x-editor-small>
        <div class="text-right">
            <x-input-error for="form.comment" />
        </div>
    </section>

    <div class="flex flex-col bg-white rounded-xl">
        @foreach($prompt->discussions as $discussion)
            <livewire:prompt.prompt-comment wire:key="{{ $discussion->id }}" :comment="$discussion" :author="$author" />
        @endforeach
    </div>

</div>
