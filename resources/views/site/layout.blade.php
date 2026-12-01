<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName . ' – Websites, Mobile Apps & Digital Marketing')</title>
    <meta name="description" content="@yield('description', $siteName . ' designs, builds and grows websites, mobile apps and online stores, with SEO and digital marketing that brings in customers.')">
    @if (trim($__env->yieldContent('keywords')) !== '')<meta name="keywords" content="@yield('keywords')">@endif
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="theme-color" content="#0c0910">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', $siteName . ' – web, app and marketing studio')">
    <meta property="og:type" content="website">
    <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">
    <style>
        :root{
            --brand:#c3064f; --brand-2:#e2367a; --brand-600:#9d033f; --brand-50:#fdf0f5; --brand-100:#fadbe7;
            --accent:#fdb147; --accent-2:#ffd28a; --accent-50:#fff6e8;
            --ink:#16121a; --ink-2:#3f3945; --muted:#6c6672; --line:#ece7ef;
            --bg:#ffffff; --bg-soft:#f9f7fb; --night:#0c0910; --night-2:#16111c;
            --ok:#14804a; --ok-50:#e8f6ee; --err:#c0262d; --err-50:#fdecec;
            --radius:20px; --shadow:0 1px 2px rgba(22,18,26,.04),0 10px 30px rgba(22,18,26,.07);
            --shadow-lg:0 30px 80px rgba(22,18,26,.18);
            --grad:linear-gradient(120deg,var(--brand) 0%,var(--brand-2) 45%,var(--accent) 100%);
            --wrap:1200px; --ease:cubic-bezier(.2,.7,.2,1);
        }
        *,*::before,*::after{box-sizing:border-box}
        html{scroll-behavior:smooth;scroll-padding-top:90px}
        body{margin:0;font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink-2);background:var(--bg);font-size:16px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
        img{max-width:100%;display:block}
        a{color:inherit;text-decoration:none}
        h1,h2,h3,h4{color:var(--ink);margin:0;line-height:1.12;letter-spacing:-.025em}
        p{margin:0}
        .wrap{max-width:var(--wrap);margin:0 auto;padding:0 20px}
        .serif{font-family:"Instrument Serif",Georgia,serif;font-style:italic;font-weight:400;letter-spacing:-.01em}
        .grad-text{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
        .skip{position:absolute;left:-999px;top:8px;background:var(--ink);color:#fff;padding:8px 14px;border-radius:8px;z-index:200}
        .skip:focus{left:8px}
        :focus-visible{outline:3px solid var(--accent);outline-offset:3px;border-radius:8px}
        .progress{position:fixed;inset:0 0 auto 0;height:3px;z-index:120;background:var(--grad);transform-origin:0 50%;transform:scaleX(0)}

        /* Buttons */
        .btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;font:inherit;font-weight:700;font-size:15px;padding:14px 24px;border-radius:999px;border:1px solid transparent;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s,border-color .25s;white-space:nowrap;overflow:hidden;isolation:isolate;text-decoration:none}
        .btn:hover{transform:translateY(-2px)}
        .btn-primary{background:var(--grad);background-size:200% 100%;color:#fff;box-shadow:0 10px 30px rgba(195,6,79,.35)}
        .btn-primary:hover{background-position:100% 0;box-shadow:0 14px 40px rgba(195,6,79,.45)}
        .btn-primary::after{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgba(255,255,255,.45) 50%,transparent 70%);transform:translateX(-120%);z-index:-1}
        .btn-primary:hover::after{animation:shine 1s var(--ease)}
        @keyframes shine{to{transform:translateX(120%)}}
        .btn-ghost{background:#fff;color:var(--ink);border-color:var(--line)}
        .btn-ghost:hover{border-color:var(--ink)}
        .btn-glass{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.18);backdrop-filter:blur(8px)}
        .btn-glass:hover{background:rgba(255,255,255,.16)}
        .btn-sm{padding:10px 18px;font-size:14px}
        .btn:disabled{opacity:.7;cursor:wait;transform:none}
        .btn .arr{transition:transform .25s var(--ease)}
        .btn:hover .arr{transform:translateX(4px)}
        .link-arrow{display:inline-flex;align-items:center;gap:6px;font-weight:700;color:var(--brand)}
        .link-arrow::after{content:"→";transition:transform .2s}
        .link-arrow:hover::after{transform:translateX(4px)}

        /* Header */
        .hdr{position:fixed;inset:0 0 auto 0;z-index:100;transition:background .35s,box-shadow .35s,transform .35s var(--ease)}
        .hdr-in{display:flex;align-items:center;gap:28px;height:76px}
        .hdr.solid{background:rgba(255,255,255,.88);backdrop-filter:saturate(180%) blur(14px);box-shadow:0 1px 0 var(--line)}
        .hdr.hide{transform:translateY(-100%)}
        .brand{display:flex;align-items:center;background:#fff;border-radius:14px;padding:5px 10px;transition:box-shadow .3s}
        .hdr:not(.solid) .brand{box-shadow:0 6px 24px rgba(0,0,0,.25)}
        .brand img{height:40px;width:auto}
        .nav{display:flex;gap:2px;align-items:center;margin-left:8px}
        .nav>a,.nav .dd>button{font:inherit;font-weight:600;font-size:15px;color:rgba(255,255,255,.82);padding:9px 13px;border-radius:10px;background:none;border:0;cursor:pointer;transition:color .2s,background .2s}
        .nav>a:hover,.nav .dd>button:hover,.nav>a.active{color:#fff;background:rgba(255,255,255,.08)}
        .hdr.solid .nav>a,.hdr.solid .nav .dd>button{color:var(--ink-2)}
        .hdr.solid .nav>a:hover,.hdr.solid .nav .dd>button:hover,.hdr.solid .nav>a.active{color:var(--ink);background:var(--bg-soft)}
        .dd{position:relative}
        .dd>button::after{content:"";display:inline-block;width:6px;height:6px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);margin-left:8px;position:relative;top:-3px}
        .dd-menu{position:absolute;top:calc(100% + 10px);left:0;min-width:280px;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow-lg);padding:8px;opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .2s,transform .2s var(--ease),visibility .2s}
        .dd:hover .dd-menu,.dd:focus-within .dd-menu,.dd.open .dd-menu{opacity:1;visibility:visible;transform:none}
        .dd-menu a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-weight:600;font-size:14px;color:var(--ink-2)}
        .dd-menu a::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--grad);flex:none}
        .dd-menu a:hover,.dd-menu a.active{background:var(--brand-50);color:var(--brand)}
        .hdr-cta{margin-left:auto;display:flex;align-items:center;gap:16px}
        .hdr-phone{font-weight:600;font-size:14px;color:rgba(255,255,255,.85);display:flex;align-items:center;gap:8px}
        .hdr-phone i{width:8px;height:8px;border-radius:50%;background:#3ecf8e;animation:ping 2s infinite}
        @keyframes ping{0%{box-shadow:0 0 0 0 rgba(62,207,142,.6)}70%{box-shadow:0 0 0 8px rgba(62,207,142,0)}100%{box-shadow:0 0 0 0 rgba(62,207,142,0)}}
        .hdr.solid .hdr-phone{color:var(--ink-2)}
        .burger{display:none;margin-left:auto;width:46px;height:46px;border-radius:14px;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);cursor:pointer;align-items:center;justify-content:center}
        .hdr.solid .burger{border-color:var(--line);background:#fff}
        .burger span,.burger span::before,.burger span::after{display:block;width:18px;height:2px;background:#fff;position:relative;border-radius:2px;transition:transform .3s var(--ease),background .3s}
        .hdr.solid .burger span,.hdr.solid .burger span::before,.hdr.solid .burger span::after{background:var(--ink)}
        .burger span::before,.burger span::after{content:"";position:absolute;left:0}
        .burger span::before{top:-6px}.burger span::after{top:6px}
        .burger[aria-expanded="true"] span{background:transparent!important}
        .burger[aria-expanded="true"] span::before{transform:translateY(6px) rotate(45deg)}
        .burger[aria-expanded="true"] span::after{transform:translateY(-6px) rotate(-45deg)}
        .mnav{position:fixed;inset:76px 0 0 0;background:#fff;padding:12px 20px 32px;overflow:auto;opacity:0;visibility:hidden;transform:translateY(-10px);transition:opacity .25s,transform .25s var(--ease),visibility .25s}
        .mnav.open{opacity:1;visibility:visible;transform:none}
        .mnav a{display:block;padding:14px 4px;font-weight:700;font-size:18px;color:var(--ink);border-bottom:1px solid var(--line)}
        .mnav .sub a{padding-left:18px;font-weight:500;font-size:15px;color:var(--ink-2)}
        .mnav .btn{margin-top:20px;width:100%;border-bottom:0;color:#fff;font-size:16px}

        /* Sections & type */
        section{padding:110px 0;position:relative}
        .soft{background:var(--bg-soft)}
        .eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--brand);margin-bottom:16px}
        .eyebrow::before{content:"";width:22px;height:2px;background:var(--grad);border-radius:2px}
        .h2{font-size:clamp(30px,4vw,52px);font-weight:800}
        .lead{font-size:18px;color:var(--muted);margin-top:18px;max-width:640px}
        .sec-head{max-width:760px;margin-bottom:56px}
        .sec-head.center{margin-left:auto;margin-right:auto;text-align:center}
        .sec-head.center .lead{margin-left:auto;margin-right:auto}
        .sec-head.center .eyebrow::after{content:"";width:22px;height:2px;background:var(--grad);border-radius:2px}
        .sec-head-row{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:48px;flex-wrap:wrap}
        .sec-head-row .sec-head{margin-bottom:0}
        .chip{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;padding:5px 11px;border-radius:999px;background:var(--brand-50);color:var(--brand)}
        .chip.ok{background:var(--ok-50);color:var(--ok)}
        .chip.amber{background:var(--accent-50);color:#9a5c06}
        .chip.grey{background:#f1eef3;color:var(--muted)}
        .chip.glass{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.16)}
        .ticks{list-style:none;padding:0;margin:26px 0 0;display:grid;gap:14px}
        .ticks li{display:flex;gap:12px;align-items:flex-start}
        .ticks li::before{content:"✓";flex:none;width:24px;height:24px;border-radius:50%;background:var(--brand-50);color:var(--brand);display:grid;place-items:center;font-size:13px;font-weight:800;margin-top:1px}

        /* Reveal */
        .rv{opacity:0;transform:translateY(28px);transition:opacity .8s var(--ease),transform .8s var(--ease);transition-delay:calc(var(--i,0) * 90ms)}
        .rv.l{transform:translateX(-36px)}.rv.r{transform:translateX(36px)}.rv.s{transform:scale(.94)}
        .rv.in{opacity:1;transform:none}

        /* Dark backdrop pieces (hero + CTA) */
        .aurora{position:absolute;inset:0;z-index:-2;overflow:hidden;pointer-events:none}
        .aurora i{position:absolute;border-radius:50%;filter:blur(80px);opacity:.75;mix-blend-mode:screen;animation:drift 18s ease-in-out infinite alternate}
        .aurora i:nth-child(1){width:620px;height:620px;background:#c3064f;top:-220px;left:-160px}
        .aurora i:nth-child(2){width:520px;height:520px;background:#fdb147;top:-120px;right:-140px;opacity:.45;animation-duration:22s;animation-delay:-6s}
        .aurora i:nth-child(3){width:560px;height:560px;background:#6b2bd9;bottom:-280px;left:30%;opacity:.45;animation-duration:26s;animation-delay:-12s}
        @keyframes drift{0%{transform:translate(0,0) scale(1)}50%{transform:translate(80px,60px) scale(1.12)}100%{transform:translate(-60px,30px) scale(.95)}}
        .grid-bg{position:absolute;inset:0;z-index:-1;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 30%,#000 30%,transparent 75%);mask-image:radial-gradient(ellipse 70% 60% at 50% 30%,#000 30%,transparent 75%)}
        .stars{position:absolute;inset:0;z-index:-1;pointer-events:none}
        .stars b{position:absolute;width:3px;height:3px;border-radius:50%;background:#fff;opacity:0;animation:twinkle 4s ease-in-out infinite}
        @keyframes twinkle{50%{opacity:.8}}

        /* Inner-page hero */
        .page-hero{background:var(--night);color:#cfc8d6;padding:160px 0 90px;overflow:hidden;isolation:isolate}
        .page-hero .aurora i{opacity:.55}
        .crumbs{display:flex;flex-wrap:wrap;gap:8px;align-items:center;font-size:14px;font-weight:600;color:#9a91a3;margin-bottom:22px}
        .crumbs a{color:#cfc8d6;transition:color .2s}
        .crumbs a:hover{color:#fff}
        .crumbs span[aria-hidden]{opacity:.5}
        .page-hero h1{font-size:clamp(38px,5.4vw,68px);font-weight:800;color:#fff;line-height:1.05;max-width:900px}
        .page-hero .lead{color:#b9b1c1;font-size:19px;max-width:680px}
        .page-hero .hero-meta{display:flex;flex-wrap:wrap;gap:10px;margin-top:26px}
        .page-hero .hero-cta{display:flex;gap:12px;margin-top:32px;flex-wrap:wrap}

        /* Cards */
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:22px}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
        .card{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px;display:flex;flex-direction:column;transition:transform .4s var(--ease),box-shadow .4s,border-color .4s;transform-style:preserve-3d;overflow:hidden}
        .spot::before{content:"";position:absolute;inset:0;border-radius:inherit;background:radial-gradient(420px circle at var(--mx,50%) var(--my,50%),rgba(195,6,79,.10),transparent 45%);opacity:0;transition:opacity .4s;pointer-events:none}
        .spot:hover::before{opacity:1}
        a.card:hover,.card.lift:hover{box-shadow:var(--shadow-lg);border-color:transparent;transform:translateY(-4px)}
        .card h3{font-size:20px;font-weight:700;margin:18px 0 8px}
        .card p{color:var(--muted);font-size:15px;flex:1}
        .card .link-arrow{margin-top:20px;font-size:14px}
        .ico{width:48px;height:48px;border-radius:14px;background:var(--brand-50);color:var(--brand);display:grid;place-items:center;flex:none;transition:transform .5s var(--ease)}
        .card:hover .ico{transform:translateY(-4px) rotate(-6deg)}
        .ico svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .ico.amber{background:var(--accent-50);color:#9a5c06}
        .ico.grad{background:var(--grad);color:#fff;box-shadow:0 12px 26px rgba(195,6,79,.3)}

        /* Work cards (shared by home + portfolio detail) */
        .work{padding:0}
        .thumb{position:relative;display:block;aspect-ratio:16/10;overflow:hidden;background:var(--grad)}
        .thumb img{width:100%;height:100%;object-fit:cover;transition:transform .8s var(--ease)}
        .thumb.noimg::after{content:attr(data-initial);position:absolute;inset:0;display:grid;place-items:center;font-size:56px;font-weight:800;color:rgba(255,255,255,.9)}
        .work:hover .thumb img{transform:scale(1.08)}
        .thumb .overlay{position:absolute;inset:0;background:linear-gradient(180deg,transparent 40%,rgba(12,9,16,.85));display:flex;align-items:flex-end;padding:18px;opacity:0;transition:opacity .4s}
        .work:hover .overlay{opacity:1}
        .overlay span{color:#fff;font-weight:700;font-size:14px;transform:translateY(10px);transition:transform .4s var(--ease)}
        .work:hover .overlay span{transform:none}
        .work .body{padding:20px 22px 24px;display:flex;flex-direction:column;flex:1}
        .work h3{margin:12px 0 6px;font-size:18px}
        .work .links{display:flex;gap:18px;flex-wrap:wrap;margin-top:6px}

        /* Rich text from the admin editor */
        .prose{color:var(--ink-2);font-size:17px;line-height:1.75}
        .prose>*+*{margin-top:1.1em}
        .prose h1,.prose h2,.prose h3,.prose h4{margin-top:1.6em;line-height:1.25}
        .prose h1,.prose h2{font-size:28px}.prose h3{font-size:22px}.prose h4{font-size:19px}
        .prose a{color:var(--brand);text-decoration:underline;text-underline-offset:3px}
        .prose ul,.prose ol{padding-left:1.3em}
        .prose li+li{margin-top:.4em}
        .prose li::marker{color:var(--brand)}
        .prose img{border-radius:16px;height:auto}
        .prose blockquote{margin:0;padding:16px 22px;border-left:4px solid var(--brand);background:var(--brand-50);border-radius:0 14px 14px 0}
        .prose table{width:100%;border-collapse:collapse;font-size:15px}
        .prose td,.prose th{border:1px solid var(--line);padding:10px}
        .prose strong{color:var(--ink)}

        /* Forms */
        .field{position:relative}
        .field input,.field textarea,.field select{font:inherit;font-weight:500;font-size:15px;color:var(--ink);padding:22px 14px 8px;border:1px solid var(--line);border-radius:12px;background:var(--bg-soft);width:100%;resize:vertical;transition:border-color .2s,box-shadow .2s,background .2s}
        .field label{position:absolute;left:15px;top:15px;font-size:15px;color:var(--muted);pointer-events:none;transition:all .2s var(--ease)}
        .field input:focus,.field textarea:focus{outline:none;border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px var(--brand-50)}
        .field input:focus+label,.field input:not(:placeholder-shown)+label,.field textarea:focus+label,.field textarea:not(:placeholder-shown)+label{top:6px;font-size:11px;font-weight:700;color:var(--brand);letter-spacing:.04em;text-transform:uppercase}
        .alert{display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border-radius:12px;font-size:14px;font-weight:600}
        .alert.err{background:var(--err-50);color:var(--err)}
        .alert.ok{background:var(--ok-50);color:var(--ok)}

        /* Contact block (partial) */
        .contact{padding:40px 0 110px}
        .cta-box{position:relative;border-radius:32px;padding:3px;background:conic-gradient(from var(--ang,0deg),var(--brand),var(--accent),#6b2bd9,var(--brand));animation:rot 8s linear infinite}
        @property --ang{syntax:"<angle>";initial-value:0deg;inherits:false}
        @keyframes rot{to{--ang:360deg}}
        .cta-inner{position:relative;border-radius:30px;background:var(--night);padding:64px 56px;overflow:hidden;display:grid;grid-template-columns:.9fr 1.1fr;gap:56px;align-items:center;color:#cfc8d6;isolation:isolate}
        .cta-inner .aurora i{opacity:.4}
        .cta-inner h2{color:#fff}
        .cta-inner .lead{color:#b9b1c1}
        .cta-inner .ticks li{color:#e9e5ec}
        .cta-inner .ticks li::before{background:rgba(255,255,255,.1);color:var(--accent)}
        .cta-inner .ticks a:hover{color:#fff;text-decoration:underline}
        .qform{background:#fff;border-radius:22px;padding:28px;display:grid;gap:14px;color:var(--ink-2);box-shadow:0 30px 80px rgba(0,0,0,.35)}
        .qform h3{font-size:20px}
        .qform .f2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .qform .btn{width:100%}
        .form-note{font-size:13px;color:var(--muted);text-align:center}
        .form-note.ok{color:var(--ok);font-weight:700}
        .form-note.err{color:var(--err);font-weight:700}

        /* Footer */
        footer.site{background:var(--night);color:#a49cad;padding:80px 0 30px;font-size:15px;position:relative;overflow:hidden}
        .ft-big{font-weight:800;font-size:clamp(56px,13vw,190px);line-height:.9;letter-spacing:-.05em;color:transparent;-webkit-text-stroke:1px rgba(255,255,255,.08);white-space:nowrap;margin-top:60px;user-select:none}
        .ft-grid{display:grid;grid-template-columns:1.4fr repeat(3,1fr);gap:44px}
        .ft-brand img{height:56px;width:auto;background:#fff;border-radius:14px;padding:6px 10px}
        .ft-brand p{margin-top:20px;max-width:340px}
        footer.site h3{color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.12em;margin-bottom:18px}
        footer.site ul{list-style:none;padding:0;margin:0;display:grid;gap:11px}
        footer.site a{transition:color .2s}
        footer.site a:hover{color:#fff}
        .contact-list li{display:flex;gap:10px}
        .contact-list svg{width:18px;height:18px;flex:none;margin-top:3px;color:var(--accent)}
        .social{display:flex;gap:10px;margin-top:24px}
        .social a{width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,.15);display:grid;place-items:center;font-size:12px;font-weight:800;color:#fff;transition:all .25s}
        .social a:hover{background:var(--brand);border-color:var(--brand);transform:translateY(-3px)}
        .ft-bottom{border-top:1px solid rgba(255,255,255,.08);margin-top:24px;padding-top:24px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:14px}
        .ft-bottom nav{display:flex;gap:20px;flex-wrap:wrap}

        /* Back to top */
        .totop{position:fixed;right:22px;bottom:22px;z-index:90;width:52px;height:52px;border-radius:50%;border:0;background:#fff;box-shadow:var(--shadow-lg);cursor:pointer;display:grid;place-items:center;opacity:0;visibility:hidden;transform:translateY(16px);transition:all .3s var(--ease)}
        .totop.show{opacity:1;visibility:visible;transform:none}
        .totop svg{position:absolute;inset:0;transform:rotate(-90deg)}
        .totop circle{fill:none;stroke:var(--brand);stroke-width:3;stroke-dasharray:151;stroke-dashoffset:calc(151 - 151 * var(--p,0));stroke-linecap:round}
        .totop b{font-size:18px;color:var(--ink)}

        /* Lightbox */
        .lightbox{position:fixed;inset:0;z-index:300;background:rgba(12,9,16,.92);display:grid;place-items:center;padding:30px;opacity:0;visibility:hidden;transition:opacity .3s,visibility .3s}
        .lightbox.open{opacity:1;visibility:visible}
        .lightbox img{max-width:min(1200px,100%);max-height:88vh;border-radius:16px;box-shadow:0 30px 90px rgba(0,0,0,.6);transform:scale(.94);transition:transform .4s var(--ease)}
        .lightbox.open img{transform:none}
        .lightbox button{position:absolute;top:20px;right:20px;width:48px;height:48px;border-radius:50%;border:0;background:#fff;font-size:22px;cursor:pointer}

        @media (max-width:1080px){
            .nav,.hdr-cta{display:none}
            .burger{display:inline-flex}
            .grid-4{grid-template-columns:repeat(2,1fr)}
            .ft-grid{grid-template-columns:1fr 1fr}
        }
        @media (max-width:900px){
            section{padding:84px 0}
            .page-hero{padding:130px 0 70px}
            .grid-3{grid-template-columns:1fr 1fr}
            .cta-inner{grid-template-columns:1fr;gap:40px;padding:48px 32px}
        }
        @media (max-width:600px){
            .wrap{padding:0 16px}
            .grid-2,.grid-3,.grid-4{grid-template-columns:1fr}
            .cta-box{border-radius:24px}.cta-inner{padding:36px 18px;border-radius:22px}
            .qform{padding:20px}.qform .f2{grid-template-columns:1fr}
            .ft-grid{grid-template-columns:1fr}
            .page-hero .hero-cta .btn{flex:1}
        }
        @media (prefers-reduced-motion:reduce){
            *,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}
            .rv{opacity:1!important;transform:none!important}
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">
<a href="#main" class="skip">Skip to content</a>
<div class="progress" id="progress" aria-hidden="true"></div>

@php $here = url()->current(); $homeAnchor = fn($id) => $homeUrl . '#' . $id; @endphp
<header class="hdr" id="hdr">
    <div class="wrap hdr-in">
        <a href="{{ $homeUrl }}" class="brand" aria-label="{{ $siteName }} home"><img src="{{ $logo }}" alt="{{ $siteName }}"></a>
        <nav class="nav" aria-label="Main">
            @if ($navServices->count())
            <div class="dd">
                <button type="button" aria-haspopup="true">Services</button>
                <div class="dd-menu">
                    @foreach ($navServices as $s)<a href="{{ $serviceUrl($s) }}" @class(['active' => $here === $serviceUrl($s)])>{{ $s->name }}</a>@endforeach
                </div>
            </div>
            @endif
            <a href="{{ $homeAnchor('work') }}">Our work</a>
            <a href="{{ $homeAnchor('process') }}">Process</a>
            <a href="{{ $homeAnchor('team') }}">Team</a>
            <a href="{{ url('user-login') }}" @class(['active' => $here === url('user-login')])>Client login</a>
            <a href="{{ url('contact-us') }}" @class(['active' => $here === url('contact-us')])>Contact</a>
        </nav>
        <div class="hdr-cta">
            @if ($phone)<a class="hdr-phone" href="tel:{{ $tel }}"><i></i>{{ $phone }}</a>@endif
            <a href="@yield('quote_link', url('contact-us') . '#quote')" class="btn btn-primary btn-sm">Get a free quote <span class="arr">→</span></a>
        </div>
        <button class="burger" id="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mnav"><span></span></button>
    </div>
    <nav class="mnav" id="mnav" aria-label="Mobile">
        <a href="{{ $homeUrl }}">Home</a>
        <a href="{{ $homeAnchor('services') }}">Services</a>
        <div class="sub">@foreach ($navServices as $s)<a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a>@endforeach</div>
        <a href="{{ $homeAnchor('work') }}">Our work</a>
        <a href="{{ $homeAnchor('team') }}">Team</a>
        <a href="{{ url('user-login') }}">Client login</a>
        <a href="{{ url('contact-us') }}">Contact</a>
        <a href="@yield('quote_link', url('contact-us') . '#quote')" class="btn btn-primary">Get a free quote →</a>
    </nav>
</header>

<main id="main">
    @yield('content')
</main>

<footer class="site">
    <div class="wrap">
        <div class="ft-grid">
            <div class="ft-brand">
                <img src="{{ $logo }}" alt="{{ $siteName }}">
                <p>We help businesses grow online with websites, mobile apps and digital marketing that bring in real customers.</p>
                @if (count($socials))
                    <div class="social">
                        @foreach ($socials as $label => $href)<a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ $label }}">{{ $label === 'YouTube' ? 'YT' : mb_substr($label, 0, 2) }}</a>@endforeach
                    </div>
                @endif
            </div>
            <div>
                <h3>Services</h3>
                <ul>@foreach ($navServices->take(7) as $s)<li><a href="{{ $serviceUrl($s) }}">{{ $s->name }}</a></li>@endforeach</ul>
            </div>
            <div>
                <h3>Company</h3>
                <ul>
                    <li><a href="{{ $homeUrl }}">Home</a></li>
                    <li><a href="{{ $homeAnchor('work') }}">Our work</a></li>
                    <li><a href="{{ $homeAnchor('team') }}">Team</a></li>
                    <li><a href="{{ url('contact-us') }}">Contact us</a></li>
                    <li><a href="{{ url('user-login') }}">Client login</a></li>
                </ul>
            </div>
            <div>
                <h3>Get in touch</h3>
                <ul class="contact-list">
                    @if ($phone)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><a href="tel:{{ $tel }}">{{ $phone }}</a></li>@endif
                    @if ($email)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
                    @if ($openTime)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg><span>{{ $openTime }}</span></li>@endif
                    @if ($address)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg><span>{{ $address }}</span></li>@endif
                </ul>
            </div>
        </div>
        <div class="ft-big" aria-hidden="true">{{ strtolower($siteName) }}</div>
        <div class="ft-bottom">
            <span>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <nav aria-label="Legal">
                <a href="{{ url('privacy-policy') }}">Privacy</a>
                <a href="{{ url('terms') }}">Terms</a>
                <a href="{{ url('refund-policy') }}">Refunds</a>
                <a href="{{ url('cookies-policy') }}">Cookies</a>
                <a href="{{ url('disclaimer') }}">Disclaimer</a>
            </nav>
        </div>
    </div>
</footer>

<button class="totop" id="totop" type="button" aria-label="Back to top">
    <svg viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><b>↑</b>
</button>
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image preview"><button type="button" aria-label="Close">×</button><img alt=""></div>

<script>
window.Site = (function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* Header state, progress bar, back-to-top */
    var hdr = $('#hdr'), prog = $('#progress'), totop = $('#totop'), mnav = $('#mnav'), burger = $('#burger');
    var lastY = 0, ticking = false, scrollHooks = [];
    function onScroll() {
        var y = window.scrollY, h = document.documentElement.scrollHeight - innerHeight, p = h > 0 ? y / h : 0;
        hdr.classList.toggle('solid', y > 40 || mnav.classList.contains('open') || document.body.classList.contains('light-top'));
        hdr.classList.toggle('hide', y > 500 && y > lastY && !mnav.classList.contains('open'));
        prog.style.transform = 'scaleX(' + p + ')';
        totop.classList.toggle('show', y > 700);
        totop.style.setProperty('--p', p.toFixed(3));
        scrollHooks.forEach(function (fn) { fn(y); });
        lastY = y; ticking = false;
    }
    window.addEventListener('scroll', function () { if (!ticking) { requestAnimationFrame(onScroll); ticking = true; } }, { passive: true });
    totop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });

    /* Mobile menu */
    function setMenu(open) { mnav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open ? 'true' : 'false'); document.body.style.overflow = open ? 'hidden' : ''; onScroll(); }
    burger.addEventListener('click', function () { setMenu(!mnav.classList.contains('open')); });
    $$('a', mnav).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setMenu(false); closeLightbox(); } });

    /* Services dropdown on touch */
    $$('.dd > button').forEach(function (b) { b.addEventListener('click', function () { b.parentNode.classList.toggle('open'); }); });
    document.addEventListener('click', function (e) { $$('.dd.open').forEach(function (d) { if (!d.contains(e.target)) d.classList.remove('open'); }); });

    /* Twinkling stars */
    $$('.stars').forEach(function (box) {
        if (reduce) return;
        for (var i = 0; i < 36; i++) {
            var b = document.createElement('b');
            b.style.left = (Math.random() * 100) + '%'; b.style.top = (Math.random() * 90) + '%';
            b.style.animationDelay = (Math.random() * 4) + 's'; b.style.animationDuration = (3 + Math.random() * 4) + 's';
            box.appendChild(b);
        }
    });

    /* Count-up numbers */
    function countUp(el) {
        var to = parseInt(el.getAttribute('data-to'), 10) || 0;
        if (reduce) { el.textContent = to.toLocaleString('en-IN'); return; }
        var start = null, dur = 1800;
        function step(ts) {
            if (!start) start = ts;
            var p = Math.min(1, (ts - start) / dur), e = 1 - Math.pow(1 - p, 4);
            el.textContent = Math.round(to * e).toLocaleString('en-IN');
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
        setTimeout(function () { el.textContent = to.toLocaleString('en-IN'); }, dur + 300);
    }

    /* Reveal: anything inside the first (hero) section shows at once; the rest on scroll */
    var firstSection = $('main > section, main > header');
    if (firstSection) { $$('.rv', firstSection).forEach(function (el) { el.classList.add('in'); }); setTimeout(function () { $$('.count', firstSection).forEach(countUp); }, reduce ? 0 : 500); }
    var revealables = $$('.rv, .reveal-group').filter(function (el) { return !firstSection || !firstSection.contains(el); });
    if ('IntersectionObserver' in window && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                e.target.classList.add('in');
                $$('.count', e.target).forEach(countUp);
                io.unobserve(e.target);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        revealables.forEach(function (el) { io.observe(el); });
    } else {
        revealables.forEach(function (el) { el.classList.add('in'); });
        $$('.count').forEach(countUp);
    }

    /* Cursor spotlight + gentle tilt */
    if (finePointer && !reduce) {
        $$('.spot').forEach(function (c) {
            c.addEventListener('mousemove', function (e) {
                var r = c.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top;
                c.style.setProperty('--mx', x + 'px'); c.style.setProperty('--my', y + 'px');
                if (c.classList.contains('tilt')) {
                    c.style.transform = 'perspective(900px) rotateX(' + ((y / r.height - .5) * -6) + 'deg) rotateY(' + ((x / r.width - .5) * 6) + 'deg) translateY(-6px)';
                }
            });
            c.addEventListener('mouseleave', function () { c.style.transform = ''; });
        });
    }

    /* Lightbox for any [data-zoom] element */
    var lb = $('#lightbox'), lbImg = $('img', lb);
    function closeLightbox() { lb.classList.remove('open'); }
    $$('[data-zoom]').forEach(function (el) {
        el.style.cursor = 'zoom-in';
        el.addEventListener('click', function (e) { e.preventDefault(); lbImg.src = el.getAttribute('data-zoom'); lbImg.alt = el.getAttribute('data-alt') || ''; lb.classList.add('open'); $('button', lb).focus(); });
    });
    lb.addEventListener('click', function (e) { if (e.target !== lbImg) closeLightbox(); });

    /* Contact forms: POST /contact-us (JSON) */
    $$('form[data-contact]').forEach(function (form) {
        var note = $('.form-note', form), btn = $('button[type=submit]', form), btnHTML = btn.innerHTML, defaultNote = note.textContent;
        var say = function (msg, cls) { note.textContent = msg; note.className = 'form-note' + (cls ? ' ' + cls : ''); };
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                var bad = $(':invalid', form);
                say(bad && bad.name === 'mobile' ? 'Enter a 10 or 11 digit phone number.' : bad && bad.type === 'email' ? 'Enter a valid email address.' : 'Please fill in all the fields.', 'err');
                if (bad) bad.focus();
                return;
            }
            btn.disabled = true; btn.textContent = 'Sending…'; say(defaultNote);
            fetch('{{ url('/contact-us') }}', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: new FormData(form) })
            .then(function (res) { return res.json().catch(function () { return null; }).then(function (d) { return { status: res.status, data: d }; }); })
            .then(function (r) {
                if (r.status === 200 && r.data && r.data.status === 'success') { say(r.data.message || 'Thanks! We will contact you soon.', 'ok'); form.reset(); }
                else if (r.status === 422 && r.data && r.data.errors) { say(Object.values(r.data.errors)[0][0], 'err'); }
                else if (r.status === 419) { say('Your session expired. Please refresh the page and try again.', 'err'); }
                else { say((r.data && r.data.message) || 'Something went wrong. Please call or email us.', 'err'); }
            })
            .catch(function () { say('Network error. Please check your connection and try again.', 'err'); })
            .then(function () { btn.disabled = false; btn.innerHTML = btnHTML; });
        });
    });

    onScroll();
    return { $: $, $$: $$, reduce: reduce, finePointer: finePointer, onScroll: function (fn) { scrollHooks.push(fn); fn(window.scrollY); }, countUp: countUp };
})();
</script>
@stack('scripts')
</body>
</html>
