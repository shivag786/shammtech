{{-- resources/views/admin/courses/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>EmoIntel — Manage Courses</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<style>
:root {
  --ink:#0d0f14;--ink-2:#3a3d47;--ink-3:#7a7e8c;--ink-4:#b0b4c2;
  --surface:#f7f6f3;--surface-2:#eeecea;--surface-3:#e4e1dd;--white:#ffffff;
  --accent:#2a5cff;--accent-soft:#e8eeff;--accent-2:#ff5c35;
  --success:#1aab6d;--success-soft:#e3f7ef;
  --warn:#f59e0b;--warn-soft:#fef3c7;
  --danger:#ef4444;--danger-soft:#fef2f2;
  --radius:12px;--radius-sm:8px;
  --shadow:0 1px 3px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.06);
  --sidebar-width:260px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--surface);color:var(--ink);min-height:100vh}

.shell{display:grid;grid-template-columns:var(--sidebar-width) 1fr;min-height:100vh}

.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:199;opacity:0;transition:opacity .25s}
.sidebar-overlay.show{display:block;opacity:1}

.sidebar{background:var(--ink);color:var(--white);position:sticky;top:0;height:100vh;display:flex;flex-direction:column;overflow:hidden;transition:transform .28s cubic-bezier(.4,0,.2,1);z-index:200}
.sidebar-brand{padding:28px 24px 20px;border-bottom:1px solid rgba(255,255,255,.08)}
.brand-logo{display:flex;align-items:center;gap:10px;margin-bottom:4px}
.brand-icon{width:32px;height:32px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px}
.brand-name{font-family:'Instrument Serif',serif;font-size:20px;letter-spacing:-.02em}
.brand-sub{font-size:11px;color:rgba(255,255,255,.4);letter-spacing:.06em;text-transform:uppercase}
.sidebar-nav{flex:1;padding:16px 12px;overflow-y:auto}
.nav-label{font-size:10px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.3);padding:0 12px;margin:16px 0 6px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:var(--radius-sm);font-size:13.5px;color:rgba(255,255,255,.55);cursor:pointer;transition:all .2s;margin-bottom:2px;text-decoration:none}
.nav-item:hover{background:rgba(255,255,255,.07);color:var(--white)}
.nav-item.active{background:rgba(42,92,255,.25);color:#7fa3ff}
.nav-item .ico{width:18px;text-align:center;font-size:14px;flex-shrink:0}
.nav-group{margin-bottom:2px}
.nav-group-toggle{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:var(--radius-sm);font-size:13.5px;color:rgba(255,255,255,.55);cursor:pointer;transition:all .2s;user-select:none;width:100%;background:none;border:none;font-family:'DM Sans',sans-serif;text-align:left}
.nav-group-toggle:hover{background:rgba(255,255,255,.07);color:var(--white)}
.nav-group-toggle.open{background:rgba(255,255,255,.05);color:var(--white)}
.nav-group-toggle .ico{width:18px;text-align:center;font-size:14px;flex-shrink:0}
.nav-group-toggle .nav-label-text{flex:1}
.nav-chevron{font-size:10px;transition:transform .2s;opacity:.5}
.nav-group-toggle.open .nav-chevron{transform:rotate(90deg);opacity:1}
.nav-sub{overflow:hidden;max-height:0;transition:max-height .25s ease}
.nav-sub.open{max-height:200px}
.nav-sub-item{display:flex;align-items:center;gap:8px;padding:7px 12px 7px 40px;border-radius:var(--radius-sm);font-size:12.5px;color:rgba(255,255,255,.45);cursor:pointer;transition:all .2s;text-decoration:none;margin-bottom:1px}
.nav-sub-item:hover{background:rgba(255,255,255,.06);color:var(--white)}
.nav-sub-item.active{background:rgba(42,92,255,.2);color:#7fa3ff}
.sidebar-bottom{padding:16px 12px;border-top:1px solid rgba(255,255,255,.08)}
.status-pill{display:flex;align-items:center;gap:8px;padding:10px 12px;background:rgba(255,255,255,.05);border-radius:var(--radius-sm);font-size:12px;color:rgba(255,255,255,.5)}
.pulse-dot{width:7px;height:7px;border-radius:50%;background:var(--success);animation:pulse 2s infinite;flex-shrink:0}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}

.main{display:flex;flex-direction:column;min-height:100vh;overflow:hidden}
.topbar{background:var(--white);border-bottom:1px solid var(--surface-3);padding:0 32px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:10;gap:12px}
.topbar-left{display:flex;align-items:center;gap:12px}
.hamburger{display:none;background:none;border:1px solid var(--surface-3);border-radius:var(--radius-sm);padding:6px 9px;cursor:pointer;font-size:16px;line-height:1;color:var(--ink)}
.breadcrumb{font-size:13px;color:var(--ink-3)}
.breadcrumb span{color:var(--ink);font-weight:500}
.topbar-actions{display:flex;gap:8px;align-items:center;flex-shrink:0}

.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:var(--radius-sm);font-size:13px;font-weight:500;cursor:pointer;border:none;font-family:'DM Sans',sans-serif;transition:all .2s;white-space:nowrap;text-decoration:none}
.btn-outline{background:transparent;color:var(--ink);border:1px solid var(--surface-3)}
.btn-outline:hover{border-color:var(--ink-4);background:var(--surface)}
.btn-primary{background:var(--accent);color:#fff}
.btn-primary:hover{background:#1a4cef;transform:translateY(-1px);box-shadow:0 4px 16px rgba(42,92,255,.35)}
.btn:disabled{opacity:.55;cursor:not-allowed;transform:none!important;box-shadow:none!important}
.btn-sm{padding:6px 12px;font-size:12px}

.content{flex:1;padding:28px 32px}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap}
.page-title{font-family:'Instrument Serif',serif;font-size:26px;letter-spacing:-.02em;margin-bottom:4px}
.page-sub{font-size:13.5px;color:var(--ink-3)}

.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
.stat-card{background:var(--white);border:1px solid var(--surface-3);border-radius:var(--radius);padding:16px 18px;box-shadow:var(--shadow)}
.stat-label{font-size:11.5px;color:var(--ink-3);font-weight:500;letter-spacing:.03em;margin-bottom:6px}
.stat-value{font-family:'Instrument Serif',serif;font-size:28px;letter-spacing:-.02em;color:var(--ink)}
.stat-delta{font-size:11.5px;margin-top:4px}
.delta-green{color:var(--success)}.delta-warn{color:var(--warn)}.delta-gray{color:var(--ink-3)}

.toolbar{display:flex;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap}
.search-wrap{position:relative;flex:1;min-width:200px;max-width:300px}
.search-wrap input{width:100%;padding:8px 12px 8px 36px;border:1px solid var(--surface-3);border-radius:var(--radius-sm);font-size:13px;font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--white);outline:none;transition:border-color .2s}
.search-wrap input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(42,92,255,.1)}
.search-ico{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--ink-3);font-size:14px;pointer-events:none}
.filter-sel{padding:8px 12px;border:1px solid var(--surface-3);border-radius:var(--radius-sm);font-size:13px;font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--white);outline:none;cursor:pointer;transition:border-color .2s}
.filter-sel:focus{border-color:var(--accent)}
.toolbar-right{margin-left:auto;display:flex;gap:8px;align-items:center}
.count-badge{font-size:12px;color:var(--ink-3);white-space:nowrap}

.table-card{background:var(--white);border:1px solid var(--surface-3);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)}
.table-scroll{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px;min-width:780px}
thead th{background:var(--surface);font-size:11px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:var(--ink-3);padding:10px 16px;text-align:left;border-bottom:1px solid var(--surface-3);white-space:nowrap}
thead th a{color:inherit;text-decoration:none;display:inline-flex;align-items:center;gap:4px}
thead th a:hover{color:var(--ink-2)}
thead th.sorted a{color:var(--accent)}
tbody tr{border-bottom:1px solid var(--surface-2);transition:background .12s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:rgba(42,92,255,.018)}
tbody td{padding:12px 16px;vertical-align:middle}

.course-cell{display:flex;align-items:center;gap:10px}
.course-thumb{width:38px;height:28px;border-radius:5px;background:var(--surface-2);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;overflow:hidden}
.course-thumb img{width:100%;height:100%;object-fit:cover}
.course-name{font-size:13px;font-weight:500;color:var(--ink);line-height:1.3;max-width:190px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.course-cat{font-size:11.5px;color:var(--ink-3);margin-top:1px}

.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:100px;font-size:11.5px;font-weight:500;white-space:nowrap}
.badge-blue{background:var(--accent-soft);color:var(--accent)}
.badge-green{background:var(--success-soft);color:var(--success)}
.badge-orange{background:#fff4ed;color:#c2531a}
.badge-purple{background:#f3eeff;color:#6b3fcb}
.badge-gray{background:var(--surface-2);color:var(--ink-3)}
.badge-yellow{background:var(--warn-soft);color:#92600a}
.badge-red{background:var(--danger-soft);color:var(--danger)}

.seats-mini{min-width:80px}
.seats-mini-bar{height:5px;border-radius:3px;background:var(--surface-2);overflow:hidden;margin-bottom:3px}
.seats-mini-fill{height:100%;border-radius:3px;background:var(--accent);transition:width .4s}
.seats-mini-fill.warn{background:var(--warn)}
.seats-mini-fill.full{background:var(--danger)}
.seats-mini-label{font-size:11px;color:var(--ink-3)}

.toggle-wrap{display:flex;align-items:center;gap:8px}
.toggle-track{width:36px;height:20px;border-radius:100px;cursor:pointer;transition:background .2s;position:relative;flex-shrink:0;border:none;outline:none;padding:0;background:var(--surface-3)}
.toggle-track.is-active{background:var(--success)}
.toggle-track:focus{box-shadow:0 0 0 3px rgba(26,171,109,.2)}
.toggle-thumb{position:absolute;top:3px;left:3px;width:14px;height:14px;border-radius:50%;background:#fff;transition:left .2s;box-shadow:0 1px 3px rgba(0,0,0,.2);pointer-events:none}
.toggle-track.is-active .toggle-thumb{left:19px}
.toggle-label{font-size:12px;font-weight:500;min-width:52px}
.toggle-label.is-active{color:var(--success)}.toggle-label.inactive{color:var(--ink-3)}
.toggle-track.loading{opacity:.6;pointer-events:none}

.action-cell{display:flex;align-items:center;gap:6px}
.act-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:6px 12px;border-radius:6px;border:1px solid var(--surface-3);background:transparent;cursor:pointer;font-size:12px;font-weight:500;color:var(--ink-2);transition:all .15s;font-family:'DM Sans',sans-serif;text-decoration:none;white-space:nowrap}
.act-btn:hover{background:var(--accent-soft);border-color:rgba(42,92,255,.25);color:var(--accent)}

.price-final{font-weight:600;font-size:13px;color:var(--ink)}
.price-mrp{font-size:11px;color:var(--ink-4);text-decoration:line-through;margin-top:1px}

.pagination-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-top:1px solid var(--surface-2);flex-wrap:wrap;gap:10px}
.page-info{font-size:12.5px;color:var(--ink-3)}
.page-links{display:flex;gap:4px;align-items:center}
.page-links a,.page-links span{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;border:1px solid var(--surface-3);font-size:12.5px;color:var(--ink-2);text-decoration:none;transition:all .15s;font-family:'DM Sans',sans-serif}
.page-links a:hover{background:var(--surface);border-color:var(--surface-3)}
.page-links span.active{background:var(--accent);color:#fff;border-color:var(--accent)}
.page-links span.disabled{opacity:.35;cursor:default;pointer-events:none}

.empty-state{padding:56px 24px;text-align:center}
.empty-ico{font-size:40px;margin-bottom:12px}
.empty-title{font-size:16px;font-weight:500;color:var(--ink-2);margin-bottom:6px}
.empty-sub{font-size:13.5px;color:var(--ink-3)}

/* ── Edit Drawer ── */
.drawer-overlay{position:fixed;inset:0;background:rgba(13,15,20,.45);z-index:500;display:none;backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px)}
.drawer-overlay.open{display:block}
.drawer{position:fixed;top:0;right:-600px;width:600px;max-width:100vw;height:100vh;background:var(--white);z-index:501;transition:right .32s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;border-left:1px solid var(--surface-3);box-shadow:-8px 0 40px rgba(0,0,0,.1)}
.drawer.open{right:0}
.drawer-head{padding:16px 20px;border-bottom:1px solid var(--surface-2);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;gap:12px}
.drawer-title-wrap{display:flex;flex-direction:column;gap:2px;min-width:0}
.drawer-title{font-family:'Instrument Serif',serif;font-size:19px;letter-spacing:-.01em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.drawer-subtitle{font-size:11.5px;color:var(--ink-3);font-family:'DM Sans',sans-serif}
.drawer-close-btn{background:none;border:1px solid var(--surface-3);border-radius:6px;width:32px;height:32px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;color:var(--ink-3);transition:all .15s;flex-shrink:0}
.drawer-close-btn:hover{background:var(--surface);color:var(--ink)}

/* Drawer tabs */
.drawer-tabs{display:flex;gap:0;border-bottom:1px solid var(--surface-2);flex-shrink:0;overflow-x:auto;padding:0 20px;background:var(--surface)}
.drawer-tab{padding:10px 14px;font-size:12px;font-weight:500;color:var(--ink-3);cursor:pointer;border-bottom:2px solid transparent;white-space:nowrap;transition:all .15s;border-top:none;border-left:none;border-right:none;background:none;font-family:'DM Sans',sans-serif}
.drawer-tab:hover{color:var(--ink-2)}
.drawer-tab.active{color:var(--accent);border-bottom-color:var(--accent)}

.drawer-body{flex:1;overflow-y:auto;padding:0}
.drawer-tab-panel{display:none;padding:20px}
.drawer-tab-panel.active{display:block}

/* Drawer sections */
.dsec{margin-bottom:20px}
.dsec-title{font-size:10px;font-weight:600;letter-spacing:.09em;text-transform:uppercase;color:var(--ink-4);margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid var(--surface-2)}

/* Drawer grids */
.dg2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.dg3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px}
.dg1{display:grid;grid-template-columns:1fr;gap:12px}
.df{display:flex;flex-direction:column;gap:4px}
.df.full{grid-column:1/-1}
.df label{font-size:11.5px;font-weight:500;color:var(--ink-2);letter-spacing:.01em}
.df input,.df select,.df textarea{padding:8px 12px;border:1.5px solid var(--surface-3);border-radius:var(--radius-sm);font-size:13px;color:var(--ink);background:var(--white);font-family:'DM Sans',sans-serif;outline:none;width:100%;transition:border-color .2s,box-shadow .2s}
.df input:focus,.df select:focus,.df textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(42,92,255,.1)}
.df textarea{resize:vertical;min-height:68px;line-height:1.5}
.df .hint{font-size:11px;color:var(--ink-4);margin-top:2px}
.df input[readonly]{background:var(--surface);color:var(--ink-3);cursor:default}
.req{color:var(--accent-2);margin-left:2px}

/* Drawer mode cards */
.d-mode-row{display:flex;gap:8px}
.d-mode-card{flex:1;padding:10px 12px;border:1.5px solid var(--surface-3);border-radius:var(--radius-sm);cursor:pointer;text-align:center;transition:all .2s}
.d-mode-card:hover{border-color:var(--accent)}
.d-mode-card.on{border-color:var(--accent);background:var(--accent-soft)}
.d-mode-card .mc-ico{font-size:18px;margin-bottom:4px}
.d-mode-card .mc-label{font-size:12px;font-weight:600;color:var(--ink-2)}
.d-mode-card.on .mc-label{color:var(--accent)}

/* Drawer pills */
.d-pill-group{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}
.d-pill{padding:5px 12px;border-radius:100px;border:1.5px solid var(--surface-3);font-size:12px;font-weight:500;cursor:pointer;color:var(--ink-2);background:var(--white);transition:all .2s;user-select:none}
.d-pill:hover{border-color:var(--accent);color:var(--accent)}
.d-pill.on{background:var(--accent);color:#fff;border-color:var(--accent)}

/* Seats bar */
.d-seats-bar-wrap{margin-top:10px}
.d-seats-info{display:flex;justify-content:space-between;font-size:12px;color:var(--ink-3);margin-bottom:5px}
.d-seats-bar{height:6px;border-radius:3px;background:var(--surface-2);overflow:hidden}
.d-seats-fill{height:100%;border-radius:3px;background:var(--accent);transition:width .4s}
.d-seats-fill.warn{background:var(--warn)}
.d-seats-fill.full{background:var(--danger)}

/* Price preview */
.d-price-preview{background:linear-gradient(135deg,#0d0f14 0%,#1e2235 100%);border-radius:10px;padding:14px 16px;margin-top:10px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.pmp-final{font-family:'Instrument Serif',serif;font-size:22px;color:#fff}
.pmp-mrp{font-size:13px;color:rgba(255,255,255,.4);text-decoration:line-through}
.pmp-save{font-size:11px;font-weight:600;background:rgba(26,171,109,.2);color:#4ade9c;padding:2px 9px;border-radius:100px}
.pmp-cycle{font-size:11.5px;color:rgba(255,255,255,.35)}

/* Tags */
.d-tag-chips{display:flex;flex-wrap:wrap;gap:5px;margin-top:6px}
.d-tag-chip{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;background:var(--accent-soft);color:var(--accent);border-radius:100px;font-size:11.5px;font-weight:500}
.d-tag-chip button{background:none;border:none;cursor:pointer;color:var(--accent);font-size:13px;line-height:1;padding:0}

/* Learnings */
.d-learning-row{display:flex;gap:8px;align-items:center;margin-bottom:8px}
.d-learning-row input{flex:1;padding:8px 12px;border:1.5px solid var(--surface-3);border-radius:var(--radius-sm);font-size:13px;color:var(--ink);font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s}
.d-learning-row input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(42,92,255,.1)}
.d-learning-row button{background:none;border:1px solid var(--surface-3);border-radius:6px;padding:5px 8px;cursor:pointer;color:var(--danger);font-size:14px;flex-shrink:0;transition:all .2s}
.d-learning-row button:hover{background:rgba(239,68,68,.05);border-color:var(--danger)}
.add-d-btn{display:inline-flex;align-items:center;gap:5px;font-size:12.5px;font-weight:500;color:var(--accent);cursor:pointer;padding:5px 0;background:none;border:none;font-family:'DM Sans',sans-serif}
.add-d-btn:hover{text-decoration:underline}

/* Batches */
.d-batch-block{background:var(--surface);border:1px solid var(--surface-3);border-radius:var(--radius-sm);padding:14px;margin-bottom:10px}
.d-batch-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.d-batch-title{font-size:12.5px;font-weight:600;color:var(--ink-2)}
.d-remove-batch{background:none;border:none;color:var(--danger);cursor:pointer;font-size:12px;font-weight:500;font-family:'DM Sans',sans-serif}

/* Thumbnail preview */
.d-upload-area{border:2px dashed var(--surface-3);border-radius:var(--radius-sm);padding:20px;text-align:center;cursor:pointer;transition:all .2s}
.d-upload-area:hover{border-color:var(--accent);background:var(--accent-soft)}
.d-upload-preview{width:100%;height:100px;object-fit:cover;border-radius:var(--radius-sm);margin-top:8px;display:none}

.drawer-foot{padding:14px 20px;border-top:1px solid var(--surface-2);display:flex;gap:10px;flex-shrink:0;background:var(--surface)}

.btn-spinner{width:14px;height:14px;border-radius:50%;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;animation:spin .7s linear infinite;flex-shrink:0}
@keyframes spin{to{transform:rotate(360deg)}}

@media(max-width:900px){
  .shell{grid-template-columns:1fr}
  .sidebar{position:fixed;top:0;left:0;height:100vh;width:var(--sidebar-width);transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .topbar{padding:0 16px}
  .hamburger{display:flex;align-items:center;justify-content:center}
  .content{padding:18px 14px}
  .stats-row{grid-template-columns:1fr 1fr}
  .drawer{width:100%;right:-100%}
  .drawer.open{right:0}
  .topbar-actions .btn-outline{display:none}
  .dg2,.dg3{grid-template-columns:1fr}
}
@media(max-width:480px){
  .stats-row{grid-template-columns:1fr 1fr}
  .stat-value{font-size:22px}
  .toolbar{flex-wrap:wrap}
  .search-wrap{max-width:100%;flex:1 1 100%}
  .d-mode-row{flex-wrap:wrap}
}
</style>
</head>
<body>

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
    <div class="nav-label">Courses</div>
    <div class="nav-group">
      <button class="nav-group-toggle" onclick="toggleNavGroup('courses-sub',this)" type="button">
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
      <button class="nav-group-toggle" onclick="toggleNavGroup('school-sub',this)" type="button">
        <span class="ico">🏫</span>
        <span class="nav-label-text">Schools</span>
        <span class="nav-chevron">▶</span>
      </button>
      <div class="nav-sub" id="school-sub">
        <a href="{{ route('admin.schools.create') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.create') ? 'active' : '' }}">Add School</a>
        <a href="{{ route('admin.schools.index') }}" class="nav-sub-item {{ request()->routeIs('admin.schools.index') ? 'active' : '' }}">Manage Schools</a>
      </div>
    </div>
  </nav>
  <div class="sidebar-bottom">
    <div class="status-pill">
      <div class="pulse-dot"></div>
      {{ $courses->where('status','active')->count() }} active course{{ $courses->where('status','active')->count() != 1 ? 's' : '' }}
    </div>
  </div>
</aside>

{{-- ══════ MAIN ══════ --}}
<div class="main">
  <div class="topbar">
    <div class="topbar-left">
      <button class="hamburger" onclick="openSidebar()" type="button">☰</button>
      <div class="breadcrumb">Courses → <span>Manage Courses</span></div>
    </div>
    <div class="topbar-actions">
      <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>
  </div>

  <div class="content">

    @if(session('success'))
    <script>
      document.addEventListener('DOMContentLoaded',()=>Swal.fire({toast:true,position:'top-end',icon:'success',title:'{{ addslashes(session('success')) }}',showConfirmButton:false,timer:3500,timerProgressBar:true}));
    </script>
    @endif
    @if(session('error'))
    <script>
      document.addEventListener('DOMContentLoaded',()=>Swal.fire({toast:true,position:'top-end',icon:'error',title:'{{ addslashes(session('error')) }}',showConfirmButton:false,timer:4000}));
    </script>
    @endif

    <div class="page-header">
      <div>
        <div class="page-title">All Courses</div>
        <div class="page-sub">{{ $totalCount }} course{{ $totalCount != 1 ? 's' : '' }} in catalogue</div>
      </div>
    </div>

    {{-- Stats --}}
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total Courses</div>
        <div class="stat-value">{{ $totalCount }}</div>
        <div class="stat-delta delta-gray">All catalogue</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Active / Published</div>
        <div class="stat-value">{{ $activeCount }}</div>
        <div class="stat-delta delta-green">Running live</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Draft / Paused</div>
        <div class="stat-value">{{ $draftCount }}</div>
        <div class="stat-delta delta-warn">Needs attention</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Total Enrolled</div>
        <div class="stat-value">{{ number_format($totalEnrolled) }}</div>
        <div class="stat-delta delta-green">Across all courses</div>
      </div>
    </div>

    {{-- Toolbar --}}
    <form method="GET" action="{{ route('admin.courses.index') }}" id="filter-form">
      <div class="toolbar">
        <div class="search-wrap">
          <span class="search-ico">🔍</span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Search courses, tutors…" autocomplete="off" oninput="debounceSubmit()"/>
        </div>
        <select class="filter-sel" name="mode" onchange="document.getElementById('filter-form').submit()">
          <option value="">All Modes</option>
          <option value="online"   {{ request('mode') === 'online'  ? 'selected' : '' }}>💻 Online</option>
          <option value="offline"  {{ request('mode') === 'offline' ? 'selected' : '' }}>🏫 Offline</option>
          <option value="hybrid"   {{ request('mode') === 'hybrid'  ? 'selected' : '' }}>🔀 Hybrid</option>
        </select>
        <select class="filter-sel" name="category" onchange="document.getElementById('filter-form').submit()">
          <option value="">All Categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
        <select class="filter-sel" name="status" onchange="document.getElementById('filter-form').submit()">
          <option value="">All Statuses</option>
          <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>🟢 Active</option>
          <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>📝 Draft</option>
          <option value="paused"    {{ request('status') === 'paused'    ? 'selected' : '' }}>⏸ Paused</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>✅ Completed</option>
        </select>
        <input type="hidden" name="sort"      value="{{ request('sort','created_at') }}"/>
        <input type="hidden" name="direction" value="{{ request('direction','desc') }}"/>
        @if(request()->hasAny(['q','mode','category','status']))
          <a href="{{ route('admin.courses.index') }}" class="btn btn-outline btn-sm">✕ Clear</a>
        @endif
        <div class="toolbar-right">
          <span class="count-badge">{{ $courses->total() }} result{{ $courses->total() != 1 ? 's' : '' }}</span>
        </div>
      </div>
    </form>

    {{-- Table --}}
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th class="{{ request('sort') === 'name' ? 'sorted' : '' }}">
                <a href="{{ route('admin.courses.index', array_merge(request()->query(), ['sort'=>'name','direction'=>request('sort')==='name' && request('direction')==='asc' ? 'desc' : 'asc'])) }}">
                  Course @if(request('sort') === 'name') {{ request('direction') === 'asc' ? '↑' : '↓' }} @else <span style="opacity:.3">↕</span> @endif
                </a>
              </th>
              <th>Mode</th>
              <th class="{{ request('sort') === 'tutor_name' ? 'sorted' : '' }}">
                <a href="{{ route('admin.courses.index', array_merge(request()->query(), ['sort'=>'tutor_name','direction'=>request('sort')==='tutor_name' && request('direction')==='asc' ? 'desc' : 'asc'])) }}">
                  Tutor @if(request('sort') === 'tutor_name') {{ request('direction') === 'asc' ? '↑' : '↓' }} @else <span style="opacity:.3">↕</span> @endif
                </a>
              </th>
              <th class="{{ request('sort') === 'mrp' ? 'sorted' : '' }}">
                <a href="{{ route('admin.courses.index', array_merge(request()->query(), ['sort'=>'mrp','direction'=>request('sort')==='mrp' && request('direction')==='asc' ? 'desc' : 'asc'])) }}">
                  MRP @if(request('sort') === 'mrp') {{ request('direction') === 'asc' ? '↑' : '↓' }} @else <span style="opacity:.3">↕</span> @endif
                </a>
              </th>
              <th>Seats</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($courses as $course)
            @php
              $final = $course->mrp - ($course->mrp * ($course->discount_percent ?? 0) / 100);
              $pct   = $course->total_seats ? min(100, round($course->filled_seats / $course->total_seats * 100)) : 0;
              $fillCls = $pct >= 100 ? 'full' : ($pct >= 80 ? 'warn' : '');
              $isActive = $course->status === 'active';
              $modeMap  = ['online'=>'badge-blue','offline'=>'badge-orange','hybrid'=>'badge-purple'];
              $modeBadge = $modeMap[$course->mode] ?? 'badge-gray';
              $catIco = ['academic'=>'📚','hobby'=>'🎸','sports'=>'⚽','language'=>'🗣️','special'=>'⭐'][$course->category] ?? '📋';
            @endphp
            <tr id="row-{{ $course->id }}">
              <td>
                <div class="course-cell">
                  <div class="course-thumb">
                    @if($course->thumbnail)
                      <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->name }}"/>
                    @else
                      {{ $catIco }}
                    @endif
                  </div>
                  <div>
                    <div class="course-name" title="{{ $course->name }}">{{ $course->name }}</div>
                    <div class="course-cat">{{ $course->category }}{{ $course->sub_category ? ' · '.$course->sub_category : '' }}</div>
                  </div>
                </div>
              </td>
              <td><span class="badge {{ $modeBadge }}">{{ ucfirst($course->mode) }}</span></td>
              <td style="font-size:12.5px;color:var(--ink-2)">
                {{ optional($course->tutor)->name ?? '—' }}
                @if($course->coTutor)<div style="font-size:11px;color:var(--ink-4)">+ {{ $course->coTutor->name }}</div>@endif
              </td>
              <td>
                <div class="price-final">₹{{ number_format($final,0) }}</div>
                @if(($course->discount_percent ?? 0) > 0)<div class="price-mrp">₹{{ number_format($course->mrp,0) }}</div>@endif
              </td>
              <td>
                <div class="seats-mini">
                  <div class="seats-mini-bar"><div class="seats-mini-fill {{ $fillCls }}" style="width:{{ $pct }}%"></div></div>
                  <div class="seats-mini-label">{{ $course->filled_seats ?? 0 }}/{{ $course->total_seats ?? '—' }} · {{ $pct }}%</div>
                </div>
              </td>
              <td>
                <div class="toggle-wrap">
                  <button class="toggle-track {{ $isActive ? 'is-active' : '' }}" id="toggle-{{ $course->id }}" onclick="toggleStatus({{ $course->id }}, this)" title="{{ $isActive ? 'Click to deactivate' : 'Click to activate' }}" type="button">
                    <div class="toggle-thumb"></div>
                  </button>
                  <span class="toggle-label {{ $isActive ? 'is-active' : 'inactive' }}" id="toggle-label-{{ $course->id }}">{{ ucfirst($course->status) }}</span>
                </div>
              </td>
              <td>
                <div class="action-cell">
                  <button class="act-btn" onclick="openEdit({{ $course->id }})" type="button">✏️ Edit</button>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7">
                <div class="empty-state">
                  <div class="empty-ico">🎓</div>
                  <div class="empty-title">No courses found</div>
                  <div class="empty-sub">
                    @if(request()->hasAny(['q','mode','category','status']))
                      Try adjusting your filters or <a href="{{ route('admin.courses.index') }}" style="color:var(--accent)">clear all filters</a>.
                    @else
                      <a href="{{ route('admin.courses.create') }}" style="color:var(--accent)">Create your first course →</a>
                    @endif
                  </div>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($courses->hasPages())
      <div class="pagination-wrap">
        <span class="page-info">Showing {{ $courses->firstItem() }}–{{ $courses->lastItem() }} of {{ $courses->total() }}</span>
        <div class="page-links">
          @if($courses->onFirstPage())
            <span class="disabled">‹</span>
          @else
            <a href="{{ $courses->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}">‹</a>
          @endif
          @foreach($courses->getUrlRange(max(1,$courses->currentPage()-2), min($courses->lastPage(),$courses->currentPage()+2)) as $page => $url)
            @if($page === $courses->currentPage())
              <span class="active">{{ $page }}</span>
            @else
              <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}">{{ $page }}</a>
            @endif
          @endforeach
          @if($courses->hasMorePages())
            <a href="{{ $courses->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}">›</a>
          @else
            <span class="disabled">›</span>
          @endif
        </div>
      </div>
      @endif
    </div>

  </div>{{-- /content --}}
</div>{{-- /main --}}
</div>{{-- /shell --}}

{{-- ══ EDIT DRAWER ══ --}}
<div class="drawer-overlay" id="drawer-overlay" onclick="closeDrawer()"></div>
<div class="drawer" id="edit-drawer">
  <div class="drawer-head">
    <div class="drawer-title-wrap">
      <div class="drawer-title">Edit Course</div>
      <div class="drawer-subtitle" id="drawer-subtitle">Loading…</div>
    </div>
    <button class="drawer-close-btn" onclick="closeDrawer()" type="button">✕</button>
  </div>

  <div class="drawer-tabs" id="drawer-tabs">
    <button class="drawer-tab active" onclick="switchTab(0)" type="button">📋 Basic</button>
    <button class="drawer-tab" onclick="switchTab(1)" type="button">💰 Pricing</button>
    <button class="drawer-tab" onclick="switchTab(2)" type="button">📅 Schedule</button>
    <button class="drawer-tab" onclick="switchTab(3)" type="button">👤 Tutor & Media</button>
    <button class="drawer-tab" onclick="switchTab(4)" type="button">⚙️ Settings</button>
    <button class="drawer-tab" onclick="switchTab(5)" type="button">✅ Extras</button>
  </div>

  <div class="drawer-body" id="drawer-body">
    <div style="display:flex;align-items:center;justify-content:center;height:200px;color:var(--ink-3);font-size:13.5px">Loading course data…</div>
  </div>

  <div class="drawer-foot">
    <button class="btn btn-primary" id="drawer-save-btn" onclick="saveEdit()" style="flex:1;justify-content:center" type="button">💾 Save Changes</button>
    <button class="btn btn-outline" onclick="closeDrawer()" type="button">Cancel</button>
  </div>
</div>

{{-- ══ Pass server-side data to JS ══ --}}
{{-- Tutors and schools are injected as JSON so JS can build selects dynamically --}}
<script>
  // Passed from controller — used to build tutor/school dropdowns in the drawer
  const SERVER_TUTORS  = @json($tutors  ?? []);
  const SERVER_SCHOOLS = @json($schools ?? []);
</script>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

/* ── Sidebar ── */
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('sidebar-overlay').classList.add('show');document.body.style.overflow='hidden'}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebar-overlay').classList.remove('show');document.body.style.overflow=''}
function toggleNavGroup(id,btn){
  const sub=document.getElementById(id);
  const open=sub.classList.toggle('open');
  btn.classList.toggle('open',open);
}
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('.nav-sub').forEach(sub=>{
    if(sub.querySelector('.active')){sub.classList.add('open');sub.previousElementSibling?.classList.add('open')}
  });
});

/* ── Search debounce ── */
let debTimer;
function debounceSubmit(){clearTimeout(debTimer);debTimer=setTimeout(()=>document.getElementById('filter-form').submit(),500)}

/* ── Status toggle ── */
async function toggleStatus(id,btn){
  btn.classList.add('loading');
  const label=document.getElementById('toggle-label-'+id);
  try{
    const res=await fetch(`/admin/courses/${id}/toggle`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'}});
    const data=await res.json();
    if(!res.ok) throw new Error(data.message||'Failed');
    const isActive=data.status==='active';
    btn.classList.toggle('is-active',isActive);
    label.textContent=data.status.charAt(0).toUpperCase()+data.status.slice(1);
    label.className='toggle-label '+(isActive?'is-active':'inactive');
    btn.title=isActive?'Click to deactivate':'Click to activate';
    showToast(isActive?'Course published ✓':'Course deactivated',isActive?'success':'info');
  }catch(e){showToast(e.message||'Something went wrong','error')}
  btn.classList.remove('loading');
}

/* ═══ SUBCATEGORY & CATEGORY DATA ═══ */
const subcats = {
  academic: ['Mathematics','Science','Physics','Chemistry','Biology','English','Hindi','Odia','Social Studies','IT / Computer'],
  hobby:    ['Guitar','Violin','Piano','Ukulele','Drawing & Art','Painting','Dance','Chess','Robotics','Photography'],
  special:  ['3D Game Development','Public Speaking','Futurepreneur','Leadership','Coding / Python'],
  language: ['English Speaking','Hindi','Odia','Sanskrit','French','German'],
  sports:   ['Cricket','Football','Basketball','Swimming','Yoga','Karate']
};
const catLabels = {
  academic:'📚 Academic / Tuition',
  hobby:'🎸 Hobby & Skill',
  special:'⭐ Special Program',
  language:'🗣️ Language',
  sports:'⚽ Sports & Fitness'
};
const cycleLabels={monthly:'/ month',quarterly:'/ quarter',half_yearly:'/ half year',yearly:'/ year',one_time:'one time'};

/* ── Helper: build <option> list from an array, marking the selected value ── */
function buildOptions(arr, selectedVal, valueFn, labelFn) {
  return arr.map(item => {
    const v = valueFn(item);
    const l = labelFn(item);
    const sel = String(v) === String(selectedVal) ? ' selected' : '';
    return `<option value="${esc(v)}"${sel}>${esc(l)}</option>`;
  }).join('');
}

/* ── Helper: setSelectValue — safely set a <select> value after it's in the DOM ── */
function setSelectValue(id, val) {
  const el = document.getElementById(id);
  if (!el || val == null || val === '') return;
  el.value = String(val);
  // If no option matched, value stays ''. That's fine — no extra work needed.
}

/* ═══ TAB SYSTEM ═══ */
let activeTab = 0;
function switchTab(idx){
  activeTab = idx;
  document.querySelectorAll('.drawer-tab').forEach((t,i)=>t.classList.toggle('active',i===idx));
  document.querySelectorAll('.drawer-tab-panel').forEach((p,i)=>p.classList.toggle('active',i===idx));
}

/* ═══ OPEN EDIT DRAWER ═══ */
let editingId = null;
let editTags  = [];
let editBatchIndex = 0;

async function openEdit(id){
  editingId = id;
  activeTab = 0;
  document.getElementById('drawer-subtitle').textContent = 'Loading…';
  document.getElementById('drawer-body').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:200px;color:var(--ink-3);font-size:13.5px">Loading…</div>';
  document.getElementById('drawer-overlay').classList.add('open');
  document.getElementById('edit-drawer').classList.add('open');
  document.querySelectorAll('.drawer-tab').forEach((t,i)=>t.classList.toggle('active',i===0));
  try{
    const res = await fetch(`/admin/courses/${id}/edit-data`,{headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}});
    const d   = await res.json();
    if(!res.ok) throw new Error(d.message||'Failed to load');
    document.getElementById('drawer-subtitle').textContent = d.name;
    renderAllTabs(d);
    switchTab(0);
  }catch(e){
    document.getElementById('drawer-body').innerHTML = `<div style="padding:24px;color:var(--danger);font-size:13px">⚠ ${e.message}</div>`;
  }
}

/* ═══ RENDER ALL TABS ═══ */
function renderAllTabs(d){
  const cat = (d.category||'').toLowerCase();
  const sub = d.sub_category||'';
  editTags  = Array.isArray(d.tags) ? d.tags.filter(Boolean) : (d.tags ? d.tags.split(',').map(t=>t.trim()).filter(Boolean) : []);
  editBatchIndex = (d.batches||[]).length;

  /* ── Build tutor options ── */
  const tutorOpts  = `<option value="">Select tutor</option>`
    + buildOptions(SERVER_TUTORS,  d.tutor_id,    t=>t.id, t=>t.name);
  const coTutorOpts= `<option value="">None</option>`
    + buildOptions(SERVER_TUTORS,  d.co_tutor_id, t=>t.id, t=>t.name);
  const schoolOpts = `<option value="">None</option>`
    + buildOptions(SERVER_SCHOOLS, d.school_id,   s=>s.id, s=>s.name);

  /* ── Build class_from / class_to options ── */
  const classFromList = ['Nursery / Pre-K','Class 1','Class 2','Class 3','Class 4','Class 5','Class 6','Class 7','Class 8','Class 9','Class 10','Class 11','Class 12'];
  const classToList   = ['Class 5','Class 8','Class 10','Class 12','Any'];

  const classFromOpts = `<option value="">Select</option>`
    + classFromList.map(c=>`<option value="${esc(c)}"${d.class_from===c?' selected':''}>${esc(c)}</option>`).join('');
  const classToOpts   = `<option value="">Select</option>`
    + classToList.map(c=>`<option value="${esc(c)}"${d.class_to===c?' selected':''}>${esc(c)}</option>`).join('');

  /* ── Build language options ── */
  const langList = ['Hindi + English','English only','Hindi only','Odia','Bilingual'];
  const langOpts = `<option value="">Select</option>`
    + langList.map(l=>`<option value="${esc(l)}"${d.language===l?' selected':''}>${esc(l)}</option>`).join('');

  /* ── Build platform options ── */
  const platformList = ['Zoom','Google Meet','Microsoft Teams','EmoIntel App','WhatsApp Group','YouTube Live'];
  const platformOpts = `<option value="">Select</option>`
    + platformList.map(p=>`<option value="${esc(p)}"${d.platform===p?' selected':''}>${esc(p)}</option>`).join('');

  /* ── Build billing cycle options ── */
  const billingList = ['monthly','quarterly','half_yearly','yearly','one_time'];
  const billingOpts = billingList.map(b=>`<option value="${b}"${d.billing_cycle===b?' selected':''}>${b.replace(/_/g,' ')}</option>`).join('');

  /* ── Build category + subcat options ── */
  const catOpts = `<option value="">Select</option>`
    + Object.entries(catLabels).map(([v,l])=>`<option value="${v}"${cat===v?' selected':''}>${l}</option>`).join('');
  const subcatOpts = `<option value="">Select</option>`
    + (subcats[cat]||[]).map(s=>`<option value="${esc(s)}"${sub===s?' selected':''}>${esc(s)}</option>`).join('');

  /* ── material_included ── */
  const matSelected1 = (d.material_included==1||d.material_included===true) ? ' selected' : '';
  const matSelected0 = (d.material_included==0 && d.material_included!==null && d.material_included!==undefined && !d.material_included) ? ' selected' : '';

  /* ── is_recorded ── */
  const recSelected1 = (d.is_recorded==1||d.is_recorded===true) ? ' selected' : '';
  const recSelected0 = (d.is_recorded==0 && d.is_recorded!==null && !d.is_recorded) ? ' selected' : '';

  /* ── status ── */
  const statuses = ['active','draft','paused','completed'];
  const statusOpts = statuses.map(s=>`<option value="${s}"${d.status===s?' selected':''}>${{active:'🟢 Active',draft:'📝 Draft',paused:'⏸ Paused',completed:'✅ Completed'}[s]}</option>`).join('');

  document.getElementById('drawer-body').innerHTML = `
    <!-- TAB 0: BASIC INFO -->
    <div class="drawer-tab-panel active" id="dtab-0">
      <div class="dsec">
        <div class="dsec-title">Delivery Mode</div>
        <input type="hidden" id="d-mode-val" value="${esc(d.mode||'online')}"/>
        <div class="d-mode-row">
          <div class="d-mode-card ${(d.mode||'online')==='online'?'on':''}" onclick="dSetMode('online',this)">
            <div class="mc-ico">💻</div><div class="mc-label">Online</div>
          </div>
          <div class="d-mode-card ${d.mode==='offline'?'on':''}" onclick="dSetMode('offline',this)">
            <div class="mc-ico">🏫</div><div class="mc-label">Offline</div>
          </div>
          <div class="d-mode-card ${d.mode==='hybrid'?'on':''}" onclick="dSetMode('hybrid',this)">
            <div class="mc-ico">🔀</div><div class="mc-label">Hybrid</div>
          </div>
        </div>
      </div>

      <div class="dsec">
        <div class="dsec-title">Course Details</div>
        <div class="dg1">
          <div class="df">
            <label>Course Name <span class="req">*</span></label>
            <input type="text" id="d-name" value="${esc(d.name)}" maxlength="255"/>
          </div>
        </div>
        <div class="dg2" style="margin-top:12px">
          <div class="df">
            <label>Category</label>
            <select id="d-cat" onchange="dUpdateSubcat()">${catOpts}</select>
          </div>
          <div class="df">
            <label>Sub-category</label>
            <select id="d-subcat">${subcatOpts}</select>
          </div>
        </div>
        <div class="dg2" style="margin-top:12px">
          <div class="df">
            <label>Session Type</label>
            <input type="hidden" id="d-session-type" value="${esc(d.session_type||'group')}"/>
            <div class="d-pill-group">
              <span class="d-pill ${(d.session_type||'group')==='group'?'on':''}" onclick="dSetPill(this,'d-session-type','group')">👥 Group</span>
              <span class="d-pill ${d.session_type==='personal'?'on':''}" onclick="dSetPill(this,'d-session-type','personal')">🎯 1-on-1</span>
            </div>
          </div>
          <div class="df">
            <label>Difficulty</label>
            <input type="hidden" id="d-difficulty" value="${esc(d.difficulty||'beginner')}"/>
            <div class="d-pill-group">
              <span class="d-pill ${(d.difficulty||'beginner')==='beginner'?'on':''}" onclick="dSetPill(this,'d-difficulty','beginner')">🌱 Beginner</span>
              <span class="d-pill ${d.difficulty==='intermediate'?'on':''}" onclick="dSetPill(this,'d-difficulty','intermediate')">📈 Inter</span>
              <span class="d-pill ${d.difficulty==='advanced'?'on':''}" onclick="dSetPill(this,'d-difficulty','advanced')">🚀 Advanced</span>
            </div>
          </div>
        </div>
        <div class="df full" style="margin-top:12px">
          <label>Short Description</label>
          <textarea id="d-short-desc" maxlength="255" oninput="dCountChars(this,160)">${esc(d.short_description||'')}</textarea>
          <div style="display:flex;justify-content:space-between;margin-top:3px">
            <span class="hint">Shown on listing card</span>
            <span id="d-char-count" style="font-size:11px;color:var(--ink-4)">${(d.short_description||'').length} / 160</span>
          </div>
        </div>
        <div class="df full" style="margin-top:12px">
          <label>Full Description</label>
          <textarea id="d-desc" style="min-height:80px">${esc(d.description||'')}</textarea>
        </div>
        <div class="df full" style="margin-top:12px">
          <label>Search Tags</label>
          <input type="text" id="d-tag-input" placeholder="Type and press Enter or comma…" onkeydown="dAddTag(event)"/>
          <div class="d-tag-chips" id="d-tag-chips"></div>
        </div>
      </div>

      <div class="dsec">
        <div class="dsec-title">Age & Class Band</div>
        <div class="dg3">
          <div class="df">
            <label>Age From</label>
            <input type="number" id="d-age-from" value="${d.age_from||''}" min="2" max="25" oninput="dUpdateAgeBand()"/>
          </div>
          <div class="df">
            <label>Age To</label>
            <input type="number" id="d-age-to" value="${d.age_to||''}" min="2" max="25" oninput="dUpdateAgeBand()"/>
          </div>
          <div class="df">
            <label>Age Band (auto)</label>
            <input type="text" id="d-age-band" readonly value="${d.age_from&&d.age_to?d.age_from+'–'+d.age_to+' years':''}"/>
          </div>
          <div class="df">
            <label>Class From</label>
            <select id="d-class-from">${classFromOpts}</select>
          </div>
          <div class="df">
            <label>Class To</label>
            <select id="d-class-to">${classToOpts}</select>
          </div>
          <div class="df">
            <label>Class Band Label</label>
            <input type="text" id="d-class-band" value="${esc(d.class_band||'')}" maxlength="50"/>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 1: PRICING -->
    <div class="drawer-tab-panel" id="dtab-1">
      <div class="dsec">
        <div class="dsec-title">Fees & Billing</div>
        <div class="dg2">
          <div class="df">
            <label>MRP (₹) <span class="req">*</span></label>
            <input type="number" id="d-mrp" value="${d.mrp||''}" min="0" step="0.01" oninput="dCalcPrice()"/>
          </div>
          <div class="df">
            <label>Discount (%)</label>
            <input type="number" id="d-disc" value="${d.discount_percent||0}" min="0" max="100" oninput="dCalcPrice()"/>
          </div>
          <div class="df">
            <label>Billing Cycle <span class="req">*</span></label>
            <select id="d-billing" onchange="dCalcPrice()">${billingOpts}</select>
          </div>
          <div class="df">
            <label>Registration Fee (₹)</label>
            <input type="number" id="d-regfee" value="${d.registration_fee||0}" min="0" step="0.01"/>
            <span class="hint">One-time at enrollment</span>
          </div>
          <div class="df">
            <label>Study Material</label>
            <select id="d-material">
              <option value="1"${matSelected1}>✅ Included in fee</option>
              <option value="0"${matSelected0}>❌ Extra charge</option>
            </select>
          </div>
        </div>
        <div class="d-price-preview" id="d-price-preview">
          <span class="pmp-final" id="d-pmp-final">₹0</span>
          <span class="pmp-mrp"   id="d-pmp-mrp"></span>
          <span class="pmp-save"  id="d-pmp-save" style="display:none"></span>
          <span class="pmp-cycle" id="d-pmp-cycle">/ month</span>
        </div>
      </div>

      <div class="dsec">
        <div class="dsec-title">Seats & Availability</div>
        <div class="dg3">
          <div class="df">
            <label>Total Seats <span class="req">*</span></label>
            <input type="number" id="d-seats" value="${d.total_seats||''}" min="1" oninput="dUpdateSeats()"/>
          </div>
          <div class="df">
            <label>Seats Filled</label>
            <input type="number" id="d-filled" value="${d.filled_seats||0}" min="0" oninput="dUpdateSeats()"/>
          </div>
          <div class="df">
            <label>Min. Seats</label>
            <input type="number" id="d-min-seats" value="${d.min_seats||''}" min="1"/>
            <span class="hint">Batch won't run below this</span>
          </div>
        </div>
        <div class="d-seats-bar-wrap">
          <div class="d-seats-info">
            <span id="d-seats-label">— enrolled</span>
            <span id="d-seats-pct">0% filled</span>
          </div>
          <div class="d-seats-bar"><div class="d-seats-fill" id="d-seats-fill" style="width:0%"></div></div>
        </div>
      </div>
    </div>

    <!-- TAB 2: SCHEDULE -->
    <div class="drawer-tab-panel" id="dtab-2">
      <div class="dsec">
        <div class="dsec-title">Duration & Timing</div>
        <div class="dg3">
          <div class="df">
            <label>Duration Label</label>
            <input type="text" id="d-duration" value="${esc(d.duration_label||'')}" maxlength="50"/>
          </div>
          <div class="df">
            <label>Duration (months)</label>
            <input type="number" id="d-duration-months" value="${d.duration_months||''}" min="1"/>
          </div>
          <div class="df">
            <label>Classes / Week</label>
            <input type="number" id="d-classes-week" value="${d.classes_per_week||''}" min="1" max="7"/>
          </div>
          <div class="df">
            <label>Session Length</label>
            <input type="text" id="d-session-len" value="${esc(d.session_length||'')}" maxlength="50" placeholder="e.g. 90 minutes"/>
          </div>
          <div class="df">
            <label>Start Date</label>
            <input type="date" id="d-start" value="${d.start_date||''}"/>
            <span class="hint">Blank = rolling admission</span>
          </div>
          <div class="df">
            <label>End Date</label>
            <input type="date" id="d-end" value="${d.end_date||''}"/>
          </div>
          <div class="df">
            <label>Days of Week</label>
            <input type="text" id="d-days-week" value="${esc(d.days_of_week||'')}" maxlength="100" placeholder="Mon, Wed, Fri"/>
          </div>
          <div class="df">
            <label>Batch Timing</label>
            <input type="text" id="d-batch-timing" value="${esc(d.batch_timing||'')}" maxlength="100" placeholder="7:00 AM – 8:30 AM"/>
          </div>
          <div class="df">
            <label>Language</label>
            <select id="d-language">${langOpts}</select>
          </div>
        </div>
      </div>

      <div class="dsec" id="d-platform-section" style="${(d.mode||'online')==='offline'?'display:none':''}">
        <div class="dsec-title">Platform & Location</div>
        <div class="dg2">
          <div class="df">
            <label>Platform</label>
            <select id="d-platform">${platformOpts}</select>
          </div>
          <div class="df">
            <label>Recorded Sessions?</label>
            <select id="d-recorded">
              <option value="1"${recSelected1}>✅ Available after class</option>
              <option value="0"${recSelected0}>❌ Live only</option>
            </select>
          </div>
          <div class="df">
            <label>Centre Location</label>
            <input type="text" id="d-centre-loc" value="${esc(d.centre_location||'')}" maxlength="255"/>
          </div>
          <div class="df">
            <label>Centre Address</label>
            <input type="text" id="d-centre-addr" value="${esc(d.centre_address||'')}"/>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: TUTOR & MEDIA -->
    <div class="drawer-tab-panel" id="dtab-3">
      <div class="dsec">
        <div class="dsec-title">Tutor Assignment</div>
        <div class="dg2">
          <div class="df">
            <label>Primary Tutor <span class="req">*</span></label>
            <select id="d-tutor">${tutorOpts}</select>
          </div>
          <div class="df">
            <label>Co-Tutor (optional)</label>
            <select id="d-cotutor">${coTutorOpts}</select>
          </div>
          <div class="df">
            <label>Linked School</label>
            <select id="d-school">${schoolOpts}</select>
          </div>
        </div>
      </div>

      <div class="dsec">
        <div class="dsec-title">Media</div>
        <div class="dg2">
          <div class="df">
            <label>Thumbnail</label>
            <div class="d-upload-area" onclick="document.getElementById('d-thumb-input').click()">
              <input type="file" id="d-thumb-input" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none" onchange="dPreviewThumb(this)"/>
              <div id="d-upload-ico" style="font-size:24px;margin-bottom:6px">📷</div>
              <div style="font-size:12.5px;color:var(--ink-2)">Click to upload</div>
              <div style="font-size:11px;color:var(--ink-4);margin-top:3px">JPG/PNG/WebP · max 2MB</div>
            </div>
            ${d.thumbnail?`<img src="/storage/${d.thumbnail}" id="d-thumb-preview" style="width:100%;height:90px;object-fit:cover;border-radius:var(--radius-sm);margin-top:8px"/>`:``}
          </div>
          <div class="df" style="justify-content:flex-start">
            <label>Preview Video URL</label>
            <input type="url" id="d-video-url" value="${esc(d.preview_video_url||'')}" placeholder="https://youtube.com/watch?v=…" style="margin-top:4px"/>
            <span class="hint">Demo link on course detail page</span>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 4: SETTINGS -->
    <div class="drawer-tab-panel" id="dtab-4">
      <div class="dsec">
        <div class="dsec-title">Visibility & Badges</div>
        <div class="dg3">
          <div class="df">
            <label>Status <span class="req">*</span></label>
            <select id="d-status">${statusOpts}</select>
          </div>
          <div class="df">
            <label>Featured?</label>
            <select id="d-featured">
              <option value="0"${!d.is_featured?' selected':''}>No</option>
              <option value="1"${d.is_featured?' selected':''}>⭐ Yes — homepage</option>
            </select>
          </div>
          <div class="df">
            <label>Best Seller?</label>
            <select id="d-bestseller">
              <option value="0"${!d.is_best_seller?' selected':''}>No</option>
              <option value="1"${d.is_best_seller?' selected':''}>🔥 Yes — show badge</option>
            </select>
          </div>
          <div class="df">
            <label>Certificate?</label>
            <select id="d-cert">
              <option value="1"${d.certificate_provided?' selected':''}>✅ Yes</option>
              <option value="0"${!d.certificate_provided?' selected':''}>No</option>
            </select>
          </div>
          <div class="df">
            <label>EmoCoins on Enroll</label>
            <input type="number" id="d-coins" value="${d.emocoin_reward||0}" min="0"/>
            <span class="hint">Module 3 reward coins</span>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 5: EXTRAS (Learnings & Batches) -->
    <div class="drawer-tab-panel" id="dtab-5">
      <div class="dsec">
        <div class="dsec-title">What Students Will Learn</div>
        <div id="d-learnings-wrap">
          ${(d.learnings||[]).map(pt=>`
            <div class="d-learning-row">
              <input type="text" value="${esc(pt)}" maxlength="255" placeholder="e.g. Master algebraic equations"/>
              <button type="button" onclick="this.parentElement.remove()" title="Remove">✕</button>
            </div>`).join('')}
        </div>
        <button type="button" class="add-d-btn" onclick="dAddLearning()">+ Add learning point</button>
      </div>

      <div class="dsec">
        <div class="dsec-title">Batches</div>
        <div id="d-batches-wrap">
          ${(d.batches||[]).map((b,i)=>`
            <div class="d-batch-block" id="d-batch-${i}">
              <div class="d-batch-head">
                <span class="d-batch-title">Batch ${i+1}</span>
                <button type="button" class="d-remove-batch" onclick="document.getElementById('d-batch-${i}').remove()">Remove</button>
              </div>
              <div class="dg3">
                <div class="df"><label>Name</label><input type="text" class="db-name" value="${esc(b.batch_name||b.name||'')}" placeholder="Morning Batch"/></div>
                <div class="df"><label>Days</label><input type="text" class="db-days" value="${esc(b.days||'')}" placeholder="Mon, Wed, Fri"/></div>
                <div class="df"><label>Timing</label><input type="text" class="db-timing" value="${esc(b.timing||'')}" placeholder="7:00 AM – 8:30 AM"/></div>
                <div class="df"><label>Total Seats</label><input type="number" class="db-seats" value="${b.total_seats||''}" min="1"/></div>
                <div class="df"><label>Start Date</label><input type="date" class="db-start" value="${b.start_date||''}"/></div>
              </div>
            </div>`).join('')}
        </div>
        <button type="button" class="add-d-btn" onclick="dAddBatch()">+ Add batch</button>
      </div>
    </div>
  `;

  /* ── After HTML is in the DOM, init dynamic state ── */
  dRenderTags();
  dCalcPrice();
  dUpdateSeats();
}

/* ─ Mode cards ─ */
function dSetMode(m, el){
  document.querySelectorAll('.d-mode-card').forEach(c=>c.classList.remove('on'));
  el.classList.add('on');
  document.getElementById('d-mode-val').value = m;
  const ps = document.getElementById('d-platform-section');
  if(ps) ps.style.display = m==='offline' ? 'none' : 'block';
}

/* ─ Pills ─ */
function dSetPill(el, fieldId, value){
  el.closest('.d-pill-group').querySelectorAll('.d-pill').forEach(p=>p.classList.remove('on'));
  el.classList.add('on');
  document.getElementById(fieldId).value = value;
}

/* ─ Subcat ─ */
function dUpdateSubcat(){
  const cat = (document.getElementById('d-cat')?.value||'').toLowerCase();
  const sel = document.getElementById('d-subcat');
  if(!sel) return;
  sel.innerHTML = '<option value="">Select</option>' +
    (subcats[cat]||[]).map(s=>`<option value="${esc(s)}">${esc(s)}</option>`).join('');
}

/* ─ Age band ─ */
function dUpdateAgeBand(){
  const a = document.getElementById('d-age-from')?.value;
  const b = document.getElementById('d-age-to')?.value;
  const el= document.getElementById('d-age-band');
  if(el && a && b) el.value = a+'–'+b+' years';
}

/* ─ Char counter ─ */
function dCountChars(el, max){
  const c = el.value.length;
  const d = document.getElementById('d-char-count');
  if(!d) return;
  d.textContent = c+' / '+max;
  d.style.color = c>max ? 'var(--danger)' : c>max*.8 ? 'var(--warn)' : 'var(--ink-4)';
}

/* ─ Tags ─ */
function dAddTag(e){
  if(e.key!=='Enter'&&e.key!==',') return;
  e.preventDefault();
  const inp = document.getElementById('d-tag-input');
  const val = inp.value.trim().replace(',','');
  if(!val||editTags.includes(val)){inp.value='';return;}
  editTags.push(val);
  dRenderTags();
  inp.value='';
}
function dRemoveTag(t){
  const i=editTags.indexOf(t);if(i>-1)editTags.splice(i,1);
  dRenderTags();
}
function dRenderTags(){
  const el = document.getElementById('d-tag-chips');
  if(!el) return;
  el.innerHTML = editTags.map(t=>
    `<span class="d-tag-chip">${esc(t)}<button type="button" onclick="dRemoveTag('${t.replace(/'/g,"\\'")}')">×</button></span>`
  ).join('');
}

/* ─ Price preview ─ */
function dCalcPrice(){
  const mrp  = parseFloat(document.getElementById('d-mrp')?.value)||0;
  const disc = parseFloat(document.getElementById('d-disc')?.value)||0;
  const final= Math.max(0,Math.round(mrp-(mrp*disc/100)));
  const cycle= document.getElementById('d-billing')?.value||'monthly';
  const pf = document.getElementById('d-pmp-final');
  const pc = document.getElementById('d-pmp-cycle');
  const pm = document.getElementById('d-pmp-mrp');
  const ps = document.getElementById('d-pmp-save');
  if(pf) pf.textContent = '₹'+final.toLocaleString('en-IN');
  if(pc) pc.textContent = cycleLabels[cycle]||'';
  if(disc>0&&mrp>0){
    if(pm) pm.textContent='₹'+mrp.toLocaleString('en-IN');
    if(ps){ps.textContent=disc+'% off';ps.style.display='inline'}
  }else{
    if(pm) pm.textContent='';
    if(ps) ps.style.display='none';
  }
}

/* ─ Seats bar ─ */
function dUpdateSeats(){
  const t = parseInt(document.getElementById('d-seats')?.value)||0;
  const f = parseInt(document.getElementById('d-filled')?.value)||0;
  const pct = t ? Math.min(100,Math.round(f/t*100)) : 0;
  const fill = document.getElementById('d-seats-fill');
  if(fill){
    fill.style.width = pct+'%';
    fill.className = 'd-seats-fill'+(pct>=100?' full':pct>=80?' warn':'');
  }
  const lbl = document.getElementById('d-seats-label');
  const pEl = document.getElementById('d-seats-pct');
  if(lbl) lbl.textContent = f+' / '+(t||'—')+' enrolled';
  if(pEl) pEl.textContent = pct+'% filled';
}

/* ─ Thumbnail preview ─ */
function dPreviewThumb(inp){
  if(inp.files&&inp.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{
      document.getElementById('d-upload-ico').innerHTML=
        `<img src="${e.target.result}" style="width:80px;height:52px;object-fit:cover;border-radius:6px"/>`;
    };
    reader.readAsDataURL(inp.files[0]);
  }
}

/* ─ Add learning ─ */
function dAddLearning(){
  const wrap=document.getElementById('d-learnings-wrap');
  const row=document.createElement('div');
  row.className='d-learning-row';
  row.innerHTML=`<input type="text" maxlength="255" placeholder="e.g. Master algebraic equations"/>
    <button type="button" onclick="this.parentElement.remove()" title="Remove">✕</button>`;
  wrap.appendChild(row);
  row.querySelector('input').focus();
}

/* ─ Add batch ─ */
function dAddBatch(){
  const wrap=document.getElementById('d-batches-wrap');
  const idx=editBatchIndex++;
  const block=document.createElement('div');
  block.className='d-batch-block';block.id='d-batch-'+idx;
  block.innerHTML=`
    <div class="d-batch-head">
      <span class="d-batch-title">Batch ${idx+1}</span>
      <button type="button" class="d-remove-batch" onclick="document.getElementById('d-batch-${idx}').remove()">Remove</button>
    </div>
    <div class="dg3">
      <div class="df"><label>Name</label><input type="text" class="db-name" placeholder="Morning Batch"/></div>
      <div class="df"><label>Days</label><input type="text" class="db-days" placeholder="Mon, Wed, Fri"/></div>
      <div class="df"><label>Timing</label><input type="text" class="db-timing" placeholder="7:00 AM – 8:30 AM"/></div>
      <div class="df"><label>Total Seats</label><input type="number" class="db-seats" min="1"/></div>
      <div class="df"><label>Start Date</label><input type="date" class="db-start"/></div>
    </div>`;
  wrap.appendChild(block);
}

/* ─ Collect batches from DOM ─ */
function dCollectBatches(){
  return Array.from(document.querySelectorAll('#d-batches-wrap .d-batch-block')).map(block=>({
    batch_name: block.querySelector('.db-name')?.value||'',
    days:       block.querySelector('.db-days')?.value||'',
    timing:     block.querySelector('.db-timing')?.value||'',
    total_seats:block.querySelector('.db-seats')?.value||'',
    start_date: block.querySelector('.db-start')?.value||'',
  }));
}

/* ─ Collect learnings from DOM ─ */
function dCollectLearnings(){
  return Array.from(document.querySelectorAll('#d-learnings-wrap .d-learning-row input')).map(i=>i.value).filter(Boolean);
}

/* ═══ SAVE EDIT ═══ */
async function saveEdit(){
  const btn=document.getElementById('drawer-save-btn');
  btn.disabled=true;
  btn.innerHTML='<div class="btn-spinner"></div> Saving…';

  const thumbFile = document.getElementById('d-thumb-input')?.files?.[0];

  const payload={
    name:              document.getElementById('d-name')?.value,
    mode:              document.getElementById('d-mode-val')?.value,
    category:          document.getElementById('d-cat')?.value,
    sub_category:      document.getElementById('d-subcat')?.value,
    session_type:      document.getElementById('d-session-type')?.value,
    difficulty:        document.getElementById('d-difficulty')?.value,
    short_description: document.getElementById('d-short-desc')?.value,
    description:       document.getElementById('d-desc')?.value,
    tags:              editTags.join(','),
    age_from:          document.getElementById('d-age-from')?.value,
    age_to:            document.getElementById('d-age-to')?.value,
    class_from:        document.getElementById('d-class-from')?.value,
    class_to:          document.getElementById('d-class-to')?.value,
    class_band:        document.getElementById('d-class-band')?.value,
    mrp:               document.getElementById('d-mrp')?.value,
    discount_percent:  document.getElementById('d-disc')?.value,
    billing_cycle:     document.getElementById('d-billing')?.value,
    registration_fee:  document.getElementById('d-regfee')?.value,
    material_included: document.getElementById('d-material')?.value,
    total_seats:       document.getElementById('d-seats')?.value,
    filled_seats:      document.getElementById('d-filled')?.value,
    min_seats:         document.getElementById('d-min-seats')?.value,
    duration_label:    document.getElementById('d-duration')?.value,
    duration_months:   document.getElementById('d-duration-months')?.value,
    classes_per_week:  document.getElementById('d-classes-week')?.value,
    session_length:    document.getElementById('d-session-len')?.value,
    start_date:        document.getElementById('d-start')?.value,
    end_date:          document.getElementById('d-end')?.value,
    days_of_week:      document.getElementById('d-days-week')?.value,
    batch_timing:      document.getElementById('d-batch-timing')?.value,
    language:          document.getElementById('d-language')?.value,
    platform:          document.getElementById('d-platform')?.value,
    is_recorded:       document.getElementById('d-recorded')?.value,
    centre_location:   document.getElementById('d-centre-loc')?.value,
    centre_address:    document.getElementById('d-centre-addr')?.value,
    tutor_id:          document.getElementById('d-tutor')?.value,
    co_tutor_id:       document.getElementById('d-cotutor')?.value,
    school_id:         document.getElementById('d-school')?.value,
    preview_video_url: document.getElementById('d-video-url')?.value,
    status:            document.getElementById('d-status')?.value,
    is_featured:       document.getElementById('d-featured')?.value,
    is_best_seller:    document.getElementById('d-bestseller')?.value,
    certificate_provided:document.getElementById('d-cert')?.value,
    emocoin_reward:    document.getElementById('d-coins')?.value,
    learnings:         dCollectLearnings(),
    batches:           dCollectBatches(),
  };

  try{
    let res, url=`/admin/courses/${editingId}`;

    if(thumbFile){
      const fd = new FormData();
      fd.append('_method','PUT');
      fd.append('thumbnail', thumbFile);
      Object.entries(payload).forEach(([k,v])=>{
        if(Array.isArray(v)) v.forEach((item,i)=>{
          if(typeof item==='object') Object.entries(item).forEach(([sk,sv])=>fd.append(`${k}[${i}][${sk}]`,sv??''));
          else fd.append(`${k}[]`,item??'');
        });
        else fd.append(k,v??'');
      });
      res = await fetch(url,{method:'POST',headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'},body:fd});
    }else{
      res = await fetch(url,{method:'PUT',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},body:JSON.stringify(payload)});
    }

    const json = await res.json().catch(()=>null);
    if(!res.ok) throw new Error(json?.message||'Validation failed');
    if(json&&json.success===false) throw new Error(json.message||'Failed to save');

    closeDrawer();
    showToast('Course updated successfully ✓','success');
    setTimeout(()=>location.reload(),1000);
  }catch(e){
    showToast(e.message||'Something went wrong','error');
    btn.disabled=false;
    btn.innerHTML='💾 Save Changes';
  }
}

/* ── Close drawer ── */
function closeDrawer(){
  document.getElementById('edit-drawer').classList.remove('open');
  document.getElementById('drawer-overlay').classList.remove('open');
  const btn=document.getElementById('drawer-save-btn');
  btn.disabled=false;
  btn.innerHTML='💾 Save Changes';
  editingId=null;
}

/* ── Toast ── */
function showToast(msg,icon='success'){
  Swal.fire({toast:true,position:'top-end',icon,title:msg,showConfirmButton:false,timer:3000,timerProgressBar:true});
}

/* ── Escape helper ── */
function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}
</script>
</body>
</html>