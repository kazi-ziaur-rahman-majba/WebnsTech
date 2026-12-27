(function ($) {
    'use strict';

    const tags = new Set([
        'p', 'div', 'span', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'sup', 'sub', 'a', 'img',
        'blockquote', 'pre', 'code', 'ol', 'ul', 'li', 'table', 'colgroup', 'col',
        'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption'
    ]);
    const styles = [
        'color', 'background-color', 'font-family', 'font-size', 'font-style',
        'font-weight', 'font-variant', 'line-height', 'letter-spacing', 'white-space',
        'text-align', 'text-indent', 'text-decoration', 'text-transform', 'vertical-align',
        'list-style-type', 'list-style-position', 'border-collapse', 'border-spacing',
        'border-top', 'border-bottom', 'border-left', 'border-right',
        'padding-top', 'padding-bottom', 'padding-left', 'padding-right',
        'margin-top', 'margin-bottom', 'margin-left', 'margin-right', 'width', 'height'
    ];
    const blocks = 'p, div, h1, h2, h3, h4, h5, h6, blockquote, pre, ol, ul, table, hr';

    // Rebuild only formatting from the inert clipboard fragment. Docs wraps whole
    // paragraphs in a <b> with a generated ID, even when the text is not bold.
    function copyContent(source, target) {
        for (const node of source.childNodes) {
            if (node.nodeType === Node.TEXT_NODE) {
                // Summernote otherwise inserts inter-block whitespace into the next paragraph.
                if (!node.data.trim() && (node.previousSibling?.matches?.(blocks) || node.nextSibling?.matches?.(blocks))) {
                    continue;
                }
                target.append(node.data);
                continue;
            }
            if (!(node instanceof HTMLElement) || node.matches('style, script, template, iframe, object')) {
                continue;
            }

            const tag = node.localName;
            if (!tags.has(tag) || node.matches('b[id^="docs-internal-guid-"]')) {
                copyContent(node, target);
                continue;
            }

            const element = target.ownerDocument.createElement(tag);
            for (const property of styles) {
                const value = node.style.getPropertyValue(property);
                if (value) element.style.setProperty(property, value);
            }
            for (const attr of ['dir', 'align', 'start', 'value', 'colspan', 'rowspan', 'width', 'height', 'alt']) {
                if (node.hasAttribute(attr)) element.setAttribute(attr, node.getAttribute(attr));
            }
            if (tag === 'a' && /^(https?:\/\/|mailto:|tel:|#)/i.test(node.getAttribute('href'))) {
                element.href = node.getAttribute('href');
            }
            if (tag === 'img') {
                const src = node.getAttribute('src') || '';
                if (!/^(https?:\/\/|data:image\/(png|jpeg|gif|webp);base64,)/i.test(src)) continue;
                element.src = src;
                element.style.maxWidth = '100%';
            }
            copyContent(node, element);
            target.append(element);
        }
    }

    $.summernote.options.callbacks.onPaste = function (event) {
        const clipboard = event.originalEvent?.clipboardData;
        const html = clipboard?.getData('text/html');
        if (!html) return;
        const fromDocs = /\bid=["']?docs-internal-guid-|\sdata-docs-[\w-]+=|<google-docs-html\b/i.test(html)
            || Array.from(clipboard.types).some(type => type.includes('google-docs-document-slice'));
        if (!fromDocs) return;

        const template = document.createElement('template');
        template.innerHTML = html;
        const content = template.content.ownerDocument.createElement('div');
        copyContent(template.content, content);
        const formatted = content.innerHTML.trim();
        if (!formatted) return;

        event.preventDefault();
        // Skip Summernote's image fallback and second undo snapshot for this paste.
        event.stopImmediatePropagation();
        const editor = $(this);
        const selection = window.getSelection();
        if (!selection.isCollapsed && event.currentTarget.contains(selection.getRangeAt(0).commonAncestorContainer)) {
            selection.deleteFromDocument();
            editor.summernote('editor.setLastRange');
        }
        editor.summernote('pasteHTML', formatted);
    };

    $('#summernote').summernote({height: 120});
})(jQuery);
