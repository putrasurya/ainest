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

        @if (\App\Helpers\Helper::IsDemoMode())
        <div class="flex flex-col gap-5 mt-7" x-data="{}">
            <hr>
            <div>
                <strong class="uppercase tracking-wider text-xs text-main-500">Admin Demo Account</strong>
                <div class="flex items-center gap-7">
                    <div class="grow">
                        <div class="grid grid-cols-6 gap-x-3 w-full">
                            <span class="col-span-4 text-sm text-main-500">email</span>
                            <span class="col-span-2 text-sm text-main-500">password</span>
                            <span class="col-span-4 truncate">admin@demo.example</span>
                            <span class="col-span-2 truncate">pa$$w0rd</span>
                        </div>
                    </div>
                    <x-button-secondary @click="document.querySelector('#username').value = 'admin@demo.example'; document.querySelector('#password').value = 'pa$$w0rd'">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6.5 24 24" width="24" fill="currentColor"><path d="M7.828 2.414H2.243a1 1 0 1 1 0-2h8a.997.997 0 0 1 1 1v8a1 1 0 0 1-2 0V3.828l-6.779 6.779A1 1 0 0 1 1.05 9.192l6.778-6.778z"></path></svg>
                    </x-button-secondary>
                </div>
            </div>
            <hr>
            <div>
                <strong class="uppercase tracking-wider text-xs text-main-500">User Demo Account</strong>
                <div class="flex items-center gap-7">
                    <div class="grow">
                        <div class="grid grid-cols-6 gap-x-3 w-full">
                            <span class="col-span-4 text-sm text-main-500">email</span>
                            <span class="col-span-2 text-sm text-main-500">password</span>
                            <span class="col-span-4 truncate">user@demo.example</span>
                            <span class="col-span-2 truncate">pa$$w0rd</span>
                        </div>
                    </div>
                    <x-button-secondary @click="document.querySelector('#username').value = 'user@demo.example'; document.querySelector('#password').value = 'pa$$w0rd'">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-6 -6.5 24 24" width="24" fill="currentColor"><path d="M7.828 2.414H2.243a1 1 0 1 1 0-2h8a.997.997 0 0 1 1 1v8a1 1 0 0 1-2 0V3.828l-6.779 6.779A1 1 0 0 1 1.05 9.192l6.778-6.778z"></path></svg>
                    </x-button-secondary>
                </div>
            </div>
        </div>
        @endif

    </x-authentication-card>
</x-guest-layout>
