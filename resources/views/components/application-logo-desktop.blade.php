@props(['height' => 'h-9'])

<div {{ $attributes->merge(["class" => "block $height w-auto"]) }}>
    <img class="h-full block dark:hidden" src="{{ url(\App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppDesktopLogoLight)) }}" alt="{{ config('app.name') }}">
    <img class="h-full hidden dark:block" src="{{ url(\App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppDesktopLogoDark)) }}" alt="{{ config('app.name') }}">
</div>
