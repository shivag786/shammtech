{{--
    Legal page body. Expects:
      $title (HTML allowed), $date, $intro, $contactHeading,
      $sections = [ ['id','title','icon' (svg inner),'notice' (optional),'html'], ... ]
--}}
@php
    $legalLinks = [
        'privacy-policy' => 'Privacy policy',
        'terms'          => 'Terms & conditions',
        'refund-policy'  => 'Refund policy',
        'cookies-policy' => 'Cookies policy',
        'disclaimer'     => 'Disclaimer',
    ];
    $current = request()->path();
@endphp

@push('styles')
<style>
    .legal-layout{display:grid;grid-template-columns:260px minmax(0,1fr);gap:64px;align-items:start}
    .toc{position:sticky;top:100px;display:grid;gap:22px}
    .toc nav{border-left:2px solid var(--line);display:grid}
    .toc nav a{position:relative;padding:9px 0 9px 18px;font-size:14px;font-weight:600;color:var(--muted);transition:color .2s}
    .toc nav a::before{content:"";position:absolute;left:-2px;top:0;bottom:0;width:2px;background:var(--grad);transform:scaleY(0);transition:transform .3s var(--ease)}
    .toc nav a:hover{color:var(--ink)}
    .toc nav a.on{color:var(--brand)}
    .toc nav a.on::before{transform:none}
    .toc h4{font-size:12px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:10px}
    .toc .other a{display:block;padding:6px 0;font-size:14px;color:var(--ink-2)}
    .toc .other a:hover,.toc .other a.cur{color:var(--brand)}
    .legal-intro{font-size:20px;line-height:1.65;color:var(--ink);padding:28px 30px;border-radius:var(--radius);background:linear-gradient(135deg,var(--brand-50),var(--accent-50));border:1px solid var(--line)}
    .lsec{position:relative;padding:36px 0 36px 84px;border-bottom:1px solid var(--line)}
    .lsec:last-of-type{border-bottom:0}
    .lsec .num{position:absolute;left:0;top:36px;width:56px;height:56px;border-radius:16px;background:var(--grad);color:#fff;display:grid;place-items:center;box-shadow:0 12px 26px rgba(195,6,79,.25)}
    .lsec .num svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    .lsec .idx{font-size:13px;font-weight:800;color:var(--brand);letter-spacing:.12em}
    .lsec h2{font-size:28px;margin:6px 0 16px}
    .lsec .notice{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:var(--accent-50);color:#9a5c06;font-weight:700;font-size:14px;margin-bottom:14px}
    .lsec .notice::before{content:"!";width:20px;height:20px;border-radius:50%;background:#f3a530;color:#fff;display:grid;place-items:center;font-size:12px;font-weight:800}
    .pills{display:grid;gap:10px;margin-top:16px}
    .pills div{display:flex;gap:12px;align-items:center;padding:14px 16px;border:1px solid var(--line);border-radius:14px;background:#fff}
    .pills i{width:10px;height:10px;border-radius:50%;background:var(--grad);flex:none}
    .legal-contact{margin-top:40px;background:var(--night);color:#cfc8d6;border-radius:24px;padding:36px;position:relative;overflow:hidden;isolation:isolate}
    .legal-contact::after{content:"";position:absolute;width:380px;height:380px;right:-140px;top:-160px;border-radius:50%;background:radial-gradient(closest-side,rgba(195,6,79,.6),transparent);z-index:-1;animation:drift 12s ease-in-out infinite alternate}
    .legal-contact h3{color:#fff;font-size:24px}
    .legal-contact .row{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:22px}
    .legal-contact a.box{display:block;padding:16px 18px;border-radius:16px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);transition:background .25s,transform .25s var(--ease)}
    .legal-contact a.box:hover{background:rgba(255,255,255,.12);transform:translateY(-3px)}
    .legal-contact small{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:#8f879a;font-weight:700}
    .legal-contact b{color:#fff;font-size:15px;overflow-wrap:anywhere}
    @media (max-width:980px){ .legal-layout{grid-template-columns:1fr} .toc{position:static} .toc nav{display:none} }
    @media (max-width:600px){ .lsec{padding-left:0;padding-top:96px} .legal-contact .row{grid-template-columns:1fr} .legal-intro{font-size:18px;padding:22px} }
</style>
@endpush

<section class="page-hero">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap">
        <nav class="crumbs rv" aria-label="Breadcrumb"><a href="{{ $homeUrl }}">Home</a><span aria-hidden="true">/</span><span>Legal</span></nav>
        <span class="chip glass rv" style="--i:1">{{ $siteName }} IT Solution</span>
        <h1 class="rv" style="--i:1;margin-top:18px">{!! $title !!}</h1>
        <p class="lead rv" style="--i:2">{{ $date }}</p>
    </div>
</section>

<section>
    <div class="wrap legal-layout">
        <aside class="toc">
            <div>
                <h4>On this page</h4>
                <nav id="toc">@foreach ($sections as $s)<a href="#{{ $s['id'] }}">{{ $s['title'] }}</a>@endforeach</nav>
            </div>
            <div class="other">
                <h4>Other policies</h4>
                @foreach ($legalLinks as $path => $label)<a href="{{ url($path) }}" @class(['cur' => $current === $path])>{{ $label }}</a>@endforeach
            </div>
        </aside>
        <article>
            <p class="legal-intro rv">{{ $intro }}</p>
            @foreach ($sections as $k => $s)
                <div class="lsec rv" id="{{ $s['id'] }}">
                    <span class="num"><svg viewBox="0 0 24 24">{!! $s['icon'] !!}</svg></span>
                    <span class="idx">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2>{{ $s['title'] }}</h2>
                    @if (!empty($s['notice']))<div class="notice">{{ $s['notice'] }}</div>@endif
                    <div class="prose">{!! $s['html'] !!}</div>
                </div>
            @endforeach

            <div class="legal-contact rv s">
                <h3>{{ $contactHeading }}</h3>
                <div class="row">
                    @if ($email)<a class="box" href="mailto:{{ $email }}"><small>Email</small><b>{{ $email }}</b></a>@endif
                    @if ($phone)<a class="box" href="tel:{{ $tel }}"><small>Phone</small><b>{{ $phone }}</b></a>@endif
                    <a class="box" href="{{ url('contact-us') }}"><small>Contact us</small><b>Send a message →</b></a>
                </div>
            </div>
        </article>
    </div>
</section>

@push('scripts')
<script>
/* Highlight the section you're reading in the table of contents */
(function () {
    var links = Array.prototype.slice.call(document.querySelectorAll('#toc a'));
    if (!links.length || !('IntersectionObserver' in window)) return;
    var map = {}; links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { links.forEach(function (a) { a.classList.remove('on'); }); var a = map[e.target.id]; if (a) a.classList.add('on'); }
        });
    }, { rootMargin: '-30% 0px -60% 0px' });
    Object.keys(map).forEach(function (id) { var el = document.getElementById(id); if (el) io.observe(el); });
})();
</script>
@endpush
