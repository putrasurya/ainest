<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  class="theme-main-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMainColor) }} theme-accent-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppAccentColor) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/frontpage.scss', 'resources/css/app.scss'])
    </head>
    <body class="antialiased">
        <div class="relative min-h-screen bg-slate-200">
            <div class="fixed z-0 bg-red-500">
                <img class="object-cover w-fu min-h-screen" src="{{ url('images/auth_background.jpg') }}" alt="Home page">
            </div>

            <div class="relative p-6 text-right z-10 flex justify-between backdrop-blur-md">
                <x-application-logo-desktop />

                <div>
                    @auth
                        <x-button-primary button-type="anchor" href="{{ url('/explore') }}" class="font-medium">Explore</x-button-primary>
                    @else
                        <x-button-primary button-type="anchor" href="{{ route('login') }}" class="font-medium">Log in</x-button-primary>
                        <x-button-secondary button-type="anchor" href="{{ route('register') }}" class="ml-4 font-medium">Register</x-button-secondary>
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>
