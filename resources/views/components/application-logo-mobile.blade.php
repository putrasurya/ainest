<div class="block h-9 w-auto">
    <img class="h-full block dark:hidden" src="{{ url(\App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMobileLogoLight)) }}" alt="{{ config('app.name') }}">
    <img class="h-full hidden dark:block" src="{{ url(\App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppMobileLogoDark)) }}" alt="{{ config('app.name') }}">
</div>
