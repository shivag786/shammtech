<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EmoIntel — Play, Learn & Grow</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root { --primary: #F97316; --secondary: #0EA5E9; --accent: #8B5CF6; --green: #22C55E; --yellow: #FBBF24; --dark: #0F172A; --light: #F8FAFC; }
    * { scroll-behavior: smooth; }
    body { font-family: 'Nunito', sans-serif; background: #F8FAFC; overflow-x: hidden; }
    h1,h2,h3,h4 { font-family: 'Baloo 2', cursive; }
    .navbar { backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }
    .hero-bg { background: linear-gradient(135deg, #FFF7ED 0%, #EFF6FF 50%, #F0FDF4 100%); position: relative; overflow: hidden; }
    .hero-blob { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.35; pointer-events: none; }
    .blob1 { width: 500px; height: 500px; background: #F97316; top: -100px; left: -100px; }
    .blob2 { width: 400px; height: 400px; background: #0EA5E9; bottom: -80px; right: -80px; }
    .blob3 { width: 300px; height: 300px; background: #8B5CF6; top: 50%; left: 50%; transform: translate(-50%,-50%); }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
    .float-badge { animation: float 3s ease-in-out infinite; }
    .float-badge2 { animation: float 3.5s ease-in-out infinite 0.5s; }
    .float-badge3 { animation: float 4s ease-in-out infinite 1s; }
    .stat-card { background: white; border-radius: 20px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border-left: 4px solid var(--primary); transition: transform 0.3s; }
    .stat-card:hover { transform: translateY(-4px); }
    .module-card { border-radius: 24px; transition: all 0.3s; position: relative; overflow: hidden; }
    .module-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
    .course-card { border-radius: 20px; transition: all 0.3s; overflow: hidden; background: white; box-shadow: 0 2px 16px rgba(0,0,0,0.07); }
    .course-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.14); }
    .grad-text { background: linear-gradient(135deg, #F97316, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .badge-online { background: #DCFCE7; color: #16A34A; }
    .btn-primary { background: linear-gradient(135deg, #F97316, #EA580C); color: white; border-radius: 50px; padding: 14px 32px; font-weight: 700; font-size: 16px; transition: all 0.3s; box-shadow: 0 4px 20px rgba(249,115,22,0.4); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(249,115,22,0.5); }
    .btn-secondary { background: white; color: #0F172A; border: 2px solid #E2E8F0; border-radius: 50px; padding: 12px 28px; font-weight: 700; font-size: 16px; transition: all 0.3s; }
    .btn-secondary:hover { border-color: #F97316; color: #F97316; transform: translateY(-2px); }
    .section-tag { display: inline-block; background: linear-gradient(135deg, #FFF7ED, #FEF3C7); color: #EA580C; border: 1px solid #FED7AA; border-radius: 50px; padding: 4px 16px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; }
    #mobile-menu { display: none; } #mobile-menu.open { display: block; }
    .marquee-track { display: flex; gap: 32px; animation: marquee 28s linear infinite; width: max-content; }
    @keyframes marquee { from{transform:translateX(0)} to{transform:translateX(-50%)} }
  </style>
</head>
<body>

<!-- ===================== DYNAMIC NAVBAR ===================== -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
          <span class="text-white font-black text-sm">EI</span>
        </div>
        <span class="text-xl font-black" style="font-family:'Baloo 2',cursive">
          <span style="color:#F97316">Emo</span><span style="color:#0F172A">intel</span>
        </span>
      </div>

      <!-- Desktop Nav Menu Loop (DB Data) -->
      <div class="hidden lg:flex items-center gap-1">
        <a href="#" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Home</a>

        @foreach($menuTree as $menu)
          @if(count($menu['submenus']) > 0)
            <div class="relative group">
              <button class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 flex items-center gap-1 transition-colors cursor-pointer">
                {{ $menu['name'] }} <i class="fa fa-chevron-down text-xs mt-0.5"></i>
              </button>
              <div class="absolute top-full left-0 bg-white rounded-xl shadow-xl py-2 w-48 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto border border-gray-100">
                @foreach($menu['submenus'] as $sub)
                  <a href="{{ route('front.submenu.show', $sub['id']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                    {{ $sub['name'] }}
                  </a>
                @endforeach
              </div>
            </div>
          @else
            <a href="#cat-{{ $menu['id'] }}" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">
              {{ $menu['name'] }}
            </a>
          @endif
        @endforeach

        <a href="{{url('/contact')}}/{{$schoolId??1}}" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Contact</a>
        <!--<a href="#coins" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">🪙 Coins</a>-->
        <!--<a href="#franchise" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Franchise</a>-->
      </div>

      <div class="hidden lg:flex items-center gap-3">
        <a href="#" class="text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">Login</a>
        <a href="#" class="btn-primary text-sm py-2.5 px-5">Enroll Now</a>
      </div>

      <button onclick="document.getElementById('mobile-menu').classList.toggle('open')" class="lg:hidden p-2 text-gray-700">
        <i class="fa fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Drawer -->
  <div id="mobile-menu" class="lg:hidden bg-white border-t border-gray-100 px-4 pb-4">
    <div class="flex flex-col gap-2 pt-3">
      <a href="#" class="py-2 font-bold text-gray-800 border-b border-gray-100">Home</a>
      @foreach($menuTree as $menu)
        @if(count($menu['submenus']) > 0)
          <div class="border-b border-gray-100 py-2">
            <span class="font-bold text-gray-400 text-xs uppercase block mb-1">{{ $menu['name'] }}</span>
            <div class="pl-3 flex flex-col gap-1.5">
              @foreach($menu['submenus'] as $sub)
                <a href="#sub-{{ $sub['id'] }}" class="text-sm font-bold text-gray-700 hover:text-orange-500">{{ $sub['name'] }}</a>
              @endforeach
            </div>
          </div>
        @else
          <a href="#cat-{{ $menu['id'] }}" class="py-2 font-bold text-gray-800 border-b border-gray-100">{{ $menu['name'] }}</a>
        @endif
      @endforeach
      <a href="#" class="btn-primary text-center mt-2">Enroll Now</a>
    </div>
  </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero-bg pt-24 pb-16 md:pt-28 md:pb-24 min-h-screen flex items-center">
  <div class="hero-blob blob1"></div><div class="hero-blob blob2"></div><div class="hero-blob blob3"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <div>
        <div class="inline-flex items-center gap-2 bg-white rounded-full px-4 py-2 shadow-md mb-6">
          <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
          <span class="text-sm font-bold text-gray-700">Now in Bhubaneswar, Odisha 🎉</span>
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight text-gray-900 mb-6">Play, Learn<br/>& <span class="grad-text">Grow Together</span></h1>
        <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">India's all-in-one education platform — find schools, join coaching classes, hire expert tutors, shop learning products, and earn coins.</p>
        <div class="flex flex-wrap gap-4 mb-10"><a href="#courses" class="btn-primary">Explore Courses</a><a href="#schools" class="btn-secondary">Find Schools</a></div>
      </div>
      <div class="relative flex justify-center">
        <div class="bg-white rounded-3xl shadow-2xl p-6 relative z-10 w-full max-w-sm">
          <div class="w-full h-56 rounded-2xl flex items-center justify-center mb-4 overflow-hidden" style="background:linear-gradient(135deg,#FFF7ED,#EFF6FF)">
            <div class="grid grid-cols-3 gap-4 text-center">
              <div><div class="text-3xl">🏫</div><span class="text-xs font-bold text-gray-600">Schools</span></div>
              <div><div class="text-3xl">📚</div><span class="text-xs font-bold text-gray-600">Courses</span></div>
              <div><div class="text-3xl">🛍️</div><span class="text-xs font-bold text-gray-600">Shop</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ===================== PROFESSIONAL OVERLAY IMAGE BANNER SLIDER ===================== -->
<section class="w-full bg-gray-900 font-sans relative overflow-hidden">

    <!-- Wide Slider Viewport (Height aspect locked for professional banners) -->
    <div class="relative w-full h-[280px] sm:h-[380px] md:h-[440px] lg:h-[480px]" id="overlay-school-slider">

        @php
            // Aapka diya hua exact standard image URL
            $bannerUrl = "https://media.istockphoto.com/id/1164377900/vector/back-to-school-sale-design-with-pencils-and-typography-lettering-vector-school-illustration.jpg?s=612x612&w=0&k=20&c=bLLWVl_snTHABQTBA27DS74jF3vJRZChPX-88t0fKVk=";
            $bannersList = [1, 2, 3, 4];
        @endphp

        <!-- Slides Track -->
        @foreach($bannersList as $index => $slideNum)
            <div class="overlay-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 z-0 {{ $index === 0 ? 'opacity-100 z-10' : '' }}">

                <!-- BACKGROUND IMAGE WITH CONTAIN AND BACKDROP MATCH -->
                <div class="absolute inset-0 w-full h-full bg-[#f3f4f6] flex items-center justify-center">
                    <img src="{{ $bannerUrl }}"
                         alt="School Wide Banner {{ $slideNum }}"
                         class="w-full h-full object-contain select-none mx-auto">

                    <!-- Text readability ke liye image ke upar soft dark gradient overlay -->
                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
                </div>

                <!-- OVERLAY CONTENT ON TOP OF IMAGE (Left Aligned Corporate Style) -->
                <div class="absolute inset-0 z-10 flex items-center">
                    <div class="max-w-7xl mx-auto px-6 sm:px-12 w-full">
                        <div class="max-w-md sm:max-w-lg bg-black/30 p-4 sm:p-6 rounded-lg backdrop-blur-xs border border-white/10">

                            <!-- Small Tag/Badge -->
                            <span class="inline-block px-2.5 py-0.5 bg-orange-500 text-white text-[10px] font-bold uppercase tracking-wider rounded-xs mb-2">
                                New Announcement #{{ $slideNum }}
                            </span>

                            <!-- Main Title Heading over Image -->
                            <h2 class="text-xl sm:text-2xl md:text-3xl font-black text-white leading-tight tracking-tight">
                                Admission Open For <br class="hidden sm:inline">
                                <span class="text-orange-400">Academic Session 2026-27</span>
                            </h2>

                            <!-- Short Description over Image -->
                            <p class="text-xs sm:text-sm text-gray-200 mt-2 line-clamp-2 leading-relaxed font-normal">
                                Join our school community today. Fill up the registration form online or visit the admin campus coordinates directly.
                            </p>

                            <!-- Clean Standard Link Button inside a Tag -->
                            <div class="mt-4">
                                <a href="{{ url('/admission-details/' . $slideNum) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold uppercase tracking-wider rounded-sm shadow-sm transition-colors">
                                    <i class="fa fa-link"></i> View Details Link
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        @endforeach

        <!-- Navigation Left Arrow -->
        <button type="button" onclick="moveOverlaySlide(-1)"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-orange-500 text-white w-9 h-9 rounded-full flex items-center justify-center focus:outline-none transition-all">
            <i class="fa fa-chevron-left text-xs"></i>
        </button>

        <!-- Navigation Right Arrow -->
        <button type="button" onclick="moveOverlaySlide(1)"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-orange-500 text-white w-9 h-9 rounded-full flex items-center justify-center focus:outline-none transition-all">
            <i class="fa fa-chevron-right text-xs"></i>
        </button>

        <!-- Bottom Slider Dots Indicators -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
            @foreach($bannersList as $index => $slideNum)
                <button type="button" onclick="jumpToOverlaySlide({{ $index }})"
                        class="overlay-dot h-1.5 rounded-full bg-white/40 transition-all duration-300 focus:outline-none {{ $index === 0 ? 'bg-orange-500 w-6' : 'w-2' }}">
                </button>
            @endforeach
        </div>

    </div>
</section>

<!-- ===================== AUTOMATIC OVERLAY SLIDER SCRIPT ===================== -->
<script>
    let currentOverlayIndex = 0;
    const overlaySlides = document.querySelectorAll('.overlay-slide');
    const overlayDots = document.querySelectorAll('.overlay-dot');
    const totalOverlaySlides = overlaySlides.length;
    let overlaySliderInterval;

    function renderOverlaySlide(index) {
        if (index >= totalOverlaySlides) currentOverlayIndex = 0;
        else if (index < 0) currentOverlayIndex = totalOverlaySlides - 1;
        else currentOverlayIndex = index;

        overlaySlides.forEach((slide, idx) => {
            if (idx === currentOverlayIndex) {
                slide.classList.remove('opacity-0', 'z-0');
                slide.classList.add('opacity-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0');
            }
        });

        overlayDots.forEach((dot, idx) => {
            if (idx === currentOverlayIndex) {
                dot.classList.remove('bg-white/40', 'w-2');
                dot.classList.add('bg-orange-500', 'w-6');
            } else {
                dot.classList.remove('bg-orange-500', 'w-6');
                dot.classList.add('bg-white/40', 'w-2');
            }
        });
    }

    function moveOverlaySlide(direction) {
        clearInterval(overlaySliderInterval);
        renderOverlaySlide(currentOverlayIndex + direction);
        startOverlayAutoPlay();
    }

    function jumpToOverlaySlide(index) {
        clearInterval(overlaySliderInterval);
        renderOverlaySlide(index);
        startOverlayAutoPlay();
    }

    function startOverlayAutoPlay() {
        overlaySliderInterval = setInterval(() => {
            renderOverlaySlide(currentOverlayIndex + 1);
        }, 4000); // 4 Seconds rotation swap
    }

    document.addEventListener('DOMContentLoaded', () => {
        if(totalOverlaySlides > 0) {
            startOverlayAutoPlay();
        }
    });
</script>
<!-- ===================== MARQUEE & STATS ===================== -->
<div class="bg-white border-y border-gray-100 py-5 overflow-hidden">
  <div class="flex"><div class="marquee-track"><span class="text-gray-400 font-bold text-sm whitespace-nowrap">🏫 EmoIntel Partner Schools</span><span class="text-gray-200">|</span><span class="text-gray-400 font-bold text-sm whitespace-nowrap">📚 Live Classes Open</span></div></div>
</div>

<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="stat-card p-6 text-center"><div class="text-4xl font-black text-gray-900">200+</div><div class="text-sm text-gray-500 font-semibold mt-1">Schools Listed</div></div>
      <div class="stat-card p-6 text-center" style="border-left-color:#0EA5E9"><div class="text-4xl font-black text-gray-900">5K+</div><div class="text-sm text-gray-500 font-semibold mt-1">Happy Students</div></div>
    </div>
  </div>
</section>

<!-- ===================== COURSE CONTENT ===================== -->
<section id="courses" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
      <div>
        <div class="section-tag">Coaching Classes</div>
        <h2 class="text-3xl md:text-4xl font-black text-gray-900">Academic & Hobby Courses</h2>
      </div>
    </div>
    <div id="course-grid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="course-card">
        <div class="h-36 overflow-hidden relative"><img src="https://emo.edbiz.in/storage/courses/thumbnails/1775918595.png" alt="CBSE Mathematics" class="w-full h-full object-cover"/></div>
        <div class="p-4">
          <div class="flex gap-2 mb-2"><span class="badge-online text-xs font-bold px-2 py-0.5 rounded-full">🟢 Online</span></div>
          <h4 class="font-black text-gray-900 mb-1 leading-tight">CBSE Mathematics</h4>
          <p class="text-xs text-gray-500 mb-3">Expert classes by Anita Sharma</p>
          <div class="flex items-center justify-between"><span class="font-black text-orange-500 text-lg">₹2,000</span><a href="#" class="bg-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full">Enroll →</a></div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ===================== SCHOOL INFO & NOTICE BOARD TRIPLE COLUMN SECTION ===================== -->

<section class="py-12 bg-gray-50 font-sans border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <!-- Three Column Grid (Equivalent to Bootstrap col-md-4 each) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">

            <!-- COLUMN 1: LATEST CAMPUS NEWS -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
                <div>
                    <!-- Column Heading -->
                    <div class="border-b-2 border-orange-500 pb-2 mb-4">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa fa-newspaper text-orange-500"></i> Latest Campus News
                        </h3>
                    </div>

                    <!-- Content Body Loop -->
                    <div class="space-y-4">
                        @forelse($latestNews as $news)
                            @php
                                $newsDate = $news->show_date ?: ($news->from_date ?: $news->created_at);
                                try {
                                    $displayDate = \Carbon\Carbon::parse($newsDate)->format('d M, Y');
                                } catch(\Exception $e) {
                                    $displayDate = $newsDate;
                                }
                            @endphp
                            <div class="border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                                <span class="text-[10px] font-bold text-gray-400 block uppercase tracking-wider">
                                    Date: {{ $displayDate }}
                                </span>

                                <h4 class="text-xs font-bold text-gray-900 hover:text-orange-500 transition-colors mt-0.5 leading-snug">
                                    <a href="{{ url('/announcements/'.$news->id) }}">{{ Str::limit($news->title, 75) }}</a>
                                </h4>

                                @if($news->content_value)
                                    <div class="mt-1.5">
                                        {{-- Check directly using database content_type column --}}
                                        @if($news->content_type === 'text')
                                            <p class="text-[11px] text-gray-600 leading-relaxed">{{ Str::limit($news->content_value, 120) }}</p>
                                        @else
                                            <a href="{{ url( $news->content_value) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                                <i class="fa fa-download text-[10px]"></i> Click Here to View/Download
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic py-4">No recent campus news posted yet.</p>
                        @endforelse
                    </div>
                </div>


            </div>


            <!-- COLUMN 2: UPCOMING EVENTS -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
                <div>
                    <!-- Column Heading -->
                    <div class="border-b-2 border-orange-500 pb-2 mb-4">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa fa-calendar-alt text-orange-500"></i> Upcoming Events
                        </h3>
                    </div>

                    <!-- Events List Container -->
                    <div class="space-y-4">
                        @forelse($upcomingEvents as $index => $event)
                            @php
                                $eventDateText = $event->show_date ?: ($event->show_date ?: $event->created_at);

                                try {
                                    $carbonEventDate = \Carbon\Carbon::parse($eventDateText);
                                    $eventMonth = $carbonEventDate->format('M');
                                    $eventDay = $carbonEventDate->format('d');
                                } catch(\Exception $e) {
                                    $eventMonth = 'EVNT';
                                    $eventDay = substr($eventDateText, 8, 2) ?: '01';
                                }

                                $badgeBg = 'bg-orange-500'; $badgeBorder = 'border-orange-600'; $badgeHeader = 'bg-orange-600'; $textHover = 'hover:text-orange-500';

                                if($index === 1) {
                                    $badgeBg = 'bg-blue-500'; $badgeBorder = 'border-blue-600'; $badgeHeader = 'bg-blue-600'; $textHover = 'hover:text-blue-500';
                                } elseif($index >= 2) {
                                    $badgeBg = 'bg-green-500'; $badgeBorder = 'border-green-600'; $badgeHeader = 'bg-green-600'; $textHover = 'hover:text-green-500';
                                }
                            @endphp

                            <div class="flex items-start gap-3 @if($index > 0) border-t border-gray-100 pt-3 @endif">
                                <!-- Date Badge Component -->
                                <div class="w-12 {{ $badgeBg }} text-white text-center rounded-md overflow-hidden flex-shrink-0 border {{ $badgeBorder }}">
                                    <div class="text-[10px] uppercase font-bold {{ $badgeHeader }} py-0.5 tracking-wider">{{ $eventMonth }}</div>
                                    <div class="text-base font-black py-0.5">{{ $eventDay }}</div>
                                </div>
                                <!-- Event Description text -->
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-gray-900 {{ $textHover }} transition-colors">
                                        <a href="{{ url('/announcements/'.$event->id) }}">{{ Str::limit($event->title, 70) }}</a>
                                    </h4>
                                    <p class="text-[11px] text-gray-500 mt-0.5">
                                        <i class="fa fa-clock text-[10px]"></i>
                                        @if(!empty($event->from_date) && !empty($event->end_date) && $event->from_date === $event->end_date)
                                            Single Day Event
                                        @else
                                            Scheduled Event
                                        @endif
                                    </p>

                                    @if($event->content_value)
                                        <div class="mt-1">
                                            {{-- Check directly using database content_type column --}}
                                            @if($event->content_type === 'text')
                                                <p class="text-[11px] text-gray-600 leading-relaxed">{{ Str::limit($event->content_value, 100) }}</p>
                                            @else
                                                <a href="{{ url( $event->content_value) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                                    <i class="fa fa-download text-[10px]"></i> Click Here to View/Download
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic py-4">No upcoming events scheduled right now.</p>
                        @endforelse
                    </div>
                </div>


            </div>


            <!-- COLUMN 3: NOTICE BOARD -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
                <div>
                    <!-- Column Heading -->
                    <div class="border-b-2 border-orange-500 pb-2 mb-3">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa fa-bullhorn text-orange-500"></i> Notice Board
                        </h3>
                    </div>

                    <!-- Notices Container Area -->
                    <div class="max-h-[250px] overflow-y-auto pr-1 style-scrollbar space-y-3">
                        @forelse($notices as $index => $notice)
                            @php
                                $noticeDateText = $notice->show_date ?: $notice->created_at;
                                try {
                                    $noticeDisplayDate = \Carbon\Carbon::parse($noticeDateText)->format('d M, Y');
                                } catch(\Exception $e) {
                                    $noticeDisplayDate = $noticeDateText;
                                }

                                $borderColor = 'border-orange-500'; $noticeHover = 'hover:text-orange-500';

                                if($index === 1) {
                                    $borderColor = 'border-blue-500'; $noticeHover = 'hover:text-blue-500';
                                } elseif($index >= 2) {
                                    $borderColor = 'border-green-500'; $noticeHover = 'hover:text-green-500';
                                }
                            @endphp

                            <div class="p-2.5 bg-gray-50 rounded border-l-4 {{ $borderColor }} relative">
                                <span class="text-[10px] font-bold text-gray-400 block">Posted: {{ $noticeDisplayDate }}</span>
                                <a href="{{ url('/announcements/'.$notice->id) }}" class="text-xs font-bold text-gray-800 {{ $noticeHover }} hover:underline inline-block mt-0.5">
                                    {{ Str::limit($notice->title, 75) }}
                                </a>

                                @if($index === 0)
                                    <span class="inline-block bg-red-100 text-red-600 text-[9px] font-extrabold px-1 py-0.2 rounded ml-1 animate-pulse">NEW</span>
                                @endif

                                @if($notice->content_value)
                                    <div class="mt-1">
                                        {{-- Check directly using database content_type column --}}
                                        @if($notice->content_type === 'text')
                                            <p class="text-[11px] text-gray-600 leading-relaxed">{{ Str::limit($notice->content_value, 120) }}</p>
                                        @else
                                            <a href="{{ url( $notice->content_value) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                                <i class="fa fa-file-download text-[10px]"></i> Click Here to View/Download
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic py-4">No active notices found on the dashboard.</p>
                        @endforelse
                    </div>
                </div>


            </div>

        </div>
    </div>
</section>

<!-- Custom Scrollbar Helper Styling (Optional for notice board section) -->
<style>
    .style-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .style-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .style-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .style-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
<!-- ===================== SIMPLE SCHOOL WEB ALBUM SECTION (CONTAIN FULL IMAGE) ===================== -->
<section class="py-10 bg-white font-sans {{count($albums) > 0 ? 'ddd' : 'hidden'}}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        <!-- Section Heading -->
        <div class="mb-8 border-b-2 border-orange-500 pb-2">
            <h2 class="text-xl font-bold text-gray-900">
                <i class="fa fa-images text-orange-500 mr-1"></i> School Photo Gallery
            </h2>
            <p class="text-xs text-gray-500 mt-1">Glimpses of various school events, functions, and annual celebrations.</p>
        </div>

        @if(count($albums) > 0)
            <!-- Album Row List Container -->
            <div class="space-y-6">
                @foreach($albums as $album)
                    @php
                        // Pehli photo ko cover image banayenge, fallback placeholder ke sath
                        $coverPhoto = count($album->photos) > 0 ? asset($album->photos->first()->file_path) : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80';
                        $albumDate = date('d F, Y', strtotime($album->event_date));
                    @endphp

                    <!-- Single Row Block -->
                    <div class="flex flex-col md:flex-row bg-white border border-gray-200 rounded-lg overflow-hidden shadow-xs hover:shadow-sm transition-shadow">

                        <!-- LEFT SIDE: Small & Uncropped Full Image Container (w-1/3 on Desktop) -->
                        <div class="w-full md:w-1/3 bg-gray-100 flex items-center justify-center p-3 border-r border-gray-100 min-h-[180px] max-h-[220px]">
                            <img src="{{ $coverPhoto }}"
                                 alt="{{ $album->name }}"
                                 class="max-w-full max-h-full object-contain rounded-md"
                                 loading="lazy">
                        </div>

                        <!-- RIGHT SIDE: Information Block (w-2/3 on Desktop) -->
                        <div class="w-full md:w-2/3 p-5 md:p-6 flex flex-col justify-between">
                            <div>
                                <!-- Event Date -->
                                <div class="text-[11px] font-bold text-orange-500 uppercase tracking-wide flex items-center gap-1 mb-1.5">
                                    <i class="fa fa-calendar-alt text-xs"></i>
                                    <span>Event Date: {{ $albumDate }}</span>
                                </div>

                                <!-- Album Title -->
                                <h3 class="text-lg font-bold text-gray-900 leading-snug">
                                    {{ $album->name }}
                                </h3>

                                <!-- Album Description -->
                                <p class="text-xs text-gray-600 leading-relaxed mt-2 line-clamp-3">
                                    {{ $album->description ?? 'No detailed description available for this particular school event or function.' }}
                                </p>
                            </div>

                            <!-- View Button Link -->
                            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-xs text-gray-400 font-medium">Total: {{ count($album->photos) }} Photos</span>

                                <a href="{{ url('/album') }}/{{ $album->id }}/{{last(request()->segments())}}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold rounded-sm shadow-xs transition-colors">
                                    <i class="fa fa-folder-open"></i> View Album Photos
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 border border-dashed border-gray-300 rounded-xl max-w-md mx-auto my-6 text-gray-500">
                <i class="fa fa-folder-open text-4xl mb-3 text-gray-300 block"></i>
                <p class="text-sm font-semibold">No school albums listed at the moment.</p>
            </div>
        @endif

    </div>
</section>

<!-- ==========================================
     PROFESSIONAL SCHOOL VIDEO GALLERY SECTION
     ========================================== -->
<section class="py-20 bg-slate-50 text-slate-900 antialiased selection:bg-indigo-500 selection:text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="relative mb-16 pb-6 border-b border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold tracking-wider uppercase border border-indigo-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
                    Campus Media Hub
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    {{ $school->name ?? 'Our Campus' }} <span class="font-light text-slate-500">Video Gallery</span>
                </h2>
                <p class="text-sm sm:text-base text-slate-500 max-w-xl leading-relaxed">
                    Explore active institutional highlights, visual event coverage, and academic archives managed directly by our administration.
                </p>
            </div>

            <!-- Quick Badge Stat -->
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-sm text-xs font-mono text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-500"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>
                Total Records: <span class="font-bold text-slate-900">{{ $videos->count() }}</span>
            </div>
        </div>

        <!-- Videos Responsive Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($videos as $video)
                @php
                    $isLocalFile = !Str::startsWith($video->video_url, ['http://', 'https://']);
                @endphp

                <!-- Professional Video Card -->
                <div class="group bg-white rounded-2xl border border-slate-200/60 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden">

                    <!-- Thumbnail/Player wrapper -->
                    <div class="relative aspect-video bg-slate-950 overflow-hidden flex items-center justify-center">
                        @if($isLocalFile)
                            <!-- HTML5 Native Stream Layout -->
                            <video src="{{ asset($video->video_url) }}" controls class="w-full h-full object-cover z-10" preload="metadata"></video>
                        @else
                            <!-- External Stream Banner Wrapper with Custom Cover overlay -->
                            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 to-indigo-950 flex flex-col justify-center items-center p-6 text-center transition-all duration-300 group-hover:scale-105">
                                <!-- Abstract decorative graphic background lines -->
                                <div class="absolute inset-0 opacity-10 font-mono text-[8px] text-white overflow-hidden pointer-events-none select-none p-2">
                                    CAMPUS_STREAM_TRACKER_ACTIVE_{{ $video->id }}
                                </div>

                                <!-- Play Trigger Button -->
                                <button type="button"
                                        onclick="playOnlineVideo('{{ $video->video_url }}', '{{ addslashes($video->title) }}')"
                                        class="w-14 h-14 rounded-full bg-white text-indigo-600 flex items-center justify-center shadow-lg group-hover:bg-indigo-600 group-hover:text-white transform group-hover:scale-110 transition-all duration-300 z-20 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                </button>

                                <span class="z-20 text-[10px] font-mono tracking-widest uppercase text-white/50 mt-4 px-2.5 py-1 bg-white/10 backdrop-blur-sm rounded-md border border-white/5">
                                    ⚡ Click to Stream
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Meta details section -->
                    <div class="p-6 flex flex-col flex-1 justify-between bg-white">
                        <div class="space-y-3">
                            <!-- MediaType Badges -->
                            <div class="flex items-center justify-between">
                                @if($isLocalFile)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                                        Internal Server Storage
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                        External Web Stream
                                    </span>
                                @endif

                                <span class="text-[11px] font-mono text-slate-400">ID: #00{{ $video->id }}</span>
                            </div>

                            <!-- Professional Title Heading -->
                            <h3 class="font-bold text-slate-800 text-base md:text-md line-clamp-2 leading-snug group-hover:text-indigo-600 transition-colors duration-200">
                                {{ $video->title }}
                            </h3>
                        </div>

                        <!-- Footer Timeline Meta info -->
                        <div class="flex items-center justify-between pt-4 mt-4 border-t border-slate-100 text-[11px] font-medium text-slate-500">
                            <span class="flex items-center gap-1 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                Verified Upload
                            </span>
                            <span class="font-mono text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                                {{ \Carbon\Carbon::parse($video->created_at)->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Professional Empty State Concept Dashboard -->
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-20 bg-white rounded-2xl border border-dashed border-slate-300 shadow-inner">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 text-2xl shadow-sm">
                        📂
                    </div>
                    <h4 class="text-slate-800 font-bold text-base">Archive Core Empty</h4>
                    <p class="text-slate-400 text-xs mt-1 max-w-xs mx-auto leading-relaxed">
                        No video streams are currently published for this school node. Refresh or contact administrator.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ==========================================
     PREMIUM MODAL LIGHTBOX SYSTEM (Tailwind)
     ========================================== -->
<div id="frontVideoModal" class="fixed inset-0 bg-slate-950/90 backdrop-blur-md z-[9999] hidden flex-col items-center justify-center p-4 sm:p-6 transition-all duration-300">
    <!-- Close Action outside -->
    <div class="absolute inset-0 cursor-pointer" onclick="closeOnlineVideo()"></div>

    <div class="w-full max-w-4xl bg-black rounded-2xl overflow-hidden shadow-2xl relative border border-slate-800 z-10 transform scale-95 opacity-0 transition-all duration-300" id="modalContainer">

        <!-- Header Controls Inside Modal -->
        <div class="flex items-center justify-between p-4 bg-slate-900 border-b border-slate-800 text-white">
            <span class="text-xs font-mono tracking-wider text-slate-400 uppercase flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span> Live Broadcast
            </span>
            <button onclick="closeOnlineVideo()" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-red-600 hover:text-white text-xs font-bold font-mono transition-all duration-200">
                ✕ ESC_CLOSE
            </button>
        </div>

        <!-- The Video Screen Viewport -->
        <div class="aspect-video w-full bg-black" id="modalPlayerWrapper">
            <!-- JavaScript appends iframe source here safely -->
        </div>

        <!-- Footer Caption bar -->
        <div class="p-4 bg-slate-900 text-slate-200 text-sm font-semibold border-t border-slate-800 px-6 line-clamp-1" id="modalVideoTitle">
            Stream Title
        </div>
    </div>
</div>

<!-- ==========================================
     CORE INTERACTION CONTROLLER (JAVASCRIPT)
     ========================================== -->
<script>
    function getEmbedUrl(url) {
        // Regular expression matcher for clean YouTube URLs parse patterns
        let regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        let match = url.match(regExp);
        if (match && match[2].length == 11) {
            return "https://www.youtube.com/embed/" + match[2] + "?autoplay=1&rel=0";
        }
        return url;
    }

    function playOnlineVideo(url, title) {
        const modal = document.getElementById('frontVideoModal');
        const container = document.getElementById('modalContainer');
        const wrapper = document.getElementById('modalPlayerWrapper');
        const titleEl = document.getElementById('modalVideoTitle');

        titleEl.innerText = title;
        const embedUrl = getEmbedUrl(url);

        // Injecting the player engine
        wrapper.innerHTML = `<iframe src="${embedUrl}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;

        // Tailwind animations activation classes
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 50);

        document.body.style.overflow = 'hidden';
    }

    function closeOnlineVideo() {
        const modal = document.getElementById('frontVideoModal');
        const container = document.getElementById('modalContainer');
        const wrapper = document.getElementById('modalPlayerWrapper');

        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            wrapper.innerHTML = ''; // Terminate stream sound instantly
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 200);

        document.body.style.overflow = '';
    }

    // Keyboard global triggers binding
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeOnlineVideo();
    });
</script>
<!-- CSS Style (Scrollbar Chhupane Ke Liye) -->
<style>
    /* Isse extra faltu scrollbars gayab ho jayenge aur clean look aayega */
    .scrollbar-none::-webkit-scrollbar {
        display: none !important;
    }
    .scrollbar-none {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }
</style>

<footer class="bg-slate-900 text-slate-400 py-8 text-center text-sm">
  <p>&copy; 2026 EmoIntel. All rights reserved.</p>
</footer>

</body>
</html>
