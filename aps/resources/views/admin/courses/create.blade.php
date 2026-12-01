{{-- resources/views/admin/courses/create.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>EmoIntel — Add Course</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
{{-- SweetAlert2 --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<style>
:root {
  --ink: #0d0f14; --ink-2: #3a3d47; --ink-3: #7a7e8c; --ink-4: #b0b4c2;
  --surface: #f7f6f3; --surface-2: #eeecea; --surface-3: #e4e1dd; --white: #ffffff;
  --accent: #2a5cff; --accent-soft: #e8eeff; --accent-2: #ff5c35;
  --success: #1aab6d; --success-soft: #e3f7ef;
  --warn: #f59e0b; --warn-soft: #fef3c7;
  --danger: #ef4444; --danger-soft: #fef2f2;
  --radius: 12px; --radius-sm: 8px;
  --shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
  --sidebar-width: 260px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: var(--surface); color: var(--ink); min-height: 100vh; }

/* ── Shell ── */
.shell { display: grid; grid-template-columns: var(--sidebar-width) 1fr; min-height: 100vh; }

/* ── Sidebar overlay (mobile) ── */
.sidebar-overlay {
  display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45);
  z-index: 199; opacity: 0; transition: opacity .25s;
}
.sidebar-overlay.show { display: block; opacity: 1; }

/* ── Sidebar ── */
.sidebar {
  background: var(--ink); color: var(--white);
  position: sticky; top: 0; height: 100vh;
  display: flex; flex-direction: column; overflow: hidden;
  transition: transform .28s cubic-bezier(.4,0,.2,1);
  z-index: 200;
}
.sidebar-brand { padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,.08); }
.brand-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
.brand-icon { width: 32px; height: 32px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
.brand-name { font-family: 'Instrument Serif', serif; font-size: 20px; letter-spacing: -.02em; }
.brand-sub { font-size: 11px; color: rgba(255,255,255,.4); letter-spacing: .06em; text-transform: uppercase; }
.sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
.nav-label { font-size: 10px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.3); padding: 0 12px; margin: 16px 0 6px; }
.nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: var(--radius-sm); font-size: 13.5px; color: rgba(255,255,255,.55); cursor: pointer; transition: all .2s; margin-bottom: 2px; text-decoration: none; }
.nav-item:hover { background: rgba(255,255,255,.07); color: var(--white); }
.nav-item.active { background: rgba(42,92,255,.25); color: #7fa3ff; }
.nav-item .ico { width: 18px; text-align: center; font-size: 14px; flex-shrink: 0; }
.nav-item .step-num { width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; background: rgba(255,255,255,.1); margin-left: auto; color: rgba(255,255,255,.4); flex-shrink: 0; }
.nav-item.active .step-num { background: var(--accent); color: #fff; }
.nav-item.has-error .step-num { background: var(--danger); color: #fff; }

/* ── Collapsible nav group ── */
.nav-group { margin-bottom: 2px; }
.nav-group-toggle {
  display: flex; align-items: center; gap: 10px; padding: 9px 12px;
  border-radius: var(--radius-sm); font-size: 13.5px; color: rgba(255,255,255,.55);
  cursor: pointer; transition: all .2s; user-select: none; width: 100%;
  background: none; border: none; font-family: 'DM Sans', sans-serif; text-align: left;
}
.nav-group-toggle:hover { background: rgba(255,255,255,.07); color: var(--white); }
.nav-group-toggle.open { background: rgba(255,255,255,.05); color: var(--white); }
.nav-group-toggle .ico { width: 18px; text-align: center; font-size: 14px; flex-shrink: 0; }
.nav-group-toggle .nav-label-text { flex: 1; }
.nav-chevron { font-size: 10px; transition: transform .2s; opacity: .5; }
.nav-group-toggle.open .nav-chevron { transform: rotate(90deg); opacity: 1; }
.nav-sub { overflow: hidden; max-height: 0; transition: max-height .25s ease; }
.nav-sub.open { max-height: 200px; }
.nav-sub-item {
  display: flex; align-items: center; gap: 8px;
  padding: 7px 12px 7px 40px; border-radius: var(--radius-sm);
  font-size: 12.5px; color: rgba(255,255,255,.45); cursor: pointer;
  transition: all .2s; text-decoration: none; margin-bottom: 1px;
}
.nav-sub-item:hover { background: rgba(255,255,255,.06); color: var(--white); }
.nav-sub-item.active { background: rgba(42,92,255,.2); color: #7fa3ff; }
.nav-sub-item::before { content: '–'; opacity: .35; font-size: 11px; flex-shrink: 0; }

.sidebar-bottom { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,.08); }
.status-pill { display: flex; align-items: center; gap: 8px; padding: 10px 12px; background: rgba(255,255,255,.05); border-radius: var(--radius-sm); font-size: 12px; color: rgba(255,255,255,.5); }
.pulse-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--warn); animation: pulse 2s infinite; flex-shrink: 0; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

/* ── Topbar ── */
.main { display: flex; flex-direction: column; min-height: 100vh; overflow: hidden; }
.topbar { background: var(--white); border-bottom: 1px solid var(--surface-3); padding: 0 32px; height: 60px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 10; gap: 12px; }
.topbar-left { display: flex; align-items: center; gap: 12px; }
.hamburger { display: none; background: none; border: 1px solid var(--surface-3); border-radius: var(--radius-sm); padding: 6px 9px; cursor: pointer; font-size: 16px; line-height: 1; color: var(--ink); }
.breadcrumb { font-size: 13px; color: var(--ink-3); }
.breadcrumb span { color: var(--ink); font-weight: 500; }
.topbar-actions { display: flex; gap: 8px; align-items: center; flex-shrink: 0; }

/* ── Buttons ── */
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 500; cursor: pointer; border: none; font-family: 'DM Sans', sans-serif; transition: all .2s; white-space: nowrap; }
.btn-outline { background: transparent; color: var(--ink); border: 1px solid var(--surface-3); }
.btn-outline:hover { border-color: var(--ink-4); background: var(--surface); }
.btn-primary { background: var(--accent); color: #fff; }
.btn-primary:hover { background: #1a4cef; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(42,92,255,.35); }
.btn:disabled { opacity: .55; cursor: not-allowed; transform: none !important; box-shadow: none !important; }

/* ── Content ── */
.content { flex: 1; padding: 32px; }
.form-header { margin-bottom: 28px; }
.form-title { font-family: 'Instrument Serif', serif; font-size: 28px; letter-spacing: -.02em; margin-bottom: 6px; }
.form-desc { font-size: 14px; color: var(--ink-3); }

/* ── Error banner ── */
.error-banner {
  display: flex; gap: 16px; align-items: flex-start;
  background: var(--danger-soft); border: 1.5px solid rgba(239,68,68,.3);
  border-left: 4px solid var(--danger); border-radius: var(--radius);
  padding: 18px 20px; margin-bottom: 28px; animation: slideDown .3s ease;
}
@keyframes slideDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
.error-banner-icon { flex-shrink:0; width:36px; height:36px; background:rgba(239,68,68,.12); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px; }
.error-banner-body { flex: 1; }
.error-banner-title { font-size:14px; font-weight:600; color:#b91c1c; margin-bottom:10px; display:flex; align-items:center; gap:8px; }
.error-count-badge { display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; background:var(--danger); color:#fff; border-radius:50%; font-size:11px; font-weight:700; flex-shrink:0; }
.error-banner-list { list-style:none; display:flex; flex-direction:column; gap:5px; }
.error-banner-list li { font-size:12.5px; color:#b91c1c; display:flex; align-items:flex-start; gap:8px; padding:5px 10px; background:rgba(239,68,68,.06); border-radius:6px; line-height:1.4; }
.error-banner-list li::before { content:'→'; font-weight:700; opacity:.7; flex-shrink:0; margin-top:1px; }
.error-section-hint { margin-top:12px; padding-top:10px; border-top:1px solid rgba(239,68,68,.15); font-size:11.5px; color:#b91c1c; opacity:.8; display:flex; align-items:center; gap:5px; }

/* ── Cards ── */
.card { background:var(--white); border:1px solid var(--surface-3); border-radius:var(--radius); padding:24px; margin-bottom:16px; box-shadow:var(--shadow); }
.card.has-error { border-color:rgba(239,68,68,.4); box-shadow:var(--shadow), 0 0 0 3px rgba(239,68,68,.07); }
.card-header { display:flex; align-items:center; gap:10px; margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid var(--surface-2); flex-wrap: wrap; }
.card-icon { width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
.icon-blue   { background: var(--accent-soft); }
.icon-orange { background: #fff3ee; }
.icon-green  { background: var(--success-soft); }
.icon-yellow { background: var(--warn-soft); }
.icon-purple { background: #f3eeff; }
.card-title { font-size:14px; font-weight:600; }
.card-sub   { font-size:12px; color:var(--ink-3); margin-top:1px; }
.card-error-badge { margin-left:auto; display:inline-flex; align-items:center; gap:5px; background:var(--danger-soft); color:var(--danger); border:1px solid rgba(239,68,68,.2); border-radius:100px; font-size:11px; font-weight:600; padding:3px 10px; white-space:nowrap; }

/* ── Grids ── */
.g2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.g3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; }
.full { grid-column:1/-1; }

/* ── Fields ── */
.field { display:flex; flex-direction:column; gap:4px; }
.field label { font-size:12px; font-weight:500; color:var(--ink-2); letter-spacing:.01em; }
.req { color:var(--accent-2); margin-left:2px; }
.field input, .field select, .field textarea { padding:9px 13px; border:1.5px solid var(--surface-3); border-radius:var(--radius-sm); font-size:13.5px; color:var(--ink); background:var(--white); font-family:'DM Sans',sans-serif; outline:none; width:100%; transition:border-color .2s, box-shadow .2s; }
.field input:focus, .field select:focus, .field textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(42,92,255,.1); }
.field.is-invalid input, .field.is-invalid select, .field.is-invalid textarea { border-color:var(--danger); background:var(--danger-soft); }
.field.is-invalid input:focus, .field.is-invalid select:focus, .field.is-invalid textarea:focus { border-color:var(--danger); box-shadow:0 0 0 3px rgba(239,68,68,.12); }
.field textarea { resize:vertical; min-height:80px; line-height:1.5; }
.field .hint { font-size:11.5px; color:var(--ink-4); line-height:1.4; }
.field input[readonly] { background:var(--surface); color:var(--ink-3); cursor:default; }
.field-error { font-size:11.5px; font-weight:500; color:var(--danger); display:flex; align-items:center; gap:5px; background:rgba(239,68,68,.06); border-radius:5px; padding:4px 8px; margin-top:3px; }
.field-error::before { content:'⚠'; font-size:10px; flex-shrink:0; }

/* ── Mode cards ── */
.mode-row { display:flex; gap:10px; flex-wrap:wrap; }
.mode-card { flex:1; min-width:100px; padding:14px 16px; border:1.5px solid var(--surface-3); border-radius:var(--radius); cursor:pointer; transition:all .2s; text-align:center; }
.mode-card:hover { border-color:var(--accent); }
.mode-card.on { border-color:var(--accent); background:var(--accent-soft); }
.mode-card .mode-ico { font-size:22px; margin-bottom:6px; }
.mode-card .mode-label { font-size:12.5px; font-weight:600; color:var(--ink-2); }
.mode-card .mode-desc  { font-size:11px; color:var(--ink-4); margin-top:2px; }
.mode-card.on .mode-label { color:var(--accent); }
.mode-error { margin-top:10px; }

/* ── Pills ── */
.pill-group { display:flex; flex-wrap:wrap; gap:8px; margin-top:4px; }
.pill { padding:6px 15px; border-radius:100px; border:1.5px solid var(--surface-3); font-size:12.5px; font-weight:500; cursor:pointer; color:var(--ink-2); background:var(--white); transition:all .2s; user-select:none; }
.pill:hover { border-color:var(--accent); color:var(--accent); }
.pill.on { background:var(--accent); color:#fff; border-color:var(--accent); }
.pill-wrap.is-invalid .pill-group { outline:1.5px solid var(--danger); border-radius:var(--radius-sm); padding:6px; }

/* ── Price preview ── */
.price-preview { background:linear-gradient(135deg,#0d0f14 0%,#1e2235 100%); border-radius:var(--radius); padding:18px 20px; margin-top:16px; display:flex; align-items:center; gap:16px; flex-wrap:wrap; position:relative; overflow:hidden; }
.price-preview::before { content:''; position:absolute; top:-30px; right:-30px; width:100px; height:100px; border-radius:50%; background:rgba(42,92,255,.2); }
.price-final { font-family:'Instrument Serif',serif; font-size:28px; color:var(--white); letter-spacing:-.02em; position:relative; }
.price-mrp   { font-size:14px; color:rgba(255,255,255,.4); text-decoration:line-through; position:relative; }
.price-save  { font-size:11.5px; font-weight:600; background:rgba(26,171,109,.2); color:#4ade9c; padding:3px 10px; border-radius:100px; position:relative; }
.price-cycle { font-size:12px; color:rgba(255,255,255,.35); position:relative; }

/* ── Seats ── */
.seats-wrap { margin-top:14px; }
.seats-info { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
.seats-count { font-size:13px; font-weight:600; color:var(--ink-2); }
.seats-pct   { font-size:12px; color:var(--ink-3); }
.seats-bar   { height:8px; border-radius:4px; background:var(--surface-2); overflow:hidden; }
.seats-fill  { height:100%; border-radius:4px; background:var(--accent); transition:width .4s cubic-bezier(.4,0,.2,1); }
.seats-fill.warn { background:var(--warn); }
.seats-fill.full { background:var(--danger); }

/* ── Tags ── */
.tag-chips { display:flex; flex-wrap:wrap; gap:5px; margin-top:6px; }
.tag-chip { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; background:var(--accent-soft); color:var(--accent); border-radius:100px; font-size:11.5px; font-weight:500; }
.tag-chip button { background:none; border:none; cursor:pointer; color:var(--accent); font-size:13px; line-height:1; padding:0; }

/* ── Upload ── */
.upload-area { border:2px dashed var(--surface-3); border-radius:var(--radius-sm); padding:24px; text-align:center; cursor:pointer; transition:all .2s; }
.upload-area:hover { border-color:var(--accent); background:var(--accent-soft); }
.upload-area.is-invalid { border-color:var(--danger); background:var(--danger-soft); }
.upload-ico { font-size:28px; margin-bottom:8px; }
.upload-text { font-size:13px; font-weight:500; color:var(--ink-2); }
.upload-hint { font-size:11px; color:var(--ink-4); margin-top:3px; }

/* ── Char counter ── */
.char-info { display:flex; justify-content:space-between; align-items:center; margin-top:3px; }
.char-count { font-size:11px; font-weight:500; }
.char-ok { color:var(--ink-4); } .char-warn { color:var(--warn); } .char-over { color:var(--danger); }

/* ── Learnings ── */
.learning-row { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
.learning-row input { flex:1; padding:9px 13px; border:1.5px solid var(--surface-3); border-radius:var(--radius-sm); font-size:13.5px; color:var(--ink); font-family:'DM Sans',sans-serif; outline:none; transition:border-color .2s; }
.learning-row input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(42,92,255,.1); }
.learning-row button { background:none; border:1px solid var(--surface-3); border-radius:6px; padding:6px 10px; cursor:pointer; color:var(--danger); font-size:16px; flex-shrink:0; transition:all .2s; }
.learning-row button:hover { background:rgba(239,68,68,.05); border-color:var(--danger); }
.add-learning-btn { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:500; color:var(--accent); cursor:pointer; padding:6px 0; background:none; border:none; font-family:'DM Sans',sans-serif; }
.add-learning-btn:hover { text-decoration:underline; }

/* ── Batches ── */
.batch-block { background:var(--surface); border:1px solid var(--surface-3); border-radius:var(--radius-sm); padding:16px; margin-bottom:10px; }
.batch-block-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
.batch-block-title { font-size:13px; font-weight:600; color:var(--ink-2); }
.remove-batch-btn { background:none; border:none; color:var(--danger); cursor:pointer; font-size:12px; font-weight:500; font-family:'DM Sans',sans-serif; }
.add-batch-btn { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:500; color:var(--accent); cursor:pointer; padding:6px 0; background:none; border:none; font-family:'DM Sans',sans-serif; margin-top:4px; }

/* ── Submit bar ── */
.submit-bar { background:var(--white); border-top:1px solid var(--surface-3); padding:16px 32px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; position:sticky; bottom:0; z-index:10; }
.submit-hint { font-size:12px; color:var(--ink-3); }
.submit-hint span { color:var(--accent-2); }
.submit-error-count { font-size:12px; color:var(--danger); font-weight:600; display:flex; align-items:center; gap:5px; }

/* ── Submit loader overlay ── */
.submit-overlay { position:fixed; inset:0; z-index:9999; background:rgba(13,15,20,.6); display:none; align-items:center; justify-content:center; backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px); animation:fadeIn .2s ease; }
.submit-overlay.active { display:flex; }
@keyframes fadeIn { from{opacity:0} to{opacity:1} }
.loader-card { background:var(--white); border-radius:20px; padding:40px 48px; text-align:center; min-width:260px; box-shadow:0 24px 80px rgba(0,0,0,.18); display:flex; flex-direction:column; align-items:center; gap:20px; }
.loader-spinner { width:52px; height:52px; position:relative; }
.loader-spinner::before, .loader-spinner::after { content:''; position:absolute; inset:0; border-radius:50%; border:3px solid transparent; }
.loader-spinner::before { border-top-color:var(--accent); border-right-color:var(--accent); animation:spin .9s linear infinite; }
.loader-spinner::after { border-bottom-color:rgba(42,92,255,.2); border-left-color:rgba(42,92,255,.2); animation:spin .9s linear infinite reverse; }
@keyframes spin { to{transform:rotate(360deg)} }
.loader-title { font-family:'Instrument Serif',serif; font-size:20px; color:var(--ink); letter-spacing:-.01em; }
.loader-sub { font-size:13px; color:var(--ink-3); margin-top:14px; line-height:1.5; }
.loader-steps { display:flex; flex-direction:column; gap:8px; width:100%; text-align:left; border-top:1px solid var(--surface-2); padding-top:16px; margin-top:4px; }
.loader-step { display:flex; align-items:center; gap:10px; font-size:12.5px; color:var(--ink-3); }
.loader-step .step-dot { width:18px; height:18px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px; flex-shrink:0; background:var(--surface-2); color:var(--ink-4); transition:all .3s; }
.loader-step.done .step-dot { background:var(--success-soft); color:var(--success); }
.loader-step.active .step-dot { background:var(--accent-soft); color:var(--accent); animation:stepPulse 1s ease-in-out infinite; }
@keyframes stepPulse { 0%,100%{opacity:1} 50%{opacity:.5} }
.loader-step.done { color:var(--ink-2); }
.loader-step.active { color:var(--accent); font-weight:500; }

/* ══════════════════════════════════════════════════════════
   MOBILE RESPONSIVE
   ══════════════════════════════════════════════════════════ */
@media (max-width: 900px) {
  .shell { grid-template-columns: 1fr; }

  .sidebar {
    position: fixed; top: 0; left: 0; height: 100vh;
    width: var(--sidebar-width);
    transform: translateX(-100%);
  }
  .sidebar.open { transform: translateX(0); }

  .main { min-height: 100vh; }
  .topbar { padding: 0 16px; }
  .hamburger { display: flex; align-items: center; justify-content: center; }
  .content { padding: 20px 16px; }
  .submit-bar { padding: 12px 16px; }
  .form-title { font-size: 22px; }

  .g2, .g3 { grid-template-columns: 1fr; }
  .full { grid-column: 1; }

  .topbar-actions .btn-outline { display: none; }

  .loader-card { padding: 28px 24px; min-width: 260px; margin: 0 16px; }
}

@media (max-width: 480px) {
  .mode-card { min-width: 80px; padding: 10px 10px; }
  .mode-card .mode-ico { font-size: 18px; }
  .card { padding: 16px; }
  .price-preview { padding: 14px 16px; }
  .submit-bar { flex-direction: column; align-items: stretch; }
  .submit-bar > div:last-child { display: flex; gap: 8px; }
  .submit-bar .btn { flex: 1; justify-content: center; }
  .form-title { font-size: 20px; }
}
</style>
</head>
<body>

{{-- ══════ SUBMIT LOADER OVERLAY ══════ --}}
<div class="submit-overlay" id="submit-overlay" role="dialog" aria-modal="true" aria-label="Submitting course">
  <div class="loader-card">
    <div class="loader-spinner"></div>
    <div>
      <div class="loader-title" id="loader-title">Saving Course…</div>
      <div class="loader-sub" id="loader-sub">Please wait, do not close this tab.</div>
    </div>
    <div class="loader-steps">
      <div class="loader-step active" id="lstep-1"><div class="step-dot">⋯</div><span>Validating fields</span></div>
      <div class="loader-step" id="lstep-2"><div class="step-dot">2</div><span>Uploading thumbnail</span></div>
      <div class="loader-step" id="lstep-3"><div class="step-dot">3</div><span>Creating course record</span></div>
      <div class="loader-step" id="lstep-4"><div class="step-dot">4</div><span>Saving batches &amp; learnings</span></div>
    </div>
  </div>
</div>

{{-- ── Mobile sidebar overlay ── --}}
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

<div class="shell">

{{-- ══════ SIDEBAR ══════ --}}
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <div class="brand-icon">🎓</div>
      <span class="brand-name">EmoIntel</span>
    </div>
    <div class="brand-sub">Course Management</div>
  </div>
  <nav class="sidebar-nav">

    {{-- ── Form steps label ── --}}
    <div class="nav-label">New Course</div>
    <div class="nav-item {{ $errors->hasAny(['mode','name','category','sub_category','short_description','session_type','difficulty','tags']) ? 'has-error' : 'active' }}" onclick="goSection('sec-0',this)">
      <span class="ico">📋</span> Basic Info
      <span class="step-num">{{ $errors->hasAny(['mode','name','category','sub_category','short_description','session_type','difficulty','tags']) ? '!' : '1' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['mrp','billing_cycle','registration_fee']) ? 'has-error' : '' }}" onclick="goSection('sec-1',this)">
      <span class="ico">💰</span> Pricing
      <span class="step-num">{{ $errors->hasAny(['mrp','billing_cycle']) ? '!' : '2' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['total_seats','duration_label','start_date','end_date']) ? 'has-error' : '' }}" onclick="goSection('sec-2',this)">
      <span class="ico">📅</span> Schedule
      <span class="step-num">{{ $errors->hasAny(['total_seats','duration_label','start_date','end_date']) ? '!' : '3' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['tutor_id','co_tutor_id','preview_video_url','thumbnail']) ? 'has-error' : '' }}" onclick="goSection('sec-3',this)">
      <span class="ico">👤</span> Tutor &amp; Media
      <span class="step-num">{{ $errors->hasAny(['tutor_id','co_tutor_id','preview_video_url','thumbnail']) ? '!' : '4' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['status','is_featured','certificate_provided','emocoin_reward']) ? 'has-error' : '' }}" onclick="goSection('sec-4',this)">
      <span class="ico">⚙️</span> Settings
      <span class="step-num">{{ $errors->hasAny(['status','is_featured','certificate_provided','emocoin_reward']) ? '!' : '5' }}</span>
    </div>
    <div class="nav-item" onclick="goSection('sec-5',this)">
      <span class="ico">✅</span> Learnings &amp; Batches
      <span class="step-num">6</span>
    </div>

    {{-- ════════════════════════════════
         COURSES MENU (collapsible)
    ════════════════════════════════ --}}
    <div class="nav-label">Courses</div>
    <div class="nav-group">
      <button class="nav-group-toggle" onclick="toggleNavGroup('courses-sub', this)" type="button">
        <span class="ico">🎓</span>
        <span class="nav-label-text">Courses</span>
        <span class="nav-chevron">▶</span>
      </button>
      <div class="nav-sub" id="courses-sub">
        <a href="{{ route('admin.courses.create') }}" class="nav-sub-item {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}">
          Add Course
        </a>
        <a href="{{ route('admin.courses.index') }}" class="nav-sub-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">
          Manage Courses
        </a>
      </div>
    </div>

    {{-- ════════════════════════════════
         SCHOOL MENU (collapsible)
    ════════════════════════════════ --}}
    <div class="nav-label">Schools</div>
    <div class="nav-group">
      <button class="nav-group-toggle" onclick="toggleNavGroup('school-sub', this)" type="button">
        <span class="ico">🏫</span>
        <span class="nav-label-text">Schools</span>
        <span class="nav-chevron">▶</span>
      </button>
      <div class="nav-sub" id="school-sub">
        <a href="{{ route('admin.schools.create') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.create') ? 'active' : '' }}">
          Add School
        </a>
        <a href="{{ route('admin.schools.index') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.index') ? 'active' : '' }}">
          Manage Schools
        </a>
      </div>
    </div>

  </nav>
  <div class="sidebar-bottom">
    <div class="status-pill">
      <div class="pulse-dot"></div>
      Draft — not published
    </div>
  </div>
</aside>

{{-- ══════ MAIN ══════ --}}
<div class="main">

  <div class="topbar">
    <div class="topbar-left">
      <button class="hamburger" onclick="openSidebar()" aria-label="Open menu" type="button">☰</button>
      <div class="breadcrumb">Courses → <span>Add New</span></div>
    </div>
    <div class="topbar-actions">
      <button type="button" class="btn btn-outline">Preview</button>
      <button type="button" class="btn btn-primary" onclick="submitAs('active')" id="btn-publish">
        Publish Course →
      </button>
    </div>
  </div>

  <div class="content">

    {{-- ══ SUCCESS TOAST (SweetAlert2) ══ --}}
    @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: '{{ addslashes(session('success')) }}',
          showConfirmButton: false,
          timer: 4000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        });
      });
    </script>
    @endif

    <form
      id="course-form"
      method="POST"
      action="{{ route('admin.courses.store') }}"
      enctype="multipart/form-data"
    >
      @csrf

      <div class="form-header">
        <div class="form-title">Create New Course</div>
        <div class="form-desc">Fields marked <span style="color:var(--accent-2)">*</span> are required.</div>
      </div>

      {{-- ── Validation error banner ── --}}
      @if($errors->any())
      <div class="error-banner" id="error-banner">
        <div class="error-banner-icon">⚠️</div>
        <div class="error-banner-body">
          <div class="error-banner-title">
            <span class="error-count-badge">{{ $errors->count() }}</span>
            {{ Str::plural('error', $errors->count()) }} found — please fix before submitting
          </div>
          <ul class="error-banner-list">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <div class="error-section-hint">ℹ Sections with errors are highlighted in the sidebar</div>
        </div>
      </div>
      @endif

      {{-- ── Delivery Mode ── --}}
      <div class="card {{ $errors->has('mode') ? 'has-error' : '' }}" id="sec-0">
        <div class="card-header">
          <div class="card-icon icon-blue">🌐</div>
          <div>
            <div class="card-title">Delivery Mode <span class="req">*</span></div>
            <div class="card-sub">How will classes be conducted?</div>
          </div>
          @if($errors->has('mode'))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <input type="hidden" name="mode" id="mode-value" value="{{ old('mode', 'online') }}"/>
        <div class="mode-row">
          <div class="mode-card {{ old('mode','online') === 'online'  ? 'on' : '' }}" onclick="setMode('online',this)">
            <div class="mode-ico">💻</div><div class="mode-label">Online</div><div class="mode-desc">Live / recorded sessions</div>
          </div>
          <div class="mode-card {{ old('mode') === 'offline' ? 'on' : '' }}" onclick="setMode('offline',this)">
            <div class="mode-ico">🏫</div><div class="mode-label">Offline</div><div class="mode-desc">In-person at centre</div>
          </div>
          <div class="mode-card {{ old('mode') === 'hybrid' ? 'on' : '' }}" onclick="setMode('hybrid',this)">
            <div class="mode-ico">🔀</div><div class="mode-label">Hybrid</div><div class="mode-desc">Both online &amp; offline</div>
          </div>
        </div>
        @error('mode')<div class="field-error mode-error">{{ $message }}</div>@enderror
      </div>

      {{-- ── Basic Info ── --}}
      <div class="card {{ $errors->hasAny(['name','category','sub_category','short_description','session_type','difficulty']) ? 'has-error' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-blue">📋</div>
          <div><div class="card-title">Course Basic Info</div><div class="card-sub">Name, category, and description</div></div>
          @if($errors->hasAny(['name','category','sub_category','short_description','session_type','difficulty']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div class="field full {{ $errors->has('name') ? 'is-invalid' : '' }}">
            <label>Course Name <span class="req">*</span></label>
            <input type="text" name="name" id="cname" placeholder="e.g. CBSE Mathematics — Class 8 to 12" value="{{ old('name') }}" oninput="updateSlug(this.value)" required maxlength="255"/>
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full">
            <label>URL Slug <span style="font-weight:400;color:var(--ink-4)">(auto-generated)</span></label>
            <input type="text" id="cslug" placeholder="cbse-mathematics-class-8-to-12" readonly/>
            <div class="hint">emointel.in/courses/<strong id="slug-preview">your-slug-here</strong></div>
          </div>
          <div class="field {{ $errors->has('category') ? 'is-invalid' : '' }}">
            <label>Category <span class="req">*</span></label>
            <select name="category" id="cat-sel" onchange="setCat(this.value)" required>
              <option value="">Select category</option>
              <option value="academic" {{ old('category') === 'academic' ? 'selected' : '' }}>📚 Academic / Tuition</option>
              <option value="hobby"    {{ old('category') === 'hobby'    ? 'selected' : '' }}>🎸 Hobby &amp; Skill</option>
              <option value="special"  {{ old('category') === 'special'  ? 'selected' : '' }}>⭐ Special Program</option>
              <option value="language" {{ old('category') === 'language' ? 'selected' : '' }}>🗣️ Language</option>
              <option value="sports"   {{ old('category') === 'sports'   ? 'selected' : '' }}>⚽ Sports &amp; Fitness</option>
            </select>
            @error('category')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('sub_category') ? 'is-invalid' : '' }}">
            <label>Sub-category / Subject</label>
            <select name="sub_category" id="subcat-sel"><option value="">— Select category first —</option></select>
            @error('sub_category')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full {{ $errors->has('short_description') ? 'is-invalid' : '' }}">
            <label>Short Description <span class="req">*</span></label>
            <textarea name="short_description" id="short-desc" maxlength="255" placeholder="What makes this course special? Shown on listing cards…" oninput="countChars(this,160)">{{ old('short_description') }}</textarea>
            <div class="char-info">
              <span class="hint">Shown on course listing card</span>
              <span class="char-count char-ok" id="char-display">0 / 160</span>
            </div>
            @error('short_description')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full {{ $errors->has('description') ? 'is-invalid' : '' }}">
            <label>Full Description</label>
            <textarea name="description" placeholder="Detailed overview — methodology, outcomes, prerequisites…" style="min-height:100px">{{ old('description') }}</textarea>
            @error('description')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <input type="hidden" name="session_type" id="session-type-val" value="{{ old('session_type','group') }}"/>
          <div class="field">
            <label>Session Type <span class="req">*</span></label>
            <div class="pill-wrap {{ $errors->has('session_type') ? 'is-invalid' : '' }}">
              <div class="pill-group">
                <span class="pill {{ old('session_type','group') === 'group'    ? 'on' : '' }}" onclick="setPill(this,'session_type','group')">👥 Group</span>
                <span class="pill {{ old('session_type') === 'personal' ? 'on' : '' }}" onclick="setPill(this,'session_type','personal')">🎯 Personal (1-on-1)</span>
              </div>
            </div>
            @error('session_type')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <input type="hidden" name="difficulty" id="difficulty-val" value="{{ old('difficulty','beginner') }}"/>
          <div class="field">
            <label>Difficulty Level</label>
            <div class="pill-group">
              <span class="pill {{ old('difficulty','beginner') === 'beginner'     ? 'on' : '' }}" onclick="setPill(this,'difficulty','beginner')">🌱 Beginner</span>
              <span class="pill {{ old('difficulty') === 'intermediate' ? 'on' : '' }}" onclick="setPill(this,'difficulty','intermediate')">📈 Intermediate</span>
              <span class="pill {{ old('difficulty') === 'advanced'     ? 'on' : '' }}" onclick="setPill(this,'difficulty','advanced')">🚀 Advanced</span>
            </div>
            @error('difficulty')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full">
            <label>Search Tags</label>
            <input type="text" id="tag-input" placeholder="Type a tag and press Enter or comma…" onkeydown="addTag(event)"/>
            <input type="hidden" name="tags" id="tags-hidden" value="{{ old('tags') }}"/>
            <div class="hint">Helps in search and filtering</div>
            <div class="tag-chips" id="tag-chips"></div>
          </div>
        </div>
      </div>

      {{-- ── Age & Class Band ── --}}
      <div class="card {{ $errors->hasAny(['age_from','age_to','class_from','class_to','class_band']) ? 'has-error' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-green">🎒</div>
          <div><div class="card-title">Age &amp; Class Band</div><div class="card-sub">Target student profile</div></div>
          @if($errors->hasAny(['age_from','age_to','class_from','class_to','class_band']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('age_from') ? 'is-invalid' : '' }}">
            <label>Age From (years)</label>
            <input type="number" name="age_from" id="age-from" min="2" max="25" placeholder="8" value="{{ old('age_from') }}" oninput="updateAgeBand()"/>
            @error('age_from')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('age_to') ? 'is-invalid' : '' }}">
            <label>Age To (years)</label>
            <input type="number" name="age_to" id="age-to" min="2" max="25" placeholder="17" value="{{ old('age_to') }}" oninput="updateAgeBand()"/>
            @error('age_to')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Age Band <span style="font-weight:400;color:var(--ink-4)">(auto)</span></label>
            <input type="text" id="age-band" readonly placeholder="8–17 years"/>
          </div>
          <div class="field {{ $errors->has('class_from') ? 'is-invalid' : '' }}">
            <label>Class From</label>
            <select name="class_from">
              <option value="">Select</option>
              @foreach(['Nursery / Pre-K','Class 1','Class 2','Class 3','Class 4','Class 5','Class 6','Class 7','Class 8','Class 9','Class 10','Class 11','Class 12'] as $cls)
                <option value="{{ $cls }}" {{ old('class_from') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
              @endforeach
            </select>
            @error('class_from')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('class_to') ? 'is-invalid' : '' }}">
            <label>Class To</label>
            <select name="class_to">
              <option value="">Select</option>
              @foreach(['Class 5','Class 8','Class 10','Class 12','Any'] as $cls)
                <option value="{{ $cls }}" {{ old('class_to') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
              @endforeach
            </select>
            @error('class_to')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('class_band') ? 'is-invalid' : '' }}">
            <label>Class Band Label</label>
            <input type="text" name="class_band" placeholder="e.g. Class 8–12" value="{{ old('class_band') }}" maxlength="50"/>
            @error('class_band')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Pricing ── --}}
      <div class="card {{ $errors->hasAny(['mrp','discount_percent','billing_cycle','registration_fee']) ? 'has-error' : '' }}" id="sec-1">
        <div class="card-header">
          <div class="card-icon icon-orange">💰</div>
          <div><div class="card-title">Pricing</div><div class="card-sub">Set course fees and billing</div></div>
          @if($errors->hasAny(['mrp','discount_percent','billing_cycle','registration_fee']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('mrp') ? 'is-invalid' : '' }}">
            <label>MRP (₹) <span class="req">*</span></label>
            <input type="number" name="mrp" id="mrp" placeholder="2500" min="0" step="0.01" value="{{ old('mrp') }}" oninput="calcPrice()" required/>
            @error('mrp')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('discount_percent') ? 'is-invalid' : '' }}">
            <label>Discount (%)</label>
            <input type="number" name="discount_percent" id="disc" placeholder="0" min="0" max="100" value="{{ old('discount_percent', 0) }}" oninput="calcPrice()"/>
            @error('discount_percent')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Final Price (₹) <span style="font-weight:400;color:var(--ink-4)">(auto)</span></label>
            <input type="number" id="final-price" readonly placeholder="2500"/>
          </div>
          <div class="field {{ $errors->has('billing_cycle') ? 'is-invalid' : '' }}">
            <label>Billing Cycle <span class="req">*</span></label>
            <select name="billing_cycle" id="billing-sel" onchange="calcPrice()" required>
              <option value="monthly"    {{ old('billing_cycle','monthly') === 'monthly'    ? 'selected' : '' }}>Per Month</option>
              <option value="quarterly"  {{ old('billing_cycle') === 'quarterly'  ? 'selected' : '' }}>Per Quarter</option>
              <option value="half_yearly"{{ old('billing_cycle') === 'half_yearly'? 'selected' : '' }}>Half Yearly</option>
              <option value="yearly"     {{ old('billing_cycle') === 'yearly'     ? 'selected' : '' }}>Per Year</option>
              <option value="one_time"   {{ old('billing_cycle') === 'one_time'   ? 'selected' : '' }}>One Time</option>
            </select>
            @error('billing_cycle')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('registration_fee') ? 'is-invalid' : '' }}">
            <label>Registration Fee (₹)</label>
            <input type="number" name="registration_fee" placeholder="0" min="0" step="0.01" value="{{ old('registration_fee', 0) }}"/>
            <div class="hint">One-time at enrollment</div>
            @error('registration_fee')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Study Material</label>
            <select name="material_included">
              <option value="1" {{ old('material_included','1') == '1' ? 'selected' : '' }}>✅ Included in fee</option>
              <option value="0" {{ old('material_included') == '0' ? 'selected' : '' }}>❌ Extra charge</option>
            </select>
          </div>
        </div>
        <div class="price-preview">
          <span class="price-final" id="pv-final">₹0</span>
          <span class="price-mrp"   id="pv-mrp"></span>
          <span class="price-save"  id="pv-save" style="display:none"></span>
          <span class="price-cycle" id="pv-cycle">/ month</span>
        </div>
      </div>

      {{-- ── Seats ── --}}
      <div class="card {{ $errors->hasAny(['total_seats','filled_seats','min_seats']) ? 'has-error' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-purple">💺</div>
          <div><div class="card-title">Seats &amp; Availability</div><div class="card-sub">Manage enrollment capacity</div></div>
          @if($errors->hasAny(['total_seats','filled_seats','min_seats']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('total_seats') ? 'is-invalid' : '' }}">
            <label>Total Seats <span class="req">*</span></label>
            <input type="number" name="total_seats" id="total-seats" placeholder="30" min="1" value="{{ old('total_seats') }}" oninput="updateSeats()" required/>
            @error('total_seats')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('filled_seats') ? 'is-invalid' : '' }}">
            <label>Seats Filled</label>
            <input type="number" name="filled_seats" id="filled-seats" placeholder="0" min="0" value="{{ old('filled_seats', 0) }}" oninput="updateSeats()"/>
            @error('filled_seats')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('min_seats') ? 'is-invalid' : '' }}">
            <label>Minimum Seats</label>
            <input type="number" name="min_seats" placeholder="5" min="1" value="{{ old('min_seats') }}"/>
            <div class="hint">Batch won't run below this</div>
            @error('min_seats')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="seats-wrap">
          <div class="seats-info">
            <span class="seats-count" id="seats-label">0 / — enrolled</span>
            <span class="seats-pct"   id="seats-pct">0% filled</span>
          </div>
          <div class="seats-bar"><div class="seats-fill" id="seats-fill" style="width:0%"></div></div>
        </div>
      </div>

      {{-- ── Schedule ── --}}
      <div class="card {{ $errors->hasAny(['duration_label','duration_months','classes_per_week','session_length','start_date','end_date','days_of_week','batch_timing','language']) ? 'has-error' : '' }}" id="sec-2">
        <div class="card-header">
          <div class="card-icon icon-yellow">📅</div>
          <div><div class="card-title">Duration &amp; Schedule</div><div class="card-sub">Class timings and batch info</div></div>
          @if($errors->hasAny(['duration_label','duration_months','classes_per_week','session_length','start_date','end_date','days_of_week','batch_timing','language']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('duration_label') ? 'is-invalid' : '' }}">
            <label>Course Duration Label</label>
            <input type="text" name="duration_label" placeholder="e.g. 1 Year, 3 Months" maxlength="50" value="{{ old('duration_label') }}"/>
            @error('duration_label')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('duration_months') ? 'is-invalid' : '' }}">
            <label>Duration (months)</label>
            <input type="number" name="duration_months" placeholder="12" min="1" value="{{ old('duration_months') }}"/>
            @error('duration_months')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('classes_per_week') ? 'is-invalid' : '' }}">
            <label>Classes / Week</label>
            <input type="number" name="classes_per_week" placeholder="3" min="1" max="7" value="{{ old('classes_per_week') }}"/>
            @error('classes_per_week')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('session_length') ? 'is-invalid' : '' }}">
            <label>Session Length</label>
            <input type="text" name="session_length" placeholder="e.g. 90 minutes" maxlength="50" value="{{ old('session_length') }}"/>
            @error('session_length')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('start_date') ? 'is-invalid' : '' }}">
            <label>Start Date</label>
            <input type="date" name="start_date" value="{{ old('start_date') }}"/>
            <div class="hint">Blank = rolling admission</div>
            @error('start_date')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('end_date') ? 'is-invalid' : '' }}">
            <label>End Date</label>
            <input type="date" name="end_date" value="{{ old('end_date') }}"/>
            @error('end_date')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('days_of_week') ? 'is-invalid' : '' }}">
            <label>Days of Week</label>
            <input type="text" name="days_of_week" placeholder="Mon, Wed, Fri" maxlength="100" value="{{ old('days_of_week') }}"/>
            @error('days_of_week')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('batch_timing') ? 'is-invalid' : '' }}">
            <label>Batch Timing</label>
            <input type="text" name="batch_timing" placeholder="7:00 AM – 8:30 AM" maxlength="100" value="{{ old('batch_timing') }}"/>
            @error('batch_timing')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('language') ? 'is-invalid' : '' }}">
            <label>Language of Instruction</label>
            <select name="language">
              <option value="">Select</option>
              @foreach(['Hindi + English','English only','Hindi only','Odia','Bilingual'] as $lang)
                <option value="{{ $lang }}" {{ old('language') === $lang ? 'selected' : '' }}>{{ $lang }}</option>
              @endforeach
            </select>
            @error('language')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Platform & Location ── --}}
      <div class="card" id="platform-section" style="{{ old('mode','online') === 'offline' ? 'display:none' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-blue">🖥️</div>
          <div><div class="card-title">Platform &amp; Location</div><div class="card-sub">Online platform or offline centre details</div></div>
        </div>
        <div class="g2">
          <div class="field {{ $errors->has('platform') ? 'is-invalid' : '' }}">
            <label>Platform</label>
            <select name="platform">
              <option value="">Select platform</option>
              @foreach(['Zoom','Google Meet','Microsoft Teams','EmoIntel App','WhatsApp Group','YouTube Live'] as $p)
                <option value="{{ $p }}" {{ old('platform') === $p ? 'selected' : '' }}>{{ $p }}</option>
              @endforeach
            </select>
            @error('platform')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Recorded Sessions?</label>
            <select name="is_recorded">
              <option value="1" {{ old('is_recorded','1') == '1' ? 'selected' : '' }}>✅ Available after class</option>
              <option value="0" {{ old('is_recorded') == '0' ? 'selected' : '' }}>❌ Live only</option>
            </select>
          </div>
          <div class="field {{ $errors->has('centre_location') ? 'is-invalid' : '' }}">
            <label>Centre Location</label>
            <input type="text" name="centre_location" placeholder="e.g. Old Town, Bhubaneswar" maxlength="255" value="{{ old('centre_location') }}"/>
            @error('centre_location')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('centre_address') ? 'is-invalid' : '' }}">
            <label>Centre Address</label>
            <input type="text" name="centre_address" placeholder="Full address of coaching centre" value="{{ old('centre_address') }}"/>
            @error('centre_address')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Tutor Assignment ── --}}
      <div class="card {{ $errors->hasAny(['tutor_id','co_tutor_id','school_id']) ? 'has-error' : '' }}" id="sec-3">
        <div class="card-header">
          <div class="card-icon icon-green">👤</div>
          <div><div class="card-title">Tutor Assignment</div><div class="card-sub">Assign primary and co-tutor</div></div>
          @if($errors->hasAny(['tutor_id','co_tutor_id','school_id']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div class="field {{ $errors->has('tutor_id') ? 'is-invalid' : '' }}">
            <label>Primary Tutor <span class="req">*</span></label>
            <select name="tutor_id" required>
              <option value="">Select tutor</option>
              @foreach($tutors as $tutor)
                <option value="{{ $tutor->id }}" {{ old('tutor_id') == $tutor->id ? 'selected' : '' }}>{{ $tutor->name }}</option>
              @endforeach
            </select>
            @error('tutor_id')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('co_tutor_id') ? 'is-invalid' : '' }}">
            <label>Co-Tutor <span style="font-weight:400;color:var(--ink-4)">(optional)</span></label>
            <select name="co_tutor_id">
              <option value="">None</option>
              @foreach($tutors as $tutor)
                <option value="{{ $tutor->id }}" {{ old('co_tutor_id') == $tutor->id ? 'selected' : '' }}>{{ $tutor->name }}</option>
              @endforeach
            </select>
            @error('co_tutor_id')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('school_id') ? 'is-invalid' : '' }}">
            <label>Linked School</label>
            <select name="school_id">
              <option value="">None</option>
              @foreach($schools as $school)
                <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
              @endforeach
            </select>
            <div class="hint">Module 1 school link</div>
            @error('school_id')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Media ── --}}
      <div class="card {{ $errors->hasAny(['thumbnail','preview_video_url']) ? 'has-error' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-purple">🖼️</div>
          <div><div class="card-title">Media</div><div class="card-sub">Thumbnail and preview video</div></div>
          @if($errors->hasAny(['thumbnail','preview_video_url']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div>
            <div class="upload-area {{ $errors->has('thumbnail') ? 'is-invalid' : '' }}" onclick="document.getElementById('thumb-input').click()">
              <input type="file" id="thumb-input" name="thumbnail" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none" onchange="previewThumb(this)"/>
              <div class="upload-ico" id="upload-ico">📷</div>
              <div class="upload-text">Course Thumbnail</div>
              <div class="upload-hint">JPG / PNG / WebP · 800×500px recommended · max 2MB</div>
            </div>
            @error('thumbnail')<div class="field-error" style="margin-top:6px">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('preview_video_url') ? 'is-invalid' : '' }}" style="justify-content:flex-start">
            <label>Preview / Demo Video URL</label>
            <input type="url" name="preview_video_url" placeholder="https://youtube.com/watch?v=…" value="{{ old('preview_video_url') }}" style="margin-top:4px"/>
            <div class="hint">Free demo link shown on course detail page</div>
            @error('preview_video_url')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Settings ── --}}
      <div class="card {{ $errors->hasAny(['status','is_featured','is_best_seller','certificate_provided','emocoin_reward']) ? 'has-error' : '' }}" id="sec-4">
        <div class="card-header">
          <div class="card-icon icon-yellow">⚙️</div>
          <div><div class="card-title">Visibility &amp; Settings</div><div class="card-sub">Status, badges, and extras</div></div>
          @if($errors->hasAny(['status','is_featured','is_best_seller','certificate_provided','emocoin_reward']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('status') ? 'is-invalid' : '' }}">
            <label>Status <span class="req">*</span></label>
            <select name="status" id="status-select" required>
              <option value="active"    {{ old('status') === 'active'    ? 'selected' : '' }}>🟢 Active</option>
              <option value="draft"     {{ old('status','draft') === 'draft' ? 'selected' : '' }}>📝 Draft</option>
              <option value="paused"    {{ old('status') === 'paused'    ? 'selected' : '' }}>⏸️ Paused</option>
              <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>✅ Completed</option>
            </select>
            @error('status')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Featured?</label>
            <select name="is_featured">
              <option value="0" {{ old('is_featured','0') == '0' ? 'selected' : '' }}>No</option>
              <option value="1" {{ old('is_featured') == '1' ? 'selected' : '' }}>⭐ Yes — show on homepage</option>
            </select>
          </div>
          <div class="field">
            <label>Best Seller?</label>
            <select name="is_best_seller">
              <option value="0" {{ old('is_best_seller','0') == '0' ? 'selected' : '' }}>No</option>
              <option value="1" {{ old('is_best_seller') == '1' ? 'selected' : '' }}>🔥 Yes — show badge</option>
            </select>
          </div>
          <div class="field">
            <label>Certificate Provided?</label>
            <select name="certificate_provided">
              <option value="1" {{ old('certificate_provided','1') == '1' ? 'selected' : '' }}>✅ Yes</option>
              <option value="0" {{ old('certificate_provided') == '0' ? 'selected' : '' }}>No</option>
            </select>
          </div>
          <div class="field {{ $errors->has('emocoin_reward') ? 'is-invalid' : '' }}">
            <label>EmoCoins on Enroll</label>
            <input type="number" name="emocoin_reward" placeholder="200" min="0" value="{{ old('emocoin_reward', 200) }}"/>
            <div class="hint">Module 3 — reward coins</div>
            @error('emocoin_reward')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Learnings ── --}}
      <div class="card" id="sec-5">
        <div class="card-header">
          <div class="card-icon icon-green">✅</div>
          <div><div class="card-title">What Students Will Learn</div><div class="card-sub">Bullet points shown on course detail page</div></div>
        </div>
        <div id="learnings-wrap">
          @if(old('learnings'))
            @foreach(old('learnings') as $point)
              <div class="learning-row">
                <input type="text" name="learnings[]" placeholder="e.g. Master algebraic equations" value="{{ $point }}" maxlength="255"/>
                <button type="button" onclick="this.parentElement.remove()" title="Remove">✕</button>
              </div>
            @endforeach
          @endif
        </div>
        <button type="button" class="add-learning-btn" onclick="addLearning()">+ Add learning point</button>
        @error('learnings')<div class="field-error" style="margin-top:8px">{{ $message }}</div>@enderror
      </div>

      {{-- ── Batches ── --}}
      <div class="card">
        <div class="card-header">
          <div class="card-icon icon-purple">🗂️</div>
          <div><div class="card-title">Batches</div><div class="card-sub">Add multiple batches (optional)</div></div>
        </div>
        <div id="batches-wrap">
          @if(old('batches'))
            @foreach(old('batches') as $i => $batch)
              <div class="batch-block" id="batch-{{ $i }}">
                <div class="batch-block-header">
                  <div class="batch-block-title">Batch {{ $i + 1 }}</div>
                  <button type="button" class="remove-batch-btn" onclick="document.getElementById('batch-{{ $i }}').remove()">Remove</button>
                </div>
                <div class="g3">
                  <div class="field {{ $errors->has('batches.'.$i.'.batch_name') ? 'is-invalid' : '' }}">
                    <label>Batch Name <span class="req">*</span></label>
                    <input type="text" name="batches[{{ $i }}][batch_name]" maxlength="100" value="{{ $batch['batch_name'] ?? '' }}" placeholder="e.g. Morning Batch"/>
                    @error("batches.$i.batch_name")<div class="field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="field {{ $errors->has('batches.'.$i.'.days') ? 'is-invalid' : '' }}">
                    <label>Days <span class="req">*</span></label>
                    <input type="text" name="batches[{{ $i }}][days]" value="{{ $batch['days'] ?? '' }}" placeholder="Mon, Wed, Fri"/>
                    @error("batches.$i.days")<div class="field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="field {{ $errors->has('batches.'.$i.'.timing') ? 'is-invalid' : '' }}">
                    <label>Timing <span class="req">*</span></label>
                    <input type="text" name="batches[{{ $i }}][timing]" value="{{ $batch['timing'] ?? '' }}" placeholder="7:00 AM – 8:30 AM"/>
                    @error("batches.$i.timing")<div class="field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="field {{ $errors->has('batches.'.$i.'.total_seats') ? 'is-invalid' : '' }}">
                    <label>Total Seats <span class="req">*</span></label>
                    <input type="number" name="batches[{{ $i }}][total_seats]" min="1" value="{{ $batch['total_seats'] ?? '' }}" placeholder="20"/>
                    @error("batches.$i.total_seats")<div class="field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="field">
                    <label>Start Date</label>
                    <input type="date" name="batches[{{ $i }}][start_date]" value="{{ $batch['start_date'] ?? '' }}"/>
                  </div>
                </div>
              </div>
            @endforeach
          @endif
        </div>
        <button type="button" class="add-batch-btn" onclick="addBatch()">+ Add batch</button>
      </div>

      {{-- ── Submit bar ── --}}
      <div class="submit-bar">
        <div>
          @if($errors->any())
            <div class="submit-error-count">⚠️ {{ $errors->count() }} {{ Str::plural('error', $errors->count()) }} — scroll up to fix</div>
          @else
            <div class="submit-hint"><span>*</span> required fields must be filled before publishing</div>
          @endif
        </div>
        <div style="display:flex;gap:10px">
          <button type="button" class="btn btn-outline" id="btn-draft" onclick="submitAs('draft')">💾 Save Draft</button>
          <button type="button" class="btn btn-primary" id="btn-publish-bar" onclick="submitAs('active')">🚀 Publish Course</button>
        </div>
      </div>

    </form>
  </div>{{-- /content --}}
</div>{{-- /main --}}
</div>{{-- /shell --}}

<script>
// ── Sidebar mobile toggle ──
function openSidebar() {
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('sidebar-overlay').classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebar-overlay').classList.remove('show');
  document.body.style.overflow = '';
}

// ── Collapsible nav groups ──
function toggleNavGroup(subId, btn) {
  const sub = document.getElementById(subId);
  const isOpen = sub.classList.contains('open');
  sub.classList.toggle('open', !isOpen);
  btn.classList.toggle('open', !isOpen);
}

// Auto-open active nav group on load
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.nav-sub').forEach(sub => {
    if (sub.querySelector('.nav-sub-item.active')) {
      sub.classList.add('open');
      sub.previousElementSibling.classList.add('open');
    }
  });
});

// ── Sidebar scroll ──
function goSection(id, el) {
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  el.classList.add('active');
  const t = document.getElementById(id);
  if (t) t.scrollIntoView({ behavior:'smooth', block:'start' });
  if (window.innerWidth <= 900) closeSidebar();
}

// ── Mode cards ──
function setMode(m, el) {
  document.querySelectorAll('.mode-card').forEach(c => c.classList.remove('on'));
  el.classList.add('on');
  document.getElementById('mode-value').value = m;
  const ps = document.getElementById('platform-section');
  if (ps) ps.style.display = m === 'offline' ? 'none' : 'block';
}

// ── Pills ──
function setPill(el, field, value) {
  el.closest('.pill-group').querySelectorAll('.pill').forEach(p => p.classList.remove('on'));
  el.classList.add('on');
  document.getElementById(field === 'session_type' ? 'session-type-val' : 'difficulty-val').value = value;
}

// ── Slug ──
function updateSlug(v) {
  const s = v.toLowerCase().replace(/[^a-z0-9\s-]/g,'').trim().replace(/\s+/g,'-');
  document.getElementById('cslug').value = s;
  document.getElementById('slug-preview').textContent = s || 'your-slug-here';
}

// ── Age band ──
function updateAgeBand() {
  const a = document.getElementById('age-from').value;
  const b = document.getElementById('age-to').value;
  if (a && b) document.getElementById('age-band').value = a + '–' + b + ' years';
}

// ── Price preview ──
const cycleLabels = { monthly:'/ month', quarterly:'/ quarter', half_yearly:'/ half year', yearly:'/ year', one_time:'one time' };
function calcPrice() {
  const mrp   = parseFloat(document.getElementById('mrp').value) || 0;
  const disc  = parseFloat(document.getElementById('disc').value) || 0;
  const final = Math.max(0, Math.round(mrp - (mrp * disc / 100)));
  document.getElementById('final-price').value = final;
  document.getElementById('pv-final').textContent = '₹' + final.toLocaleString('en-IN');
  const cycleKey = document.getElementById('billing-sel').value;
  document.getElementById('pv-cycle').textContent = cycleLabels[cycleKey] || '';
  if (disc > 0 && mrp > 0) {
    document.getElementById('pv-mrp').textContent = '₹' + mrp.toLocaleString('en-IN');
    document.getElementById('pv-save').textContent = disc + '% off';
    document.getElementById('pv-save').style.display = 'inline';
  } else {
    document.getElementById('pv-mrp').textContent = '';
    document.getElementById('pv-save').style.display = 'none';
  }
}

// ── Seats bar ──
function updateSeats() {
  const t = parseInt(document.getElementById('total-seats').value) || 0;
  const f = parseInt(document.getElementById('filled-seats').value) || 0;
  const pct = t ? Math.min(100, Math.round(f / t * 100)) : 0;
  const fill = document.getElementById('seats-fill');
  fill.style.width = pct + '%';
  fill.className = 'seats-fill' + (pct >= 100 ? ' full' : pct >= 80 ? ' warn' : '');
  document.getElementById('seats-label').textContent = f + ' / ' + (t || '—') + ' enrolled';
  document.getElementById('seats-pct').textContent = pct + '% filled';
}

// ── Char counter ──
function countChars(el, max) {
  const c = el.value.length;
  const d = document.getElementById('char-display');
  d.textContent = c + ' / ' + max;
  d.className = 'char-count ' + (c > max ? 'char-over' : c > max * 0.8 ? 'char-warn' : 'char-ok');
}

// ── Tags ──
const tags = (document.getElementById('tags-hidden').value || '').split(',').map(t => t.trim()).filter(Boolean);
function addTag(e) {
  if (e.key !== 'Enter' && e.key !== ',') return;
  e.preventDefault();
  const inp = document.getElementById('tag-input');
  const val = inp.value.trim().replace(',','');
  if (!val || tags.includes(val)) { inp.value = ''; return; }
  tags.push(val);
  renderTags(); inp.value = '';
}
function removeTag(t) {
  const i = tags.indexOf(t); if (i > -1) tags.splice(i, 1);
  renderTags();
}
function renderTags() {
  document.getElementById('tag-chips').innerHTML = tags.map(t =>
    `<span class="tag-chip">${t}<button type="button" onclick="removeTag('${t}')">×</button></span>`
  ).join('');
  document.getElementById('tags-hidden').value = tags.join(',');
}
renderTags();

// ── Subcategories ──
const subcats = {
  academic: ['Mathematics','Science','Physics','Chemistry','Biology','English','Hindi','Odia','Social Studies','IT / Computer'],
  hobby:    ['Guitar','Violin','Piano','Ukulele','Drawing & Art','Painting','Dance','Chess','Robotics','Photography'],
  special:  ['3D Game Development','Public Speaking','Futurepreneur','Leadership','Coding / Python'],
  language: ['English Speaking','Hindi','Odia','Sanskrit','French','German'],
  sports:   ['Cricket','Football','Basketball','Swimming','Yoga','Karate']
};
function setCat(v) {
  const sel = document.getElementById('subcat-sel');
  const oldVal = '{{ old("sub_category") }}';
  sel.innerHTML = '<option value="">— Select sub-category —</option>';
  (subcats[v] || []).forEach(s => {
    const o = document.createElement('option');
    o.value = s; o.textContent = s;
    if (s === oldVal) o.selected = true;
    sel.appendChild(o);
  });
}
const oldCat = '{{ old("category") }}';
if (oldCat) setCat(oldCat);

// ── Thumbnail preview ──
function previewThumb(inp) {
  if (inp.files && inp.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('upload-ico').innerHTML =
        `<img src="${e.target.result}" style="width:80px;height:52px;object-fit:cover;border-radius:6px"/>`;
    };
    reader.readAsDataURL(inp.files[0]);
  }
}

// ── Add learning row ──
function addLearning() {
  const wrap = document.getElementById('learnings-wrap');
  const row = document.createElement('div');
  row.className = 'learning-row';
  row.innerHTML = `
    <input type="text" name="learnings[]" placeholder="e.g. Master algebraic equations" maxlength="255"/>
    <button type="button" onclick="this.parentElement.remove()" title="Remove">✕</button>`;
  wrap.appendChild(row);
  row.querySelector('input').focus();
}

// ── Add batch ──
let batchIndex = {{ old('batches') ? count(old('batches')) : 0 }};
function addBatch() {
  const wrap = document.getElementById('batches-wrap');
  const idx = batchIndex++;
  const block = document.createElement('div');
  block.className = 'batch-block'; block.id = 'batch-' + idx;
  block.innerHTML = `
    <div class="batch-block-header">
      <div class="batch-block-title">Batch ${idx + 1}</div>
      <button type="button" class="remove-batch-btn" onclick="document.getElementById('batch-${idx}').remove()">Remove</button>
    </div>
    <div class="g3">
      <div class="field"><label>Batch Name <span class="req">*</span></label><input type="text" name="batches[${idx}][batch_name]" placeholder="e.g. Morning Batch" maxlength="100"/></div>
      <div class="field"><label>Days <span class="req">*</span></label><input type="text" name="batches[${idx}][days]" placeholder="Mon, Wed, Fri"/></div>
      <div class="field"><label>Timing <span class="req">*</span></label><input type="text" name="batches[${idx}][timing]" placeholder="7:00 AM – 8:30 AM"/></div>
      <div class="field"><label>Total Seats <span class="req">*</span></label><input type="number" name="batches[${idx}][total_seats]" placeholder="20" min="1"/></div>
      <div class="field"><label>Start Date</label><input type="date" name="batches[${idx}][start_date]"/></div>
    </div>`;
  wrap.appendChild(block);
}

// ── Submit with loader ──
function submitAs(statusValue) {
  document.getElementById('status-select').value = statusValue;
  const isDraft = statusValue === 'draft';
  const overlay = document.getElementById('submit-overlay');
  document.getElementById('loader-title').textContent = isDraft ? 'Saving Draft…' : 'Publishing Course…';
  document.getElementById('loader-sub').textContent = 'Please wait, do not close this tab.';
  document.querySelectorAll('#btn-draft, #btn-publish-bar, #btn-publish').forEach(btn => { btn.disabled = true; });
  overlay.classList.add('active');
  const steps = ['lstep-1','lstep-2','lstep-3','lstep-4'].map(id => document.getElementById(id));
  const delays = [0, 600, 1300, 2100];
  steps.forEach((step, i) => {
    setTimeout(() => {
      if (i > 0) { steps[i-1].classList.remove('active'); steps[i-1].classList.add('done'); steps[i-1].querySelector('.step-dot').textContent = '✓'; }
      steps[i].classList.add('active');
      steps[i].querySelector('.step-dot').textContent = '⋯';
    }, delays[i]);
  });
  setTimeout(() => { document.getElementById('course-form').submit(); }, 300);
}

// ── Init on load ──
window.addEventListener('DOMContentLoaded', () => {
  calcPrice();
  const banner = document.getElementById('error-banner');
  if (banner) setTimeout(() => banner.scrollIntoView({ behavior:'smooth', block:'start' }), 150);
  if (document.querySelectorAll('#learnings-wrap .learning-row').length === 0) addLearning();
  updateAgeBand();
  updateSeats();
  const shortDesc = document.getElementById('short-desc');
  if (shortDesc && shortDesc.value) countChars(shortDesc, 160);
});
</script>
</body>
</html>