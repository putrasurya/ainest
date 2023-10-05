@props(['user'])

<section class="flex gap-4 p-3 items-center justify-between border-b-2 border-b-slate-200 last:border-b-0">
    <a href="{{ route('user.profile', ['username' => $user->username]) }}" class="flex items-center gap-4">
        <figure class="inline-block w-12 h-12 rounded-full overflow-hidden shadow-sm">
            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full" />
        </figure>
        <div class="flex-grow">
            <span class="text-sm text-slate-400">{{ '@'.$user->username }}</span>
            <p class="whitespace-nowrap flex gap-4 items-end">{{ $user->name }}</p>
        </div>
    </a>
    <livewire:user.follow-button :user="$user" class="mr-3 px-4" />
</section>
