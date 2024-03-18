<div x-data="setupEditor($wire.$entangle('{{ $attributes->wire('model')->value() }}'), '{{ $attributes->get('placeholder') }}')"
     x-cloak
     wire:ignore
     {{ $attributes->whereDoesntStartWith(['wire:model', 'placeholder']) }}
>
    <div class="focus-within:ring-accent-500 focus-within:ring-2 ring-1 ring-main-200 dark:ring-main-700 p-2 rounded-lg">
        <div x-ref="editor" class="tiptap-wysiwyg-editor-small pb-3.5 pt-2 px-2 rounded-b-lg rounded-r-lg" placeholder="{{ __('write your comment here') }}"></div>

        <div class="tiptap-wysiwyg-buttons-wrapper-small">
            <template x-if="editor">
                <footer class="tiptap-wysiwyg-buttons-small flex justify-between gap-2">
                    <div class="menu flex gap-2">
                        <nav class="flex">
                            <x-button-secondary @click="Alpine.raw(editor).chain().focus().toggleBold().run()" size="sm" class="ltr:rounded-r-none rtl:rounded-l-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-8.5 -7 24 24" width="27" fill="currentColor"><path d="M2 5.455v2.727h1.5c.828 0 1.5-.61 1.5-1.364 0-.753-.672-1.363-1.5-1.363H2zm3.514-1.24C6.413 4.793 7 5.744 7 6.819 7 8.575 5.433 10 3.5 10H0V.91C0 .406.448 0 1 0h2c1.657 0 3 1.221 3 2.727 0 .55-.179 1.06-.486 1.489zM2 1.819v1.818h1c.552 0 1-.407 1-.909s-.448-.909-1-.909H2z"></path></svg>
                            </x-button-secondary>
                            <x-button-secondary @click="Alpine.raw(editor).chain().focus().toggleItalic().run()" size="sm" class="rounded-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-7.5 -7 24 24" width="27" fill="currentColor"><path d="M2.273 8l1.95-6H3a1 1 0 1 1 0-2h5a1 1 0 1 1 0 2H6.326l-1.95 6H6a1 1 0 1 1 0 2H1a1 1 0 1 1 0-2h1.273z"></path></svg>
                            </x-button-secondary>
                            <x-button-secondary @click="Alpine.raw(editor).chain().focus().toggleUnderline().run()" size="sm" class="ltr:rounded-l-none rtl:rounded-r-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-7 -6.5 24 24" width="27" fill="currentColor"><path d="M1.5 10h7a.5.5 0 1 1 0 1h-7a.5.5 0 1 1 0-1zM7 2a1 1 0 1 1 0-2h2a1 1 0 1 1 0 2v3a4 4 0 1 1-8 0V2a1 1 0 1 1 0-2h2a1 1 0 1 1 0 2v3a2 2 0 1 0 4 0V2z"></path></svg>
                            </x-button-secondary>
                        </nav>

                        <nav class="flex">
                            <x-button-secondary @click="Alpine.raw(editor).chain().focus().toggleBulletList().run()" size="sm" class="ltr:rounded-r-none rtl:rounded-l-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -7 24 24" width="27" fill="currentColor"><path d="M4 0h9a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zm0 8h9a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zm0-4h9a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zM1 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0 8a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm0-4a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"></path></svg>
                            </x-button-secondary>
                            <x-button-secondary @click="Alpine.raw(editor).chain().focus().toggleOrderedList().run()" size="sm" class="ltr:rounded-l-none rtl:rounded-r-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="-5 -6 24 24" width="27" fill="currentColor"><path d="M4 1h9a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zm0 8h9a1 1 0 0 1 0 2H4a1 1 0 0 1 0-2zm0-4h9a1 1 0 0 1 0 2H4a1 1 0 1 1 0-2zM.438.845h.72L1.111 3H.65L.7 1.28H.224L.438.845zM.523 5.59l-.45-.053c.011-.244.09-.439.234-.582a.76.76 0 0 1 .556-.214c.139 0 .263.03.37.089a.67.67 0 0 1 .26.258.677.677 0 0 1 .097.342.988.988 0 0 1-.115.435c-.075.153-.211.33-.407.535l-.158.17h.647V7H.014l.015-.231.666-.68c.158-.16.263-.288.313-.382a.531.531 0 0 0 .074-.245.227.227 0 0 0-.067-.17.242.242 0 0 0-.179-.067.233.233 0 0 0-.182.081c-.034.038-.077.132-.131.284zm.982 4.398c.08.106.121.23.121.373a.7.7 0 0 1-.23.528.813.813 0 0 1-.579.215.758.758 0 0 1-.545-.203c-.142-.136-.22-.32-.183-.603l.456.042c.015.101.05.174.1.22.05.045.115.068.194.068.083 0 .15-.026.203-.078a.253.253 0 0 0 .08-.19.256.256 0 0 0-.109-.209c-.075-.06-.187-.09-.386-.143l.046-.401a.622.622 0 0 0 .203-.042.223.223 0 0 0 .092-.077.175.175 0 0 0 .032-.1.142.142 0 0 0-.045-.109.176.176 0 0 0-.127-.044.211.211 0 0 0-.13.044.217.217 0 0 0-.08.113l-.048.035-.444-.056a.703.703 0 0 1 .185-.413.71.71 0 0 1 .53-.217c.189 0 .35.06.479.182a.58.58 0 0 1 .195.436.516.516 0 0 1-.087.29c-.056.085-.136.153-.246.12a.626.626 0 0 1 .323.219z"></path></svg>
                            </x-button-secondary>
                        </nav>
                    </div>

                    @if (isset($buttons))
                        {{ $buttons }}
                    @endif
                </footer>
            </template>
        </div>
    </div>

</div>

<style>
    .tiptap-wysiwyg-editor-small ol {list-style: decimal; }
    .tiptap-wysiwyg-editor-small ul { list-style: disc; }

    .tiptap-wysiwyg-editor-small ol,
    .tiptap-wysiwyg-editor-small ul { list-style-position: inside; }

    .tiptap-wysiwyg-editor-small .tiptap { outline: none; }
    .tiptap-wysiwyg-editor-small .tiptap:focus { outline: none; }

    .tiptap-wysiwyg-editor-small .tiptap p.is-editor-empty:first-child::before {
        color: #adb5bd;
        content: attr(data-placeholder);
        float: left;
        height: 0;
        pointer-events: none;
    }


    .tiptap-wysiwyg-editor-small .tiptap:not(:last-child) { display: none; }
    .tiptap-wysiwyg-buttons-wrapper-small .tiptap-wysiwyg-buttons-small:not(:last-child) { display: none; }
</style>
