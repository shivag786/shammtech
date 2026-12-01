@extends('front_layout.main')
@section('title','Shammtech It Solution Jhansi')
@section('content')
@php
    $setting = DB::table('settings')->get();
    $url_L=url('/').'/'.$setting[6]->value;
@endphp

<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap');

  :root {
    --ink: #0d0d0d;
    --paper: #f5f2ec;
    --accent: #c8400a;
    --accent-light: #f0cdb8;
    --rule: #d4cfc7;
    --mid: #6b6560;
  }

  .pp-wrap {
    background: var(--paper);
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    padding: 0;
  }

  /* ── Hero Banner ── */
  .pp-hero {
    position: relative;
    background: var(--ink);
    padding: 90px 40px 70px;
    overflow: hidden;
  }
  .pp-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      repeating-linear-gradient(
        90deg,
        rgba(255,255,255,.03) 0px,
        rgba(255,255,255,.03) 1px,
        transparent 1px,
        transparent 60px
      ),
      repeating-linear-gradient(
        0deg,
        rgba(255,255,255,.03) 0px,
        rgba(255,255,255,.03) 1px,
        transparent 1px,
        transparent 60px
      );
  }
  .pp-hero::after {
    content: 'COOKIES';
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'Playfair Display', serif;
    font-size: clamp(80px, 14vw, 180px);
    font-weight: 900;
    color: rgba(255,255,255,.04);
    line-height: 1;
    pointer-events: none;
    white-space: nowrap;
  }

  .pp-hero-inner {
    position: relative;
    max-width: 900px;
    margin: 0 auto;
  }

  .pp-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 11px;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--accent);
    font-weight: 500;
    margin-bottom: 20px;
  }
  .pp-hero-eyebrow span {
    display: block;
    width: 32px;
    height: 1px;
    background: var(--accent);
  }

  .pp-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 6vw, 72px);
    font-weight: 900;
    color: #fff;
    line-height: 1.05;
    margin: 0 0 22px;
    letter-spacing: -.02em;
  }
  .pp-hero h1 em {
    font-style: italic;
    color: var(--accent);
  }

  .pp-hero-date {
    font-size: 13px;
    color: rgba(255,255,255,.4);
    letter-spacing: .06em;
  }

  /* ── Body ── */
  .pp-body {
    max-width: 900px;
    margin: 0 auto;
    padding: 60px 40px 100px;
  }

  .pp-intro {
    font-size: 17px;
    line-height: 1.75;
    color: #3a3530;
    border-left: 3px solid var(--accent);
    padding-left: 20px;
    margin-bottom: 60px;
    font-weight: 300;
  }

  /* ── Section Cards ── */
  .pp-section {
    position: relative;
    padding: 36px 0 36px 60px;
    border-bottom: 1px solid var(--rule);
    display: grid;
    gap: 10px;
    animation: fadeUp .5s ease both;
  }
  .pp-section:last-of-type { border-bottom: none; }

  .pp-section-num {
    position: absolute;
    left: 0;
    top: 36px;
    font-family: 'Playfair Display', serif;
    font-size: 48px;
    font-weight: 900;
    color: var(--accent-light);
    line-height: 1;
    user-select: none;
  }

  .pp-section-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
  }
  .pp-section-icon svg {
    width: 18px;
    height: 18px;
    stroke: #fff;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .pp-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--ink);
    margin: 0 0 8px;
    letter-spacing: -.01em;
  }

  .pp-section p {
    font-size: 15px;
    line-height: 1.75;
    color: #4a4540;
    margin: 0 0 12px;
    font-weight: 300;
  }
  .pp-section p:last-child { margin-bottom: 0; }

  /* ── Cookie Type Pills ── */
  .pp-cookie-types {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 4px;
  }
  .pp-cookie-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 400;
  }
  .pp-cookie-pill svg {
    width: 15px;
    height: 15px;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    fill: none;
    flex-shrink: 0;
  }
  .pp-cookie-pill.essential {
    background: rgba(200,64,10,.09);
    border: 1px solid rgba(200,64,10,.25);
    color: #8a2c05;
  }
  .pp-cookie-pill.essential svg { stroke: #c8400a; }
  .pp-cookie-pill.analytical {
    background: rgba(13,13,13,.06);
    border: 1px solid rgba(13,13,13,.15);
    color: #3a3530;
  }
  .pp-cookie-pill.analytical svg { stroke: #6b6560; }
  .pp-cookie-pill strong { font-weight: 500; }

  /* ── Notice Badge ── */
  .pp-notice {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(200,64,10,.08);
    border: 1px solid rgba(200,64,10,.22);
    border-radius: 6px;
    padding: 8px 14px;
    font-size: 12px;
    color: var(--accent);
    font-weight: 500;
    letter-spacing: .04em;
    margin-bottom: 10px;
  }
  .pp-notice svg {
    width: 14px;
    height: 14px;
    stroke: var(--accent);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
  }

  /* ── Contact Card ── */
  .pp-contact {
    margin-top: 60px;
    background: var(--ink);
    border-radius: 16px;
    padding: 44px 48px;
    position: relative;
    overflow: hidden;
  }
  .pp-contact::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(200,64,10,.35), transparent 70%);
    top: -80px;
    right: -60px;
    pointer-events: none;
  }

  .pp-contact h3 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 28px;
  }

  .pp-contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }

  .pp-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }

  .pp-contact-item-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(200,64,10,.25);
    border: 1px solid rgba(200,64,10,.4);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .pp-contact-item-icon svg {
    width: 18px;
    height: 18px;
    stroke: var(--accent);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .pp-contact-item-label {
    font-size: 11px;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.4);
    display: block;
    margin-bottom: 4px;
  }
  .pp-contact-item a,
  .pp-contact-item span {
    font-size: 14px;
    color: #fff;
    text-decoration: none;
    font-weight: 400;
    transition: color .2s;
  }
  .pp-contact-item a:hover { color: var(--accent); }

  /* ── Footer note ── */
  .pp-footer-note {
    margin-top: 40px;
    text-align: center;
    font-size: 12px;
    color: var(--mid);
    letter-spacing: .04em;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .pp-section:nth-child(1) { animation-delay: .05s; }
  .pp-section:nth-child(2) { animation-delay: .12s; }
  .pp-section:nth-child(3) { animation-delay: .19s; }

  @media (max-width: 600px) {
    .pp-hero { padding: 60px 24px 50px; }
    .pp-body  { padding: 40px 24px 70px; }
    .pp-contact { padding: 32px 24px; }
    .pp-section { padding-left: 44px; }
    .pp-cookie-types { flex-direction: column; }
  }
</style>

<div class="pp-wrap">

  {{-- ── Hero ── --}}
  <header class="pp-hero">
    <div class="pp-hero-inner">
      <div class="pp-hero-eyebrow"><span></span> Shammtech IT Solution</div>
      <h1>Cookies<br><em>Policy.</em></h1>
      <p class="pp-hero-date">Last Updated: March 2026</p>
    </div>
  </header>

  {{-- ── Body ── --}}
  <main class="pp-body">

    <p class="pp-intro">
      Shammtech IT Solution uses cookies to enhance your browsing experience on our website.
      This policy explains what cookies are, how we use them, and the choices available to you.
    </p>

    {{-- Section 1: What are Cookies --}}
    <div class="pp-section">
      <span class="pp-section-num">01</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
      </div>
      <h2>What are Cookies?</h2>
      <p>Cookies are small text files that are stored on your device — computer, tablet, or smartphone — when you visit a website. They help us understand how you interact with our site, remember your preferences, and deliver a smoother, more personalised experience on each visit.</p>
    </div>

    {{-- Section 2: How We Use Them --}}
    <div class="pp-section">
      <span class="pp-section-num">02</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      </div>
      <h2>How We Use Them</h2>
      <p>We use two categories of cookies on our website to ensure it operates effectively and continues to improve over time:</p>
      <div class="pp-cookie-types">
        <div class="pp-cookie-pill essential">
          <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span><strong>Essential</strong> — Required for core site functionality</span>
        </div>
        <div class="pp-cookie-pill analytical">
          <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
          <span><strong>Analytical</strong> — Google Analytics to improve marketing efforts</span>
        </div>
      </div>
    </div>

    {{-- Section 3: Your Choice --}}
    <div class="pp-section">
      <span class="pp-section-num">03</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
      </div>
      <h2>Your Choice</h2>
      <div class="pp-notice">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        You Are in Control
      </div>
      <p>You can choose to disable cookies at any time through your browser settings. Most browsers allow you to refuse new cookies, delete existing ones, or receive a warning before a cookie is stored. Please refer to your browser's help documentation for step-by-step instructions.</p>
      <p>Please note that disabling cookies may affect the functionality of certain features on our website, and some parts of the site may not work as intended without them.</p>
    </div>

    {{-- Contact Card --}}
    <div class="pp-contact">
      <h3>Get in Touch</h3>
      <div class="pp-contact-grid">

        <div class="pp-contact-item">
          <div class="pp-contact-item-icon">
            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          </div>
          <div>
            <span class="pp-contact-item-label">Email</span>
            <a href="mailto:shammtechits@gmail.com">shammtechits@gmail.com</a>
          </div>
        </div>

        <div class="pp-contact-item">
          <div class="pp-contact-item-icon">
            <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.58 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.16 6.16l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <div>
            <span class="pp-contact-item-label">Phone</span>
            <a href="tel:+917999786319">+91-7999786319</a>
          </div>
        </div>

        <div class="pp-contact-item">
          <div class="pp-contact-item-icon">
            <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
          </div>
          <div>
            <span class="pp-contact-item-label">Contact Us</span>
            <a href="https://shammtech.in/contact-us" target="_blank" rel="noopener">shammtech.in/contact-us</a>
          </div>
        </div>

      </div>
    </div>

  </main>
</div>

@endsection