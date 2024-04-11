<div class="pb-10">
    <hr class="h-1 border-t border-main-300 dark:border-main-700 mb-5">
    <h1 class="text-lg font-bold mb-2">{{ __('API Reference') }}</h1>

    <section class="bg-main-50 dark:bg-main-950 rounded-lg grid grid-cols-6 overflow-hidden">
        <side class="col-span-2 bg-main-100 dark:bg-main-900">
            <nav>
                @php
                    $chip = [
                        'get' => 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100',
                        'post' => 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100',
                        'patch' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100',
                        'delete' => 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100',
                    ];
                @endphp

                @foreach ($endpoints as $endpoint)
                    <div wire:click='selecting("{{ $endpoint["uri"] }}")' class="cursor-pointer grid grid-cols-7 items-center gap-2 px-2 py-2 {{ $selected === $endpoint['uri'] ? 'bg-main-300 dark:bg-main-700' : 'border-b border-main-200 dark:border-main-800 hover:border-main-300 hover:bg-main-50 dark:hover:border-main-700 dark:hover:bg-main-950 truncate' }}">
                        <span class="col-span-1 text-right uppercase text-xs">
                            <x-chip class="{{ $chip[$endpoint['method']] }}">{{ $endpoint['method'] }}</x-chip>
                        </span>
                        <span class="col-span-6 text-sm truncate">{{ $endpoint['uri'] }}</span>
                    </div>
                @endforeach
            </nav>
        </side>
        <div class="col-span-4 p-5">
            <header class="mb-4">
                <div class="flex items-center gap-3 mb-3">
                    <x-chip fontsize='text-lg' class="uppercase px-2 py-0 {{ $chip[$rr[$selected]['method']] }}">{{ $rr[$selected]['method'] }}</x-chip>
                    <span class="text-lg font-semibold text-main-700 dark:text-main-300 font-mono">{{ $selected }}</span>
                </div>
                <p>Endpoint: <strong>{{ $rr[$selected]['url'] }}</strong></p>
                <p>Authorization: Bearer token</p>
                <p>Request body: {{ $rr[$selected]['request_body'] }}</p>
                <p>Description: {{ $rr[$selected]['description'] }}</p>
            </header>

            <div class="mb-5">
                <span class="font-bold block mb-2">{{ __('Request query parameter') }}</span>
                <table class="w-full border border-main-200 dark:border-main-800">
                    <thead>
                        <tr class="text-left bg-main-100 dark:bg-main-900">
                            <th class="px-2 text-sm">name</th>
                            <th class="px-2 text-sm">default</th>
                            <th class="px-2 text-sm">type</th>
                            <th class="px-2 text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rr[$selected]['queryparams'] as $param)
                        <tr class="border border-main-200 dark:border-main-800">
                            <td class="px-2">{{ $param[0] }}</td>
                            <td class="px-2">{{ $param[1] }}</td>
                            <td class="px-2">{{ $param[2] }}</td>
                            <td class="px-2">{{ $param[3] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mb-5">
                <span class="font-bold block mb-2">{{ __('Request body parameter') }}</span>
                <table class="w-full border border-main-200 dark:border-main-800">
                    <thead>
                        <tr class="text-left bg-main-100 dark:bg-main-900">
                            <th class="px-2 text-sm">name</th>
                            <th class="px-2 text-sm">default</th>
                            <th class="px-2 text-sm">type</th>
                            <th class="px-2 text-sm"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rr[$selected]['bodyparams'] as $param)
                        <tr class="border border-main-200 dark:border-main-800">
                            <td class="px-2">{{ $param[0] }}</td>
                            <td class="px-2">{{ $param[1] }}</td>
                            <td class="px-2">{{ $param[2] }}</td>
                            <td class="px-2">{{ $param[3] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                <span class="font-bold block mb-2">Example response</span>
<pre class="text-xs bg-main-100 dark:bg-main-900 p-2 rounded font-mono">
{{ $rr[$selected]['ex_response'] }}
</pre>
            </div>
        </div>
    </section>

</div>