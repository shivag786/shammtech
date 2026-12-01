@extends('site.layout')

@section('title', 'Checkout – ' . $package->name . ' – ' . $siteName)
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    .checkout{min-height:100vh;padding:150px 0 90px;background:var(--night);color:#cfc8d6;overflow:hidden;isolation:isolate}
    .co-grid{display:grid;grid-template-columns:1fr 440px;gap:56px;align-items:start}
    .co-grid>*{min-width:0}
    .checkout h1{color:#fff;font-size:clamp(34px,4.4vw,54px);font-weight:800}
    .checkout .lead{color:#b9b1c1}
    .steps-bar{display:flex;gap:10px;margin-top:30px;flex-wrap:wrap}
    .steps-bar span{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);font-size:13px;font-weight:700;color:#cfc8d6}
    .steps-bar span.on{background:var(--grad);border-color:transparent;color:#fff}
    .trust{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:40px}
    .trust div{padding:18px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)}
    .trust b{display:block;color:#fff;margin-top:8px}
    .trust small{color:#9a91a3}
    .order{background:#fff;color:var(--ink-2);border-radius:26px;padding:32px;box-shadow:0 40px 120px rgba(0,0,0,.5);position:sticky;top:100px}
    .order h2{font-size:14px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted)}
    .pkg{display:flex;gap:16px;align-items:center;margin-top:18px;padding:18px;border-radius:18px;background:linear-gradient(135deg,var(--brand-50),var(--accent-50))}
    .pkg .ico{width:56px;height:56px;border-radius:16px}
    .pkg h3{font-size:20px}
    .pkg small{color:var(--muted)}
    .lines{margin:22px 0 0;display:grid}
    .lines div{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px dashed var(--line);font-size:15px}
    .lines div.total{border-bottom:0;padding-top:16px;font-size:18px;font-weight:800;color:var(--ink)}
    .total b{font-size:28px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
    .order .btn{width:100%;margin-top:20px;font-size:16px;padding:16px}
    .secure{display:flex;justify-content:center;align-items:center;gap:8px;margin-top:14px;font-size:13px;color:var(--muted)}
    @media (max-width:980px){ .co-grid{grid-template-columns:1fr} .order{position:static} .trust{grid-template-columns:1fr} }
</style>
@endpush

@section('content')
<section class="checkout">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="wrap co-grid">
        <div>
            <nav class="crumbs rv" aria-label="Breadcrumb"><a href="{{ route('package') }}">Packages</a><span aria-hidden="true">/</span><span>Checkout</span></nav>
            <h1 class="rv" style="--i:1">Almost there. <span class="serif grad-text">Complete your order.</span></h1>
            <p class="lead rv" style="--i:2">Review your package and pay securely with Razorpay. Your package is activated as soon as the payment goes through.</p>
            <div class="steps-bar rv" style="--i:3"><span class="on">1 · Choose package ✓</span><span class="on">2 · Review &amp; pay</span><span>3 · Activated</span></div>
            <div class="trust rv" style="--i:4">
                <div><span class="ico grad"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span><b>Secure payment</b><small>Processed by Razorpay</small></div>
                <div><span class="ico grad"><svg viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><b>Instant activation</b><small>Right after payment</small></div>
                <div><span class="ico grad"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><b>Real support</b><small>{{ $phone ?: 'We are here to help' }}</small></div>
            </div>
        </div>

        <form class="order rv s" style="--i:2" id="checkoutForm" method="POST" action="{{ route('purchase.package') }}">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->id }}">
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <h2>Order summary</h2>
            <div class="pkg">
                <span class="ico grad"><svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg></span>
                <div><h3>{{ $package->name }}</h3>@if (!empty($package->duration))<small>Adds {{ number_format((int) $package->duration) }} credits to your account</small>@endif</div>
            </div>
            @php $features = collect(preg_split('/\r\n|\r|\n|,|\|/', strip_tags((string) ($package->features ?? ''))))->map(fn($f) => trim($f))->filter()->take(6); @endphp
            @if ($features->count())
                <ul class="ticks" style="margin-top:18px;font-size:15px">@foreach ($features as $f)<li>{{ $f }}</li>@endforeach</ul>
            @endif
            <div class="lines">
                <div><span>Package price</span><span>₹{{ number_format($package->price, 2) }}</span></div>
                <div class="total"><span>Total</span><b>₹{{ number_format($package->price, 2) }}</b></div>
            </div>
            <button type="button" class="btn btn-primary" id="payButton">Pay ₹{{ number_format($package->price, 2) }} <span class="arr">→</span></button>
            <p class="form-note" id="payNote" role="status" aria-live="polite"></p>
            <div class="secure">🔒 100% secure payment via Razorpay</div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var btn = document.getElementById('payButton'), note = document.getElementById('payNote'), label = btn.innerHTML;
    function reset() { btn.disabled = false; btn.innerHTML = label; }
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        if (typeof Razorpay === 'undefined') { note.className = 'form-note err'; note.textContent = 'Payment could not load. Please check your connection and refresh.'; return; }
        var options = {
            key: @json(env('RAZORPAY_KEY')),
            amount: @json((int) round($package->price * 100)),
            currency: 'INR',
            name: @json($package->name),
            description: @json('Purchase of ' . $package->name),
            image: @json($logo),
            handler: function (response) {
                btn.disabled = true; btn.textContent = 'Activating your package…';
                var body = new FormData();
                body.append('_token', @json(csrf_token()));
                body.append('package_id', @json($package->id));
                body.append('razorpay_payment_id', response.razorpay_payment_id);
                fetch(@json(route('purchase.package')), { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: body })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.status === 'success') { window.location.href = res.redirect_url; }
                        else { note.className = 'form-note err'; note.textContent = res.message || 'Something went wrong.'; reset(); }
                    })
                    .catch(function () { note.className = 'form-note err'; note.textContent = 'Payment successful but server error. Please contact support.'; reset(); });
            },
            theme: { color: '#c3064f' }
        };
        new Razorpay(options).open();
    });
})();
</script>
@endpush
