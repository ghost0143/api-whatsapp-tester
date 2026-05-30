@extends('layouts.app')

@section('content')

{{-- ===== Credentials ===== --}}
<section class="creds-section">
    <div class="creds-header">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Credentials API
    </div>
    <div class="creds-grid">
        <div class="field">
            <label for="g-token">Token merchant</label>
            <input type="password" id="g-token" value="{{ $defaultToken }}" placeholder="Votre merchant token" autocomplete="off">
        </div>
        <div class="field">
            <label for="g-key">Key merchant</label>
            <input type="password" id="g-key" value="{{ $defaultKey }}" placeholder="Votre merchant key" autocomplete="off">
        </div>
    </div>
    <p class="creds-hint">Ces identifiants sont envoyés en header pour chaque requête. Vous pouvez aussi les définir dans le fichier <code>.env</code>.</p>
</section>

{{-- ===== Tabs ===== --}}
<div class="tabs" role="tablist">
    <button class="tab active" data-target="templates" role="tab">
        <span class="method get">GET</span> Templates
    </button>
    <button class="tab" data-target="text" role="tab">
        <span class="method post">POST</span> Message texte
    </button>
    <button class="tab" data-target="otp" role="tab">
        <span class="method post">POST</span> OTP
    </button>
    <button class="tab" data-target="testmsg" role="tab">
        <span class="method post">POST</span> Test message
    </button>
    <button class="tab" data-target="webhook-reg" role="tab">
        <span class="method post">POST</span> Webhook register
    </button>
    <button class="tab" data-target="webhook-chk" role="tab">
        <span class="method post">POST</span> Webhook check
    </button>
    <button class="tab" data-target="upload" role="tab">
        <span class="method post">POST</span> Upload document
    </button>
</div>

{{-- ===== Panel: Templates ===== --}}
<div class="panel active" id="panel-templates">
    <div class="endpoint-bar">
        <span class="method get">GET</span>
        <code>/whatsapp/templates</code>
    </div>
    <p class="panel-desc">Récupère la liste de tous vos templates WhatsApp avec leur statut.</p>
    <button class="btn-send" data-action="templates">
        Envoyer la requête
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-templates" style="display:none"></div>
</div>

{{-- ===== Panel: Text message ===== --}}
<div class="panel" id="panel-text">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/template/text-message</code>
    </div>
    <div class="form-grid-2">
        <div class="field">
            <label>Pays (ISO)</label>
            <input type="text" id="text-country" placeholder="TG, BJ, FR, GB…" maxlength="4">
        </div>
        <div class="field">
            <label>Numéro (sans indicatif)</label>
            <input type="text" id="text-phone" placeholder="90123456">
        </div>
    </div>
    <div class="field">
        <label>Titre <span class="counter" id="text-title-counter">0/160</span></label>
        <input type="text" id="text-title" placeholder="Objet du message" maxlength="160">
    </div>
    <div class="field">
        <label>Contenu <span class="counter" id="text-content-counter">0/5000</span></label>
        <textarea id="text-content" rows="5" placeholder="Corps du message…" maxlength="5000"></textarea>
    </div>
    <button class="btn-send" data-action="text">
        Envoyer le message
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-text" style="display:none"></div>
</div>

{{-- ===== Panel: OTP ===== --}}
<div class="panel" id="panel-otp">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/template/otp-message</code>
    </div>
    <div class="form-grid-2">
        <div class="field">
            <label>Pays (ISO)</label>
            <input type="text" id="otp-country" placeholder="TG, BJ, FR…" maxlength="4">
        </div>
        <div class="field">
            <label>Numéro (sans indicatif)</label>
            <input type="text" id="otp-phone" placeholder="90123456">
        </div>
    </div>
    <div class="field">
        <label>Code OTP</label>
        <input type="text" id="otp-code" placeholder="123456" maxlength="10">
        <span class="hint">Entrez uniquement le code numérique à transmettre.</span>
    </div>
    <button class="btn-send" data-action="otp">
        Envoyer l'OTP
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-otp" style="display:none"></div>
</div>

{{-- ===== Panel: Test message ===== --}}
<div class="panel" id="panel-testmsg">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/template/test-message</code>
    </div>
    <p class="panel-desc">Envoie un message de test avec le template par défaut de KPrimeSMS.</p>
    <div class="form-grid-2">
        <div class="field">
            <label>Pays (ISO)</label>
            <input type="text" id="tm-country" placeholder="TG, BJ, FR…" maxlength="4">
        </div>
        <div class="field">
            <label>Numéro (sans indicatif)</label>
            <input type="text" id="tm-phone" placeholder="90123456">
        </div>
    </div>
    <button class="btn-send" data-action="testmsg">
        Envoyer le test
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-testmsg" style="display:none"></div>
</div>

{{-- ===== Panel: Webhook register ===== --}}
<div class="panel" id="panel-webhook-reg">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/webhook/register</code>
    </div>
    <div class="callout callout-info">
        <strong>Prérequis :</strong> Votre URL webhook doit être accessible en GET et retourner une réponse de succès si les paramètres <code>webhook_secret</code> et <code>webhook_type</code> correspondent.
    </div>
    <div class="field">
        <label>URL du webhook (https requis)</label>
        <input type="url" id="wh-url" placeholder="https://votresite.com/webhook">
    </div>
    <div class="form-grid-2">
        <div class="field">
            <label>Secret</label>
            <input type="text" id="wh-secret" placeholder="Passphrase secrète">
        </div>
        <div class="field">
            <label>Type</label>
            <select id="wh-type">
                <option value="webhook_register">webhook_register</option>
                <option value="wa_phone_register">wa_phone_register</option>
            </select>
        </div>
    </div>
    <button class="btn-send" data-action="webhook-reg">
        Enregistrer le webhook
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-webhook-reg" style="display:none"></div>
</div>

{{-- ===== Panel: Webhook check ===== --}}
<div class="panel" id="panel-webhook-chk">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/webhook/check-endpoint</code>
    </div>
    <p class="panel-desc">Teste votre webhook enregistré. Le serveur KPrimeSMS enverra une requête POST à votre URL.</p>
    <div class="field">
        <label>Webhook ID</label>
        <input type="text" id="whc-id" placeholder="ID retourné lors de l'enregistrement">
        <span class="hint">Copiez le <code>webhook_id</code> retourné par l'étape précédente.</span>
    </div>
    <button class="btn-send" data-action="webhook-chk">
        Tester le webhook
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
    <div class="response-box" id="resp-webhook-chk" style="display:none"></div>
</div>

{{-- ===== Panel: Upload ===== --}}
<div class="panel" id="panel-upload">
    <div class="endpoint-bar">
        <span class="method post">POST</span>
        <code>/whatsapp/upload-document</code>
    </div>
    <p class="panel-desc">Upload un document pour l'envoyer avec un message WhatsApp. Formats : PDF, DOC, DOCX, XLS (max 5 120 Mo).</p>
    <div class="field">
        <label>Fichier à uploader</label>
        <div class="file-drop" id="file-drop-zone">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <span id="file-label">Glissez un fichier ici ou <label for="upload-file" class="file-link">parcourir</label></span>
            <input type="file" id="upload-file" accept=".pdf,.doc,.docx,.xls,.xlsx" style="display:none">
        </div>
        <span class="hint">PDF, DOC, DOCX, XLS, XLSX · Taille max : 5 120 Mo</span>
    </div>
    <button class="btn-send" data-action="upload">
        Uploader le fichier
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
    </button>
    <div class="response-box" id="resp-upload" style="display:none"></div>
</div>

@endsection
