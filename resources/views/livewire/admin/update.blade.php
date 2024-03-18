<div class="py-7 pb-12">
    <x-slot:header>
        <div class="flex items-end justify-between">
            <x-mixed.page-title>{{ __('Update') }}</x-mixed.page-title>
            <span class="text-main-500">
                {{ __('Current Version: ') }}
                <strong class="text-black dark:text-white">{{ __('v'.\App\Helpers\Helper::GetVersion()) }}</strong>
            </span>
        </div>
    </x-slot:header>

    @if (\App\Helpers\Helper::IsSettingsLocked())
    <x-box-yellow class="mb-5">
        {{ __("Settings is locked. Please update your .ENV file to enable settings.") }}
    </x-box-yellow>
    @endif


    <x-box-yellow class="mb-5">
        {{ __("It's really important to make a copy of your current database, source files, and .env file before installing any new versions or updates. This safety step is highly recommended and will make things easier for you.") }}
    </x-box-yellow>


    <div class="grid grid-cols-1 sm:grid-cols-2 gap-7 items-start">
        @if (count($files) > 0)
        <div class="col-span-1">
            <x-input-error for="exception" box='true' class="mb-3" />

            <x-scrollable>
                <x-table cols="7">
                    <x-slot:header>
                        <span class="px-2 col-span-3">{{ __('File') }}</span>
                        <span class="px-2 col-span-1 text-right">{{ __('Size') }}</span>
                        <span class="px-2 col-span-1 text-right">{{ __('Version') }}</span>
                        <span class="px-2 col-span-2"></span>
                    </x-slot:header>

                    @foreach ($files as $file)
                    <x-table-row wire:key='{{$file["name"]}}'>
                        <div class="px-2 col-span-3 truncate">{{ $file['name'] }}</div>
                        <div class="px-2 col-span-1 text-right">{{ $file['size'] }}</div>
                        <div class="px-2 col-span-1 text-right">{{ $file['version'] }}</div>
                        <div class="px-2 col-span-2 text-right">
                            <div class="flex gap-3 justify-end">
                                <x-button-secondary wire:loading.attr="disabled" wire:target="installing" wire:click="installing('{{ $file['name'] }}')" size='sm'>
                                    <svg class="ltr:-ml-1 rtl:-mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -5 24 24" width="18" fill="currentColor"><path d="M8 6.641l1.121-1.12a1 1 0 0 1 1.415 1.413L7.707 9.763a.997.997 0 0 1-1.414 0L3.464 6.934A1 1 0 1 1 4.88 5.52L6 6.641V1a1 1 0 1 1 2 0v5.641zM1 12h12a1 1 0 0 1 0 2H1a1 1 0 0 1 0-2z"></path></svg>
                                    {{ __('Install') }}
                                </x-button-secondary>
                                <x-button-secondary wire:loading.attr="disabled" wire:target="installing" wire:click="deleteZipFile('{{ $file['name'] }}')" size='sm' wire:confirm="{{ __('Are you sure you want to delete this file?') }}">
                                    <svg wire:loading.remove wire:target="deleteZipFile" class="text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="-3 -2 24 24" width="18" fill="currentColor"><path d="M6 2V1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1h4a2 2 0 0 1 2 2v1a2 2 0 0 1-2 2h-.133l-.68 10.2a3 3 0 0 1-2.993 2.8H5.826a3 3 0 0 1-2.993-2.796L2.137 7H2a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h4zm10 2H2v1h14V4zM4.141 7l.687 10.068a1 1 0 0 0 .998.932h6.368a1 1 0 0 0 .998-.934L13.862 7h-9.72zM7 8a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1zm4 0a1 1 0 0 1 1 1v7a1 1 0 0 1-2 0V9a1 1 0 0 1 1-1z"></path></svg>
                                    <svg wire:loading wire:target="deleteZipFile" class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                                </x-button-secondary>
                            </div>
                        </div>
                    </x-table-row>
                    @endforeach
                </x-table>
            </x-scrollable>
        </div>
        @endif
        <div class="col-span-1">
            <form wire:submit.prevent="saveUpload" class="col-span-1">
                <h3 class="text-main-500 text-lg mb-2">{{ __('Upload New Version or Patch') }}</h3>

                @if (\App\Helpers\Helper::IsSettingsLocked())
                <div class="px-2 py-2 ltr:pl-3 rtl:pr-3 bg-main-50 dark:bg-main-900 rounded-md flex gap-5 items-center max-w-[550px]">
                    <label for="version" class="whitespace-nowrap">{{ __('Select Zip File:') }}</label>
                    <x-input id="version" type="file" class="w-full py-1 px-1" />
                </div>
                @else
                <div class="px-2 py-2 ltr:pl-3 rtl:pr-3 bg-main-50 dark:bg-main-900 rounded-md flex gap-5 items-center max-w-[550px]">
                    <label for="version" class="whitespace-nowrap">{{ __('Select Zip File:') }}</label>
                    <x-input id="version" type="file" wire:model="zipFile" class="w-full py-1 px-1" />
                </div>
                @endif
                <x-input-error for="zipFile" class="mt-1" />

                <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-3">
                    <x-button-primary wire:loading.attr="disabled" type="submit" class="max-w-[200px] w-full">{{ __('Save Upload') }}</x-button-primary>
                    <div wire:loading wire:target="zipFile" class="grow">
                        <div class="flex gap-3">
                            <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="24" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                            <span class="grow">{{ __('Uploading, please wait...') }}</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <x-modal wire:model="showModal" closeable='false' class="ltr:pl-3 rtl:pr-3">
        <div class="p-5">
            <p>{{ __('File: ').$file_name }}</p>
            <p>{{ __('Size: ').$file_size }}</p>
            <p>{{ __('Version: ').$file_version }}</p>

            <ul class="mt-6">
                @if ($step_1)
                <li wire:key="step1" class="flex gap-2 items-center">
                    @if ($step_1_running)
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                    @else
                    <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="18" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <span>{{ __('Extracting & Copying files') }}</span>
                </li>
                @endif
                @if ($step_2)
                <li wire:key="step2" class="flex gap-2 items-center">
                    @if ($step_2_running)
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                    @else
                    <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="18" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <span>{{ __('Updating database') }}</span>
                </li>
                @endif
                @if ($step_3)
                <li class="flex gap-2 items-center">
                    @if ($step_3_running)
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                    @else
                    <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="18" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <span>{{ __('Flush cache and config') }}</span>
                </li>
                @endif
                @if ($step_4)
                <li class="flex gap-2 items-center">
                    @if ($step_4_running)
                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                    @else
                    <svg class="text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="18" fill="currentColor"><path d="M5.486 9.73a.997.997 0 0 1-.707-.292L.537 5.195A1 1 0 1 1 1.95 3.78l3.535 3.535L11.85.952a1 1 0 0 1 1.415 1.414L6.193 9.438a.997.997 0 0 1-.707.292z"></path></svg>
                    @endif
                    <span>{{ __('Finish') }}</span>
                </li>
                @endif
            </ul>

            @if ($step_1_running || $step_2_running || $step_3_running || $step_4_running)
            <div class="flex flex-col gap-0.5 mt-5">
                <span class="text-main-500">{{ __('Installation is in progress.') }}</span>
                <span class="text-red-500">{{ __('Do not close the browser') }}</span>
            </div>
            @else
            <div class="mt-5">
                <x-button-secondary wire:click="closeInstall" class="flex gap-2">
                    <svg wire:loading wire:target="closeInstall" class="ltr:-ml-1 rtl:-mr-1 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 24 24" width="18" fill="currentColor"><path d="M19.95 11c-.501 5.053-4.765 9-9.95 9-5.523 0-10-4.477-10-10C0 4.815 3.947.551 9 .05v2.012A8.001 8.001 0 0 0 10 18a8.001 8.001 0 0 0 7.938-7h2.013zm0-2h-2.012A8.004 8.004 0 0 0 11 2.062V.049A10.003 10.003 0 0 1 19.95 9z"></path></svg>
                    {{ __('Close') }}
                </x-button-secondary>
            </div>
            @endif
        </div>
    </x-modal>
</div>