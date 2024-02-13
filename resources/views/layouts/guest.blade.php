<!DOCTYPE html>
<html 
    dir="{{ \App\Helpers\Helper::CheckIfRTL(explode('_', app()->getLocale())[0]) ? 'rtl' : 'ltr' }}" 
    lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
    class="theme-main-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMainColor) }} theme-accent-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppAccentColor) }}">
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
    <body>
        <div class="font-sans text-main-900 dark:text-main-100 antialiased">
            {{ $slot }}
        </div>

        @livewireScripts
    </body>
</html>
