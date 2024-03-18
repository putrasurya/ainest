<div class="overflow-x-auto overflow-y-hidden flex items-start gap-2 relative {{ !$is_reply ? 'border-b-4 border-main-200 dark:border-main-800 py-3 px-3 last:border-0' : 'py-2 first:pt-0' }}">
    @if ($is_reply)
        <div class="w-0.5 absolute -bottom-3 top-3 ltr:left-5 rtl:right-5 ltr:-ml-0.25 rtl:-mr-0.25 bg-main-200 dark:bg-main-800 z-0"></div>
    @endif

    <header class="z-10">
        <figure class="w-{{ $is_reply ? '10' : '12' }} h-{{ $is_reply ? '10' : '12' }} overflow-hidden rounded-full"><img alt="{{ __('profile photo') }}" class="w-full" src="{{ $comment->user->profile_photo_url }}" /></figure>
    </header>

    <div class="flex flex-col gap-2 flex-grow">
        <div class="flex-grow rounded-lg px-1 text-sm">
            <header class="flex justify-between gap-5">
                <div class="flex gap-2 flex-grow">
                    <a wire:navigate href="{{ route('user.profile', ['username' => $comment->user->username]) }}" class="font-medium">{{ $comment->user->username }}</a>

                    @if($comment->user->is($author))
                        <span class="bg-main-300 dark:bg-main-700 rounded-md px-1.5">{{ __('author') }}</span>
                    @endif

                </div>
                <time class="whitespace-nowrap text-xs self-start text-main-500">{{ $comment->created_at_long }}</time>
            </header>

            <div>{!! $comment->comment !!}</div>
        </div>

        <footer class="flex justify-between">
            <div class="flex gap-4 items-center ">
                @if ($comment->total_replies > 0)
                    <button wire:click="toggle_replies" class="text-sm flex items-center gap-1 text-main-500 hover:text-main-800 dark:hover:text-main-200">
                        @if ($show_replies)
                            <figure class="self-start">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -4.5 24 24" width="17" fill="currentColor"><path d="M6 4.071l-3.95 3.95A1 1 0 0 1 .636 6.607L6.293.95a.997.997 0 0 1 1.414 0l5.657 5.657A1 1 0 0 1 11.95 8.02L8 4.07v9.586a1 1 0 1 1-2 0V4.07z"></path></svg>
                            </figure>
                            <span>{{ __('Hide Replies') }}</span>
                        @else
                            <figure class="self-start">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -4.5 24 24" width="17" fill="currentColor"><path d="M8 11.243l3.95-3.95a1 1 0 1 1 1.414 1.414l-5.657 5.657a.997.997 0 0 1-1.414 0L.636 8.707A1 1 0 1 1 2.05 7.293L6 11.243V1.657a1 1 0 1 1 2 0v9.586z"></path></svg>
                            </figure>
                            <span class="whitespace-nowrap">{{ __('Show') }} {{ $comment->total_replies }} {{ __('Replies') }}</span>
                        @endif
                    </button>
                @endif

                <button wire:click="toggle_comment_box" class="text-sm text-main-500 hover:text-main-800 dark:hover:text-main-200">
                    <span>{{ __('Reply') }}</span>
                </button>

                <livewire:prompt.button-comment-like :likes="$comment->total_likes" :comment="$comment" />
            </div>
        </footer>

        @if($open_comment_box)
            <section class="mb-3 mt-1 flex gap-3">
                <figure class="overflow-hidden rounded-full w-10 h-10"><img src="{{ auth()->user()->profile_photo_url }}" alt="{{ __('user photo') }}" /></figure>

                <div class="border border-main-300 dark:border-main-700 rounded-lg grow">
                    <x-editor-small wire:model="form.comment" class="bg-main-50 dark:bg-main-950 text-sm" placeholder="{{ __('Reply to comment') }}">
                        <x-slot name="buttons">
                            <x-button-primary wire:click="post_comment" size="sm" class="xl:px-6">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="24" fill="currentColor"><path d="M5.978 14.969a.38.38 0 0 1 .002-.033l-.002.033zm.001-.167a1.36 1.36 0 0 0 .001.003v-.003zm.04 1.9c2.678-2.462 3.007-2.656 3.793-2.734C13.364 13.615 16 11.01 16 8.004c0-3.26-3.085-6.003-7-6.003S2 4.745 2 8.004c0 1.893 1.175 3.767 3.054 4.957.783.495.958 1.117.941 1.778a2.548 2.548 0 0 1-.009.15c.022.33.032.92.033 1.814zm3.99-.743c-.185.018-1.625 1.276-4.32 3.774a1 1 0 0 1-1.68-.742c.02-2.362.011-3.709-.024-4.04-.018-.173.032-.28 0-.3C1.708 13.212 0 10.775 0 8.005 0 3.584 4.03 0 9 0s9 3.584 9 8.004c0 4.117-3.495 7.509-7.99 7.955z"></path></svg>
                            </x-button-primary>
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
                    <livewire:prompt.prompt-comment wire:key="reply-{{ $reply->id }}" :comment="$reply" :author="$author" :is_reply="true" />
                @endforeach
            </section>
        @endif
    </div>
</div>
