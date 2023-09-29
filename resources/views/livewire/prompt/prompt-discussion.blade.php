<div>
    <x-editor-small wire:ignore class="mb-7" placeholder="Share your thoughts and join the discussion...">
        <x-slot name="buttons">
            <button class="bg-slate-200 py-1 px-6 rounded-md">Post</button>
        </x-slot>
    </x-editor-small>

    <div class="flex flex-col bg-white rounded-xl p-3">
        <div class="flex items-start gap-2 pb-3 relative">
{{--            <div class="w-0.5 absolute bottom-0 top-0 left-5 -ml-0.25 bg-slate-300 z-0"></div>--}}
            <div class="h-1.5 absolute -left-3 -right-3 bottom-3 bg-slate-100 z-0"></div>

            <header class="z-10">
                <figure class="w-10 h-10 overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $author->profile_photo_url }}" /></figure>
            </header>

            <div class="flex flex-col gap-2">
                <div class="flex-grow rounded-lg px-1 text-sm">
                    <header class="flex justify-between">
                        <div class="flex gap-2">
                            <a href="/u/{{ $author->username }}" class="font-semibold">{{ $author->username }}</a>
                            <span class="bg-slate-300 rounded-md px-1.5">author</span>
                        </div>
                        <time class="text-xs self-start text-slate-500">2023/23/09 23:22</time>
                    </header>
                    <p>Kelemahan bldc hub ya gitu saya mewanti wanti beli molis buat nanjak minimal pake mid drive atau sidedrive</p>
                </div>

                <footer class="flex justify-between">
                    <div class="flex gap-4 items-center ">
                        <button class="text-sm flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
                            <span>Reply</span>
                        </button>

                        <button class="text-sm">Like</button>
                    </div>
                </footer>

                {{-- reply section --}}
                <section class="flex flex-col mt-2"></section>
            </div>
        </div>

        <div class="flex items-start gap-2 pb-3 relative">
{{--            <div class="w-0.5 absolute bottom-0 top-0 left-5 -ml-0.25 bg-slate-300 z-0"></div>--}}
            <div class="h-1.5 absolute -left-3 -right-3 bottom-3 bg-slate-100 z-0"></div>

            <header class="z-10">
                <figure class="w-10 h-10 overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $author->profile_photo_url }}" /></figure>
            </header>

            <div class="flex flex-col gap-2">
                <div class="flex-grow rounded-lg px-1 text-sm">
                    <header class="flex justify-between">
                        <div class="flex gap-2">
                            <a href="/u/{{ $author->username }}" class="font-semibold">{{ $author->username }}</a>
                            <span class="bg-slate-300 rounded-md px-1.5">author</span>
                        </div>
                        <time class="text-xs self-start text-slate-500">2023/23/09 23:22</time>
                    </header>
                    <p>Kelemahan bldc hub ya gitu saya mewanti wanti beli molis buat nanjak minimal pake mid drive atau sidedrive</p>
                </div>

                <footer class="flex gap-4">
                    <button class="text-sm flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
                        <span>Reply</span>
                    </button>

                    <button class="text-sm flex items-center gap-1">Like</button>
                </footer>

                {{-- reply section --}}
                <section class="flex flex-col mt-2">
                    <div class="flex items-start gap-2 pb-3 relative">
                        <div class="w-0.5 absolute bottom-0 top-0 left-5 -ml-0.25 bg-slate-300 z-0"></div>

                        <header class="z-10 relative">
                            <figure class="w-10 h-10 overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $author->profile_photo_url }}" /></figure>
                        </header>

                        <div class="flex flex-col gap-2">
                            <div class="flex-grow rounded-lg px-1 text-sm">
                                <header class="flex gap-2">
                                    <a href="/u/{{ $author->username }}" class="font-semibold">MiraiByte</a>
                                </header>
                                <p>Kelemahan bldc hub ya gitu saya mewanti wanti beli molis buat nanjak minimal pake mid drive atau sidedrive</p>
                            </div>

                            <footer class="flex gap-4">
                                <button class="text-sm flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
                                    <span>Reply</span>
                                </button>

                                <button class="text-sm flex items-center gap-1">Like</button>
                            </footer>

                            {{-- reply section --}}
                            <section></section>
                        </div>
                    </div>

                    <div class="flex items-start gap-2 pb-3 relative">
                        <header>
                            <figure class="w-10 h-10 overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $author->profile_photo_url }}" /></figure>
                        </header>

                        <div class="flex flex-col gap-2">
                            <div class="flex-grow rounded-lg px-1 text-sm">
                                <header class="flex gap-2">
                                    <a href="/u/{{ $author->username }}" class="font-semibold">Konoyoaro</a>
                                </header>
                                <p>Kelemahan bldc hub ya gitu saya mewanti wanti beli molis buat nanjak minimal pake mid drive atau sidedrive</p>
                            </div>

                            <footer class="flex gap-4">
                                <button class="text-sm flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
                                    <span>Reply</span>
                                </button>

                                <button class="text-sm flex items-center gap-1">Like</button>
                            </footer>

                            {{-- reply section --}}
                            <section></section>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="flex items-start gap-2 pb-3 relative">
{{--            <div class="w-0.5 absolute bottom-0 top-0 left-5 -ml-0.25 bg-slate-300 z-0"></div>--}}
{{--            <div class="h-1.5 absolute -left-3 -right-3 bottom-3 bg-slate-100 z-0"></div>--}}

            <header>
                <figure class="w-10 h-10 overflow-hidden rounded-full"><img alt="profile photo" class="w-full" src="{{ $author->profile_photo_url }}" /></figure>
            </header>

            <div class="flex flex-col gap-2">
                <div class="flex-grow rounded-lg px-1 text-sm">
                    <header class="flex justify-between">
                        <div class="flex gap-2">
                            <a href="/u/{{ $author->username }}" class="font-semibold">{{ $author->username }}</a>
                            <span class="bg-slate-300 rounded-md px-1.5">author</span>
                        </div>
                        <time class="text-xs self-start text-slate-500">2023/23/09 23:22</time>
                    </header>
                    <p>Kelemahan bldc hub ya gitu saya mewanti wanti beli molis buat nanjak minimal pake mid drive atau sidedrive</p>
                </div>

                <footer class="flex gap-4">
                    <button class="text-sm flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2.5 24 24" width="20" fill="currentColor"><path d="M9.378 12H17a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1 1 1 0 0 1 1 1v3.013L9.378 12zM3 0h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-6.958l-6.444 4.808A1 1 0 0 1 2 18.006V14a2 2 0 0 1-2-2V3a3 3 0 0 1 3-3z"></path></svg>
                        <span>Reply</span>
                    </button>

                    <button class="text-sm flex items-center gap-1">Like</button>
                </footer>

                {{-- reply section --}}
                <section class="flex flex-col mt-2"></section>
            </div>
        </div>

    </div>
</div>
