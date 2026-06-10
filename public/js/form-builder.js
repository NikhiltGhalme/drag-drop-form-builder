/**
 * Form Builder — drag-and-drop UI logic.
 *
 * State is the single source of truth (`state.fields`); the DOM is always a
 * projection of it. Field markup is never hand-built as HTML strings — every
 * card/preview is cloned from a Blade <template>, and field metadata/caps come
 * from window.FB_CONFIG (config/form_builder.php).
 */
(function () {
    'use strict';

    const CONFIG = window.FB_CONFIG || { fields: {} };
    const FIELDS = CONFIG.fields;
    const STORAGE_KEY = 'fb_state_v1';

    // Structural fields whose card header label is redundant (body shows them).
    const NO_HEADER = new Set(['title', 'description', 'newline', 'pagebreak']);

    // ── helpers ──────────────────────────────────────────────────────────
    const el = (sel, root = document) => root.querySelector(sel);
    const els = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const byId = (id) => state.fields.find((f) => f.id === id);
    const cardEl = (id) => el('.fb-card[data-id="' + id + '"]');
    const caps = (type) => (FIELDS[type] ? FIELDS[type].caps : []);
    const hasCap = (type, c) => caps(type).indexOf(c) !== -1;
    const tpl = (id) => document.getElementById(id).content.firstElementChild.cloneNode(true);

    let _seq = 0;
    const uid = () => 'fld_' + Date.now().toString(36) + '_' + _seq++;

    function applyClasses(node, str) {
        (str || '').split(/\s+/).forEach((c) => {
            if (/^[-_a-zA-Z][\w-]*$/.test(c)) node.classList.add(c);
        });
    }

    // ── state ────────────────────────────────────────────────────────────
    let state = { title: 'Untitled Form', fields: [] };
    let selectedId = null;
    let sortable = null;

    function makeField(type) {
        const meta = FIELDS[type];
        return {
            id: uid(),
            type: type,
            label: meta.label,
            placeholder: '',
            cssClass: '',
            required: false,
            options: hasCap(type, 'options') ? ['Option 1', 'Option 2', 'Option 3'] : [],
            min: '',
            max: '',
            defaultValue: '',
        };
    }

    // ── preview widgets (cloned from Blade templates) ─────────────────────
    function buildPreview(field) {
        const t = field.type;

        if (['text', 'number', 'email', 'phone', 'date', 'file'].includes(t)) {
            const node = tpl('fb-prev-input');
            node.type = { text: 'text', number: 'number', email: 'email', phone: 'tel', date: 'date', file: 'file' }[t];
            if (['text', 'number', 'email', 'phone'].includes(t)) node.placeholder = field.placeholder || field.label;
            if (['text', 'number', 'email'].includes(t) && field.defaultValue) node.value = field.defaultValue;
            return node;
        }

        if (t === 'textarea') {
            const node = tpl('fb-prev-textarea');
            node.placeholder = field.placeholder || field.label;
            return node;
        }

        if (t === 'dropdown' || t === 'state' || t === 'city') {
            const node = tpl('fb-prev-select');
            let opts;
            if (t === 'dropdown') opts = field.options.length ? field.options : ['Option 1'];
            else if (t === 'state') opts = ['Select state', 'Maharashtra', 'Gujarat', 'Karnataka'];
            else opts = ['Select city', 'Mumbai', 'Pune', 'Ahmedabad'];
            opts.forEach((o) => {
                const op = tpl('fb-prev-option');
                op.textContent = o;
                node.appendChild(op);
            });
            return node;
        }

        if (t === 'radio' || t === 'checkbox') {
            const wrap = tpl('fb-prev-choice');
            const opts = field.options.length ? field.options : ['Option 1'];
            opts.forEach((o) => {
                const row = tpl('fb-prev-choice-row');
                row.querySelector('.fb-choice-control').type = t === 'radio' ? 'radio' : 'checkbox';
                row.querySelector('.fb-choice-label').textContent = o;
                wrap.appendChild(row);
            });
            return wrap;
        }

        if (t === 'statecity') return tpl('fb-prev-statecity');
        if (t === 'title') { const n = tpl('fb-prev-heading'); n.textContent = field.label || 'Title'; return n; }
        if (t === 'description') { const n = tpl('fb-prev-paragraph'); n.textContent = field.label || 'Description text'; return n; }
        if (t === 'newline') return tpl('fb-prev-spacer');
        if (t === 'pagebreak') return tpl('fb-prev-divider');
        if (t === 'hidden') {
            const n = tpl('fb-prev-hidden');
            if (field.defaultValue) n.querySelector('.fb-bind-hidden').textContent = ' = ' + field.defaultValue;
            return n;
        }
        return tpl('fb-prev-input');
    }

    function buildCard(field) {
        const card = tpl('fb-tpl-card');
        card.dataset.id = field.id;

        const labelEl = card.querySelector('.fb-card-label');
        const reqEl = card.querySelector('.fb-card-required');

        if (NO_HEADER.has(field.type)) {
            labelEl.parentElement.classList.add('hidden');
        } else {
            labelEl.textContent = field.label || FIELDS[field.type].label;
            reqEl.classList.toggle('hidden', !field.required);
        }

        const preview = buildPreview(field);
        applyClasses(preview, field.cssClass);
        card.querySelector('.fb-card-body').appendChild(preview);
        return card;
    }

    // ── rendering ────────────────────────────────────────────────────────
    function renderAll() {
        const canvas = el('#fbCanvas');
        els('.fb-card', canvas).forEach((n) => n.remove());

        if (!state.fields.length) {
            el('#fbEmpty').classList.remove('hidden');
        } else {
            el('#fbEmpty').classList.add('hidden');
            state.fields.forEach((f) => canvas.appendChild(buildCard(f)));
        }
        initSortable();
        highlightSelected();
    }

    function refreshCard(field) {
        const existing = cardEl(field.id);
        if (existing) existing.replaceWith(buildCard(field));
        highlightSelected();
    }

    function highlightSelected() {
        els('.fb-card').forEach((c) => {
            c.classList.toggle('ring-2', c.dataset.id === selectedId);
            c.classList.toggle('ring-indigo-400', c.dataset.id === selectedId);
            c.classList.toggle('border-indigo-400', c.dataset.id === selectedId);
        });
    }

    function initSortable() {
        if (sortable) sortable.destroy();
        sortable = Sortable.create(el('#fbCanvas'), {
            handle: '.fb-handle',
            draggable: '.fb-card',
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            onEnd: function () {
                const ids = els('.fb-card', el('#fbCanvas')).map((n) => n.dataset.id);
                state.fields.sort((a, b) => ids.indexOf(a.id) - ids.indexOf(b.id));
                commit();
            },
        });
    }

    // ── field operations ─────────────────────────────────────────────────
    function addField(type) {
        if (!FIELDS[type]) return;
        const f = makeField(type);
        state.fields.push(f);
        renderAll();
        commit();
        selectField(f.id);
    }

    function duplicateField(id) {
        const i = state.fields.findIndex((f) => f.id === id);
        if (i === -1) return;
        const copy = JSON.parse(JSON.stringify(state.fields[i]));
        copy.id = uid();
        state.fields.splice(i + 1, 0, copy);
        renderAll();
        commit();
        selectField(copy.id);
    }

    function deleteField(id) {
        state.fields = state.fields.filter((f) => f.id !== id);
        if (selectedId === id) { selectedId = null; showNoSelection(); }
        renderAll();
        commit();
    }

    // ── field options panel ──────────────────────────────────────────────
    function showNoSelection() {
        el('#fbNoSelection').classList.remove('fb-hidden');
        el('#fbOptionsForm').classList.add('fb-hidden');
    }

    function selectField(id) {
        const f = byId(id);
        if (!f) return;
        selectedId = id;
        setSubtab('options');

        el('#fbNoSelection').classList.add('fb-hidden');
        el('#fbOptionsForm').classList.remove('fb-hidden');
        el('#fbOptionType').textContent = FIELDS[f.type].label;

        els('[data-cap]').forEach((node) => node.classList.toggle('fb-hidden', !hasCap(f.type, node.dataset.cap)));

        el('#fbLabel').value = f.label || '';
        el('#fbPlaceholder').value = f.placeholder || '';
        el('#fbDefault').value = f.defaultValue || '';
        el('#fbMin').value = f.min !== '' ? f.min : '';
        el('#fbMax').value = f.max !== '' ? f.max : '';
        el('#fbCssClass').value = f.cssClass || '';
        el('#fbRequired').checked = !!f.required;
        if (hasCap(f.type, 'options')) renderOptionRows(f);

        highlightSelected();
    }

    function renderOptionRows(field) {
        const list = el('#fbOptionsList');
        list.innerHTML = '';
        field.options.forEach((opt, i) => {
            const row = document.getElementById('fb-tpl-option-row').content.firstElementChild.cloneNode(true);
            const input = row.querySelector('.fb-option-input');
            input.value = opt;
            input.addEventListener('input', () => { field.options[i] = input.value; refreshCard(field); commitDebounced(); });
            row.querySelector('.fb-option-remove').addEventListener('click', () => {
                field.options.splice(i, 1);
                renderOptionRows(field);
                refreshCard(field);
                commit();
            });
            list.appendChild(row);
        });
    }

    // ── serialization ────────────────────────────────────────────────────
    function serialize() {
        return {
            title: state.title,
            submissionUrl: el('#formBuilder').dataset.submissionUrl || null,
            fields: state.fields.map((f) => {
                const c = caps(f.type);
                const out = { id: f.id, type: f.type, label: f.label, required: !!f.required };
                if (f.cssClass) out.cssClass = f.cssClass;
                if (c.includes('placeholder') && f.placeholder) out.placeholder = f.placeholder;
                if (c.includes('minmax')) {
                    if (f.min !== '' && f.min != null) out.minLength = Number(f.min);
                    if (f.max !== '' && f.max != null) out.maxLength = Number(f.max);
                }
                if (c.includes('default') && f.defaultValue) out.defaultValue = f.defaultValue;
                if (c.includes('options')) out.options = f.options.slice();
                return out;
            }),
        };
    }

    // ── live preview mode (bonus) ────────────────────────────────────────
    function buildLiveField(f) {
        if (f.type === 'newline') return tpl('fb-prev-spacer');
        if (f.type === 'pagebreak') return tpl('fb-prev-divider');
        if (f.type === 'title') { const n = tpl('fb-prev-heading'); n.textContent = f.label; return n; }
        if (f.type === 'description') { const n = tpl('fb-prev-paragraph'); n.textContent = f.label; return n; }

        const wrap = document.createElement('div');
        wrap.className = 'space-y-1';

        if (f.type !== 'hidden') {
            const lab = document.createElement('label');
            lab.className = 'block text-sm font-medium text-slate-700';
            lab.textContent = f.label + (f.required ? ' *' : '');
            wrap.appendChild(lab);
        }

        const ctrl = buildPreview(f);
        const enableOne = (n) => {
            n.disabled = false;
            n.classList.remove('bg-slate-50', 'text-slate-500');
            n.classList.add('bg-white', 'text-slate-800');
        };
        if (ctrl.matches && ctrl.matches('input,select,textarea')) {
            enableOne(ctrl);
            if (f.required) ctrl.required = true;
            if (hasCap(f.type, 'minmax')) {
                if (f.min !== '' && f.min != null) ctrl.minLength = Number(f.min);
                if (f.max !== '' && f.max != null) ctrl.maxLength = Number(f.max);
            }
        }
        els('input,select,textarea', ctrl).forEach(enableOne);
        applyClasses(ctrl, f.cssClass);
        wrap.appendChild(ctrl);
        return wrap;
    }

    function openPreview() {
        const body = el('#fbPreviewBody');
        body.innerHTML = '';
        if (!state.fields.length) {
            body.innerHTML = '<p class="text-sm text-slate-400">No fields yet — add some to preview.</p>';
        } else {
            state.fields.forEach((f) => body.appendChild(buildLiveField(f)));
            const submit = document.createElement('button');
            submit.type = 'submit';
            submit.className = 'mt-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700';
            submit.textContent = 'Submit';
            body.appendChild(submit);
        }
        openModal('#fbPreviewModal');
    }

    // ── history (undo / redo, bonus) ─────────────────────────────────────
    let history = [];
    let hi = -1;
    let debounceTimer = null;

    const snapshot = () => JSON.stringify({ title: state.title, fields: state.fields });

    function pushHistory() {
        const snap = snapshot();
        if (history[hi] === snap) return;
        history = history.slice(0, hi + 1);
        history.push(snap);
        hi = history.length - 1;
        updateHistoryButtons();
    }

    function commit() { pushHistory(); persist(); }
    function commitDebounced() { clearTimeout(debounceTimer); debounceTimer = setTimeout(commit, 400); }

    function restore(snap) {
        const data = JSON.parse(snap);
        state.title = data.title;
        state.fields = data.fields;
        el('#fbTitle').value = state.title;
        el('#fbTitleCount').textContent = state.title.length;
        if (selectedId && !byId(selectedId)) { selectedId = null; setSubtab('add'); showNoSelection(); }
        renderAll();
        persist();
        if (selectedId) selectField(selectedId);
        updateHistoryButtons();
    }

    function undo() { if (hi > 0) { hi--; restore(history[hi]); } }
    function redo() { if (hi < history.length - 1) { hi++; restore(history[hi]); } }

    function updateHistoryButtons() {
        el('#fbUndo').disabled = hi <= 0;
        el('#fbRedo').disabled = hi >= history.length - 1;
    }

    // ── persistence (bonus) ──────────────────────────────────────────────
    function persist() {
        try { localStorage.setItem(STORAGE_KEY, snapshot()); } catch (e) { /* ignore quota */ }
    }
    function load() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const data = JSON.parse(raw);
                if (data && Array.isArray(data.fields)) { state.title = data.title || 'Untitled Form'; state.fields = data.fields; }
            }
        } catch (e) { /* ignore */ }
    }

    // ── tabs / subtabs / modals ──────────────────────────────────────────
    function setTab(name) {
        els('.fb-tab').forEach((b) => {
            const active = b.dataset.tab === name;
            b.classList.toggle('border-indigo-500', active);
            b.classList.toggle('text-indigo-600', active);
            b.classList.toggle('border-transparent', !active);
            b.classList.toggle('text-slate-400', !active);
        });
        els('[data-panel]').forEach((p) => p.classList.toggle('fb-hidden', p.dataset.panel !== name));
    }

    function setSubtab(name) {
        els('.fb-subtab').forEach((b) => {
            const active = b.dataset.subtab === name;
            b.classList.toggle('bg-indigo-50', active);
            b.classList.toggle('text-indigo-600', active);
            b.classList.toggle('text-slate-500', !active);
        });
        els('[data-subpanel]').forEach((p) => p.classList.toggle('fb-hidden', p.dataset.subpanel !== name));
    }

    const openModal = (sel) => el(sel).classList.remove('fb-hidden');
    const closeModal = (sel) => el(sel).classList.add('fb-hidden');

    // ── wiring ───────────────────────────────────────────────────────────
    function init() {
        load();

        // Title + counter
        const title = el('#fbTitle');
        title.value = state.title;
        el('#fbTitleCount').textContent = state.title.length;
        title.addEventListener('input', () => {
            state.title = title.value;
            el('#fbTitleCount').textContent = title.value.length;
            commitDebounced();
        });

        // Palette: native HTML5 drag → canvas drop
        let dragType = null;
        els('.fb-tile').forEach((tile) => {
            tile.setAttribute('draggable', 'true');
            tile.addEventListener('dragstart', (e) => {
                dragType = tile.dataset.type;
                e.dataTransfer.setData('text/plain', dragType);
                e.dataTransfer.effectAllowed = 'copy';
            });
            tile.addEventListener('dragend', () => { dragType = null; });
            // Click-to-add fallback (accessibility / no-drag environments)
            tile.addEventListener('dblclick', () => addField(tile.dataset.type));
        });

        const canvas = el('#fbCanvas');
        canvas.addEventListener('dragover', (e) => {
            if (!dragType) return;
            e.preventDefault();
            e.dataTransfer.dropEffect = 'copy';
            canvas.classList.add('fb-dragover');
        });
        canvas.addEventListener('dragleave', (e) => {
            if (!canvas.contains(e.relatedTarget)) canvas.classList.remove('fb-dragover');
        });
        canvas.addEventListener('drop', (e) => {
            e.preventDefault();
            canvas.classList.remove('fb-dragover');
            const type = dragType || e.dataTransfer.getData('text/plain');
            if (type) addField(type);
            dragType = null;
        });

        // Canvas card actions (event delegation)
        canvas.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-action]');
            if (!btn) return;
            const card = e.target.closest('.fb-card');
            if (!card) return;
            const id = card.dataset.id;
            const action = btn.dataset.action;
            const confirm = card.querySelector('.fb-confirm');

            if (action === 'edit') selectField(id);
            else if (action === 'duplicate') duplicateField(id);
            else if (action === 'delete') { confirm.classList.remove('hidden'); confirm.classList.add('flex'); }
            else if (action === 'cancel-delete') { confirm.classList.add('hidden'); confirm.classList.remove('flex'); }
            else if (action === 'confirm-delete') deleteField(id);
        });

        // Field option bindings
        els('[data-bind]').forEach((input) => {
            const evt = input.type === 'checkbox' ? 'change' : 'input';
            input.addEventListener(evt, () => {
                const f = byId(selectedId);
                if (!f) return;
                f[input.dataset.bind] = input.type === 'checkbox' ? input.checked : input.value;
                refreshCard(f);
                commitDebounced();
            });
        });
        el('#fbAddOption').addEventListener('click', () => {
            const f = byId(selectedId);
            if (!f) return;
            f.options.push('New option');
            renderOptionRows(f);
            refreshCard(f);
            commit();
        });
        el('#fbRemove').addEventListener('click', () => { if (selectedId) deleteField(selectedId); });

        // Tabs / subtabs
        els('.fb-tab').forEach((b) => b.addEventListener('click', () => setTab(b.dataset.tab)));
        els('.fb-subtab').forEach((b) => b.addEventListener('click', () => setSubtab(b.dataset.subtab)));

        // Toolbar
        el('#fbUndo').addEventListener('click', undo);
        el('#fbRedo').addEventListener('click', redo);
        el('#fbPreview').addEventListener('click', openPreview);

        // Footer
        el('#fbCancel').addEventListener('click', () => {
            if (!state.fields.length || window.confirm('Clear the entire form? This cannot be undone.')) {
                state.fields = [];
                state.title = 'Untitled Form';
                selectedId = null;
                title.value = state.title;
                el('#fbTitleCount').textContent = state.title.length;
                setSubtab('add');
                showNoSelection();
                renderAll();
                commit();
            }
        });
        el('#fbNext').addEventListener('click', () => {
            const schema = serialize();
            console.log('Form JSON schema:', schema);
            el('#fbJsonOutput').textContent = JSON.stringify(schema, null, 2);
            openModal('#fbJsonModal');
        });
        el('#fbCopyJson').addEventListener('click', () => {
            navigator.clipboard && navigator.clipboard.writeText(el('#fbJsonOutput').textContent);
        });

        // Modal close (buttons + backdrop)
        els('[data-close]').forEach((b) => b.addEventListener('click', () => closeModal('#fb' + (b.dataset.close === 'json' ? 'Json' : 'Preview') + 'Modal')));
        ['#fbJsonModal', '#fbPreviewModal'].forEach((sel) => {
            el(sel).addEventListener('click', (e) => { if (e.target === el(sel)) closeModal(sel); });
        });

        // Keyboard: undo / redo
        document.addEventListener('keydown', (e) => {
            if (!(e.ctrlKey || e.metaKey)) return;
            const k = e.key.toLowerCase();
            if (k === 'z' && !e.shiftKey) { e.preventDefault(); undo(); }
            else if (k === 'y' || (k === 'z' && e.shiftKey)) { e.preventDefault(); redo(); }
        });

        renderAll();
        pushHistory(); // seed history baseline
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
