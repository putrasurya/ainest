<div class="py-7">
    <x-slot name="header">
        <x-mixed.page-title>All Users</x-mixed.page-title>
    </x-slot>

    @if ($users->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">No Data</h3>
        </div>
    @else
        <x-table cols="8">
            <x-slot:header>
                <span class="px-2 col-span-2">Name</span>
                <span class="px-2 col-span-2">Username</span>
                <span class="px-2 col-span-2">Email</span>
                <span class="px-2 col-span-2">Role</span>
            </x-slot:header>

            <x-slot:pagination>
                {{ $users->links() }}
            </x-slot:pagination>

            @foreach($users as $user)
                <x-table-row wire:key="user-row-{{ $user->id }}" cols="8" href="{{ route('user.profile', ['username' => $user->username]) }}">
                    <div class="px-2 col-span-2 flex gap-3 items-center whitespace-nowrap overflow-hidden text-main-500  group-hover:text-accent-500">
                        <figure class="rounded-full overflow-hidden w-6 h-6"><img class="w-fit" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"></figure>
                        {{ $user->name }}
                    </div>
                    <div class="px-2 col-span-2 truncate group-hover:text-accent-500">{{ $user->username }}</div>
                    <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500">{{ $user->email }}</div>
                    <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500">
                        {{ implode(',', $user->roles->map(fn ($role) => $role->role)->toArray()) }}
                    </div>
                </x-table-row>
            @endforeach
        </x-table>
    @endif
</div>
