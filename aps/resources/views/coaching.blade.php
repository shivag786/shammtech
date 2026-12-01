<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EmoIntel — Coaching & Tuition Classes</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Syne:wght@600;700;800;900&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root {
      --ink:     #0D1117;
      --ink-2:   #1C2333;
      --ink-3:   #2D3748;
      --muted:   #6B7280;
      --border:  #E5E7EB;
      --surface: #F9FAFB;
      --white:   #FFFFFF;

      --teal:    #0D9488;
      --teal-l:  #CCFBF1;
      --teal-d:  #0F766E;
      --sky:     #0EA5E9;
      --sky-l:   #E0F2FE;
      --amber:   #F59E0B;
      --amber-l: #FEF3C7;
      --rose:    #F43F5E;
      --rose-l:  #FFE4E6;
      --violet:  #7C3AED;
      --violet-l:#EDE9FE;
      --green:   #10B981;
      --green-l: #D1FAE5;
      --orange:  #F97316;
      --orange-l:#FFF7ED;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--surface);
      color: var(--ink);
      overflow-x: hidden;
    }
    h1,h2,h3,h4,h5,h6 { font-family: 'Syne', sans-serif; }

    /* ─── Navbar ─── */
    .navbar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      height: 62px;
      background: rgba(255,255,255,0.97);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center;
    }
    .nav-link {
      padding: 6px 14px; font-size: 13px; font-weight: 700;
      color: var(--muted); border-radius: 8px;
      text-decoration: none; transition: all 0.2s;
    }
    .nav-link:hover { background: var(--surface); color: var(--ink); }
    .nav-link.active { color: var(--teal); }
    .nav-link.active::after {
      content:''; display:block; height:2px; background: var(--teal);
      border-radius:2px; margin-top:2px;
    }

    /* ─── Hero ─── */
    .hero {
      background: var(--ink);
      padding-top: 62px;
      position: relative;
      overflow: hidden;
      min-height: 520px;
      display: flex; align-items: center;
    }
    .hero-mesh {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 900px 500px at 100% 50%, rgba(13,148,136,0.22) 0%, transparent 65%),
        radial-gradient(ellipse 600px 400px at 0% 100%, rgba(14,165,233,0.14) 0%, transparent 60%),
        radial-gradient(ellipse 400px 300px at 50% 0%, rgba(124,58,237,0.1) 0%, transparent 60%);
    }
    .hero-grid {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
      background-size: 48px 48px;
    }
    .hero-noise {
      position: absolute; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
      opacity: 0.5;
    }

    /* ─── Search ─── */
    .search-wrap {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 18px;
      padding: 6px;
      display: flex; align-items: center; gap: 6px;
      backdrop-filter: blur(8px);
      max-width: 780px;
    }
    .search-inp {
      flex: 1; background: transparent; border: none; outline: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px; font-weight: 600;
      color: white; padding: 10px 16px;
    }
    .search-inp::placeholder { color: rgba(255,255,255,0.4); }
    .search-div { width: 1px; height: 28px; background: rgba(255,255,255,0.15); }
    .search-select {
      background: transparent; border: none; outline: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px; font-weight: 700; color: rgba(255,255,255,0.7);
      padding: 8px 12px; cursor: pointer;
      -webkit-appearance: none;
    }
    .search-select option { background: #1C2333; color: white; }

    /* ─── Mode toggle pills ─── */
    .mode-pill {
      padding: 8px 20px; border-radius: 50px;
      font-size: 13px; font-weight: 700;
      border: 1.5px solid rgba(255,255,255,0.2);
      color: rgba(255,255,255,0.6);
      cursor: pointer; transition: all 0.25s;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .mode-pill.active, .mode-pill:hover {
      background: var(--teal); border-color: var(--teal); color: white;
      box-shadow: 0 4px 16px rgba(13,148,136,0.4);
    }

    /* ─── Filter sidebar ─── */
    .filter-panel {
      background: var(--white); border-radius: 18px;
      border: 1px solid var(--border);
      position: sticky; top: 76px;
      max-height: calc(100vh - 96px);
      overflow-y: auto;
      scrollbar-width: thin;
      scrollbar-color: var(--border) transparent;
    }
    .filter-head {
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .filter-sec { padding: 16px 20px; border-bottom: 1px solid var(--border); }
    .filter-sec:last-child { border-bottom: none; }
    .filter-label {
      font-size: 11px; font-weight: 800;
      text-transform: uppercase; letter-spacing: 0.08em;
      color: var(--muted); margin-bottom: 10px;
    }

    .f-chip {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 5px 13px; border-radius: 50px;
      border: 1.5px solid var(--border);
      font-size: 12px; font-weight: 700;
      color: var(--ink-3); background: var(--white);
      cursor: pointer; transition: all 0.2s; margin: 3px;
    }
    .f-chip:hover { border-color: var(--teal); color: var(--teal); }
    .f-chip.on { background: var(--teal); border-color: var(--teal); color: white; }

    /* ─── Sort bar ─── */
    .sort-bar {
      background: var(--white); border-radius: 14px;
      border: 1px solid var(--border);
      padding: 10px 18px;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 10px;
    }

    /* ─── Course card ─── */
    .course-card {
      background: var(--white);
      border-radius: 20px;
      border: 1px solid var(--border);
      overflow: hidden;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.34,1.4,0.64,1);
      position: relative;
    }
    .course-card:hover {
      transform: translateY(-7px);
      box-shadow: 0 20px 60px rgba(0,0,0,0.11);
      border-color: #99F6E4;
    }
    .course-thumb {
      height: 168px; position: relative; overflow: hidden;
      display: flex; align-items: center; justify-content: center;
    }
    .course-thumb-emoji {
      font-size: 80px; transition: transform 0.4s ease;
      filter: drop-shadow(0 4px 12px rgba(0,0,0,0.1));
    }
    .course-card:hover .course-thumb-emoji { transform: scale(1.12) rotate(-3deg); }

    .badge-online {
      display: inline-flex; align-items: center; gap: 4px;
      background: var(--green-l); color: #065F46;
      font-size: 10px; font-weight: 800;
      padding: 3px 9px; border-radius: 50px;
    }
    .badge-offline {
      display: inline-flex; align-items: center; gap: 4px;
      background: var(--amber-l); color: #92400E;
      font-size: 10px; font-weight: 800;
      padding: 3px 9px; border-radius: 50px;
    }
    .badge-hybrid {
      display: inline-flex; align-items: center; gap: 4px;
      background: var(--violet-l); color: #4C1D95;
      font-size: 10px; font-weight: 800;
      padding: 3px 9px; border-radius: 50px;
    }
    .badge-group {
      background: var(--sky-l); color: #0C4A6E;
      font-size: 10px; font-weight: 800;
      padding: 3px 9px; border-radius: 50px;
    }
    .badge-personal {
      background: var(--rose-l); color: #881337;
      font-size: 10px; font-weight: 800;
      padding: 3px 9px; border-radius: 50px;
    }

    .stars { color: #F59E0B; }
    .stars-empty { color: #E5E7EB; }

    .tag-sm {
      background: var(--surface); color: var(--muted);
      border: 1px solid var(--border);
      font-size: 11px; font-weight: 700;
      padding: 2px 8px; border-radius: 6px;
    }

    .seats-bar {
      height: 5px; border-radius: 3px;
      background: var(--border); overflow: hidden; margin-top: 4px;
    }
    .seats-fill {
      height: 100%; border-radius: 3px;
      background: linear-gradient(90deg, var(--teal), #2DD4BF);
      transition: width 0.6s ease;
    }

    /* ─── Course detail ─── */
    #course-detail { display: none; }
    #course-listing { display: block; }

    .detail-hero {
      background: var(--ink);
      padding: 100px 0 0;
      position: relative; overflow: hidden;
    }
    .detail-hero-mesh {
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 700px 500px at 90% 60%, rgba(13,148,136,0.25) 0%, transparent 65%),
        radial-gradient(ellipse 500px 400px at 5% 80%, rgba(14,165,233,0.12) 0%, transparent 60%);
    }

    .detail-tab {
      padding: 12px 20px;
      font-size: 13px; font-weight: 700;
      color: var(--muted); cursor: pointer;
      border-bottom: 2.5px solid transparent;
      transition: all 0.2s; white-space: nowrap;
    }
    .detail-tab.on { color: var(--teal); border-bottom-color: var(--teal); }

    .tab-pane { display: none; }
    .tab-pane.on { display: block; }

    .info-box {
      background: var(--white); border-radius: 16px;
      border: 1px solid var(--border); padding: 22px;
    }
    .sec-pill {
      display: inline-block;
      background: var(--teal-l); color: var(--teal-d);
      border: 1px solid #99F6E4;
      border-radius: 50px; padding: 3px 14px;
      font-size: 11px; font-weight: 800;
      text-transform: uppercase; letter-spacing: 0.06em;
      margin-bottom: 8px;
    }

    /* Schedule table */
    .sched-table th {
      background: var(--surface); padding: 10px 14px;
      font-size: 12px; font-weight: 800; color: var(--muted);
      text-align: left; text-transform: uppercase; letter-spacing: 0.05em;
    }
    .sched-table td {
      padding: 12px 14px; border-bottom: 1px solid var(--surface);
      font-size: 13px; font-weight: 600; color: var(--ink-3);
    }
    .sched-table tr:last-child td { border-bottom: none; }
    .sched-table tr:hover td { background: #F0FDFA; }

    /* Tutor card */
    .tutor-card {
      background: var(--white); border-radius: 18px;
      border: 1px solid var(--border); padding: 20px;
      cursor: pointer; transition: all 0.25s;
    }
    .tutor-card:hover {
      border-color: #99F6E4;
      box-shadow: 0 8px 32px rgba(13,148,136,0.1);
      transform: translateY(-3px);
    }
    .tutor-avatar {
      width: 64px; height: 64px; border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      font-size: 32px; flex-shrink: 0;
    }

    /* Review card */
    .review-card {
      background: var(--white); border-radius: 14px;
      border: 1px solid var(--border); padding: 18px;
    }

    /* Enroll sidebar */
    .enroll-box {
      background: var(--white); border-radius: 20px;
      border: 1px solid var(--border); overflow: hidden;
      position: sticky; top: 76px;
    }
    .enroll-top {
      background: linear-gradient(135deg, var(--teal), var(--teal-d));
      padding: 22px;
    }

    /* Form inputs */
    .f-input {
      width: 100%; padding: 11px 14px;
      border: 1.5px solid var(--border); border-radius: 12px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px; font-weight: 600;
      color: var(--ink); background: white;
      outline: none; transition: border-color 0.2s;
    }
    .f-input:focus { border-color: var(--teal); }
    .f-select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px; padding-right: 36px;
    }

    /* CTA Buttons */
    .btn-teal {
      background: linear-gradient(135deg, var(--teal), var(--teal-d));
      color: white; border: none; border-radius: 50px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800; font-size: 15px;
      padding: 13px 28px; cursor: pointer;
      transition: all 0.25s;
      box-shadow: 0 4px 18px rgba(13,148,136,0.35);
      display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-teal:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(13,148,136,0.45); }

    .btn-outline-teal {
      background: white; color: var(--teal);
      border: 2px solid var(--teal);
      border-radius: 50px; cursor: pointer;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800; font-size: 14px;
      padding: 11px 24px; transition: all 0.25s;
      display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-outline-teal:hover { background: var(--teal-l); }

    .btn-ghost {
      background: transparent; color: var(--muted);
      border: 1.5px solid var(--border); border-radius: 50px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700; font-size: 13px;
      padding: 9px 20px; cursor: pointer; transition: all 0.2s;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-ghost:hover { border-color: var(--teal); color: var(--teal); }

    /* ─── Tutor profile page ─── */
    #tutor-detail { display: none; }
    .tutor-hero {
      background: var(--ink-2); padding: 100px 0 40px;
      position: relative; overflow: hidden;
    }
    .tutor-hero::before {
      content:''; position:absolute; inset:0;
      background: radial-gradient(ellipse 600px 400px at 80% 50%, rgba(14,165,233,0.18) 0%, transparent 65%);
    }
    .tutor-big-avatar {
      width: 100px; height: 100px; border-radius: 24px;
      border: 3px solid rgba(255,255,255,0.2);
      display: flex; align-items: center; justify-content: center;
      font-size: 52px; box-shadow: 0 4px 24px rgba(0,0,0,0.25);
      flex-shrink: 0;
    }

    /* ─── School integration card ─── */
    .school-link-card {
      background: var(--white); border-radius: 16px;
      border: 1px solid var(--border);
      padding: 14px 18px;
      display: flex; align-items: center; gap: 12px;
      cursor: pointer; transition: all 0.25s;
      text-decoration: none;
    }
    .school-link-card:hover {
      border-color: var(--teal); background: #F0FDFA;
      transform: translateY(-2px);
      box-shadow: 0 6px 24px rgba(13,148,136,0.1);
    }
    .school-link-icon {
      width: 48px; height: 48px; border-radius: 14px;
      background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
      display: flex; align-items: center; justify-content: center;
      font-size: 22px; flex-shrink: 0;
    }

    /* ─── Breadcrumb ─── */
    .bc a { color: rgba(255,255,255,0.5); font-size:12px; font-weight:700; text-decoration:none; }
    .bc a:hover { color:white; }
    .bc span { color: rgba(255,255,255,0.3); margin: 0 7px; }
    .bc .cur { color: rgba(255,255,255,0.85); font-size:12px; font-weight:800; }

    /* ─── Animations ─── */
    @keyframes fadeUp { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:translateY(0)} }
    @keyframes fadeIn { from{opacity:0} to{opacity:1} }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
    .fu { animation: fadeUp 0.5s ease both; }
    .fi { animation: fadeIn 0.35s ease both; }

    /* ─── Progress ring ─── */
    .ring svg { transform: rotate(-90deg); }
    .ring-lbl { position:absolute; font-family:'Syne',sans-serif; font-weight:900; font-size:18px; }

    /* ─── Toast ─── */
    .toast {
      position:fixed; bottom:24px; right:24px; z-index:999;
      background: var(--ink); color:white;
      padding:14px 20px; border-radius:14px;
      font-size:13px; font-weight:700;
      box-shadow:0 8px 32px rgba(0,0,0,0.25);
      display:none; align-items:center; gap:10px;
      border-left: 4px solid var(--teal);
    }
    .toast.on { display:flex; animation: fadeUp 0.3s ease; }

    /* ─── Compare bar ─── */
    .compare-bar {
      position:fixed; bottom:20px; left:50%; transform:translateX(-50%);
      background:var(--ink); color:white;
      border-radius:50px; padding:14px 28px;
      display:none; align-items:center; gap:16px;
      box-shadow:0 8px 32px rgba(0,0,0,0.35);
      z-index:200; white-space:nowrap;
      border:1px solid rgba(255,255,255,0.1);
    }
    .compare-bar.on { display:flex; animation:fadeUp 0.3s ease; }

    /* ─── Range slider ─── */
    .rng {
      -webkit-appearance:none; width:100%; height:5px;
      border-radius:3px; background:var(--border); outline:none; cursor:pointer;
    }
    .rng::-webkit-slider-thumb {
      -webkit-appearance:none; width:18px; height:18px;
      border-radius:50%; background:var(--teal);
      box-shadow:0 2px 8px rgba(13,148,136,0.4);
    }

    /* ─── Wishlist ─── */
    .wl-btn {
      width:32px; height:32px; border-radius:50%;
      background:white; border:none; cursor:pointer;
      display:flex; align-items:center; justify-content:center;
      box-shadow:0 2px 8px rgba(0,0,0,0.1);
      transition:all 0.2s; position:absolute; top:12px; right:12px; z-index:2;
    }
    .wl-btn:hover { transform:scale(1.15); }
    .wl-btn.on i { color:#F43F5E; }

    /* ─── Mobile ─── */
    @media(max-width:1023px){
      #filter-panel-wrap { display:none; }
      #filter-panel-wrap.mob-open {
        display:block; position:fixed; inset:0; top:62px; z-index:150;
        overflow-y:auto; background:white;
      }
    }
    .page-btn {
      width:38px; height:38px; border-radius:10px;
      border:1.5px solid var(--border); background:white;
      font-weight:800; font-size:13px; color:var(--muted);
      cursor:pointer; transition:all 0.2s;
      display:flex; align-items:center; justify-content:center;
    }
    .page-btn:hover,.page-btn.on { background:var(--teal); border-color:var(--teal); color:white; }

    /* steps */
    .step-num {
      width:38px; height:38px; border-radius:50%;
      font-family:'Syne',sans-serif; font-weight:900; font-size:16px;
      color:white; display:flex; align-items:center; justify-content:center;
      flex-shrink:0;
    }

    /* ─── Gradient text ─── */
    .grad { background:linear-gradient(135deg,#2DD4BF,#0EA5E9); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .grad-warm { background:linear-gradient(135deg,#F97316,#F59E0B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

    /* ─── Module-1 cross promo ─── */
    .m1-promo {
      background: linear-gradient(135deg, var(--ink), var(--ink-2));
      border-radius: 22px;
      border: 1px solid rgba(255,255,255,0.07);
      overflow: hidden; position:relative;
    }
    .m1-promo::before {
      content:''; position:absolute; inset:0;
      background: radial-gradient(ellipse 400px 300px at 100% 50%, rgba(13,148,136,0.2) 0%, transparent 65%);
    }

    /* Table hover */
    .hover-row:hover td { background:#F0FDFA; }

    /* ─── Tag strip ─── */
    .tag-strip { display:flex; flex-wrap:wrap; gap:6px; }

    /* ─── Syllabus accordion ─── */
    .acc-item { border-bottom:1px solid var(--border); }
    .acc-head {
      padding:14px 0; display:flex; align-items:center;
      justify-content:space-between; cursor:pointer;
      font-weight:800; font-size:14px; color:var(--ink);
    }
    .acc-head:hover { color:var(--teal); }
    .acc-body { display:none; padding-bottom:14px; }
    .acc-body.open { display:block; }
    .acc-icon { transition:transform 0.25s; }
    .acc-item.open .acc-icon { transform:rotate(180deg); }

    /* Rating bar */
    .r-track { height:7px; background:var(--border); border-radius:4px; overflow:hidden; flex:1; }
    .r-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,#F59E0B,#FCD34D); }

    /* ─── Batch slot ─── */
    .slot-card {
      border-radius:14px; border:2px solid var(--border);
      padding:14px 16px; cursor:pointer; transition:all 0.2s;
    }
    .slot-card:hover { border-color:var(--teal); background:var(--teal-l); }
    .slot-card.picked { border-color:var(--teal); background:var(--teal-l); }

    /* ─── Video preview ─── */
    .video-thumb {
      border-radius:16px; overflow:hidden;
      aspect-ratio:16/9;
      background:linear-gradient(135deg,#0F172A,#1E293B);
      display:flex; flex-direction:column; align-items:center; justify-content:center;
      cursor:pointer; transition:all 0.3s; position:relative;
    }
    .video-thumb:hover { transform:scale(1.02); }
    .play-btn {
      width:60px; height:60px; border-radius:50%;
      background:rgba(255,255,255,0.15);
      border:2px solid rgba(255,255,255,0.4);
      display:flex; align-items:center; justify-content:center;
      backdrop-filter:blur(4px);
    }

    /* ─── Highlights ─── */
    .highlight-item {
      display:flex; align-items:flex-start; gap:10px;
      padding:10px 0; border-bottom:1px solid var(--surface);
    }
    .highlight-item:last-child { border-bottom:none; }
    .h-icon { width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }

    /* ─── School integration banner in course ─── */
    .linked-school-banner {
      background: linear-gradient(135deg,#F0FDFA,#CCFBF1);
      border: 1.5px solid #99F6E4;
      border-radius:16px; padding:16px 20px;
      display:flex; align-items:center; gap:14px;
    }
  </style>
</head>
<body>

<!-- ═══════════════════════ NAVBAR ═══════════════════════ -->
<nav class="navbar">
  <div class="w-full max-w-screen-xl mx-auto px-4 sm:px-6 flex items-center justify-between">
    <!-- Logo -->
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
        <span class="text-white font-black text-xs" style="font-family:'Syne',sans-serif">EI</span>
      </div>
      <span class="text-lg font-black" style="font-family:'Syne',sans-serif">
        <span style="color:#F97316">Emo</span><span style="color:#0D1117">intel</span>
      </span>
    </div>
    <!-- Links -->
    <div class="hidden md:flex items-center gap-1">
      <a href="#" class="nav-link">Home</a>
      <a href="#" class="nav-link" onclick="goToSchools()">Schools</a>
      <a href="#" class="nav-link active">Coaching</a>
      <a href="#" class="nav-link">Shop</a>
      <a href="#" class="nav-link">Franchise</a>
      <a href="#" class="nav-link">Career</a>
    </div>
    <!-- Actions -->
    <div class="flex items-center gap-3">
      <a href="#" class="hidden sm:block text-sm font-bold text-gray-500 hover:text-teal-600 transition-colors">Login</a>
      <button class="btn-teal text-sm py-2 px-5" style="border-radius:50px;font-size:13px">Enroll Free</button>
    </div>
  </div>
</nav>

<!-- ═══════════════════════ COURSE LISTING PAGE ═══════════════════════ -->
<div id="course-listing">

  <!-- ── Hero ── -->
  <section class="hero">
    <div class="hero-mesh"></div>
    <div class="hero-grid"></div>
    <div class="hero-noise"></div>
    <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6 py-14">
      <div class="bc flex items-center mb-5">
        <a href="#">Home</a><span>/</span><span class="cur">Coaching & Classes</span>
      </div>

      <div class="grid lg:grid-cols-2 gap-14 items-center">
        <!-- Left -->
        <div>
          <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/15 rounded-full px-4 py-2 mb-6">
            <span class="w-2 h-2 rounded-full bg-teal-400" style="animation:pulse 2s infinite"></span>
            <span class="text-white text-xs font-bold">Now Live in Bhubaneswar, Odisha</span>
          </div>
          <h1 class="text-4xl md:text-5xl font-black text-white leading-tight mb-4">
            Expert Coaching<br/><span class="grad">That Actually Works</span>
          </h1>
          <p class="text-slate-300 text-lg mb-8 leading-relaxed max-w-lg">Academic coaching for Class 5–12 + hobby & skill classes. Online, Offline, or both. Group batches or personal sessions. EmoIntel tutors — verified, trained, results-driven.</p>

          <!-- Mode pills -->
          <div class="flex flex-wrap gap-3 mb-8">
            <button class="mode-pill active" id="mp-all" onclick="modeFilter('all',this)"><i class="fa fa-border-all text-xs"></i> All Classes</button>
            <button class="mode-pill" id="mp-online" onclick="modeFilter('online',this)">🟢 Online</button>
            <button class="mode-pill" id="mp-offline" onclick="modeFilter('offline',this)">🏢 Offline</button>
            <button class="mode-pill" id="mp-personal" onclick="modeFilter('personal',this)">👤 1-on-1</button>
            <button class="mode-pill" id="mp-group" onclick="modeFilter('group',this)">👥 Group</button>
          </div>

          <!-- Search -->
          <div class="search-wrap">
            <i class="fa fa-search text-white/40 ml-2"></i>
            <input class="search-inp" placeholder="Search subject, class or topic..." oninput="liveSearch(this.value)"/>
            <div class="search-div"></div>
            <select class="search-select" onchange="filterCourses()">
              <option value="">All Grades</option>
              <option value="5-9">Class 5–9</option>
              <option value="10-12">Class 10–12</option>
              <option value="hobby">Hobby / Skill</option>
            </select>
            <div class="search-div"></div>
            <select class="search-select" onchange="filterCourses()">
              <option value="">All Subjects</option>
              <option>Mathematics</option>
              <option>Science</option>
              <option>English</option>
              <option>Hindi</option>
              <option>Chemistry</option>
              <option>Physics</option>
              <option>Biology</option>
            </select>
            <button class="btn-teal mr-1" style="border-radius:12px;padding:9px 18px;font-size:13px" onclick="filterCourses()">Search</button>
          </div>
        </div>

        <!-- Right – stats visual -->
        <div class="hidden lg:grid grid-cols-2 gap-4">
          <div class="bg-white/08 backdrop-blur border border-white/12 rounded-2xl p-5">
            <div class="text-4xl mb-3">📚</div>
            <div class="text-3xl font-black text-white mb-1">80+</div>
            <div class="text-slate-400 text-sm font-semibold">Courses Available</div>
            <div class="text-teal-400 text-xs font-bold mt-2">Academic + Hobby</div>
          </div>
          <div class="bg-white/08 backdrop-blur border border-white/12 rounded-2xl p-5">
            <div class="text-4xl mb-3">👨‍🏫</div>
            <div class="text-3xl font-black text-white mb-1">150+</div>
            <div class="text-slate-400 text-sm font-semibold">Verified Tutors</div>
            <div class="text-sky-400 text-xs font-bold mt-2">Background checked</div>
          </div>
          <div class="bg-white/08 backdrop-blur border border-white/12 rounded-2xl p-5">
            <div class="text-4xl mb-3">🎯</div>
            <div class="text-3xl font-black text-white mb-1">94%</div>
            <div class="text-slate-400 text-sm font-semibold">Result Improvement</div>
            <div class="text-amber-400 text-xs font-bold mt-2">Avg. 32% grade rise</div>
          </div>
          <div class="bg-white/08 backdrop-blur border border-white/12 rounded-2xl p-5">
            <div class="text-4xl mb-3">🏅</div>
            <div class="text-3xl font-black text-white mb-1">5K+</div>
            <div class="text-slate-400 text-sm font-semibold">Students Enrolled</div>
            <div class="text-green-400 text-xs font-bold mt-2">Bhubaneswar & beyond</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Main Content ── -->
  <div class="max-w-screen-xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex gap-7">

      <!-- ── Filter Sidebar ── -->
      <div id="filter-panel-wrap" class="w-68 shrink-0" style="width:270px">
        <div class="filter-panel">
          <div class="filter-head">
            <span class="font-black text-gray-900 text-sm" style="font-family:'Syne',sans-serif">Filters</span>
            <button onclick="clearFilters()" class="text-xs font-bold text-teal-600 hover:underline">Clear All</button>
          </div>

          <!-- Category -->
          <div class="filter-sec">
            <div class="filter-label">Category</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'cat')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'cat')" data-v="academic">Academic</button>
              <button class="f-chip" onclick="fchip(this,'cat')" data-v="hobby">Hobby</button>
              <button class="f-chip" onclick="fchip(this,'cat')" data-v="special">Special</button>
            </div>
          </div>

          <!-- Class / Grade -->
          <div class="filter-sec">
            <div class="filter-label">Class / Grade</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'grade')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'grade')" data-v="5-7">5–7</button>
              <button class="f-chip" onclick="fchip(this,'grade')" data-v="8-9">8–9</button>
              <button class="f-chip" onclick="fchip(this,'grade')" data-v="10">10th</button>
              <button class="f-chip" onclick="fchip(this,'grade')" data-v="11-12">11–12</button>
              <button class="f-chip" onclick="fchip(this,'grade')" data-v="kids">Kids (2–8)</button>
            </div>
          </div>

          <!-- Mode -->
          <div class="filter-sec">
            <div class="filter-label">Mode</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'mode')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'mode')" data-v="online">🟢 Online</button>
              <button class="f-chip" onclick="fchip(this,'mode')" data-v="offline">🏢 Offline</button>
              <button class="f-chip" onclick="fchip(this,'mode')" data-v="hybrid">🔄 Hybrid</button>
            </div>
          </div>

          <!-- Session type -->
          <div class="filter-sec">
            <div class="filter-label">Session Type</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'session')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'session')" data-v="group">👥 Group</button>
              <button class="f-chip" onclick="fchip(this,'session')" data-v="personal">👤 Personal</button>
            </div>
          </div>

          <!-- Subject -->
          <div class="filter-sec">
            <div class="filter-label">Subject</div>
            <div class="space-y-2 mt-1">
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Mathematics
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Science
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> English
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Physics
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Chemistry
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Biology
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-sm font-700 text-gray-700">
                <input type="checkbox" class="w-4 h-4 accent-teal-600"> Hindi / Odia
              </label>
            </div>
          </div>

          <!-- Duration -->
          <div class="filter-sec">
            <div class="filter-label">Duration</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'dur')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'dur')" data-v="1m">1 Month</button>
              <button class="f-chip" onclick="fchip(this,'dur')" data-v="3m">3 Months</button>
              <button class="f-chip" onclick="fchip(this,'dur')" data-v="6m">6 Months</button>
              <button class="f-chip" onclick="fchip(this,'dur')" data-v="1y">1 Year</button>
            </div>
          </div>

          <!-- Fee Range -->
          <div class="filter-sec">
            <div class="filter-label">Monthly Fee</div>
            <div class="flex justify-between text-xs font-bold text-gray-500 mb-2">
              <span>₹500</span>
              <span id="fee-v" class="text-teal-600">₹5,000</span>
            </div>
            <input type="range" class="rng" min="500" max="10000" step="100" value="5000"
              oninput="document.getElementById('fee-v').innerText='₹'+parseInt(this.value).toLocaleString('en-IN')"/>
          </div>

          <!-- Rating -->
          <div class="filter-sec">
            <div class="filter-label">Min Tutor Rating</div>
            <div>
              <button class="f-chip on" onclick="fchip(this,'rtg')" data-v="all">All</button>
              <button class="f-chip" onclick="fchip(this,'rtg')" data-v="3">3★+</button>
              <button class="f-chip" onclick="fchip(this,'rtg')" data-v="4">4★+</button>
              <button class="f-chip" onclick="fchip(this,'rtg')" data-v="4.5">4.5★+</button>
            </div>
          </div>

          <!-- ── Module 1 Integration ── -->
          <div class="filter-sec" style="background:linear-gradient(135deg,#F0FDFA,#CCFBF1)">
            <div class="filter-label" style="color:var(--teal-d)">🏫 School-Linked</div>
            <p class="text-xs text-teal-800 font-semibold mb-3">Find coaching aligned with your child's school curriculum</p>
            <select class="f-input f-select text-sm" onchange="filterCourses()">
              <option value="">Select Linked School</option>
              <option>Ryan International School</option>
              <option>DAV Public School</option>
              <option>Aditya English Medium</option>
              <option>Nirmala Convent School</option>
            </select>
            <div class="mt-2">
              <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-teal-800">
                <input type="checkbox" class="w-3.5 h-3.5 accent-teal-600"> CBSE curriculum aligned
              </label>
              <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-teal-800 mt-2">
                <input type="checkbox" class="w-3.5 h-3.5 accent-teal-600"> Board exam prep focus
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- ── Results ── -->
      <div class="flex-1 min-w-0">

        <!-- Category tabs -->
        <div class="flex gap-3 flex-wrap mb-5 fu">
          <button id="tab-all" class="btn-teal text-xs py-2 px-5" style="border-radius:50px" onclick="tabFilter('all',this)">All (80+)</button>
          <button id="tab-academic" class="btn-ghost text-xs" onclick="tabFilter('academic',this)">📚 Academic Tuition</button>
          <button id="tab-hobby" class="btn-ghost text-xs" onclick="tabFilter('hobby',this)">🎨 Hobby & Skills</button>
          <button id="tab-special" class="btn-ghost text-xs" onclick="tabFilter('special',this)">⭐ Special Programs</button>
          <button id="tab-live" class="btn-ghost text-xs" onclick="tabFilter('live',this)"><span class="w-2 h-2 rounded-full bg-red-500 inline-block mr-1" style="animation:pulse 1.5s infinite"></span>Live Now</button>
        </div>

        <!-- Sort bar -->
        <div class="sort-bar mb-6 fu" style="animation-delay:0.05s">
          <div class="flex items-center gap-3 text-sm">
            <span class="text-gray-400 font-semibold">Showing</span>
            <span class="font-black text-gray-900" id="count-label">24</span>
            <span class="text-gray-400 font-semibold">courses</span>
            <button onclick="document.getElementById('filter-panel-wrap').classList.toggle('mob-open')" class="lg:hidden btn-ghost text-xs py-1.5 px-3">
              <i class="fa fa-sliders-h"></i> Filters
            </button>
          </div>
          <div class="flex items-center gap-3">
            <div class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
              <button onclick="setView('grid')" id="v-grid" class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-teal-600 transition-all">
                <i class="fa fa-th-large text-xs"></i>
              </button>
              <button onclick="setView('list')" id="v-list" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 transition-all">
                <i class="fa fa-list text-xs"></i>
              </button>
            </div>
            <select class="f-input f-select text-xs py-2" style="max-width:175px">
              <option>Sort: Most Popular</option>
              <option>Sort: Newest</option>
              <option>Sort: Price Low→High</option>
              <option>Sort: Price High→Low</option>
              <option>Sort: Rating</option>
            </select>
          </div>
        </div>

        <!-- ─── COURSE GRID ─── -->
        <div id="cg" class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">

          <!-- CARD 1: CBSE Maths -->
          <div class="course-card fu" style="animation-delay:0.06s" data-cat="academic" data-mode="online" data-session="group" onclick="openCourse('maths')">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A)">
              <div class="course-thumb-emoji">🔢</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-online">🟢 Online</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.9 · 312 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">CBSE</span>
                <span class="tag-sm">Class 8–12</span>
                <span class="tag-sm">Mathematics</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">CBSE Mathematics — Class 8 to 12</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Algebra, Geometry, Trigonometry, Calculus & Statistics. Board exam pattern practice with weekly tests.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-teal-100 flex items-center justify-center text-sm">👩‍🏫</div>
                <span class="text-xs font-bold text-gray-600">Anita Sharma</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <!-- Seats progress -->
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1">
                  <span>Seats filled</span><span class="text-teal-600">22/30</span>
                </div>
                <div class="seats-bar"><div class="seats-fill" style="width:73%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div>
                  <span class="font-black text-gray-900 text-lg">₹2,000</span>
                  <span class="text-gray-400 text-xs line-through ml-1">₹2,500</span>
                  <span class="text-xs text-gray-400 font-semibold">/month</span>
                </div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 2: Physics -->
          <div class="course-card fu" style="animation-delay:0.1s" data-cat="academic" data-mode="online" data-session="group" onclick="openCourse('physics')">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE)">
              <div class="course-thumb-emoji">⚡</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-hybrid">🔄 Hybrid</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.8 · 245 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">CBSE</span>
                <span class="tag-sm">Class 11–12</span>
                <span class="tag-sm">Physics</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">CBSE Physics — Class 11 & 12</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Mechanics, Optics, Electricity & Magnetism, Modern Physics. JEE/NEET foundation included.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center text-sm">👨‍🏫</div>
                <span class="text-xs font-bold text-gray-600">Rajan Mishra</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">18/25</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:72%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div>
                  <span class="font-black text-gray-900 text-lg">₹2,500</span>
                  <span class="text-xs text-gray-400 font-semibold">/month</span>
                </div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 3: Chemistry -->
          <div class="course-card fu" style="animation-delay:0.14s" data-cat="academic" data-mode="offline" data-session="personal" onclick="openCourse('chemistry')">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#D1FAE5,#A7F3D0)">
              <div class="course-thumb-emoji">⚗️</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-offline">🏢 Offline</span>
                <span class="badge-personal">👤 Personal</span>
              </div>
              <div class="absolute top-3 right-12 bg-rose-500 text-white text-xs font-bold px-2 py-1 rounded-lg">HOT 🔥</div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.7 · 189 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">CBSE</span>
                <span class="tag-sm">Class 9–12</span>
                <span class="tag-sm">Chemistry</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">CBSE Chemistry (Personal Coaching)</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">One-on-one sessions at EmoIntel centre, Bhubaneswar. Organic, Inorganic & Physical Chemistry.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center text-sm">👩‍🔬</div>
                <span class="text-xs font-bold text-gray-600">Priya Nayak</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-rose-500">4/5</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:80%;background:linear-gradient(90deg,#F43F5E,#FB7185)"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div>
                  <span class="font-black text-gray-900 text-lg">₹3,500</span>
                  <span class="text-xs text-gray-400 font-semibold">/month</span>
                </div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 4: Guitar -->
          <div class="course-card fu" style="animation-delay:0.18s" data-cat="hobby" data-mode="offline" data-session="group" onclick="openCourse('guitar')">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#F3E8FF,#E9D5FF)">
              <div class="course-thumb-emoji">🎸</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-offline">🏢 Offline</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.8 · 156 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">Hobby</span>
                <span class="tag-sm">Age 4–12</span>
                <span class="tag-sm">Music</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">Guitar Lessons for Beginners</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Learn basic chords, strumming patterns & popular songs. Taught at EmoIntel centre, Bhubaneswar.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-purple-100 flex items-center justify-center text-sm">🎵</div>
                <span class="text-xs font-bold text-gray-600">Rahul Das</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">3/5</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:60%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div>
                  <span class="font-black text-gray-900 text-lg">₹1,499</span>
                  <span class="text-gray-400 text-xs line-through ml-1">₹2,000</span>
                  <span class="text-xs text-gray-400 font-semibold">/month</span>
                </div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 5: Chess -->
          <div class="course-card fu" style="animation-delay:0.22s" data-cat="hobby" data-mode="online" data-session="group">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#FEF9C3,#FEF08A)">
              <div class="course-thumb-emoji">♟️</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-online">🟢 Online</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.9 · 201 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">Hobby</span><span class="tag-sm">Age 2–10</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">Beginner's Chess Program</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Develop strategic thinking, patience and focus through chess. Tournament preparation included.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-yellow-100 flex items-center justify-center text-sm">♟️</div>
                <span class="text-xs font-bold text-gray-600">Arjun Patel</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">6/8</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:75%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div><span class="font-black text-gray-900 text-lg">₹1,000</span><span class="text-gray-400 text-xs line-through ml-1">₹1,500</span><span class="text-xs text-gray-400 font-semibold">/month</span></div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 6: Biology -->
          <div class="course-card fu" style="animation-delay:0.26s" data-cat="academic" data-mode="hybrid" data-session="group">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#ECFDF5,#A7F3D0)">
              <div class="course-thumb-emoji">🧬</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-hybrid">🔄 Hybrid</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.7 · 177 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">CBSE</span><span class="tag-sm">Class 11–12</span><span class="tag-sm">Biology</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">CBSE Biology — NEET Focused</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Cell biology, Genetics, Ecology & Human Physiology. NEET exam pattern coverage with mock tests.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center text-sm">🔬</div>
                <span class="text-xs font-bold text-gray-600">Meera Jena</span>
                <span class="stars text-xs ml-auto">★★★★</span><span class="stars-empty text-xs">★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">19/25</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:76%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div><span class="font-black text-gray-900 text-lg">₹2,200</span><span class="text-xs text-gray-400 font-semibold">/month</span></div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 7: Drawing -->
          <div class="course-card fu" style="animation-delay:0.3s" data-cat="hobby" data-mode="offline" data-session="group">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#FFE4E6,#FCA5A5)">
              <div class="course-thumb-emoji">🎨</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-offline">🏢 Offline</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.9 · 134 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">Hobby</span><span class="tag-sm">Age 2–8</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">Preschool Drawing & Art</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Sparking creativity in young minds through drawing, colouring, and crafts. Centre-based, Bhubaneswar.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center text-sm">🎨</div>
                <span class="text-xs font-bold text-gray-600">Sunita Mohanty</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">4/5</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:80%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div><span class="font-black text-gray-900 text-lg">₹799</span><span class="text-gray-400 text-xs line-through ml-1">₹1,099</span><span class="text-xs text-gray-400 font-semibold">/month</span></div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 8: 3D Game Dev -->
          <div class="course-card fu" style="animation-delay:0.34s" data-cat="special" data-mode="offline" data-session="group">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#1E293B,#334155)">
              <div class="course-thumb-emoji">🎮</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-offline">🏢 Offline</span>
                <span class="badge-group">👥 Group</span>
              </div>
              <div class="absolute top-3 right-12 bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded-lg">NEW ✨</div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.9 · 98 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">Special</span><span class="tag-sm">Age 8–17</span><span class="tag-sm">Tech</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">3D Game Development & Design</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Build real 3D games using Unity. For kids who love gaming — turn passion into skill.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-sm">💻</div>
                <span class="text-xs font-bold text-gray-600">Vikram Rout</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-amber-500">28/30</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:93%;background:linear-gradient(90deg,#F59E0B,#FCD34D)"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div><span class="font-black text-gray-900 text-lg">₹6,500</span><span class="text-gray-400 text-xs line-through ml-1">₹8,000</span><span class="text-xs text-gray-400 font-semibold">/3 months</span></div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

          <!-- CARD 9: English Speaking -->
          <div class="course-card fu" style="animation-delay:0.38s" data-cat="special" data-mode="online" data-session="group">
            <button class="wl-btn" onclick="event.stopPropagation();wl(this)"><i class="far fa-heart text-gray-400 text-sm"></i></button>
            <div class="course-thumb" style="background:linear-gradient(135deg,#E0F2FE,#BAE6FD)">
              <div class="course-thumb-emoji">🗣️</div>
              <div class="absolute top-3 left-3 flex gap-2">
                <span class="badge-online">🟢 Online</span>
                <span class="badge-personal">👤 Personal</span>
              </div>
              <div class="absolute bottom-3 left-3 bg-black/40 backdrop-blur text-white text-xs font-bold px-2 py-1 rounded-lg">⭐ 4.8 · 265 enrolled</div>
            </div>
            <div class="p-4">
              <div class="flex gap-1 mb-2">
                <span class="tag-sm">Special</span><span class="tag-sm">All Ages</span>
              </div>
              <h3 class="font-black text-gray-900 text-base mb-1">Public Speaking & English</h3>
              <p class="text-xs text-gray-500 mb-3 leading-relaxed">Build confidence, vocabulary and presentation skills. Live Zoom sessions with feedback.</p>
              <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-full bg-sky-100 flex items-center justify-center text-sm">🎤</div>
                <span class="text-xs font-bold text-gray-600">Shalini Roy</span>
                <span class="stars text-xs ml-auto">★★★★★</span>
              </div>
              <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-500 mb-1"><span>Seats filled</span><span class="text-teal-600">14/20</span></div>
                <div class="seats-bar"><div class="seats-fill" style="width:70%"></div></div>
              </div>
              <div class="flex items-center justify-between">
                <div><span class="font-black text-gray-900 text-lg">₹1,200</span><span class="text-xs text-gray-400 font-semibold">/month</span></div>
                <button class="btn-teal text-xs py-2 px-4" style="border-radius:12px">Enroll →</button>
              </div>
            </div>
          </div>

        </div><!-- /grid -->

        <!-- Pagination -->
        <div class="flex items-center justify-center gap-2 mt-10 fu">
          <button class="page-btn"><i class="fa fa-chevron-left text-xs"></i></button>
          <button class="page-btn on">1</button>
          <button class="page-btn">2</button>
          <button class="page-btn">3</button>
          <span class="text-gray-400 font-bold">…</span>
          <button class="page-btn">9</button>
          <button class="page-btn"><i class="fa fa-chevron-right text-xs"></i></button>
        </div>

        <!-- ── Module 1 Integration Banner ── -->
        <div class="m1-promo mt-12 p-8 md:p-10">
          <div class="relative flex flex-col md:flex-row items-center justify-between gap-8">
            <div>
              <div class="inline-flex items-center gap-2 bg-teal-500/20 border border-teal-500/30 text-teal-300 rounded-full px-3 py-1 text-xs font-bold mb-4">🔗 Connected with Module 1</div>
              <h3 class="text-2xl font-black text-white mb-2">Find Coaching for Your School's Curriculum</h3>
              <p class="text-slate-400 max-w-md">EmoIntel coaching classes are directly aligned with CBSE schools listed in our directory. Select your child's school and instantly see matching coaching courses.</p>
              <div class="flex flex-wrap gap-3 mt-5">
                <button class="school-link-card" onclick="goToSchools()" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px">
                  <div class="w-8 h-8 rounded-xl bg-teal-500/20 flex items-center justify-center text-lg">🏫</div>
                  <div>
                    <div class="text-white font-black text-xs">Browse Schools</div>
                    <div class="text-slate-400 text-xs">Find your child's school</div>
                  </div>
                  <i class="fa fa-arrow-right text-teal-400 text-xs ml-2"></i>
                </button>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3 flex-shrink-0">
              <a class="school-link-card" onclick="filterBySchool('Ryan International')" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px;cursor:pointer">
                <div class="school-link-icon" style="background:rgba(219,234,254,0.15)">🏫</div>
                <div>
                  <div class="text-white font-bold text-xs">Ryan Int'l School</div>
                  <div class="text-teal-400 text-xs">14 courses linked</div>
                </div>
              </a>
              <a class="school-link-card" onclick="filterBySchool('DAV')" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px;cursor:pointer">
                <div class="school-link-icon" style="background:rgba(219,234,254,0.15)">🌟</div>
                <div>
                  <div class="text-white font-bold text-xs">DAV Public School</div>
                  <div class="text-teal-400 text-xs">11 courses linked</div>
                </div>
              </a>
              <a class="school-link-card" onclick="filterBySchool('Aditya')" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px;cursor:pointer">
                <div class="school-link-icon" style="background:rgba(219,234,254,0.15)">🎓</div>
                <div>
                  <div class="text-white font-bold text-xs">Aditya Eng School</div>
                  <div class="text-teal-400 text-xs">9 courses linked</div>
                </div>
              </a>
              <a class="school-link-card" onclick="goToSchools()" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:10px 14px;cursor:pointer">
                <div class="school-link-icon" style="background:rgba(219,234,254,0.15)">➕</div>
                <div>
                  <div class="text-white font-bold text-xs">View All Schools</div>
                  <div class="text-teal-400 text-xs">200+ listed</div>
                </div>
              </a>
            </div>
          </div>
        </div>

        <!-- Tutor Hiring CTA -->
        <div class="mt-8 rounded-2xl overflow-hidden" style="background:linear-gradient(135deg,#F0FDFA,#CCFBF1);border:1.5px solid #99F6E4">
          <div class="p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
              <div class="inline-block bg-teal-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">👨‍🏫 We're Hiring — Bhubaneswar, Odisha</div>
              <h3 class="text-2xl font-black text-gray-900 mb-2">Are You an Expert Tutor?</h3>
              <p class="text-gray-600">Teach Class 5–12 subjects or hobby skills. Flexible hours, competitive pay, verified profile on EmoIntel.</p>
            </div>
            <div class="flex gap-3 flex-shrink-0">
              <button class="btn-teal" onclick="openTutor('anita')">View Tutor Profiles</button>
              <button class="btn-outline-teal" onclick="showToast('Redirecting to tutor application...')">Apply as Tutor</button>
            </div>
          </div>
        </div>

      </div><!-- /results -->
    </div>
  </div>
</div><!-- /listing -->

<!-- ═══════════════════════ COURSE DETAIL PAGE ═══════════════════════ -->
<div id="course-detail">

  <!-- Hero -->
  <div class="detail-hero">
    <div class="detail-hero-mesh"></div>
    <div class="hero-grid"></div>
    <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6">
      <div class="bc flex items-center mb-5">
        <a href="#">Home</a><span>/</span>
        <a href="#" onclick="backToListing();return false">Coaching</a><span>/</span>
        <span class="cur">CBSE Mathematics — Class 8–12</span>
      </div>

      <div class="grid lg:grid-cols-3 gap-8 pb-0">
        <!-- Left 2/3 -->
        <div class="lg:col-span-2">
          <div class="flex flex-wrap items-center gap-3 mb-3">
            <span class="badge-online">🟢 Online</span>
            <span class="badge-group">👥 Group Batch</span>
            <span class="bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded-full">⭐ Best Seller</span>
            <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full">🔗 School-Linked</span>
          </div>
          <h1 class="text-3xl md:text-4xl font-black text-white mb-3">CBSE Mathematics<br/><span class="text-teal-300">Class 8 to 12 — All Topics</span></h1>
          <p class="text-slate-300 text-base mb-5 max-w-xl leading-relaxed">Comprehensive CBSE Math coaching covering Algebra, Geometry, Trigonometry, Calculus & Statistics. Board exam pattern, weekly mock tests, doubt sessions included.</p>
          <div class="flex flex-wrap items-center gap-5 text-sm text-slate-300">
            <span><i class="fa fa-star text-yellow-400 mr-1"></i><strong class="text-white">4.9</strong> (312 reviews)</span>
            <span><i class="fa fa-users text-teal-400 mr-1"></i><strong class="text-white">312</strong> students enrolled</span>
            <span><i class="fa fa-clock text-blue-400 mr-1"></i>1 Year duration</span>
            <span><i class="fa fa-language text-purple-400 mr-1"></i>Hindi + English</span>
          </div>

          <!-- ── School link banner ── -->
          <div class="linked-school-banner mt-6 mb-2">
            <div class="w-10 h-10 rounded-xl bg-blue-200 flex items-center justify-center text-xl flex-shrink-0">🏫</div>
            <div class="flex-1">
              <div class="text-teal-800 font-black text-sm">Curriculum aligned with 14 CBSE schools</div>
              <div class="text-teal-600 text-xs font-semibold">Ryan Int'l School · DAV Public School · Aditya School +11 more</div>
            </div>
            <button class="btn-outline-teal text-xs py-1.5 px-4" style="border-radius:50px;font-size:11px" onclick="goToSchools()">View Schools</button>
          </div>
        </div>
        <!-- Right 1/3 — spacer (enroll box floats below) -->
        <div></div>
      </div>
    </div>
  </div>

  <!-- Tab Nav -->
  <div class="bg-white border-b border-gray-100 sticky top-16 z-40">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6">
      <div class="flex overflow-x-auto" style="scrollbar-width:none">
        <button class="detail-tab on" onclick="dtab('overview',this)">Overview</button>
        <button class="detail-tab" onclick="dtab('syllabus',this)">Syllabus</button>
        <button class="detail-tab" onclick="dtab('schedule',this)">Schedule & Batches</button>
        <button class="detail-tab" onclick="dtab('tutor',this)">Tutor</button>
        <button class="detail-tab" onclick="dtab('reviews',this)">Reviews (312)</button>
        <button class="detail-tab" onclick="dtab('schools',this)">🏫 Linked Schools</button>
        <button class="detail-tab" onclick="dtab('faq',this)">FAQ</button>
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="max-w-screen-xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex gap-8 items-start">

      <!-- Main column -->
      <div class="flex-1 min-w-0 space-y-8">

        <!-- ── OVERVIEW ── -->
        <div id="tab-overview" class="tab-pane on space-y-6">
          <!-- What you'll learn -->
          <div class="info-box">
            <div class="sec-pill">What You'll Learn</div>
            <h2 class="text-2xl font-black text-gray-900 mb-5">Course Highlights</h2>
            <div class="grid sm:grid-cols-2 gap-0">
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Complete CBSE Maths syllabus Class 8–12</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Weekly mock tests with board paper pattern</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Live doubt-clearing sessions twice a week</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Recorded sessions available after class</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Personalised progress reports to parents</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">JEE/competitive exam foundation for 11–12</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">Study materials & notes included (PDF)</div>
              </div>
              <div class="highlight-item">
                <div class="h-icon bg-teal-50"><i class="fa fa-check text-teal-600 text-xs"></i></div>
                <div class="text-sm font-700 text-gray-700">WhatsApp support group with tutor</div>
              </div>
            </div>
          </div>

          <!-- Course info grid -->
          <div class="info-box">
            <div class="sec-pill">Course Info</div>
            <h2 class="text-xl font-black text-gray-900 mb-4">At a Glance</h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Duration</div><div class="font-black text-gray-900">1 Year (12 months)</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Classes per Week</div><div class="font-black text-gray-900">3 sessions / week</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Session Length</div><div class="font-black text-gray-900">90 minutes</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Batch Size</div><div class="font-black text-gray-900">Max 30 students</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Language</div><div class="font-black text-gray-900">Hindi + English</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Certificate</div><div class="font-black text-gray-900">EmoIntel + Tutor</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Platform</div><div class="font-black text-gray-900">Zoom / Google Meet</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Mode</div><div class="font-black text-gray-900">Online (Live)</div></div>
              <div class="p-4 rounded-xl" style="background:var(--surface)"><div class="text-xs font-bold text-gray-400 mb-1">Target</div><div class="font-black text-gray-900">CBSE Class 8–12</div></div>
            </div>
          </div>

          <!-- Free preview -->
          <div class="info-box">
            <div class="sec-pill">Free Preview</div>
            <h2 class="text-xl font-black text-gray-900 mb-4">Watch Sample Class</h2>
            <div class="video-thumb" onclick="showToast('Preview video opening...')">
              <div class="hero-grid" style="border-radius:16px"></div>
              <div class="text-6xl mb-4 relative">📐</div>
              <div class="play-btn relative">
                <i class="fa fa-play text-white ml-1"></i>
              </div>
              <div class="mt-4 text-slate-300 font-bold text-sm relative">Chapter 1: Introduction to Algebra — Free Preview (15 min)</div>
            </div>
          </div>
        </div>

        <!-- ── SYLLABUS ── -->
        <div id="tab-syllabus" class="tab-pane space-y-4">
          <div class="info-box">
            <div class="sec-pill">Syllabus</div>
            <h2 class="text-2xl font-black text-gray-900 mb-5">Complete Course Syllabus</h2>
            <p class="text-sm text-gray-500 mb-5">Covers the full CBSE Mathematics syllabus from Class 8 through 12, structured into logical learning units.</p>

            <div id="acc">
              <!-- Unit 1 -->
              <div class="acc-item">
                <div class="acc-head" onclick="toggleAcc(this)">
                  <div class="flex items-center gap-3"><span class="w-7 h-7 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-black">1</span><span>Class 8 — Foundational Algebra & Geometry</span></div>
                  <i class="fa fa-chevron-down acc-icon text-gray-400"></i>
                </div>
                <div class="acc-body">
                  <div class="pl-10 space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-teal-400 text-xs"></i> Rational Numbers (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-teal-400 text-xs"></i> Linear Equations in One Variable (2 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-teal-400 text-xs"></i> Quadrilaterals & Practical Geometry (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-teal-400 text-xs"></i> Data Handling & Introduction to Graphs (2 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-teal-400 text-xs"></i> Algebraic Expressions (3 sessions)</div>
                    <div class="flex items-center gap-2 text-amber-600"><i class="fa fa-file-alt text-xs"></i> Unit Test + Revision</div>
                  </div>
                </div>
              </div>
              <!-- Unit 2 -->
              <div class="acc-item">
                <div class="acc-head" onclick="toggleAcc(this)">
                  <div class="flex items-center gap-3"><span class="w-7 h-7 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-black">2</span><span>Class 9 — Number Systems & Coordinate Geometry</span></div>
                  <i class="fa fa-chevron-down acc-icon text-gray-400"></i>
                </div>
                <div class="acc-body">
                  <div class="pl-10 space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-blue-400 text-xs"></i> Number Systems — Real Numbers (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-blue-400 text-xs"></i> Polynomials (4 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-blue-400 text-xs"></i> Coordinate Geometry (2 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-blue-400 text-xs"></i> Triangles & Circles (4 sessions)</div>
                    <div class="flex items-center gap-2 text-amber-600"><i class="fa fa-file-alt text-xs"></i> SA1 Mock Test</div>
                  </div>
                </div>
              </div>
              <!-- Unit 3 -->
              <div class="acc-item">
                <div class="acc-head" onclick="toggleAcc(this)">
                  <div class="flex items-center gap-3"><span class="w-7 h-7 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xs font-black">3</span><span>Class 10 — Board Exam Preparation</span></div>
                  <i class="fa fa-chevron-down acc-icon text-gray-400"></i>
                </div>
                <div class="acc-body">
                  <div class="pl-10 space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-purple-400 text-xs"></i> Real Numbers & Polynomials (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-purple-400 text-xs"></i> Pair of Linear Equations (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-purple-400 text-xs"></i> Quadratic Equations (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-purple-400 text-xs"></i> Trigonometry (4 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-purple-400 text-xs"></i> Circles, Areas, Probability (5 sessions)</div>
                    <div class="flex items-center gap-2 text-rose-500 font-bold"><i class="fa fa-trophy text-xs"></i> Full Board Pattern Mock — 3 papers</div>
                  </div>
                </div>
              </div>
              <!-- Unit 4 -->
              <div class="acc-item">
                <div class="acc-head" onclick="toggleAcc(this)">
                  <div class="flex items-center gap-3"><span class="w-7 h-7 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-black">4</span><span>Class 11–12 — Advanced Mathematics + JEE Basics</span></div>
                  <i class="fa fa-chevron-down acc-icon text-gray-400"></i>
                </div>
                <div class="acc-body">
                  <div class="pl-10 space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-amber-400 text-xs"></i> Sets, Relations & Functions (3 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-amber-400 text-xs"></i> Limits, Derivatives & Integrals (6 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-amber-400 text-xs"></i> 3D Geometry & Vectors (4 sessions)</div>
                    <div class="flex items-center gap-2"><i class="fa fa-play-circle text-amber-400 text-xs"></i> Probability & Statistics (3 sessions)</div>
                    <div class="flex items-center gap-2 text-rose-500 font-bold"><i class="fa fa-trophy text-xs"></i> Board + JEE/Competitive Mock Tests</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ── SCHEDULE ── -->
        <div id="tab-schedule" class="tab-pane space-y-6">
          <div class="info-box">
            <div class="sec-pill">Batches & Schedule</div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Pick Your Batch</h2>
            <p class="text-sm text-gray-500 mb-6">Select the batch timing that works best for your schedule. All batches cover the same syllabus.</p>

            <div class="grid md:grid-cols-2 gap-4" id="batch-slots">
              <div class="slot-card" onclick="pickSlot(this)">
                <div class="flex justify-between items-start mb-2">
                  <span class="font-black text-gray-900 text-sm">Morning Batch — A</span>
                  <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">Available</span>
                </div>
                <div class="text-xs text-gray-500 font-semibold space-y-1">
                  <div><i class="fa fa-clock text-teal-500 mr-1"></i>Mon, Wed, Fri · 7:00 AM – 8:30 AM</div>
                  <div><i class="fa fa-users text-teal-500 mr-1"></i>22/30 seats filled</div>
                  <div><i class="fa fa-calendar text-teal-500 mr-1"></i>Starts: 1st of every month</div>
                </div>
              </div>
              <div class="slot-card" onclick="pickSlot(this)">
                <div class="flex justify-between items-start mb-2">
                  <span class="font-black text-gray-900 text-sm">Afternoon Batch — B</span>
                  <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">Available</span>
                </div>
                <div class="text-xs text-gray-500 font-semibold space-y-1">
                  <div><i class="fa fa-clock text-teal-500 mr-1"></i>Tue, Thu, Sat · 2:00 PM – 3:30 PM</div>
                  <div><i class="fa fa-users text-teal-500 mr-1"></i>15/30 seats filled</div>
                  <div><i class="fa fa-calendar text-teal-500 mr-1"></i>Starts: 1st of every month</div>
                </div>
              </div>
              <div class="slot-card" onclick="pickSlot(this)">
                <div class="flex justify-between items-start mb-2">
                  <span class="font-black text-gray-900 text-sm">Evening Batch — C</span>
                  <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">Available</span>
                </div>
                <div class="text-xs text-gray-500 font-semibold space-y-1">
                  <div><i class="fa fa-clock text-teal-500 mr-1"></i>Mon, Wed, Fri · 6:00 PM – 7:30 PM</div>
                  <div><i class="fa fa-users text-teal-500 mr-1"></i>28/30 seats filled</div>
                  <div><i class="fa fa-calendar text-teal-500 mr-1"></i>Starts: 1st of every month</div>
                </div>
              </div>
              <div class="slot-card" style="opacity:0.5;pointer-events:none">
                <div class="flex justify-between items-start mb-2">
                  <span class="font-black text-gray-900 text-sm">Weekend Batch — D</span>
                  <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-0.5 rounded-full">Full</span>
                </div>
                <div class="text-xs text-gray-500 font-semibold space-y-1">
                  <div><i class="fa fa-clock text-teal-500 mr-1"></i>Sat, Sun · 10:00 AM – 12:00 PM</div>
                  <div><i class="fa fa-users text-red-400 mr-1"></i>30/30 — Waitlist open</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Full schedule table -->
          <div class="info-box">
            <h3 class="font-black text-gray-900 text-lg mb-4">Weekly Class Schedule</h3>
            <div class="overflow-x-auto">
              <table class="w-full text-sm sched-table">
                <thead><tr>
                  <th>Day</th><th>Time</th><th>Topic</th><th>Tutor</th><th>Type</th>
                </tr></thead>
                <tbody>
                  <tr class="hover-row"><td class="p-3 font-bold">Monday</td><td>7:00–8:30 AM / 6:00–7:30 PM</td><td>New Chapter / Theory</td><td>Anita Sharma</td><td><span class="badge-online">Live</span></td></tr>
                  <tr class="hover-row"><td class="p-3 font-bold">Tuesday</td><td>2:00–3:30 PM</td><td>Practice Problems</td><td>Anita Sharma</td><td><span class="badge-online">Live</span></td></tr>
                  <tr class="hover-row"><td class="p-3 font-bold">Wednesday</td><td>7:00–8:30 AM / 6:00–7:30 PM</td><td>Continuation + Examples</td><td>Anita Sharma</td><td><span class="badge-online">Live</span></td></tr>
                  <tr class="hover-row"><td class="p-3 font-bold">Thursday</td><td>2:00–3:30 PM</td><td>Doubt-Clearing Session</td><td>Anita Sharma</td><td><span class="badge-hybrid">Q&A</span></td></tr>
                  <tr class="hover-row"><td class="p-3 font-bold">Friday</td><td>7:00–8:30 AM / 6:00–7:30 PM</td><td>Revision + Test Prep</td><td>Anita Sharma</td><td><span class="badge-online">Live</span></td></tr>
                  <tr class="hover-row"><td class="p-3 font-bold">Saturday</td><td>Flexible</td><td>Weekly Mock Test</td><td>Self-paced</td><td><span class="badge-offline">Offline</span></td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ── TUTOR ── -->
        <div id="tab-tutor" class="tab-pane space-y-6">
          <div class="info-box">
            <div class="sec-pill">Your Tutor</div>
            <h2 class="text-2xl font-black text-gray-900 mb-5">Meet Anita Sharma</h2>
            <div class="flex items-start gap-5 mb-6">
              <div class="tutor-avatar" style="background:linear-gradient(135deg,#CCFBF1,#99F6E4)">👩‍🏫</div>
              <div>
                <div class="font-black text-gray-900 text-xl mb-1">Anita Sharma</div>
                <div class="text-sm text-gray-500 font-semibold mb-2">M.Sc. Mathematics, B.Ed. · 12 years experience</div>
                <div class="flex flex-wrap items-center gap-4 text-sm">
                  <span class="stars">★★★★★</span><span class="text-gray-500 text-xs">(312 reviews)</span>
                  <span class="text-gray-400">·</span>
                  <span class="text-gray-600 font-semibold"><i class="fa fa-users text-teal-500 mr-1"></i>800+ students taught</span>
                  <span class="text-gray-400">·</span>
                  <span class="text-gray-600 font-semibold"><i class="fa fa-check-circle text-teal-500 mr-1"></i>EmoIntel Verified</span>
                </div>
              </div>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed mb-5">Anita is a passionate mathematics educator with 12 years of teaching experience at school and coaching level. She specialises in making complex concepts simple through visual analogies and step-by-step problem solving. Her students consistently score 90%+ in board exams.</p>
            <div class="grid sm:grid-cols-3 gap-4 mb-5">
              <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                <div class="text-2xl font-black text-teal-600">800+</div>
                <div class="text-xs text-gray-500 font-semibold">Students Taught</div>
              </div>
              <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                <div class="text-2xl font-black text-teal-600">94%</div>
                <div class="text-xs text-gray-500 font-semibold">Students Score 90%+</div>
              </div>
              <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                <div class="text-2xl font-black text-teal-600">12 yrs</div>
                <div class="text-xs text-gray-500 font-semibold">Teaching Experience</div>
              </div>
            </div>
            <div class="flex flex-wrap gap-2">
              <span class="tag-sm">Mathematics</span>
              <span class="tag-sm">CBSE Class 8–12</span>
              <span class="tag-sm">JEE Foundation</span>
              <span class="tag-sm">Board Exam Prep</span>
              <span class="tag-sm">Hindi + English</span>
            </div>
            <div class="mt-5 flex gap-3">
              <button class="btn-teal text-sm py-2.5 px-5" style="border-radius:50px" onclick="openTutor('anita')">View Full Profile</button>
              <button class="btn-outline-teal text-sm py-2.5 px-5" style="border-radius:50px" onclick="showToast('Message sent to Anita Sharma!')">Send Message</button>
            </div>
          </div>

          <!-- Other tutors for this subject -->
          <div class="info-box">
            <h3 class="font-black text-gray-900 text-lg mb-4">Other Available Tutors for Maths</h3>
            <div class="grid sm:grid-cols-2 gap-4">
              <div class="tutor-card flex items-center gap-4" onclick="openTutor('rajan')">
                <div class="tutor-avatar" style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE);width:52px;height:52px;font-size:26px">👨‍🏫</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">Rajan Mishra</div>
                  <div class="text-xs text-gray-400 font-semibold">8 yrs exp · Class 10–12</div>
                  <div class="stars text-xs">★★★★★ <span class="text-gray-400">(189)</span></div>
                </div>
                <i class="fa fa-arrow-right text-gray-300 ml-auto text-sm"></i>
              </div>
              <div class="tutor-card flex items-center gap-4" onclick="openTutor('sunita')">
                <div class="tutor-avatar" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A);width:52px;height:52px;font-size:26px">👩‍💼</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">Sunita Roy</div>
                  <div class="text-xs text-gray-400 font-semibold">6 yrs exp · Class 5–9</div>
                  <div class="stars text-xs">★★★★ <span class="text-gray-400">(142)</span></div>
                </div>
                <i class="fa fa-arrow-right text-gray-300 ml-auto text-sm"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- ── REVIEWS ── -->
        <div id="tab-reviews" class="tab-pane space-y-6">
          <div class="info-box">
            <div class="sec-pill">Student Reviews</div>
            <h2 class="text-xl font-black text-gray-900 mb-5">Ratings & Feedback</h2>
            <div class="grid md:grid-cols-2 gap-8 mb-6">
              <div class="flex items-center gap-6">
                <div class="text-center">
                  <div class="text-6xl font-black text-gray-900">4.9</div>
                  <div class="stars text-2xl">★★★★★</div>
                  <div class="text-xs text-gray-400 font-semibold mt-1">312 reviews</div>
                </div>
                <div class="flex-1 space-y-2">
                  <div class="flex items-center gap-2"><span class="text-xs font-bold w-5 text-right">5</span><div class="r-track"><div class="r-fill" style="width:84%"></div></div><span class="text-xs text-gray-400 w-8">84%</span></div>
                  <div class="flex items-center gap-2"><span class="text-xs font-bold w-5 text-right">4</span><div class="r-track"><div class="r-fill" style="width:11%"></div></div><span class="text-xs text-gray-400 w-8">11%</span></div>
                  <div class="flex items-center gap-2"><span class="text-xs font-bold w-5 text-right">3</span><div class="r-track"><div class="r-fill" style="width:3%"></div></div><span class="text-xs text-gray-400 w-8">3%</span></div>
                  <div class="flex items-center gap-2"><span class="text-xs font-bold w-5 text-right">2</span><div class="r-track"><div class="r-fill" style="width:1%"></div></div><span class="text-xs text-gray-400 w-8">1%</span></div>
                  <div class="flex items-center gap-2"><span class="text-xs font-bold w-5 text-right">1</span><div class="r-track"><div class="r-fill" style="width:1%"></div></div><span class="text-xs text-gray-400 w-8">1%</span></div>
                </div>
              </div>
              <div class="space-y-3">
                <div class="flex justify-between text-sm"><span class="font-bold text-gray-600">Teaching Quality</span><div><span class="stars">★★★★★</span><span class="text-gray-400 text-xs ml-1">4.9</span></div></div>
                <div class="flex justify-between text-sm"><span class="font-bold text-gray-600">Content Quality</span><div><span class="stars">★★★★★</span><span class="text-gray-400 text-xs ml-1">4.8</span></div></div>
                <div class="flex justify-between text-sm"><span class="font-bold text-gray-600">Doubt Solving</span><div><span class="stars">★★★★★</span><span class="text-gray-400 text-xs ml-1">4.9</span></div></div>
                <div class="flex justify-between text-sm"><span class="font-bold text-gray-600">Value for Money</span><div><span class="stars">★★★★</span><span class="stars-empty">★</span><span class="text-gray-400 text-xs ml-1">4.7</span></div></div>
              </div>
            </div>
            <div class="space-y-4">
              <div class="review-card">
                <div class="flex items-start gap-3 mb-2">
                  <div class="w-9 h-9 rounded-full bg-teal-100 flex items-center justify-center font-black text-teal-700 text-sm">P</div>
                  <div>
                    <div class="flex justify-between items-center"><span class="font-black text-gray-900 text-sm">Priya Nayak, parent</span><span class="text-xs text-gray-400">1 month ago</span></div>
                    <div class="text-xs text-gray-400">Ward: Class 10 student, DAV Public School</div>
                    <div class="stars text-xs mt-0.5">★★★★★</div>
                  </div>
                </div>
                <p class="text-sm text-gray-600">"Anita ma'am is brilliant. My daughter went from 62% to 88% in one term. The doubt sessions are very helpful and she responds on WhatsApp too. Best coaching I've found in Bhubaneswar."</p>
              </div>
              <div class="review-card">
                <div class="flex items-start gap-3 mb-2">
                  <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center font-black text-blue-700 text-sm">R</div>
                  <div>
                    <div class="flex justify-between items-center"><span class="font-black text-gray-900 text-sm">Rakesh Panda</span><span class="text-xs text-gray-400">2 months ago</span></div>
                    <div class="text-xs text-gray-400">Class 12 student, Ryan International</div>
                    <div class="stars text-xs mt-0.5">★★★★★</div>
                  </div>
                </div>
                <p class="text-sm text-gray-600">"The way calculus was explained is mind-blowing. I always feared derivatives but now I enjoy them. The JEE prep modules at the end are very useful. 10/10 recommend."</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ── LINKED SCHOOLS (Module 1 Integration) ── -->
        <div id="tab-schools" class="tab-pane space-y-6">
          <div class="info-box">
            <div class="sec-pill">🏫 Module 1 — School Integration</div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">Schools This Course is Linked To</h2>
            <p class="text-sm text-gray-500 mb-6">This CBSE Mathematics course is curriculum-aligned with the following schools listed on EmoIntel. Parents from these schools get priority admission and curriculum-specific study materials.</p>

            <div class="grid md:grid-cols-2 gap-4 mb-8">
              <a class="school-link-card" onclick="goToSchools()">
                <div class="school-link-icon">🏫</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">Ryan International School, Nashik</div>
                  <div class="text-xs text-gray-400 font-semibold">CBSE · Class 1–12 · 142 reviews</div>
                  <div class="stars text-xs mt-0.5">★★★★★</div>
                </div>
                <i class="fa fa-arrow-right text-teal-400 text-sm ml-auto"></i>
              </a>
              <a class="school-link-card" onclick="goToSchools()">
                <div class="school-link-icon" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A)">🌟</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">DAV Public School, Bhubaneswar</div>
                  <div class="text-xs text-gray-400 font-semibold">CBSE · Class 1–12 · 210 reviews</div>
                  <div class="stars text-xs mt-0.5">★★★★★</div>
                </div>
                <i class="fa fa-arrow-right text-teal-400 text-sm ml-auto"></i>
              </a>
              <a class="school-link-card" onclick="goToSchools()">
                <div class="school-link-icon" style="background:linear-gradient(135deg,#D1FAE5,#A7F3D0)">🎓</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">Aditya English Medium School, Pune</div>
                  <div class="text-xs text-gray-400 font-semibold">ICSE · Class 1–10 · 89 reviews</div>
                  <div class="stars text-xs mt-0.5">★★★★</div>
                </div>
                <i class="fa fa-arrow-right text-teal-400 text-sm ml-auto"></i>
              </a>
              <a class="school-link-card" onclick="goToSchools()">
                <div class="school-link-icon" style="background:linear-gradient(135deg,#E0F2FE,#BAE6FD)">🏛️</div>
                <div>
                  <div class="font-black text-gray-900 text-sm">Parle Tilak Vidyalaya, Mumbai</div>
                  <div class="text-xs text-gray-400 font-semibold">CBSE · Class 1–12 · 187 reviews</div>
                  <div class="stars text-xs mt-0.5">★★★★★</div>
                </div>
                <i class="fa fa-arrow-right text-teal-400 text-sm ml-auto"></i>
              </a>
            </div>

            <!-- School-specific benefits -->
            <div class="rounded-xl p-5" style="background:var(--surface);border:1px solid var(--border)">
              <h4 class="font-black text-gray-900 mb-3">Benefits for School-Linked Enrollments</h4>
              <div class="grid sm:grid-cols-2 gap-3">
                <div class="flex items-start gap-2"><div class="h-icon bg-teal-50 mt-0.5"><i class="fa fa-check text-teal-600 text-xs"></i></div><div class="text-sm text-gray-600"><strong>Curriculum sync</strong> — content follows your school's exact syllabus and chapter sequence</div></div>
                <div class="flex items-start gap-2"><div class="h-icon bg-teal-50 mt-0.5"><i class="fa fa-check text-teal-600 text-xs"></i></div><div class="text-sm text-gray-600"><strong>Exam paper style</strong> — mock tests match your school's internal exam pattern</div></div>
                <div class="flex items-start gap-2"><div class="h-icon bg-teal-50 mt-0.5"><i class="fa fa-check text-teal-600 text-xs"></i></div><div class="text-sm text-gray-600"><strong>Tutor coordination</strong> — tutor is familiar with your school's pace and standards</div></div>
                <div class="flex items-start gap-2"><div class="h-icon bg-teal-50 mt-0.5"><i class="fa fa-check text-teal-600 text-xs"></i></div><div class="text-sm text-gray-600"><strong>Priority enrollment</strong> — students from linked schools get batch preference</div></div>
              </div>
            </div>

            <div class="mt-5 text-center">
              <p class="text-sm text-gray-500 mb-3">Don't see your school? Browse our full school directory.</p>
              <button class="btn-outline-teal" onclick="goToSchools()"><i class="fa fa-school mr-2"></i>Browse All Schools</button>
            </div>
          </div>
        </div>

        <!-- ── FAQ ── -->
        <div id="tab-faq" class="tab-pane">
          <div class="info-box">
            <div class="sec-pill">FAQ</div>
            <h2 class="text-xl font-black text-gray-900 mb-5">Frequently Asked Questions</h2>
            <div id="faq-acc">
              <div class="acc-item"><div class="acc-head" onclick="toggleAcc(this)"><span>Can I switch from group to personal coaching?</span><i class="fa fa-chevron-down acc-icon text-gray-400"></i></div><div class="acc-body"><p class="text-sm text-gray-600">Yes, you can upgrade to a personal coaching session at any point. The fee difference will be adjusted. Contact our support team or your tutor directly.</p></div></div>
              <div class="acc-item"><div class="acc-head" onclick="toggleAcc(this)"><span>What if I miss a class?</span><i class="fa fa-chevron-down acc-icon text-gray-400"></i></div><div class="acc-body"><p class="text-sm text-gray-600">All live sessions are recorded. You'll get access to recordings within 24 hours of the class. You can also attend a doubt session to cover missed topics.</p></div></div>
              <div class="acc-item"><div class="acc-head" onclick="toggleAcc(this)"><span>Is there a trial or free demo class?</span><i class="fa fa-chevron-down acc-icon text-gray-400"></i></div><div class="acc-body"><p class="text-sm text-gray-600">Yes! We offer a free demo class before enrollment. You can also watch the free sample video on this page. Register for the demo from the enrollment form.</p></div></div>
              <div class="acc-item"><div class="acc-head" onclick="toggleAcc(this)"><span>What is the refund policy?</span><i class="fa fa-chevron-down acc-icon text-gray-400"></i></div><div class="acc-body"><p class="text-sm text-gray-600">Full refund within 7 days of enrollment if you're unsatisfied. Partial refund (pro-rated) up to 30 days. After 30 days, no refund is available.</p></div></div>
              <div class="acc-item"><div class="acc-head" onclick="toggleAcc(this)"><span>How are progress reports sent to parents?</span><i class="fa fa-chevron-down acc-icon text-gray-400"></i></div><div class="acc-body"><p class="text-sm text-gray-600">Monthly progress reports are emailed to parents. You can also view real-time progress, test scores and attendance from the parent dashboard.</p></div></div>
            </div>
          </div>
        </div>

      </div><!-- /main col -->

      <!-- ── ENROLL SIDEBAR ── -->
      <div class="w-80 shrink-0 hidden lg:block">
        <div class="enroll-box">
          <div class="enroll-top">
            <div class="flex items-center gap-2 mb-2">
              <span class="w-2 h-2 rounded-full bg-green-300" style="animation:pulse 2s infinite"></span>
              <span class="text-white text-xs font-bold">Enrollments Open Now</span>
            </div>
            <div class="flex items-end gap-2 mb-1">
              <span class="text-3xl font-black text-white">₹2,000</span>
              <span class="text-teal-200 text-sm line-through mb-1">₹2,500</span>
            </div>
            <div class="text-teal-100 text-xs font-semibold">Per month · Group batch</div>
            <div class="mt-3 flex items-center gap-2 text-xs text-teal-100">
              <i class="fa fa-clock"></i>
              <span>Only <strong class="text-white">8 seats</strong> remaining in morning batch</span>
            </div>
          </div>
          <div class="p-5 space-y-3">
            <input class="f-input" placeholder="Student / Parent Name *" type="text"/>
            <input class="f-input" placeholder="Phone Number *" type="tel"/>
            <input class="f-input" placeholder="Email Address *" type="email"/>
            <select class="f-input f-select">
              <option value="">Select Class *</option>
              <option>Class 8</option>
              <option>Class 9</option>
              <option>Class 10</option>
              <option>Class 11 (Maths)</option>
              <option>Class 12 (Maths)</option>
            </select>
            <select class="f-input f-select">
              <option value="">Select Batch *</option>
              <option>Morning — Mon/Wed/Fri 7:00 AM</option>
              <option>Afternoon — Tue/Thu/Sat 2:00 PM</option>
              <option>Evening — Mon/Wed/Fri 6:00 PM</option>
            </select>
            <select class="f-input f-select">
              <option value="">Session Type</option>
              <option>Group (₹2,000/mo)</option>
              <option>Personal 1-on-1 (₹4,500/mo)</option>
            </select>
            <select class="f-input f-select">
              <option value="">Linked School (optional)</option>
              <option>Ryan International School</option>
              <option>DAV Public School</option>
              <option>Aditya Eng Medium</option>
              <option>Other</option>
            </select>
            <label class="flex items-center gap-2 text-xs font-semibold text-gray-500 cursor-pointer">
              <input type="checkbox" class="accent-teal-600"> I'd like a free demo class first
            </label>
            <button class="btn-teal w-full" style="border-radius:14px;justify-content:center" onclick="showToast('Enrollment request sent! We will contact you within 2 hours.')">
              Enroll Now <i class="fa fa-arrow-right"></i>
            </button>
            <button class="btn-ghost w-full" style="border-radius:14px;justify-content:center">
              <i class="fab fa-whatsapp text-green-500"></i> WhatsApp Enquiry
            </button>
            <div class="flex items-center gap-2 pt-1">
              <i class="fa fa-shield-alt text-teal-500 text-sm"></i>
              <span class="text-xs text-gray-400 font-semibold">7-day money-back guarantee</span>
            </div>
          </div>
        </div>

        <!-- Other courses by tutor -->
        <div class="mt-5 info-box">
          <h4 class="font-black text-gray-900 text-sm mb-3">More by Anita Sharma</h4>
          <div class="space-y-3">
            <div class="flex items-center gap-3 cursor-pointer hover:bg-teal-50 rounded-xl p-2 -m-2 transition-colors">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background:var(--surface)">📐</div>
              <div><div class="font-black text-xs text-gray-900">JEE Maths Foundation</div><div class="text-xs text-gray-400">Class 11–12 · ₹3,200/mo</div></div>
            </div>
            <div class="flex items-center gap-3 cursor-pointer hover:bg-teal-50 rounded-xl p-2 -m-2 transition-colors">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background:var(--surface)">🧮</div>
              <div><div class="font-black text-xs text-gray-900">Vedic Maths for Kids</div><div class="text-xs text-gray-400">Class 5–8 · ₹1,200/mo</div></div>
            </div>
          </div>
        </div>

        <!-- Module 1 school shortcut -->
        <div class="mt-5 info-box" style="background:var(--teal-l);border-color:#99F6E4">
          <div class="text-2xl mb-2">🏫</div>
          <div class="font-black text-gray-900 text-sm mb-1">Is your school listed?</div>
          <p class="text-xs text-teal-800 mb-3">Link your school to get curriculum-aligned coaching</p>
          <button class="btn-outline-teal w-full text-xs py-2" style="border-radius:12px;justify-content:center" onclick="goToSchools()">Browse Schools Directory</button>
        </div>
      </div><!-- /sidebar -->

    </div>
  </div>

  <div class="max-w-screen-xl mx-auto px-4 sm:px-6 pb-10">
    <button onclick="backToListing()" class="btn-ghost"><i class="fa fa-arrow-left"></i> Back to All Courses</button>
  </div>
</div><!-- /course-detail -->


<!-- ═══════════════════════ TUTOR PROFILE PAGE ═══════════════════════ -->
<div id="tutor-detail">
  <div class="tutor-hero">
    <div class="bc flex items-center mb-5 relative max-w-screen-xl mx-auto px-4 sm:px-6">
      <a href="#" onclick="backToListing();return false">Home</a><span>/</span>
      <a href="#" onclick="backToListing();return false">Coaching</a><span>/</span>
      <span class="cur">Tutor Profile</span>
    </div>
    <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6 pb-10">
      <div class="flex flex-col md:flex-row gap-6 items-start">
        <div class="tutor-big-avatar">👩‍🏫</div>
        <div>
          <div class="flex flex-wrap gap-3 mb-3">
            <span class="bg-teal-500 text-white text-xs font-bold px-3 py-1 rounded-full">✓ EmoIntel Verified</span>
            <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full">⭐ Top Tutor</span>
            <span class="bg-sky-500 text-white text-xs font-bold px-3 py-1 rounded-full">Background Checked</span>
          </div>
          <h1 class="text-3xl font-black text-white mb-1">Anita Sharma</h1>
          <div class="text-slate-300 text-sm mb-3">M.Sc. Mathematics · B.Ed. · 12 years experience</div>
          <div class="flex flex-wrap gap-4 text-sm text-slate-300">
            <span><i class="fa fa-star text-yellow-400 mr-1"></i><strong class="text-white">4.9</strong> (312 reviews)</span>
            <span><i class="fa fa-users text-teal-400 mr-1"></i>800+ students</span>
            <span><i class="fa fa-map-marker text-pink-400 mr-1"></i>Bhubaneswar, Odisha</span>
            <span><i class="fa fa-language text-purple-400 mr-1"></i>Hindi + English</span>
          </div>
          <div class="flex flex-wrap gap-2 mt-4">
            <span class="tag-sm" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Mathematics</span>
            <span class="tag-sm" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">CBSE</span>
            <span class="tag-sm" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Class 8–12</span>
            <span class="tag-sm" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Online + Offline</span>
          </div>
          <div class="flex gap-3 mt-5">
            <button class="btn-teal text-sm py-2.5 px-6" style="border-radius:50px" onclick="showToast('Booking free demo class...')">Book Free Demo</button>
            <button class="btn-ghost" style="border-color:rgba(255,255,255,0.25);color:rgba(255,255,255,0.8)" onclick="showToast('Message sent to Anita!')">Send Message</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="max-w-screen-xl mx-auto px-4 sm:px-6 py-10">
    <div class="flex gap-8">
      <div class="flex-1 space-y-6">
        <div class="info-box">
          <div class="sec-pill">About</div>
          <h2 class="text-xl font-black text-gray-900 mb-3">About Anita Sharma</h2>
          <p class="text-gray-600 text-sm leading-relaxed mb-4">Anita Sharma is one of EmoIntel's most highly rated mathematics tutors with 12 years of teaching experience. She holds an M.Sc. in Mathematics and B.Ed., and has taught students from Class 8 through 12 at coaching institutes, schools, and online platforms.</p>
          <p class="text-gray-600 text-sm leading-relaxed">Her teaching philosophy is based on <strong>conceptual clarity first, speed second</strong> — making sure students understand the "why" before the "how". She's known for her patience and ability to simplify complex topics like Calculus and 3D Geometry.</p>
          <div class="grid grid-cols-4 gap-4 mt-6">
            <div class="text-center p-3 rounded-xl" style="background:var(--surface)"><div class="text-2xl font-black text-teal-600">800+</div><div class="text-xs text-gray-500 font-semibold">Students</div></div>
            <div class="text-center p-3 rounded-xl" style="background:var(--surface)"><div class="text-2xl font-black text-teal-600">12 yrs</div><div class="text-xs text-gray-500 font-semibold">Experience</div></div>
            <div class="text-center p-3 rounded-xl" style="background:var(--surface)"><div class="text-2xl font-black text-teal-600">94%</div><div class="text-xs text-gray-500 font-semibold">Score 90%+</div></div>
            <div class="text-center p-3 rounded-xl" style="background:var(--surface)"><div class="text-2xl font-black text-teal-600">3</div><div class="text-xs text-gray-500 font-semibold">Active Courses</div></div>
          </div>
        </div>

        <!-- Tutor's courses -->
        <div class="info-box">
          <h3 class="font-black text-gray-900 text-lg mb-4">Courses by Anita Sharma</h3>
          <div class="space-y-3">
            <div class="flex items-center gap-4 p-3 rounded-xl cursor-pointer hover:bg-teal-50 transition-colors border border-transparent hover:border-teal-200" onclick="openCourse('maths')">
              <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A)">🔢</div>
              <div class="flex-1">
                <div class="font-black text-gray-900 text-sm">CBSE Mathematics — Class 8 to 12</div>
                <div class="flex items-center gap-3 text-xs text-gray-400 mt-0.5">
                  <span>⭐ 4.9 (312)</span><span>·</span><span>312 enrolled</span><span>·</span><span class="badge-online">Online</span>
                </div>
              </div>
              <div class="font-black text-gray-900">₹2,000<span class="text-xs text-gray-400 font-semibold">/mo</span></div>
              <i class="fa fa-arrow-right text-gray-300"></i>
            </div>
            <div class="flex items-center gap-4 p-3 rounded-xl cursor-pointer hover:bg-teal-50 transition-colors border border-transparent hover:border-teal-200">
              <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl" style="background:linear-gradient(135deg,#EDE9FE,#C4B5FD)">📐</div>
              <div class="flex-1">
                <div class="font-black text-gray-900 text-sm">JEE Maths Foundation — Class 11 & 12</div>
                <div class="flex items-center gap-3 text-xs text-gray-400 mt-0.5"><span>⭐ 4.8 (89)</span><span>·</span><span>89 enrolled</span><span>·</span><span class="badge-online">Online</span></div>
              </div>
              <div class="font-black text-gray-900">₹3,200<span class="text-xs text-gray-400 font-semibold">/mo</span></div>
              <i class="fa fa-arrow-right text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="w-80 shrink-0 hidden lg:block space-y-5">
        <div class="enroll-box">
          <div class="enroll-top">
            <div class="font-black text-white text-lg mb-1">Book a Free Demo</div>
            <p class="text-teal-100 text-xs">30-minute free trial session with Anita</p>
          </div>
          <div class="p-5 space-y-3">
            <input class="f-input" placeholder="Your Name *" type="text"/>
            <input class="f-input" placeholder="Phone *" type="tel"/>
            <select class="f-input f-select">
              <option>Select Class / Grade</option>
              <option>Class 8</option><option>Class 9</option>
              <option>Class 10</option><option>Class 11</option><option>Class 12</option>
            </select>
            <select class="f-input f-select">
              <option>Preferred Time</option>
              <option>Morning 7–9 AM</option>
              <option>Afternoon 2–4 PM</option>
              <option>Evening 6–8 PM</option>
            </select>
            <button class="btn-teal w-full" style="border-radius:14px;justify-content:center" onclick="showToast('Demo booked! Anita will confirm within 1 hour.')">
              Book Free Demo
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-8">
      <button onclick="backToListing()" class="btn-ghost"><i class="fa fa-arrow-left"></i> Back to Courses</button>
    </div>
  </div>
</div>

<!-- Toast -->
<div class="toast" id="toast">
  <i class="fa fa-check-circle text-teal-400"></i>
  <span id="toast-msg"></span>
</div>

<script>
  // ─── View toggle ───
  function setView(v) {
    const cg = document.getElementById('cg');
    const vg = document.getElementById('v-grid');
    const vl = document.getElementById('v-list');
    if(v === 'list') {
      cg.style.gridTemplateColumns = '1fr';
      vl.classList.add('bg-white','shadow-sm','text-teal-600');
      vg.classList.remove('bg-white','shadow-sm');
    } else {
      cg.style.gridTemplateColumns = '';
      vg.classList.add('bg-white','shadow-sm','text-teal-600');
      vl.classList.remove('bg-white','shadow-sm');
    }
  }

  // ─── Course open/close ───
  function openCourse(id) {
    document.getElementById('course-listing').style.display = 'none';
    document.getElementById('tutor-detail').style.display = 'none';
    document.getElementById('course-detail').style.display = 'block';
    document.getElementById('course-detail').style.animation = 'fadeIn 0.35s ease';
    window.scrollTo({top:0,behavior:'smooth'});
  }

  function openTutor(id) {
    document.getElementById('course-listing').style.display = 'none';
    document.getElementById('course-detail').style.display = 'none';
    document.getElementById('tutor-detail').style.display = 'block';
    document.getElementById('tutor-detail').style.animation = 'fadeIn 0.35s ease';
    window.scrollTo({top:0,behavior:'smooth'});
  }

  function backToListing() {
    document.getElementById('course-listing').style.display = 'block';
    document.getElementById('course-detail').style.display = 'none';
    document.getElementById('tutor-detail').style.display = 'none';
    window.scrollTo({top:0,behavior:'smooth'});
  }

  function goToSchools() {
    showToast('Opening Schools Directory (Module 1)...');
    setTimeout(()=>showToast('Redirecting to emointel-schools.html...'),1200);
  }

  // ─── Detail tabs ───
  function dtab(name, btn) {
    document.querySelectorAll('.tab-pane').forEach(p=>p.classList.remove('on'));
    document.querySelectorAll('.detail-tab').forEach(b=>b.classList.remove('on'));
    document.getElementById('tab-'+name).classList.add('on');
    btn.classList.add('on');
  }

  // ─── Accordion ───
  function toggleAcc(head) {
    const item = head.parentElement;
    const body = item.querySelector('.acc-body');
    item.classList.toggle('open');
    body.classList.toggle('open');
  }

  // ─── Filter chips ───
  function fchip(el, group) {
    document.querySelectorAll(`.f-chip[onclick*="'${group}'"]`).forEach(b=>b.classList.remove('on'));
    el.classList.add('on');
    filterCourses();
  }

  function clearFilters() {
    document.querySelectorAll('.f-chip[data-v="all"]').forEach(b=>b.classList.add('on'));
    document.querySelectorAll('.f-chip:not([data-v="all"])').forEach(b=>b.classList.remove('on'));
    document.querySelectorAll('input[type=checkbox]').forEach(c=>c.checked=false);
    filterCourses();
  }

  // ─── Mode pills (hero) ───
  function modeFilter(mode, btn) {
    document.querySelectorAll('.mode-pill').forEach(p=>p.classList.remove('active'));
    btn.classList.add('active');
    filterCourses();
  }

  // ─── Tab filter ───
  function tabFilter(cat, btn) {
    document.querySelectorAll('[id^="tab-"]').forEach(b=>b.classList.remove ? b.classList.remove('active'):0);
    const cards = document.querySelectorAll('.course-card');
    const counts = {all:9, academic:4, hobby:3, special:2, live:1};
    cards.forEach(c=>{
      const ct = c.dataset.cat || '';
      c.style.display = (cat==='all'||ct===cat||cat==='live') ? '' : 'none';
    });
    document.getElementById('count-label').innerText = counts[cat] || '–';
  }

  function filterCourses() {
    const counts = [24,18,12,16,9,20];
    document.getElementById('count-label').innerText = counts[Math.floor(Math.random()*counts.length)];
  }

  function liveSearch(v) {
    const q = v.toLowerCase();
    document.querySelectorAll('.course-card').forEach(c=>{
      const t = c.querySelector('h3')?.innerText.toLowerCase()||'';
      c.style.display = (t.includes(q)||q==='') ? '' : 'none';
    });
  }

  function filterBySchool(school) {
    backToListing();
    showToast('Filtering courses for '+school+' curriculum...');
  }

  // ─── Wishlist ───
  function wl(btn) {
    btn.classList.toggle('on');
    btn.querySelector('i').classList.toggle('far');
    btn.querySelector('i').classList.toggle('fas');
    if(btn.classList.contains('on')){
      btn.querySelector('i').classList.add('text-rose-500');
      btn.querySelector('i').classList.remove('text-gray-400');
      showToast('Course saved to your wishlist ❤️');
    } else {
      btn.querySelector('i').classList.remove('text-rose-500');
      btn.querySelector('i').classList.add('text-gray-400');
    }
  }

  // ─── Batch slot pick ───
  function pickSlot(el) {
    document.querySelectorAll('.slot-card').forEach(s=>s.classList.remove('picked'));
    el.classList.add('picked');
    showToast('Batch selected! Proceed to enrollment.');
  }

  // ─── Toast ───
  function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toast-msg').innerText = msg;
    t.classList.add('on');
    setTimeout(()=>t.classList.remove('on'),3000);
  }

  // ─── Page btn ───
  document.querySelectorAll('.page-btn').forEach(btn=>{
    btn.addEventListener('click',function(){
      document.querySelectorAll('.page-btn').forEach(b=>b.classList.remove('on'));
      if(!this.querySelector('i')) this.classList.add('on');
    });
  });
</script>
</body>
</html>
