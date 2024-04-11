@php
    $providers = [
      'google' => [
        'bgColor' => '#ec462f',
        'icon' => 'fab fa-google',
      ],
      'facebook' => [
        'bgColor' => '#1877f2',
        'icon' => 'fab fa-facebook-f',
      ],
      'linkedin' => [
        'bgColor' => '#2969b1',
        'icon' => 'fab fa-linkedin-in',
      ],
      'twitter' => [
        'bgColor' => '#41aaf1',
        'icon' => 'fab fa-twitter',
      ],
    ];
@endphp

@if (false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthFacebook)
    && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthGoogle)
    && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthLinkedIn)
    && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthTwitter))
    {{-- no social login--}}
@else
    <div class="relative text-center my-7 text-main-500">
        <div class="absolute top-3 z-0 h-[1px] bg-main-300 dark:bg-main-700 w-full"></div>
        <span class="relative bg-white px-3 z-10 dark:bg-main-900">{{ __('or sign in with') }}</span>
    </div>

    <div class="grid grid-cols-1 gap-3">
        @foreach($providers as $provider => $params)
            @if ('facebook' === $provider && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthFacebook))
                @continue
            @endif
            @if ('google' === $provider && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthGoogle))
                @continue
            @endif
            @if ('linkedin' === $provider && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthLinkedIn))
                @continue
            @endif
            @if ('twitter' === $provider && false === \App\Helpers\WebConfig::Boolean(\App\Enums\WebConfigEnum::OAuthTwitter))
                @continue
            @endif
            <a
                class="flex items-center gap-2 justify-center py-0 px-4 rounded-md text-white text-center font-bold hover:no-underline hover:opacity-75"
                href="{{ route('social.login', ['provider' => $provider]) }}"
                style="background-color: {{ $params['bgColor'] }}; min-height: 48px;"
            >
                @if ($provider === 'google')
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M4.376 8.068A5.944 5.944 0 0 0 4.056 10c0 .734.132 1.437.376 2.086a5.946 5.946 0 0 0 8.57 3.045h.001a5.96 5.96 0 0 0 2.564-3.043H10.22V8.132h9.605a10.019 10.019 0 0 1-.044 3.956 9.998 9.998 0 0 1-3.52 5.71A9.958 9.958 0 0 1 10 20 9.998 9.998 0 0 1 1.118 5.401 9.998 9.998 0 0 1 10 0c2.426 0 4.651.864 6.383 2.302l-3.24 2.652a5.948 5.948 0 0 0-8.767 3.114z"></path></svg>
                @endif
                @if ($provider === 'facebook')
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-7 -2 24 24" width="24" fill="currentColor"><path d="M2.046 3.865v2.748H.032v3.36h2.014v9.986H6.18V9.974h2.775s.26-1.611.386-3.373H6.197V4.303c0-.343.45-.805.896-.805h2.254V0H6.283c-4.34 0-4.237 3.363-4.237 3.865z"></path></svg>
                @endif
                @if ($provider === 'linkedin')
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M19.959 11.719v7.379h-4.278v-6.885c0-1.73-.619-2.91-2.167-2.91-1.182 0-1.886.796-2.195 1.565-.113.275-.142.658-.142 1.043v7.187h-4.28s.058-11.66 0-12.869h4.28v1.824l-.028.042h.028v-.042c.568-.875 1.583-2.126 3.856-2.126 2.815 0 4.926 1.84 4.926 5.792zM2.421.026C.958.026 0 .986 0 2.249c0 1.235.93 2.224 2.365 2.224h.028c1.493 0 2.42-.989 2.42-2.224C4.787.986 3.887.026 2.422.026zM.254 19.098h4.278V6.229H.254v12.869z"></path></svg>
                @endif
                @if ($provider === 'twitter')
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -4 24 24" width="24" fill="currentColor"><path d="M20 1.907a8.292 8.292 0 0 1-2.356.637A4.07 4.07 0 0 0 19.448.31a8.349 8.349 0 0 1-2.607.98A4.12 4.12 0 0 0 13.846.015c-2.266 0-4.103 1.81-4.103 4.04 0 .316.036.625.106.92A11.708 11.708 0 0 1 1.393.754a3.964 3.964 0 0 0-.554 2.03c0 1.403.724 2.64 1.824 3.363A4.151 4.151 0 0 1 .805 5.64v.05c0 1.958 1.415 3.591 3.29 3.963a4.216 4.216 0 0 1-1.08.141c-.265 0-.522-.025-.773-.075a4.098 4.098 0 0 0 3.832 2.807 8.312 8.312 0 0 1-5.095 1.727c-.332 0-.658-.02-.979-.056a11.727 11.727 0 0 0 6.289 1.818c7.547 0 11.673-6.157 11.673-11.496l-.014-.523A8.126 8.126 0 0 0 20 1.907z"></path></svg>
                @endif
                <span class="grow text-center">
                    {{ __('Login with') }} {{ ucfirst($provider) }}
                </span>
            </a>
        @endforeach
    </div>
@endif
