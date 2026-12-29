window.MonthlyEditionForm = (function () {
    var orderedIds = [];
    var dragEl = null;
    var sectionDragEl = null;
    var sectionEditors = {};
    var standaloneEditors = {};
    var activeUrlEditor = null;

    function getUploadConfig() {
        var form = document.querySelector('form[data-upload-url]') || document.querySelector('form.form-horizontal');
        var uploadUrl = form ? (form.getAttribute('data-upload-url') || '') : '';
        var tokenInput = form ? form.querySelector('input[name="_token"]') : document.querySelector('input[name="_token"]');
        var csrfToken = tokenInput ? tokenInput.value : '';
        return { uploadUrl: uploadUrl, csrfToken: csrfToken };
    }

    function MonthlyEditionUploadAdapter(loader) {
        this.loader = loader;
        this.xhr = null;
    }

    MonthlyEditionUploadAdapter.prototype.upload = function () {
        var self = this;
        return self.loader.file.then(function (file) {
            return new Promise(function (resolve, reject) {
                var cfg = getUploadConfig();
                if (!cfg.uploadUrl) {
                    reject('Image upload URL is not configured.');
                    return;
                }

                var xhr = self.xhr = new XMLHttpRequest();
                xhr.open('POST', cfg.uploadUrl, true);
                xhr.responseType = 'json';
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                if (cfg.csrfToken) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', cfg.csrfToken);
                }

                xhr.addEventListener('error', function () {
                    reject('Image upload failed. Please try again.');
                });
                xhr.addEventListener('abort', function () {
                    reject();
                });
                xhr.addEventListener('load', function () {
                    var response = xhr.response;
                    if (!response && xhr.responseText) {
                        try { response = JSON.parse(xhr.responseText); } catch (e) {}
                    }
                    if (xhr.status < 200 || xhr.status >= 300 || !response || response.error || !response.url) {
                        var errMsg = (response && response.error && response.error.message)
                            ? response.error.message
                            : 'Couldn\'t upload file: ' + file.name + '.';
                        reject(errMsg);
                        return;
                    }
                    resolve({ default: response.url });
                });

                if (xhr.upload) {
                    xhr.upload.addEventListener('progress', function (evt) {
                        if (evt.lengthComputable) {
                            self.loader.uploadTotal = evt.total;
                            self.loader.uploaded = evt.loaded;
                        }
                    });
                }

                var data = new FormData();
                data.append('upload', file);
                if (cfg.csrfToken) {
                    data.append('_token', cfg.csrfToken);
                }
                xhr.send(data);
            });
        });
    };

    MonthlyEditionUploadAdapter.prototype.abort = function () {
        if (this.xhr) {
            this.xhr.abort();
        }
    };

    function MonthlyEditionUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = function (loader) {
            return new MonthlyEditionUploadAdapter(loader);
        };
    }

    function ensureImageUrlModal() {
        var existing = document.getElementById('me-image-url-modal');
        if (existing) return existing;

        var modal = document.createElement('div');
        modal.id = 'me-image-url-modal';
        modal.style.cssText = 'display:none;position:fixed;inset:0;z-index:10050;background:rgba(0,0,0,0.55);align-items:center;justify-content:center;padding:16px;';
        modal.innerHTML =
            '<div style="background:#fff;border-radius:8px;max-width:480px;width:100%;box-shadow:0 16px 40px rgba(0,0,0,0.25);overflow:hidden;">' +
                '<div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e5e7eb;background:#f8f9fa;">' +
                    '<strong style="font-size:15px;color:#222;">Insert Image by URL</strong>' +
                    '<button type="button" id="me-url-modal-close" style="background:none;border:0;font-size:20px;line-height:1;cursor:pointer;color:#555;">&times;</button>' +
                '</div>' +
                '<div style="padding:18px;">' +
                    '<div style="margin-bottom:12px;">' +
                        '<label for="me-image-url-input" style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;">Image URL *</label>' +
                        '<input type="url" id="me-image-url-input" class="form-control" placeholder="https://example.com/photo.jpg">' +
                    '</div>' +
                    '<div style="margin-bottom:12px;">' +
                        '<label for="me-image-alt-input" style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;">Alt Text (optional)</label>' +
                        '<input type="text" id="me-image-alt-input" class="form-control" placeholder="Describe the image">' +
                    '</div>' +
                    '<div id="me-image-url-error" style="display:none;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:4px;padding:8px 10px;font-size:13px;margin-bottom:10px;"></div>' +
                    '<div id="me-image-url-preview-wrap" style="display:none;text-align:center;border:1px solid #e5e7eb;border-radius:6px;padding:8px;background:#fafafa;">' +
                        '<img id="me-image-url-preview" src="" alt="" style="max-width:100%;max-height:180px;object-fit:contain;">' +
                    '</div>' +
                '</div>' +
                '<div style="display:flex;justify-content:flex-end;gap:8px;padding:12px 18px;border-top:1px solid #e5e7eb;background:#f8f9fa;">' +
                    '<button type="button" class="btn btn-default" id="me-url-modal-cancel">Cancel</button>' +
                    '<button type="button" class="btn btn-success" id="me-url-modal-insert">Insert Image</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(modal);

        var urlInput = modal.querySelector('#me-image-url-input');
        var altInput = modal.querySelector('#me-image-alt-input');
        var errBox = modal.querySelector('#me-image-url-error');
        var previewWrap = modal.querySelector('#me-image-url-preview-wrap');
        var previewImg = modal.querySelector('#me-image-url-preview');

        function closeModal() {
            modal.style.display = 'none';
            activeUrlEditor = null;
        }

        function isValidImageUrl(val) {
            return /^(https?:\/\/|\/)[^\s]+$/i.test(val);
        }

        urlInput.addEventListener('input', function () {
            var val = urlInput.value.trim();
            errBox.style.display = 'none';
            if (isValidImageUrl(val)) {
                previewImg.src = val;
                previewWrap.style.display = 'block';
            } else {
                previewWrap.style.display = 'none';
                previewImg.removeAttribute('src');
            }
        });

        previewImg.addEventListener('error', function () {
            if (urlInput.value.trim()) {
                previewWrap.style.display = 'none';
            }
        });

        modal.querySelector('#me-url-modal-close').addEventListener('click', closeModal);
        modal.querySelector('#me-url-modal-cancel').addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        modal.querySelector('#me-url-modal-insert').addEventListener('click', function () {
            var url = urlInput.value.trim();
            var alt = altInput.value.trim();
            if (!isValidImageUrl(url)) {
                errBox.textContent = 'Please enter a valid image URL starting with https://, http://, or /.';
                errBox.style.display = 'block';
                urlInput.focus();
                return;
            }
            if (activeUrlEditor) {
                var editorRef = activeUrlEditor;
                var source = alt ? { src: url, alt: alt } : url;
                editorRef.focus();
                editorRef.execute('insertImage', { source: source });
            }
            closeModal();
        });

        return modal;
    }

    function openImageUrlModal(editor) {
        var modal = ensureImageUrlModal();
        activeUrlEditor = editor;
        var urlInput = modal.querySelector('#me-image-url-input');
        var altInput = modal.querySelector('#me-image-alt-input');
        var errBox = modal.querySelector('#me-image-url-error');
        var previewWrap = modal.querySelector('#me-image-url-preview-wrap');
        var previewImg = modal.querySelector('#me-image-url-preview');

        urlInput.value = '';
        altInput.value = '';
        errBox.style.display = 'none';
        previewWrap.style.display = 'none';
        previewImg.removeAttribute('src');
        modal.style.display = 'flex';
        setTimeout(function () { urlInput.focus(); }, 30);
    }

    function MonthlyEditionImageByUrlPlugin(editor) {
        editor.ui.componentFactory.add('insertImageByUrl', function (locale) {
            var ButtonView = editor.ui.componentFactory.create('undo').constructor;
            var view = new ButtonView(locale);
            view.set({
                label: 'Insert image by URL (link)',
                icon: '<svg viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.5a3.5 3.5 0 0 1 2.475 5.975l-1.5 1.5a3.5 3.5 0 0 1-4.95-4.95l.707-.707 1.06 1.06-.706.708a2 2 0 1 0 2.828 2.828l1.5-1.5a2 2 0 1 0-2.828-2.828l-.53.53-1.06-1.06.53-.53A3.5 3.5 0 0 1 10.5 3.5Zm-6 6a1.5 1.5 0 0 0-1.5 1.5v5A1.5 1.5 0 0 0 4.5 17.5h8a1.5 1.5 0 0 0 1.5-1.5v-3.5h-1.5V16h-8v-5H8V9.5H4.5Zm1.75 5.25 1.9-2.3 1.4 1.65 1.7-2.05 1.75 2.7H6.25Z"/></svg>',
                tooltip: true
            });
            view.on('execute', function () {
                openImageUrlModal(editor);
            });
            return view;
        });
    }

    function editorConfig() {
        return {
            extraPlugins: [MonthlyEditionUploadAdapterPlugin, MonthlyEditionImageByUrlPlugin],
            toolbar: [
                'undo', 'redo', '|',
                'heading', '|',
                'bold', 'italic', 'link', '|',
                'uploadImage', 'insertImageByUrl', '|',
                'blockQuote', 'insertTable', 'mediaEmbed', '|',
                'bulletedList', 'numberedList', 'outdent', 'indent'
            ],
            image: {
                toolbar: [
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'imageStyle:alignLeft',
                    'imageStyle:alignRight',
                    '|',
                    'toggleImageCaption',
                    'imageTextAlternative'
                ]
            }
        };
    }

    function titleFor(id) {
        var option = document.querySelector('.me-blog-option[data-blog-id="' + id + '"]');
        return option ? option.getAttribute('data-blog-title') : ('Blog #' + id);
    }

    function syncHiddenInputs() {
        var wrap = document.getElementById('me-blog-ids-inputs');
        if (!wrap) return;
        wrap.innerHTML = '';
        orderedIds.forEach(function (id) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'blog_ids[]';
            input.value = id;
            wrap.appendChild(input);
        });
    }

    function renderOrdered() {
        var list = document.getElementById('me-ordered-blogs');
        var empty = document.getElementById('me-ordered-empty');
        if (!list) return;

        list.innerHTML = '';
        orderedIds.forEach(function (id, index) {
            var li = document.createElement('li');
            li.draggable = true;
            li.dataset.id = String(id);
            li.innerHTML =
                '<span class="me-order-num">' + (index + 1) + '</span>' +
                '<span class="me-order-title"></span>' +
                '<span class="me-order-actions">' +
                    '<button type="button" data-move="up" title="Move up">↑</button>' +
                    '<button type="button" data-move="down" title="Move down">↓</button>' +
                '</span>';
            li.querySelector('.me-order-title').textContent = titleFor(id);
            list.appendChild(li);
        });

        if (empty) {
            empty.style.display = orderedIds.length ? 'none' : 'block';
        }
        syncHiddenInputs();
        bindDrag();
    }

    function moveId(id, direction) {
        var index = orderedIds.indexOf(id);
        if (index < 0) return;
        var target = index + direction;
        if (target < 0 || target >= orderedIds.length) return;
        var tmp = orderedIds[index];
        orderedIds[index] = orderedIds[target];
        orderedIds[target] = tmp;
        renderOrdered();
    }

    function onCheckChange(e) {
        var checkbox = e.target;
        if (!checkbox.classList.contains('me-blog-check')) return;
        var id = parseInt(checkbox.value, 10);
        if (checkbox.checked) {
            if (orderedIds.indexOf(id) === -1) {
                orderedIds.push(id);
            }
        } else {
            orderedIds = orderedIds.filter(function (x) { return x !== id; });
        }
        renderOrdered();
    }

    function bindDrag() {
        var list = document.getElementById('me-ordered-blogs');
        if (!list) return;

        Array.prototype.forEach.call(list.querySelectorAll('li'), function (li) {
            li.addEventListener('dragstart', function () {
                dragEl = li;
                li.classList.add('dragging');
            });
            li.addEventListener('dragend', function () {
                li.classList.remove('dragging');
                dragEl = null;
                orderedIds = Array.prototype.map.call(list.querySelectorAll('li'), function (node) {
                    return parseInt(node.dataset.id, 10);
                });
                renderOrdered();
            });
            li.addEventListener('dragover', function (e) {
                e.preventDefault();
                if (!dragEl || dragEl === li) return;
                var rect = li.getBoundingClientRect();
                var after = (e.clientY - rect.top) > rect.height / 2;
                list.insertBefore(dragEl, after ? li.nextSibling : li);
            });
            li.querySelectorAll('[data-move]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var id = parseInt(li.dataset.id, 10);
                    moveId(id, btn.getAttribute('data-move') === 'up' ? -1 : 1);
                });
            });
        });
    }

    function sectionRows() {
        return Array.prototype.slice.call(document.querySelectorAll('#me-sections-list [data-section-row]'));
    }

    function reindexSections() {
        sectionRows().forEach(function (row, index) {
            row.querySelectorAll('[name^="sections["]').forEach(function (input) {
                input.name = input.name.replace(/sections\[(\d+|__INDEX__)\]/, 'sections[' + index + ']');
            });
            var sort = row.querySelector('[data-section-sort]');
            if (sort) sort.value = String(index + 1);
            var num = row.querySelector('.me-section-row__num');
            if (num) num.textContent = String(index + 1);
            var titleInput = row.querySelector('[data-section-title]');
            var label = row.querySelector('.me-section-row__label');
            if (label && titleInput) {
                label.textContent = titleInput.value.trim() || 'New section';
            }
        });
    }

    function destroySectionEditor(row) {
        var textarea = row.querySelector('[data-section-editor]');
        if (!textarea || !textarea.id) return;
        if (sectionEditors[textarea.id]) {
            try {
                sectionEditors[textarea.id].destroy();
            } catch (e) {}
            delete sectionEditors[textarea.id];
        }
    }

    function initSectionEditor(textarea) {
        if (!textarea || typeof ClassicEditor === 'undefined') return;
        if (!textarea.id) {
            textarea.id = 'me-section-editor-' + Date.now() + '-' + Math.floor(Math.random() * 10000);
        }
        if (sectionEditors[textarea.id] || textarea.dataset.ckReady === '1') return;
        textarea.dataset.ckReady = '1';
        ClassicEditor.create(textarea, editorConfig()).then(function (editor) {
            sectionEditors[textarea.id] = editor;
        }).catch(console.error);
    }

    function createStandaloneEditor(selector) {
        var el = typeof selector === 'string' ? document.querySelector(selector) : selector;
        if (!el || typeof ClassicEditor === 'undefined') return;
        if (!el.id) {
            el.id = 'me-standalone-editor-' + Date.now() + '-' + Math.floor(Math.random() * 10000);
        }
        if (standaloneEditors[el.id] || el.dataset.ckReady === '1') return;
        el.dataset.ckReady = '1';
        ClassicEditor.create(el, editorConfig()).then(function (editor) {
            standaloneEditors[el.id] = editor;
        }).catch(console.error);
    }

    function initAllSectionEditors() {
        sectionRows().forEach(function (row) {
            var textarea = row.querySelector('[data-section-editor]');
            initSectionEditor(textarea);
        });
    }

    function moveSection(row, direction) {
        var list = document.getElementById('me-sections-list');
        if (!list || !row) return;
        if (direction < 0 && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
        } else if (direction > 0 && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
        }
        reindexSections();
    }

    function bindSectionRow(row) {
        row.addEventListener('dragstart', function (e) {
            if (e.target.closest('input, textarea, select, button, .ck')) {
                e.preventDefault();
                return;
            }
            sectionDragEl = row;
            row.classList.add('dragging');
        });
        row.addEventListener('dragend', function () {
            row.classList.remove('dragging');
            sectionDragEl = null;
            reindexSections();
        });
        row.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (!sectionDragEl || sectionDragEl === row) return;
            var list = document.getElementById('me-sections-list');
            var rect = row.getBoundingClientRect();
            var after = (e.clientY - rect.top) > rect.height / 2;
            list.insertBefore(sectionDragEl, after ? row.nextSibling : row);
        });

        var titleInput = row.querySelector('[data-section-title]');
        if (titleInput) {
            titleInput.addEventListener('input', function () {
                var label = row.querySelector('.me-section-row__label');
                if (label) label.textContent = titleInput.value.trim() || 'New section';
            });
        }

        row.querySelectorAll('[data-section-move]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                moveSection(row, btn.getAttribute('data-section-move') === 'up' ? -1 : 1);
            });
        });

        var removeBtn = row.querySelector('[data-section-remove]');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                destroySectionEditor(row);
                row.remove();
                reindexSections();
            });
        }
    }

    function addSection() {
        var list = document.getElementById('me-sections-list');
        var template = document.getElementById('me-section-template');
        if (!list || !template) return;

        var html = template.innerHTML.replace(/__INDEX__/g, String(sectionRows().length));
        var wrap = document.createElement('div');
        wrap.innerHTML = html.trim();
        var row = wrap.firstElementChild;
        list.appendChild(row);
        bindSectionRow(row);
        reindexSections();
        initSectionEditor(row.querySelector('[data-section-editor]'));
    }

    function syncEditorsToTextareas() {
        [sectionEditors, standaloneEditors].forEach(function (map) {
            Object.keys(map).forEach(function (id) {
                try {
                    if (map[id] && typeof map[id].updateSourceElement === 'function') {
                        map[id].updateSourceElement();
                    }
                } catch (e) {}
            });
        });
    }

    function isBlankSectionRow(row) {
        var idInput = row.querySelector('input[name*="[id]"]');
        if (idInput && idInput.value) return false;

        var title = (row.querySelector('[data-section-title]') || {}).value || '';
        var caption = (row.querySelector('input[name*="[image_caption]"]') || {}).value || '';
        var fileInput = row.querySelector('input[type="file"][name*="[image]"]');
        var hasFile = fileInput && fileInput.files && fileInput.files.length;

        var textarea = row.querySelector('[data-section-editor]');
        var content = '';
        if (textarea && textarea.id && sectionEditors[textarea.id]) {
            content = sectionEditors[textarea.id].getData() || '';
        } else if (textarea) {
            content = textarea.value || '';
        }

        var text = (content + '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
        return !title.trim() && !text && !caption.trim() && !hasFile;
    }

    function prepareSectionsForSubmit() {
        syncEditorsToTextareas();
        sectionRows().forEach(function (row) {
            if (isBlankSectionRow(row)) {
                destroySectionEditor(row);
                row.remove();
            }
        });
        reindexSections();
        syncEditorsToTextareas();
    }

    function bindFormSubmit() {
        var form = document.querySelector('form.form-horizontal');
        if (!form || form.dataset.meSectionsBound === '1') return;
        form.dataset.meSectionsBound = '1';
        form.addEventListener('submit', function () {
            prepareSectionsForSubmit();
        });
    }

    function initSections() {
        var addBtn = document.getElementById('me-add-section');
        if (addBtn) {
            addBtn.addEventListener('click', addSection);
        }
        sectionRows().forEach(bindSectionRow);
        reindexSections();
        initAllSectionEditors();
        bindFormSubmit();
    }

    function init(initialIds) {
        orderedIds = (initialIds || []).map(function (id) { return parseInt(id, 10); }).filter(Boolean);

        document.querySelectorAll('.me-blog-check').forEach(function (checkbox) {
            var id = parseInt(checkbox.value, 10);
            checkbox.checked = orderedIds.indexOf(id) !== -1;
            checkbox.addEventListener('change', onCheckChange);
        });

        renderOrdered();
        initSections();
    }

    return {
        init: init,
        createEditor: createStandaloneEditor
    };
})();
