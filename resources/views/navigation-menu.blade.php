<nav x-data="{ open: false }" class="bg-main-100 dark:bg-main-900 border-b border-main-300 dark:border-main-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex grow md:shrink">
                <livewire:layouts.search-bar />
            </div>

            <div class="hidden md:flex md:items-center ltr:sm:ml-6 rtl:sm:mr-6 md:gap-3">
                <livewire:layouts.membership-bar />
                <livewire:layouts.light-dark-bar />
                <livewire:layouts.language-preference/>

                <!-- Settings Dropdown -->
                <div class="ltr:ml-3 rtl:mr-3 relative">
                    <x-dropdown width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm border-2 border-main-200 dark:border-main-800 rounded-full focus:outline-none focus:border-main-300 dark:focus:border-main-700 transition">
                                    <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-main-500 bg-main-50 dark:bg-main-950 hover:text-main-700 dark:hover:text-main-300 focus:outline-none transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}

                                        <svg class="rtl:mr-2 ltr:ml-2 rtl:-ml-0.5 ltr:-mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <a wire:navigate href="{{ route('user.profile', ['username' => auth()->user()->username]) }}" class="block px-4 py-2 hover:bg-main-100 dark:hover:bg-main-900">
                                <div class="flex items-center">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <div class="shrink-0 ltr:mr-3 rtl:ml-3">
                                            <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                        </div>
                                    @endif

                                    <div class="truncate">
                                        <div class="font-medium text-sm text-main-800 dark:text-main-200 truncate">{{ Auth::user()->name }}</div>
                                        <div class="font-medium text-xs text-main-500 truncate">{{ '@'.Auth::user()->username }}</div>
                                    </div>
                                </div>
                            </a>

                            <x-dropdown-link wire:navigate href="{{ route('profile.show') }}">
                                {{ __('Settings') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures() && App\Helpers\Helper::HasApiAccess())
                                <x-dropdown-link wire:navigate href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-main-200 dark:border-main-800"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                         @click.prevent="$root.submit();">
                                    <span class="text-red-500">{{ __('Log Out') }}</span>
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center md:hidden" x-cloak>
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md text-main-400 dark:text-main-500 hover:text-main-500 dark:hover:text-main-400 hover:bg-main-100 dark:hover:bg-main-900 focus:outline-none focus:bg-main-100 dark:focus:bg-main-900 focus:text-main-500 dark:focus:text-main-400 transition duration-150 ease-in-out">
                    <div x-show="!open" class="border border-main-300 rounded-full">
                        <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                    <svg x-show="open" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden">
        <div class="pt-2 pb-3 space-y-1 px-5">
            <livewire:layouts.membership-bar />
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-main-200 dark:border-main-600">
            <a wire:navigate href="{{ route('user.profile', ['username' => auth()->user()->username]) }}" class="flex items-center px-4 hover:bg-main-50 dark:hover:bg-main-950">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 mr-3">
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div class="truncate">
                    <div class="font-medium text-base text-main-800 dark:text-main-200 truncate">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-main-500 truncate">{{ '@'.Auth::user()->username }}</div>
                </div>
            </a>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link wire:navigate href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('Settings') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures() && App\Helpers\Helper::HasApiAccess())
                    <x-responsive-nav-link wire:navigate href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('API Tokens') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}"
                                   @click.prevent="$root.submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-main-200 dark:border-main-600"></div>

                    <div class="block px-4 py-2 text-xs text-main-400">
                        {{ __('Manage Team') }}
                    </div>

                    <!-- Team Settings -->
                    <x-responsive-nav-link wire:navigate href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                        {{ __('Team Settings') }}
                    </x-responsive-nav-link>

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-responsive-nav-link wire:navigate href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Create New Team') }}
                        </x-responsive-nav-link>
                    @endcan

                    <!-- Team Switcher -->
                    @if (Auth::user()->allTeams()->count() > 1)
                        <div class="border-t border-main-200 dark:border-main-600"></div>

                        <div class="block px-4 py-2 text-xs text-main-400 dark:text-main-600">
                            {{ __('Switch Teams') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-switchable-team :team="$team" component="responsive-nav-link" />
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>
</nav>
