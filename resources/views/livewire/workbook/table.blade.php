<div class="{{ $workbooks->isEmpty() ? '' : 'max-w-0' }} md:max-w-full">

    @if ($workbooks->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-slate-400 dark:text-slate-600 items-center justify-center">
            <x-placeholder-data class="text-slate-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">No Data</h3>
        </div>
    @else
        <section class="w-[700px] md:w-full pr-5 sm:pr-6 md:pr-0 pl-5 sm:pl-6 md:pl-0">
            <div>
                <header class="grid grid-cols-8 px-2 py-2 text-sm bg-slate-200 dark:bg-slate-800 rounded-t-lg text-slate-500 mr-11">
                    <span class="px-2 col-span-2 xl:col-span-1">Last Update</span>
                    <span class="px-2 col-span-3 xl:col-span-4">Title</span>
                    <span class="px-2 col-span-3">Prompt Used</span>
                </header>

                <section class="w-full">
                    @foreach($workbooks as $workbook)
                        <div class="relative flex items-center group w-full">
                            <a wire:navigate href="{{ route('workbook.editor', ['workbook_id' => $workbook->id]) }}" class="grid grow grid-cols-8 px-2 py-3 items-end bg-white dark:bg-slate-900 even:bg-slate-50 dark:even:bg-slate-950 border-b border-slate-200 dark:border-slate-800 last:border-0 group-last:rounded-b-lg group-first:rounded-t-lg hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-cyan-600 dark:hover:text-cyan-400">
                                <div class="px-2 col-span-2 xl:col-span-1 whitespace-nowrap overflow-hidden text-sm text-slate-500">{{ $workbook->updated_at_long }}</div>
                                <div class="px-2 col-span-3 xl:col-span-4 truncate">{{ $workbook->title }}</div>
                                <div class="px-2 col-span-3 truncate text-slate-500 text-sm">{{ $workbook->prompt->title }}</div>
                            </a>

                            <button wire:click="toggle_delete_modal('{{ $workbook->id }}')" class="text-md px-3 flex items-center gap-1 py-2 text-slate-500 hover:text-red-600 dark:hover:text-red-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 2V1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-.133l-.68 10.2a3 3 0 0 1-2.993 2.8H5.826a3 3 0 0 1-2.993-2.796L2.137 7H2a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h4zm10 2H2v1h14V4zM4.141 7l.687 10.068a1 1 0 0 0 .998.932h6.368a1 1 0 0 0 .998-.934L13.862 7h-9.72zM7 8a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm4 0a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1z"></path></svg>
                            </button>
                        </div>
                    @endforeach
                </section>
            </div>

            <footer class="sm:pl-3 sm:pr-11 mt-5">
                {{ $workbooks->links() }}
            </footer>
        </section>

        <x-dialog-modal wire:model="delete_modal">
            <x-slot:title>Delete Confirmation</x-slot:title>
            <x-slot:content>
                @if (isset($workbook_to_delete))
                <p><strong>Workbook:</strong> {{ $workbook_to_delete->title }}</p>
                @endif
                <span class="text-red-500">Your action cannot be undone, continue deletion?</span>
            </x-slot:content>
            <x-slot:footer>
                <div class="flex justify-between w-full items-center">
                    <span class="text-slate-400 dark:text-slate-600 hidden sm:block">Press <code>ESC</code> to cancel</span>
                    <x-button-danger wire:click="delete_workbook()">Delete Workbook</x-button-danger>
                </div>
            </x-slot:footer>
        </x-dialog-modal>
    @endif
</div>
