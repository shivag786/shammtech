<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $submenu->title }} — EmoIntel Platform</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Professional Institutional Font Combination -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Baloo+2:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root { --primary: #F97316; --secondary: #0EA5E9; --accent: #8B5CF6; --dark: #0F172A; --light: #F8FAFC; }
    * { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; background: #F8FAFC; overflow-x: hidden; }
    h1, h2, h3, h4, .brand-font { font-family: 'Baloo 2', cursive; }
    .navbar { backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }
    .hero-bg { background: linear-gradient(135deg, #FFF7ED 0%, #EFF6FF 50%, #F0FDF4 100%); position: relative; }
    .grad-text { background: linear-gradient(135deg, #F97316, #EA580C); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .btn-primary { background: linear-gradient(135deg, #F97316, #EA580C); color: white; border-radius: 6px; padding: 12px 28px; font-weight: 600; font-size: 15px; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .btn-primary:hover { transform: translateY(-1px); opacity: 0.95; }
    .section-tag { display: inline-block; background: #FFF7ED; color: #EA580C; border: 1px solid #FED7AA; border-radius: 4px; padding: 4px 12px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; }

    /* Institutional Structured Block Styling to Match Contact Panels */
    .institutional-block { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03); border-left: 4px solid var(--primary); }

    /* Prose Overrides for Rich HTML Content rendering cleanly from Database Strings */
    .prose p { margin-bottom: 1.25rem; color: #334155; line-height: 1.75; font-size: 14px; font-weight: 500; }
    @media (min-width: 768px) { .prose p { font-size: 15px; } }
    #mobile-menu { display: none; } #mobile-menu.open { display: block; }
  </style>
</head>
<body class="bg-light text-dark">

<!-- ===================== DYNAMIC NAVBAR ===================== -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-2">
        <a href="/" class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-md flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#EA580C)">
            <span class="text-white font-bold text-xs">EI</span>
          </div>
          <span class="text-xl font-extrabold tracking-tight text-slate-900 brand-font">
            <span style="color:#F97316">Emo</span><span>intel</span>
          </span>
        </a>
      </div>

      <!-- Desktop Nav Menu Loop (DB Data) -->
      <div class="hidden lg:flex items-center gap-1">
        <a href="/" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">Home</a>

        @foreach($menuTree as $menu)
          @if(count($menu['submenus']) > 0)
            <div class="relative group">
              <button class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 flex items-center gap-1 transition-colors cursor-pointer">
                {{ $menu['name'] }} <i class="fa fa-chevron-down text-xs mt-0.5 opacity-70"></i>
              </button>
              <div class="absolute top-full left-0 bg-white rounded-lg shadow-lg py-2 w-48 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto border border-slate-200">
                @foreach($menu['submenus'] as $sub)
                  <a href="{{ route('front.submenu.show', $sub['id']) }}/{{Str::slug($school->name)}}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-orange-600 {{ $submenu->id == $sub['id'] ? 'bg-orange-50 text-orange-600 font-bold' : '' }}">
                    {{ $sub['name'] }}
                  </a>
                @endforeach
              </div>
            </div>
          @else
            <a href="/#cat-{{ $menu['id'] }}" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">
              {{ $menu['name'] }}
            </a>
          @endif
        @endforeach

        <a href="{{url('/contact')}}/{{$schoolId}}" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">Contact</a>
      </div>

      <div class="hidden lg:flex items-center gap-4">
        <a href="#" class="text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">Login</a>
        <a href="#" class="btn-primary text-sm py-2 px-4 shadow-none rounded-[6px]">Enroll Now</a>
      </div>

      <button onclick="document.getElementById('mobile-menu').classList.toggle('open')" class="lg:hidden p-2 text-slate-700">
        <i class="fa fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Drawer -->
  <div id="mobile-menu" class="lg:hidden bg-white border-t border-slate-200 px-4 pb-4">
    <div class="flex flex-col gap-1 pt-3">
      <a href="/" class="py-2 font-semibold text-slate-800 border-b border-slate-100">Home</a>
      @foreach($menuTree as $menu)
        @if(count($menu['submenus']) > 0)
          <div class="border-b border-slate-100 py-2">
            <span class="font-bold text-slate-400 text-xs uppercase block mb-1">{{ $menu['name'] }}</span>
            <div class="pl-3 flex flex-col gap-1">
              @foreach($menu['submenus'] as $sub)
                <a href="{{ route('front.submenu.show', $sub['id']) }}" class="text-sm font-semibold text-slate-700 hover:text-orange-600">{{ $sub['name'] }}</a>
              @endforeach
            </div>
          </div>
        @else
          <a href="/#cat-{{ $menu['id'] }}" class="py-2 font-semibold text-slate-800 border-b border-slate-100">{{ $menu['name'] }}</a>
        @endif
      @endforeach
      <a href="{{url('/contact')}}/{{$schoolId}}" class="py-2 font-semibold text-slate-800 border-b border-slate-100">Contact</a>
      <a href="#" class="btn-primary text-center mt-3 block rounded-[6px]">Enroll Now</a>
    </div>
  </div>
</nav>

<!-- ===================== OFFICIAL ARCHIVE MAIN VIEW ===================== -->
<section class="py-24 hero-bg min-h-screen">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <!-- Title Area (Always Visible) -->
    <div class="mb-8">
      <div class="section-tag">Academic Repository</div>
      <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-2">{{ $submenu->title }}</h1>
      <p class="text-sm text-slate-500 max-w-2xl">Central digital framework content node. Verified under official guidelines for standard academic and professional resources.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- LEFT SIDE PANEL (Dikhne ki shart: Agar text content database mein available ho tabhi yeh left layout 5-cols banega) -->
      @if(!empty(trim($submenu->content)))
        <div class="lg:col-span-5 space-y-6">
          <!-- Left Information Sub-Panel Box -->
          <div class="bg-white p-5 rounded-xl border border-slate-200 space-y-5 shadow-sm">
            <!-- Verification Counter -->
            <div class="flex gap-3 items-start">
              <div class="text-slate-600 mt-0.5"><i class="fa-solid fa-circle-check text-orange-500 text-sm"></i></div>
              <div>
                <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Node Registry Status</h5>
                <p class="text-sm font-semibold text-slate-900 mt-0.5">Active & Fully Verified</p>
                <p class="text-[11px] text-slate-500 font-medium">Session Framework Cycle: 2026</p>
              </div>
            </div>
            <!-- Real-Time Timeline Stamp -->
            <div class="flex gap-3 items-start border-t border-slate-200/60 pt-4">
              <div class="text-slate-600 mt-0.5"><i class="fa-solid fa-clock text-slate-400 text-sm"></i></div>
              <div>
                <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Operational Availability</h5>
                <p class="text-sm font-semibold text-slate-900 mt-0.5">24/7 Global Access Console</p>
              </div>
            </div>
          </div>

          <!-- Left Image Banner Content Wrapper (If database contains an active image) -->
          @if(!empty($submenu->image_path))
            <div class="rounded-xl border border-slate-200 overflow-hidden shadow-sm bg-white p-1.5">
              <img src="{{ url($submenu->image_path) }}" alt="{{ $submenu->title }}" class="w-full h-auto rounded-lg object-cover max-h-[350px]">
            </div>
          @endif
        </div>
      @endif

      <!-- RIGHT SIDE / MAIN WORKSPACE PANEL -->
      <!-- Condition Check: Agar text content null hai, toh yeh right pane 'lg:col-span-12' bankar poora screen occupy kar lega -->
      <div class="{{ !empty(trim($submenu->content)) ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">

        <!-- 1. Document Record Content Sheet Box (Sirf tabhi dikhega jab text null nahi hoga) -->
        @if(!empty(trim($submenu->content)))
          <div class="institutional-block bg-white p-6 md:p-8 border border-slate-200 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-1 flex items-center gap-2">
              <i class="fa-solid fa-file-invoice text-slate-700"></i> Central Dossier Information Sheet
            </h3>
            <p class="text-xs text-slate-500 mb-6 border-b border-slate-100 pb-3">Official data fields rendered directly from secure resource tables.</p>

            <!-- Core Rich Content Wrapper Output -->
            <div class="prose max-w-none text-slate-600 mt-4">
              {!! $submenu->content !!}
            </div>
          </div>
        @endif

        <!-- If text content is null, but image exists, show the image full-width here -->
        @if(empty(trim($submenu->content)) && !empty($submenu->image_path))
          <div class="rounded-xl border border-slate-200 overflow-hidden shadow-sm bg-white p-2">
            <img src="{{ url($submenu->image_path) }}" alt="{{ $submenu->title }}" class="w-full h-auto rounded-lg object-cover">
          </div>
        @endif

        <!-- 2. Condition: Document Resource PDF Framework Block (If attached in record, hamesha full width setup respond karega) -->
        @if(!empty($submenu->pdf_path))
          <div class="institutional-block bg-white p-6 border border-slate-200 shadow-sm space-y-4" style="border-left-color: #0EA5E9;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-slate-900 flex items-center justify-center text-white text-sm shadow-sm">
                  <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-slate-900">Embedded Verification Exhibit</h4>
                  <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Format: Secure Portable Document (PDF)</p>
                </div>
              </div>
              <a href="{{ url($submenu->pdf_path) }}" download class="w-full sm:w-auto bg-slate-900 text-white font-semibold rounded text-xs py-2.5 px-4 shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2 cursor-pointer">
                <i class="fa-solid fa-download"></i> Download Resource
              </a>
            </div>

            <!-- Integrated High-Fidelity Desktop PDF Browser Embed Viewport -->
            <div class="rounded-lg border border-slate-200 h-[650px] overflow-hidden bg-slate-50 shadow-inner">
              <embed src="{{ url($submenu->pdf_path) }}#toolbar=1" type="application/pdf" class="w-full h-full" />
            </div>
          </div>
        @endif

      </div>

    </div>
  </div>
</section>

<!-- ===================== INSTITUTIONAL FOOTER ===================== -->
<footer class="bg-slate-900 text-slate-400 py-8 text-center text-xs border-t border-slate-800 tracking-wider">
  <p>&copy; 2026 EmoIntel Platform. Educational Framework Operations. All rights reserved.</p>
</footer>

</body>
</html>
