@extends('site.layout')

@section('title', $ser_del->name . ' – ' . $siteName)
@section('description', $clean($ser_del->descr ?? '', 155) ?: $ser_del->name . ' by ' . $siteName)
@section('quote_link', '#quote')

@push('styles')
<style>
    .svc-hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:56px;align-items:center}
    .svc-hero-grid>*{min-width:0}
    .frame{position:relative;border-radius:24px;padding:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);box-shadow:0 40px 100px rgba(0,0,0,.5);transform:perspective(1200px) rotateY(-8deg) rotateX(4deg);transition:transform .6s var(--ease)}
    .frame:hover{transform:none}
    .frame img{border-radius:16px;width:100%;aspect-ratio:4/3;object-fit:cover}
    .frame .badge{position:absolute;left:-18px;bottom:28px;background:#fff;color:var(--ink);border-radius:16px;padding:12px 16px;font-weight:700;font-size:14px;box-shadow:0 20px 50px rgba(0,0,0,.35);display:flex;gap:10px;align-items:center;animation:float 6s ease-in-out infinite}
    .frame .badge i{width:32px;height:32px;border-radius:50%;background:var(--ok-50);color:var(--ok);display:grid;place-items:center;font-style:normal}
    @keyframes float{50%{translate:0 -10px}}
    .svc-layout{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:56px;align-items:start}
    .aside{position:sticky;top:100px;display:grid;gap:20px}
    .side-list{padding:10px}
    .side-list h4{font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);padding:12px 14px 6px}
    .side-list a{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 14px;border-radius:12px;font-weight:600;color:var(--ink-2);transition:background .2s,color .2s}
    .side-list a::after{content:"→";opacity:0;transform:translateX(-6px);transition:all .25s}
    .side-list a:hover,.side-list a.active{background:var(--brand-50);color:var(--brand)}
    .side-list a:hover::after,.side-list a.active::after{opacity:1;transform:none}
    .side-cta{background:var(--night);color:#cfc8d6;border:0;overflow:hidden;isolation:isolate}
    .side-cta h3{color:#fff;margin-top:0}
    .side-cta p{color:#b9b1c1}
    .side-cta .btn{margin-top:18px}
    .side-cta::after{content:"";position:absolute;width:300px;height:300px;right:-120px;top:-120px;border-radius:50%;background:radial-gradient(closest-side,rgba(195,6,79,.7),transparent);z-index:-1;animation:drift 12s ease-in-out infinite alternate}
    .features{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:48px}
    .features .card h3{font-size:18px;margin:16px 0 6px}
    .mini-steps{counter-reset:s;display:grid;gap:14px;margin-top:20px}
    .mini-steps li{list-style:none;display:flex;gap:16px;align-items:flex-start;padding:18px 20px;border:1px solid var(--line);border-radius:16px;background:#fff}
    .mini-steps li::before{counter-increment:s;content:counter(s,decimal-leading-zero);flex:none;width:44px;height:44px;border-radius:12px;background:var(--grad);color:#fff;font-weight:800;display:grid;place-items:center}
    .mini-steps b{display:block;color:var(--ink)}
    .mini-steps span{color:var(--muted);font-size:15px}
    .block-title{font-size:26px;margin-top:56px}
    @media (max-width:980px){
        .svc-hero-grid,.svc-layout{grid-template-columns:1fr}
        .aside{position:static}
        .frame{transform:none;max-width:560px}
    }
    @media (max-width:600px){ .features{grid-template-columns:1fr} .frame .badge{left:10px} }
</style>
@endpush

@section('content')
<section class="page-hero">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap svc-hero-grid">
        <div>
            <nav class="crumbs rv" aria-label="Breadcrumb"><a href="{{ $homeUrl }}">Home</a><span aria-hidden="true">/</span><a href="{{ $homeUrl }}#services">Services</a><span aria-hidden="true">/</span><span>{{ $ser_del->name }}</span></nav>
            @if (!empty($ser_del->cat_name) && $ser_del->cat_name !== 'N/a')<span class="chip glass rv" style="--i:1">{{ $ser_del->cat_name }}</span>@endif
            <h1 class="rv" style="--i:1;margin-top:18px">{{ ucwords($ser_del->name) }}</h1>
            <p class="lead rv" style="--i:2">{{ $clean($ser_del->descr ?? '', 190) }}</p>
            <div class="hero-cta rv" style="--i:3">
                <a href="#quote" class="btn btn-primary">Get a quote for this <span class="arr">→</span></a>
                @if ($phone)<a href="tel:{{ $tel }}" class="btn btn-glass">Call {{ $phone }}</a>@endif
            </div>
        </div>
        @if (!empty($ser_del->img))
            <div class="rv r" style="--i:2">
                <div class="frame">
                    <img src="{{ url('/') }}/{{ $ser_del->img }}" alt="{{ $ser_del->name }}" onerror="this.closest('.rv').remove()">
                    <div class="badge"><i>✓</i>Delivered by {{ $siteName }}</div>
                </div>
            </div>
        @endif
    </div>
</section>

<section>
    <div class="wrap svc-layout">
        <article>
            <span class="eyebrow rv">Overview</span>
            <div class="prose rv" style="--i:1">{!! $rich($ser_del->descr) !!}</div>

            <div class="features">
                <div class="card spot lift rv"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span><h3>Clear strategy</h3><p>We start with your goals and customers, not with templates.</p></div>
                <div class="card spot lift rv" style="--i:1"><span class="ico amber"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></span><h3>Custom design</h3><p>A look that fits your brand and works on every screen.</p></div>
                <div class="card spot lift rv"><span class="ico amber"><svg viewBox="0 0 24 24"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></svg></span><h3>Quality build</h3><p>Fast, secure and tested before anything goes live.</p></div>
                <div class="card spot lift rv" style="--i:1"><span class="ico"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><h3>Ongoing support</h3><p>We stay with you after launch for updates and help.</p></div>
            </div>

            <h2 class="block-title rv">How we'll work together</h2>
            <ol class="mini-steps" style="padding:0">
                <li class="rv"><div><b>Free consultation</b><span>Tell us what you need; we suggest the best approach.</span></div></li>
                <li class="rv" style="--i:1"><div><b>Fixed quote &amp; plan</b><span>A clear scope, timeline and price before work starts.</span></div></li>
                <li class="rv" style="--i:2"><div><b>Build &amp; review</b><span>You see progress at every milestone and give feedback.</span></div></li>
                <li class="rv" style="--i:3"><div><b>Launch &amp; support</b><span>We go live and keep things running smoothly.</span></div></li>
            </ol>
        </article>

        <aside class="aside">
            <div class="card side-list rv r">
                <h4>All services</h4>
                @foreach ($navServices as $s)
                    <a href="{{ $serviceUrl($s) }}" @class(['active' => $s->id == $ser_del->id])>{{ $s->name }}</a>
                @endforeach
            </div>
            <div class="card side-cta rv r" style="--i:1">
                <h3>Have a project in mind?</h3>
                <p>Get a free consultation and a fixed, written quote.</p>
                <a href="#quote" class="btn btn-primary">Get a free quote <span class="arr">→</span></a>
                @if ($phone)<a href="tel:{{ $tel }}" class="btn btn-glass" style="margin-top:10px">Call {{ $phone }}</a>@endif
            </div>
        </aside>
    </div>
</section>

@if (isset($works) && $works->count())
<section class="soft">
    <div class="wrap">
        <div class="sec-head-row">
            <div class="sec-head">
                <span class="eyebrow rv">Recent work</span>
                <h2 class="h2 rv" style="--i:1">Projects we've <span class="serif grad-text">delivered</span></h2>
            </div>
            <a href="{{ $homeUrl }}#work" class="btn btn-ghost rv">All projects <span class="arr">→</span></a>
        </div>
        <div class="grid-3">
            @foreach ($works as $k => $work)@include('site.partials.work-card', ['work' => $work, 'i' => $k])@endforeach
        </div>
    </div>
</section>
@endif

@include('site.partials.contact', ['contactId' => 'quote', 'contactSoft' => !(isset($works) && $works->count()), 'contactTitle' => 'Let\'s talk about <span class="serif grad-text">' . e($ser_del->name) . '</span>', 'contactPrefill' => 'Hi, I\'m interested in ' . $ser_del->name . '.'])
@endsection
