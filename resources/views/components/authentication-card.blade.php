<div class="min-h-screen flex flex-col justify-center items-center p-6 sm:pt-0 bg-slate-200 dark:bg-slate-900">
    <section class="w-full sm:max-w-sm md:max-w-5xl md:min-h-[700px] overflow-hidden bg-white grid grid-cols-2 rounded-xl shadow-2xl shadow-slate-300">
        <div class="col-span-1 bg-cyan-500 h-full hidden md:block">
            <img class="object-cover h-full" src="{{ url()->route('root') }}/images/zhenyu-luo-unsplash.jpg" alt="art splashscreen">
        </div>
        <div class="col-span-2 md:col-span-1 px-3 py-10 sm:px-6 md:px-10 sm:py-12 flex flex-col items-center justify-center">
            {{ $logo }}

            <div class="w-full sm:max-w-md mt-8 px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
