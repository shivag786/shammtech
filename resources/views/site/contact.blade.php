@extends('site.layout')

@section('title', 'Contact us – ' . $siteName)
@section('description', 'Talk to ' . $siteName . ' about your website, app or marketing project. Call, email or send us a message for a free consultation and quote.')
@section('quote_link', '#quote')

@push('styles')
<style>
    .ways{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:44px}
    .way{display:flex;gap:16px;align-items:flex-start;padding:22px;border-radius:20px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);backdrop-filter:blur(10px);color:#cfc8d6;transition:transform .35s var(--ease),background .35s,border-color .35s}
    a.way:hover{transform:translateY(-4px);background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.24)}
    .way .ico{background:var(--grad);color:#fff}
    .way small{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:#8f879a;font-weight:700}
    .way b{display:block;color:#fff;font-size:17px;margin-top:4px;word-break:break-word}
    .way span{font-size:14px}
    .next{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
    .next .card{padding:28px}
    .next .n{font-size:44px;font-weight:800;line-height:1;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
    .next h3{margin-top:14px}
    .map-wrap{display:grid;grid-template-columns:.9fr 1.1fr;gap:28px;align-items:stretch}
    .hours{background:var(--night);color:#cfc8d6;border:0;overflow:hidden;isolation:isolate;padding:34px}
    .hours h3{color:#fff;margin-top:0;font-size:26px}
    .hours p{color:#b9b1c1}
    .hours .ticks li{color:#e9e5ec}
    .hours .ticks li::before{background:rgba(255,255,255,.1);color:var(--accent)}
    .hours::after{content:"";position:absolute;width:340px;height:340px;right:-140px;bottom:-140px;border-radius:50%;background:radial-gradient(closest-side,rgba(195,6,79,.6),transparent);z-index:-1;animation:drift 12s ease-in-out infinite alternate}
    .open-now{display:inline-flex;align-items:center;gap:8px;margin-top:18px;font-weight:700;font-size:14px;color:#3ecf8e}
    .open-now i{width:9px;height:9px;border-radius:50%;background:#3ecf8e;animation:ping 2s infinite}
    .map{border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);min-height:340px;background:var(--bg-soft);box-shadow:var(--shadow)}
    .map iframe{width:100%;height:100%;min-height:340px;border:0;display:block;filter:saturate(.9)}
    @media (max-width:900px){ .ways,.next,.map-wrap{grid-template-columns:1fr} }
</style>
@endpush

@section('content')
<section class="page-hero">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap">
        <nav class="crumbs rv" aria-label="Breadcrumb"><a href="{{ $homeUrl }}">Home</a><span aria-hidden="true">/</span><span>Contact</span></nav>
        <h1 class="rv" style="--i:1">Let's build something <span class="serif grad-text">great together</span></h1>
        <p class="lead rv" style="--i:2">Tell us about your idea. We'll get back to you with honest advice, a clear plan and a fixed quote.</p>
        <div class="ways">
            @if ($phone)
                <a class="way rv" style="--i:3" href="tel:{{ $tel }}"><span class="ico"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span><div><small>Call us</small><b>{{ $phone }}</b><span>{{ $openTime ?: 'Talk to our team directly' }}</span></div></a>
            @endif
            @if ($email)
                <a class="way rv" style="--i:4" href="mailto:{{ $email }}"><span class="ico"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span><div><small>Email us</small><b>{{ $email }}</b><span>We reply within one working day</span></div></a>
            @endif
            @if ($address)
                <a class="way rv" style="--i:5" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener"><span class="ico"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span><div><small>Visit us</small><b>{{ $address }}</b><span>Open in Google Maps ↗</span></div></a>
            @endif
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow rv">What happens next</span>
            <h2 class="h2 rv" style="--i:1">Three simple <span class="serif grad-text">steps</span></h2>
        </div>
        <div class="next">
            <div class="card spot lift rv"><span class="n">01</span><h3>We get in touch</h3><p>Usually within one working day, by phone or email, to understand what you need.</p></div>
            <div class="card spot lift rv" style="--i:1"><span class="n">02</span><h3>Free consultation</h3><p>We discuss your goals and suggest the best approach, with no obligation.</p></div>
            <div class="card spot lift rv" style="--i:2"><span class="n">03</span><h3>Fixed quote &amp; plan</h3><p>You receive a clear scope, timeline and price before any work starts.</p></div>
        </div>
    </div>
</section>

@include('site.partials.contact', ['contactId' => 'quote', 'contactTitle' => 'Send us <span class="serif grad-text">a message</span>'])

@if ($address)
<section style="padding-top:0">
    <div class="wrap map-wrap">
        <div class="card hours rv l">
            <span class="eyebrow" style="color:var(--accent)">Our office</span>
            <h3>Come say hello</h3>
            <p style="margin-top:10px">{{ $address }}</p>
            <ul class="ticks">
                @if ($openTime)<li>{{ $openTime }}</li>@endif
                @if ($phone)<li><a href="tel:{{ $tel }}">{{ $phone }}</a></li>@endif
                @if ($email)<li><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
            </ul>
            <span class="open-now" id="openNow" hidden><i></i> We're open right now</span>
        </div>
        <div class="map rv r">
            <iframe title="Map showing {{ $siteName }} office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q={{ urlencode($address) }}&output=embed"></iframe>
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
/* "Open now" badge: Mon–Sat 10:00–17:30 India time (matches the hours shown above) */
(function () {
    var el = document.getElementById('openNow'); if (!el) return;
    try {
        var parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Kolkata', weekday: 'short', hour: '2-digit', minute: '2-digit', hour12: false }).formatToParts(new Date());
        var get = function (t) { return (parts.find(function (p) { return p.type === t; }) || {}).value; };
        var mins = parseInt(get('hour'), 10) * 60 + parseInt(get('minute'), 10);
        if (get('weekday') !== 'Sun' && mins >= 600 && mins < 1050) el.hidden = false;
    } catch (e) {}
})();
</script>
@endpush
