@extends('site.layout')

@section('title', 'Page not found – ' . $siteName)
@section('robots', 'noindex, follow')

@push('styles')
<style>
    .nf{min-height:100vh;display:grid;place-items:center;padding:140px 0 90px;background:var(--night);color:#cfc8d6;overflow:hidden;isolation:isolate;text-align:center}
    .nf-code{font-size:clamp(120px,26vw,280px);font-weight:800;line-height:.9;letter-spacing:-.06em;background:var(--grad);background-size:200% 200%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:pan 6s ease-in-out infinite alternate;position:relative;display:inline-block}
    @keyframes pan{to{background-position:100% 100%}}
    .nf-code::after{content:attr(data-text);position:absolute;inset:0;color:transparent;-webkit-text-stroke:1px rgba(255,255,255,.18);transform:translate(6px,6px);z-index:-1}
    .nf h1{color:#fff;font-size:clamp(28px,4vw,44px);font-weight:800;margin-top:10px}
    .nf .lead{color:#b9b1c1;margin:14px auto 0}
    .nf .hero-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:30px}
    .nf-links{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:44px}
    .nf-links a{padding:10px 16px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);font-weight:600;font-size:14px;transition:all .25s}
    .nf-links a:hover{background:rgba(255,255,255,.14);color:#fff;transform:translateY(-2px)}
    .nf small{display:block;margin-top:40px;font-size:12px;text-transform:uppercase;letter-spacing:.14em;color:#8f879a;font-weight:700}
</style>
@endpush

@section('content')
<section class="nf">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap">
        <div class="nf-code rv s" data-text="404" aria-hidden="true">404</div>
        <h1 class="rv" style="--i:1">This page is <span class="serif grad-text">lost in space.</span></h1>
        <p class="lead rv" style="--i:2">The page you're looking for doesn't exist, has moved, or is still being built.</p>
        <div class="hero-cta rv" style="--i:3">
            <a href="{{ $homeUrl }}" class="btn btn-primary">Back to home <span class="arr">→</span></a>
            <a href="{{ url('contact-us') }}" class="btn btn-glass">Contact us</a>
        </div>
        @if ($navServices->count())
            <small class="rv" style="--i:4">Or explore our services</small>
            <div class="nf-links rv" style="--i:5">@foreach ($navServices as $s)<a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a>@endforeach</div>
        @endif
    </div>
</section>
@endsection
