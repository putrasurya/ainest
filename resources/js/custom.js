import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import Underline from '@tiptap/extension-underline'
import Placeholder from '@tiptap/extension-placeholder'
import HardBreak from '@tiptap/extension-hard-break'

/**
 * Sets up a TipTap editor instance with specified content and optional placeholder.
 *
 * @param content
 * @param placeholder
 * @returns {{editor: object, init(*): void, placeholder, content}}
 */
window.setupEditor = function (content, placeholder) {
    return {
        content: content,
        editor: null,
        placeholder: placeholder,

        init() {
            if (undefined === this.$refs['editor']) return;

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
                element: this.$refs['editor'],
                extensions: extensions,
                content: this.content,
                onUpdate: ({ editor }) => {
                    this.content = editor.getHTML()
                }
            })

            this.$watch('content', (content) => {
                // If the new content matches TipTap's then we just skip.
                if (content === Alpine.raw(this.editor).getHTML()) return

                /*
                  Otherwise, it means that a force external to TipTap
                  is modifying the data on this Alpine component,
                  which could be Livewire itself.
                  In this case, we just need to update TipTap's
                  content and we're good to do.
                  For more information on the `setContent()` method, see:
                    https://www.tiptap.dev/api/commands/set-content
                */
                Alpine.raw(this.editor).commands.setContent(content, false)
            })
        }
    }
}

/**
 * Copies the content of an HTML element specified by the given selector to the clipboard.
 *
 * @param selector
 */
window.copyEditor = function (selector) {
    const target = document.querySelector(selector)
    let range, select;
    if (document.createRange) {
        range = document.createRange();
        range.selectNode(target)
        select = window.getSelection();
        select.removeAllRanges();
        select.addRange(range);
        document.execCommand('copy');
        select.removeAllRanges();
    } else {
        range = document.body.createTextRange();
        range.moveToElementText(target);
        range.select();
        document.execCommand('copy');
    }
}

/**
 * Copies the given plain text to the clipboard.
 *
 * @param text
 */
window.copyText = function (text) {
    const input = document.createElement("input");
    input.value = text;
    input.select();
    input.setSelectionRange(0, 99999);
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text);
    } else {
        document.execCommand("copy");
    }
}

/**
 * Copy image to clipboard
 *
 * @param url
 * @returns {Promise<void>}
 */
window.copyImage = async function (url) {
    try {
        const data = await fetch(url);
        const blob = await data.blob();
        await navigator.clipboard.write([
            new ClipboardItem({
                [blob.type]: blob,
            }),
        ]);
    } catch (err) {
        console.error(err.name, err.message);
    }
}


/**
 * When DOM is loaded we add function logic for sidebar navigation
 */
window.getWindowWidth = function () {
    return window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth || 0;
}

window.sideNavigationInit = function () {
    const body = document.querySelector('body');
    const maximizeButton = document.querySelector("#promptforge-side-navigation .control-button");

    // Add click event listener to the button
    maximizeButton.addEventListener("click", function () {
        if (body.classList.contains("navigation-maximized")) {
            // If already maximized, remove the class
            body.classList.remove('navigation-maximized');
        } else {
            // If not maximized, add the class
            body.classList.add('navigation-maximized');
        }
    });
}
