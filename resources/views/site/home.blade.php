@extends('site.layout')

{{-- Preview page: keep it out of search results until it replaces the homepage at "/" --}}
@section('robots', 'noindex, nofollow')
@section('quote_link', '#contact')

@php
    $team_members = $team_members ?? collect();
    $icons = [
        '<path d="M3 5h18v12H3z"/><path d="M8 21h8M12 17v4"/>',
        '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
        '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
        '<path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z"/>',
        '<path d="M4 7h16M4 12h16M4 17h10"/>',
        '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
    ];
@endphp

@push('styles')
<style>
    /* HERO */
    .hero{background:var(--night);color:#cfc8d6;padding:170px 0 0;overflow:hidden;isolation:isolate}
    .hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}
    .hero-grid>*{min-width:0}
    .pill{display:inline-flex;align-items:center;gap:10px;padding:6px 16px 6px 6px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);font-size:14px;font-weight:600;color:#efe9f3;backdrop-filter:blur(8px)}
    .pill b{background:var(--grad);color:#fff;font-size:12px;padding:4px 10px;border-radius:999px}
    .hero h1{font-size:clamp(40px,6vw,76px);font-weight:800;color:#fff;margin:26px 0 0;line-height:1.04}
    .hero h1 .serif{font-size:1.08em}
    .rotator{display:inline-grid;vertical-align:bottom;overflow:hidden;height:1.14em;padding-right:.08em;max-width:100%}
    .rotator span{grid-area:1/1;transform:translateY(110%);opacity:0;transition:transform .7s var(--ease),opacity .7s var(--ease);white-space:nowrap;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
    .rotator span.on{transform:none;opacity:1}
    .rotator span.out{transform:translateY(-110%);opacity:0}
    .hero .lead{color:#b9b1c1;font-size:19px;max-width:560px}
    .hero-cta{display:flex;gap:12px;margin-top:36px;flex-wrap:wrap}
    .micro{margin-top:18px;font-size:14px;color:#988fa1;display:flex;gap:16px;flex-wrap:wrap}
    .micro span::before{content:"✓";color:#3ecf8e;font-weight:800;margin-right:6px}
    .stats{display:grid;grid-template-columns:repeat(3,auto);justify-content:start;gap:40px;margin-top:44px;padding-top:28px;border-top:1px solid rgba(255,255,255,.1)}
    .stats b{display:block;font-size:clamp(30px,3.4vw,42px);font-weight:800;line-height:1;color:#fff;font-variant-numeric:tabular-nums}
    .stats b em{font-style:normal;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
    .stats span{font-size:13px;color:#988fa1;font-weight:500}
    .stage{position:relative;height:520px;perspective:1400px}
    .stage-in{position:absolute;inset:0;transform-style:preserve-3d;transition:transform .2s ease-out}
    .browser{position:absolute;inset:20px 70px 70px 0;background:#fff;border-radius:20px;box-shadow:0 40px 100px rgba(0,0,0,.55);overflow:hidden}
    .browser-bar{display:flex;align-items:center;gap:6px;padding:12px 14px;border-bottom:1px solid var(--line);background:var(--bg-soft)}
    .browser-bar i{width:10px;height:10px;border-radius:50%}
    .browser-bar i:nth-child(1){background:#ff6b6b}.browser-bar i:nth-child(2){background:#ffc14d}.browser-bar i:nth-child(3){background:#3ecf8e}
    .url{margin-left:12px;flex:1;background:#fff;border:1px solid var(--line);border-radius:8px;font-size:12px;color:var(--muted);padding:5px 10px;display:flex;gap:6px;align-items:center}
    .url::before{content:"🔒";font-size:10px}
    .site-mock{padding:22px}
    .site-nav{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
    .site-logo{width:74px;height:12px;border-radius:6px;background:var(--ink)}
    .site-links{display:flex;gap:8px}.site-links i{width:34px;height:8px;border-radius:4px;background:#e7e2ea}
    .site-hero{display:grid;grid-template-columns:1.2fr 1fr;gap:18px;align-items:center}
    .bar{height:12px;border-radius:6px;background:#e7e2ea;margin-bottom:9px;transform-origin:0 50%;animation:grow 1.2s var(--ease) both}
    .bar.t{height:18px;background:var(--ink);width:92%}.bar.t2{height:18px;background:var(--ink);width:62%;margin-bottom:14px;animation-delay:.15s}
    .bar.s{width:82%;animation-delay:.3s}.bar.s2{width:56%;animation-delay:.4s}
    @keyframes grow{from{transform:scaleX(0)}}
    .site-btn{display:inline-block;margin-top:8px;width:92px;height:28px;border-radius:999px;background:var(--grad);animation:pop .6s .7s var(--ease) both}
    @keyframes pop{from{transform:scale(0)}}
    .site-img{aspect-ratio:1/1;border-radius:16px;background:var(--grad);background-size:200% 200%;animation:pan 6s ease-in-out infinite alternate;position:relative;overflow:hidden}
    .site-img::after{content:"";position:absolute;width:60%;height:60%;border-radius:50%;background:rgba(255,255,255,.25);right:-15%;bottom:-15%}
    @keyframes pan{to{background-position:100% 100%}}
    .site-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:22px}
    .site-cards div{height:64px;border-radius:12px;background:var(--bg-soft);border:1px solid var(--line);animation:pop .6s var(--ease) both}
    .site-cards div:nth-child(1){animation-delay:.9s}.site-cards div:nth-child(2){animation-delay:1s}.site-cards div:nth-child(3){animation-delay:1.1s}
    .phone{position:absolute;right:0;bottom:0;width:200px;background:#1b1520;border-radius:32px;padding:9px;box-shadow:0 40px 90px rgba(0,0,0,.6);transform:translateZ(80px);animation:float 6s ease-in-out infinite}
    @keyframes float{50%{translate:0 -14px}}
    .phone-in{background:#fff;border-radius:24px;overflow:hidden;height:380px;display:flex;flex-direction:column}
    .phone-top{background:var(--grad);color:#fff;padding:20px 14px 16px;font-size:12px}
    .phone-top b{display:block;font-size:16px;margin-top:2px}
    .phone-body{padding:12px;display:flex;flex-direction:column;gap:8px;flex:1}
    .p-card{border:1px solid var(--line);border-radius:12px;padding:10px;display:flex;gap:10px;align-items:center;font-size:11px;color:var(--muted);animation:slideIn .6s var(--ease) both}
    .p-card:nth-child(1){animation-delay:1.2s}.p-card:nth-child(2){animation-delay:1.4s}.p-card:nth-child(3){animation-delay:1.6s}
    @keyframes slideIn{from{opacity:0;transform:translateX(20px)}}
    .p-card i{width:30px;height:30px;border-radius:9px;background:var(--accent-50);flex:none;display:grid;place-items:center;font-style:normal;font-size:14px}
    .p-card:nth-child(2) i{background:var(--brand-50)}.p-card:nth-child(3) i{background:var(--ok-50)}
    .p-card b{display:block;color:var(--ink);font-size:12px}
    .p-btn{margin-top:auto;background:var(--ink);color:#fff;text-align:center;font-size:12px;font-weight:700;border-radius:10px;padding:11px}
    .float{position:absolute;background:rgba(255,255,255,.96);border-radius:16px;box-shadow:0 20px 50px rgba(0,0,0,.35);padding:11px 15px;font-size:13px;font-weight:700;color:var(--ink);display:flex;align-items:center;gap:10px;animation:float 7s ease-in-out infinite}
    .float .dot{width:32px;height:32px;border-radius:50%;display:grid;place-items:center;font-size:15px}
    .float small{display:block;font-weight:500;color:var(--muted);font-size:11px}
    .float.f1{left:-28px;bottom:110px;transform:translateZ(120px);animation-delay:-2s}.float.f1 .dot{background:var(--ok-50);color:var(--ok)}
    .float.f2{right:150px;top:-6px;transform:translateZ(140px);animation-delay:-4s}.float.f2 .dot{background:var(--accent-50);color:#9a5c06}
    .float.f3{right:-18px;top:150px;transform:translateZ(100px);animation-delay:-1s}.float.f3 .dot{background:var(--brand-50);color:var(--brand)}

    /* Marquees */
    .marquee{overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
    .marquee-track{display:flex;gap:14px;width:max-content;animation:scroll var(--dur,40s) linear infinite}
    .marquee.rev .marquee-track{animation-direction:reverse}
    .marquee:hover .marquee-track{animation-play-state:paused}
    @keyframes scroll{to{transform:translateX(-50%)}}
    .hero-marquee{margin-top:90px;padding:22px 0;border-top:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.02)}
    .hero-marquee span{display:inline-flex;align-items:center;gap:14px;font-weight:700;font-size:18px;color:rgba(255,255,255,.6);white-space:nowrap;padding-right:14px}
    .hero-marquee span::after{content:"✦";color:var(--accent);font-size:14px}
    .clients{padding:80px 0}
    .clients .label{text-align:center;font-weight:700;font-size:13px;color:var(--muted);text-transform:uppercase;letter-spacing:.14em;margin-bottom:34px}
    .logo-chip{display:grid;place-items:center;width:180px;height:88px;padding:14px 18px;border-radius:18px;background:#fff;border:1px solid var(--line);flex:none;transition:transform .3s var(--ease),box-shadow .3s}
    .logo-chip:hover{transform:translateY(-4px);box-shadow:var(--shadow)}
    .logo-chip img{max-height:54px;max-width:100%;width:auto;object-fit:contain;filter:grayscale(1);opacity:.7;transition:filter .3s,opacity .3s}
    .logo-chip:hover img{filter:none;opacity:1}
    .clients .marquee+.marquee{margin-top:16px}

    /* Services */
    .svc .num{position:absolute;top:22px;right:24px;font-weight:800;font-size:14px;color:#d8d1dd}
    .svc:hover{box-shadow:var(--shadow-lg);border-color:transparent}
    .svc-img{margin:22px -26px -26px;height:170px;overflow:hidden;background:linear-gradient(135deg,var(--brand-50),var(--accent-50))}
    .svc-img img{width:100%;height:100%;object-fit:cover;transition:transform .8s var(--ease)}
    .svc:hover .svc-img img{transform:scale(1.07)}
    .svc:hover .ico{transform:rotate(-8deg) scale(1.08)}
    .ico.big{width:56px;height:56px;border-radius:16px}

    /* Process */
    .steps{position:relative;display:grid;grid-template-columns:repeat(3,1fr);gap:26px}
    .steps-line{position:absolute;top:38px;left:16%;right:16%;height:2px;background:var(--line);overflow:hidden}
    .steps-line i{position:absolute;inset:0;background:var(--grad);transform-origin:0 50%;transform:scaleX(var(--p,0));transition:transform .2s linear}
    .step{position:relative;text-align:center;padding:0 10px}
    .step .dot{position:relative;z-index:1;width:76px;height:76px;margin:0 auto 26px;border-radius:50%;background:#fff;border:2px solid var(--line);display:grid;place-items:center;font-weight:800;font-size:22px;color:var(--muted);transition:all .6s var(--ease)}
    .step.lit .dot{border-color:transparent;background:var(--grad);color:#fff;box-shadow:0 14px 34px rgba(195,6,79,.35);transform:scale(1.06)}
    .step h3{font-size:22px;margin-bottom:10px}
    .step p{color:var(--muted);max-width:320px;margin:0 auto}

    /* Split features */
    .split{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center}
    .split.rev .split-text{order:2}
    .split-cta{display:flex;gap:12px;flex-wrap:wrap;margin-top:32px}
    .panel{position:relative;background:#fff;border:1px solid var(--line);border-radius:24px;box-shadow:var(--shadow-lg);padding:24px}
    .panel::after{content:"";position:absolute;inset:-1px;border-radius:25px;padding:1px;background:var(--grad);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;opacity:.5;pointer-events:none}
    .panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
    .panel-head b{color:var(--ink);font-size:15px}
    .sample{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);background:#f1eef3;padding:3px 8px;border-radius:6px}
    .kanban{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .col{background:var(--bg-soft);border-radius:14px;padding:10px}
    .col h4{font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;display:flex;justify-content:space-between;margin:2px 4px 10px}
    .task{background:#fff;border:1px solid var(--line);border-radius:10px;padding:10px;margin-bottom:8px;font-size:13px;font-weight:600;color:var(--ink);opacity:0;transform:translateY(12px);transition:opacity .5s var(--ease),transform .5s var(--ease);transition-delay:calc(var(--i,0) * 140ms + 200ms)}
    .in .task{opacity:1;transform:none}
    .task small{display:block;margin-top:6px}
    .deploy{margin-top:16px;background:var(--night);color:#e9e5ec;border-radius:14px;padding:14px;font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:12.5px}
    .deploy-row{display:flex;justify-content:space-between;gap:10px}
    .deploy .ok{color:#3ecf8e;font-weight:700;opacity:0;transition:opacity .4s 2.2s}
    .in .deploy .ok{opacity:1}
    .deploy-bar{margin-top:10px;height:6px;border-radius:6px;background:rgba(255,255,255,.1);overflow:hidden}
    .deploy-bar i{display:block;height:100%;width:100%;background:linear-gradient(90deg,#3ecf8e,#a3f7cf);transform-origin:0 50%;transform:scaleX(0);transition:transform 1.8s .4s var(--ease)}
    .in .deploy-bar i{transform:scaleX(1)}
    .chart{display:flex;align-items:flex-end;gap:9px;height:170px;padding:8px 4px 0;border-bottom:1px solid var(--line)}
    .chart i{flex:1;height:var(--h);border-radius:9px 9px 0 0;background:var(--brand-100);transform-origin:50% 100%;transform:scaleY(0);transition:transform 1s var(--ease);transition-delay:calc(var(--i,0) * 90ms)}
    .chart i:nth-last-child(-n+2){background:var(--grad)}
    .in .chart i{transform:none}
    .chart-x{display:flex;gap:9px;font-size:11px;color:var(--muted);padding:6px 4px 0}
    .chart-x span{flex:1;text-align:center}
    .kw{margin-top:18px;display:grid;gap:8px}
    .kw div{display:flex;justify-content:space-between;align-items:center;padding:11px 13px;border:1px solid var(--line);border-radius:12px;font-size:13.5px;font-weight:600;color:var(--ink)}
    .kw em{font-style:normal;font-size:12px;font-weight:800;color:var(--ok)}

    /* Portfolio filter */
    .tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:36px}
    .tab{font:inherit;font-weight:600;font-size:14px;padding:10px 18px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink-2);cursor:pointer;transition:all .25s}
    .tab:hover{border-color:var(--ink)}
    .tab[aria-selected="true"]{background:var(--ink);color:#fff;border-color:var(--ink)}
    .work{transition:transform .5s var(--ease),opacity .4s,box-shadow .4s}
    .work.hide{opacity:0;transform:scale(.92)}
    .work[hidden]{display:none}
    .work:hover{box-shadow:var(--shadow-lg);border-color:transparent}

    /* Bento */
    .bento{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
    .bento .card.big{grid-column:span 2;background:var(--night);border-color:transparent;color:#bdb5c5}
    .bento .card.big h3{color:#fff;font-size:28px;margin-top:0}
    .bento .card.big p{color:#bdb5c5;font-size:16px;max-width:520px}
    .bento .card.big::after{content:"";position:absolute;width:420px;height:420px;right:-120px;top:-140px;border-radius:50%;background:radial-gradient(closest-side,rgba(195,6,79,.6),transparent);animation:drift 14s ease-in-out infinite alternate}
    .bento .card.big .ticks li{color:#e7e1ec}
    .bento .card.big .ticks li::before{background:rgba(255,255,255,.1);color:var(--accent)}
    .bento .card:nth-child(odd) .ico{background:var(--accent-50);color:#9a5c06}

    /* Team */
    .team{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
    .member{text-align:center;padding:30px 22px}
    .member:hover{box-shadow:var(--shadow-lg);border-color:transparent}
    .avatar-xl{position:relative;width:120px;height:120px;margin:0 auto 20px;border-radius:50%;padding:4px;background:var(--grad)}
    .avatar-xl .av-in{width:100%;height:100%;border-radius:50%;overflow:hidden;background:var(--night-2);display:grid;place-items:center;color:#fff;font-weight:800;font-size:34px;border:4px solid #fff}
    .avatar-xl img{width:100%;height:100%;object-fit:cover}
    .avatar-xl::after{content:"";position:absolute;inset:-6px;border-radius:50%;border:2px dashed rgba(195,6,79,.35);animation:spin 18s linear infinite;opacity:0;transition:opacity .4s}
    .member:hover .avatar-xl::after{opacity:1}
    @keyframes spin{to{transform:rotate(360deg)}}
    .member h3{font-size:18px;margin:0}
    .member .role{display:inline-block;margin-top:8px}
    .member p{margin-top:14px;font-size:14px}
    .member .soc{display:flex;gap:8px;justify-content:center;margin-top:16px}
    .member .soc a{width:34px;height:34px;border-radius:50%;border:1px solid var(--line);display:grid;place-items:center;font-size:11px;font-weight:800;color:var(--ink-2);transition:all .25s}
    .member .soc a:hover{background:var(--brand);border-color:var(--brand);color:#fff}

    /* Testimonials */
    .tst-wrap{display:grid;gap:18px}
    .tst{flex:none;width:400px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px;display:flex;flex-direction:column;margin:0}
    .tst .stars-row{color:var(--accent);letter-spacing:3px;font-size:16px}
    .tst blockquote{margin:14px 0 22px;color:var(--ink-2);font-size:16px;flex:1}
    .who{display:flex;align-items:center;gap:12px}
    .avatar{position:relative;width:46px;height:46px;border-radius:50%;background:var(--grad);color:#fff;display:grid;place-items:center;font-weight:800;flex:none;overflow:hidden}
    .avatar img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
    .who b{display:block;color:var(--ink)}
    .who small{color:var(--muted)}

    /* FAQ */
    .faq{display:grid;grid-template-columns:.8fr 1.2fr;gap:64px;align-items:start}
    .faq-list details{border:1px solid var(--line);border-radius:16px;background:#fff;margin-bottom:12px;transition:box-shadow .3s,border-color .3s;overflow:hidden}
    .faq-list details[open]{box-shadow:var(--shadow);border-color:transparent}
    .faq-list summary{list-style:none;cursor:pointer;padding:20px 24px;font-weight:700;color:var(--ink);display:flex;justify-content:space-between;gap:16px;align-items:center}
    .faq-list summary::-webkit-details-marker{display:none}
    .faq-list summary::after{content:"+";width:30px;height:30px;flex:none;border-radius:50%;background:var(--brand-50);color:var(--brand);display:grid;place-items:center;font-size:20px;font-weight:500;transition:transform .3s var(--ease),background .3s,color .3s}
    .faq-list details[open] summary::after{transform:rotate(135deg);background:var(--brand);color:#fff}
    .faq-list .ans p{padding:0 24px 22px;color:var(--muted)}

    @media (max-width:1080px){ .team{grid-template-columns:repeat(2,1fr)} }
    @media (max-width:900px){
        .hero{padding-top:130px}
        .hero-grid,.split,.faq{grid-template-columns:1fr;gap:48px}
        .split.rev .split-text{order:0}
        .bento{grid-template-columns:1fr 1fr}
        .bento .card.big{grid-column:1 / -1}
        .steps{grid-template-columns:1fr;gap:40px}
        .steps-line{display:none}
        .stage{max-width:560px;width:100%;margin:0 auto}
    }
    @media (max-width:600px){
        .bento,.team{grid-template-columns:1fr}
        .stats{grid-template-columns:repeat(3,1fr);gap:16px}
        .stage{height:420px}
        .browser{inset:10px 40px 70px 0}
        .phone{width:150px}.phone-in{height:290px}
        .float.f2,.float.f3{display:none}
        .float.f1{left:-6px;bottom:30px}
        .site-cards{display:none}
        .kanban{grid-template-columns:1fr 1fr}.kanban .col:last-child{display:none}
        .tst{width:300px}
        .hero-cta .btn{flex:1}
        .logo-chip{width:140px;height:72px}
    }
    @media (prefers-reduced-motion:reduce){
        .task,.chart i,.deploy-bar i{opacity:1!important;transform:none!important}
        .rotator span{transform:none;opacity:0}.rotator span.on{opacity:1}
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero" id="top">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap hero-grid">
        <div>
            <span class="pill rv"><b>{{ $siteName }}</b> Web · Apps · Marketing studio</span>
            <h1 class="rv" style="--i:1">
                We build
                <span class="rotator" id="rotator" aria-hidden="true"><span class="on">websites</span><span>mobile apps</span><span>online stores</span><span>brands</span><span>software</span></span>
                <span class="sr-only">websites, mobile apps, online stores, brands and software</span>
                <br>that <span class="serif">grow</span> your business.
            </h1>
            <p class="lead rv" style="--i:2">Design, development and digital marketing under one roof. We turn your idea into a fast, beautiful product, then help the right customers find it.</p>
            <div class="hero-cta rv" style="--i:3">
                <a href="#contact" class="btn btn-primary">Start your project <span class="arr">→</span></a>
                <a href="#work" class="btn btn-glass">See our work</a>
            </div>
            <div class="micro rv" style="--i:4"><span>Free consultation</span><span>Fixed, clear quote</span><span>Support after launch</span></div>
            @if (count($stats))
                <div class="stats rv" style="--i:5">
                    @foreach ($stats as $label => $n)<div><b><span class="count" data-to="{{ (int) $n }}">0</span><em>+</em></b><span>{{ $label }}</span></div>@endforeach
                </div>
            @endif
        </div>
        <div class="stage rv r" style="--i:2" id="stage" aria-hidden="true">
            <div class="stage-in" id="stageIn">
                <div class="browser">
                    <div class="browser-bar"><i></i><i></i><i></i><div class="url">yourbusiness.com</div></div>
                    <div class="site-mock">
                        <div class="site-nav"><div class="site-logo"></div><div class="site-links"><i></i><i></i><i></i></div></div>
                        <div class="site-hero">
                            <div><div class="bar t"></div><div class="bar t2"></div><div class="bar s"></div><div class="bar s2"></div><span class="site-btn"></span></div>
                            <div class="site-img"></div>
                        </div>
                        <div class="site-cards"><div></div><div></div><div></div></div>
                    </div>
                </div>
                <div class="phone"><div class="phone-in">
                    <div class="phone-top">Good morning 👋<b>Your app</b></div>
                    <div class="phone-body">
                        <div class="p-card"><i>🛍️</i><div><b>New order</b>2 items · Paid</div></div>
                        <div class="p-card"><i>📅</i><div><b>Booking confirmed</b>Tomorrow, 11:00</div></div>
                        <div class="p-card"><i>💬</i><div><b>New review</b>“Super fast delivery!”</div></div>
                        <div class="p-btn">Shop now</div>
                    </div>
                </div></div>
                <div class="float f1"><span class="dot">✓</span><div>Website launched<small>Live on your domain</small></div></div>
                <div class="float f2"><span class="dot">⚡</span><div>Loads in a blink<small>Built for speed</small></div></div>
                <div class="float f3"><span class="dot">↗</span><div>More enquiries<small>SEO + marketing</small></div></div>
            </div>
        </div>
    </div>
    <div class="hero-marquee marquee" style="--dur:45s" aria-hidden="true">
        <div class="marquee-track">
            @for ($r = 0; $r < 2; $r++)
                @foreach ($our_services as $s)<span>{{ $s->name }}</span>@endforeach
                <span>UI / UX design</span><span>E-commerce</span><span>SEO</span><span>Mobile apps</span><span>Branding</span>
            @endfor
        </div>
    </div>
</section>

{{-- CLIENTS --}}
@if ($our_client->count())
@php $half = (int) ceil($our_client->count() / 2); $rows = $our_client->count() > 6 ? [$our_client->take($half), $our_client->slice($half)] : [$our_client]; @endphp
<section class="clients">
    <p class="label rv">Trusted by {{ isset($stats['Happy clients']) ? $stats['Happy clients'] . '+' : 'growing' }} businesses</p>
    @foreach ($rows as $ri => $row)
        <div class="marquee {{ $ri ? 'rev' : '' }}" style="--dur:{{ 30 + $ri * 8 }}s">
            <div class="marquee-track">
                @for ($r = 0; $r < 4; $r++)
                    @foreach ($row as $cl)
                        <div class="logo-chip" @if($r) aria-hidden="true" @endif><img src="{{ url('/') }}/{{ $cl->logo_img }}" alt="{{ $r ? '' : ($cl->alt ?: $cl->name) }}" loading="lazy" onerror="this.parentNode.remove()"></div>
                    @endforeach
                @endfor
            </div>
        </div>
    @endforeach
</section>
@endif

{{-- SERVICES --}}
<section class="soft" id="services">
    <div class="wrap">
        <div class="sec-head-row">
            <div class="sec-head">
                <span class="eyebrow rv">What we do</span>
                <h2 class="h2 rv" style="--i:1">Everything your business needs online, <span class="serif grad-text">from one team</span></h2>
                <p class="lead rv" style="--i:2">Design, development and marketing that work together, so you never have to juggle three agencies.</p>
            </div>
            <a href="#contact" class="btn btn-ghost rv" style="--i:3">Talk to an expert <span class="arr">→</span></a>
        </div>
        <div class="grid-3">
            @foreach ($our_services as $k => $s)
                <a href="{{ $serviceUrl($s) }}" class="card svc spot tilt rv" style="--i:{{ $k % 3 }}">
                    <span class="num">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="ico grad big"><svg viewBox="0 0 24 24">{!! $icons[$k % count($icons)] !!}</svg></span>
                    <h3>{{ $s->name }}</h3>
                    <p>{{ $clean($s->descr ?? '', 120) }}</p>
                    <span class="link-arrow">Learn more</span>
                    @if (!empty($s->img))<div class="svc-img"><img src="{{ url('/') }}/{{ $s->img }}" alt="" loading="lazy" onerror="this.parentNode.remove()"></div>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- PROCESS --}}
<section id="process">
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow rv">How we work</span>
            <h2 class="h2 rv" style="--i:1">From first call to <span class="serif grad-text">launch day</span></h2>
            <p class="lead rv" style="--i:2">A clear process, regular updates and no surprises along the way.</p>
        </div>
        <div class="steps" id="steps">
            <div class="steps-line"><i id="stepsLine"></i></div>
            <div class="step rv" style="--i:0"><div class="dot">01</div><h3>Discover &amp; plan</h3><p>We learn your goals and customers, then send a clear scope, timeline and fixed quote.</p></div>
            <div class="step rv" style="--i:1"><div class="dot">02</div><h3>Design &amp; build</h3><p>You approve the designs first. Then we build, test and share progress at every milestone.</p></div>
            <div class="step rv" style="--i:2"><div class="dot">03</div><h3>Launch &amp; grow</h3><p>We go live, set up SEO and analytics, and keep supporting you long after launch.</p></div>
        </div>
    </div>
</section>

{{-- DEVELOPMENT --}}
<section class="soft">
    <div class="wrap split">
        <div class="split-text">
            <span class="eyebrow rv">Web &amp; app development</span>
            <h2 class="h2 rv" style="--i:1">Built to load fast and <span class="serif grad-text">sell more</span></h2>
            <p class="lead rv" style="--i:2">Business websites, online stores, portals and Android/iOS apps, designed mobile-first and built to grow with you.</p>
            <ul class="ticks rv" style="--i:3">
                <li>Custom designs that match your brand, not a reused template</li>
                <li>Easy admin panel, so you can update content yourself</li>
                <li>Secure, fast and tested on every screen size</li>
            </ul>
            <div class="split-cta rv" style="--i:4"><a href="#contact" class="btn btn-primary">Start your project <span class="arr">→</span></a><a href="#work" class="btn btn-ghost">Recent projects</a></div>
        </div>
        <div class="panel rv r" aria-hidden="true">
            <div class="panel-head"><b>Project board</b><span class="sample">Sample</span></div>
            <div class="kanban">
                <div class="col"><h4>Design <span>2</span></h4>
                    <div class="task" style="--i:0">Home page layout<small><span class="chip amber">In review</span></small></div>
                    <div class="task" style="--i:1">Brand colours<small><span class="chip ok">Approved</span></small></div></div>
                <div class="col"><h4>Build <span>2</span></h4>
                    <div class="task" style="--i:2">Product catalogue<small><span class="chip">In progress</span></small></div>
                    <div class="task" style="--i:3">Payment gateway<small><span class="chip">In progress</span></small></div></div>
                <div class="col"><h4>Live <span>1</span></h4>
                    <div class="task" style="--i:4">Contact form<small><span class="chip ok">Done</span></small></div></div>
            </div>
            <div class="deploy"><div class="deploy-row"><span>$ deploy → production</span><span class="ok">✓ success</span></div><div class="deploy-bar"><i></i></div></div>
        </div>
    </div>
</section>

{{-- SEO --}}
<section>
    <div class="wrap split rev">
        <div class="split-text">
            <span class="eyebrow rv">SEO &amp; digital marketing</span>
            <h2 class="h2 rv" style="--i:1">Get found by customers <span class="serif grad-text">already searching</span></h2>
            <p class="lead rv" style="--i:2">A great website only pays off when people see it. We improve your rankings, run campaigns and report what's working.</p>
            <ul class="ticks rv" style="--i:3">
                <li>On-page SEO, technical fixes and local search</li>
                <li>Social media and paid campaigns aimed at real leads</li>
                <li>Simple monthly reports on traffic, rankings and enquiries</li>
            </ul>
            <div class="split-cta rv" style="--i:4"><a href="#contact" class="btn btn-primary">Get a free SEO check <span class="arr">→</span></a></div>
        </div>
        <div class="panel rv l" aria-hidden="true">
            <div class="panel-head"><b>Organic visitors</b><span class="sample">Sample</span></div>
            <div class="chart">@foreach ([22, 30, 34, 45, 52, 64, 78, 96] as $i => $h)<i style="--h:{{ $h }}%;--i:{{ $i }}"></i>@endforeach</div>
            <div class="chart-x">@for ($m = 1; $m <= 8; $m++)<span>M{{ $m }}</span>@endfor</div>
            <div class="kw"><div>“best bakery near me” <em>▲ #3</em></div><div>“custom cakes online” <em>▲ #5</em></div><div>“birthday cake delivery” <em>▲ #8</em></div></div>
        </div>
    </div>
</section>

{{-- PORTFOLIO --}}
@if ($worksByCategory->count())
<section class="soft" id="work">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow rv">Our work</span>
            <h2 class="h2 rv" style="--i:1">Projects we're <span class="serif grad-text">proud of</span></h2>
            <p class="lead rv" style="--i:2">Websites, apps and campaigns we've delivered for real businesses.</p>
        </div>
        @if ($worksByCategory->count() > 1)
            <div class="tabs rv" role="tablist" aria-label="Filter projects">
                <button class="tab" role="tab" aria-selected="true" data-filter="all">All</button>
                @foreach ($worksByCategory as $cat => $w)<button class="tab" role="tab" aria-selected="false" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }} <small>({{ $w->count() }})</small></button>@endforeach
            </div>
        @endif
        <div class="grid-3" id="works">
            @php $wi = 0; @endphp
            @foreach ($worksByCategory as $cat => $works)
                @foreach ($works as $work)
                    @include('site.partials.work-card', ['work' => $work, 'cat' => $cat, 'i' => $wi++ % 3])
                @endforeach
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- WHY US --}}
<section>
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow rv">Why {{ $siteName }}</span>
            <h2 class="h2 rv" style="--i:1">A partner you can rely on, <span class="serif grad-text">before and after launch</span></h2>
        </div>
        <div class="bento">
            <div class="card big rv s">
                <h3>One team. Zero hand-offs.</h3>
                <p style="margin-top:12px">Strategy, design, development and marketing sit together, so your project moves faster and nothing gets lost in between.</p>
                <ul class="ticks"><li>Fixed, written quote before any work starts</li><li>You own your website, domain and content</li><li>Support and maintenance after go-live</li></ul>
            </div>
            <div class="card spot lift rv" style="--i:1"><span class="ico"><svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg></span><h3>Mobile-first</h3><p>Designed for phones first, where most of your visitors are.</p></div>
            <div class="card spot lift rv" style="--i:0"><span class="ico"><svg viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><h3>Fast loading</h3><p>Optimised images and clean code, so pages open quickly and rank better.</p></div>
            <div class="card spot lift rv" style="--i:1"><span class="ico"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span><h3>SEO-ready</h3><p>Proper structure, meta tags and speed from day one.</p></div>
            <div class="card spot lift rv" style="--i:2"><span class="ico"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span><h3>Secure by default</h3><p>SSL, secure forms and regular updates keep your site safe.</p></div>
        </div>
    </div>
</section>

{{-- TEAM --}}
@if ($team_members->count())
<section class="soft" id="team">
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow rv">Our team</span>
            <h2 class="h2 rv" style="--i:1">The people behind <span class="serif grad-text">your project</span></h2>
            <p class="lead rv" style="--i:2">Designers, developers and marketers who answer your calls and know your project by name.</p>
        </div>
        <div class="team">
            @foreach ($team_members as $k => $m)
                @php $mi = preg_replace('/[^A-Za-z]/', '', $m->initials ?: $initials($m->name)); $ms = array_filter(['in' => $ext($m->linkedin ?? ''), 'X' => $ext($m->twitter ?? ''), 'IG' => $ext($m->instagram ?? '')]); @endphp
                <div class="card member spot rv" style="--i:{{ $k % 4 }}">
                    <div class="avatar-xl"><div class="av-in">
                        @if (!empty($m->photo))<img src="{{ asset($m->photo) }}" alt="{{ $m->name }}" loading="lazy" onerror="this.replaceWith(document.createTextNode('{{ $mi }}'))">@else{{ $mi }}@endif
                    </div></div>
                    <h3>{{ $m->name }}</h3>
                    <span class="chip role">{{ $m->designation }}</span>
                    @if (!empty($m->bio))<p>{{ $clean($m->bio, 110) }}</p>@endif
                    @if (count($ms) || !empty($m->email))
                        <div class="soc">
                            @foreach ($ms as $lbl => $href)<a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ $m->name }} on {{ $lbl }}">{{ $lbl }}</a>@endforeach
                            @if (!empty($m->email))<a href="mailto:{{ $m->email }}" aria-label="Email {{ $m->name }}">@</a>@endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
@if ($testinomials->count())
@php $tRows = $testinomials->count() > 4 ? [$testinomials->values(), $testinomials->reverse()->values()] : [$testinomials->values()]; @endphp
<section id="reviews" style="overflow:hidden">
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow rv">Testimonials</span>
            <h2 class="h2 rv" style="--i:1">Loved by our <span class="serif grad-text">clients</span></h2>
        </div>
    </div>
    <div class="tst-wrap">
        @foreach ($tRows as $ri => $row)
            <div class="marquee {{ $ri ? 'rev' : '' }}" style="--dur:{{ max(30, $row->count() * 9) }}s">
                <div class="marquee-track">
                    @for ($r = 0; $r < 2; $r++)
                        @foreach ($row as $t)
                            <figure class="tst" @if($r || $ri) aria-hidden="true" @endif>
                                <div class="stars-row" aria-label="5 out of 5">★★★★★</div>
                                <blockquote>“{{ $clean($t->descr, 220) }}”</blockquote>
                                <figcaption class="who">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}@if (!empty($t->img))<img src="{{ url('/') }}/{{ $t->img }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
                                    <span><b>{{ $t->name }}</b><small>{{ $t->designation }}</small></span>
                                </figcaption>
                            </figure>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- FAQ --}}
<section class="soft" id="faq">
    <div class="wrap faq">
        <div>
            <span class="eyebrow rv">FAQ</span>
            <h2 class="h2 rv" style="--i:1">Questions? <span class="serif grad-text">Answers.</span></h2>
            <p class="lead rv" style="--i:2">Can't find what you're looking for? Call us or send a message and we'll get back to you.</p>
            <div class="split-cta rv" style="--i:3">
                <a href="#contact" class="btn btn-primary">Contact us <span class="arr">→</span></a>
                @if ($phone)<a href="tel:{{ $tel }}" class="btn btn-ghost">Call {{ $phone }}</a>@endif
            </div>
        </div>
        <div class="faq-list">
            @foreach ([
                ['How much does a website cost?', 'It depends on the number of pages, features and integrations you need. After a short free call we send a fixed, written quote, so you know the full price before we start.'],
                ['How long does it take to build?', "A simple business website usually takes a few weeks. Online stores, portals and mobile apps take longer. You'll get a timeline with clear milestones in your quote."],
                ['Do you build mobile apps as well?', 'Yes. We build Android and iOS apps, plus the web admin panels and APIs behind them.'],
                ['Will my website be SEO-friendly?', 'Yes. Every site we build has clean structure, meta tags, fast loading and mobile-friendly design. We also offer ongoing SEO if you want to climb further.'],
                ['Can you redesign my existing website?', 'Yes. We can refresh the design, move it to a faster platform and protect your existing content and search rankings during the switch.'],
                ['Do you provide support after launch?', 'Yes. We offer maintenance for updates, backups, security fixes and content changes, so your site keeps running smoothly.'],
            ] as $qi => [$q, $a])
                <details class="rv" style="--i:{{ $qi }}" @if($qi === 0) open @endif><summary>{{ $q }}</summary><div class="ans"><p>{{ $a }}</p></div></details>
            @endforeach
        </div>
    </div>
</section>

@include('site.partials.contact')
@endsection

@push('scripts')
<script>
(function () {
    var S = window.Site, $ = S.$, $$ = S.$$;

    /* Rotating headline word */
    var rot = $('#rotator');
    if (rot && !S.reduce) {
        var words = $$('span', rot), idx = 0;
        setInterval(function () {
            var cur = words[idx]; idx = (idx + 1) % words.length; var nxt = words[idx];
            cur.classList.remove('on'); cur.classList.add('out');
            nxt.classList.remove('out'); nxt.classList.add('on');
            setTimeout(function () { cur.classList.remove('out'); }, 700);
        }, 2400);
    }

    /* Hero 3D parallax */
    var stageIn = $('#stageIn'), hero = $('.hero');
    if (stageIn && S.finePointer && !S.reduce) {
        hero.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
            stageIn.style.transform = 'rotateY(' + (x * 14) + 'deg) rotateX(' + (-y * 10) + 'deg)';
        });
        hero.addEventListener('mouseleave', function () { stageIn.style.transform = ''; });
    }

    /* Process line fills as you scroll */
    var steps = $('#steps'), line = $('#stepsLine');
    if (steps && line) {
        S.onScroll(function () {
            var r = steps.getBoundingClientRect(), t = Math.min(1, Math.max(0, (innerHeight * .75 - r.top) / (r.height + innerHeight * .2)));
            line.style.setProperty('--p', t.toFixed(3));
            $$('.step', steps).forEach(function (s, i) { s.classList.toggle('lit', t >= i * 0.45); });
        });
    }

    /* Portfolio filter */
    var tabs = $$('.tab');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
            var f = t.getAttribute('data-filter');
            $$('#works .work').forEach(function (w) {
                var show = f === 'all' || w.getAttribute('data-cat') === f;
                if (show) { w.hidden = false; requestAnimationFrame(function () { w.classList.remove('hide'); }); }
                else { w.classList.add('hide'); setTimeout(function () { if (w.classList.contains('hide')) w.hidden = true; }, S.reduce ? 0 : 400); }
            });
        });
    });
})();
</script>
@endpush
