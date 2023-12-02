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
        <div class="flex flex-col gap-0">
            <section>
                <form wire:submit="search_user">
                    <div class="inline-flex max-w-full items-center gap-3 bg-white dark:bg-main-950 pl-3 rounded-lg">
                        <svg class="text-main-500" xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="18" fill="currentColor"><path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12zm6.32-1.094l3.58 3.58a1 1 0 1 1-1.415 1.413l-3.58-3.58a8 8 0 1 1 1.414-1.414z"></path></svg>
                        <span class="text-main-500">username:</span>
                        <x-input wire:model="input_search" />
                    </div>
                </form>
            </section>

            <x-scrollable>
                <x-table cols="10">
                    <x-slot:header>
                        <span class="px-2 col-span-2">Name</span>
                        <span class="px-2 col-span-2">Username</span>
                        <span class="px-2 col-span-2">Email</span>
                        <span class="px-2 col-span-2 text-right">Role</span>
                        <span class="px-2 col-span-2 text-right">Registered at</span>
                    </x-slot:header>

                    <x-slot:pagination>
                        {{ $users->links() }}
                    </x-slot:pagination>

                    @foreach($users as $user)
                        <x-table-row wire:key="user-row-{{ $user->id }}" cols="10" href="{{ route('user.profile', ['username' => $user->username]) }}">
                            <div class="px-2 col-span-2 flex gap-3 items-center whitespace-nowrap overflow-hidden text-main-500  group-hover:text-accent-500">
                                <figure class="rounded-full overflow-hidden w-6 h-6"><img class="w-full h-full object-cover" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"></figure>
                                {{ $user->name }}
                            </div>
                            <div class="px-2 col-span-2 truncate group-hover:text-accent-500">{{ $user->username }}</div>
                            <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500">{{ $user->email }}</div>
                            <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500 text-right">
                                {{ implode(',', $user->roles->map(fn ($role) => $role->role)->toArray()) }}
                            </div>
                            <div class="px-2 col-span-2 truncate text-main-500  group-hover:text-accent-500 text-right">{{ $user->created_at_long }}</div>
                        </x-table-row>
                    @endforeach
                </x-table>
            </x-scrollable>
        </div>
    @endif
</div>
