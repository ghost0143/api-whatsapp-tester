(() => {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    /* ---- Tabs ---- */
    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.target;
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('panel-' + target)?.classList.add('active');
        });
    });

    /* ---- Character counters ---- */
    const addCounter = (inputId, counterId) => {
        const el = document.getElementById(inputId);
        const counter = document.getElementById(counterId);
        if (!el || !counter) return;
        const max = el.maxLength;
        el.addEventListener('input', () => {
            counter.textContent = `${el.value.length}/${max}`;
        });
    };
    addCounter('text-title', 'text-title-counter');
    addCounter('text-content', 'text-content-counter');

    /* ---- File drop zone ---- */
    const dropZone = document.getElementById('file-drop-zone');
    const fileInput = document.getElementById('upload-file');
    const fileLabel = document.getElementById('file-label');

    if (dropZone && fileInput) {
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                fileLabel.textContent = file.name;
            }
        });
        fileInput.addEventListener('change', () => {
            if (fileInput.files[0]) fileLabel.textContent = fileInput.files[0].name;
        });
    }

    /* ---- Credentials ---- */
    const getCreds = () => ({
        token: document.getElementById('g-token')?.value.trim() ?? '',
        key:   document.getElementById('g-key')?.value.trim() ?? '',
    });

    /* ---- JSON syntax highlight ---- */
    const highlight = json => {
        return json
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+-]?\d+)?)/g, match => {
                let cls = 'json-num';
                if (/^"/.test(match)) {
                    cls = /:$/.test(match) ? 'json-key' : 'json-str';
                } else if (/true|false/.test(match)) {
                    cls = 'json-bool';
                } else if (/null/.test(match)) {
                    cls = 'json-null';
                }
                return `<span class="${cls}">${match}</span>`;
            });
    };

    /* ---- Response renderer ---- */
    const showResponse = (id, { status, body }) => {
        const box = document.getElementById('resp-' + id);
        if (!box) return;
        const ok = status >= 200 && status < 300;
        const pretty = JSON.stringify(body, null, 2);
        box.style.display = 'block';
        box.innerHTML = `
            <div class="response-header">
                <span>Réponse API</span>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="status-chip ${ok ? 'ok' : 'err'}">HTTP ${status}</span>
                    <button class="response-copy" title="Copier" onclick="navigator.clipboard.writeText(${JSON.stringify(pretty)})">Copier</button>
                </div>
            </div>
            <div class="response-body">${highlight(pretty)}</div>`;
    };

    const showLoading = id => {
        const box = document.getElementById('resp-' + id);
        if (!box) return;
        box.style.display = 'block';
        box.innerHTML = `
            <div class="response-header">
                <span>Requête en cours…</span>
                <span class="status-chip loading">Chargement</span>
            </div>
            <div class="response-body" style="color:#6b7280;font-style:italic;">En attente de la réponse…</div>`;
    };

    const showError = (id, msg) => {
        const box = document.getElementById('resp-' + id);
        if (!box) return;
        box.style.display = 'block';
        box.innerHTML = `
            <div class="response-header">
                <span>Erreur</span>
                <span class="status-chip err">Erreur</span>
            </div>
            <div class="response-body" style="color:#ef4444;">${msg}</div>`;
    };

    /* ---- Generic fetch helper ---- */
    const apiFetch = async (url, options = {}) => {
        const res = await fetch(url, {
            headers: { 'X-CSRF-TOKEN': csrfToken, ...options.headers },
            ...options,
        });
        let body;
        try { body = await res.json(); } catch { body = { raw: await res.text() }; }
        return { status: res.status, body };
    };

    /* ---- Validate credentials ---- */
    const validate = (id) => {
        const { token, key } = getCreds();
        if (!token || !key) {
            showError(id, 'Veuillez renseigner votre token et votre key en haut avant de continuer.');
            return false;
        }
        return { token, key };
    };

    /* ---- Actions ---- */
    const actions = {

        async templates(id) {
            const creds = validate(id); if (!creds) return;
            const params = new URLSearchParams(creds);
            return apiFetch(`/api/templates?${params}`);
        },

        async text(id) {
            const creds = validate(id); if (!creds) return;
            const country = document.getElementById('text-country').value.trim();
            const phone_number = document.getElementById('text-phone').value.trim();
            const title = document.getElementById('text-title').value.trim();
            const content = document.getElementById('text-content').value.trim();
            if (!country || !phone_number || !title || !content) {
                showError(id, 'Tous les champs sont requis.'); return;
            }
            return apiFetch('/api/text-message', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...creds, country, phone_number, title, content }),
            });
        },

        async otp(id) {
            const creds = validate(id); if (!creds) return;
            const country = document.getElementById('otp-country').value.trim();
            const phone_number = document.getElementById('otp-phone').value.trim();
            const content = document.getElementById('otp-code').value.trim();
            if (!country || !phone_number || !content) {
                showError(id, 'Tous les champs sont requis.'); return;
            }
            return apiFetch('/api/otp-message', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...creds, country, phone_number, content }),
            });
        },

        async testmsg(id) {
            const creds = validate(id); if (!creds) return;
            const country = document.getElementById('tm-country').value.trim();
            const phone_number = document.getElementById('tm-phone').value.trim();
            if (!country || !phone_number) {
                showError(id, 'Le pays et le numéro sont requis.'); return;
            }
            return apiFetch('/api/test-message', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...creds, country, phone_number }),
            });
        },

        async 'webhook-reg'(id) {
            const creds = validate(id); if (!creds) return;
            const webhook_url    = document.getElementById('wh-url').value.trim();
            const webhook_secret = document.getElementById('wh-secret').value.trim();
            const webhook_type   = document.getElementById('wh-type').value;
            if (!webhook_url || !webhook_secret) {
                showError(id, "L'URL et le secret sont requis."); return;
            }
            return apiFetch('/api/register-webhook', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...creds, webhook_url, webhook_secret, webhook_type }),
            });
        },

        async 'webhook-chk'(id) {
            const creds = validate(id); if (!creds) return;
            const webhook_id = document.getElementById('whc-id').value.trim();
            if (!webhook_id) { showError(id, 'Le Webhook ID est requis.'); return; }
            return apiFetch('/api/check-webhook', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ...creds, webhook_id }),
            });
        },

        async upload(id) {
            const creds = validate(id); if (!creds) return;
            const file = document.getElementById('upload-file').files[0];
            if (!file) { showError(id, 'Veuillez sélectionner un fichier.'); return; }
            const fd = new FormData();
            fd.append('token', creds.token);
            fd.append('key', creds.key);
            fd.append('attachment_file', file);
            return apiFetch('/api/upload-document', { method: 'POST', body: fd });
        },
    };

    /* ---- Button handlers ---- */
    document.querySelectorAll('.btn-send').forEach(btn => {
        btn.addEventListener('click', async () => {
            const action = btn.dataset.action;
            const handler = actions[action];
            if (!handler) return;

            btn.disabled = true;
            const origContent = btn.innerHTML;
            btn.innerHTML = `<span class="spinner"></span> Envoi…`;
            showLoading(action);

            try {
                const result = await handler(action);
                if (result) showResponse(action, result);
            } catch (err) {
                showError(action, `Erreur réseau : ${err.message}`);
            } finally {
                btn.disabled = false;
                btn.innerHTML = origContent;
            }
        });
    });

})();
