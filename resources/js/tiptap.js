import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import Underline from '@tiptap/extension-underline'
import Placeholder from '@tiptap/extension-placeholder'
import HardBreak from '@tiptap/extension-hard-break'

window.setupEditor = function (content, placeholder) {
    return {
        content: content,
        editor: null,
        placeholder: placeholder,

        init(element) {
            if (undefined === element) return;

            const extensions = [
                StarterKit,
                Underline,
                HardBreak
            ]

            if (this.placeholder) {
                extensions.push(
                    Placeholder.configure({
                        placeholder: this.placeholder
                    })
                )
            }

            this.editor = new Editor({
                element: element,
                extensions: extensions,
                content: this.content,
                onUpdate: ({ editor }) => {
                    this.content = editor.getHTML()
                }
            })

            this.$watch('content', (content) => {
                // If the new content matches TipTap's then we just skip.
                if (content === this.editor.getHTML()) return

                /*
                  Otherwise, it means that a force external to TipTap
                  is modifying the data on this Alpine component,
                  which could be Livewire itself.
                  In this case, we just need to update TipTap's
                  content and we're good to do.
                  For more information on the `setContent()` method, see:
                    https://www.tiptap.dev/api/commands/set-content
                */
                this.editor.commands.setContent(content, false)
            })
        }
    }
}

