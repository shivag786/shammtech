@extends('site.layout')

@php
    $tags = collect(explode(',', (string) ($work->meta_keywords ?? '')))->map(fn($t) => trim($t))->filter()->unique()->values();
    $year = !empty($work->created_at) ? \Carbon\Carbon::parse($work->created_at)->format('Y') : null;
    $host = !empty($work->visit_website) ? preg_replace('#^www\.#', '', parse_url($work->visit_website, PHP_URL_HOST) ?: $work->visit_website) : null;
    $summary = !empty($work->short_description) ? $work->short_description : $clean($work->description ?? '', 200);
@endphp

@section('title', ($work->meta_title ?: $work->title) . ' – ' . $siteName)
@section('description', $work->meta_description ?: $clean($summary, 155))
@section('keywords', $tags->implode(', '))
@section('quote_link', '#quote')

@push('styles')
<style>
    .case-hero{padding-bottom:220px}
    .case-hero .lead{max-width:760px}
    .facts-row{display:flex;flex-wrap:wrap;gap:28px;margin-top:34px;padding-top:26px;border-top:1px solid rgba(255,255,255,.1)}
    .facts-row div{min-width:120px}
    .facts-row small{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:#8f879a;font-weight:700}
    .facts-row b{color:#fff;font-size:16px}
    .facts-row a b{text-decoration:underline;text-underline-offset:4px;text-decoration-color:rgba(255,255,255,.3)}
    .showcase{margin-top:-190px;position:relative;z-index:2;padding:0}
    .bframe{border-radius:22px;background:#fff;box-shadow:0 50px 120px rgba(22,18,26,.28);overflow:hidden;border:1px solid var(--line)}
    .bframe-bar{display:flex;align-items:center;gap:6px;padding:12px 16px;border-bottom:1px solid var(--line);background:var(--bg-soft)}
    .bframe-bar i{width:11px;height:11px;border-radius:50%}
    .bframe-bar i:nth-child(1){background:#ff6b6b}.bframe-bar i:nth-child(2){background:#ffc14d}.bframe-bar i:nth-child(3){background:#3ecf8e}
    .bframe-bar span{margin-left:12px;flex:1;max-width:420px;background:#fff;border:1px solid var(--line);border-radius:8px;font-size:13px;color:var(--muted);padding:6px 12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .bframe-shot{position:relative;display:block;max-height:640px;overflow:hidden;background:var(--grad)}
    .bframe-shot img{width:100%;height:auto;transition:transform 1s var(--ease)}
    .bframe-shot:hover img{transform:scale(1.03)}
    .bframe-shot.noimg{height:420px}
    .bframe-shot.noimg::after{content:attr(data-initial);position:absolute;inset:0;display:grid;place-items:center;font-size:120px;font-weight:800;color:rgba(255,255,255,.9)}
    .zoom-hint{position:absolute;right:16px;bottom:16px;background:rgba(12,9,16,.75);color:#fff;font-size:13px;font-weight:700;padding:8px 14px;border-radius:999px;backdrop-filter:blur(6px)}
    .case-layout{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:56px;align-items:start}
    .aside{position:sticky;top:100px;display:grid;gap:20px}
    .facts dl{margin:6px 0 0;display:grid;gap:0}
    .facts dl div{display:flex;justify-content:space-between;gap:14px;padding:14px 0;border-bottom:1px solid var(--line)}
    .facts dl div:last-child{border-bottom:0}
    .facts dt{color:var(--muted);font-size:14px}
    .facts dd{margin:0;font-weight:700;color:var(--ink);text-align:right;word-break:break-word}
    .facts dd a{color:var(--brand)}
    .tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
    .side-cta{background:var(--night);color:#cfc8d6;border:0;overflow:hidden;isolation:isolate}
    .side-cta h3{color:#fff;margin-top:0}
    .side-cta p{color:#b9b1c1}
    .side-cta .btn{margin-top:18px}
    .side-cta::after{content:"";position:absolute;width:300px;height:300px;right:-120px;top:-120px;border-radius:50%;background:radial-gradient(closest-side,rgba(195,6,79,.7),transparent);z-index:-1;animation:drift 12s ease-in-out infinite alternate}
    .card h4{font-size:13px;text-transform:uppercase;letter-spacing:.12em;color:var(--muted)}
    @media (max-width:980px){ .case-layout{grid-template-columns:1fr} .aside{position:static} }
    @media (max-width:600px){ .case-hero{padding-bottom:160px} .showcase{margin-top:-130px} }
</style>
@endpush

@section('content')
<section class="page-hero case-hero">
    <div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="stars" aria-hidden="true"></div>
    <div class="wrap">
        <nav class="crumbs rv" aria-label="Breadcrumb"><a href="{{ $homeUrl }}">Home</a><span aria-hidden="true">/</span><a href="{{ $homeUrl }}#work">Our work</a><span aria-hidden="true">/</span><span>{{ \Illuminate\Support\Str::limit($work->title, 40) }}</span></nav>
        @if (!empty($work->category_name))<span class="chip glass rv" style="--i:1">{{ $work->category_name }}</span>@endif
        <h1 class="rv" style="--i:1;margin-top:18px">{{ $work->title }}</h1>
        @if ($summary)<p class="lead rv" style="--i:2">{{ $clean($summary, 260) }}</p>@endif
        <div class="hero-cta rv" style="--i:3">
            @if (!empty($work->visit_website))<a href="{{ $work->visit_website }}" target="_blank" rel="noopener" class="btn btn-primary">Visit live site <span class="arr">↗</span></a>@endif
            <a href="#quote" class="btn btn-glass">Start a similar project</a>
        </div>
        <div class="facts-row rv" style="--i:4">
            @if (!empty($work->category_name))<div><small>Category</small><b>{{ $work->category_name }}</b></div>@endif
            @if ($year)<div><small>Year</small><b>{{ $year }}</b></div>@endif
            @if ($host)<div><small>Website</small><a href="{{ $work->visit_website }}" target="_blank" rel="noopener"><b>{{ $host }}</b></a></div>@endif
            <div><small>Delivered by</small><b>{{ $siteName }}</b></div>
        </div>
    </div>
</section>

<section class="showcase">
    <div class="wrap">
        <div class="bframe rv s">
            <div class="bframe-bar"><i></i><i></i><i></i><span>{{ $host ?: \Illuminate\Support\Str::slug($work->title) . '.com' }}</span></div>
            @if (!empty($work->main_image))
                <a href="{{ asset($work->main_image) }}" class="bframe-shot" data-initial="{{ $initials($work->title) }}" data-zoom="{{ asset($work->main_image) }}" data-alt="{{ $work->title }}">
                    <img src="{{ asset($work->main_image) }}" alt="{{ $work->title }}" onerror="this.parentNode.classList.add('noimg');this.parentNode.removeAttribute('data-zoom');this.nextElementSibling.remove();this.remove()">
                    <span class="zoom-hint">Click to enlarge</span>
                </a>
            @else
                <div class="bframe-shot noimg" data-initial="{{ $initials($work->title) }}"></div>
            @endif
        </div>
    </div>
</section>

<section>
    <div class="wrap case-layout">
        <article>
            <span class="eyebrow rv">About this project</span>
            <h2 class="h2 rv" style="--i:1;margin-bottom:28px">Project <span class="serif grad-text">overview</span></h2>
            <div class="prose rv" style="--i:2">
                @if (!empty($work->description)){!! $rich($work->description) !!}@elseif (!empty($work->short_description))<p>{{ $work->short_description }}</p>@else<p>Details for this project are coming soon.</p>@endif
            </div>
        </article>
        <aside class="aside">
            <div class="card facts rv r">
                <h4>Project facts</h4>
                <dl>
                    <div><dt>Client</dt><dd>{{ $work->title }}</dd></div>
                    @if (!empty($work->category_name))<div><dt>Category</dt><dd>{{ $work->category_name }}</dd></div>@endif
                    @if ($year)<div><dt>Year</dt><dd>{{ $year }}</dd></div>@endif
                    @if ($host)<div><dt>Website</dt><dd><a href="{{ $work->visit_website }}" target="_blank" rel="noopener">{{ $host }} ↗</a></dd></div>@endif
                </dl>
                @if ($tags->count())
                    <h4 style="margin-top:18px">Technologies &amp; tags</h4>
                    <div class="tags">@foreach ($tags as $t)<span class="chip">{{ $t }}</span>@endforeach</div>
                @endif
            </div>
            <div class="card side-cta rv r" style="--i:1">
                <h3>Want something like this?</h3>
                <p>Tell us about your project and get a free quote.</p>
                <a href="#quote" class="btn btn-primary">Start your project <span class="arr">→</span></a>
            </div>
        </aside>
    </div>
</section>

@if ($related_works->count())
<section class="soft">
    <div class="wrap">
        <div class="sec-head-row">
            <div class="sec-head">
                <span class="eyebrow rv">More work</span>
                <h2 class="h2 rv" style="--i:1">Related <span class="serif grad-text">projects</span></h2>
            </div>
            <a href="{{ $homeUrl }}#work" class="btn btn-ghost rv">All projects <span class="arr">→</span></a>
        </div>
        <div class="grid-3">
            @foreach ($related_works->take(3) as $k => $rw)@include('site.partials.work-card', ['work' => $rw, 'i' => $k])@endforeach
        </div>
    </div>
</section>
@endif

@include('site.partials.contact', ['contactId' => 'quote', 'contactSoft' => !$related_works->count(), 'contactTitle' => 'Want a project like <span class="serif grad-text">this one?</span>', 'contactPrefill' => 'Hi, I saw your work on ' . $work->title . ' and would like something similar.'])
@endsection
