<div class="{{ $workbooks->isEmpty() ? '' : 'max-w-0' }} md:max-w-full">

    @if ($workbooks->isEmpty())
        <div class="flex flex-col py-10 sm:py-5 text-main-400 dark:text-main-600 items-center justify-center">
            <x-placeholder-data class="text-main-300 w-full sm:w-96" />
            <h3 class="text-lg sm:text-xl mt-5 mb-8">{{ __('No Data') }}</h3>
        </div>
    @else
        <x-table cols="8" extra-class-header="ml-11 mr-11">
            <x-slot:header>
                <span class="px-2 col-span-3 xl:col-span-4">{{ __('Title') }}</span>
                <span class="px-2 col-span-3">{{ __('AI Used') }}</span>
                <span class="px-2 col-span-2 xl:col-span-1">{{ __('Last Update') }}</span>
            </x-slot:header>

            <x-slot:pagination>
                {{ $workbooks->links() }}
            </x-slot:pagination>

            @foreach($workbooks as $workbook)
                <x-table-row wire:key="workbook-{{ $workbook->id }}" cols="8" href="{{ route('workbook.editor', ['workbook_id' => $workbook->id]) }}">
                    <x-slot:heading>
                        <livewire:workbook.button-bookmark wire:key="{{$show_only_bookmarked}}-{{$workbook->id}}" :workbook_id="$workbook->id" :bookmarked="$workbook->bookmarked" />
                    </x-slot:heading>

                    <x-slot:actions>
                        <button wire:click="toggle_delete_modal('{{ $workbook->id }}')" class="text-md px-3 flex items-center gap-1 py-2 text-main-500 hover:text-red-600 dark:hover:text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="20" fill="currentColor"><path d="M6 2V1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-.133l-.68 10.2a3 3 0 0 1-2.993 2.8H5.826a3 3 0 0 1-2.993-2.796L2.137 7H2a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h4zm10 2H2v1h14V4zM4.141 7l.687 10.068a1 1 0 0 0 .998.932h6.368a1 1 0 0 0 .998-.934L13.862 7h-9.72zM7 8a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm4 0a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1z"></path></svg>
                        </button>
                    </x-slot:actions>

                    <div class="px-2 col-span-3 xl:col-span-4 truncate flex gap-3">{{ $workbook->title }}</div>
                    <div class="px-2 col-span-3 truncate text-main-500 text-sm">{{ $workbook->prompt->title }}</div>
                    <div class="px-2 col-span-2 xl:col-span-1 whitespace-nowrap overflow-hidden text-sm text-main-500">{{ $workbook->updated_at_long }}</div>
                </x-table-row>
            @endforeach
        </x-table>

        <x-dialog-modal wire:model="delete_modal">
            <x-slot:title>{{ __('Delete Confirmation') }}</x-slot:title>
            <x-slot:content>
                @if (isset($workbook_to_delete))
                <p><strong>{{ __('Workbook:') }}</strong> {{ $workbook_to_delete->title }}</p>
                @endif
                <span class="text-red-500">{{ __('Your action cannot be undone, continue deletion?') }}</span>
            </x-slot:content>
            <x-slot:footer>
                <div class="flex justify-between w-full items-center">
                    <span class="text-main-400 dark:text-main-600 hidden sm:block">{{ __('Press') }} <code>ESC</code> {{ __('to cancel') }}</span>
                    <x-button-danger wire:click="delete_workbook()">{{ __('Delete Workbook') }}</x-button-danger>
                </div>
            </x-slot:footer>
        </x-dialog-modal>
    @endif
</div>
