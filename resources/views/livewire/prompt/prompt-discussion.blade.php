<div>
    <section class="flex flex-col gap-1 mb-7">
        <x-editor-small wire:model="form.comment" placeholder="Share your thoughts and join the discussion..." class="bg-white rounded-lg">
            <x-slot name="buttons">
                <x-button-secondary wire:click="post_comment" size="sm" class="px-6">Post</x-button-secondary>
            </x-slot>
        </x-editor-small>
        <div class="text-right">
            <x-input-error for="form.comment" />
        </div>
    </section>

    @if ($prompt->discussions->isNotEmpty())
        <div class="flex flex-col bg-white rounded-xl">
            @foreach($prompt->discussions as $discussion)
                <livewire:prompt.prompt-comment wire:key="{{ $discussion->id }}" :comment="$discussion" :author="$author" />
            @endforeach
        </div>
    @else
        <div class="flex flex-col text-slate-400 items-center justify-center">
            <x-placeholder-discussion class="text-slate-300 w-96" />
            <h3 class="text-xl mt-5">There is no ongoing discussion here to view</h3>
            <p class="mt-2">or you can initiate the discussion yourself</p>
        </div>
    @endif

</div>
