@props(["class" => "", "conversation" => [], "agent_name" => "AI"])

<section id='the-chatbox' class="relative bg-main-50 dark:bg-main-900 rounded-lg max-h-screen overflow-y-scroll {{ $class }} flex flex-col">
    @if (count($conversation) == 0)
        <div class="px-4 py-2">
            <span class="text-main-500">// {{ __('This is conversation box.') }}</span>
            <span class="text-main-500 block mt-1">// {{ __('Write a message below to initiate a conversation with the AI.') }}</span>
        </div>
    @endif

    @foreach ($conversation as $index => $message)
        @if ($message['role'] === \App\Enums\AiRoleEnum::User)
            <div>
                <div class="px-4 pt-4">
                    <span class="text-sm inline py-1 text-main-500 font-bold rounded-md">You</span>
                </div>
                <div class="whitespace-pre-wrap px-4 py-4 pt-2">{!! trim(htmlspecialchars($message['content'])) !!}</div>
            </div>
        @else
            <div class="bg-main-100 dark:bg-main-950">
                <div class="px-4 pt-4">
                    <span class="text-sm inline py-1 text-accent-500 font-bold rounded-md flex justify-between">
                        <span>{{ $agent_name }}</span>
                        @if (isset($message['token_consumed']))
                        <small class="text-main-400 dark:text-main-600">{{ $message['token_consumed'] }} {{ __('token used') }}</small>
                        @endif
                    </span>
                </div>
                <div class="whitespace-pre-wrap px-4 py-4 pt-2">{!! trim(htmlspecialchars($message['content'])) !!}</div>
            </div>
        @endif
    @endforeach
</section>
