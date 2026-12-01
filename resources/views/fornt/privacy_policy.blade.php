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
    content: 'PRIVACY';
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
    max-width: 820px;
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
    margin: 0;
    font-weight: 300;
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
  .pp-section:nth-child(4) { animation-delay: .26s; }

  @media (max-width: 600px) {
    .pp-hero { padding: 60px 24px 50px; }
    .pp-body  { padding: 40px 24px 70px; }
    .pp-contact { padding: 32px 24px; }
    .pp-section { padding-left: 44px; }
  }
</style>

<div class="pp-wrap">
  <header class="pp-hero">
    <div class="pp-hero-inner">
      <div class="pp-hero-eyebrow"><span></span> Shammtech IT Solution</div>
      <h1>Privacy<br><em>Policy.</em></h1>
      <p class="pp-hero-date">Last Updated: March 2026</p>
    </div>
  </header>

  {{-- ── Body ── --}}
  <main class="pp-body">

    <p class="pp-intro">
      At Shammtech IT Solution, we value your privacy. This policy explains how we collect,
      use, and protect your information when you use our software and digital marketing services.
    </p>

    {{-- Section 1 --}}
    <div class="pp-section">
      <span class="pp-section-num">01</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
      <h2>Information Collection</h2>
      <p>We collect personal details — including your name, email address, and phone number — when you reach out to us or engage with our services. This information helps us serve you better and personalise your experience.</p>
    </div>

    {{-- Section 2 --}}
    <div class="pp-section">
      <span class="pp-section-num">02</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      </div>
      <h2>Use of Data</h2>
      <p>Your data is used strictly to provide services, process payments, and communicate important project updates. We never use your information for unrelated purposes without your explicit consent.</p>
    </div>

    {{-- Section 3 --}}
    <div class="pp-section">
      <span class="pp-section-num">03</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <h2>Data Protection</h2>
      <p>We implement industry-standard security measures to prevent unauthorised access to your information. Our systems are regularly reviewed and updated to maintain the highest levels of data integrity and safety.</p>
    </div>

    {{-- Section 4 --}}
    <div class="pp-section">
      <span class="pp-section-num">04</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <h2>Third-Party Sharing</h2>
      <p>We do not sell your data — ever. We only share information with trusted partners strictly necessary to fulfil our service obligations, such as payment processors, under binding confidentiality agreements.</p>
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