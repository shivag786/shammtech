@extends('site.layout')

@section('title', 'Client login – ' . $siteName)
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    .auth{min-height:100vh;display:flex;align-items:center;padding:130px 0 80px;background:var(--night);color:#cfc8d6;overflow:hidden;isolation:isolate}
    .auth-grid{display:grid;grid-template-columns:1fr 460px;gap:72px;align-items:center}
    .auth-grid>*{min-width:0}
    .auth h1{color:#fff;font-size:clamp(36px,4.8vw,60px);font-weight:800;line-height:1.05}
    .auth .lead{color:#b9b1c1}
    .auth .ticks li{color:#e9e5ec}
    .auth .ticks li::before{background:rgba(255,255,255,.1);color:var(--accent)}
    .login-card{background:#fff;border-radius:26px;padding:38px;box-shadow:0 40px 120px rgba(0,0,0,.5);display:grid;gap:16px;color:var(--ink-2)}
    .login-card .logo{width:64px;height:64px;border-radius:18px;background:var(--bg-soft);display:grid;place-items:center;border:1px solid var(--line)}
    .login-card .logo img{max-width:48px}
    .login-card h2{font-size:26px}
    .login-card p.sub{color:var(--muted);margin-top:-8px}
    .pw{position:relative}
    .pw button{position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);font:inherit;font-size:13px;font-weight:700;padding:8px}
    .pw button:hover{color:var(--brand)}
    .pw input{padding-right:64px}
    .login-card .btn{width:100%;margin-top:4px}
    .login-card .help{font-size:14px;color:var(--muted);text-align:center}
    .login-card .help a{color:var(--brand);font-weight:700}
    @media (max-width:900px){ .auth-grid{grid-template-columns:1fr;gap:44px} .auth .side{order:2} }
    @media (max-width:600px){ .login-card{padding:26px} }
</style>
@endpush

@section('content')
<section class="auth">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap auth-grid">
        <div class="side">
            <span class="chip glass rv">Client area</span>
            <h1 class="rv" style="--i:1;margin-top:18px">Welcome <span class="serif grad-text">back.</span></h1>
            <p class="lead rv" style="--i:2">Sign in to manage your packages, track your usage and see your project updates.</p>
            <ul class="ticks rv" style="--i:3">
                <li>See your active packages and expiry dates</li>
                <li>Buy or renew packages in a few clicks</li>
                <li>Get help from our team any time</li>
            </ul>
        </div>
        <form class="login-card rv s" style="--i:1" action="{{ url()->current() }}" method="POST" id="loginForm">
            @csrf
            <span class="logo"><img src="{{ $logo }}" alt="{{ $siteName }}"></span>
            <h2>Sign in</h2>
            <p class="sub">Log in to access your dashboard.</p>
            @if (session('error'))<div class="alert err" role="alert">⚠ {{ session('error') }}</div>@endif
            @if (session('success'))<div class="alert ok" role="status">✓ {{ session('success') }}</div>@endif
            <div class="field"><input id="l-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder=" "><label for="l-email">Email address</label></div>
            <div class="field pw"><input id="l-pass" type="password" name="password" required autocomplete="current-password" placeholder=" "><label for="l-pass">Password</label><button type="button" id="togglePw" aria-label="Show password">Show</button></div>
            <button type="submit" class="btn btn-primary" id="loginBtn">Sign in <span class="arr">→</span></button>
            <p class="help">Need access? <a href="{{ url('contact-us') }}">Contact us</a></p>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var pw = document.getElementById('l-pass'), t = document.getElementById('togglePw');
    t.addEventListener('click', function () {
        var show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        t.textContent = show ? 'Hide' : 'Show';
        t.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
    document.getElementById('loginForm').addEventListener('submit', function () {
        var b = document.getElementById('loginBtn'); b.disabled = true; b.textContent = 'Signing in…';
    });
})();
</script>
@endpush
