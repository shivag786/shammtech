@extends('new_front_layout.main')
@section('title','Shammtech It Solution Jhansi')
@section('content')
@php
    $setting = DB::table('settings')->get();
    $url_L   = url('/') . '/' . $setting[6]->value;

    $gradientMap = [
        'corporate'   => ['#0f172a', '#1e3a5f', '🏢'],
        'coworking'   => ['#0a1022', '#1a2a5e', '🤝'],
        'app'         => ['#1a0a2e', '#2d1b69', '📱'],
        'web'         => ['#0d1f12', '#1a3d24', '🌐'],
        'marketing'   => ['#0a1a1a', '#003333', '📈'],
        'branding'    => ['#1a1200', '#3d2c00', '✨'],
        'brand'       => ['#1a1200', '#3d2c00', '✨'],
        'default'     => ['#0f172a', '#1e293b', '🚀'],
    ];

    function getPortfolioGradient($catName, $map) {
        $key = strtolower($catName ?? '');
        foreach ($map as $k => $v) {
            if (str_contains($key, $k)) return $v;
        }
        return $map['default'];
    }
@endphp

<style>
/* ── Chatbot widget ───────────────────────────────── */
#smt-launcher {
  position: fixed; bottom: 28px; right: 28px; z-index: 9999;
  width: 58px; height: 58px; border-radius: 50%;
  background: linear-gradient(135deg, #625ff0, #8BF0E0);
  border: none; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 4px 24px rgba(98,95,240,0.45);
  transition: transform .22s, box-shadow .22s;
}
#smt-launcher:hover { transform: scale(1.09); box-shadow: 0 6px 32px rgba(98,95,240,.65); }
#smt-launcher svg { transition: transform .3s; }
 
#smt-window {
  position: fixed; bottom: 98px; right: 28px; z-index: 9998;
  width: 360px; max-height: 540px;
  background: #141418;
  border: 1px solid rgba(255,255,255,.08);
  border-radius: 20px;
  display: flex; flex-direction: column; overflow: hidden;
  box-shadow: 0 20px 56px rgba(0,0,0,.65);
  transform: scale(.88) translateY(20px); opacity: 0; pointer-events: none;
  transition: transform .28s cubic-bezier(.34,1.4,.64,1), opacity .22s ease;
}
#smt-window.smt-open { transform: scale(1) translateY(0); opacity: 1; pointer-events: all; }
 
/* head */
.smt-head {
  padding: 14px 16px 12px;
  background: rgba(98,95,240,.13);
  border-bottom: 1px solid rgba(255,255,255,.07);
  display: flex; align-items: center; gap: 11px; flex-shrink: 0;
}
.smt-avatar {
  width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
  background: linear-gradient(135deg,#625ff0,#8BF0E0);
  display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.smt-head-info h4 { font-size: 13.5px; font-weight: 700; color: #f0f0f0; line-height: 1.2; margin: 0; }
.smt-head-info p  { font-size: 11px; color: rgba(255,255,255,.4); display: flex; align-items: center; gap: 4px; margin: 3px 0 0; }
.smt-online { width: 6px; height: 6px; background: #34d399; border-radius: 50%; display: inline-block; }
.smt-close-btn { margin-left: auto; background: none; border: none; cursor: pointer; color: rgba(255,255,255,.35); padding: 4px; line-height: 0; transition: color .2s; }
.smt-close-btn:hover { color: #fff; }
 
/* messages */
.smt-msgs {
  flex: 1; overflow-y: auto; padding: 14px 13px; display: flex; flex-direction: column; gap: 9px;
  scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.1) transparent;
}
.smt-msgs::-webkit-scrollbar { width: 3px; }
.smt-msgs::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 2px; }
 
.smt-msg { max-width: 84%; display: flex; flex-direction: column; gap: 3px; animation: smtIn .2s ease; }
@keyframes smtIn { from { opacity:0; transform:translateY(5px); } to { opacity:1; transform:none; } }
.smt-msg.bot  { align-self: flex-start; }
.smt-msg.user { align-self: flex-end;   }
 
.smt-bubble {
  padding: 9px 13px; border-radius: 14px;
  font-size: 13px; line-height: 1.58; word-break: break-word;
}
.smt-msg.bot  .smt-bubble { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.09); color: #e8e8e8; border-bottom-left-radius: 4px; }
.smt-msg.user .smt-bubble { background: linear-gradient(135deg,#625ff0,#4f4bcc); color: #fff; border-bottom-right-radius: 4px; }
.smt-time { font-size: 10px; color: rgba(255,255,255,.22); }
.smt-msg.user .smt-time { text-align: right; }
 
/* typing */
.smt-typing { align-self: flex-start; display: flex; gap: 4px; padding: 11px 14px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.09); border-radius: 14px; border-bottom-left-radius: 4px; }
.smt-typing span { width: 6px; height: 6px; border-radius: 50%; background: #8BF0E0; display: inline-block; animation: smtBounce 1.1s infinite; }
.smt-typing span:nth-child(2) { animation-delay: .17s; }
.smt-typing span:nth-child(3) { animation-delay: .34s; }
@keyframes smtBounce { 0%,60%,100% { transform:translateY(0); } 30% { transform:translateY(-5px); } }
 
/* quick replies */
.smt-quick { display: flex; flex-wrap: wrap; gap: 6px; padding: 4px 13px 10px; flex-shrink: 0; }
.smt-qbtn {
  font-size: 11.5px; padding: 5px 12px; border-radius: 20px; cursor: pointer;
  background: rgba(98,95,240,.1); border: 1px solid rgba(98,95,240,.28);
  color: rgba(195,193,255,.9); transition: background .2s, border-color .2s;
  white-space: nowrap;
}
.smt-qbtn:hover { background: rgba(98,95,240,.22); border-color: rgba(98,95,240,.55); }
 
/* input row */
.smt-input-row {
  display: flex; align-items: flex-end; gap: 8px;
  padding: 9px 11px 12px; border-top: 1px solid rgba(255,255,255,.07); flex-shrink: 0;
}
#smt-input {
  flex: 1; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
  border-radius: 12px; color: #f0f0f0; font-size: 13px; padding: 8px 12px;
  resize: none; max-height: 96px; min-height: 36px; font-family: inherit; line-height: 1.45;
  outline: none; transition: border-color .2s;
}
#smt-input:focus { border-color: rgba(98,95,240,.55); }
#smt-input::placeholder { color: rgba(255,255,255,.26); }
#smt-send {
  width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
  background: linear-gradient(135deg,#625ff0,#8BF0E0);
  border: none; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: opacity .2s, transform .15s;
}
#smt-send:hover { opacity: .87; transform: scale(1.05); }
 
.smt-footer { text-align: center; font-size: 10.5px; color: rgba(255,255,255,.18); padding: 0 0 9px; flex-shrink: 0; }
 
@media (max-width: 400px) {
  #smt-window { width: calc(100vw - 20px); right: 10px; }
  #smt-launcher { right: 14px; bottom: 14px; }
}
/* ════════════════════════════════════════════
   TIMELINE SECTION — all styles self-contained
   ════════════════════════════════════════════ */
.timeline-section {
  --accent:  #625ff0;
  --accent2: #8BF0E0;
  --card:    #111111;
  --border:  rgba(255,255,255,0.07);
  --muted:   rgba(255,255,255,0.38);
}

.timeline-line {
  position: absolute;
  left: 50%;
  top: 0; bottom: 0;
  width: 1px;
  background: linear-gradient(to bottom, transparent, var(--border) 10%, var(--border) 90%, transparent);
  transform: translateX(-50%);
  display: none;
}

.year-dot {
  width: 14px; height: 14px;
  border-radius: 50%;
  background: var(--accent);
  box-shadow: 0 0 0 4px rgba(200,241,53,0.12), 0 0 20px rgba(200,241,53,0.25);
  flex-shrink: 0;
}

.timeline-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 16px;
  transition: border-color 0.3s, transform 0.3s;
  position: relative;
  overflow: hidden;
}
.timeline-card::before {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(200,241,53,0.03) 0%, transparent 60%);
  pointer-events: none;
}
.timeline-card:hover {
  border-color: rgba(200,241,53,0.25);
  transform: translateY(-2px);
}

.sector-tag {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.03em;
  background: rgba(200,241,53,0.08);
  color: var(--accent);
  border: 1px solid rgba(200,241,53,0.15);
}
.sector-tag.blue {
  background: rgba(139,240,224,0.08);
  color: var(--accent2);
  border-color: rgba(139,240,224,0.15);
}
.sector-tag.white {
  background: rgba(255,255,255,0.06);
  color: rgba(255,255,255,0.6);
  border-color: rgba(255,255,255,0.1);
}

.stat-pill {
  background: rgba(200,241,53,0.06);
  border: 1px solid rgba(200,241,53,0.12);
  border-radius: 8px;
  padding: 10px 16px;
  text-align: center;
  width: 100%;
}

.year-badge {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.1em;
  color: var(--accent);
  text-transform: uppercase;
}

/* ── Timeline layout ── */
.tl-section-inner {
  max-width: 1024px;
  margin: 0 auto;
  padding: 0 1rem;
  position: relative;
}

.tl-header {
  max-width: 1024px;
  margin: 0 auto 5rem;
  padding: 0 1rem;
}

.tl-accent-line {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 1.25rem;
}

.tl-accent-line .line {
  width: 2rem;
  height: 1px;
  background: var(--accent);
}

.tl-row {
  margin-bottom: 5rem;
  position: relative;
}

.tl-year-center {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.tl-year-label {
  font-size: 3rem;
  font-weight: 800;
  opacity: 0.10;
  letter-spacing: -0.02em;
  user-select: none;
  display: none;
}

.tl-cols {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
}

.tl-stat-col {
  display: none;
  align-items: center;
}

.tl-card-left  { padding-right: 0; }
.tl-card-right { padding-left: 0; }

@media (min-width: 768px) {
  .timeline-line   { display: block; }
  .tl-year-label   { display: block; }
  .tl-cols         { grid-template-columns: 1fr 1fr; gap: 3rem; }
  .tl-stat-col     { display: flex; }
  .tl-card-left    { padding-right: 2.5rem; }
  .tl-card-right   { padding-left: 2.5rem; }
}

@media (max-width: 767px) {
  .tl-year-center { justify-content: flex-start; padding-left: 44px; }
  .tl-card-left,
  .tl-card-right  { padding-left: 0; padding-right: 0; }
}

/* ── Portfolio actions ── */
.portfolio-actions {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-top: 14px;
  flex-wrap: wrap;
}
.portfolio-detail-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  font-weight: 600;
  color: #fff;
  background: linear-gradient(135deg, #4f8eff, #00e5c3);
  padding: 7px 16px;
  border-radius: 100px;
  text-decoration: none;
  transition: opacity 0.2s, transform 0.2s;
}
.portfolio-detail-btn:hover { opacity: 0.88; transform: translateY(-1px); }

.portfolio-visit-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--accent2, #00e5c3);
  text-decoration: none;
  transition: gap 0.2s;
}
.portfolio-visit-btn:hover { gap: 10px; }

/* ── Portfolio thumb ── */
.portfolio-thumb { position: relative; height: 210px; overflow: hidden; }

.portfolio-thumb-bg {
  position: absolute; inset: 0;
  transition: transform 0.6s cubic-bezier(.4,0,.2,1);
}
.portfolio-card:hover .portfolio-thumb-bg { transform: scale(1.08); }

.portfolio-thumb-img {
  position: absolute; inset: 0;
  width: 100%; height: 100%; object-fit: contain;
  transition: transform 0.6s cubic-bezier(.4,0,.2,1);
}
.portfolio-card:hover .portfolio-thumb-img { transform: scale(1.08); }

.portfolio-thumb-icon {
  position: absolute; bottom: 16px; left: 20px;
  font-size: 2.2rem;
  filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5));
  z-index: 2;
}

.portfolio-thumb::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(8,12,18,0.65) 0%, transparent 55%);
  z-index: 1; pointer-events: none;
}

.portfolio-overlay {
  position: absolute; inset: 0;
  background: rgba(0,0,0,0.6);
  display: flex; align-items: center; justify-content: center;
  opacity: 0; transition: opacity 0.3s; z-index: 3;
}
.portfolio-card:hover .portfolio-overlay { opacity: 1; }

/* ── Empty state ── */
.portfolio-empty {
  grid-column: 1 / -1;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  padding: 80px 40px;
  border: 1px dashed rgba(255,255,255,0.07);
  border-radius: 14px;
  color: #6b7694; gap: 12px; text-align: center;
}
.portfolio-empty-icon { font-size: 2.5rem; opacity: 0.5; }
.portfolio-card[data-hidden="true"] { display: none !important; }

/* ── View All Button ── */
.portfolio-view-all-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 36px;
  border-radius: 100px;
  background: transparent;
  border: 1px solid rgba(255,255,255,0.18);
  color: #fff;
  font-size: 0.95rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.25s, border-color 0.25s, transform 0.2s;
  letter-spacing: 0.01em;
}
.portfolio-view-all-btn:hover {
  background: rgba(255,255,255,0.07);
  border-color: rgba(255,255,255,0.35);
  transform: translateY(-2px);
}
.portfolio-view-all-btn .btn-arrow {
  transition: transform 0.35s cubic-bezier(.4,0,.2,1);
}
.portfolio-view-all-btn.expanded .btn-arrow {
  transform: rotate(180deg);
}
.portfolio-view-all-wrap {
  text-align: center;
  margin-top: 2.75rem;
}
.hidden{
    display: none;
}

/* ════════════════════════════════════════════
   3D SERVICES CAROUSEL — one slide at a time,
   arrows rotate the card into the next service
   ════════════════════════════════════════════ */
.services-carousel-wrap{
  position:relative;
  max-width:640px;
  margin:0 auto;
  padding:0 78px;
}
.services-stage{
  position:relative;
  height:360px;
  perspective:1600px;
}
.services-grid.services-track{
  display:block;
  position:relative;
  height:100%;
}
.services-grid.services-track .service-card{
  position:absolute;
  inset:0;
  display:flex;
  flex-direction:column;
  justify-content:center;
  transform-style:preserve-3d;
  backface-visibility:hidden;
  opacity:0;
  pointer-events:none;
  transform:rotateY(90deg);
  transition:transform .65s cubic-bezier(.34,.9,.4,1), opacity .5s ease;
  will-change:transform,opacity;
}
.services-grid.services-track .service-card.active{
  opacity:1;
  pointer-events:auto;
  transform:rotateY(0deg);
  z-index:3;
}
.services-grid.services-track .service-card.exit-left{
  opacity:0;
  transform:rotateY(-100deg);
  z-index:1;
}
.services-grid.services-track .service-card.exit-right{
  opacity:0;
  transform:rotateY(100deg);
  z-index:1;
}
.services-carousel-arrow{
  position:absolute;
  top:50%;
  translate:0 -50%;
  width:52px;height:52px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.14);
  color:#fff;cursor:pointer;
  transition:background .25s, transform .25s, border-color .25s;
  z-index:5;
}
.services-carousel-arrow:hover{
  background:linear-gradient(135deg,#625ff0,#8BF0E0);
  border-color:transparent;
  transform:translateY(-50%) scale(1.08);
}
.services-carousel-arrow.left{ left:0; }
.services-carousel-arrow.right{ right:0; }
.services-carousel-dots{
  display:flex;justify-content:center;gap:8px;margin-top:28px;
}
.services-carousel-dots span{
  width:7px;height:7px;border-radius:50%;
  background:rgba(255,255,255,0.18);
  transition:background .25s, width .25s;
  cursor:pointer;
}
.services-carousel-dots span.active{
  background:linear-gradient(135deg,#625ff0,#8BF0E0);
  width:22px;border-radius:5px;
}
.services-carousel-counter{
  text-align:center;margin-top:10px;
  font-size:12px;letter-spacing:.08em;text-transform:uppercase;
  color:rgba(255,255,255,0.35);
}
@media(max-width:640px){
  .services-carousel-wrap{ padding:0 56px; }
  .services-stage{ height:420px; }
  .services-carousel-arrow{ width:40px;height:40px; }
}

/* ── Reusable mouse-tilt 3D effect for existing cards ── */
.tilt-3d{
  transform-style:preserve-3d;
  transition:transform .25s cubic-bezier(.2,.8,.2,1), box-shadow .25s ease;
  will-change:transform;
}
</style>


{{-- ═══════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════ --}}
<section class="hero" id="home">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-particles" id="heroParticles"></div>

  <div class="hero-content">
    <div class="hero-badge">AI-Driven Digital Studio</div>
    <h1>
      We Build<br>
      <span class="line2">Digital Experiences</span><br>
      That Matter.
    </h1>
    <p class="hero-desc">
      From custom websites and mobile apps to intelligent software — Shammtech turns your boldest ideas into powerful digital realities. 9+ years. 700+ projects. 6+ countries.
    </p>
    <div class="hero-actions">
      <a href="#portfolio" class="btn-primary">
        View Our Work
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
      <a href="#contact" class="btn-secondary hidden">
        Talk to Us
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="5.5" stroke="currentColor" stroke-width="1.2"/><path d="M8 5v3l2 1" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
      </a>
    </div>
  </div>

  <div class="hero-stats">
    <div class="stat-card"><div class="stat-num">9+</div><div class="stat-label">Years Experience</div></div>
    <div class="stat-card"><div class="stat-num">700+</div><div class="stat-label">Projects Done</div></div>
    <div class="stat-card"><div class="stat-num">500+</div><div class="stat-label">Happy Clients</div></div>
    <div class="stat-card"><div class="stat-num">6+</div><div class="stat-label">Countries</div></div>
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     TICKER
═══════════════════════════════════════════════ --}}
<div class="ticker-wrap">
  <div class="ticker-track">
    @foreach(['Web Development','Mobile Apps','AI Solutions','Brand Design','Social Media','Digital Marketing','UI/UX Design','SEO & Analytics','WhatsApp API','Political Campaigns'] as $tick)
      <div class="ticker-item"><span class="dot"></span>{{ $tick }}</div>
    @endforeach
    @foreach(['Web Development','Mobile Apps','AI Solutions','Brand Design','Social Media','Digital Marketing','UI/UX Design','SEO & Analytics','WhatsApp API','Political Campaigns'] as $tick)
      <div class="ticker-item"><span class="dot"></span>{{ $tick }}</div>
    @endforeach
  </div>
</div>


{{-- ═══════════════════════════════════════════════
     TIMELINE / OUR JOURNEY
═══════════════════════════════════════════════ --}}
<section class="timeline-section reveal" style="position:relative; padding: 96px 0; overflow:hidden; z-index:1;">

  <div class="tl-header reveal">
    <div class="tl-accent-line">
      <div class="line"></div>
      <span class="year-badge" style="letter-spacing:0.15em;">Our Journey</span>
    </div>
    <h2 style="font-size: clamp(2rem, 5vw, 3.75rem); font-weight:700; line-height:1.1; margin-bottom:1rem;">
      9+ Years of<br>
      <span style="color:var(--accent)">Building Digital India</span>
    </h2>
    <p style="font-size:1.1rem; color:var(--muted); max-width:520px; line-height:1.7;">
      From a one-room startup in Jhansi to serving clients across 8+ countries — every year added a new chapter.
    </p>
  </div>

  <div class="tl-section-inner">

    <div class="timeline-line"></div>

    {{-- ── 2019 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2019</span>
      </div>
      <div class="tl-cols">
        <div class="timeline-card tl-card-left" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2019 · Founded</span>
            <span class="sector-tag">Web Dev</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">Shammtech is Born</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Shiva Gupta started Shammtech in Jhansi, UP with a vision to make professional web development accessible to local businesses. First 5 clients onboarded within 3 months.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag">Static Websites</span>
            <span class="sector-tag white">WordPress</span>
          </div>
        </div>
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent);">5+</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">First clients</div>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2020 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2020</span>
      </div>
      <div class="tl-cols">
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent2);">17+</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">Clients served</div>
          </div>
        </div>
        <div class="timeline-card tl-card-right" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2020 · Expansion</span>
            <span class="sector-tag blue">Branding</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">Graphic Design &amp; Brand Work</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Added graphic design and brand identity services. Mansi Agrawal joined as Creative Director. Team grew to 5. Served 50+ clients across Jhansi, Gwalior, and Bhopal.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag blue">Logo Design</span>
            <span class="sector-tag blue">Brand Identity</span>
            <span class="sector-tag white">Social Media</span>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2021 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2021</span>
      </div>
      <div class="tl-cols">
        <div class="timeline-card tl-card-left" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2021 · Product</span>
            <span class="sector-tag">CRM / ERP</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">Custom CRM &amp; ERP Solutions</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Launched first custom CRM for a manufacturing client. Expanded into ERP development. Shubham Joshi joined as Growth &amp; Strategy Head. International inquiries began.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag">CRM</span>
            <span class="sector-tag">ERP</span>
            <span class="sector-tag white">Custom Software</span>
          </div>
        </div>
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent);">55+</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">Projects completed</div>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2022 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2022</span>
      </div>
      <div class="tl-cols">
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent2);">4</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">Countries reached</div>
          </div>
        </div>
        <div class="timeline-card tl-card-right" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2022 · Global</span>
            <span class="sector-tag blue">Mobile Apps</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">Mobile App Development &amp; E-commerce</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Entered mobile app development (iOS &amp; Android). Built first e-commerce platforms. International projects from UAE and UK. Political campaign digital work started.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag blue">React Native</span>
            <span class="sector-tag blue">E-commerce</span>
            <span class="sector-tag white">Political Digital</span>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2023 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2023</span>
      </div>
      <div class="tl-cols">
        <div class="timeline-card tl-card-left" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2023 · Scale</span>
            <span class="sector-tag">Video &amp; Media</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">Video Production &amp; Digital Marketing</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Added video editing, reels, and brand film production. Full-service digital marketing with SEO &amp; PPC. Team crossed 15 members including interns. 500+ total projects milestone.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag">Video Editing</span>
            <span class="sector-tag">SEO / PPC</span>
            <span class="sector-tag white">WhatsApp API</span>
          </div>
        </div>
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent);">120+</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">Projects milestone</div>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2024 ── --}}
    <div class="tl-row reveal">
      <div class="tl-year-center">
        <div class="year-dot"></div>
        <span class="tl-year-label">2024</span>
      </div>
      <div class="tl-cols">
        <div class="tl-stat-col">
          <div class="stat-pill">
            <div style="font-size:1.875rem; font-weight:700; color:var(--accent2);">6+</div>
            <div style="font-size:0.75rem; margin-top:0.25rem; color:var(--muted);">Countries served</div>
          </div>
        </div>
        <div class="timeline-card tl-card-right" style="padding:1.5rem;">
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem;">
            <span class="year-badge">2024 · AI</span>
            <span class="sector-tag blue">AI Integration</span>
          </div>
          <h3 style="font-size:1.25rem; font-weight:600; margin-bottom:0.5rem;">AI-Powered Services &amp; Political Campaigns</h3>
          <p style="font-size:0.875rem; line-height:1.7; color:var(--muted);">
            Integrated AI tools (OpenAI, Midjourney) into content and design workflow. Managed UP Election 2024 digital campaigns. Reached 8+ countries. WhatsApp Green Tick services launched.
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem; flex-wrap:wrap;">
            <span class="sector-tag blue">AI Tools</span>
            <span class="sector-tag blue">Political Campaign</span>
            <span class="sector-tag white">Green Tick</span>
          </div>
        </div>
      </div>
    </div>

    {{-- ── 2025 · Present ── --}}
    <div class="tl-row reveal" style="margin-bottom:0;">
      <div class="tl-year-center">
        <div class="year-dot" style="background:var(--accent2);box-shadow:0 0 0 4px rgba(139,240,224,0.15),0 0 24px rgba(139,240,224,0.3);"></div>
        <span class="tl-year-label">2025</span>
      </div>
      <div class="timeline-card" style="padding:2rem; text-align:center; border-color:rgba(139,240,224,0.2); background:linear-gradient(135deg,rgba(139,240,224,0.04) 0%,transparent 60%);">
        <div class="year-badge" style="color:var(--accent2); display:block; margin-bottom:0.75rem;">2025 · Present</div>
        <h3 style="font-size:1.5rem; font-weight:600; margin-bottom:0.75rem;">700+ Projects. 500+ Clients. Still Growing.</h3>
        <p style="font-size:0.875rem; line-height:1.7; color:var(--muted); max-width:480px; margin:0 auto 1.5rem;">
          Full-suite AI-driven digital studio. Development, design, marketing, campaigns — everything under one roof. Building the next chapter from Jhansi to the world.
        </p>
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap;">
          <div class="stat-pill" style="min-width:100px;">
            <div style="font-size:1.5rem; font-weight:700; color:var(--accent2);">700+</div>
            <div style="font-size:0.75rem; color:var(--muted);">Projects</div>
          </div>
          <div class="stat-pill" style="min-width:100px;">
            <div style="font-size:1.5rem; font-weight:700; color:var(--accent);">500+</div>
            <div style="font-size:0.75rem; color:var(--muted);">Clients</div>
          </div>
          <div class="stat-pill" style="min-width:100px;">
            <div style="font-size:1.5rem; font-weight:700; color:var(--accent2);">6+</div>
            <div style="font-size:0.75rem; color:var(--muted);">Countries</div>
          </div>
          <div class="stat-pill" style="min-width:100px;">
            <div style="font-size:1.5rem; font-weight:700; color:var(--accent);">15+</div>
            <div style="font-size:0.75rem; color:var(--muted);">Industries</div>
          </div>
        </div>
      </div>
    </div>

  </div>{{-- /tl-section-inner --}}
</section>


{{-- ═══════════════════════════════════════════════
     DEVELOPMENT
═══════════════════════════════════════════════ --}}
<section class="dev-section" id="development">
  <div class="reveal">
    <div class="section-label">Core Expertise · Primary Service</div>
    <h2 class="section-title">Website, App &amp;<br>Software Development</h2>
    <p class="section-sub">We transform ideas into powerful digital products — tailored, scalable, and built for the future.</p>
  </div>

  <div class="dev-grid reveal">
    <div class="dev-card featured">
      <div class="dev-icon">🌐</div>
      <h3>Website Design &amp; Development</h3>
      <p>Custom, responsive websites engineered for performance and built to make your brand impossible to ignore. SEO-optimized from day one, designed to convert.</p>
      <div class="dev-tags">
        <span class="tag accent">Custom Websites</span>
        <span class="tag accent">E-Commerce Platforms</span>
        <span class="tag accent">Landing Pages</span>
        <span class="tag">WordPress</span>
        <span class="tag">React / Next.js</span>
        <span class="tag">SEO-Optimized</span>
        <span class="tag">Fully Responsive</span>
      </div>
    </div>
    <div class="dev-card purple">
      <div class="dev-icon">📱</div>
      <h3>Mobile App Development</h3>
      <p>Intuitive iOS &amp; Android apps with exceptional UI/UX — feature-rich, scalable, and engineered for long-term growth.</p>
      <div class="dev-tags">
        <span class="tag purple">iOS &amp; Android</span>
        <span class="tag purple">React Native</span>
        <span class="tag">User-Centric UI/UX</span>
      </div>
    </div>
    <div class="dev-card amber">
      <div class="dev-icon">⚙️</div>
      <h3>Custom Software Solutions</h3>
      <p>CRM &amp; ERP systems plus AI-powered business automation tools that streamline your operations and supercharge decision-making.</p>
      <div class="dev-tags">
        <span class="tag" style="border-color:rgba(245,158,11,0.3);color:#fbbf24;background:rgba(245,158,11,0.05)">CRM / ERP</span>
        <span class="tag" style="border-color:rgba(245,158,11,0.3);color:#fbbf24;background:rgba(245,158,11,0.05)">AI Automation</span>
        <span class="tag">Workflow Tools</span>
      </div>
    </div>
  </div>

  <div class="reveal" style="margin-top: 80px;">
    <div class="section-label">How We Build</div>
    <h3 class="section-title" style="font-size:1.8rem;">Our Development Process</h3>
  </div>

  <div class="process-row reveal">
    @foreach([
      ['01','Discovery','Understand your goals, users, and tech requirements'],
      ['02','Strategy','Architecture planning &amp; technology selection'],
      ['03','Design','UI/UX wireframing &amp; high-fidelity prototypes'],
      ['04','Development','Agile builds with regular demos &amp; milestones'],
      ['05','Launch &amp; Support','Deployment, QA testing &amp; ongoing maintenance'],
    ] as [$num, $title, $desc])
    <div class="process-step">
      <div class="step-num">{{ $num }}</div>
      <h4>{{ $title }}</h4>
      <p>{!! $desc !!}</p>
    </div>
    @endforeach
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     PORTFOLIO  (DYNAMIC)
═══════════════════════════════════════════════ --}}
<section class="portfolio-section" id="portfolio">

  <div class="reveal">
    <div class="section-label">Our Work</div>
    <h2 class="section-title">Featured Projects</h2>
    <p class="section-sub">A glimpse of what we've built — across industries, platforms, and countries.</p>
  </div>

  <div class="portfolio-filter reveal">
    <button class="filter-btn active" onclick="filterPortfolio('all', this)">All Projects</button>
    @foreach($portfolio_categories as $cat)
    <button class="filter-btn" onclick="filterPortfolio('{{ $cat->id }}', this)">
      {{ $cat->name }}
    </button>
    @endforeach
  </div>

  <div class="portfolio-grid reveal" id="portfolioGrid">

    @forelse($portfolio_works as $index => $work)
    @php
      [$c1, $c2, $icon] = getPortfolioGradient($work->category_name ?? '', $gradientMap);
      $delay = ($index % 6) * 0.07;
    @endphp
    <div class="portfolio-card"
         data-cat="{{ $work->category }}"
         data-index="{{ $index }}"
         style="animation-delay: {{ $delay }}s{{ $index >= 6 ? '; display:none' : '' }}">

      <div class="portfolio-thumb">
        @if(!empty($work->main_image))
          <img class="portfolio-thumb-img"
               src="{{ asset($work->main_image) }}"
               alt="{{ $work->title }}"
               loading="lazy">
        @else
          <div class="portfolio-thumb-bg"
               style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }});"></div>
          <div class="portfolio-thumb-icon">{{ $icon }}</div>
        @endif

        <div class="portfolio-overlay">
          <a href="{{ route('portfolio.detail', $work->id) }}"
             class="portfolio-overlay-btn">View Detail</a>
        </div>
      </div>

      <div class="portfolio-body">
        <div class="portfolio-cat">{{ $work->category_name ?? 'Project' }}</div>
        <h3>{{ $work->title }}</h3>

        @if(!empty($work->short_description))
          <p>{{ $work->short_description }}</p>
        @elseif(!empty($work->description))
          <p>{{ Str::limit(strip_tags($work->description), 120) }}</p>
        @endif

        <div class="portfolio-actions">
          <a href="{{ route('portfolio.detail', $work->id) }}"
             class="portfolio-detail-btn">
            View Detail
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35M11 8v6M8 11h6"/>
            </svg>
          </a>

          @if(!empty($work->visit_website))
            <a href="{{ $work->visit_website }}"
               target="_blank" rel="noopener"
               class="portfolio-visit-btn">
              Visit Site
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="2"
                   stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          @endif
        </div>
      </div>
    </div>
    @empty
    <div class="portfolio-empty">
      <div class="portfolio-empty-icon">📂</div>
      <p>No projects yet. Add your first project to get started!</p>
    </div>
    @endforelse

  </div>{{-- /portfolioGrid --}}

  {{-- View All button — only shown when there are more than 6 projects --}}
  @if(count($portfolio_works) > 6)
  <div class="portfolio-view-all-wrap reveal" id="portfolioViewAllWrap">
    <button class="portfolio-view-all-btn" id="portfolioViewAllBtn" onclick="toggleAllProjects(this)">
      View All Projects
      <svg class="btn-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2"
           stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <p style="margin-top:10px; font-size:0.8rem; color:rgba(255,255,255,0.3);">
      Showing 6 of {{ count($portfolio_works) }} projects
    </p>
  </div>
  @endif

</section>


{{-- ═══════════════════════════════════════════════
     SERVICES
═══════════════════════════════════════════════ --}}
<section class="services-section" id="services">
  <div class="reveal">
    <div class="section-label">Full-Suite Digital Services</div>
    <h2 class="section-title">Everything Your Brand Needs</h2>
    <p class="section-sub">Beyond development, we offer a complete ecosystem of digital services to grow your presence and impact.</p>
  </div>

  @php
    $serviceSlides = [
      ['02','Social Media Management &amp; Marketing','Full-service management across Instagram, Facebook, LinkedIn, YouTube &amp; more. Content calendars, reels, hashtag strategy, and growth campaigns.','📣'],
      ['03','Graphic Design, Video Editing &amp; UI/UX','Stunning visuals, motion graphics, brand identity design, and user experience work powered by AI tools like Midjourney and DALL·E.','🎨'],
      ['04','Branding for Startups &amp; Business','End-to-end brand building — from logo and visual identity to brand voice, guidelines, and digital presence strategy.','✨'],
      ['05','Digital Marketing Solutions','SEO, PPC advertising on Google &amp; Meta, WhatsApp API integration, and article syndication across 500+ platforms for maximum reach.','📈'],
      ['06','Political Social Media Campaigns','Comprehensive election campaign management — from social media strategy and voter outreach to WhatsApp/SMS/IVR campaigns and sentiment analysis.','🗳️'],
      ['07','AI-Powered Creativity','We blend human insight with AI efficiency — faster delivery, trend-focused content, data-driven strategies, and smart automation at every step.','🤖'],
      ['08','WhatsApp Green Tick &amp; API','Official WhatsApp Business API integration with verified Green Tick verification to enhance trust and streamline customer communication.','💬'],
      ['09','Analytics &amp; Performance Tracking','AI-powered analytics using Meta Insights, Sprout Social, and Google Trends to continuously optimize every campaign for maximum ROI.','📊'],
    ];
  @endphp

  <div class="services-carousel-wrap reveal">
    <button class="services-carousel-arrow left" id="svcPrev" aria-label="Previous service">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
    </button>

    <div class="services-stage">
      <div class="services-grid services-track" id="servicesSlider">
        @foreach($serviceSlides as $index => [$num, $title, $desc, $icon])
        <div class="service-card{{ $index === 0 ? ' active' : '' }}" data-slide="{{ $index }}">
          <div class="service-num">{{ $icon }} {{ $num }} ——</div>
          <h3>{!! $title !!}</h3>
          <p>{!! $desc !!}</p>
        </div>
        @endforeach
      </div>
    </div>

    <button class="services-carousel-arrow right" id="svcNext" aria-label="Next service">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
    </button>
  </div>

  <div class="services-carousel-dots reveal" id="svcDots">
    @foreach($serviceSlides as $index => $slide)
      <span data-slide="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></span>
    @endforeach
  </div>
  <div class="services-carousel-counter reveal" id="svcCounter">01 / {{ count($serviceSlides) }}</div>
</section>


{{-- ═══════════════════════════════════════════════
     CLIENTS
═══════════════════════════════════════════════ --}}
<section class="clients-section" id="clients">
  <div class="clients-label reveal">Trusted by 500+ brands across 8+ countries</div>

  @php
    $clients1 = ['TechNova Inc.','BizGrow Media','HealthFirst','AgriSmart','UrbanStyle','FinCore Labs','EduReach','PolitiPulse','ZenRetail','CloudBase'];
    $clients2 = ['StartupNest','RealtyPro','MediaBlast','VisionX','NovaBrand','GrowthHub','ConnectSphere','IdeaForge','SwiftDeploy','PeakDigital'];
  @endphp

  <div class="clients-marquee reveal">
    <div class="clients-track">
      @foreach(array_merge($clients1, $clients1) as $c)
        <div class="client-logo">{{ $c }}</div>
      @endforeach
    </div>
  </div>
  <div class="clients-marquee reveal" style="margin-top:16px;">
    <div class="clients-track clients-track2">
      @foreach(array_merge($clients2, $clients2) as $c)
        <div class="client-logo">{{ $c }}</div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     PARTNERS
═══════════════════════════════════════════════ --}}
<section class="partners-section" id="partners">
  <div class="reveal">
    <div class="section-label">Collaboration Partners</div>
    <h2 class="section-title">Powered by Great<br>Partnerships</h2>
    <p class="section-sub">We work alongside industry leaders, platforms, and agencies to deliver the best outcomes for our clients.</p>
  </div>

  <div class="partners-grid reveal">
    <div class="partner-card">
      <div class="partner-icon" style="background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.15);">🤖</div>
      <h3>OpenAI &amp; Meta AI</h3>
      <p>We integrate cutting-edge AI APIs to power intelligent features, chatbots, content generation, and automated workflows for our clients.</p>
      <span class="partner-badge">AI Technology</span>
    </div>
    <div class="partner-card">
      <div class="partner-icon" style="background:rgba(124,58,237,0.1);border:1px solid rgba(124,58,237,0.2);">☁️</div>
      <h3>AWS &amp; Google Cloud</h3>
      <p>Enterprise-grade cloud infrastructure partnerships ensure our deployments are fast, secure, and globally scalable.</p>
      <span class="partner-badge" style="color:#a78bfa;border-color:rgba(124,58,237,0.3);background:rgba(124,58,237,0.08);">Cloud Infrastructure</span>
    </div>
    <div class="partner-card">
      <div class="partner-icon" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);">📣</div>
      <h3>Meta &amp; Google Ads</h3>
      <p>Official advertising partner with Meta and Google — enabling premium campaign access, beta features, and dedicated support.</p>
      <span class="partner-badge" style="color:#fbbf24;border-color:rgba(245,158,11,0.3);background:rgba(245,158,11,0.08);">Ad Platforms</span>
    </div>
    <div class="partner-card">
      <div class="partner-icon" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);">💬</div>
      <h3>WhatsApp Business API</h3>
      <p>Authorized WhatsApp Business Solution Provider — delivering Green Tick verification, bulk messaging, and CRM integrations.</p>
      <span class="partner-badge" style="color:#34d399;border-color:rgba(16,185,129,0.3);background:rgba(16,185,129,0.08);">Communication</span>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     TEAM  (DYNAMIC)
═══════════════════════════════════════════════ --}}
<section class="team-section" id="team">
  <div class="reveal" style="text-align:center;">
    <div class="section-label" style="text-align:center;">The Minds Behind Shammtech</div>
    <h2 class="section-title" style="text-align:center;">Meet Our Team</h2>
    <p class="section-sub" style="margin:0 auto 60px;text-align:center;">
      Three visionaries. One mission — to build extraordinary digital experiences that leave a lasting impact.
    </p>
  </div>

  <div class="team-grid reveal">
    @forelse($team_members as $member)
    <div class="team-card">

      @if(!empty($member->photo))
        <div class="team-avatar team-avatar--img">
          <img src="{{ asset($member->photo) }}"
               alt="{{ $member->name }}"
               style="width:100%;height:100%;object-fit:fill;border-radius:50%;">
        </div>
      @else
        <div class="team-avatar">{{ $member->initials }}</div>
      @endif

      <h3>{{ $member->name }}</h3>

      <div class="team-role"
           @if(!empty($member->designation_color))
             style="color:{{ $member->designation_color }};"
           @endif>
        {{ $member->designation }}
      </div>

      @if(!empty($member->bio))
        <p>{{ $member->bio }}</p>
      @endif

      <div class="team-socials">
        @if(!empty($member->linkedin))
          <a href="https://{{ $member->linkedin }}" target="_blank" rel="noopener"
             class="team-social-link" title="LinkedIn">in</a>
        @endif
        @if(!empty($member->twitter))
          <a href="https://{{ $member->twitter }}" target="_blank" rel="noopener"
             class="team-social-link" title="Twitter / X">tw</a>
        @endif
        @if(!empty($member->instagram))
          <a href="https://{{ $member->instagram }}" target="_blank" rel="noopener"
             class="team-social-link" title="Instagram">ig</a>
        @endif
        @if(!empty($member->email))
          <a href="mailto:{{ $member->email }}"
             class="team-social-link" title="Email">@</a>
        @endif
      </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;color:#6b7694;padding:60px 0;">
      <div style="font-size:2rem;margin-bottom:12px;">👥</div>
      <p>Team profiles coming soon.</p>
    </div>
    @endforelse
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     WHY US
═══════════════════════════════════════════════ --}}
<section class="why-section" id="about">
  <div class="why-grid">
    <div class="reveal">
      <div class="section-label">Why Shammtech</div>
      <h2 class="section-title">Built on Passion,<br>Powered by Purpose</h2>
      <p class="section-sub" style="margin-bottom:0;">
        Born from a vision to create more than just products — every project is personal to us. We're not just delivering work, we're building legacies.
      </p>
      <div class="why-list" style="margin-top:36px;">
        @foreach([
          [null,  '360° Digital Expertise',    'Every discipline under one roof — dev, design, marketing, and strategy.'],
          ['var(--accent2)', 'Tailored for Every Brand', 'No templates. No shortcuts. Custom strategies built for your specific goals.'],
          ['var(--accent3)', 'Proven Track Record',      '1000+ completed projects across 15+ industries and 8+ countries worldwide.'],
          [null,  'Transparent Communication', 'Dedicated support, clear reporting, and honest collaboration — always.'],
        ] as [$color, $title, $desc])
        <div class="why-item">
          <div class="why-dot" @if($color) style="background:{{ $color }};box-shadow:0 0 12px {{ $color }};" @endif></div>
          <div><h4>{{ $title }}</h4><p>{{ $desc }}</p></div>
        </div>
        @endforeach
      </div>
    </div>

    <div class="ai-panel reveal">
      <div style="font-size:2.5rem;margin-bottom:16px;">🤖</div>
      <h3>AI + Human<br>Creativity</h3>
      <p>At Shammtech, our real strength isn't just creativity — it's Creativity + AI. We harness the power of artificial intelligence to deliver higher quality, faster turnaround, and smarter strategies.</p>
      <div class="ai-features">
        @foreach(['AI-Driven Content Planning','AI-Powered Graphic Design','Performance Analytics AI','Political Sentiment Analysis','Smart Automation','AI Video Editing'] as $feat)
        <div class="ai-feat">{{ $feat }}</div>
        @endforeach
      </div>
      <div style="margin-top:28px;padding-top:28px;border-top:1px solid var(--border);display:flex;gap:28px;flex-wrap:wrap;">
        <div><div class="stat-num" style="font-size:1.6rem;margin-bottom:2px;">15+</div><div class="stat-label">Industries</div></div>
        <div><div class="stat-num" style="font-size:1.6rem;margin-bottom:2px;">8+</div><div class="stat-label">Countries</div></div>
        <div><div class="stat-num" style="font-size:1.6rem;margin-bottom:2px;">500+</div><div class="stat-label">Clients</div></div>
      </div>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════════════
     CONTACT
═══════════════════════════════════════════════ --}}
<section class="contact-section hidden" id="contact">
  <div class="contact-card reveal">
    <div class="section-label" style="text-align:center;margin-bottom:16px;">Let's Build Something</div>
    <h2>Ready to Transform<br>Your Digital Presence?</h2>
    <p>From a simple website to a full-scale digital strategy — we're here to make it happen. Fill the form and we'll respond within 24 hours.</p>

    <form class="contact-form" onsubmit="handleSubmit(event)">
      <div class="form-group">
        <label>Your Name *</label>
        <input type="text" placeholder="Rahul Sharma" required>
      </div>
      <div class="form-group">
        <label>Email Address *</label>
        <input type="email" placeholder="rahul@company.com" required>
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="tel" placeholder="+91 99999 00000">
      </div>
      <div class="form-group">
        <label>Service Needed</label>
        <select>
          <option value="">Select a service…</option>
          <option>Website Development</option>
          <option>Mobile App Development</option>
          <option>Custom Software / CRM</option>
          <option>Social Media Management</option>
          <option>Digital Marketing &amp; SEO</option>
          <option>Graphic Design &amp; Branding</option>
          <option>Political Campaign</option>
          <option>WhatsApp API Integration</option>
          <option>AI-Powered Solution</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-group full">
        <label>Project Details *</label>
        <textarea placeholder="Tell us about your project — goals, timeline, budget range…" required></textarea>
      </div>
      <div class="form-submit">
        <button type="submit" class="btn-submit">
          Send Message
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 8l12-6-6 12V9L2 8z" fill="#000"/></svg>
        </button>
        <span class="form-note">We reply within 24 hours · No spam ever</span>
      </div>
    </form>

    <div class="contact-info">
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><rect x="2" y="4" width="12" height="9" rx="1.5" stroke="#6b7280" stroke-width="1.2"/><path d="M2 6l6 4 6-4" stroke="#6b7280" stroke-width="1.2"/></svg>
        <span>shammtechits@gmail.com</span>
      </div>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M14 10c0 .4-.1.8-.3 1.1-.2.4-.5.7-.9.9-.4.2-.9.3-1.3.3-.7 0-1.4-.2-2.1-.5l-4.6-4.6" stroke="#6b7280" stroke-width="1.2"/></svg>
        <span>+91 7999786319</span>
      </div>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="7" r="2.5" stroke="#6b7280" stroke-width="1.2"/><path d="M8 2a5 5 0 0 1 5 5c0 3-5 8-5 8S3 10 3 7a5 5 0 0 1 5-5z" stroke="#6b7280" stroke-width="1.2"/></svg>
        <span>Served worldwide</span>
      </div>
      <div class="contact-item">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="5.5" stroke="#6b7280" stroke-width="1.2"/><path d="M8 2.5V8l3 2" stroke="#6b7280" stroke-width="1.2" stroke-linecap="round"/></svg>
        <a href="http://www.shammtech.in" target="_blank" style="color:var(--accent);text-decoration:none;">www.shammtech.in</a>
      </div>
    </div>
  </div>
</section>
<button id="smt-launcher" aria-label="Chat with Shammtech">
  <svg id="smt-icon-chat" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
  </svg>
  <svg id="smt-icon-close" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" style="display:none;">
    <path d="M18 6L6 18M6 6l12 12"/>
  </svg>
</button>
 
<!-- Chat window -->
<div id="smt-window" role="dialog" aria-label="Shammtech Chat">
  <div class="smt-head">
    <div class="smt-avatar">🤖</div>
    <div class="smt-head-info">
      <h4>Shammtech Assistant</h4>
      <p><span class="smt-online"></span> Online · Replies instantly</p>
    </div>
    <button class="smt-close-btn" id="smt-close" aria-label="Close">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
  </div>
 
  <div class="smt-msgs" id="smtMsgs"></div>
 
  <div class="smt-quick" id="smtQuick">
    <button class="smt-qbtn" onclick="smtQuick('What services do you offer?')">Services</button>
    <button class="smt-qbtn" onclick="smtQuick('How much does a website cost?')">Pricing</button>
    <button class="smt-qbtn" onclick="smtQuick('Can you build mobile apps?')">Mobile apps</button>
    <button class="smt-qbtn" onclick="smtQuick('How do I contact you?')">Contact</button>
    <button class="smt-qbtn" onclick="smtQuick('Tell me about your team')">Team</button>
    <button class="smt-qbtn" onclick="smtQuick('What is your work process?')">Process</button>
  </div>
 
  <div class="smt-input-row">
    <textarea id="smt-input" placeholder="Ask anything about Shammtech…" rows="1"></textarea>
    <button id="smt-send" aria-label="Send">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/>
      </svg>
    </button>
  </div>
  <div class="smt-footer">Shammtech IT Solutions · www.shammtech.in</div>
</div>
@endsection

@section('script')
<script>
// ── SCROLL REVEAL ──────────────────────────────────────
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 80);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// ── PARTICLES ──────────────────────────────────────────
function createParticles() {
  const container = document.getElementById('heroParticles');
  if (!container) return;
  for (let i = 0; i < 20; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.left   = Math.random() * 60 + '%';
    p.style.bottom = '0';
    p.style.animationDelay    = Math.random() * 6 + 's';
    p.style.animationDuration = (4 + Math.random() * 4) + 's';
    p.style.background = Math.random() > 0.5 ? 'var(--accent)' : 'var(--accent2)';
    container.appendChild(p);
  }
}
createParticles();

// ── 3D SERVICES CAROUSEL ────────────────────────────────
(function () {
  const slider  = document.getElementById('servicesSlider');
  if (!slider) return;
  const cards   = Array.from(slider.querySelectorAll('.service-card'));
  const dots    = Array.from(document.querySelectorAll('#svcDots span'));
  const counter = document.getElementById('svcCounter');
  const prevBtn = document.getElementById('svcPrev');
  const nextBtn = document.getElementById('svcNext');
  const total   = cards.length;
  let current   = 0;
  let animating = false;

  function updateChrome() {
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
    if (counter) counter.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
  }

  // direction: 'next' rotates the old card out to the left and brings the
  // new one in from the right (and vice versa for 'prev') — a 3D flip.
  function goTo(index, direction) {
    if (animating || index === current) return;
    animating = true;

    const oldCard = cards[current];
    const newCard = cards[index];

    oldCard.classList.remove('active');
    oldCard.classList.add(direction === 'next' ? 'exit-left' : 'exit-right');

    // Position the incoming card on the opposite side with no transition,
    // then release it into 'active' on the next frame so it rotates in.
    newCard.style.transition = 'none';
    newCard.classList.remove('exit-left', 'exit-right', 'active');
    newCard.style.transform  = direction === 'next' ? 'rotateY(100deg)' : 'rotateY(-100deg)';
    newCard.style.opacity    = '0';
    void newCard.offsetWidth; // force reflow so the reset above takes effect

    requestAnimationFrame(() => {
      newCard.style.transition = '';
      newCard.style.transform  = '';
      newCard.style.opacity    = '';
      newCard.classList.add('active');
    });

    setTimeout(() => {
      oldCard.classList.remove('exit-left', 'exit-right');
      animating = false;
    }, 680);

    current = index;
    updateChrome();
  }

  nextBtn?.addEventListener('click', () => goTo((current + 1) % total, 'next'));
  prevBtn?.addEventListener('click', () => goTo((current - 1 + total) % total, 'prev'));
  dots.forEach(dot => dot.addEventListener('click', () => {
    const idx = parseInt(dot.dataset.slide, 10);
    goTo(idx, idx > current ? 'next' : 'prev');
  }));

  // swipe support on mobile
  let touchX = null;
  slider.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
  slider.addEventListener('touchend', e => {
    if (touchX === null) return;
    const diff = e.changedTouches[0].clientX - touchX;
    if (Math.abs(diff) > 40) {
      if (diff < 0) goTo((current + 1) % total, 'next');
      else goTo((current - 1 + total) % total, 'prev');
    }
    touchX = null;
  }, { passive: true });
})();

// ── 3D MOUSE-TILT ON CARDS ──────────────────────────────
(function () {
  const selectors = '.dev-card, .team-card, .portfolio-card, .partner-card, .timeline-card';
  document.querySelectorAll(selectors).forEach(card => {
    card.classList.add('tilt-3d');
    card.addEventListener('mousemove', e => {
      const r  = card.getBoundingClientRect();
      const x  = e.clientX - r.left;
      const y  = e.clientY - r.top;
      const cx = r.width / 2, cy = r.height / 2;
      const rotateX = ((y - cy) / cy) * -6;
      const rotateY = ((x - cx) / cx) * 6;
      card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
    });
    card.addEventListener('mouseleave', () => { card.style.transform = ''; });
  });
})();

// ── PORTFOLIO FILTER ───────────────────────────────────
// Track current filter state
let currentFilter = 'all';
let isExpanded    = false;

function filterPortfolio(cat, btn) {
  currentFilter = cat;
  isExpanded    = false;

  // Reset View All button state
  const viewAllBtn  = document.getElementById('portfolioViewAllBtn');
  const viewAllWrap = document.getElementById('portfolioViewAllWrap');
  if (viewAllBtn) viewAllBtn.classList.remove('expanded');

  // Update active filter tab
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const cards = document.querySelectorAll('.portfolio-card');

  // First pass — apply category visibility
  cards.forEach(card => {
    const match = cat === 'all' || card.dataset.cat === String(cat);
    if (match) {
      card.removeAttribute('data-hidden');
      card.style.display = '';
    } else {
      card.setAttribute('data-hidden', 'true');
      card.style.display = 'none';
    }
  });

  // Second pass — on "all" tab, re-apply 6-item limit
  if (cat === 'all') {
    applyDefaultLimit();
    if (viewAllWrap) viewAllWrap.style.display = '';
  } else {
    // When filtering by category show everything that matches (no limit)
    if (viewAllWrap) viewAllWrap.style.display = 'none';
  }

  // Re-apply stagger animation delays to visible cards
  let visibleCount = 0;
  cards.forEach(card => {
    if (card.style.display !== 'none' && card.getAttribute('data-hidden') !== 'true') {
      card.style.animationDelay = (visibleCount % 6 * 0.07) + 's';
      visibleCount++;
    }
  });

  // Empty state
  const grid = document.getElementById('portfolioGrid');
  const prev = grid.querySelector('.portfolio-empty-dynamic');
  if (prev) prev.remove();

  if (visibleCount === 0) {
    const el = document.createElement('div');
    el.className = 'portfolio-empty portfolio-empty-dynamic';
    el.innerHTML = '<div class="portfolio-empty-icon">🔍</div><p>No projects in this category yet.</p>';
    grid.appendChild(el);
  }

  // Update counter text
  updateCounter(visibleCount);
}

// Apply 6-item limit for the "All" tab when not expanded
function applyDefaultLimit() {
  let shown = 0;
  document.querySelectorAll('.portfolio-card').forEach(card => {
    if (card.getAttribute('data-hidden') === 'true') return;
    shown++;
    card.style.display = shown > 6 ? 'none' : '';
  });
}

// Toggle show all / show less
function toggleAllProjects(btn) {
  isExpanded = !isExpanded;
  btn.classList.toggle('expanded', isExpanded);

  const totalVisible = document.querySelectorAll('.portfolio-card:not([data-hidden="true"])').length;

  document.querySelectorAll('.portfolio-card').forEach((card, i) => {
    if (card.getAttribute('data-hidden') === 'true') return;
    card.style.display = '';  // show all first
  });

  if (!isExpanded) {
    // Collapse back to 6
    applyDefaultLimit();
    // Scroll back up to the button smoothly
    document.getElementById('portfolioViewAllWrap')
      ?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  // Update button label
  btn.innerHTML = isExpanded
    ? `Show Less <svg class="btn-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>`
    : `View All Projects <svg class="btn-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>`;

  // Re-apply expanded class so arrow CSS works after innerHTML reset
  if (isExpanded) btn.classList.add('expanded');

  updateCounter(totalVisible);
}

// Update the "Showing X of Y" counter text
function updateCounter(total) {
  const wrap = document.getElementById('portfolioViewAllWrap');
  if (!wrap) return;
  const p = wrap.querySelector('p');
  if (!p) return;
  const showing = isExpanded ? total : Math.min(6, total);
  p.textContent = `Showing ${showing} of ${total} projects`;
}

// ── CONTACT FORM ───────────────────────────────────────
function handleSubmit(e) {
  e.preventDefault();
  const btn = e.target.querySelector('.btn-submit');
  btn.textContent = '✓ Message Sent!';
  btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
  setTimeout(() => {
    btn.innerHTML = 'Send Message <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 8l12-6-6 12V9L2 8z" fill="#000"/></svg>';
    btn.style.background = '';
    e.target.reset();
  }, 3000);
}

// ── COUNTER ANIMATION ──────────────────────────────────
function animateCounters() {
  document.querySelectorAll('.stat-num').forEach(el => {
    const text  = el.textContent;
    const match = text.match(/(\d+)/);
    if (!match) return;
    const target = parseInt(match[1]);
    const suffix = text.replace(match[1], '');
    let current  = 0;
    const step   = target / 40;
    const timer  = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = Math.floor(current) + suffix;
      if (current >= target) clearInterval(timer);
    }, 30);
  });
}

const statsObserver = new IntersectionObserver((entries) => {
  if (entries[0].isIntersecting) {
    animateCounters();
    statsObserver.disconnect();
  }
}, { threshold: 0.5 });

const firstStat = document.querySelector('.stat-card');
if (firstStat) statsObserver.observe(firstStat);
const KB = [
    {
      k: ['service','offer','do you','what you','provide','help','expertise','work'],
      a: `We offer a full suite of digital services:\n\n🌐 Website Design & Development\n📱 Mobile App Development (iOS & Android)\n⚙️ Custom Software, CRM & ERP\n📣 Social Media Management\n🎨 Graphic Design, Branding & UI/UX\n📈 Digital Marketing (SEO, PPC, Google & Meta Ads)\n🗳️ Political Campaign Management\n💬 WhatsApp API & Green Tick\n🤖 AI-Powered Solutions\n🎬 Video Editing & Reels\n\nAnything specific you'd like to know more about?`
    },
    {
      k: ['website cost','website price','website pricing','how much website','website charge','website fee','website rate'],
      a: `Our website pricing depends on complexity:\n\n💼 Landing Page — ₹8,000–₹15,000 (3–5 days)\n🏢 Business Website — ₹15,000–₹35,000 (1–2 weeks)\n🛒 E-Commerce Store — ₹30,000–₹80,000 (2–4 weeks)\n⚙️ Custom Web App — ₹50,000+ (4–8 weeks)\n\nAll sites are fully responsive, SEO-optimized, and include free support for 30 days. Want a custom quote? Email us at shammtechits@gmail.com`
    },
    {
      k: ['app cost','app price','mobile app cost','app pricing','how much app','android cost','ios cost'],
      a: `Mobile app pricing at Shammtech:\n\n📱 Basic App (Android or iOS) — ₹40,000–₹80,000\n📱 Cross-Platform App (React Native) — ₹60,000–₹1,50,000\n🛍️ E-Commerce App — ₹80,000–₹2,00,000+\n\nTimeline is typically 4–12 weeks depending on features. We build for both iOS and Android using React Native for cost efficiency.\n\nCall us at +91 7999786319 for a free consultation!`
    },
    {
      k: ['mobile app','android','ios','app develop','react native','flutter'],
      a: `Yes! We build mobile apps for Android, iOS, and both platforms simultaneously using React Native.\n\n✅ User-centric UI/UX design\n✅ API integrations & backend setup\n✅ Play Store & App Store deployment\n✅ Post-launch maintenance\n\nWe've delivered apps for e-commerce, healthcare, logistics, and education sectors. Timeline: 4–12 weeks. Want to discuss your app idea?`
    },
    {
      k: ['social media','instagram','facebook','linkedin','youtube','content','post','reels'],
      a: `Our Social Media Management packages:\n\n📦 Starter — ₹3,000/month (8 posts, 1 platform)\n📦 Growth — ₹6,000/month (20 posts, 2 platforms)\n📦 Pro — ₹12,000/month (40 posts + reels, 4 platforms)\n\nIncludes content calendar, captions, hashtag strategy, performance reports, and story management. We handle Instagram, Facebook, LinkedIn, YouTube & more.`
    },
    {
      k: ['seo','google','ppc','ads','digital marketing','meta ads','google ads','ranking','search'],
      a: `Our Digital Marketing services include:\n\n🔍 SEO (On-page + Off-page + Technical)\n📣 Google Ads (Search, Display, Shopping)\n📱 Meta Ads (Facebook + Instagram)\n📰 Article syndication on 500+ platforms\n📊 Analytics & Performance Tracking\n\nWe use AI-powered analytics (Google Trends, Meta Insights, Sprout Social) to maximize ROI. Monthly packages start at ₹5,000. Want a free audit?`
    },
    {
      k: ['whatsapp','green tick','whatsapp api','bulk message','whatsapp business'],
      a: `Yes, we're an authorized WhatsApp Business Solution Provider!\n\n✅ Official WhatsApp API Integration\n✅ Green Tick (Verified Business) setup\n✅ Bulk messaging campaigns\n✅ Chatbot & CRM integrations\n✅ Automated notifications & alerts\n\nGreen Tick verification increases customer trust significantly. Reach us at +91 7999786319 for details.`
    },
    {
      k: ['political','election','campaign','voter','party'],
      a: `We've managed successful political digital campaigns including UP Election 2024!\n\n🗳️ Social media strategy & execution\n📊 Voter sentiment analysis (AI-powered)\n💬 WhatsApp/SMS/IVR mass campaigns\n🎯 Targeted constituency ads\n🎬 Campaign video production\n📍 Ground-level digital outreach\n\nWe've worked with candidates and parties at district, state & national levels. Call us to discuss your campaign requirements.`
    },
    {
      k: ['ai','artificial intelligence','automation','chatbot','openai','machine learning'],
      a: `AI is at the core of everything we do at Shammtech!\n\n🤖 AI Chatbot Development\n✍️ AI-Powered Content Generation\n🎨 AI Graphic Design (Midjourney, DALL·E)\n📊 AI Analytics & Reporting\n⚙️ Business Process Automation\n🔍 Political Sentiment Analysis\n\nWe integrate OpenAI, Meta AI, and other leading AI APIs into your products and workflows for faster, smarter results.`
    },
    {
      k: ['crm','erp','custom software','software development','system','dashboard'],
      a: `We build custom business software tailored to your workflow:\n\n📋 CRM (Customer Relationship Management)\n🏭 ERP (Enterprise Resource Planning)\n📊 Custom Dashboards & Reporting\n🔗 API & Third-party Integrations\n⚙️ Workflow Automation Tools\n\nPricing starts at ₹50,000 and scales with features. We've built systems for manufacturing, retail, education, and healthcare sectors.`
    },
    {
      k: ['graphic','design','logo','brand','branding','identity','ui','ux','poster','banner'],
      a: `Our Design & Branding services include:\n\n🎨 Logo Design — ₹2,000–₹8,000\n📦 Brand Identity Package — ₹10,000–₹25,000\n🖼️ Social Media Graphics\n🎬 Motion Graphics & Reels\n📐 UI/UX Design (Figma)\n🖨️ Print Design (brochures, visiting cards, banners)\n\nOur Creative Director Mansi Agrawal leads all design work. We use AI tools like Midjourney + human creativity for stunning results.`
    },
    {
      k: ['video','editing','reel','youtube video','production','animation'],
      a: `Our Video & Media services:\n\n🎬 Corporate Video Production\n📱 Instagram & YouTube Reels\n✂️ Video Editing & Color Grading\n📢 Ad Videos (Meta & Google)\n🎞️ Motion Graphics & Intros\n🎵 Background Music & Sound Design\n\nTurnaround: 2–5 days for reels, 1–2 weeks for brand films. Packages start at ₹2,500 per video.`
    },
    {
      k: ['contact','reach','phone','email','call','whatsapp','address','location','office'],
      a: `You can reach us through:\n\n📧 Email: shammtechits@gmail.com\n📞 Phone/WhatsApp: +91 7999786319\n🌐 Website: www.shammtech.in\n📍 Based in Jhansi, UP — serving clients worldwide\n\nWe typically respond within 2–4 hours on business days. You can also fill out the contact form on this page!`
    },
    {
      k: ['team','founder','shiva','mansi','shubham','who are','people','staff'],
      a: `Meet the Shammtech core team:\n\n👨‍💻 Shiva Gupta — Founder & CEO\nStarted Shammtech in 2019 with a vision to democratize digital services.\n\n🎨 Mansi Agrawal — Creative Director\nJoined in 2020, leads all design and brand work.\n\n📈 Shubham Joshi — Growth & Strategy Head\nJoined in 2021, drives international expansion and client strategy.\n\nTotal team: 15+ members including developers, designers, marketers & interns.`
    },
    {
      k: ['about','history','story','shammtech','company','who','founded','jhansi','started'],
      a: `Shammtech IT Solutions was founded in 2019 by Shiva Gupta in Jhansi, Uttar Pradesh.\n\nWhat started as a one-room web development studio has grown into a full-service AI-driven digital agency serving clients across 6+ countries.\n\n📌 2019 — Founded in Jhansi, first 5 clients\n📌 2020 — Added branding & design\n📌 2021 — CRM/ERP development\n📌 2022 — Mobile apps & international projects\n📌 2023 — Digital marketing & video\n📌 2024 — AI tools & political campaigns\n📌 2025 — 700+ projects, 500+ clients, 6+ countries`
    },
    {
      k: ['process','how do you work','how it works','steps','timeline','how long','duration','days','weeks'],
      a: `Our development process:\n\n1️⃣ Discovery — Understand your goals, users & requirements\n2️⃣ Strategy — Tech planning & architecture\n3️⃣ Design — Wireframes & high-fidelity UI prototypes\n4️⃣ Development — Agile builds with regular demos\n5️⃣ Launch & Support — Deployment, testing & maintenance\n\nTimelines:\n• Landing page: 3–5 days\n• Business website: 1–2 weeks\n• Mobile app: 4–12 weeks\n• Custom software: 6–16 weeks`
    },
    {
      k: ['country','international','global','abroad','outside india','uk','uae','usa','dubai'],
      a: `Yes, we work with clients globally! We've served businesses across 6+ countries including:\n\n🇮🇳 India · 🇦🇪 UAE · 🇬🇧 UK · 🇺🇸 USA · 🇦🇺 Australia · 🇨🇦 Canada\n\nAll communication happens over video calls, email, and WhatsApp. Payments accepted via bank transfer, Razorpay, PayPal, and Wise.`
    },
    {
      k: ['price','cost','charge','fee','rate','package','budget','affordable','cheap','expensive'],
      a: `Here's a quick pricing overview:\n\n🌐 Landing Page — from ₹8,000\n🏢 Business Website — from ₹15,000\n📱 Mobile App — from ₹40,000\n⚙️ Custom Software — from ₹50,000\n📣 Social Media (monthly) — from ₹3,000\n🔍 SEO/Marketing (monthly) — from ₹5,000\n🎨 Logo Design — from ₹2,000\n\nAll prices are negotiable based on scope. We offer flexible payment plans! Contact us for a custom quote.`
    },
    {
      k: ['support','maintenance','after','post launch','bug','update','help after'],
      a: `We provide comprehensive post-launch support:\n\n✅ 30 days free bug fixes after delivery\n✅ Monthly maintenance packages available\n✅ 24–48 hour response SLA\n✅ Regular security & plugin updates\n✅ Content update support\n✅ Performance monitoring\n\nLong-term Annual Maintenance Contracts (AMC) available starting at ₹6,000/year for websites.`
    },
  ];
 
  /* ── Fallback responses ───────────────────────────── */
  const FALLBACKS = [
    `That's a great question! For detailed information about this, please reach out directly:\n\n📧 shammtechits@gmail.com\n📞 +91 7999786319\n🌐 www.shammtech.in\n\nOur team replies within 2–4 hours on business days.`,
    `I'm not sure about the specifics of that, but our team can help! You can:\n\n• Fill the contact form on this page\n• Email: shammtechits@gmail.com\n• Call/WhatsApp: +91 7999786319\n\nWould you like to know about our services, pricing, or team instead?`,
    `Great question! That might need a more detailed discussion with our team. Reach us at shammtechits@gmail.com or +91 7999786319.\n\nMeanwhile, I can tell you about our services, process, pricing, or team — what interests you?`
  ];
 
  let fallbackIdx = 0;
 
  function smtGetReply(msg) {
    const lower = msg.toLowerCase();
    const words = lower.split(/\s+/);
 
    // score each KB entry
    let best = null, bestScore = 0;
    KB.forEach(entry => {
      let score = 0;
      entry.k.forEach(kw => {
        if (lower.includes(kw)) score += kw.split(' ').length + 1;
      });
      if (score > bestScore) { bestScore = score; best = entry; }
    });
 
    if (best && bestScore >= 2) return best.a;
 
    // greeting
    if (/^(hi|hello|hey|hii|helo|good morning|good evening|good afternoon|namaste|namaskar)\b/.test(lower)) {
      return `Hello! 👋 Welcome to Shammtech IT Solutions.\n\nI'm your virtual assistant. I can help you with information about our services, pricing, team, and more.\n\nWhat would you like to know?`;
    }
    // thanks
    if (/thank|thanks|thnx|thx|great|awesome|perfect|nice|good/.test(lower)) {
      return `You're welcome! 😊 It's our pleasure. Feel free to ask anything else about Shammtech.\n\nYou can also reach us directly at +91 7999786319 or shammtechits@gmail.com.`;
    }
    // bye
    if (/bye|goodbye|see you|talk later|cya/.test(lower)) {
      return `Goodbye! 👋 Thank you for your interest in Shammtech. We look forward to working with you!\n\n📞 +91 7999786319\n📧 shammtechits@gmail.com`;
    }
 
    const fb = FALLBACKS[fallbackIdx % FALLBACKS.length];
    fallbackIdx++;
    return fb;
  }
 
  /* ── DOM helpers ──────────────────────────────────── */
  const win     = document.getElementById('smt-window');
  const launcher= document.getElementById('smt-launcher');
  const iconChat= document.getElementById('smt-icon-chat');
  const iconX   = document.getElementById('smt-icon-close');
  const msgs    = document.getElementById('smtMsgs');
  const input   = document.getElementById('smt-input');
  const sendBtn = document.getElementById('smt-send');
  const quick   = document.getElementById('smtQuick');
  let isOpen    = false;
 
  function timeNow() {
    const d = new Date();
    return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
  }
 
  function addMsg(role, text) {
    const wrap   = document.createElement('div');
    wrap.className = 'smt-msg ' + role;
    const bubble = document.createElement('div');
    bubble.className = 'smt-bubble';
    // convert newlines to <br>
    bubble.innerHTML = text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/\n/g,'<br>');
    const time = document.createElement('div');
    time.className = 'smt-time';
    time.textContent = timeNow();
    wrap.appendChild(bubble);
    wrap.appendChild(time);
    msgs.appendChild(wrap);
    msgs.scrollTop = msgs.scrollHeight;
  }
 
  function showTyping() {
    const d = document.createElement('div');
    d.id = 'smt-typing';
    d.className = 'smt-typing';
    d.innerHTML = '<span></span><span></span><span></span>';
    msgs.appendChild(d);
    msgs.scrollTop = msgs.scrollHeight;
  }
  function hideTyping() { const t = document.getElementById('smt-typing'); if(t) t.remove(); }
 
  function send(text) {
    text = text.trim();
    if (!text) return;
    quick.style.display = 'none';
    addMsg('user', text);
    input.value = ''; input.style.height = 'auto';
    showTyping();
    // simulate typing delay 600–1100ms
    const delay = 600 + Math.random() * 500;
    setTimeout(() => {
      hideTyping();
      addMsg('bot', smtGetReply(text));
    }, delay);
  }
 
  window.smtQuick = function(t) { send(t); };
 
  function toggleChat() {
    isOpen = !isOpen;
    win.classList.toggle('smt-open', isOpen);
    iconChat.style.display = isOpen ? 'none' : '';
    iconX.style.display    = isOpen ? '' : 'none';
    if (isOpen && msgs.children.length === 0) {
      setTimeout(() => {
        addMsg('bot', 'Hi there! 👋 Welcome to Shammtech IT Solutions.\n\nI\'m your smart assistant. Ask me about our services, pricing, team, or anything else. How can I help you today?');
      }, 200);
      setTimeout(() => input.focus(), 350);
    }
  }
 
  launcher.addEventListener('click', toggleChat);
  document.getElementById('smt-close').addEventListener('click', () => { isOpen = true; toggleChat(); });
  sendBtn.addEventListener('click', () => send(input.value));
  input.addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(input.value); }
  });
  input.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = Math.min(this.scrollHeight, 96) + 'px';
  });
</script>
@endsection