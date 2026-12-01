{{-- resources/views/admin/schools/create.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>EmoIntel — Add School</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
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

/* ── Upload ── */
.upload-area { border:2px dashed var(--surface-3); border-radius:var(--radius-sm); padding:24px; text-align:center; cursor:pointer; transition:all .2s; }
.upload-area:hover { border-color:var(--accent); background:var(--accent-soft); }
.upload-area.is-invalid { border-color:var(--danger); background:var(--danger-soft); }
.upload-ico { font-size:28px; margin-bottom:8px; }
.upload-text { font-size:13px; font-weight:500; color:var(--ink-2); }
.upload-hint { font-size:11px; color:var(--ink-4); margin-top:3px; }

/* ── Type cards ── */
.type-row { display:flex; gap:10px; flex-wrap:wrap; }
.type-card { flex:1; min-width:110px; padding:14px 16px; border:1.5px solid var(--surface-3); border-radius:var(--radius); cursor:pointer; transition:all .2s; text-align:center; }
.type-card:hover { border-color:var(--accent); }
.type-card.on { border-color:var(--accent); background:var(--accent-soft); }
.type-card .type-ico { font-size:22px; margin-bottom:6px; }
.type-card .type-label { font-size:12.5px; font-weight:600; color:var(--ink-2); }
.type-card .type-desc  { font-size:11px; color:var(--ink-4); margin-top:2px; }
.type-card.on .type-label { color:var(--accent); }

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

/* ── Map preview placeholder ── */
.map-placeholder { background:var(--surface-2); border:1.5px dashed var(--surface-3); border-radius:var(--radius-sm); padding:20px; text-align:center; color:var(--ink-4); font-size:13px; margin-top:8px; }

/* ── Stats preview ── */
.stats-preview { background:linear-gradient(135deg,#0d0f14 0%,#1e2235 100%); border-radius:var(--radius); padding:18px 20px; margin-top:16px; display:flex; align-items:center; gap:20px; flex-wrap:wrap; position:relative; overflow:hidden; }
.stats-preview::before { content:''; position:absolute; top:-30px; right:-30px; width:100px; height:100px; border-radius:50%; background:rgba(42,92,255,.2); }
.stat-box { display:flex; flex-direction:column; gap:4px; position:relative; }
.stat-val { font-family:'Instrument Serif',serif; font-size:24px; color:var(--white); letter-spacing:-.02em; }
.stat-lbl { font-size:11px; color:rgba(255,255,255,.4); text-transform:uppercase; letter-spacing:.06em; }

/* ── MOBILE ── */
@media (max-width: 900px) {
  .shell { grid-template-columns: 1fr; }
  .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); transform: translateX(-100%); }
  .sidebar.open { transform: translateX(0); }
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
  .type-card { min-width: 80px; padding: 10px; }
  .type-card .type-ico { font-size: 18px; }
  .card { padding: 16px; }
  .submit-bar { flex-direction: column; align-items: stretch; }
  .submit-bar > div:last-child { display: flex; gap: 8px; }
  .submit-bar .btn { flex: 1; justify-content: center; }
  .form-title { font-size: 20px; }
}
</style>
</head>
<body>

{{-- ══════ SUBMIT LOADER OVERLAY ══════ --}}
<div class="submit-overlay" id="submit-overlay" role="dialog" aria-modal="true" aria-label="Submitting school">
  <div class="loader-card">
    <div class="loader-spinner"></div>
    <div>
      <div class="loader-title" id="loader-title">Saving School…</div>
      <div class="loader-sub">Please wait, do not close this tab.</div>
    </div>
    <div class="loader-steps">
      <div class="loader-step active" id="lstep-1"><div class="step-dot">⋯</div><span>Validating fields</span></div>
      <div class="loader-step" id="lstep-2"><div class="step-dot">2</div><span>Uploading logo</span></div>
      <div class="loader-step" id="lstep-3"><div class="step-dot">3</div><span>Creating school record</span></div>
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
    <div class="brand-sub">School Management</div>
  </div>
  <nav class="sidebar-nav">

    <div class="nav-label">New School</div>
    <div class="nav-item {{ $errors->hasAny(['name','type','board','email','phone','website']) ? 'has-error' : 'active' }}" onclick="goSection('sec-0',this)">
      <span class="ico">🏫</span> Basic Info
      <span class="step-num">{{ $errors->hasAny(['name','type','board','email','phone','website']) ? '!' : '1' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['address','city','state','pincode']) ? 'has-error' : '' }}" onclick="goSection('sec-1',this)">
      <span class="ico">📍</span> Location
      <span class="step-num">{{ $errors->hasAny(['address','city','state','pincode']) ? '!' : '2' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['established_year','total_students','description']) ? 'has-error' : '' }}" onclick="goSection('sec-2',this)">
      <span class="ico">📊</span> Details
      <span class="step-num">{{ $errors->hasAny(['established_year','total_students','description']) ? '!' : '3' }}</span>
    </div>
    <div class="nav-item {{ $errors->hasAny(['logo','status','is_featured']) ? 'has-error' : '' }}" onclick="goSection('sec-3',this)">
      <span class="ico">⚙️</span> Media &amp; Settings
      <span class="step-num">{{ $errors->hasAny(['logo','status','is_featured']) ? '!' : '4' }}</span>
    </div>

    <div class="nav-label">Courses</div>
    <div class="nav-group">
      <button class="nav-group-toggle" onclick="toggleNavGroup('courses-sub', this)" type="button">
        <span class="ico">🎓</span>
        <span class="nav-label-text">Courses</span>
        <span class="nav-chevron">▶</span>
      </button>
      <div class="nav-sub" id="courses-sub">
        <a href="{{ route('admin.courses.create') }}" class="nav-sub-item {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}">Add Course</a>
        <a href="{{ route('admin.courses.index') }}" class="nav-sub-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">Manage Courses</a>
      </div>
    </div>

    <div class="nav-label">Schools</div>
    <div class="nav-group">
      <button class="nav-group-toggle open" onclick="toggleNavGroup('school-sub', this)" type="button">
        <span class="ico">🏫</span>
        <span class="nav-label-text">Schools</span>
        <span class="nav-chevron">▶</span>
      </button>
      <div class="nav-sub open" id="school-sub">
        <a href="{{ route('admin.schools.create') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.create') ? 'active' : '' }}">Add School</a>
        <a href="{{ route('admin.schools.index') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.index') ? 'active' : '' }}">Manage Schools</a>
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
      <div class="breadcrumb">Schools → <span>Add New</span></div>
    </div>
    <div class="topbar-actions">
      <a href="{{ route('admin.schools.index') }}" class="btn btn-outline">← Back to Schools</a>
      <button type="button" class="btn btn-primary" onclick="submitAs('approved')" id="btn-approve">
        Approve &amp; Save →
      </button>
    </div>
  </div>

  <div class="content">

    @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          toast: true, position: 'top-end', icon: 'success',
          title: '{{ addslashes(session('success')) }}',
          showConfirmButton: false, timer: 4000, timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        });
      });
    </script>
    @endif

    <form
      id="school-form"
      method="POST"
      action="{{ route('admin.schools.store') }}"
      enctype="multipart/form-data"
    >
      @csrf

      <div class="form-header">
        <div class="form-title">Add New School</div>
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

      {{-- ── Section 0: School Type ── --}}
      <div class="card {{ $errors->has('type') ? 'has-error' : '' }}" id="sec-0">
        <div class="card-header">
          <div class="card-icon icon-blue">🏫</div>
          <div>
            <div class="card-title">School Type <span class="req">*</span></div>
            <div class="card-sub">What kind of institution is this?</div>
          </div>
          @if($errors->has('type'))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <input type="hidden" name="type" id="type-value" value="{{ old('type', 'private') }}"/>
        <div class="type-row">
          <div class="type-card {{ old('type','private') === 'public'        ? 'on' : '' }}" onclick="setType('public',this)">
            <div class="type-ico">🏛️</div><div class="type-label">Public</div><div class="type-desc">Government school</div>
          </div>
          <div class="type-card {{ old('type','private') === 'private'       ? 'on' : '' }}" onclick="setType('private',this)">
            <div class="type-ico">🏫</div><div class="type-label">Private</div><div class="type-desc">Private institution</div>
          </div>
          <div class="type-card {{ old('type') === 'international' ? 'on' : '' }}" onclick="setType('international',this)">
            <div class="type-ico">🌍</div><div class="type-label">International</div><div class="type-desc">IB / IGCSE / global</div>
          </div>
          <div class="type-card {{ old('type') === 'coaching'      ? 'on' : '' }}" onclick="setType('coaching',this)">
            <div class="type-ico">📚</div><div class="type-label">Coaching</div><div class="type-desc">Coaching / tuition centre</div>
          </div>
        </div>
        @error('type')<div class="field-error" style="margin-top:10px">{{ $message }}</div>@enderror
      </div>

      {{-- ── Section 0 continued: Basic Info ── --}}
      <div class="card {{ $errors->hasAny(['name','board','email','phone','website']) ? 'has-error' : '' }}">
        <div class="card-header">
          <div class="card-icon icon-blue">📋</div>
          <div><div class="card-title">Basic Information</div><div class="card-sub">Name, board and contact details</div></div>
          @if($errors->hasAny(['name','board','email','phone','website']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div class="field full {{ $errors->has('name') ? 'is-invalid' : '' }}">
            <label>School Name <span class="req">*</span></label>
            <input type="text" name="name" id="school-name" placeholder="e.g. Delhi Public School, Bhubaneswar" value="{{ old('name') }}" oninput="updateSlug(this.value)" required maxlength="255"/>
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full">
            <label>URL Slug <span style="font-weight:400;color:var(--ink-4)">(auto-generated)</span></label>
            <input type="text" id="school-slug" placeholder="delhi-public-school-bhubaneswar" readonly/>
            <div class="hint">emointel.in/schools/<strong id="slug-preview">your-slug-here</strong></div>
          </div>
          <div class="field {{ $errors->has('board') ? 'is-invalid' : '' }}">
            <label>Board / Affiliation</label>
            <select name="board">
              <option value="">Select board</option>
              @foreach(['CBSE','ICSE','State Board','IB (International Baccalaureate)','IGCSE','NIOS','Other'] as $board)
                <option value="{{ $board }}" {{ old('board') === $board ? 'selected' : '' }}>{{ $board }}</option>
              @endforeach
            </select>
            @error('board')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('established_year') ? 'is-invalid' : '' }}">
            <label>Established Year</label>
            <input type="number" name="established_year" placeholder="{{ date('Y') - 10 }}" min="1800" max="{{ date('Y') }}" value="{{ old('established_year') }}"/>
            @error('established_year')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('email') ? 'is-invalid' : '' }}">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="principal@school.edu.in" value="{{ old('email') }}" maxlength="255"/>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('phone') ? 'is-invalid' : '' }}">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="+91 98765 43210" value="{{ old('phone') }}" maxlength="20"/>
            @error('phone')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field full {{ $errors->has('website') ? 'is-invalid' : '' }}">
            <label>Website URL</label>
            <input type="url" name="website" placeholder="https://schoolwebsite.edu.in" value="{{ old('website') }}" maxlength="255"/>
            @error('website')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- ── Section 1: Location ── --}}
      <div class="card {{ $errors->hasAny(['address','city','state','pincode']) ? 'has-error' : '' }}" id="sec-1">
        <div class="card-header">
          <div class="card-icon icon-orange">📍</div>
          <div><div class="card-title">Location</div><div class="card-sub">Physical address of the school</div></div>
          @if($errors->hasAny(['address','city','state','pincode']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div class="field full {{ $errors->has('address') ? 'is-invalid' : '' }}">
            <label>Full Address</label>
            <textarea name="address" placeholder="Plot No. 12, Sector 7, Near ABC Park…" maxlength="500">{{ old('address') }}</textarea>
            @error('address')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('city') ? 'is-invalid' : '' }}">
            <label>City</label>
            <input type="text" name="city" placeholder="Bhubaneswar" value="{{ old('city') }}" maxlength="100"/>
            @error('city')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('state') ? 'is-invalid' : '' }}">
            <label>State</label>
            <select name="state">
              <option value="">Select state</option>
              @foreach([
                'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
                'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka',
                'Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram',
                'Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana',
                'Tripura','Uttar Pradesh','Uttarakhand','West Bengal',
                'Delhi','Chandigarh','Puducherry','Other'
              ] as $state)
                <option value="{{ $state }}" {{ old('state') === $state ? 'selected' : '' }}>{{ $state }}</option>
              @endforeach
            </select>
            @error('state')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field {{ $errors->has('pincode') ? 'is-invalid' : '' }}">
            <label>PIN Code</label>
            <input type="text" name="pincode" placeholder="751001" value="{{ old('pincode') }}" maxlength="10" pattern="[0-9]{6}"/>
            @error('pincode')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Google Maps URL <span style="font-weight:400;color:var(--ink-4)">(optional)</span></label>
            <input type="url" name="maps_url" placeholder="https://maps.google.com/…" value="{{ old('maps_url') }}"/>
            <div class="hint">Paste a Google Maps share link</div>
          </div>
        </div>
        <div class="map-placeholder">📍 Map preview will appear here once a Maps URL is added</div>
      </div>

      {{-- ── Section 2: Details & Stats ── --}}
      <div class="card {{ $errors->hasAny(['established_year','total_students','description']) ? 'has-error' : '' }}" id="sec-2">
        <div class="card-header">
          <div class="card-icon icon-green">📊</div>
          <div><div class="card-title">School Details</div><div class="card-sub">Stats and description</div></div>
          @if($errors->hasAny(['total_students','description']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g3">
          <div class="field {{ $errors->has('total_students') ? 'is-invalid' : '' }}">
            <label>Total Students</label>
            <input type="number" name="total_students" id="total-students" placeholder="1200" min="0" value="{{ old('total_students', 0) }}" oninput="updateStats()"/>
            @error('total_students')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="field">
            <label>Total Teachers <span style="font-weight:400;color:var(--ink-4)">(optional)</span></label>
            <input type="number" name="total_teachers" id="total-teachers" placeholder="80" min="0" value="{{ old('total_teachers', 0) }}" oninput="updateStats()"/>
          </div>
          <div class="field">
            <label>Total Courses / Programs</label>
            <input type="number" name="total_courses" id="total-courses" placeholder="0" min="0" value="{{ old('total_courses', 0) }}" readonly/>
            <div class="hint">Auto-counted from linked courses</div>
          </div>
          <div class="field full {{ $errors->has('description') ? 'is-invalid' : '' }}">
            <label>School Description</label>
            <textarea name="description" placeholder="Tell students and parents about this school — its values, specialties, achievements…" style="min-height:100px">{{ old('description') }}</textarea>
            @error('description')<div class="field-error">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="stats-preview">
          <div class="stat-box">
            <div class="stat-val" id="sv-students">0</div>
            <div class="stat-lbl">Students</div>
          </div>
          <div class="stat-box">
            <div class="stat-val" id="sv-teachers">0</div>
            <div class="stat-lbl">Teachers</div>
          </div>
          <div class="stat-box">
            <div class="stat-val" id="sv-ratio">—</div>
            <div class="stat-lbl">Student : Teacher</div>
          </div>
        </div>
      </div>

      {{-- ── Section 3: Logo & Settings ── --}}
      <div class="card {{ $errors->hasAny(['logo','status','is_featured']) ? 'has-error' : '' }}" id="sec-3">
        <div class="card-header">
          <div class="card-icon icon-purple">🖼️</div>
          <div><div class="card-title">Logo &amp; Settings</div><div class="card-sub">Upload logo and configure visibility</div></div>
          @if($errors->hasAny(['logo','status','is_featured']))<span class="card-error-badge">⚠ Fix required</span>@endif
        </div>
        <div class="g2">
          <div>
            <div class="upload-area {{ $errors->has('logo') ? 'is-invalid' : '' }}" onclick="document.getElementById('logo-input').click()">
              <input type="file" id="logo-input" name="logo" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none" onchange="previewLogo(this)"/>
              <div class="upload-ico" id="upload-ico">🏫</div>
              <div class="upload-text">School Logo</div>
              <div class="upload-hint">JPG / PNG / WebP · Square recommended · max 2MB</div>
            </div>
            @error('logo')<div class="field-error" style="margin-top:6px">{{ $message }}</div>@enderror
          </div>
          <div style="display:flex;flex-direction:column;gap:14px">
            <div class="field {{ $errors->has('status') ? 'is-invalid' : '' }}">
              <label>Status <span class="req">*</span></label>
              <select name="status" id="status-select" required>
                <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>🟢 Approved</option>
                <option value="pending"  {{ old('status','pending') === 'pending'  ? 'selected' : '' }}>⏳ Pending Review</option>
                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>⏸️ Inactive</option>
                <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
              </select>
              @error('status')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label>Featured on Homepage?</label>
              <select name="is_featured">
                <option value="0" {{ old('is_featured','0') == '0' ? 'selected' : '' }}>No</option>
                <option value="1" {{ old('is_featured') == '1' ? 'selected' : '' }}>⭐ Yes — show on homepage</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- ── Submit bar ── --}}
      <div class="submit-bar">
        <div>
          @if($errors->any())
            <div class="submit-error-count">⚠️ {{ $errors->count() }} {{ Str::plural('error', $errors->count()) }} — scroll up to fix</div>
          @else
            <div class="submit-hint"><span>*</span> required fields must be filled before approving</div>
          @endif
        </div>
        <div style="display:flex;gap:10px">
          <button type="button" class="btn btn-outline" id="btn-draft" onclick="submitAs('pending')">💾 Save as Pending</button>
          <button type="button" class="btn btn-primary" id="btn-approve-bar" onclick="submitAs('approved')">✅ Approve &amp; Save</button>
        </div>
      </div>

    </form>
  </div>{{-- /content --}}
</div>{{-- /main --}}
</div>{{-- /shell --}}

<script>
// ── Sidebar mobile ──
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

// ── Collapsible nav ──
function toggleNavGroup(subId, btn) {
  const sub = document.getElementById(subId);
  const isOpen = sub.classList.contains('open');
  sub.classList.toggle('open', !isOpen);
  btn.classList.toggle('open', !isOpen);
}

// ── Sidebar scroll ──
function goSection(id, el) {
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  el.classList.add('active');
  const t = document.getElementById(id);
  if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
  if (window.innerWidth <= 900) closeSidebar();
}

// ── School type cards ──
function setType(t, el) {
  document.querySelectorAll('.type-card').forEach(c => c.classList.remove('on'));
  el.classList.add('on');
  document.getElementById('type-value').value = t;
}

// ── Slug ──
function updateSlug(v) {
  const s = v.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
  document.getElementById('school-slug').value = s;
  document.getElementById('slug-preview').textContent = s || 'your-slug-here';
}

// ── Stats preview ──
function updateStats() {
  const s = parseInt(document.getElementById('total-students').value) || 0;
  const t = parseInt(document.getElementById('total-teachers').value) || 0;
  document.getElementById('sv-students').textContent = s.toLocaleString('en-IN');
  document.getElementById('sv-teachers').textContent = t.toLocaleString('en-IN');
  document.getElementById('sv-ratio').textContent = t > 0 ? Math.round(s / t) + ':1' : '—';
}

// ── Logo preview ──
function previewLogo(inp) {
  if (inp.files && inp.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('upload-ico').innerHTML =
        `<img src="${e.target.result}" style="width:72px;height:72px;object-fit:contain;border-radius:8px"/>`;
    };
    reader.readAsDataURL(inp.files[0]);
  }
}

// ── Submit with loader ──
function submitAs(statusValue) {
  document.getElementById('status-select').value = statusValue;
  const isPending = statusValue === 'pending';
  const overlay = document.getElementById('submit-overlay');
  document.getElementById('loader-title').textContent = isPending ? 'Saving Draft…' : 'Approving School…';
  document.querySelectorAll('#btn-draft, #btn-approve-bar, #btn-approve').forEach(btn => { btn.disabled = true; });
  overlay.classList.add('active');
  const steps = ['lstep-1', 'lstep-2', 'lstep-3'].map(id => document.getElementById(id));
  const delays = [0, 600, 1300];
  steps.forEach((step, i) => {
    setTimeout(() => {
      if (i > 0) {
        steps[i-1].classList.remove('active');
        steps[i-1].classList.add('done');
        steps[i-1].querySelector('.step-dot').textContent = '✓';
      }
      steps[i].classList.add('active');
      steps[i].querySelector('.step-dot').textContent = '⋯';
    }, delays[i]);
  });
  setTimeout(() => { document.getElementById('school-form').submit(); }, 300);
}

// ── Init ──
window.addEventListener('DOMContentLoaded', () => {
  const banner = document.getElementById('error-banner');
  if (banner) setTimeout(() => banner.scrollIntoView({ behavior: 'smooth', block: 'start' }), 150);
  updateStats();

  // Restore type card selection on validation failure
  const savedType = document.getElementById('type-value').value;
  if (savedType) {
    document.querySelectorAll('.type-card').forEach(card => {
      const cardType = card.getAttribute('onclick').match(/'([^']+)'/)?.[1];
      if (cardType === savedType) card.classList.add('on');
    });
  }
});
</script>
</body>
</html>