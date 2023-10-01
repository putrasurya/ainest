<div class="p-7">

    <div class="rounded-lg">
        <header class="grid grid-cols-8 px-2 py-2 text-sm bg-slate-200 rounded-t-lg text-slate-500">
            <span class="px-2 col-span-1">Last Update</span>
            <span class="px-2 col-span-4">Title</span>
            <span class="px-2 col-span-2">Prompt Used</span>
        </header>

        <section>
            @foreach($workbooks as $workbook)
                <a wire:navigate href="/workbook/editor/{{ $workbook->id }}" class="grid grid-cols-8 px-2 py-3 items-end bg-white even:bg-slate-50 border-b border-slate-200 last:border-0 last:rounded-b-lg first:rounded-t-lg hover:bg-slate-100 hover:text-cyan-600">
                    <div class="px-2 col-span-1 whitespace-nowrap overflow-hidden text-sm text-slate-500">{{ $workbook->updated_at }}</div>
                    <div class="px-2 col-span-4 truncate">{{ $workbook->title }}</div>
                    <div class="px-2 col-span-2 truncate text-slate-500 text-sm">{{ $workbook->prompt->title }}</div>
                </a>
            @endforeach
        </section>
    </div>

    <footer class="sm:pl-3 mt-5">
        {{ $workbooks->links() }}
    </footer>

</div>
