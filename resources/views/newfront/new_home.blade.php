@php
    // Settings are looked up by name: row order differs between databases.
    $cfg      = DB::table('settings')->pluck('value', 'name');
    $sv       = fn(...$names) => collect($names)->map(fn($n) => trim((string) ($cfg[$n] ?? '')))->first(fn($v) => $v !== '') ?? '';
    $toUrl    = fn($p) => \Illuminate\Support\Str::startsWith($p, ['http://', 'https://']) ? $p : url('/') . '/' . ltrim($p, '/');
    $siteName = $sv('title', 'logo') ?: 'ShammTech';
    $logo     = $toUrl($sv('logopath') ?: 'front_assets/images/logo/logo_new.png');
    $favicon  = $sv('favicon') ? $toUrl($sv('favicon')) : url('/favicon.ico');
    $phone    = $sv('mobile', 'phone');
    $email    = $sv('email');
    $address  = $sv('address');
    $openTime = $sv('opentime');
    $stats    = array_filter([
        'projects delivered' => $sv('total_project'),
        'years of experience' => $sv('total_exp'),
        'happy clients' => $sv('total_clients'),
    ], fn($v) => is_numeric($v) && $v > 0);
    $socials  = array_filter([
        'Facebook'  => $sv('facebook'),
        'Instagram' => $sv('instagram'),
        'X'         => $sv('twitter'),
        'YouTube'   => $sv('youtube'),
    ], fn($v) => \Illuminate\Support\Str::startsWith($v, ['http://', 'https://']));
    $serviceUrl = fn($s) => url('/') . '/' . str_replace(' ', '-', $s->slug);
    $clean      = fn($html, $n) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($html ?? '')))), $n);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName }} – Websites, Mobile Apps &amp; Digital Marketing</title>
    <meta name="description" content="{{ $siteName }} designs, builds and grows websites, mobile apps and online stores for businesses — with SEO and digital marketing that brings in customers.">
    {{-- Preview page: keep it out of search results until it replaces the homepage --}}
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --brand:#b8044a; --brand-600:#9a033e; --brand-50:#fdf0f5; --brand-100:#fadbe7;
            --accent:#fdb147; --accent-50:#fff6e8;
            --ink:#17131a; --ink-2:#3d3842; --muted:#6b6672; --line:#ece8ee;
            --bg:#ffffff; --bg-soft:#faf8fb; --card:#ffffff;
            --ok:#14804a; --ok-50:#e8f6ee;
            --radius:18px; --radius-sm:12px; --shadow:0 1px 2px rgba(23,19,26,.04),0 8px 24px rgba(23,19,26,.06);
            --shadow-lg:0 24px 60px rgba(23,19,26,.14);
            --wrap:1200px;
        }
        *,*::before,*::after{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{margin:0;font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink-2);background:var(--bg);font-size:16px;line-height:1.6;-webkit-font-smoothing:antialiased}
        img{max-width:100%;display:block}
        a{color:inherit;text-decoration:none}
        h1,h2,h3,h4{color:var(--ink);margin:0;line-height:1.15;letter-spacing:-.02em}
        p{margin:0}
        .wrap{max-width:var(--wrap);margin:0 auto;padding:0 20px}
        .skip{position:absolute;left:-999px;top:8px;background:var(--ink);color:#fff;padding:8px 14px;border-radius:8px;z-index:100}
        .skip:focus{left:8px}
        :focus-visible{outline:3px solid var(--accent);outline-offset:2px;border-radius:6px}

        /* Buttons */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700;font-size:15px;padding:13px 22px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:transform .15s ease,background .15s ease,box-shadow .15s ease;white-space:nowrap}
        .btn:hover{transform:translateY(-1px)}
        .btn-primary{background:var(--brand);color:#fff;box-shadow:0 6px 18px rgba(184,4,74,.28)}
        .btn-primary:hover{background:var(--brand-600)}
        .btn-ghost{background:#fff;color:var(--ink);border-color:var(--line)}
        .btn-ghost:hover{border-color:#d8d2db}
        .btn-sm{padding:9px 16px;font-size:14px}
        .link-arrow{display:inline-flex;align-items:center;gap:6px;font-weight:700;color:var(--brand)}
        .link-arrow::after{content:"→";transition:transform .15s}
        .link-arrow:hover::after{transform:translateX(3px)}

        /* Header */
        .hdr{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.85);backdrop-filter:saturate(180%) blur(12px);border-bottom:1px solid transparent;transition:border-color .2s}
        .hdr.scrolled{border-bottom-color:var(--line)}
        .hdr-in{display:flex;align-items:center;gap:28px;height:72px}
        .brand img{height:44px;width:auto}
        .nav{display:flex;gap:4px;align-items:center;margin-left:8px}
        .nav>a,.nav .dd>button{font:inherit;font-weight:600;font-size:15px;color:var(--ink-2);padding:8px 12px;border-radius:10px;background:none;border:0;cursor:pointer}
        .nav>a:hover,.nav .dd>button:hover{background:var(--bg-soft);color:var(--ink)}
        .dd{position:relative}
        .dd>button::after{content:"";display:inline-block;width:6px;height:6px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);margin-left:8px;position:relative;top:-3px}
        .dd-menu{position:absolute;top:calc(100% + 8px);left:0;min-width:260px;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:8px;display:none}
        .dd:hover .dd-menu,.dd:focus-within .dd-menu,.dd.open .dd-menu{display:block}
        .dd-menu a{display:block;padding:10px 12px;border-radius:10px;font-weight:600;font-size:14px;color:var(--ink-2)}
        .dd-menu a:hover{background:var(--brand-50);color:var(--brand)}
        .hdr-cta{margin-left:auto;display:flex;align-items:center;gap:14px}
        .hdr-phone{font-weight:600;font-size:14px;color:var(--ink-2)}
        .hdr-phone:hover{color:var(--brand)}
        .burger{display:none;margin-left:auto;width:44px;height:44px;border-radius:12px;border:1px solid var(--line);background:#fff;cursor:pointer;align-items:center;justify-content:center}
        .burger span,.burger span::before,.burger span::after{display:block;width:18px;height:2px;background:var(--ink);position:relative;border-radius:2px}
        .burger span::before,.burger span::after{content:"";position:absolute;left:0}
        .burger span::before{top:-6px}.burger span::after{top:6px}
        .mnav{display:none;border-top:1px solid var(--line);background:#fff;padding:12px 20px 20px}
        .mnav a{display:block;padding:12px 4px;font-weight:600;color:var(--ink);border-bottom:1px solid var(--line)}
        .mnav .sub a{padding-left:16px;font-weight:500;color:var(--ink-2)}
        .mnav .btn{margin-top:16px;width:100%;border-bottom:0;color:#fff}
        .mnav.open{display:block}

        /* Sections */
        section{padding:96px 0}
        .soft{background:var(--bg-soft)}
        .eyebrow{display:inline-block;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--brand);margin-bottom:14px}
        .h2{font-size:clamp(28px,3.6vw,44px);font-weight:800}
        .lead{font-size:18px;color:var(--muted);margin-top:16px;max-width:640px}
        .sec-head{max-width:720px;margin-bottom:48px}
        .sec-head.center{margin-left:auto;margin-right:auto;text-align:center}
        .sec-head.center .lead{margin-left:auto;margin-right:auto}
        .sec-head-row{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:40px;flex-wrap:wrap}
        .sec-head-row .sec-head{margin-bottom:0}
        .chip{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;padding:5px 10px;border-radius:999px;background:var(--brand-50);color:var(--brand)}
        .chip.ok{background:var(--ok-50);color:var(--ok)}
        .chip.amber{background:var(--accent-50);color:#a1610a}
        .chip.grey{background:#f1eef3;color:var(--muted)}
        .sample{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);background:#f1eef3;padding:3px 8px;border-radius:6px}

        /* Hero */
        .hero{padding:64px 0 32px;position:relative;overflow:hidden}
        .hero::before{content:"";position:absolute;inset:-200px -200px auto auto;width:640px;height:640px;background:radial-gradient(closest-side,rgba(253,177,71,.22),transparent);pointer-events:none}
        .hero::after{content:"";position:absolute;inset:auto auto -260px -200px;width:640px;height:640px;background:radial-gradient(closest-side,rgba(184,4,74,.12),transparent);pointer-events:none}
        .hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center;position:relative;z-index:1}
        .pill{display:inline-flex;align-items:center;gap:10px;padding:6px 14px 6px 6px;border-radius:999px;background:#fff;border:1px solid var(--line);font-size:14px;font-weight:600;color:var(--ink-2);box-shadow:var(--shadow)}
        .pill b{background:var(--brand);color:#fff;font-size:12px;padding:3px 10px;border-radius:999px}
        .hero h1{font-size:clamp(36px,5.2vw,62px);font-weight:800;margin:22px 0 0}
        .hero h1 em{font-style:normal;color:var(--brand);position:relative;white-space:nowrap}
        .hero h1 em::after{content:"";position:absolute;left:0;right:0;bottom:.06em;height:.22em;background:var(--accent);opacity:.45;z-index:-1;border-radius:4px}
        .hero .lead{font-size:19px}
        .hero-cta{display:flex;gap:12px;margin-top:32px;flex-wrap:wrap}
        .micro{margin-top:16px;font-size:14px;color:var(--muted)}
        .micro span{color:var(--ok);font-weight:700}
        .stats{display:flex;gap:32px;margin-top:32px;padding-top:24px;border-top:1px solid var(--line);flex-wrap:wrap}
        .stats b{display:block;font-size:30px;font-weight:800;color:var(--ink);line-height:1.1}
        .stats span{font-size:14px;color:var(--muted)}

        /* Hero visual */
        .visual{position:relative;min-height:440px}
        .browser{position:absolute;inset:0 48px 40px 0;background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:var(--shadow-lg);overflow:hidden}
        .browser-bar{display:flex;align-items:center;gap:6px;padding:12px 14px;border-bottom:1px solid var(--line);background:var(--bg-soft)}
        .browser-bar i{width:10px;height:10px;border-radius:50%;background:#e3dde6}
        .browser-bar i:nth-child(1){background:#ff6b6b}.browser-bar i:nth-child(2){background:#ffc14d}.browser-bar i:nth-child(3){background:#3ecf8e}
        .url{margin-left:12px;flex:1;background:#fff;border:1px solid var(--line);border-radius:8px;font-size:12px;color:var(--muted);padding:5px 10px}
        .site{padding:20px}
        .site-nav{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
        .site-logo{width:70px;height:12px;border-radius:6px;background:var(--ink)}
        .site-links{display:flex;gap:8px}.site-links i{width:34px;height:8px;border-radius:4px;background:#e7e2ea}
        .site-hero{display:grid;grid-template-columns:1.2fr 1fr;gap:16px;align-items:center}
        .bar{height:12px;border-radius:6px;background:#e7e2ea;margin-bottom:9px}
        .bar.t{height:18px;background:var(--ink);width:90%}.bar.t2{height:18px;background:var(--ink);width:60%;margin-bottom:14px}
        .bar.s{width:80%}.bar.s2{width:55%}
        .site-btn{display:inline-block;margin-top:8px;width:84px;height:26px;border-radius:999px;background:var(--brand)}
        .site-img{aspect-ratio:1/1;border-radius:14px;background:linear-gradient(135deg,var(--brand) 0%,#e0457f 50%,var(--accent) 100%)}
        .site-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:20px}
        .site-cards div{height:62px;border-radius:12px;background:var(--bg-soft);border:1px solid var(--line)}
        .phone{position:absolute;right:0;bottom:0;width:190px;background:var(--ink);border-radius:30px;padding:9px;box-shadow:var(--shadow-lg)}
        .phone-in{background:#fff;border-radius:22px;overflow:hidden;height:360px;display:flex;flex-direction:column}
        .phone-top{background:var(--brand);color:#fff;padding:18px 14px 14px;font-size:12px}
        .phone-top b{display:block;font-size:15px;margin-top:2px}
        .phone-body{padding:12px;display:flex;flex-direction:column;gap:8px;flex:1}
        .p-card{border:1px solid var(--line);border-radius:12px;padding:10px;display:flex;gap:10px;align-items:center;font-size:11px;color:var(--muted)}
        .p-card i{width:30px;height:30px;border-radius:9px;background:var(--accent-50);flex:none}
        .p-card:nth-child(2) i{background:var(--brand-50)}
        .p-card b{display:block;color:var(--ink);font-size:12px}
        .p-btn{margin-top:auto;background:var(--brand);color:#fff;text-align:center;font-size:12px;font-weight:700;border-radius:10px;padding:10px}
        .float{position:absolute;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:10px 14px;font-size:13px;font-weight:700;color:var(--ink);display:flex;align-items:center;gap:10px}
        .float .dot{width:28px;height:28px;border-radius:50%;background:var(--ok-50);color:var(--ok);display:grid;place-items:center;font-size:14px}
        .float.f1{left:-18px;bottom:72px}
        .float.f2{left:42%;top:-14px}
        .float.f2 .dot{background:var(--accent-50);color:#a1610a}
        .float small{display:block;font-weight:500;color:var(--muted);font-size:11px}

        /* Marquee */
        .marquee{margin-top:56px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);overflow:hidden;padding:16px 0;position:relative;z-index:1;background:#fff}
        .marquee-track{display:flex;gap:12px;width:max-content;animation:scroll 40s linear infinite}
        .marquee:hover .marquee-track{animation-play-state:paused}
        .marquee-track span{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;background:var(--bg-soft);border:1px solid var(--line);font-weight:600;font-size:14px;color:var(--ink-2);white-space:nowrap}
        .marquee-track span::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--brand)}
        .marquee-track span:nth-child(even)::before{background:var(--accent)}
        @keyframes scroll{to{transform:translateX(-50%)}}

        /* Clients */
        .clients{padding:56px 0}
        .clients p.label{text-align:center;font-weight:700;font-size:14px;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:28px}
        .logo-row{display:grid;grid-template-columns:repeat(8,1fr);gap:16px;align-items:center}
        .logo-row a,.logo-row div{display:grid;place-items:center;height:76px;padding:12px;border-radius:14px;background:#fff;border:1px solid var(--line)}
        .logo-row img{max-height:48px;width:auto;object-fit:contain;filter:grayscale(1);opacity:.75;transition:filter .2s,opacity .2s}
        .logo-row div:hover img{filter:none;opacity:1}
        .clients .more{text-align:center;margin-top:24px}

        /* Service grid */
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
        .card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:24px;transition:transform .2s ease,box-shadow .2s ease,border-color .2s;display:flex;flex-direction:column}
        .card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:transparent}
        .svc-img{margin:-24px -24px 20px;height:160px;border-radius:var(--radius) var(--radius) 0 0;overflow:hidden;background:linear-gradient(135deg,var(--brand-50),var(--accent-50))}
        .svc-img img{width:100%;height:100%;object-fit:cover}
        .card h3{font-size:19px;font-weight:700;margin:10px 0 8px}
        .card p{color:var(--muted);font-size:15px;flex:1}
        .card .link-arrow{margin-top:18px;font-size:14px}
        .center-btn{text-align:center;margin-top:40px}

        /* Steps */
        .steps{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;counter-reset:s}
        .step{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px}
        .step .num{font-size:52px;font-weight:800;line-height:1;color:transparent;-webkit-text-stroke:1.5px var(--brand-100);position:absolute;right:24px;top:20px}
        .step small{font-weight:700;color:var(--brand);font-size:13px;text-transform:uppercase;letter-spacing:.08em}
        .step h3{font-size:21px;margin:10px 0}
        .step p{color:var(--muted)}

        /* Split feature */
        .split{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center}
        .split.rev .split-text{order:2}
        .ticks{list-style:none;padding:0;margin:24px 0 0;display:grid;gap:14px}
        .ticks li{display:flex;gap:12px;align-items:flex-start;color:var(--ink-2)}
        .ticks li::before{content:"✓";flex:none;width:24px;height:24px;border-radius:50%;background:var(--brand-50);color:var(--brand);display:grid;place-items:center;font-size:13px;font-weight:800;margin-top:1px}
        .split-cta{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
        .panel{background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:var(--shadow-lg);padding:22px}
        .panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
        .panel-head b{color:var(--ink);font-size:15px}

        /* Kanban */
        .kanban{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
        .col{background:var(--bg-soft);border-radius:14px;padding:10px}
        .col h4{font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;display:flex;justify-content:space-between;margin:2px 4px 10px}
        .task{background:#fff;border:1px solid var(--line);border-radius:10px;padding:10px;margin-bottom:8px;font-size:13px;font-weight:600;color:var(--ink)}
        .task small{display:block;margin-top:6px}
        .deploy{margin-top:14px;display:flex;align-items:center;gap:12px;background:var(--ink);color:#e9e5ec;border-radius:14px;padding:12px 14px;font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:12.5px}
        .deploy .ok{color:#3ecf8e;font-weight:700}

        /* SEO chart */
        .chart{display:flex;align-items:flex-end;gap:8px;height:150px;padding:8px 4px 0;border-bottom:1px solid var(--line)}
        .chart i{flex:1;border-radius:8px 8px 0 0;background:var(--brand-100)}
        .chart i:last-child,.chart i:nth-last-child(2){background:var(--brand)}
        .chart-x{display:flex;gap:8px;font-size:11px;color:var(--muted);padding:6px 4px 0}
        .chart-x span{flex:1;text-align:center}
        .kw{margin-top:16px;display:grid;gap:8px}
        .kw div{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:12px;font-size:13.5px;font-weight:600;color:var(--ink)}
        .kw em{font-style:normal;font-size:12px;font-weight:700;color:var(--ok)}

        /* Portfolio */
        .tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:32px}
        .tab{font:inherit;font-weight:600;font-size:14px;padding:9px 16px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink-2);cursor:pointer}
        .tab[aria-selected="true"]{background:var(--ink);color:#fff;border-color:var(--ink)}
        .work{padding:0;overflow:hidden}
        .work .thumb{aspect-ratio:16/10;background:var(--bg-soft);overflow:hidden}
        .work .thumb img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
        .work:hover .thumb img{transform:scale(1.04)}
        .work .body{padding:20px 22px 22px;display:flex;flex-direction:column;flex:1}
        .work h3{margin:10px 0 6px;font-size:18px}
        .work[hidden]{display:none}

        /* Testimonials */
        .tst-track{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 40px)/3);gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:8px;scrollbar-width:thin}
        .tst{scroll-snap-align:start;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px;display:flex;flex-direction:column}
        .tst .stars{color:var(--accent);letter-spacing:2px;font-size:15px}
        .tst blockquote{margin:14px 0 22px;color:var(--ink-2);font-size:16px;flex:1}
        .who{display:flex;align-items:center;gap:12px}
        .avatar{width:44px;height:44px;border-radius:50%;background:var(--brand);color:#fff;display:grid;place-items:center;font-weight:800;flex:none;overflow:hidden}
        .avatar{position:relative}
        .avatar img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
        .who b{display:block;color:var(--ink)}
        .who small{color:var(--muted)}
        .tst-nav{display:flex;gap:8px}
        .tst-nav button{width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:#fff;cursor:pointer;font-size:18px;color:var(--ink)}
        .tst-nav button:hover{border-color:var(--ink)}

        /* Why us */
        .why{display:grid;grid-template-columns:.9fr 1.1fr;gap:56px;align-items:start}
        .why .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .why .card{padding:22px}
        .why .card h3{font-size:17px;margin:12px 0 6px}
        .ico{width:42px;height:42px;border-radius:12px;background:var(--brand-50);color:var(--brand);display:grid;place-items:center}
        .ico svg{width:22px;height:22px}
        .why .card:nth-child(even) .ico{background:var(--accent-50);color:#a1610a}

        /* Blog */
        .post{padding:24px}
        .post .meta{display:flex;gap:10px;align-items:center;font-size:13px;color:var(--muted)}
        .post h3{font-size:18px;margin:14px 0 0;flex:1}

        /* FAQ */
        .faq{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px;align-items:start}
        details{border:1px solid var(--line);border-radius:14px;background:#fff;margin-bottom:12px;transition:box-shadow .2s}
        details[open]{box-shadow:var(--shadow)}
        summary{list-style:none;cursor:pointer;padding:18px 22px;font-weight:700;color:var(--ink);display:flex;justify-content:space-between;gap:16px;align-items:center}
        summary::-webkit-details-marker{display:none}
        summary::after{content:"+";font-size:22px;font-weight:500;color:var(--brand);transition:transform .2s;flex:none}
        details[open] summary::after{transform:rotate(45deg)}
        details p{padding:0 22px 20px;color:var(--muted)}

        /* CTA band */
        .cta-band{padding:0 0 96px}
        .cta-box{background:var(--ink);border-radius:28px;padding:64px 48px;text-align:center;position:relative;overflow:hidden;color:#cfc9d3}
        .cta-box::before{content:"";position:absolute;width:520px;height:520px;right:-160px;top:-220px;background:radial-gradient(closest-side,rgba(184,4,74,.55),transparent)}
        .cta-box::after{content:"";position:absolute;width:420px;height:420px;left:-140px;bottom:-220px;background:radial-gradient(closest-side,rgba(253,177,71,.35),transparent)}
        .cta-box>*{position:relative;z-index:1}
        .cta-box h2{color:#fff}
        .cta-box .lead{color:#cfc9d3;margin-left:auto;margin-right:auto}
        .cta-box .hero-cta{justify-content:center}
        .cta-box .btn-ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.25)}
        .cta-box .micro{color:#a9a2ae}
        .contact-box{display:grid;grid-template-columns:.9fr 1.1fr;gap:48px;text-align:left;align-items:center}
        .contact-box .lead{margin-left:0}
        .contact-box .ticks li{color:#e9e5ec}
        .contact-box .ticks li::before{background:rgba(255,255,255,.12);color:var(--accent)}
        .contact-box .ticks a:hover{color:#fff;text-decoration:underline}
        .qform{background:#fff;border-radius:20px;padding:26px;display:grid;gap:14px;color:var(--ink-2)}
        .qform .f2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .qform label{display:grid;gap:6px;font-size:13px;font-weight:700;color:var(--ink)}
        .qform input,.qform textarea{font:inherit;font-weight:500;font-size:15px;color:var(--ink);padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--bg-soft);width:100%;resize:vertical}
        .qform input:focus,.qform textarea:focus{outline:none;border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px var(--brand-50)}
        .qform .btn{width:100%}
        .qform .btn:disabled{opacity:.7;cursor:wait;transform:none}
        .form-note{font-size:13px;color:var(--muted);text-align:center}
        .form-note.ok{color:var(--ok);font-weight:700}
        .form-note.err{color:#c0262d;font-weight:700}

        /* Footer */
        footer{background:#0f0c11;color:#a9a2ae;padding:72px 0 28px;font-size:15px}
        .ft-grid{display:grid;grid-template-columns:1.4fr repeat(3,1fr);gap:40px}
        .ft-brand img{height:56px;width:auto;background:#fff;border-radius:12px;padding:6px 10px}
        .ft-brand p{margin-top:18px;max-width:340px}
        footer h3{color:#fff;font-size:14px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px}
        footer ul{list-style:none;padding:0;margin:0;display:grid;gap:10px}
        footer a:hover{color:#fff}
        .contact-list li{display:flex;gap:10px}
        .contact-list svg{width:18px;height:18px;flex:none;margin-top:3px;color:var(--accent)}
        .social{display:flex;gap:10px;margin-top:22px}
        .social a{width:38px;height:38px;border-radius:50%;border:1px solid rgba(255,255,255,.15);display:grid;place-items:center;font-size:12px;font-weight:700;color:#fff}
        .social a:hover{background:var(--brand);border-color:var(--brand)}
        .ft-bottom{border-top:1px solid rgba(255,255,255,.1);margin-top:56px;padding-top:24px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:14px}
        .ft-bottom nav{display:flex;gap:20px}

        /* Reveal on scroll */
        .reveal{opacity:0;transform:translateY(16px);transition:opacity .6s ease,transform .6s ease}
        .reveal.in{opacity:1;transform:none}

        /* Responsive */
        @media (max-width:1080px){
            .nav,.hdr-phone{display:none}
            .burger{display:inline-flex}
            .hdr-cta{display:none}
            .grid-4{grid-template-columns:repeat(2,1fr)}
            .logo-row{grid-template-columns:repeat(4,1fr)}
            .tst-track{grid-auto-columns:calc((100% - 20px)/2)}
            .ft-grid{grid-template-columns:1fr 1fr}
        }
        @media (max-width:900px){
            section{padding:72px 0}
            .hero-grid,.split,.why,.faq,.contact-box{grid-template-columns:1fr;gap:40px}
            .split.rev .split-text{order:0}
            .grid-3,.steps{grid-template-columns:1fr 1fr}
            .visual{max-width:560px;width:100%;margin:0 auto}
        }
        @media (max-width:600px){
            .wrap{padding:0 16px}
            .grid-4,.grid-3,.steps,.why .grid-2{grid-template-columns:1fr}
            .logo-row{grid-template-columns:repeat(2,1fr)}
            .tst-track{grid-auto-columns:88%}
            .visual{min-height:380px}
            .browser{inset:0 30px 50px 0}
            .phone{width:150px}.phone-in{height:290px}
            .float.f1{left:-4px;bottom:20px}.float.f2{display:none}
            .site-cards{display:none}
            .kanban{grid-template-columns:1fr 1fr}.kanban .col:last-child{display:none}
            .cta-box{padding:48px 22px;border-radius:22px}
            .qform{padding:20px}.qform .f2{grid-template-columns:1fr}
            .ft-bottom nav{flex-wrap:wrap;gap:12px 18px}
            .ft-grid{grid-template-columns:1fr}
            .hero-cta .btn{flex:1}
        }
        @media (prefers-reduced-motion:reduce){
            *{animation:none!important;transition:none!important;scroll-behavior:auto!important}
            .reveal{opacity:1;transform:none}
        }
    </style>
</head>
<body>
<a href="#main" class="skip">Skip to content</a>

{{-- ===================== HEADER ===================== --}}
<header class="hdr" id="hdr">
    <div class="wrap hdr-in">
        <a href="{{ url('/') }}" class="brand" aria-label="{{ $siteName }} home">
            <img src="{{ $logo }}" alt="{{ $siteName }}">
        </a>
        <nav class="nav" aria-label="Main">
            <div class="dd">
                <button type="button" aria-haspopup="true">Services</button>
                <div class="dd-menu">
                    @foreach ($our_services as $s)
                        <a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a>
                    @endforeach
                </div>
            </div>
            <a href="#work">Our work</a>
            <a href="#process">Process</a>
            <a href="#faq">FAQ</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="hdr-cta">
            @if ($phone)
                <a class="hdr-phone" href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
            @endif
            <a href="#contact" class="btn btn-primary btn-sm">Get a free quote</a>
        </div>
        <button class="burger" id="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mnav"><span></span></button>
    </div>
    <div class="mnav" id="mnav">
        <a href="#services">Services</a>
        <div class="sub">
            @foreach ($our_services as $s)
                <a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a>
            @endforeach
        </div>
        <a href="#work">Our work</a>
        <a href="#process">Process</a>
        <a href="#faq">FAQ</a>
        <a href="#contact">Contact</a>
        <a href="#contact" class="btn btn-primary">Get a free quote</a>
    </div>
</header>

<main id="main">

{{-- ===================== HERO ===================== --}}
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <span class="pill"><b>New</b> Websites · Mobile apps · SEO · Marketing</span>
            <h1>We design, build and <em>grow</em> your business online</h1>
            <p class="lead">{{ $siteName }} is a web and mobile development studio. We plan, design and build fast websites, apps and online stores, then help customers find them with SEO and digital marketing.</p>
            <div class="hero-cta">
                <a href="#contact" class="btn btn-primary">Get a free quote</a>
                <a href="#work" class="btn btn-ghost">See our work</a>
            </div>
            <p class="micro"><span>✓</span> Free consultation · No obligation · One team from idea to launch</p>
            @if (count($stats))
                <div class="stats">
                    @foreach ($stats as $label => $n)
                        <div><b>{{ $n }}+</b><span>{{ $label }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="visual" aria-hidden="true">
            <div class="browser">
                <div class="browser-bar"><i></i><i></i><i></i><div class="url">yourbusiness.com</div></div>
                <div class="site">
                    <div class="site-nav"><div class="site-logo"></div><div class="site-links"><i></i><i></i><i></i></div></div>
                    <div class="site-hero">
                        <div><div class="bar t"></div><div class="bar t2"></div><div class="bar s"></div><div class="bar s2"></div><span class="site-btn"></span></div>
                        <div class="site-img"></div>
                    </div>
                    <div class="site-cards"><div></div><div></div><div></div></div>
                </div>
            </div>
            <div class="phone">
                <div class="phone-in">
                    <div class="phone-top">Good morning<b>Your app</b></div>
                    <div class="phone-body">
                        <div class="p-card"><i></i><div><b>New order</b>2 items · Paid</div></div>
                        <div class="p-card"><i></i><div><b>Booking confirmed</b>Tomorrow, 11:00</div></div>
                        <div class="p-card"><i></i><div><b>Message</b>Thanks for the quick delivery!</div></div>
                        <div class="p-btn">Shop now</div>
                    </div>
                </div>
            </div>
            <div class="float f1"><span class="dot">✓</span><div>Website launched<small>Live on your domain</small></div></div>
            <div class="float f2"><span class="dot">★</span><div>Mobile-first design<small>Looks great on any screen</small></div></div>
        </div>
    </div>

    @if ($our_services->count())
        <div class="marquee" aria-hidden="true">
            <div class="marquee-track">
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($our_services as $s)<span>{{ $s->name }}</span>@endforeach
                    <span>UI / UX design</span><span>E-commerce stores</span><span>Search engine optimisation</span><span>Social media marketing</span><span>Maintenance &amp; support</span>
                @endfor
            </div>
        </div>
    @endif
</section>

{{-- ===================== CLIENTS ===================== --}}
@if ($our_client->count())
<section class="clients">
    <div class="wrap">
        <p class="label">Trusted by growing businesses</p>
        <div class="logo-row">
            @foreach ($our_client->take(8) as $cl)
                <div><img src="{{ url('/') }}/{{ $cl->logo_img }}" alt="{{ $cl->alt }}" title="{{ $cl->name ?? $cl->alt }}" loading="lazy"></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== SERVICES ===================== --}}
<section class="soft" id="services">
    <div class="wrap">
        <div class="sec-head-row">
            <div class="sec-head reveal">
                <span class="eyebrow">What we do</span>
                <h2 class="h2">Everything your business needs online, from one team</h2>
                <p class="lead">Design, development and marketing that work together, so you don't have to manage three different agencies.</p>
            </div>
            <span class="chip">{{ $our_services->count() }} services</span>
        </div>
        <div class="grid-4">
            @foreach ($our_services as $s)
                <a href="{{ $serviceUrl($s) }}" class="card reveal">
                    <div class="svc-img">
                        <img src="{{ url('/') }}/{{ $s->img }}" alt="{{ $s->name }}" loading="lazy" onerror="this.style.display='none'">
                    </div>
                    @if (!empty($s->cat_name) && $s->cat_name !== 'N/a')<span class="chip grey" style="align-self:flex-start">{{ $s->cat_name }}</span>@endif
                    <h3>{{ $s->name }}</h3>
                    <p>{{ $clean($s->descr ?? '', 110) }}</p>
                    <span class="link-arrow">Learn more</span>
                </a>
            @endforeach
        </div>
        <div class="center-btn"><a href="#contact" class="btn btn-ghost">Not sure what you need? Talk to us</a></div>
    </div>
</section>

{{-- ===================== PROCESS ===================== --}}
<section id="process">
    <div class="wrap">
        <div class="sec-head center reveal">
            <span class="eyebrow">How we work</span>
            <h2 class="h2">From first call to launch day</h2>
            <p class="lead">A clear process, regular updates and no surprises along the way.</p>
        </div>
        <div class="steps">
            <div class="step reveal">
                <span class="num">01</span>
                <small>Step 1</small>
                <h3>Discover &amp; plan</h3>
                <p>We learn about your business, goals and customers, then send a clear scope, timeline and quote.</p>
            </div>
            <div class="step reveal">
                <span class="num">02</span>
                <small>Step 2</small>
                <h3>Design &amp; build</h3>
                <p>You review the designs before we write any code. Then we build, test and share progress as we go.</p>
            </div>
            <div class="step reveal">
                <span class="num">03</span>
                <small>Step 3</small>
                <h3>Launch &amp; grow</h3>
                <p>We put your site or app live, set up SEO and analytics, and keep supporting you after launch.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===================== SPLIT: DEVELOPMENT ===================== --}}
<section class="soft">
    <div class="wrap split">
        <div class="split-text reveal">
            <span class="eyebrow">Web &amp; app development</span>
            <h2 class="h2">Websites and apps built to load fast and sell more</h2>
            <p class="lead">Business websites, online stores, web portals and Android/iOS apps, designed mobile-first and built to grow with you.</p>
            <ul class="ticks">
                <li>Custom designs that match your brand, not a reused template</li>
                <li>Easy admin panel so you can update content yourself</li>
                <li>Secure, fast and tested on every screen size</li>
            </ul>
            <div class="split-cta">
                <a href="#contact" class="btn btn-primary">Start your project</a>
                <a href="#work" class="btn btn-ghost">See recent projects</a>
            </div>
        </div>
        <div class="panel reveal" aria-hidden="true">
            <div class="panel-head"><b>Project board</b><span class="sample">Sample</span></div>
            <div class="kanban">
                <div class="col">
                    <h4>Design <span>2</span></h4>
                    <div class="task">Home page layout<small><span class="chip amber">In review</span></small></div>
                    <div class="task">Brand colours<small><span class="chip ok">Approved</span></small></div>
                </div>
                <div class="col">
                    <h4>Build <span>2</span></h4>
                    <div class="task">Product catalogue<small><span class="chip">In progress</span></small></div>
                    <div class="task">Payment gateway<small><span class="chip">In progress</span></small></div>
                </div>
                <div class="col">
                    <h4>Live <span>1</span></h4>
                    <div class="task">Contact form<small><span class="chip ok">Done</span></small></div>
                </div>
            </div>
            <div class="deploy"><span class="ok">●</span> deploy → production <span style="margin-left:auto" class="ok">success</span></div>
        </div>
    </div>
</section>

{{-- ===================== SPLIT: SEO & MARKETING ===================== --}}
<section>
    <div class="wrap split rev">
        <div class="split-text reveal">
            <span class="eyebrow">SEO &amp; digital marketing</span>
            <h2 class="h2">Get found by the customers already searching for you</h2>
            <p class="lead">A great website only pays off when people see it. We improve your rankings, run campaigns and report what's working.</p>
            <ul class="ticks">
                <li>On-page SEO, technical fixes and local search for your area</li>
                <li>Social media and paid campaigns aimed at real leads</li>
                <li>Simple monthly reports on traffic, rankings and enquiries</li>
            </ul>
            <div class="split-cta">
                <a href="#contact" class="btn btn-primary">Get a free SEO check</a>
            </div>
        </div>
        <div class="panel reveal" aria-hidden="true">
            <div class="panel-head"><b>Organic visitors</b><span class="sample">Sample</span></div>
            <div class="chart">
                <i style="height:22%"></i><i style="height:30%"></i><i style="height:34%"></i><i style="height:45%"></i><i style="height:52%"></i><i style="height:64%"></i><i style="height:78%"></i><i style="height:95%"></i>
            </div>
            <div class="chart-x"><span>M1</span><span>M2</span><span>M3</span><span>M4</span><span>M5</span><span>M6</span><span>M7</span><span>M8</span></div>
            <div class="kw">
                <div>“best bakery near me” <em>▲ #3</em></div>
                <div>“custom cakes online” <em>▲ #5</em></div>
                <div>“birthday cake delivery” <em>▲ #8</em></div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== PORTFOLIO ===================== --}}
@if ($worksByCategory->count())
<section class="soft" id="work">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="eyebrow">Our work</span>
            <h2 class="h2">Recent projects we're proud of</h2>
            <p class="lead">A selection of websites, apps and campaigns we've delivered for our clients.</p>
        </div>
        <div class="tabs" role="tablist" aria-label="Filter projects">
            <button class="tab" role="tab" aria-selected="true" data-filter="all">All</button>
            @foreach ($worksByCategory as $cat => $w)
                <button class="tab" role="tab" aria-selected="false" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</button>
            @endforeach
        </div>
        <div class="grid-3" id="works">
            @foreach ($worksByCategory as $cat => $works)
                @foreach ($works as $work)
                    <article class="card work" data-cat="{{ \Illuminate\Support\Str::slug($cat) }}">
                        <div class="thumb"><img src="{{ asset($work->main_image) }}" alt="{{ $work->title }}" loading="lazy"></div>
                        <div class="body">
                            <span class="chip grey" style="align-self:flex-start">{{ $cat }}</span>
                            <h3>{{ $work->title }}</h3>
                            <p>{{ $clean(!empty($work->short_description) ? $work->short_description : ($work->description ?? ''), 100) }}</p>
                            <div style="display:flex;gap:18px;flex-wrap:wrap">
                                <a href="{{ route('portfolio.detail', \Illuminate\Support\Str::slug($work->title) . '-' . $work->id) }}" class="link-arrow">View project</a>
                                @if (!empty($work->visit_website))
                                    <a href="{{ $work->visit_website }}" target="_blank" rel="noopener" class="link-arrow">Visit site</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== WHY US ===================== --}}
<section>
    <div class="wrap why">
        <div class="reveal">
            <span class="eyebrow">Why {{ $siteName }}</span>
            <h2 class="h2">A partner you can rely on, before and after launch</h2>
            <p class="lead">We keep things simple: honest advice, clear pricing and a team that answers when you call.</p>
            <ul class="ticks">
                <li>One team for design, development and marketing</li>
                <li>Fixed, written quote before any work starts</li>
                <li>You own your website, domain and content</li>
                <li>Support and maintenance after go-live</li>
            </ul>
            <div class="split-cta"><a href="#contact" class="btn btn-primary">Talk to our team</a></div>
        </div>
        <div class="grid-2">
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg></span><h3>Mobile-first design</h3><p>Every page is designed for phones first, where most of your visitors are.</p></div>
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></span><h3>Fast loading</h3><p>Optimised images and clean code, so pages open quickly and rank better.</p></div>
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span><h3>SEO-ready builds</h3><p>Proper structure, meta tags and speed from day one, not added later.</p></div>
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span><h3>Secure by default</h3><p>SSL, secure forms and regular updates to keep your site and data safe.</p></div>
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></span><h3>Easy to update</h3><p>A simple admin panel to change text, photos and products yourself.</p></div>
            <div class="card reveal"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span><h3>Real support</h3><p>Talk to the people who built your project, by phone, email or WhatsApp.</p></div>
        </div>
    </div>
</section>

{{-- ===================== TESTIMONIALS ===================== --}}
@if ($testinomials->count())
<section class="soft">
    <div class="wrap">
        <div class="sec-head-row">
            <div class="sec-head reveal">
                <span class="eyebrow">Testimonials</span>
                <h2 class="h2">What our clients say</h2>
            </div>
            <div class="tst-nav">
                <button type="button" id="tstPrev" aria-label="Previous testimonials">←</button>
                <button type="button" id="tstNext" aria-label="Next testimonials">→</button>
            </div>
        </div>
        <div class="tst-track" id="tstTrack">
            @foreach ($testinomials as $t)
                <figure class="tst" style="margin:0">
                    <div class="stars" aria-label="5 out of 5">★★★★★</div>
                    <blockquote>“{{ $t->descr }}”</blockquote>
                    <figcaption class="who">
                        <span class="avatar">
                            @if (!empty($t->img))
                                <img src="{{ url('/') }}/{{ $t->img }}" alt="" loading="lazy" onerror="this.remove()">
                            @endif
                            {{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}
                        </span>
                        <span><b>{{ $t->name }}</b><small>{{ $t->designation }}</small></span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== FAQ ===================== --}}
<section id="faq">
    <div class="wrap faq">
        <div class="reveal">
            <span class="eyebrow">FAQ</span>
            <h2 class="h2">Frequently asked questions</h2>
            <p class="lead">Can't find your answer? Call us or send a message and we'll get back to you.</p>
            <div class="split-cta">
                <a href="#contact" class="btn btn-primary">Contact us</a>
                @if ($phone)<a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-ghost">Call {{ $phone }}</a>@endif
            </div>
        </div>
        <div>
            <details open>
                <summary>How much does a website cost?</summary>
                <p>It depends on the number of pages, features and integrations you need. After a short free call we send a fixed, written quote, so you know the full price before we start.</p>
            </details>
            <details>
                <summary>How long does it take to build?</summary>
                <p>A simple business website usually takes a few weeks. Online stores, portals and mobile apps take longer. You'll get a timeline with clear milestones in your quote.</p>
            </details>
            <details>
                <summary>Do you build mobile apps as well?</summary>
                <p>Yes. We build Android and iOS apps, and the web admin panels and APIs behind them.</p>
            </details>
            <details>
                <summary>Will my website be SEO-friendly?</summary>
                <p>Yes. Every site we build has clean structure, meta tags, fast loading and mobile-friendly design. We also offer ongoing SEO if you want to improve your rankings further.</p>
            </details>
            <details>
                <summary>Can you redesign my existing website?</summary>
                <p>Yes. We can refresh the design, move it to a faster platform and keep your existing content and search rankings safe during the switch.</p>
            </details>
            <details>
                <summary>Do you provide support after launch?</summary>
                <p>Yes. We offer maintenance for updates, backups, security fixes and content changes, so your site keeps running smoothly.</p>
            </details>
        </div>
    </div>
</section>

{{-- ===================== CONTACT / FINAL CTA ===================== --}}
<section class="cta-band" id="contact">
    <div class="wrap">
        <div class="cta-box contact-box">
            <div class="contact-copy">
                <h2 class="h2">Ready to start your project?</h2>
                <p class="lead">Tell us what you need and get a free consultation and quote. No obligation.</p>
                <ul class="ticks">
                    @if ($phone)<li><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></li>@endif
                    @if ($email)<li><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                    @if ($openTime)<li>{{ $openTime }}</li>@endif
                </ul>
            </div>
            <form class="qform" id="contactForm" novalidate>
                @csrf
                <div class="f2">
                    <label>Your name *<input type="text" name="name" required autocomplete="name"></label>
                    <label>Phone number *<input type="tel" name="mobile" required pattern="[0-9]{10,11}" inputmode="numeric" title="Enter a 10 or 11 digit phone number" autocomplete="tel"></label>
                </div>
                <label>Email address *<input type="email" name="email" required autocomplete="email"></label>
                <label>Project details *<textarea name="message" rows="4" required placeholder="What do you need? Website, app, SEO… and any timeline or budget."></textarea></label>
                <button type="submit" class="btn btn-primary">Send message</button>
                <p class="form-note" id="formNote" role="status" aria-live="polite">We usually reply within one working day.</p>
            </form>
        </div>
    </div>
</section>

</main>

{{-- ===================== FOOTER ===================== --}}
<footer>
    <div class="wrap">
        <div class="ft-grid">
            <div class="ft-brand">
                <img src="{{ $logo }}" alt="{{ $siteName }}">
                <p>We help businesses grow online with websites, mobile apps and digital marketing that bring in real customers.</p>
                <div class="social">
                    @foreach ($socials as $label => $href)
                        <a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ $label }}">{{ $label === 'YouTube' ? 'YT' : mb_substr($label, 0, 2) }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <h3>Services</h3>
                <ul>
                    @foreach ($our_services->take(7) as $s)
                        <li><a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3>Company</h3>
                <ul>
                    <li><a href="#work">Our work</a></li>
                    <li><a href="{{ url('package') }}">Packages</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#contact">Contact us</a></li>
                </ul>
            </div>
            <div>
                <h3>Get in touch</h3>
                <ul class="contact-list">
                    @if ($phone)
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></li>
                    @endif
                    @if ($email)
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                    @if ($openTime)
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg><span>{{ $openTime }}</span></li>
                    @endif
                    @if ($address)
                        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg><span>{{ $address }}</span></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="ft-bottom">
            <span>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <nav aria-label="Footer">
                <a href="{{ url('privacy-policy') }}">Privacy</a>
                <a href="{{ url('terms') }}">Terms</a>
                <a href="{{ url('refund-policy') }}">Refunds</a>
                <a href="{{ url('cookies-policy') }}">Cookies</a>
                <a href="{{ url('disclaimer') }}">Disclaimer</a>
                <a href="#main">Back to top ↑</a>
            </nav>
        </div>
    </div>
</footer>

<script>
(function () {
    // Header border on scroll
    var hdr = document.getElementById('hdr');
    var onScroll = function () { hdr.classList.toggle('scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    // Mobile menu
    var burger = document.getElementById('burger'), mnav = document.getElementById('mnav');
    burger.addEventListener('click', function () {
        var open = mnav.classList.toggle('open');
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mnav.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () { mnav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); });
    });

    // Services dropdown: tap support on touch devices
    document.querySelectorAll('.dd > button').forEach(function (b) {
        b.addEventListener('click', function () { b.parentNode.classList.toggle('open'); });
    });
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.dd.open').forEach(function (d) { if (!d.contains(e.target)) d.classList.remove('open'); });
    });

    // Portfolio filter
    var tabs = document.querySelectorAll('.tab');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
            var f = t.getAttribute('data-filter');
            document.querySelectorAll('#works .work').forEach(function (w) {
                w.hidden = !(f === 'all' || w.getAttribute('data-cat') === f);
            });
        });
    });

    // Testimonial arrows
    var track = document.getElementById('tstTrack');
    if (track) {
        var step = function () { var c = track.querySelector('.tst'); return c ? c.getBoundingClientRect().width + 20 : 300; };
        document.getElementById('tstPrev').addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
        document.getElementById('tstNext').addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
    }

    // Contact form → POST /contact-us (same endpoint the live homepage uses; returns JSON)
    var form = document.getElementById('contactForm');
    if (form) {
        var note = document.getElementById('formNote'), btn = form.querySelector('button[type=submit]');
        var defaultNote = note.textContent;
        var say = function (msg, cls) { note.textContent = msg; note.className = 'form-note' + (cls ? ' ' + cls : ''); };
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                var bad = form.querySelector(':invalid');
                say(bad && bad.name === 'mobile' ? 'Enter a 10 or 11 digit phone number.' : 'Please fill in all fields correctly.', 'err');
                if (bad) bad.focus();
                return;
            }
            btn.disabled = true; btn.textContent = 'Sending…'; say(defaultNote);
            fetch('{{ url('/contact-us') }}', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: new FormData(form)
            })
            .then(function (res) { return res.json().catch(function () { return null; }).then(function (d) { return { status: res.status, data: d }; }); })
            .then(function (r) {
                if (r.status === 200 && r.data && r.data.status === 'success') {
                    say(r.data.message || 'Thanks! We will contact you soon.', 'ok');
                    form.reset();
                } else if (r.status === 422 && r.data && r.data.errors) {
                    say(Object.values(r.data.errors)[0][0], 'err');
                } else if (r.status === 419) {
                    say('Your session expired. Please refresh the page and try again.', 'err');
                } else {
                    say((r.data && r.data.message) || 'Something went wrong. Please call or email us.', 'err');
                }
            })
            .catch(function () { say('Network error. Please check your connection and try again.', 'err'); })
            .then(function () { btn.disabled = false; btn.textContent = 'Send message'; });
        });
    }

    // Reveal on scroll
    var els = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { rootMargin: '0px 0px -60px 0px' });
        els.forEach(function (el) { io.observe(el); });
    } else {
        els.forEach(function (el) { el.classList.add('in'); });
    }
})();
</script>
</body>
</html>
