@extends('new_front_layout.main')
@section('title', $work->title . ' — Shammtech Portfolio')
@section('meta_title', $work->meta_title . ' — Shammtech Portfolio')
@section('meta_description', $work->meta_description . ' — Shammtech Portfolio')
@section('meta_keywords', $work->meta_keywords . ' — Shammtech Portfolio')
@section('content')

{{-- ═══════════════════════════════════════════════
     DETAIL PAGE STYLES
═══════════════════════════════════════════════ --}}
<style>
/* ── Fonts ── */
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap');

/* ── Variables (inherits from main, safe to re-declare) ── */
:root {
  --bg:       #080c12;
  --surface:  #0e1420;
  --surface2: #141c2b;
  --border:   rgba(255,255,255,0.07);
  --accent:   #4f8eff;
  --accent2:  #00e5c3;
  --text:     #e8eaf0;
  --muted:    #6b7694;
  --radius:   14px;
  --ease:     cubic-bezier(.4,0,.2,1);
}

/* ── Page wrapper ── */
.pd-page {
  background: var(--bg);
  color: var(--text);
  font-family: 'DM Sans', sans-serif;
  min-height: 100vh;
}

/* ════════════════════════════════
   HERO BANNER
════════════════════════════════ */
.pd-hero {
  position: relative;
  height: clamp(320px, 55vw, 580px);
  overflow: hidden;
  display: flex;
  align-items: flex-end;
}

.pd-hero-img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform-origin: center;
  animation: heroZoom 14s ease-in-out infinite alternate;
}

@keyframes heroZoom {
  from { transform: scale(1); }
  to   { transform: scale(1.06); }
}

.pd-hero-gradient {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to top,
    var(--bg) 0%,
    rgba(8,12,18,0.75) 40%,
    rgba(8,12,18,0.2) 100%
  );
  z-index: 1;
}

.pd-hero-content {
  position: relative;
  z-index: 2;
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 32px 48px;
}

.pd-breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.78rem;
  color: var(--muted);
  margin-bottom: 20px;
  animation: fadeUp 0.6s var(--ease) both;
}
.pd-breadcrumb a {
  color: var(--muted);
  text-decoration: none;
  transition: color 0.2s;
}
.pd-breadcrumb a:hover { color: var(--accent2); }
.pd-breadcrumb svg { opacity: 0.4; }

.pd-cat-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.74rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--accent2);
  background: rgba(0,229,195,0.1);
  border: 1px solid rgba(0,229,195,0.2);
  padding: 5px 14px;
  border-radius: 100px;
  margin-bottom: 16px;
  animation: fadeUp 0.6s 0.1s var(--ease) both;
}
.pd-cat-pill::before {
  content: '';
  display: block;
  width: 6px; height: 6px;
  border-radius: 50%;
  background: var(--accent2);
}

.pd-hero-title {
  font-family: 'Syne', sans-serif;
  font-size: clamp(2rem, 5vw, 3.6rem);
  font-weight: 800;
  line-height: 1.1;
  letter-spacing: -0.02em;
  color: #fff;
  animation: fadeUp 0.6s 0.15s var(--ease) both;
  margin-bottom: 0;
}

/* no-image fallback hero */
.pd-hero-fallback {
  position: absolute;
  inset: 0;
}

/* ════════════════════════════════
   BODY LAYOUT
════════════════════════════════ */
.pd-body {
  max-width: 1200px;
  margin: 0 auto;
  padding: 56px 32px 100px;
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 56px;
  align-items: start;
}

@media (max-width: 900px) {
  .pd-body { grid-template-columns: 1fr; gap: 40px; padding: 40px 20px 80px; }
}

/* ════════════════════════════════
   MAIN CONTENT (LEFT)
════════════════════════════════ */
.pd-main { min-width: 0; }

/* Section heading */
.pd-section-label {
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--accent);
  margin-bottom: 10px;
}

.pd-section-title {
  font-family: 'Syne', sans-serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 18px;
  line-height: 1.3;
}

/* Description */
.pd-description {
  font-size: 1rem;
  line-height: 1.8;
  color: #aab2cc;
  margin-bottom: 40px;
}
.pd-description p { margin-bottom: 1rem; }
.pd-description p:last-child { margin-bottom: 0; }

/* Divider */
.pd-divider {
  height: 1px;
  background: var(--border);
  margin: 40px 0;
}

/* Image gallery */
.pd-gallery {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 16px;
  margin-bottom: 40px;
}

.pd-gallery-item {
  border-radius: var(--radius);
  overflow: hidden;
  aspect-ratio: 16/10;
  background: var(--surface2);
  cursor: zoom-in;
  transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease);
}
.pd-gallery-item:hover {
  transform: scale(1.02);
  box-shadow: 0 20px 50px rgba(0,0,0,0.5);
}
.pd-gallery-item img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
}

/* Meta tags row */
.pd-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 40px;
}
.pd-tag {
  font-size: 0.78rem;
  font-weight: 500;
  padding: 5px 14px;
  border-radius: 100px;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--muted);
}

/* ════════════════════════════════
   SIDEBAR (RIGHT)
════════════════════════════════ */
.pd-sidebar { position: sticky; top: 100px; }

.pd-info-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 28px;
  margin-bottom: 20px;
}

.pd-info-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
  padding: 14px 0;
  border-bottom: 1px solid var(--border);
}
.pd-info-row:first-child { padding-top: 0; }
.pd-info-row:last-child  { border-bottom: none; padding-bottom: 0; }

.pd-info-label {
  font-size: 0.76rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: var(--muted);
  white-space: nowrap;
}
.pd-info-value {
  font-size: 0.88rem;
  color: var(--text);
  text-align: right;
  word-break: break-word;
}

/* CTA buttons */
.pd-cta-group {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.pd-btn-primary {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 13px 20px;
  border-radius: 100px;
  font-family: 'Syne', sans-serif;
  font-size: 0.85rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  color: #000;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  text-decoration: none;
  transition: opacity 0.2s, transform 0.2s;
}
.pd-btn-primary:hover { opacity: 0.88; transform: translateY(-2px); }

.pd-btn-secondary {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 12px 20px;
  border-radius: 100px;
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--text);
  border: 1px solid var(--border);
  background: transparent;
  text-decoration: none;
  transition: border-color 0.2s, color 0.2s, transform 0.2s;
}
.pd-btn-secondary:hover {
  border-color: rgba(79,142,255,0.4);
  color: var(--accent);
  transform: translateY(-2px);
}

/* Related projects */
.pd-related-title {
  font-family: 'Syne', sans-serif;
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 16px;
}

.pd-related-card {
  display: flex;
  gap: 14px;
  align-items: center;
  padding: 14px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  margin-bottom: 10px;
  text-decoration: none;
  transition: border-color 0.2s, transform 0.2s;
}
.pd-related-card:hover {
  border-color: rgba(79,142,255,0.3);
  transform: translateX(4px);
}

.pd-related-thumb {
  width: 54px; height: 42px;
  border-radius: 8px;
  overflow: hidden;
  flex-shrink: 0;
  background: var(--surface2);
}
.pd-related-thumb img { width: 100%; height: 100%; object-fit: cover; }
.pd-related-thumb-fallback {
  width: 100%; height: 100%;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem;
}

.pd-related-info { min-width: 0; }
.pd-related-cat  { font-size: 0.68rem; color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; }
.pd-related-name { font-size: 0.84rem; color: var(--text); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* ════════════════════════════════
   LIGHTBOX
════════════════════════════════ */
.pd-lightbox {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.92);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s var(--ease);
  backdrop-filter: blur(8px);
}
.pd-lightbox.open {
  opacity: 1;
  pointer-events: all;
}
.pd-lightbox img {
  max-width: 100%;
  max-height: 90vh;
  border-radius: 10px;
  box-shadow: 0 40px 120px rgba(0,0,0,0.8);
  transform: scale(0.92);
  transition: transform 0.35s var(--ease);
}
.pd-lightbox.open img { transform: scale(1); }
.pd-lightbox-close {
  position: absolute;
  top: 20px; right: 24px;
  font-size: 2rem;
  color: #fff;
  cursor: pointer;
  line-height: 1;
  opacity: 0.7;
  transition: opacity 0.2s;
}
.pd-lightbox-close:hover { opacity: 1; }

/* ════════════════════════════════
   ANIMATIONS
════════════════════════════════ */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}

.pd-animate {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.55s var(--ease), transform 0.55s var(--ease);
}
.pd-animate.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ════════════════════════════════
   BACK BUTTON
════════════════════════════════ */
.pd-back-bar {
  max-width: 1200px;
  margin: 0 auto;
  padding: 28px 32px 0;
}
.pd-back-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.82rem;
  font-weight: 500;
  color: var(--muted);
  text-decoration: none;
  transition: color 0.2s, gap 0.2s;
}
.pd-back-btn:hover { color: var(--accent2); gap: 12px; }
.pd-back-btn svg { transform: rotate(180deg); }

@media (max-width: 600px) {
  .pd-hero-content { padding: 0 20px 36px; }
  .pd-back-bar { padding: 20px 20px 0; }
  .pd-info-card { padding: 20px; }
}
</style>

<div class="pd-page">

  {{-- ── Back bar ── --}}
  <div class="pd-back-bar">
    <a href="{{ url()->previous() }}" class="pd-back-btn">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2"
           stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14M12 5l7 7-7 7"/>
      </svg>
      Back to Portfolio
    </a>
  </div>

  {{-- ── Hero Banner ── --}}
  <div class="pd-hero">
    @if(!empty($work->main_image))
      <img class="pd-hero-img"
           src="{{ asset($work->main_image) }}"
           alt="{{ $work->title }}">
    @else
      @php
        $gradients = [
          'corporate' => ['#0f172a','#1e3a5f'], 'coworking' => ['#0a1022','#1a2a5e'],
          'app'       => ['#1a0a2e','#2d1b69'], 'web'       => ['#0d1f12','#1a3d24'],
          'marketing' => ['#0a1a1a','#003333'], 'branding'  => ['#1a1200','#3d2c00'],
          'brand'     => ['#1a1200','#3d2c00'], 'default'   => ['#0f172a','#1e293b'],
        ];
        $key = strtolower($work->category_name ?? '');
        [$hc1, $hc2] = collect($gradients)->first(fn($v,$k) => str_contains($key,$k)) ?? $gradients['default'];
      @endphp
      <div class="pd-hero-fallback"
           style="background: linear-gradient(135deg, {{ $hc1 }}, {{ $hc2 }});"></div>
    @endif
    <div class="pd-hero-gradient"></div>

    <div class="pd-hero-content">
      {{-- Breadcrumb --}}
      <div class="pd-breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        <a href="{{ url('/home-new#portfolio') }}">Portfolio</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        <span>{{ $work->title }}</span>
      </div>

      {{-- Category pill --}}
      <div class="pd-cat-pill">{{ $work->category_name ?? 'Project' }}</div>

      {{-- Title --}}
      <h1 class="pd-hero-title">{{ $work->title }}</h1>
    </div>
  </div>

  {{-- ── Body ── --}}
  <div class="pd-body">

    {{-- ── LEFT: Main Content ── --}}
    <div class="pd-main">

      {{-- Description --}}
      @if(!empty($work->description) || !empty($work->short_description))
      <div class="pd-animate">
        <div class="pd-section-label">About This Project</div>
        <h2 class="pd-section-title">Project Overview</h2>
        <div class="pd-description">
          @if(!empty($work->description))
              <div>{!! $work->description !!}</div>
            @else
              <p>{{ $work->short_description }}</p>
            @endif
        </div>
      </div>
      @endif

      {{-- Tags / Keywords --}}
      @if(!empty($work->meta_keywords))
      <div class="pd-animate">
        <div class="pd-section-label">Technologies & Tags</div>
        <div class="pd-tags">
          @foreach(explode(',', $work->meta_keywords) as $tag)
            @if(trim($tag))
              <span class="pd-tag">{{ trim($tag) }}</span>
            @endif
          @endforeach
        </div>
      </div>
      <div class="pd-divider"></div>
      @endif

      {{-- Gallery — main image + placeholders for additional images
           If you add a gallery/images column later, loop it here --}}
      @if(!empty($work->main_image))
      <div class="pd-animate">
        <div class="pd-section-label">Project Gallery</div>
        <h2 class="pd-section-title">Visuals</h2>
        <div class="pd-gallery">
          <div class="pd-gallery-item" onclick="openLightbox(this)">
            <img src="{{ asset($work->main_image) }}" alt="{{ $work->title }}">
          </div>
          {{-- Add more gallery images here as your schema grows --}}
          {{-- Example:
          @foreach($work->gallery_images as $img)
          <div class="pd-gallery-item" onclick="openLightbox(this)">
            <img src="{{ asset($img) }}" alt="Gallery">
          </div>
          @endforeach
          --}}
        </div>
      </div>
      @endif

      {{-- Related projects (same category) --}}
      @if(isset($related_works) && $related_works->count())
      <div class="pd-animate" style="margin-top: 48px;">
        <div class="pd-divider"></div>
        <div class="pd-section-label">More Projects</div>
        <h2 class="pd-section-title">You May Also Like</h2>
        <div class="pd-gallery" style="grid-template-columns: repeat(auto-fill, minmax(280px,1fr));">
          @foreach($related_works as $rel)
          @php
            $rGrad = [
              'corporate'=>['#0f172a','#1e3a5f','🏢'],'coworking'=>['#0a1022','#1a2a5e','🤝'],
              'app'=>['#1a0a2e','#2d1b69','📱'],'web'=>['#0d1f12','#1a3d24','🌐'],
              'marketing'=>['#0a1a1a','#003333','📈'],'branding'=>['#1a1200','#3d2c00','✨'],
              'default'=>['#0f172a','#1e293b','🚀'],
            ];
            $rKey = strtolower($rel->category_name ?? '');
            $rMatch = collect($rGrad)->first(fn($v,$k)=>$k!=='default'&&str_contains($rKey,$k)) ?? $rGrad['default'];
            $relSlugSidebar = \Illuminate\Support\Str::slug($rel->title) . '-' . $rel->id;
          @endphp
          <a href="{{ route('portfolio.detail', $relSlugSidebar) }}"
             style="text-decoration:none;display:block;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:transform .3s,border-color .3s;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.borderColor='rgba(79,142,255,0.35)'"
             onmouseout="this.style.transform='';this.style.borderColor=''">
            <div style="height:160px;overflow:hidden;position:relative;">
              @if(!empty($rel->main_image))
                <img src="{{ asset($rel->main_image) }}" alt="{{ $rel->title }}"
                     style="width:100%;height:100%;object-fit:cover;">
              @else
                <div style="width:100%;height:100%;background:linear-gradient(135deg,{{ $rMatch[0] }},{{ $rMatch[1] }});display:flex;align-items:center;justify-content:center;font-size:2rem;">{{ $rMatch[2] }}</div>
              @endif
              <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(8,12,18,.6),transparent);"></div>
            </div>
            <div style="padding:16px 18px 20px;">
              <div style="font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:6px;">{{ $rel->category_name ?? '' }}</div>
              <div style="font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:var(--text);">{{ $rel->title }}</div>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @endif

    </div>{{-- /pd-main --}}

    {{-- ── RIGHT: Sidebar ── --}}
    <div class="pd-sidebar">

      {{-- Project Info Card --}}
      <div class="pd-info-card pd-animate">
        <div class="pd-section-label" style="margin-bottom:16px;">Project Info</div>

        @if(!empty($work->category_name))
        <div class="pd-info-row">
          <span class="pd-info-label">Category</span>
          <span class="pd-info-value">{{ $work->category_name }}</span>
        </div>
        @endif

        @if(!empty($work->created_at))
        <div class="pd-info-row">
          <span class="pd-info-label">Year</span>
          <span class="pd-info-value">{{ \Carbon\Carbon::parse($work->created_at)->format('Y') }}</span>
        </div>
        @endif

        @if(!empty($work->meta_title))
        <div class="pd-info-row">
          <span class="pd-info-label">Client</span>
          <span class="pd-info-value">{{ $work->meta_title }}</span>
        </div>
        @endif

        @if(!empty($work->visit_website))
        <div class="pd-info-row">
          <span class="pd-info-label">Website</span>
          <span class="pd-info-value">
            <a href="{{ $work->visit_website }}" target="_blank" rel="noopener"
               style="color:var(--accent2);text-decoration:none;word-break:break-all;">
              {{ parse_url($work->visit_website, PHP_URL_HOST) ?: $work->visit_website }}
            </a>
          </span>
        </div>
        @endif
      </div>

      {{-- CTA Buttons --}}
      <div class="pd-cta-group pd-animate" style="margin-bottom:28px;">
        @if(!empty($work->visit_website))
        <a href="{{ $work->visit_website }}" target="_blank" rel="noopener"
           class="pd-btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
          </svg>
          Visit Live Site
        </a>
        @endif
        <a href="{{ url('/home-new#contact') }}" class="pd-btn-secondary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
          Start a Similar Project
        </a>
        <a href="{{ url('/home-new#portfolio') }}" class="pd-btn-secondary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
          All Projects
        </a>
      </div>

      {{-- Related in sidebar (compact) --}}
      @if(isset($related_works) && $related_works->count())
      <div class="pd-animate">
        <div class="pd-related-title">Related Projects</div>
        @foreach($related_works->take(4) as $rel)
        @php
          $relSlugSidebar = \Illuminate\Support\Str::slug($rel->title) . '-' . $rel->id;
        @endphp
        <a href="{{ route('portfolio.detail', $relSlugSidebar) }}" class="pd-related-card">
          <div class="pd-related-thumb">
            @if(!empty($rel->main_image))
              <img src="{{ asset($rel->main_image) }}" alt="{{ $rel->title }}">
            @else
              <div class="pd-related-thumb-fallback">🚀</div>
            @endif
          </div>
          <div class="pd-related-info">
            <div class="pd-related-cat">{{ $rel->category_name ?? '' }}</div>
            <div class="pd-related-name">{{ $rel->title }}</div>
          </div>
        </a>
        @endforeach
      </div>
      @endif

    </div>{{-- /pd-sidebar --}}
  </div>{{-- /pd-body --}}
</div>{{-- /pd-page --}}

{{-- Lightbox --}}
<div class="pd-lightbox" id="pdLightbox" onclick="closeLightbox()">
  <span class="pd-lightbox-close" onclick="closeLightbox()">×</span>
  <img id="pdLightboxImg" src="" alt="Preview">
</div>

@endsection

@section('script')
<script>
// ── Scroll reveal ─────────────────────────────────
const pdObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 90);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

document.querySelectorAll('.pd-animate').forEach(el => pdObserver.observe(el));

// ── Lightbox ──────────────────────────────────────
function openLightbox(el) {
  const img = el.querySelector('img');
  if (!img) return;
  document.getElementById('pdLightboxImg').src = img.src;
  document.getElementById('pdLightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeLightbox() {
  document.getElementById('pdLightbox').classList.remove('open');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeLightbox();
});
</script>
@endsection