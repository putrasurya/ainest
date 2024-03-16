<!DOCTYPE html>
<html 
    dir="{{ \App\Helpers\Helper::CheckIfRTL(explode('_', app()->getLocale())[0]) ? 'rtl' : 'ltr' }}" 
    class="theme-main-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMainColor) }} theme-accent-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppAccentColor) }} {{ Auth::user()->state->dark_mode ? 'dark' : '' }}" 
    lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.scss', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-main-200 dark:bg-main-800 text-main-700 dark:text-main-300 {{ Auth::user()->state->navigation_maximize ? 'navigation-maximized' : '' }}">

        <div class="min-h-screen flex">
            <livewire:layouts.side-navigation />

            <div class="grow">
                <livewire:navigation-menu />

                <x-banner />

                @if (Route::is('lists.explore'))
                <x-demo-card />
                @endif

                <!-- Page Heading -->
                @if (isset($header))
                    <header>
                        <div class="max-w-7xl mx-auto pt-6 pb-0 px-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="max-w-7xl min-w-[320px] mx-auto px-5 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>

        </div>

        @persist('token-paywall')
            <livewire:paywall />
        @endpersist

        @stack('modals')

        @livewireScripts
    </body>
</html>
