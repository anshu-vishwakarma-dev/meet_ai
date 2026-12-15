<div class="mb-4">
    <h2 style="font-size:22px;">Global Settings</h2>
    <p class="mb-0" style="color:var(--mm-text-secondary);font-size:13.5px;">Configure LiveKit cluster endpoints, Gemini AI model defaults, and security rules</p>
</div>
<div class="mm-card p-4" style="max-width:680px;">
    <form onsubmit="event.preventDefault(); MeetMind.toast('Global platform settings saved!','success')" class="d-grid gap-3">
        <div><label class="mm-label">LiveKit Server URL</label><input type="text" class="mm-input" value="wss://media.meetmind.ai"></div>
        <div><label class="mm-label">Default Gemini Summary Model</label><select class="mm-select"><option selected>gemini-2.5-flash</option><option>gemini-2.5-pro</option></select></div>
        <div><label class="mm-label">Max Recording Retention (Days)</label><input type="number" class="mm-input" value="90"></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Enforce strong passwords & brute-force lockout across all tenants</label></div>
        <div><button type="submit" class="btn-mm-primary">Save Global Settings</button></div>
    </form>
</div>
