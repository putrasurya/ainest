<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-200 dark:bg-slate-900">
    <section class="w-full max-w-5xl min-h-[700px] overflow-hidden bg-white grid grid-cols-2 rounded-xl shadow-2xl shadow-slate-300">
        <div class="col-span-1 bg-cyan-500 h-full">
            <img class="object-cover h-full" src="{{ url()->route('root') }}/images/zhenyu-luo-unsplash.jpg" alt="art splashscreen">
        </div>
        <div class="col-span-1 px-10 py-12 flex flex-col items-center justify-center">
            {{ $logo }}

            <div class="w-full sm:max-w-md mt-8 px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
