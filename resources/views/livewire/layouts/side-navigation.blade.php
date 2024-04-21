<aside id="ainest-side-navigation" x-init="window.sideNavigationInit()">
    <div class="wrapper">

        <button class="control-button" @click.throttle.150ms="$wire.toggle_navigation_state()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-8 -5 24 24" width="18" fill="currentColor"><path d="M5.314 7.071l-4.95-4.95A1 1 0 0 1 1.778.707l5.657 5.657a1 1 0 0 1 0 1.414l-5.657 5.657a1 1 0 0 1-1.414-1.414l4.95-4.95z"></path></svg>
        </button>

        <section>

            <div id="brand" class="only-admin-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::OnlyAdminCanCreateAi) }}">
                <a wire:navigate href="{{ route('lists.explore') }}">
                    <figure class="logo-desktop">
                        <x-application-logo-desktop />
                    </figure>
                    <figure class="logo-mobile">
                        <x-application-logo-mobile />
                    </figure>
                </a>
            </div>

            @if (Auth::user()->is_admin() || (!Auth::user()->is_admin() && !\App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OnlyAdminCanCreateAi)))
                <x-button-secondary id="create-ai" wire:navigate button-type="anchor" href="{{ route('prompt.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4.5 -4.5 24 24" width="24" fill="currentColor"><path d="M8.9 6.9v-5a1 1 0 1 0-2 0v5h-5a1 1 0 1 0 0 2h5v5a1 1 0 1 0 2 0v-5h5a1 1 0 1 0 0-2h-5z"></path></svg>
                    <span>{{ __('Create AI') }}</span>
                </x-button-secondary>
            @endif

            @if (Auth::user()->is_admin())
                <div role="navigation" class="nav-group">
                    <div class="nav-group-label">
                        <strong>{{ __('Admin') }}</strong>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                    </div>

                    <nav>
                        <a
                            wire:navigate
                            href="{{ route('admin.dashboard') }}"
                            class="{{ Route::is('admin.dashboard') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -5 24 24" width="24" fill="currentColor"><path d="M.832 14A9.966 9.966 0 0 1 0 10C0 4.477 4.477 0 10 0s10 4.477 10 10a9.966 9.966 0 0 1-.832 4H.832zm16.916-2a8 8 0 1 0-15.497 0h15.497zM10 5a1 1 0 1 1 0-2 1 1 0 0 1 0 2zM5 9a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm10 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm-5-3a1 1 0 0 1 1 1v3a1 1 0 0 1-2 0V7a1 1 0 0 1 1-1z"></path></svg>
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.users') }}"
                            class="{{ Route::is('admin.users') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -1.5 24 24" width="24" fill="currentColor"><path d="M3.534 11.07a1 1 0 1 1 .733 1.86A3.579 3.579 0 0 0 2 16.26V18a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1.647a3.658 3.658 0 0 0-2.356-3.419 1 1 0 1 1 .712-1.868A5.658 5.658 0 0 1 14 16.353V18a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3v-1.74a5.579 5.579 0 0 1 3.534-5.19zM7 1a4 4 0 0 1 4 4v2a4 4 0 1 1-8 0V5a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v2a2 2 0 1 0 4 0V5a2 2 0 0 0-2-2zm9 17a1 1 0 0 1 0-2h1a1 1 0 0 0 1-1v-1.838a3.387 3.387 0 0 0-2.316-3.213 1 1 0 1 1 .632-1.898A5.387 5.387 0 0 1 20 15.162V17a3 3 0 0 1-3 3h-1zM13 2a1 1 0 0 1 0-2 4 4 0 0 1 4 4v2a4 4 0 0 1-4 4 1 1 0 0 1 0-2 2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"></path></svg>
                            <span>{{ __('Users') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.pricing') }}"
                            class="{{ Route::is('admin.pricing') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M9 13v-2a3 3 0 1 1 0-6V4a1 1 0 1 1 2 0v1h.022A2.978 2.978 0 0 1 14 7.978a1 1 0 0 1-2 0A.978.978 0 0 0 11.022 7H11v2a3 3 0 0 1 0 6v1a1 1 0 0 1-2 0v-1h-.051A2.949 2.949 0 0 1 6 12.051a1 1 0 1 1 2 0 .95.95 0 0 0 .949.949H9zm2 0a1 1 0 0 0 0-2v2zM9 7a1 1 0 1 0 0 2V7zm1 13C4.477 20 0 15.523 0 10S4.477 0 10 0s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"></path></svg>
                            <span>{{ __('Pricing') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.income') }}"
                            class="{{ Route::is('admin.income') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -4 24 24" width="24" fill="currentColor"><path d="M1 0a1 1 0 0 1 1 1v14a1 1 0 0 1-2 0V1a1 1 0 0 1 1-1zm12 4a1 1 0 0 1 1 1v10a1 1 0 0 1-2 0V5a1 1 0 0 1 1-1zM7 8a1 1 0 0 1 1 1v6a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1z"></path></svg>
                            <span>{{ __('Income') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.extension') }}"
                            class="{{ Route::is('admin.extension') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -2 24 24" width="24" fill="currentColor"><path d="M2 9v3.5A3.5 3.5 0 0 0 5.5 16h1a3.5 3.5 0 0 0 3.5-3.5V9H2zm6-2V1a1 1 0 1 1 2 0v6a2 2 0 0 1 2 2v3.5a5.502 5.502 0 0 1-4.155 5.334A1.5 1.5 0 0 1 6.5 20h-1a1.5 1.5 0 0 1-1.345-2.166A5.502 5.502 0 0 1 0 12.5V9a2 2 0 0 1 2-2V1a1 1 0 1 1 2 0v6h4z"></path></svg>
                            <span>{{ __('Extension') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.settings') }}"
                            class="{{ Route::is('admin.settings') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1 -2 24 24" width="24" fill="currentColor"><path d="M9.815 3.094a3.467 3.467 0 0 1-2.78-1.09l-.084-.001a3.467 3.467 0 0 1-2.781 1.09 3.477 3.477 0 0 1-1.727 2.51 3.471 3.471 0 0 1 0 2.794 3.477 3.477 0 0 1 1.727 2.51 3.467 3.467 0 0 1 2.78 1.09h.084a3.467 3.467 0 0 1 2.78-1.09 3.477 3.477 0 0 1 1.727-2.51 3.471 3.471 0 0 1 0-2.794 3.477 3.477 0 0 1-1.726-2.51zM14 5.714a1.474 1.474 0 0 0 0 2.572l-.502 1.684a1.473 1.473 0 0 0-1.553 2.14l-1.443 1.122A1.473 1.473 0 0 0 8.143 14l-2.304-.006a1.473 1.473 0 0 0-2.352-.765l-1.442-1.131A1.473 1.473 0 0 0 .5 9.968L0 8.278a1.474 1.474 0 0 0 0-2.555l.5-1.69a1.473 1.473 0 0 0 1.545-2.13L3.487.77A1.473 1.473 0 0 0 5.84.005L8.143 0a1.473 1.473 0 0 0 2.358.768l1.444 1.122a1.473 1.473 0 0 0 1.553 2.14L14 5.714zm-5.812 9.198a7.943 7.943 0 0 0 2.342-.73 3.468 3.468 0 0 1-.087.215 3.477 3.477 0 0 1 1.727 2.51 3.467 3.467 0 0 1 2.78 1.09h.084a3.467 3.467 0 0 1 2.78-1.09 3.477 3.477 0 0 1 1.727-2.51 3.471 3.471 0 0 1 0-2.794 3.477 3.477 0 0 1-1.726-2.51 3.467 3.467 0 0 1-2.78-1.09h-.084l-.015.016a8.077 8.077 0 0 0 .002-2.016L16.144 6a1.473 1.473 0 0 0 2.358.768l1.444 1.122a1.473 1.473 0 0 0 1.553 2.14L22 11.714a1.474 1.474 0 0 0 0 2.572l-.502 1.684a1.473 1.473 0 0 0-1.553 2.14l-1.443 1.122a1.473 1.473 0 0 0-2.359.768l-2.304-.006a1.473 1.473 0 0 0-2.352-.765l-1.442-1.131a1.473 1.473 0 0 0-1.545-2.13l-.312-1.056zM7 10a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm8 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                            <span>{{ __('Settings') }}</span>
                        </a>
                        <a
                            wire:navigate
                            href="{{ route('admin.update') }}"
                            class="{{ Route::is('admin.update') ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M8 3.414v5.642a1 1 0 1 1-2 0V3.414L4.879 4.536A1 1 0 0 1 3.464 3.12L6.293.293a1 1 0 0 1 1.414 0l2.829 2.828A1 1 0 1 1 9.12 4.536L8 3.414zM1 12h12a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2z"></path></svg>
                            <span>{{ __('Update') }}</span>
                        </a>
                        @foreach ($extension_group_links['admin'] as $link)
                        <a
                            wire:navigate
                            href="{{ route('e.'.$link['route_name']) }}"
                            class="{{ Route::is('e.'.$link['route_name']) ? 'is_active' : '' }}">
                            {!! $link['link_svg_icon'] !!}
                            <span>{{ $link['link_label'] }}</span>
                        </a>
                        @endforeach
                    </nav>
                </div>
            @endif

            <div role="navigation" class="nav-group">
                <div class="nav-group-label">
                    <strong>{{ __('User') }}</strong>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                </div>

                <nav>
                    <a
                        wire:navigate
                        href="{{ route('lists.explore') }}"
                        class="{{ Route::is('lists.explore') ? 'is_active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2.5 -2.5 24 24" width="24" fill="currentColor"><path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12zm6.32-1.094l3.58 3.58a1 1 0 1 1-1.415 1.413l-3.58-3.58a8 8 0 1 1 1.414-1.414z"></path></svg>
                        <span>{{ __('Explore') }}</span>
                    </a>
                    <a
                        wire:navigate
                        href="{{ route('lists.my') }}"
                        class="{{ Route::is('lists.my') ? 'is_active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -3 24 24" width="24" fill="currentColor"><path d="M2.079 15.921c.815.816 5.102-.95 8.997-4.845 3.895-3.895 5.66-8.182 4.845-8.997-.815-.816-5.102.95-8.997 4.845-3.895 3.895-5.66 8.182-4.845 8.997zM.694 17.306c-1.91-1.912.258-7.18 4.845-11.767S15.394-1.217 17.306.694c1.91 1.912-.258 7.18-4.845 11.767S2.606 19.217.694 17.306z"></path><path d="M6.924 11.076c3.895 3.895 8.182 5.66 8.997 4.845.816-.815-.95-5.102-4.845-8.997-3.895-3.895-8.182-5.66-8.997-4.845-.816.815.95 5.102 4.845 8.997zm-1.385 1.385C.952 7.874-1.217 2.606.694.694c1.912-1.91 7.18.258 11.767 4.845s6.756 9.855 4.845 11.767c-1.912 1.91-7.18-.258-11.767-4.845z"></path><circle cx="9" cy="9" r="2"></circle></svg>
                        <span>{{ __('My AI') }}</span>
                    </a>
                    <a
                        wire:navigate
                        href="{{ route('lists.favorite') }}"
                        class="{{ Route::is('lists.favorite') ? 'is_active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="24" fill="currentColor"><path d="M3.636 7.208L10 13.572l6.364-6.364a3 3 0 1 0-4.243-4.243L10 5.086l-2.121-2.12a3 3 0 0 0-4.243 4.242zM9.293 1.55l.707.707.707-.707a5 5 0 1 1 7.071 7.071l-7.07 7.071a1 1 0 0 1-1.415 0l-7.071-7.07a5 5 0 1 1 7.07-7.071z"></path></svg>
                        <span>{{ __('Favorites') }}</span>
                    </a>
                    <a
                        wire:navigate
                        href="{{ route('workbook') }}"
                        class="{{ Route::is('workbook') ? 'is_active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -2 24 24" width="24" fill="currentColor"><path d="M5 18v2H3v-2H0V0h11a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5zM3 2H2v14h1V2zm2 0v14h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H5zm1 2h5v2H6V4zm0 3h5v2H6V7z"></path></svg>
                        <span>{{ __('Workbook') }}</span>
                    </a>
                    <a
                        wire:navigate
                        href="{{ route('gallery') }}"
                        class="{{ Route::is('gallery') ? 'is_active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M2 8v10h12V8H2zm2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-2v4a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2zm2 0h8a2 2 0 0 1 2 2v4h2V2H6v4zm0 9a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path><path d="M7 6a3 3 0 1 1 6 0h-2a1 1 0 0 0-2 0H7zm1.864 13.518l2.725-4.672a1 1 0 0 1 1.6-.174l1.087 1.184 1.473-1.354-1.088-1.183a3 3 0 0 0-4.8.52L7.136 18.51l1.728 1.007zm6.512-12.969a2.994 2.994 0 0 1 3.285.77l1.088 1.183-1.473 1.354-1.087-1.184A1 1 0 0 0 16 8.457V8c0-.571-.24-1.087-.624-1.451z"></path></svg>
                        <span>{{ __('Gallery') }}</span>
                    </a>
                    @foreach ($extension_group_links['user'] as $link)
                    <a
                        wire:navigate
                        href="{{ route('e.'.$link['route_name']) }}"
                        class="{{ Route::is('e.'.$link['route_name']) ? 'is_active' : '' }}">
                        {!! $link['link_svg_icon'] !!}
                        <span>{{ $link['link_label'] }}</span>
                    </a>
                    @endforeach
                </nav>
            </div>

            @foreach ($extension_group_links as $group => $links)
                @if ($group == 'admin' || $group == 'user')
                    @continue
                @endif
                <div role="navigation" class="nav-group">
                    <div class="nav-group-label">
                        <strong>{{ $group }}</strong>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                    </div>

                    <nav>
                        @foreach ($links as $link)
                        <a
                            wire:navigate
                            href="{{ route('e.'.$link['route_name']) }}"
                            class="{{ Route::is('e.'.$link['route_name']) ? 'is_active' : '' }}">
                            {!! $link['link_svg_icon'] !!}
                            <span>{{ $link['link_label'] }}</span>
                        </a>
                        @endforeach
                    </nav>
                </div>
            @endforeach

            <div role="navigation" class="nav-group">
                <div class="nav-group-label">
                    <strong>{{ __('Saved Tags') }}</strong>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -9 24 24" width="24" fill="currentColor"><path d="M3 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm14 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-7 2a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0-2a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"></path></svg>
                </div>

                <nav>
                    @foreach ($saved_tags as $tags)
                        <a
                            wire:key="saved-tag-{{ $tags->id }}"
                            wire:navigate
                            href="{{ route('lists.explore.tags', ['tag' => $tags->tag]) }}"
                            class="{{ Route::isWith('lists.explore.tags', $tags->tag) ? 'is_active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="24" fill="currentColor"><path d="M6 6v2h2V6H6zm0-2h2V1a1 1 0 1 1 2 0v3h3a1 1 0 0 1 0 2h-3v2h3a1 1 0 0 1 0 2h-3v3a1 1 0 0 1-2 0v-3H6v3a1 1 0 0 1-2 0v-3H1a1 1 0 1 1 0-2h3V6H1a1 1 0 1 1 0-2h3V1a1 1 0 1 1 2 0v3z"></path></svg>
                            <span>{{ $tags->tag }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

        </section>
    </div>
</aside>
