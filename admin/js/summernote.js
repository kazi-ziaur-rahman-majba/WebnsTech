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
        'font-weight', 'font-variant', 'letter-spacing', 'white-space',
        'text-align', 'text-indent', 'text-decoration', 'text-transform', 'vertical-align',
        'list-style-type', 'list-style-position', 'border-collapse', 'border-spacing',
        'border-top', 'border-bottom', 'border-left', 'border-right',
        'padding-top', 'padding-bottom', 'padding-left', 'padding-right',
        'margin-left', 'margin-right', 'width', 'height'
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
            const keepDimensions = node.matches('table, tr, td, th, img');
            for (const property of styles) {
                let value = node.style.getPropertyValue(property);
                if (!value) continue;
                if (!keepDimensions && ['height', 'padding-top', 'padding-bottom'].includes(property)) continue;
                // Summernote applies the unit under the cursor to the next size choice.
                // Use pixels throughout, letting ordinary 10–12pt Docs text inherit the body size.
                if (property === 'font-size' && value.endsWith('pt')) {
                    const points = parseFloat(value);
                    if (points >= 10 && points <= 12) continue;
                    value = Math.round(points * 96 / 72) + 'px';
                }
                element.style.setProperty(property, value);
            }
            for (const attr of ['dir', 'align', 'start', 'value', 'colspan', 'rowspan', 'width', 'height', 'alt']) {
                if (attr === 'height' && !keepDimensions) continue;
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
        // Docs often includes empty spacer paragraphs in addition to the paragraph margins.
        for (const paragraph of content.querySelectorAll('p')) {
            if (!paragraph.textContent.trim() && !paragraph.querySelector('img, a, code')) paragraph.remove();
        }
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

    function resetTypography(paragraph) {
        for (const property of ['marginTop', 'marginBottom', 'paddingTop', 'paddingBottom', 'height']) {
            paragraph.style[property] = '';
        }
        for (const element of [paragraph, ...paragraph.querySelectorAll('span, b, strong, i, em, a, u, font')]) {
            element.style.fontSize = '';
            element.style.lineHeight = '';
            element.removeAttribute('size');
        }
    }

    function paragraphGap(context) {
        const ui = context.ui;
        return ui.buttonGroup([
            ui.button({
                className: 'dropdown-toggle',
                contents: 'Gap',
                data: {toggle: 'dropdown'}
            }),
            ui.dropdown({
                className: 'note-paragraph-gap',
                title: 'Space after selected paragraphs',
                items: ['0px', '4px', '8px', '12px', '16px', '24px', 'Reset size & spacing'],
                click(event) {
                    event.preventDefault();
                    const value = event.target.closest('[data-value]')?.dataset.value;
                    if (!value) return;
                    const range = context.invoke('editor.getLastRange');
                    // Select All can set both range endpoints on the editable container.
                    // Summernote's paragraph traversal skips those endpoints.
                    const selection = range.nativeRange();
                    const paragraphs = context.layoutInfo.editable
                        .find('p, h1, h2, h3, h4, h5, h6, li, div, pre, blockquote')
                        .filter((_, node) => selection.intersectsNode(node) && !node.querySelector(blocks));
                    if (!paragraphs.length) return;
                    context.invoke('editor.beforeCommand');
                    for (const paragraph of paragraphs) {
                        if (value === 'Reset size & spacing') {
                            resetTypography(paragraph);
                        } else {
                            paragraph.style.marginBottom = value;
                        }
                    }
                    range.select();
                    context.invoke('editor.afterCommand');
                }
            })
        ]).render();
    }

    // Keep the toolbar and paste behaviour identical across the admin and CashBoi forms.
    Object.assign($.summernote.options, {
        fontSizes: ['8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '20', '22', '24', '26', '28', '32', '36'],
        buttons: {paragraphGap},
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height', 'paragraphGap']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']],
            ['misc', ['undo', 'redo']]
        ]
    });

    $(function () {
        $('#summernote').summernote({height: 120});
        $('textarea.summernote').each(function () {
            $(this).summernote({
                height: Number(this.dataset.height) || 250,
                placeholder: this.placeholder || 'Enter description...'
            });
        });
    });
})(jQuery);
