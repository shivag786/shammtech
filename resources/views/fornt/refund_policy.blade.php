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
    content: 'REFUND';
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
    margin: 0;
    font-weight: 300;
  }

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
  }
</style>

<div class="pp-wrap">

  {{-- ── Hero ── --}}
  <header class="pp-hero">
    <div class="pp-hero-inner">
      <div class="pp-hero-eyebrow"><span></span> Shammtech IT Solution</div>
      <h1>Refund<br><em>Policy.</em></h1>
      <p class="pp-hero-date">Last Updated: March 2026</p>
    </div>
  </header>

  {{-- ── Body ── --}}
  <main class="pp-body">

    <p class="pp-intro">
      Since Shammtech IT Solution provides digital services — Software Development and Digital
      Marketing — our refund policy is structured to reflect the nature of each service type.
      Please read the following carefully before engaging our services.
    </p>

    {{-- Section 1: Software Services --}}
    <div class="pp-section">
      <span class="pp-section-num">01</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
      </div>
      <h2>Software Services</h2>
      <div class="pp-notice">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Generally Non-Refundable After Work Begins
      </div>
      <p>Refunds are generally not provided once the project discovery and development phase has begun. If a project is cancelled before any work starts, a partial refund — minus applicable administrative fees — may be issued at our discretion. We encourage clients to review all project requirements thoroughly before engagement.</p>
    </div>

    {{-- Section 2: Digital Marketing --}}
    <div class="pp-section">
      <span class="pp-section-num">02</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      </div>
      <h2>Digital Marketing</h2>
      <div class="pp-notice">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Monthly Retainers Are Non-Refundable
      </div>
      <p>Monthly retainers for SEO or Ad Management services are non-refundable once the month's service has commenced. This policy applies to all ongoing digital marketing engagements, including search engine optimisation, paid advertising campaigns, and social media management.</p>
    </div>

    {{-- Section 3: Dispute Resolution --}}
    <div class="pp-section">
      <span class="pp-section-num">03</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <h2>Dispute Resolution</h2>
      <p>If you are unhappy with our work, we are fully committed to making it right. We follow a structured revision process as outlined in your specific service agreement to ensure the final deliverable meets the agreed-upon standards. Our goal is your satisfaction — please reach out to us before escalating any dispute.</p>
    </div>

    {{-- Contact Card --}}
    <div class="pp-contact">
      <h3>Have a Concern?</h3>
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