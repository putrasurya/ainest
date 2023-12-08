<div class="min-h-screen flex flex-col justify-center items-center p-6 sm:pt-0 bg-main-200 dark:bg-main-600">
    <section class="w-full sm:max-w-sm md:max-w-5xl md:min-h-[600px] overflow-hidden bg-white dark:bg-main-900 grid grid-cols-2 rounded-xl shadow-2xl shadow-main-300 dark:shadow-main-700">
        <div class="col-span-1 bg-accent-500 w-full hidden md:block">
            <img class="object-cover w-full h-full" src="{{ url(\App\Helpers\WebConfig::String(\App\Enums\WebConfigEnum::AppAuthBackgroundImage)) }}" alt="auth background">
        </div>
        <div class="col-span-2 md:col-span-1 px-3 py-10 sm:px-6 md:px-10 sm:py-12 flex flex-col items-center justify-center">
            {{ $logo }}

            <div class="w-full sm:max-w-md mt-8 px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
