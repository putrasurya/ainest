@props(['user'])

<section class="relative flex gap-4 p-3 items-center justify-between border-b-2 border-b-slate-200 dark:border-b-slate-800 last:border-b-0">
    <a href="{{ route('user.profile', ['username' => $user->username]) }}" class="flex items-center gap-4">
        <figure class="inline-block w-12 h-12 rounded-full overflow-hidden shadow-sm">
            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full" />
        </figure>
        <div class="flex-grow">
            <span class="text-sm text-slate-400 dark:text-slate-600">{{ '@'.$user->username }}</span>
            <p class="whitespace-nowrap flex gap-4 items-end">{{ $user->name }}</p>
        </div>
    </a>
    <livewire:user.follow-button :user="$user" class="sm:hidden z-10 absolute top-3 text-xs right-3 px-4" />
    <livewire:user.follow-button :user="$user" class="hidden sm:block mr-3 px-4" />
</section>
