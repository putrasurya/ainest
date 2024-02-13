<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="username" value="{{ __('Username or Email') }}" />
                <x-input-secondary id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <div class="flex items-end justify-between w-full">
                    <x-label for="password" value="{{ __('Password') }}" />
                    @if (Route::has('password.request'))
                        <a class="text-sm text-main-600 dark:text-main-400 hover:text-main-900 dark:hover:text-main-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-main-500 dark:focus:ring-offset-main-800" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>
                <x-input-secondary id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ltr:ml-2 rtl:mr-2 text-sm text-main-600 dark:text-main-400">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-main-600 dark:text-main-400 hover:text-main-900 dark:hover:text-main-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-main-500 dark:focus:ring-offset-main-800" href="{{ route('register') }}">
                    {{ __('I don\'t have an account') }}
                </a>

                <x-button type="submit" class="ltr:ml-4 rtl:mr-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>

        <x-mixed.oauth-login-buttons />

    </x-authentication-card>
</x-guest-layout>
