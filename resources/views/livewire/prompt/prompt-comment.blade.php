<div class="flex items-start gap-2 relative {{ !$is_reply ? 'border-b-4 border-slate-200 py-3 px-3 last:border-0' : 'py-2 first:pt-0' }}">
    @if ($is_reply)
        <div class="w-0.5 absolute -bottom-3 top-3 left-5 -ml-0.25 bg-slate-200 z-0"></div>
    @endif

    <header class="z-10">
        <figure class="w-{{ $is_reply ? '10' : '12' }} h-{{ $is_reply ? '10' : '12' }} overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $comment->user->profile_photo_url }}" /></figure>
    </header>

    <div class="flex flex-col gap-2 flex-grow">
        <div class="flex-grow rounded-lg px-1 text-sm">
            <header class="flex justify-between">
                <div class="flex gap-2 flex-grow">
                    <a wire:navigate href="{{ route('user.profile', ['username' => $comment->user->username]) }}" class="font-semibold">{{ $comment->user->username }}</a>

                    @if($comment->user->is($author))
                        <span class="bg-slate-300 rounded-md px-1.5">author</span>
                    @endif

                </div>
                <time class="text-xs self-start text-slate-500">{{ $comment->created_at_long }}</time>
            </header>

            <div>{!! $comment->comment !!}</div>
        </div>

        <footer class="flex justify-between">
            <div class="flex gap-4 items-center ">
                @if ($comment->total_replies > 0)
                    <button wire:click="toggle_replies" class="text-sm flex items-center gap-1 text-slate-500 hover:text-slate-800">
                        @if ($show_replies)
                            <figure class="self-start">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -4.5 24 24" width="17" fill="currentColor"><path d="M6 4.071l-3.95 3.95A1 1 0 0 1 .636 6.607L6.293.95a.997.997 0 0 1 1.414 0l5.657 5.657A1 1 0 0 1 11.95 8.02L8 4.07v9.586a1 1 0 1 1-2 0V4.07z"></path></svg>
                            </figure>
                            <span>Hide Replies</span>
                        @else
                            <figure class="self-start">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -4.5 24 24" width="17" fill="currentColor"><path d="M8 11.243l3.95-3.95a1 1 0 1 1 1.414 1.414l-5.657 5.657a.997.997 0 0 1-1.414 0L.636 8.707A1 1 0 1 1 2.05 7.293L6 11.243V1.657a1 1 0 1 1 2 0v9.586z"></path></svg>
                            </figure>
                            <span>Show {{ $comment->total_replies }} Replies</span>
                        @endif
                    </button>
                @endif

                <button wire:click="toggle_comment_box" class="text-sm text-slate-500 hover:text-slate-800">
                    <span>Reply</span>
                </button>

                <livewire:prompt.button-comment-like :likes="$comment->total_likes" :comment="$comment" />
            </div>
        </footer>

        @if($open_comment_box)
            <section class="mb-3 mt-1 flex gap-3">
                <figure class="overflow-hidden rounded-full w-10 h-10"><img src="{{ auth()->user()->profile_photo_url }}" alt="user photo" /></figure>

                <div class="border border-slate-300 rounded-lg grow">
                    <x-editor-small wire:model="form.comment" class="bg-slate-50 text-sm" placeholder="Reply to comment">
                        <x-slot name="buttons">
                            <button wire:click="post_comment" class="bg-slate-200 py-1 px-6 rounded-md hover:bg-slate-300">Post</button>
                        </x-slot>
                    </x-editor-small>
                    <div class="text-right">
                        <x-input-error for="form.comment" />
                    </div>
                </div>
            </section>
        @endif

        {{-- replies section--}}
        @if($show_replies)
            <section class="flex flex-col mt-2">
                @foreach($comment->replies as $reply)
                    <livewire:prompt.prompt-comment wire:key="{{ $reply->id }}" :comment="$reply" :author="$author" :is_reply="true" />
                @endforeach
            </section>
        @endif
    </div>
</div>
