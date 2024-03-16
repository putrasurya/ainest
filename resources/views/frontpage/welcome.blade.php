<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  class="theme-main-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMainColor) }} theme-accent-{{ \App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppAccentColor) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.scss'])
    </head>
    <body class="antialiased bg-main-100 px-12 overflow-x-hidden">

        <div class="relative max-w-screen-2xl mx-auto flex flex-col items-center justify-start">
            <div class="flex justify-between items-center w-full">
                <figure class="py-4 sm:py-12">
                    <x-application-logo-desktop height="h-12 sm:h-14" />
                </figure>

                <div class="my-8 py-3">
                    @auth
                        <x-button-primary target="_blank" size="lg" button-type="anchor" href="{{ url('/explore') }}" class="font-medium">{{ __('Explore AI') }}</x-button-primary>
                    @else
                        <x-button-primary target="_blank" size="lg" button-type="anchor" href="{{ route('login') }}" class="font-medium">{{ __('Log in') }}</x-button-primary>
                        <x-button-secondary target="_blank" size="lg" button-type="anchor" href="{{ route('register') }}" class="ml-4 font-medium">{{ __('Register') }}</x-button-secondary>
                    @endauth
                </div>
            </div>

            <section class="grow mt-5 items-center justify-center w-full flex">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="col-span-1 relative z-10 self-center text-main-600">
                        <div class="pb-10 md:pb-0 md:p-10 backdrop-blur-sm rounded-2xl md:w-[700px]">
                            <h1 class="text-3xl md:text-4xl tracking-wide leading-tight">{{ __('AI Generator') }} <span class="font-bold text-accent-600">{{ __('For Everyone') }}</span></h1>

                            <p class="my-5 block max-w-full w-[900px] text-xl leading-relaxed">
                                {{ __('Welcome to AI Nest, where the power of AI is at your fingertips. Whether you\'re a creator, thinker, or innovator, our app empowers you to use and create AI that fits your unique vision. Explore the limitless potential of artificial intelligence, tailored to your needs. Join us on the journey of endless possibilities.') }}
                            </p>

                            <div class="mt-8 w-full">
                                <x-button-primary target="_blank" size="lg" button-type="anchor" href="{{ route('login') }}" class="font-medium text-xl">{{ __('Get Started') }}</x-button-primary>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-1 relative z-0 pb-12">
                        <figure class="h-[700px] overflow-hidden relative md:-ml-[250px] rounded-2xl border-4 border-main-300/40">
                            <img class="w-full h-full object-cover object-left-top" src="{{ url('images/desktop-explore-light.png') }}" alt="{{ __('hero image') }}">
                        </figure>
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
