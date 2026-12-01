@extends('front_layout.main')
@section('title','Terms & Conditions | Shammtech IT Solution Jhansi')
@section('content')
@php
    $setting = DB::table('settings')->get();
    $url_L = url('/').'/'.$setting[6]->value;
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
    content: 'LEGAL TERMS';
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'Playfair Display', serif;
    font-size: clamp(40px, 14vw, 200px);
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

  .pp-section p, .pp-section li {
    font-size: 15px;
    line-height: 1.75;
    color: #4a4540;
    margin: 0 0 12px;
    font-weight: 300;
  }
  
  .pp-section ul {
    padding-left: 20px;
    margin-bottom: 15px;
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
  .pp-contact-item a {
    font-size: 14px;
    color: #fff;
    text-decoration: none;
    font-weight: 400;
    transition: color .2s;
  }
  .pp-contact-item a:hover { color: var(--accent); }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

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
      <h1>Terms & <br><em>Conditions</em></h1>
      <p class="pp-hero-date">Effective Date: March 2026</p>
    </div>
  </header>

  {{-- ── Body ── --}}
  <main class="pp-body">

    <p class="pp-intro">
      Welcome to Shammtech IT Solution. By accessing our website and utilizing our software and digital marketing services, you acknowledge that you have read, understood, and agreed to be bound by the following terms and conditions.
    </p>

    {{-- Section 1: Scope --}}
    <div class="pp-section">
      <span class="pp-section-num">01</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      </div>
      <h2>Scope of Services</h2>
      <p>Shammtech IT Solution provides expert software development, mobile applications, website design, and comprehensive digital marketing services. Each client engagement is governed by these general terms and a specific Service Level Agreement (SLA) or Project Proposal that outlines precise deliverables, timelines, and costs.</p>
    </div>

    {{-- Section 2: Intellectual Property --}}
    <div class="pp-section">
      <span class="pp-section-num">02</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
      </div>
      <h2>Intellectual Property Rights</h2>
      <ul>
        <li><strong>Our Assets:</strong> All proprietary tools, framework structures, and website content owned by Shammtech IT Solution remain our exclusive property.</li>
        <li><strong>Client Deliverables:</strong> Upon receipt of full and final payment, ownership of custom-developed code, graphic designs, and marketing assets created specifically for your project will be transferred to you.</li>
      </ul>
    </div>

    {{-- Section 3: Payment Terms --}}
    <div class="pp-section">
      <span class="pp-section-num">03</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
      </div>
      <h2>Payment & Billing</h2>
      <p>Clients agree to adhere to the payment schedule defined in their individual project contract. Standard terms include:</p>
      <ul>
        <li>Invoices must be settled within the timeframe specified on the document.</li>
        <li>Failure to clear payments may result in the temporary suspension of software support or marketing campaigns.</li>
        <li>Late fees may be applied to balances exceeding the due date by 15 days.</li>
      </ul>
    </div>

    {{-- Section 4: Limitation of Liability --}}
    <div class="pp-section">
      <span class="pp-section-num">04</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
      <h2>Limitation of Liability</h2>
      <p>To the maximum extent permitted by law, Shammtech IT Solution shall not be liable for any indirect, incidental, or consequential damages, including loss of profits, data, or business opportunities. While we utilize industry-best practices, we are not responsible for fluctuations in business performance caused by third-party algorithm changes (e.g., Google or Meta updates).</p>
    </div>

    {{-- Section 5: Governing Law --}}
    <div class="pp-section">
      <span class="pp-section-num">05</span>
      <div class="pp-section-icon">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
      </div>
      <h2>Governing Law & Jurisdiction</h2>
      <p>These terms are governed by and construed in accordance with the laws of India. Any legal disputes or claims arising out of or in connection with our services shall be subject to the exclusive jurisdiction of the courts located in our primary business registry location.</p>
    </div>

    {{-- Contact Card --}}
    <div class="pp-contact">
      <h3>Legal & Support Inquiry</h3>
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