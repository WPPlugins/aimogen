"use strict";
/*
 * Aimogen AI Tools (free): one plain-DOM panel, hosted in a block editor sidebar or in a
 * classic editor box. An "adapter" hides the differences between the two editors.
 * Every AI result is previewed; nothing changes until the author clicks Apply.
 */
(function (window, document) {
    var D = window.aimogenLiteEditor;
    if (!D) {
        return;
    }
    var S = D.i18n || {};

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    function request(params) {
        var body = new FormData();
        body.append('nonce', D.nonce);
        body.append('post_id', D.postId);
        Object.keys(params).forEach(function (key) {
            body.append(key, params[key] === undefined || params[key] === null ? '' : params[key]);
        });
        return fetch(D.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
            .then(function (response) {
                return response.json().catch(function () {
                    throw new Error(S.failed);
                });
            })
            .then(function (json) {
                if (!json || !json.success) {
                    throw new Error(json && json.data && json.data.message ? json.data.message : S.failed);
                }
                return json.data;
            });
    }

    function make(tag, attrs, children) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (key) {
            if (key === 'text') {
                node.textContent = attrs[key];
            } else if (key === 'className') {
                node.className = attrs[key];
            } else {
                node.setAttribute(key, attrs[key]);
            }
        });
        (children || []).forEach(function (child) {
            if (child) {
                node.appendChild(child);
            }
        });
        return node;
    }

    function button(label, primary) {
        return make('button', { type: 'button', className: 'button' + (primary ? ' button-primary' : ''), text: label });
    }

    /* Text of an HTML fragment, without running anything in it. */
    function plainText(html) {
        var doc = new DOMParser().parseFromString('<body>' + html + '</body>', 'text/html');
        return (doc.body.textContent || '').trim();
    }

    /* Run an async task with a busy state and an error line. */
    function busy(section, trigger, task) {
        var error = section.querySelector('.aimogen-lite-editor__error');
        var spinner = section.querySelector('.spinner');
        error.textContent = '';
        trigger.disabled = true;
        if (spinner) {
            spinner.classList.add('is-active');
        }
        return task().catch(function (e) {
            error.textContent = e && e.message ? e.message : S.failed;
        }).then(function () {
            trigger.disabled = false;
            if (spinner) {
                spinner.classList.remove('is-active');
            }
        });
    }

    function section(title, hint) {
        var node = make('div', { className: 'aimogen-lite-editor__section' }, [
            make('h3', { className: 'aimogen-lite-editor__heading', text: title }),
            hint ? make('p', { className: 'aimogen-lite-editor__hint', text: hint }) : null
        ]);
        node.actions = make('div', { className: 'aimogen-lite-editor__actions' });
        node.result = make('div', { className: 'aimogen-lite-editor__result' });
        node.appendChild(node.actions);
        node.appendChild(make('span', { className: 'spinner' }));
        node.appendChild(make('p', { className: 'aimogen-lite-editor__error', role: 'alert' }));
        node.appendChild(node.result);
        return node;
    }

    /* A preview with Apply / Discard (or custom buttons). */
    function preview(target, text, buttons) {
        target.innerHTML = '';
        var box = make('textarea', { className: 'aimogen-lite-editor__preview', rows: '4' });
        box.value = text;
        var row = make('div', { className: 'aimogen-lite-editor__actions' });
        buttons.forEach(function (def) {
            var b = button(def.label, def.primary);
            b.addEventListener('click', function () {
                def.onClick(box.value, b);
            });
            row.appendChild(b);
        });
        target.appendChild(box);
        target.appendChild(row);
        return box;
    }

    /* ------------------------------------------------------------------ */
    /* Panel                                                              */
    /* ------------------------------------------------------------------ */

    function buildPanel(adapter) {
        var root = make('div', { className: 'aimogen-lite-editor__panel' });
        root.appendChild(make('p', { className: 'aimogen-lite-editor__hint', text: S.docHint }));

        /* Titles */
        var titles = section(S.titles);
        var titlesButton = button(S.suggestTitles, false);
        titles.actions.appendChild(titlesButton);
        titlesButton.addEventListener('click', function () {
            busy(titles, titlesButton, function () {
                return request({ action: 'aimogen_lite_editor_run', task: 'titles', title: adapter.getTitle(), content: adapter.getContent() })
                    .then(function (data) {
                        titles.result.innerHTML = '';
                        var list = make('ul', { className: 'aimogen-lite-editor__titles' });
                        data.titles.forEach(function (title) {
                            var use = button(S.use, false);
                            use.addEventListener('click', function () {
                                adapter.setTitle(title);
                                titles.result.innerHTML = '';
                            });
                            list.appendChild(make('li', {}, [make('span', { text: title }), use]));
                        });
                        titles.result.appendChild(list);
                    });
            });
        });
        root.appendChild(titles);

        /* Excerpt */
        var excerpt = section(S.excerpt);
        var excerptButton = button(S.writeExcerpt, false);
        excerpt.actions.appendChild(excerptButton);
        excerptButton.addEventListener('click', function () {
            busy(excerpt, excerptButton, function () {
                return request({ action: 'aimogen_lite_editor_run', task: 'excerpt', title: adapter.getTitle(), content: adapter.getContent() })
                    .then(function (data) {
                        preview(excerpt.result, data.text, [
                            { label: S.apply, primary: true, onClick: function (value) { adapter.setExcerpt(value); excerpt.result.innerHTML = ''; } },
                            { label: S.discard, onClick: function () { excerpt.result.innerHTML = ''; } }
                        ]);
                    });
            });
        });
        root.appendChild(excerpt);

        /* Meta description */
        var meta = section(S.meta, D.seoPlugin ? S.metaSeoNote : '');
        var metaButton = button(S.writeMeta, false);
        meta.actions.appendChild(metaButton);
        function showMeta(text) {
            var buttons;
            if (D.seoPlugin) {
                buttons = [
                    { label: S.copy, primary: true, onClick: function (value, b) {
                        var done = function () { b.textContent = S.copied; };
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(value).then(done, function () { box.select(); });
                        } else {
                            box.select();
                        }
                    } },
                    { label: S.discard, onClick: function () { meta.result.innerHTML = ''; } }
                ];
            } else {
                buttons = [
                    { label: S.saveMeta, primary: true, onClick: function (value, b) {
                        busy(meta, b, function () {
                            return request({ action: 'aimogen_lite_editor_save_meta', text: value }).then(function () {
                                b.textContent = S.saved;
                            });
                        });
                    } }
                ];
            }
            var box = preview(meta.result, text, buttons);
        }
        if (!D.seoPlugin && D.metaDesc) {
            showMeta(D.metaDesc);
        }
        metaButton.addEventListener('click', function () {
            busy(meta, metaButton, function () {
                return request({ action: 'aimogen_lite_editor_run', task: 'meta', title: adapter.getTitle(), content: adapter.getContent() })
                    .then(function (data) {
                        showMeta(data.text);
                    });
            });
        });
        root.appendChild(meta);

        /* Rewrite */
        var rewrite = section(S.rewrite, adapter.classic ? S.classicHint : S.rewriteHint);
        var select = make('select', { className: 'aimogen-lite-editor__select' });
        (D.actions || []).forEach(function (action) {
            select.appendChild(make('option', { value: action.id, text: action.label }));
        });
        var language = make('input', { type: 'text', className: 'aimogen-lite-editor__language', placeholder: S.language });
        language.style.display = 'none';
        select.addEventListener('change', function () {
            language.style.display = select.value === 'translate' ? '' : 'none';
        });
        var rewriteButton = button(S.run, false);
        rewrite.actions.appendChild(select);
        rewrite.actions.appendChild(language);
        rewrite.actions.appendChild(rewriteButton);
        rewriteButton.addEventListener('click', function () {
            var target = adapter.getSelection();
            if (!target || !target.text || !plainText(target.text)) {
                rewrite.querySelector('.aimogen-lite-editor__error').textContent = S.noSelection;
                return;
            }
            busy(rewrite, rewriteButton, function () {
                return request({
                    action: 'aimogen_lite_editor_run',
                    task: 'rewrite',
                    rewrite_action: select.value,
                    language: language.value,
                    text: target.text,
                    html: target.html ? '1' : '0',
                    title: adapter.getTitle()
                }).then(function (data) {
                    rewrite.result.innerHTML = '';
                    var before = target.html ? plainText(target.text) : target.text;
                    var after = target.html ? plainText(data.text) : data.text;
                    rewrite.result.appendChild(make('p', { className: 'aimogen-lite-editor__label', text: S.before }));
                    rewrite.result.appendChild(make('div', { className: 'aimogen-lite-editor__before', text: before }));
                    rewrite.result.appendChild(make('p', { className: 'aimogen-lite-editor__label', text: S.after }));
                    rewrite.result.appendChild(make('div', { className: 'aimogen-lite-editor__after', text: after }));
                    var row = make('div', { className: 'aimogen-lite-editor__actions' });
                    var apply = button(S.apply, true);
                    var discard = button(S.discard, false);
                    apply.addEventListener('click', function () {
                        var ok = target.apply(data.text);
                        rewrite.result.innerHTML = '';
                        if (ok === false) {
                            rewrite.querySelector('.aimogen-lite-editor__error').textContent = S.blockChanged;
                        }
                    });
                    discard.addEventListener('click', function () { rewrite.result.innerHTML = ''; });
                    row.appendChild(apply);
                    row.appendChild(discard);
                    rewrite.result.appendChild(row);
                });
            });
        });
        root.appendChild(rewrite);

        /* Featured image */
        if (D.thumbnails) {
            var image = section(S.image);
            var prompt = make('textarea', { className: 'aimogen-lite-editor__preview', rows: '2', placeholder: S.imagePrompt });
            var imageButton = button(S.makeImage, false);
            image.actions.appendChild(prompt);
            image.actions.appendChild(imageButton);
            imageButton.addEventListener('click', function () {
                busy(image, imageButton, function () {
                    image.result.textContent = S.working;
                    return request({
                        action: 'aimogen_lite_featured_image',
                        prompt: prompt.value,
                        title: adapter.getTitle(),
                        content: adapter.getContent(),
                        classic: adapter.classic ? '1' : '0'
                    }).then(function (data) {
                        adapter.setFeaturedImage(data);
                        image.result.innerHTML = '';
                        if (data.url) {
                            image.result.appendChild(make('img', { src: data.url, alt: '', className: 'aimogen-lite-editor__thumb' }));
                        }
                        image.result.appendChild(make('p', { className: 'aimogen-lite-editor__hint', text: adapter.classic ? S.imageDoneClassic : S.imageDone }));
                    }, function (e) {
                        image.result.innerHTML = '';
                        throw e;
                    });
                });
            });
            root.appendChild(image);
        }
        return root;
    }

    /* ------------------------------------------------------------------ */
    /* Block editor                                                       */
    /* ------------------------------------------------------------------ */

    function blockAdapter() {
        var data = window.wp.data;
        function editor() { return data.select('core/editor'); }
        function blocks() { return data.select('core/block-editor'); }
        function attrHtml(value) {
            if (value && typeof value.toHTMLString === 'function') {
                return value.toHTMLString();
            }
            return typeof value === 'string' ? value : (value === undefined || value === null ? '' : String(value));
        }
        return {
            classic: false,
            getTitle: function () { return editor().getEditedPostAttribute('title') || ''; },
            setTitle: function (title) { data.dispatch('core/editor').editPost({ title: title }); },
            getContent: function () { return editor().getEditedPostContent() || ''; },
            setExcerpt: function (text) { data.dispatch('core/editor').editPost({ excerpt: text }); },
            setFeaturedImage: function (res) { data.dispatch('core/editor').editPost({ featured_media: res.id }); },
            getSelection: function () {
                var be = blocks();
                var start = be.getSelectionStart ? be.getSelectionStart() : null;
                var end = be.getSelectionEnd ? be.getSelectionEnd() : null;
                var clientId = (start && start.clientId) || be.getSelectedBlockClientId();
                if (!clientId) {
                    return null;
                }
                var block = be.getBlock(clientId);
                if (!block) {
                    return null;
                }
                var key = (start && start.attributeKey) || 'content';
                if (block.attributes[key] === undefined) {
                    return null;
                }
                var html = attrHtml(block.attributes[key]);
                function current() {
                    var fresh = blocks().getBlock(clientId);
                    return fresh ? attrHtml(fresh.attributes[key]) : null;
                }
                function update(newHtml) {
                    var attrs = {};
                    attrs[key] = newHtml;
                    data.dispatch('core/block-editor').updateBlockAttributes(clientId, attrs);
                }
                var rich = window.wp.richText;
                var partial = rich && start && end && start.clientId === end.clientId && start.attributeKey === end.attributeKey
                    && typeof start.offset === 'number' && typeof end.offset === 'number' && start.offset !== end.offset;
                if (partial) {
                    var a = Math.min(start.offset, end.offset);
                    var b = Math.max(start.offset, end.offset);
                    var value = rich.create({ html: html });
                    return {
                        text: value.text.slice(a, b),
                        html: false,
                        apply: function (newText) {
                            if (current() !== html) {
                                return false;
                            }
                            update(rich.toHTMLString({ value: rich.insert(rich.create({ html: html }), newText, a, b) }));
                            return true;
                        }
                    };
                }
                return {
                    text: html,
                    html: true,
                    apply: function (newHtml) {
                        if (current() !== html) {
                            return false;
                        }
                        update(newHtml);
                        return true;
                    }
                };
            }
        };
    }

    function registerBlockEditor() {
        var wp = window.wp;
        if (!wp || !wp.plugins || !wp.element || !wp.data) {
            return;
        }
        var el = wp.element.createElement;
        var Fragment = wp.element.Fragment;
        var useRef = wp.element.useRef;
        var useEffect = wp.element.useEffect;
        var editorPkg = wp.editor || {};
        var editPostPkg = wp.editPost || {};
        var PluginSidebar = editorPkg.PluginSidebar || editPostPkg.PluginSidebar;
        var PluginSidebarMoreMenuItem = editorPkg.PluginSidebarMoreMenuItem || editPostPkg.PluginSidebarMoreMenuItem;
        var PluginDocumentSettingPanel = editorPkg.PluginDocumentSettingPanel || editPostPkg.PluginDocumentSettingPanel;
        if (!PluginSidebar) {
            return;
        }
        var NAME = 'aimogen-lite-editor';
        var title = S.panelTitle || 'Aimogen AI Tools';
        var icon = el('svg', { xmlns: 'http://www.w3.org/2000/svg', width: 20, height: 20, viewBox: '0 0 24 24', 'aria-hidden': 'true', focusable: 'false' },
            el('path', { d: 'M12 2l2.4 6.1L21 10.5l-6.6 2.4L12 19l-2.4-6.1L3 10.5l6.6-2.4L12 2zm7 11l.9 2.3 2.1.8-2.1.8L19 19l-.9-2.1-2.1-.8 2.1-.8L19 13z' }));

        /* One panel for the whole session: reopening the sidebar keeps any work in progress. */
        var panel = null;
        function Host() {
            var ref = useRef(null);
            useEffect(function () {
                if (!ref.current) {
                    return;
                }
                if (!panel) {
                    panel = make('div', { className: 'aimogen-lite-editor' }, [buildPanel(blockAdapter())]);
                }
                ref.current.appendChild(panel);
            });
            return el('div', { ref: ref });
        }
        function openSidebar() {
            var editPostStore = wp.data.dispatch('core/edit-post');
            if (editPostStore && typeof editPostStore.openGeneralSidebar === 'function') {
                editPostStore.openGeneralSidebar(NAME + '/' + NAME);
                return;
            }
            var interfaceStore = wp.data.dispatch('core/interface');
            if (interfaceStore && typeof interfaceStore.enableComplementaryArea === 'function') {
                interfaceStore.enableComplementaryArea('core', NAME + '/' + NAME);
            }
        }
        var Button = wp.components && wp.components.Button;
        wp.plugins.registerPlugin(NAME, {
            icon: icon,
            render: function () {
                return el(Fragment, null,
                    PluginSidebarMoreMenuItem ? el(PluginSidebarMoreMenuItem, { target: NAME, icon: icon }, title) : null,
                    el(PluginSidebar, { name: NAME, icon: icon, title: title }, el(Host, null)),
                    PluginDocumentSettingPanel ? el(PluginDocumentSettingPanel, { name: NAME + '-launch', title: title },
                        el('p', null, S.docHint),
                        Button ? el(Button, { variant: 'secondary', icon: icon, onClick: openSidebar }, S.open)
                            : el('button', { type: 'button', className: 'components-button is-secondary', onClick: openSidebar }, S.open)
                    ) : null
                );
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Classic editor                                                     */
    /* ------------------------------------------------------------------ */

    function classicAdapter() {
        function tiny() {
            var ed = window.tinymce && window.tinymce.get('content');
            return ed && !ed.isHidden() ? ed : null;
        }
        function textarea() { return document.getElementById('content'); }
        return {
            classic: true,
            getTitle: function () { var t = document.getElementById('title'); return t ? t.value : ''; },
            setTitle: function (title) {
                var t = document.getElementById('title');
                if (t) {
                    t.value = title;
                    t.dispatchEvent(new Event('input', { bubbles: true }));
                    var label = document.getElementById('title-prompt-text');
                    if (label) {
                        label.classList.add('screen-reader-text');
                    }
                }
            },
            getContent: function () {
                var ed = tiny();
                if (ed) {
                    return ed.getContent();
                }
                return textarea() ? textarea().value : '';
            },
            setExcerpt: function (text) {
                var box = document.getElementById('excerpt');
                if (box) {
                    box.value = text;
                }
            },
            setFeaturedImage: function (res) {
                if (!res.html) {
                    return;
                }
                if (typeof window.WPSetThumbnailHTML === 'function') {
                    window.WPSetThumbnailHTML(res.html);
                    return;
                }
                var inside = document.querySelector('#postimagediv .inside');
                if (inside) {
                    inside.innerHTML = res.html;
                }
            },
            getSelection: function () {
                var ed = tiny();
                if (ed) {
                    var bookmark = ed.selection.getBookmark(2, true);
                    var html = ed.selection.getContent();
                    if (!html || !html.trim()) {
                        return null;
                    }
                    return {
                        text: html,
                        html: true,
                        apply: function (newHtml) {
                            ed.focus();
                            ed.selection.moveToBookmark(bookmark);
                            ed.selection.setContent(newHtml);
                            ed.undoManager.add();
                            return true;
                        }
                    };
                }
                var ta = textarea();
                if (!ta || ta.selectionStart === ta.selectionEnd) {
                    return null;
                }
                var a = ta.selectionStart;
                var b = ta.selectionEnd;
                var original = ta.value;
                return {
                    text: original.slice(a, b),
                    html: true,
                    apply: function (newText) {
                        if (ta.value !== original) {
                            return false;
                        }
                        ta.value = original.slice(0, a) + newText + original.slice(b);
                        return true;
                    }
                };
            }
        };
    }

    function mountClassic() {
        var host = document.getElementById('aimogen-lite-editor-classic');
        if (host && !host.firstChild) {
            host.appendChild(buildPanel(classicAdapter()));
        }
    }

    /* The classic box is printed before this footer script; the block editor has no such element. */
    if (document.getElementById('aimogen-lite-editor-classic')) {
        mountClassic();
    } else if (window.wp && window.wp.plugins) {
        registerBlockEditor();
    } else {
        document.addEventListener('DOMContentLoaded', mountClassic);
    }
})(window, document);
