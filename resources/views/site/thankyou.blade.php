@extends('site.layout')

@section('title', 'Payment successful – ' . $siteName)
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    .ty{min-height:100vh;display:grid;place-items:center;padding:140px 0 90px;background:var(--night);color:#cfc8d6;overflow:hidden;isolation:isolate;text-align:center}
    .ty-card{position:relative;max-width:620px;margin:0 auto;padding:48px 40px;border-radius:30px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);backdrop-filter:blur(16px);box-shadow:0 40px 120px rgba(0,0,0,.45)}
    .check{width:120px;height:120px;margin:0 auto 26px;border-radius:50%;background:var(--grad);display:grid;place-items:center;box-shadow:0 0 0 0 rgba(195,6,79,.5);animation:pulse 2.4s ease-out 1s infinite}
    @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(195,6,79,.5)}80%,100%{box-shadow:0 0 0 30px rgba(195,6,79,0)}}
    .check svg{width:60px;height:60px;fill:none;stroke:#fff;stroke-width:3.5;stroke-linecap:round;stroke-linejoin:round}
    .check path{stroke-dasharray:60;stroke-dashoffset:60;animation:draw .8s .4s var(--ease) forwards}
    @keyframes draw{to{stroke-dashoffset:0}}
    .ty h1{color:#fff;font-size:clamp(32px,4.4vw,48px);font-weight:800}
    .ty .lead{color:#b9b1c1;margin:14px auto 0}
    .expiry{display:inline-flex;flex-direction:column;gap:4px;margin-top:28px;padding:16px 26px;border-radius:18px;background:rgba(253,177,71,.12);border:1px solid rgba(253,177,71,.35)}
    .expiry small{font-size:12px;text-transform:uppercase;letter-spacing:.14em;color:var(--accent-2);font-weight:700}
    .expiry b{color:#fff;font-size:22px}
    .ty .hero-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:32px}
    #confetti{position:fixed;inset:0;pointer-events:none;z-index:5}
</style>
@endpush

@section('content')
<section class="ty">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap">
        <div class="ty-card rv s">
            <div class="check" aria-hidden="true"><svg viewBox="0 0 52 52"><path d="M14 27l8 8 16-17"/></svg></div>
            <h1>Payment <span class="serif grad-text">successful!</span></h1>
            <p class="lead">{{ $successMessage ?? 'Thank you for your purchase!' }} Your package is now active.</p>
            @if (!empty($lastPackage))
                <div class="expiry">
                    <small>{{ $lastPackage->name ?? 'Your package' }}</small>
                    @if (!empty($lastPackage->duration))<b>+{{ number_format((int) $lastPackage->duration) }} credits added</b>@else<b>Activated</b>@endif
                </div>
            @endif
            <div class="hero-cta">
                <a href="{{ route('user.dashboard') }}" class="btn btn-primary">Go to dashboard <span class="arr">→</span></a>
                <a href="{{ route('package') }}" class="btn btn-glass">Explore more packages</a>
            </div>
        </div>
    </div>
</section>
<canvas id="confetti" aria-hidden="true"></canvas>
@endsection

@push('scripts')
<script>
/* One celebratory confetti burst */
(function () {
    if (window.Site.reduce) return;
    var c = document.getElementById('confetti'), x = c.getContext('2d'), W, H, parts = [], colors = ['#c3064f', '#e2367a', '#fdb147', '#ffd28a', '#6b2bd9', '#ffffff'];
    function size() { W = c.width = innerWidth; H = c.height = innerHeight; }
    size(); addEventListener('resize', size);
    for (var i = 0; i < 160; i++) {
        parts.push({ x: W / 2, y: H * .38, vx: (Math.random() - .5) * 16, vy: Math.random() * -14 - 4, s: Math.random() * 8 + 4, r: Math.random() * 6, vr: (Math.random() - .5) * .3, c: colors[i % colors.length], life: 0 });
    }
    var start = performance.now();
    (function tick(t) {
        x.clearRect(0, 0, W, H);
        parts.forEach(function (p) {
            p.vy += .35; p.vx *= .99; p.x += p.vx; p.y += p.vy; p.r += p.vr;
            x.save(); x.translate(p.x, p.y); x.rotate(p.r); x.fillStyle = p.c; x.fillRect(-p.s / 2, -p.s / 4, p.s, p.s / 2); x.restore();
        });
        if (t - start < 4000) requestAnimationFrame(tick); else x.clearRect(0, 0, W, H);
    })(start);
})();
</script>
@endpush
