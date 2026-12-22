@extends('layouts.app')
@section('title', 'Google Sheets & Facebook Ads Integration')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Google Sheets &amp; Facebook Ads Sync</h4>
        <span class="text-muted small">Automatically import Facebook Ad leads from Google Sheets into your CRM</span>
    </div>
    @if($settings['last_sync_at'])
        <span class="crm-pill bg-success bg-opacity-10 text-success">
            <i class="bi bi-check-circle-fill"></i> Last sync: {{ \Carbon\Carbon::parse($settings['last_sync_at'])->diffForHumans() }}
        </span>
    @endif
</div>

@if($settings['last_sync_summary'])
    <div class="crm-card p-3 mb-4 d-flex align-items-center gap-2 small">
        <i class="bi bi-info-circle-fill text-primary fs-5"></i>
        <div>
            <span class="fw-semibold">Last Sync Result:</span>
            <span class="text-muted">{{ $settings['last_sync_summary'] }}</span>
        </div>
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="crm-card mb-3">
            <div class="crm-card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-lightning-charge-fill text-primary me-2"></i>Method 1: Real-Time Webhook (Recommended)</span>
                <span class="crm-pill bg-primary bg-opacity-10 text-primary">Instant</span>
            </div>
            <div class="card-body p-4">
                <p class="small text-muted mb-3">
                    Paste the Google Apps Script below into your Google Sheet (<strong>Extensions → Apps Script</strong>). Every new Facebook Ad lead row added to your sheet will appear in your CRM automatically with follow-up task &amp; notification triggered.
                </p>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Webhook URL</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-light" id="webhookUrl" value="{{ $webhookUrl }}" readonly>
                        <button class="btn btn-outline-primary" type="button" onclick="copyText('webhookUrl', this)">Copy</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Secret Token (X-CRM-Token header)</label>
                    <div class="input-group">
                        <input type="text" class="form-control bg-light" id="webhookToken" value="{{ $settings['token'] }}" readonly>
                        <button class="btn btn-outline-primary" type="button" onclick="copyText('webhookToken', this)">Copy</button>
                    </div>
                    <form method="POST" action="{{ route('integrations.regenerate-token') }}" class="mt-2">
                        @csrf
                        <button class="btn btn-sm btn-light border text-danger" onclick="return confirm('Regenerating the token will invalidate the old one. Continue?')">
                            <i class="bi bi-arrow-clockwise me-1"></i> Regenerate Token
                        </button>
                    </form>
                </div>

                <div class="mb-0">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold mb-0">Google Apps Script (Copy &amp; Paste)</label>
                        <button class="btn btn-sm btn-light border" type="button" onclick="copyText('appsScriptCode', this)">Copy Script</button>
                    </div>
                    <textarea id="appsScriptCode" class="form-control font-monospace small bg-light" rows="12" readonly>function sendNewLeadToCRM(e) {
  var sheet = (e && e.range) ? e.range.getSheet() : SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  var row = (e && e.range) ? e.range.getRow() : sheet.getLastRow();
  if (row <= 1) return;

  var headers = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
  var values = sheet.getRange(row, 1, 1, sheet.getLastColumn()).getValues()[0];
  var payload = {};
  for (var i = 0; i < headers.length; i++) {
    payload[headers[i]] = values[i];
  }

  UrlFetchApp.fetch('{{ $webhookUrl }}', {
    method: 'post',
    contentType: 'application/json',
    headers: { 'X-CRM-Token': '{{ $settings['token'] }}' },
    payload: JSON.stringify(payload),
    muteHttpExceptions: true
  });
}</textarea>
                    <div class="form-text small mt-2">
                        After pasting the script, click <strong>Triggers (clock icon) → Add Trigger</strong>, choose <code>sendNewLeadToCRM</code>, event source <strong>From spreadsheet</strong>, event type <strong>On change</strong> (or <strong>On form submit</strong>).
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="crm-card mb-3">
            <div class="crm-card-header"><i class="bi bi-sliders text-primary me-2"></i>Import &amp; Sync Settings</div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('integrations.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Default Lead Source</label>
                        <select name="sheet_default_source" class="form-select">
                            @foreach($sources as $src)
                                <option value="{{ $src->name }}" {{ $settings['default_source'] === $src->name ? 'selected' : '' }}>{{ $src->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Auto-Assign Leads To</label>
                        <select name="sheet_default_assignee" class="form-select">
                            <option value="round_robin" {{ $settings['default_assignee'] === 'round_robin' ? 'selected' : '' }}>Round-Robin (Equal split among reps)</option>
                            @foreach($reps as $rep)
                                <option value="{{ $rep->id }}" {{ (string) $settings['default_assignee'] === (string) $rep->id ? 'selected' : '' }}>{{ $rep->name }} ({{ ucfirst($rep->role) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="sheet_skip_duplicates" value="1" id="skipDup" {{ $settings['skip_duplicates'] === '1' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="skipDup">Skip duplicate phone numbers</label>
                    </div>

                    <hr class="my-3">

                    <h6 class="fw-bold mb-2">Method 2: Published CSV Auto-Sync</h6>
                    <p class="small text-muted mb-2">
                        In Google Sheets: <strong>File → Share → Publish to web → CSV</strong>, then paste the link below.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Google Sheet CSV URL</label>
                        <input type="url" name="sheet_csv_url" class="form-control" placeholder="https://docs.google.com/spreadsheets/d/.../pub?output=csv" value="{{ $settings['csv_url'] }}">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="sheet_csv_auto_sync" value="1" id="autoSync" {{ $settings['csv_auto_sync'] === '1' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="autoSync">Auto-sync every 5 minutes (via Scheduler)</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Settings</button>
                </form>

                <form method="POST" action="{{ route('integrations.sync-now') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-success w-100">
                        <i class="bi bi-arrow-repeat me-1"></i> Sync CSV Now
                    </button>
                </form>
            </div>
        </div>

        <div class="crm-card p-3 small text-muted">
            <div class="fw-bold text-dark mb-1">Supported Sheet Column Names</div>
            <div>Automatically detects headers like: <code>Name</code> / <code>Full Name</code>, <code>Phone</code> / <code>Phone Number</code> / <code>Number</code>, <code>Email</code>, <code>City</code>, <code>Company</code>, <code>Service</code> / <code>Campaign</code>, <code>Budget</code>, <code>Source</code>, <code>Notes</code>.</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyText(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    navigator.clipboard.writeText(el.value).then(() => {
        const old = btn.textContent;
        btn.textContent = 'Copied!';
        setTimeout(() => { btn.textContent = old; }, 1500);
    });
}
</script>
@endpush
