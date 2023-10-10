<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-slate-700">
        <x-banner />

        <section class="w-full h-6 flex text-center text-white items-stretch child-first:text-black">
            <div class="bg-cyan-500 visible:bg-purple-500 grow sm:hidden">DEFAULT</div>
            <div class="bg-cyan-500 visible:bg-purple-500 grow md:hidden">SM</div>
            <div class="bg-cyan-500 visible:bg-purple-500 grow lg:hidden">MD</div>
            <div class="bg-cyan-500 visible:bg-purple-500 grow xl:hidden">LG</div>
            <div class="bg-cyan-500 visible:bg-purple-500 grow 2xl:hidden">XL</div>
            <div class="bg-cyan-500 visible:bg-purple-500 grow 3xl:hidden">2XL</div>
        </section>

        <div class="min-h-screen bg-slate-200 dark:bg-slate-900 flex">
            <livewire:layouts.side-navigation />

            <div class="grow">
                <livewire:navigation-menu />

                <!-- Page Heading -->
                @if (isset($header))
                    <header>
                        <div class="max-w-7xl mx-auto pt-6 pb-0 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="max-w-7xl mx-auto">
                    {{ $slot }}
                </main>
            </div>

        </div>

        @persist('membership-paywall')
            <livewire:membership.paywall />
        @endpersist

        @stack('modals')

        @livewireScripts
    </body>
</html>
