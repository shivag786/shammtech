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
    :root {
      --primary: #F97316;
      --secondary: #0EA5E9;
      --accent: #8B5CF6;
      --green: #22C55E;
      --yellow: #FBBF24;
      --dark: #0F172A;
      --light: #F8FAFC;
    }
    * { scroll-behavior: smooth; }
    body { font-family: 'Nunito', sans-serif; background: #F8FAFC; overflow-x: hidden; }
    h1,h2,h3,h4 { font-family: 'Baloo 2', cursive; }

    /* Navbar */
    .navbar { backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }

    /* Hero */
    .hero-bg {
      background: linear-gradient(135deg, #FFF7ED 0%, #EFF6FF 50%, #F0FDF4 100%);
      position: relative;
      overflow: hidden;
    }
    .hero-blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.35;
      pointer-events: none;
    }
    .blob1 { width: 500px; height: 500px; background: #F97316; top: -100px; left: -100px; }
    .blob2 { width: 400px; height: 400px; background: #0EA5E9; bottom: -80px; right: -80px; }
    .blob3 { width: 300px; height: 300px; background: #8B5CF6; top: 50%; left: 50%; transform: translate(-50%,-50%); }

    /* Floating badge */
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
    .float-badge { animation: float 3s ease-in-out infinite; }
    .float-badge2 { animation: float 3.5s ease-in-out infinite 0.5s; }
    .float-badge3 { animation: float 4s ease-in-out infinite 1s; }

    /* Stats ticker */
    .stat-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      border-left: 4px solid var(--primary);
      transition: transform 0.3s;
    }
    .stat-card:hover { transform: translateY(-4px); }

    /* Module cards */
    .module-card {
      border-radius: 24px;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }
    .module-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      opacity: 0;
      transition: opacity 0.3s;
    }
    .module-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.15); }

    /* Course card */
    .course-card {
      border-radius: 20px;
      transition: all 0.3s;
      overflow: hidden;
      background: white;
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    }
    .course-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.14); }

    /* School card */
    .school-card {
      border-radius: 20px;
      background: white;
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      transition: all 0.3s;
      overflow: hidden;
    }
    .school-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); }

    /* Coins section */
    .coin-glow { box-shadow: 0 0 40px rgba(251,191,36,0.4); }

    /* Franchise card */
    .franchise-card {
      border-radius: 20px;
      background: white;
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      transition: all 0.3s;
    }
    .franchise-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.12); }

    /* Gradient text */
    .grad-text { background: linear-gradient(135deg, #F97316, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .grad-text-blue { background: linear-gradient(135deg, #0EA5E9, #22C55E); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

    /* Badges */
    .badge-online { background: #DCFCE7; color: #16A34A; }
    .badge-offline { background: #FEF3C7; color: #D97706; }

    /* CTA button */
    .btn-primary {
      background: linear-gradient(135deg, #F97316, #EA580C);
      color: white;
      border-radius: 50px;
      padding: 14px 32px;
      font-weight: 700;
      font-size: 16px;
      transition: all 0.3s;
      box-shadow: 0 4px 20px rgba(249,115,22,0.4);
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(249,115,22,0.5); }

    .btn-secondary {
      background: white;
      color: #0F172A;
      border: 2px solid #E2E8F0;
      border-radius: 50px;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 16px;
      transition: all 0.3s;
    }
    .btn-secondary:hover { border-color: #F97316; color: #F97316; transform: translateY(-2px); }

    /* Section heading */
    .section-tag {
      display: inline-block;
      background: linear-gradient(135deg, #FFF7ED, #FEF3C7);
      color: #EA580C;
      border: 1px solid #FED7AA;
      border-radius: 50px;
      padding: 4px 16px;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 12px;
    }

    /* Testimonial card */
    .testimonial-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 2px 20px rgba(0,0,0,0.07);
      transition: all 0.3s;
    }
    .testimonial-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.12); }

    /* Tab active */
    .tab-btn.active { background: linear-gradient(135deg, #F97316, #EA580C); color: white; }
    .tab-btn { transition: all 0.3s; }

    /* Footer */
    footer { background: #0F172A; }

    /* Scroll reveal */
    @keyframes fadeUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
    .fade-up { animation: fadeUp 0.6s ease both; }

    /* Mobile menu */
    #mobile-menu { display: none; }
    #mobile-menu.open { display: block; }

    /* Marquee */
    .marquee-track {
      display: flex;
      gap: 32px;
      animation: marquee 28s linear infinite;
      width: max-content;
    }
    @keyframes marquee { from{transform:translateX(0)} to{transform:translateX(-50%)} }

    /* Ribbon */
    .ribbon {
      position: absolute;
      top: 16px; right: -8px;
      background: #F97316;
      color: white;
      font-size: 11px;
      font-weight: 800;
      padding: 3px 14px;
      border-radius: 4px 0 0 4px;
    }
    .ribbon::after {
      content: '';
      position: absolute;
      right: 0; bottom: -7px;
      border-top: 7px solid #C2410C;
      border-right: 8px solid transparent;
    }

    /* Star rating */
    .stars { color: #FBBF24; }

    /* Progress bar */
    .progress-bar { background: linear-gradient(90deg, #F97316, #FBBF24); height: 6px; border-radius: 4px; }
  </style>
</head>
<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16">
      <!-- Logo -->
      <div class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
          <span class="text-white font-black text-sm">EI</span>
        </div>
        <span class="text-xl font-black" style="font-family:'Baloo 2',cursive">
          <span style="color:#F97316">Emo</span><span style="color:#0F172A">intel</span>
        </span>
      </div>

      <!-- Desktop Nav -->
      <div class="hidden lg:flex items-center gap-1">
        <a href="#" class="px-3 py-2 text-sm font-700 text-gray-800 hover:text-orange-500 transition-colors font-bold">Home</a>
        <div class="relative group">
          <button class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 flex items-center gap-1 transition-colors">Schools <i class="fa fa-chevron-down text-xs mt-0.5"></i></button>
          <div class="absolute top-full left-0 bg-white rounded-xl shadow-xl py-2 w-44 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto">
            <a href="#schools" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">Browse Schools</a>
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">Register School</a>
          </div>
        </div>
        <div class="relative group">
          <button class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 flex items-center gap-1 transition-colors">Courses <i class="fa fa-chevron-down text-xs mt-0.5"></i></button>
          <div class="absolute top-full left-0 bg-white rounded-xl shadow-xl py-2 w-44 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto">
            <a href="#courses" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">Academic Coaching</a>
            <a href="#courses" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">Casual / Hobby</a>
            <a href="#courses" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">Special Programs</a>
          </div>
        </div>
        <a href="#shop" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Shop</a>
        <a href="#coins" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">🪙 Coins</a>
        <a href="#franchise" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Franchise</a>
        <a href="#" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Career</a>
      </div>

      <!-- CTA Buttons -->
      <div class="hidden lg:flex items-center gap-3">
        <a href="#" class="text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">Login</a>
        <a href="#" class="btn-primary text-sm py-2.5 px-5">Enroll Now</a>
      </div>

      <!-- Mobile menu button -->
      <button onclick="document.getElementById('mobile-menu').classList.toggle('open')" class="lg:hidden p-2 text-gray-700">
        <i class="fa fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="lg:hidden bg-white border-t border-gray-100 px-4 pb-4">
    <div class="flex flex-col gap-2 pt-3">
      <a href="#" class="py-2 font-bold text-gray-800 border-b border-gray-100">Home</a>
      <a href="#schools" class="py-2 font-bold text-gray-800 border-b border-gray-100">Schools</a>
      <a href="#courses" class="py-2 font-bold text-gray-800 border-b border-gray-100">Courses</a>
      <a href="#shop" class="py-2 font-bold text-gray-800 border-b border-gray-100">Shop</a>
      <a href="#franchise" class="py-2 font-bold text-gray-800 border-b border-gray-100">Franchise</a>
      <a href="#" class="btn-primary text-center mt-2">Enroll Now</a>
    </div>
  </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero-bg pt-24 pb-16 md:pt-28 md:pb-24 min-h-screen flex items-center">
  <div class="hero-blob blob1"></div>
  <div class="hero-blob blob2"></div>
  <div class="hero-blob blob3"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left Content -->
      <div class="text-left">
        <div class="inline-flex items-center gap-2 bg-white rounded-full px-4 py-2 shadow-md mb-6">
          <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
          <span class="text-sm font-bold text-gray-700">Now in Bhubaneswar, Odisha 🎉</span>
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight text-gray-900 mb-6">
          Play, Learn<br/>& <span class="grad-text">Grow Together</span>
        </h1>
        <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
          India's all-in-one education platform — find schools, join coaching classes, hire expert tutors, shop learning products, and earn coins. Everything your child needs to <strong>become a future leader.</strong>
        </p>
        <div class="flex flex-wrap gap-4 mb-10">
          <a href="#courses" class="btn-primary">Explore Courses</a>
          <a href="#schools" class="btn-secondary">Find Schools</a>
        </div>

        <!-- Quick Stats Row -->
        <div class="flex flex-wrap gap-6">
          <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">
              <i class="fa fa-school text-orange-500"></i>
            </div>
            <div>
              <div class="text-xl font-black text-gray-900">200+</div>
              <div class="text-xs text-gray-500 font-semibold">Schools Listed</div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
              <i class="fa fa-users text-blue-500"></i>
            </div>
            <div>
              <div class="text-xl font-black text-gray-900">5000+</div>
              <div class="text-xs text-gray-500 font-semibold">Happy Students</div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
              <i class="fa fa-chalkboard-teacher text-purple-500"></i>
            </div>
            <div>
              <div class="text-xl font-black text-gray-900">150+</div>
              <div class="text-xs text-gray-500 font-semibold">Expert Tutors</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Visual -->
      <div class="relative flex justify-center">
        <!-- Main card -->
        <div class="relative w-full max-w-sm">
          <!-- Central illustration card -->
          <div class="bg-white rounded-3xl shadow-2xl p-6 relative z-10">
            <div class="w-full h-56 rounded-2xl flex items-center justify-center mb-4 overflow-hidden" style="background:linear-gradient(135deg,#FFF7ED,#EFF6FF)">
              <!-- Illustration with emojis/icons -->
              <div class="grid grid-cols-3 gap-4">
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">🏫</div>
                  <span class="text-xs font-bold text-gray-600">Schools</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">📚</div>
                  <span class="text-xs font-bold text-gray-600">Courses</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">🛍️</div>
                  <span class="text-xs font-bold text-gray-600">Shop</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-yellow-100 flex items-center justify-center text-3xl">🪙</div>
                  <span class="text-xs font-bold text-gray-600">Coins</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl">🏆</div>
                  <span class="text-xs font-bold text-gray-600">Contests</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                  <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-3xl">🤝</div>
                  <span class="text-xs font-bold text-gray-600">Franchise</span>
                </div>
              </div>
            </div>
            <div class="text-center">
              <div class="font-black text-lg text-gray-900 mb-1">One Platform, Everything</div>
              <div class="text-sm text-gray-500">Schools • Coaching • Shop • Franchise</div>
            </div>
          </div>

          <!-- Floating badges -->
          <div class="float-badge absolute -top-4 -left-8 bg-white rounded-2xl shadow-lg px-4 py-3 flex items-center gap-2 z-20">
            <span class="text-2xl">⭐</span>
            <div>
              <div class="font-black text-sm text-gray-900">4.9/5 Rating</div>
              <div class="text-xs text-gray-500">by 5000+ parents</div>
            </div>
          </div>

          <div class="float-badge2 absolute -bottom-4 -right-8 bg-white rounded-2xl shadow-lg px-4 py-3 flex items-center gap-2 z-20">
            <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
              <i class="fa fa-check text-green-500"></i>
            </div>
            <div>
              <div class="font-black text-sm text-gray-900">Classes Live</div>
              <div class="text-xs text-gray-500">Online & Offline</div>
            </div>
          </div>

          <div class="float-badge3 absolute top-1/2 -right-12 bg-orange-500 rounded-2xl shadow-lg px-3 py-2 flex items-center gap-2 z-20">
            <span class="text-white text-lg">🪙</span>
            <div>
              <div class="font-black text-xs text-white">Earn Coins</div>
              <div class="text-xs text-orange-200">On every purchase</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== PARTNERS MARQUEE ===================== -->
<div class="bg-white border-y border-gray-100 py-5 overflow-hidden">
  <div class="flex overflow-hidden">
    <div class="marquee-track">
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🏫 Ryan International School</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">📚 CBSE Coaching</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🎵 Music Classes</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🎨 Art & Drawing</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">♟️ Chess Program</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🤖 Robotics</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">💻 Computer Science</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🎭 Dance Classes</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">📖 Class 5-12 Tuition</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🏫 Ryan International School</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">📚 CBSE Coaching</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🎵 Music Classes</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🎨 Art & Drawing</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">♟️ Chess Program</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">🤖 Robotics</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">💻 Computer Science</span>
      <span class="text-gray-200">|</span>
      <span class="text-gray-400 font-bold text-sm whitespace-nowrap">📖 Class 5-12 Tuition</span>
    </div>
  </div>
</div>

<!-- ===================== STATS ===================== -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="stat-card p-6 text-center" style="border-left-color:#F97316">
        <div class="text-4xl font-black text-gray-900">200<span class="text-orange-500">+</span></div>
        <div class="text-sm text-gray-500 font-semibold mt-1">Schools & Institutes</div>
        <div class="text-xs text-orange-400 font-bold mt-2">↑ Across India</div>
      </div>
      <div class="stat-card p-6 text-center" style="border-left-color:#0EA5E9">
        <div class="text-4xl font-black text-gray-900">5K<span class="text-blue-500">+</span></div>
        <div class="text-sm text-gray-500 font-semibold mt-1">Students Enrolled</div>
        <div class="text-xs text-blue-400 font-bold mt-2">↑ Growing monthly</div>
      </div>
      <div class="stat-card p-6 text-center" style="border-left-color:#8B5CF6">
        <div class="text-4xl font-black text-gray-900">150<span class="text-purple-500">+</span></div>
        <div class="text-sm text-gray-500 font-semibold mt-1">Expert Tutors</div>
        <div class="text-xs text-purple-400 font-bold mt-2">↑ Verified & trained</div>
      </div>
      <div class="stat-card p-6 text-center" style="border-left-color:#22C55E">
        <div class="text-4xl font-black text-gray-900">20<span class="text-green-500">+</span></div>
        <div class="text-sm text-gray-500 font-semibold mt-1">Franchise Cities</div>
        <div class="text-xs text-green-400 font-bold mt-2">↑ Expanding fast</div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== 4 MODULES ===================== -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-14">
      <div class="section-tag">Everything In One Place</div>
      <h2 class="text-3xl md:text-4xl font-black text-gray-900">What EmoIntel Offers</h2>
      <p class="text-gray-500 mt-3 max-w-xl mx-auto">Four powerful features designed to support your child's complete learning journey</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
      <!-- Module 1 -->
      <div class="module-card p-7 bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200">
        <div class="w-14 h-14 rounded-2xl bg-orange-500 flex items-center justify-center text-2xl mb-5 shadow-lg">🏫</div>
        <h3 class="text-xl font-black text-gray-900 mb-3">School Discovery</h3>
        <p class="text-sm text-gray-600 mb-5 leading-relaxed">Browse 200+ schools and institutes across cities. Compare facilities, ratings, boards, and admission details all in one place.</p>
        <a href="#schools" class="inline-flex items-center gap-2 text-orange-600 font-bold text-sm hover:gap-3 transition-all">Explore Schools <i class="fa fa-arrow-right"></i></a>
      </div>

      <!-- Module 2 -->
      <div class="module-card p-7 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
        <div class="w-14 h-14 rounded-2xl bg-blue-500 flex items-center justify-center text-2xl mb-5 shadow-lg">📚</div>
        <h3 class="text-xl font-black text-gray-900 mb-3">Coaching Classes</h3>
        <p class="text-sm text-gray-600 mb-5 leading-relaxed">Online & offline coaching for Class 5–12. Group & personal sessions. Expert tutors for all subjects. Starting in Bhubaneswar.</p>
        <a href="#courses" class="inline-flex items-center gap-2 text-blue-600 font-bold text-sm hover:gap-3 transition-all">Browse Courses <i class="fa fa-arrow-right"></i></a>
      </div>

      <!-- Module 3 -->
      <div class="module-card p-7 bg-gradient-to-br from-green-50 to-green-100 border border-green-200">
        <div class="w-14 h-14 rounded-2xl bg-green-500 flex items-center justify-center text-2xl mb-5 shadow-lg">🛍️</div>
        <h3 class="text-xl font-black text-gray-900 mb-3">Shop & Earn Coins</h3>
        <p class="text-sm text-gray-600 mb-5 leading-relaxed">Buy books, art supplies, STEM kits & more. Earn EmoCoins on every purchase and redeem them for free products & discounts.</p>
        <a href="#shop" class="inline-flex items-center gap-2 text-green-600 font-bold text-sm hover:gap-3 transition-all">Visit Shop <i class="fa fa-arrow-right"></i></a>
      </div>

      <!-- Module 4 -->
      <div class="module-card p-7 bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200">
        <div class="w-14 h-14 rounded-2xl bg-purple-500 flex items-center justify-center text-2xl mb-5 shadow-lg">🤝</div>
        <h3 class="text-xl font-black text-gray-900 mb-3">Franchise Program</h3>
        <p class="text-sm text-gray-600 mb-5 leading-relaxed">Bring EmoIntel to your city. Low investment, full support. Apply now to become an EmoIntel franchise partner in your area.</p>
        <a href="#franchise" class="inline-flex items-center gap-2 text-purple-600 font-bold text-sm hover:gap-3 transition-all">Apply Now <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

@php

$emojiMap = [
    'Mathematics'      => ['🔢', 'linear-gradient(135deg,#FEF3C7,#FDE68A)'],
    'Science'          => ['🔬', 'linear-gradient(135deg,#DCFCE7,#BBF7D0)'],
    'Physics'          => ['⚛️',  'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
    'Chemistry'        => ['🧪', 'linear-gradient(135deg,#F0FDF4,#DCFCE7)'],
    'Biology'          => ['🧬', 'linear-gradient(135deg,#ECFDF5,#D1FAE5)'],
    'English'          => ['📖', 'linear-gradient(135deg,#FFF7ED,#FFEDD5)'],
    'Hindi'            => ['📝', 'linear-gradient(135deg,#FEF3C7,#FDE68A)'],
    'Odia'             => ['📜', 'linear-gradient(135deg,#FFF7ED,#FFEDD5)'],
    'Social Studies'   => ['🌍', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
    'IT / Computer'    => ['💻', 'linear-gradient(135deg,#FFF7ED,#FFEDD5)'],
    'Guitar'           => ['🎸', 'linear-gradient(135deg,#F3E8FF,#E9D5FF)'],
    'Violin'           => ['🎻', 'linear-gradient(135deg,#FDF4FF,#F3E8FF)'],
    'Piano'            => ['🎹', 'linear-gradient(135deg,#F0FDFB,#CCFBF1)'],
    'Drawing & Art'    => ['🎨', 'linear-gradient(135deg,#FFE4E6,#FECDD3)'],
    'Painting'         => ['🖌️', 'linear-gradient(135deg,#FFF1F2,#FFE4E6)'],
    'Dance'            => ['💃', 'linear-gradient(135deg,#ECFDF5,#D1FAE5)'],
    'Chess'            => ['♟️',  'linear-gradient(135deg,#FEF3C7,#FDE68A)'],
    'Robotics'         => ['🤖', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
    'Photography'      => ['📷', 'linear-gradient(135deg,#F8FAFC,#E2E8F0)'],
    'Yoga'             => ['🧘', 'linear-gradient(135deg,#F0FDF4,#DCFCE7)'],
    'Cricket'          => ['🏏', 'linear-gradient(135deg,#FEF3C7,#FDE68A)'],
    'Football'         => ['⚽', 'linear-gradient(135deg,#ECFDF5,#D1FAE5)'],
    'Basketball'       => ['🏀', 'linear-gradient(135deg,#FFF7ED,#FFEDD5)'],
    'Karate'           => ['🥋', 'linear-gradient(135deg,#FFF1F2,#FFE4E6)'],
    'Swimming'         => ['🏊', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
    'Coding / Python'  => ['🐍', 'linear-gradient(135deg,#F0FDF4,#DCFCE7)'],
    'Public Speaking'  => ['🎤', 'linear-gradient(135deg,#FFF7ED,#FFEDD5)'],
    'English Speaking' => ['🗣️', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
];

$categoryDefaults = [
    'academic' => ['📚', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'],
    'hobby'    => ['🎭', 'linear-gradient(135deg,#F3E8FF,#E9D5FF)'],
    'special'  => ['⭐', 'linear-gradient(135deg,#FEF3C7,#FDE68A)'],
    'language' => ['🌐', 'linear-gradient(135deg,#ECFDF5,#D1FAE5)'],
    'sports'   => ['🏅', 'linear-gradient(135deg,#FFF1F2,#FFE4E6)'],
];
@endphp

<section id="courses" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
      <div>
        <div class="section-tag">Coaching Classes</div>
        <h2 class="text-3xl md:text-4xl font-black text-gray-900">Academic & Hobby Courses</h2>
        <p class="text-gray-500 mt-2">Class 5–12 academic coaching + creative skill classes. Online & offline both available.</p>
      </div>
      <a href="{{ route('courses.index') }}" class="hidden md:inline-flex items-center gap-2 text-orange-500 font-bold hover:gap-3 transition-all mt-4 md:mt-0">
        View All Courses <i class="fa fa-arrow-right"></i>
      </a>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex gap-3 mb-8 flex-wrap">
      <button onclick="filterCourses('all', this)"
        class="tab-btn active px-5 py-2 rounded-full font-bold text-sm border border-gray-200">
        All
        @if($courses->count())
          <span class="ml-1 bg-orange-100 text-orange-600 text-xs px-1.5 py-0.5 rounded-full">{{ $courses->count() }}</span>
        @endif
      </button>
      <button onclick="filterCourses('academic', this)"
        class="tab-btn px-5 py-2 rounded-full font-bold text-sm border border-gray-200 text-gray-600">
        Academic (5–12)
        <span class="ml-1 text-xs text-gray-400">{{ $courses->where('category','academic')->count() }}</span>
      </button>
      <button onclick="filterCourses('hobby', this)"
        class="tab-btn px-5 py-2 rounded-full font-bold text-sm border border-gray-200 text-gray-600">
        Hobby & Skills
        <span class="ml-1 text-xs text-gray-400">{{ $courses->where('category','hobby')->count() }}</span>
      </button>
      <button onclick="filterCourses('online', this)"
        class="tab-btn px-5 py-2 rounded-full font-bold text-sm border border-gray-200 text-gray-600">
        🟢 Online
        <span class="ml-1 text-xs text-gray-400">{{ $courses->where('mode','online')->count() }}</span>
      </button>
      <button onclick="filterCourses('offline', this)"
        class="tab-btn px-5 py-2 rounded-full font-bold text-sm border border-gray-200 text-gray-600">
        🏢 Offline
        <span class="ml-1 text-xs text-gray-400">{{ $courses->where('mode','offline')->count() }}</span>
      </button>
    </div>

    {{-- Course Grid --}}
    @if($courses->isEmpty())
      <div class="text-center py-20 text-gray-400">
        <div class="text-5xl mb-4">📭</div>
        <div class="font-bold text-lg">No courses available right now</div>
        <div class="text-sm mt-1">Check back soon — new batches are being added.</div>
      </div>
    @else
    <div id="course-grid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

      @foreach($courses as $course)
        @php
          // Resolve emoji & gradient
          $visual   = $emojiMap[$course->sub_category ?? '']
                   ?? $categoryDefaults[$course->category]
                   ?? ['📚', 'linear-gradient(135deg,#EFF6FF,#DBEAFE)'];
          $emoji    = $visual[0];
          $gradient = $visual[1];

          // Data attributes for JS filtering: category + mode + hybrid support
          $filterTags = trim($course->category . ' ' . $course->mode);
          if ($course->mode === 'hybrid') {
              $filterTags .= ' online offline';
          }

          // Audience badge
          $audienceBadge = $course->age_band
              ? $course->age_band
              : ($course->class_band ?? null);

          $audienceColor = match($course->category) {
              'academic'  => 'bg-blue-50 text-blue-600',
              'hobby'     => 'bg-purple-50 text-purple-600',
              'sports'    => 'bg-red-50 text-red-600',
              'language'  => 'bg-green-50 text-green-600',
              'special'   => 'bg-yellow-50 text-yellow-600',
              default     => 'bg-gray-50 text-gray-600',
          };

          // Seats availability
          $seatsLeft   = max(0, $course->total_seats - $course->filled_seats);
          $seatsPct    = $course->total_seats > 0
              ? round($course->filled_seats / $course->total_seats * 100)
              : 0;
          $seatsColor  = $seatsPct >= 90 ? 'text-red-500' : ($seatsPct >= 70 ? 'text-orange-500' : 'text-green-600');
          $isFull      = $seatsLeft <= 0;
        @endphp

        <div class="course-card" data-type="{{ $filterTags }}">

          {{-- Thumbnail or emoji banner --}}
          @if($course->thumbnail)
            <div class="h-36 overflow-hidden relative">
              <img src="{{ asset('storage/' . $course->thumbnail) }}"
                alt="{{ $course->name }}"
                class="w-full h-full object-cover"/>
              {{-- Badges over image --}}
              <div class="absolute top-2 left-2 flex gap-1 flex-wrap">
                @if($course->is_best_seller)
                  <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">🔥 Best Seller</span>
                @endif
                @if($course->is_featured)
                  <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">⭐ Featured</span>
                @endif
              </div>
            </div>
          @else
            <div class="h-36 flex items-center justify-center text-5xl relative" style="background:{{ $gradient }}">
              {{ $emoji }}
              <div class="absolute top-2 left-2 flex gap-1 flex-wrap">
                @if($course->is_best_seller)
                  <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">🔥 Best Seller</span>
                @endif
                @if($course->is_featured)
                  <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">⭐ Featured</span>
                @endif
              </div>
            </div>
          @endif

          <div class="p-4">

            {{-- Badges row --}}
            <div class="flex gap-2 mb-2 flex-wrap">
              {{-- Mode badge --}}
              @if($course->mode === 'online')
                <span class="badge-online text-xs font-bold px-2 py-0.5 rounded-full">🟢 Online</span>
              @elseif($course->mode === 'offline')
                <span class="badge-offline text-xs font-bold px-2 py-0.5 rounded-full">🏢 Offline</span>
              @else
                <span class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2 py-0.5 rounded-full">🔀 Hybrid</span>
              @endif

              {{-- Audience badge --}}
              @if($audienceBadge)
                <span class="{{ $audienceColor }} text-xs font-bold px-2 py-0.5 rounded-full">{{ $audienceBadge }}</span>
              @endif

              {{-- Certificate badge --}}
              @if($course->certificate_provided)
                <span class="bg-green-50 text-green-600 text-xs font-bold px-2 py-0.5 rounded-full">🎓 Cert</span>
              @endif
            </div>

            {{-- Name --}}
            <h4 class="font-black text-gray-900 mb-1 leading-tight">
              <a href="{{ route('courses.show', $course->slug) }}" class="hover:text-orange-500 transition-colors">
                {{ $course->name }}
              </a>
            </h4>

            {{-- Short description --}}
            <p class="text-xs text-gray-500 mb-3 line-clamp-2">
              {{ $course->short_description }}
            </p>

            {{-- Schedule quick info --}}
            @if($course->days_of_week || $course->batch_timing)
              <div class="flex items-center gap-1 text-xs text-gray-400 mb-2">
                <span>🕐</span>
                <span>{{ implode(' · ', array_filter([$course->days_of_week, $course->batch_timing])) }}</span>
              </div>
            @endif

            {{-- Tutor --}}
            @if($course->tutor)
              <div class="flex items-center gap-1 text-xs text-gray-400 mb-3">
                <span>👤</span>
                <span>{{ $course->tutor->name }}</span>
              </div>
            @endif

            {{-- Seats bar --}}
            @if($course->total_seats)
              <div class="mb-3">
                <div class="flex justify-between text-xs mb-1">
                  <span class="text-gray-400">Seats</span>
                  <span class="{{ $seatsColor }} font-semibold">
                    {{ $isFull ? 'Full' : $seatsLeft . ' left' }}
                  </span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full rounded-full transition-all {{ $seatsPct >= 90 ? 'bg-red-400' : ($seatsPct >= 70 ? 'bg-orange-400' : 'bg-green-400') }}"
                    style="width: {{ $seatsPct }}%"></div>
                </div>
              </div>
            @endif

            {{-- Price row --}}
            <div class="flex items-center justify-between">
              <div>
                <span class="font-black text-orange-500 text-lg">
                  ₹{{ number_format($course->final_price, 0) }}
                </span>
                @if($course->discount_percent > 0)
                  <span class="text-gray-400 text-xs line-through ml-1">
                    ₹{{ number_format($course->mrp, 0) }}
                  </span>
                  <span class="ml-1 text-xs font-bold text-green-600">
                    {{ $course->discount_percent }}% off
                  </span>
                @endif
                <div class="text-xs text-gray-400 mt-0.5">
                  / {{ str_replace('_', ' ', $course->billing_cycle) }}
                </div>
              </div>

              @if($isFull)
                <button disabled
                  class="bg-gray-200 text-gray-400 text-xs font-bold px-3 py-1.5 rounded-full cursor-not-allowed">
                  Full
                </button>
              @else
                <a href="{{ route('courses.show', $course->slug) }}"
                  class="bg-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full hover:bg-orange-600 transition-colors">
                  Enroll →
                </a>
              @endif
            </div>

          </div>
        </div>
      @endforeach

    </div>

    {{-- Empty state after filter --}}
    <div id="no-results" class="hidden text-center py-16 text-gray-400">
      <div class="text-4xl mb-3">🔍</div>
      <div class="font-bold">No courses match this filter</div>
      <button onclick="filterCourses('all', document.querySelector('.tab-btn'))"
        class="mt-4 text-sm text-orange-500 font-bold hover:underline">Show all courses</button>
    </div>

    @endif

    {{-- View all CTA --}}
    <div class="text-center mt-10">
      <a href="{{ route('courses.index') }}" class="btn-secondary inline-block">View All Courses</a>
    </div>
  </div>
</section>

<style>
.tab-btn { transition: all .2s; }
.tab-btn.active { background: #f97316; color: #fff; border-color: #f97316; }
.badge-online  { background: #dcfce7; color: #16a34a; }
.badge-offline { background: #eff6ff; color: #2563eb; }
.course-card {
  background: #fff; border-radius: 16px; overflow: hidden;
  border: 1px solid #f1f5f9;
  box-shadow: 0 1px 3px rgba(0,0,0,.05), 0 4px 16px rgba(0,0,0,.05);
  transition: transform .2s, box-shadow .2s;
}
.course-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 30px rgba(0,0,0,.1);
}
.course-card[style*="display:none"] { display: none !important; }
.line-clamp-2 { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
</style>

<script>
function filterCourses(type, btn) {
  // Update active tab
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const cards = document.querySelectorAll('.course-card');
  let visible = 0;

  cards.forEach(card => {
    const types = card.dataset.type || '';
    const show  = type === 'all' || types.split(' ').includes(type);
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });

  // Show/hide empty state
  const noResults = document.getElementById('no-results');
  if (noResults) noResults.classList.toggle('hidden', visible > 0);
}
</script>

<!-- ===================== TUTOR HIGHLIGHT ===================== -->
<section class="py-16 bg-gradient-to-br from-orange-500 to-orange-600 relative overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <div style="background:url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2250%22 cy=%2250%22 r=%2240%22 fill=%22none%22 stroke=%22white%22 stroke-width=%221%22/></svg>') repeat; background-size:80px 80px;"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <div class="text-white">
        <div class="inline-block bg-white/20 rounded-full px-4 py-2 text-sm font-bold mb-6">🎓 Now Hiring Tutors in Bhubaneswar</div>
        <h2 class="text-3xl md:text-4xl font-black mb-4">Are You a Passionate Educator?</h2>
        <p class="text-orange-100 text-lg mb-6 leading-relaxed">Join EmoIntel's growing team of tutors. Teach Class 5–12 subjects online or offline, set your schedule, and earn from home.</p>
        <div class="grid grid-cols-2 gap-4 mb-8">
          <div class="bg-white/20 rounded-2xl p-4">
            <div class="text-2xl font-black">₹20K+</div>
            <div class="text-orange-100 text-sm">Monthly earning potential</div>
          </div>
          <div class="bg-white/20 rounded-2xl p-4">
            <div class="text-2xl font-black">Flexible</div>
            <div class="text-orange-100 text-sm">Schedule & batch timings</div>
          </div>
        </div>
        <a href="#" class="bg-white text-orange-600 font-black px-8 py-3 rounded-full hover:shadow-lg transition-all inline-block">Apply as Tutor →</a>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="bg-white/20 rounded-2xl p-5 text-white">
          <div class="text-3xl mb-3">📐</div>
          <div class="font-bold">Mathematics</div>
          <div class="text-orange-100 text-sm">Class 5–12</div>
        </div>
        <div class="bg-white/20 rounded-2xl p-5 text-white">
          <div class="text-3xl mb-3">⚗️</div>
          <div class="font-bold">Science</div>
          <div class="text-orange-100 text-sm">Class 6–12</div>
        </div>
        <div class="bg-white/20 rounded-2xl p-5 text-white">
          <div class="text-3xl mb-3">📝</div>
          <div class="font-bold">English</div>
          <div class="text-orange-100 text-sm">All Classes</div>
        </div>
        <div class="bg-white/20 rounded-2xl p-5 text-white">
          <div class="text-3xl mb-3">🎨</div>
          <div class="font-bold">Arts & Hobby</div>
          <div class="text-orange-100 text-sm">All Ages</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SCHOOLS ===================== -->
<section id="schools" class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
      <div>
        <div class="section-tag">School Directory</div>
        <h2 class="text-3xl md:text-4xl font-black text-gray-900">Leading Institutions</h2>
        <p class="text-gray-500 mt-2">Discover verified schools with full facility info, ratings & admissions</p>
      </div>
      <!-- City filter -->
      <div class="mt-4 md:mt-0 flex items-center gap-3">
        <select class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-semibold text-gray-700 focus:outline-none focus:border-orange-400">
          <option>All Cities</option>
          <option>Bhubaneswar</option>
          <option>Nashik</option>
          <option>Pune</option>
          <option>Mumbai</option>
        </select>
        <a href="#" class="text-orange-500 font-bold text-sm whitespace-nowrap hover:underline">View All →</a>
      </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach ($schools as $school)
          <div class="school-card">
            <div class="h-44 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-6xl relative">
              @if (!empty($school->logo))
                                            <img src="{{ asset('storage/' . $school->logo) }}"
                                                style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                                alt="logo"
                                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&background=2563eb&color=fff&size=128';">
                                        @else
                                            <span style="font-size: 40px;">🏫</span>
                                        @endif
              <div class="absolute top-3 right-3 bg-green-400 text-white text-xs font-bold px-2 py-0.5 rounded-full"><i
                                            class="fa {{ $school->status == 'active' ? 'fa-check-circle' : 'fa-clock' }} text-xs"></i>
                                        {{ $school->status == 'active' ? 'Verified' : ucfirst($school->status ?? 'Pending') }}</div>
            </div>
            <div class="p-5">
              <div class="flex items-start justify-between mb-2">
                <h4 class="font-black text-gray-900">{{ $school->name ?? '--' }}</h4>
                <span class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap ml-2">{{ $school->city ?? '--' }}</span>
              </div>
              <div class="flex items-center gap-1 mb-3 stars text-sm">
                ★★★★★ <span class="text-gray-400 text-xs ml-1">(142 reviews)</span>
              </div>
              <div class="flex flex-wrap gap-2 mb-4">
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg font-semibold">{{ $school->board ?? '--' }}</span>
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg font-semibold">Class 1–12</span>
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg font-semibold">English Medium</span>

              </div>
              <a href="{{ url('school/' . ($school->slug ?? '#')) }}" class="w-full block text-center border-2 border-orange-500 text-orange-500 font-bold text-sm py-2 rounded-xl hover:bg-orange-500 hover:text-white transition-all">View School →</a>
            </div>
          </div>
    @endforeach

    </div>

    <!-- School Registration CTA -->
    <div class="mt-12 bg-gradient-to-br from-orange-50 to-blue-50 rounded-3xl border border-orange-100 p-8 flex flex-col md:flex-row items-center justify-between gap-6">
      <div>
        <h3 class="text-2xl font-black text-gray-900 mb-2">Is your school not listed yet?</h3>
        <p class="text-gray-600">Register your school on EmoIntel for free and reach thousands of parents looking for the best schools.</p>
      </div>
      <a href="#" class="btn-primary whitespace-nowrap">Register Your School →</a>
    </div>
  </div>
</section>

<!-- ===================== SHOP ===================== -->
<section id="shop" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-12">
      <div class="section-tag">Educational Shop</div>
      <h2 class="text-3xl md:text-4xl font-black text-gray-900">Buy & Earn EmoCoins</h2>
      <p class="text-gray-500 mt-2">Quality educational products delivered to your door. Earn coins on every purchase!</p>
    </div>

    <!-- Categories -->
    <div class="flex gap-3 flex-wrap justify-center mb-10">
      <button class="px-4 py-2 bg-orange-500 text-white rounded-full text-sm font-bold">All Products</button>
      <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-sm font-bold hover:border-orange-400 hover:text-orange-500 transition-colors">📚 Books</button>
      <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-sm font-bold hover:border-orange-400 hover:text-orange-500 transition-colors">🔬 Science Kits</button>
      <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-sm font-bold hover:border-orange-400 hover:text-orange-500 transition-colors">🎨 Art Supplies</button>
      <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-sm font-bold hover:border-orange-400 hover:text-orange-500 transition-colors">🤖 STEM Kits</button>
      <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-sm font-bold hover:border-orange-400 hover:text-orange-500 transition-colors">♟️ Chess</button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

      <div class="rounded-2xl border border-gray-100 hover:border-orange-200 p-4 hover:shadow-lg transition-all group relative cursor-pointer">
        <div class="ribbon">-20%</div>
        <div class="h-32 rounded-xl flex items-center justify-center text-5xl mb-3" style="background:#FEF9C3">📚</div>
        <div class="text-xs text-gray-400 font-semibold mb-1">Books</div>
        <h4 class="font-black text-gray-900 text-sm mb-2">NCERT Class 10 Set</h4>
        <div class="flex items-center justify-between">
          <div>
            <span class="font-black text-orange-500">₹580</span>
            <span class="text-gray-300 text-xs line-through ml-1">₹720</span>
          </div>
          <div class="w-7 h-7 rounded-full bg-orange-100 group-hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fa fa-shopping-cart text-xs text-orange-500 group-hover:text-white transition-colors"></i>
          </div>
        </div>
        <div class="mt-2 text-xs text-green-600 font-bold">+29 EmoCoins 🪙</div>
      </div>

      <div class="rounded-2xl border border-gray-100 hover:border-orange-200 p-4 hover:shadow-lg transition-all group relative cursor-pointer">
        <div class="h-32 rounded-xl flex items-center justify-center text-5xl mb-3" style="background:#DCFCE7">🔬</div>
        <div class="text-xs text-gray-400 font-semibold mb-1">Science Kit</div>
        <h4 class="font-black text-gray-900 text-sm mb-2">Junior Scientist Lab Kit</h4>
        <div class="flex items-center justify-between">
          <div>
            <span class="font-black text-orange-500">₹1,200</span>
          </div>
          <div class="w-7 h-7 rounded-full bg-orange-100 group-hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fa fa-shopping-cart text-xs text-orange-500 group-hover:text-white transition-colors"></i>
          </div>
        </div>
        <div class="mt-2 text-xs text-green-600 font-bold">+60 EmoCoins 🪙</div>
      </div>

      <div class="rounded-2xl border border-gray-100 hover:border-orange-200 p-4 hover:shadow-lg transition-all group relative cursor-pointer">
        <div class="ribbon">Hot</div>
        <div class="h-32 rounded-xl flex items-center justify-center text-5xl mb-3" style="background:#FEE2E2">🎨</div>
        <div class="text-xs text-gray-400 font-semibold mb-1">Art Supplies</div>
        <h4 class="font-black text-gray-900 text-sm mb-2">Faber-Castell 48 Color Set</h4>
        <div class="flex items-center justify-between">
          <div>
            <span class="font-black text-orange-500">₹450</span>
            <span class="text-gray-300 text-xs line-through ml-1">₹600</span>
          </div>
          <div class="w-7 h-7 rounded-full bg-orange-100 group-hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fa fa-shopping-cart text-xs text-orange-500 group-hover:text-white transition-colors"></i>
          </div>
        </div>
        <div class="mt-2 text-xs text-green-600 font-bold">+23 EmoCoins 🪙</div>
      </div>

      <div class="rounded-2xl border border-gray-100 hover:border-orange-200 p-4 hover:shadow-lg transition-all group relative cursor-pointer">
        <div class="h-32 rounded-xl flex items-center justify-center text-5xl mb-3" style="background:#EDE9FE">🤖</div>
        <div class="text-xs text-gray-400 font-semibold mb-1">STEM</div>
        <h4 class="font-black text-gray-900 text-sm mb-2">Arduino Starter STEM Kit</h4>
        <div class="flex items-center justify-between">
          <div>
            <span class="font-black text-orange-500">₹1,999</span>
          </div>
          <div class="w-7 h-7 rounded-full bg-orange-100 group-hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fa fa-shopping-cart text-xs text-orange-500 group-hover:text-white transition-colors"></i>
          </div>
        </div>
        <div class="mt-2 text-xs text-green-600 font-bold">+100 EmoCoins 🪙</div>
      </div>

    </div>

    <div class="text-center mt-8">
      <a href="#" class="btn-secondary inline-block">Browse All Products</a>
    </div>
  </div>
</section>

<!-- ===================== COINS ===================== -->
<section id="coins" class="py-20 bg-gradient-to-br from-yellow-50 to-orange-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid lg:grid-cols-2 gap-14 items-center">
      <div>
        <div class="section-tag">Reward Program</div>
        <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-5">Earn EmoCoins 🪙<br/>on Everything!</h2>
        <p class="text-gray-600 mb-8 leading-relaxed text-lg">Every action on EmoIntel earns you coins. Use coins to get discounts, free products, and premium content. Learning just got rewarding!</p>

        <div class="grid gap-4">
          <div class="bg-white rounded-2xl p-4 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center text-2xl">🛍️</div>
            <div class="flex-1">
              <div class="font-black text-gray-900">Shop Purchase</div>
              <div class="text-xs text-gray-500">Earn 5% coins on every product you buy</div>
              <div class="progress-bar w-3/4 mt-2"></div>
            </div>
            <div class="text-orange-500 font-black text-lg">5%</div>
          </div>
          <div class="bg-white rounded-2xl p-4 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">📚</div>
            <div class="flex-1">
              <div class="font-black text-gray-900">Course Enrollment</div>
              <div class="text-xs text-gray-500">Get 50–200 coins when you join any class</div>
              <div class="progress-bar w-1/2 mt-2"></div>
            </div>
            <div class="text-orange-500 font-black text-lg">200</div>
          </div>
          <div class="bg-white rounded-2xl p-4 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">👥</div>
            <div class="flex-1">
              <div class="font-black text-gray-900">Refer a Friend</div>
              <div class="text-xs text-gray-500">Earn 500 coins for each successful referral</div>
              <div class="progress-bar w-1/4 mt-2"></div>
            </div>
            <div class="text-orange-500 font-black text-lg">500</div>
          </div>
          <div class="bg-white rounded-2xl p-4 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-2xl">🏆</div>
            <div class="flex-1">
              <div class="font-black text-gray-900">Win Contests</div>
              <div class="text-xs text-gray-500">Top participants earn bonus coins & prizes</div>
              <div class="progress-bar w-1/5 mt-2" style="background:linear-gradient(90deg,#8B5CF6,#EC4899)"></div>
            </div>
            <div class="text-orange-500 font-black text-lg">1000</div>
          </div>
        </div>
      </div>

      <div class="flex justify-center">
        <div class="w-72 h-72 rounded-full coin-glow flex items-center justify-center relative" style="background:linear-gradient(135deg,#FBBF24,#F59E0B)">
          <div class="text-center text-white">
            <div class="text-7xl mb-2">🪙</div>
            <div class="text-2xl font-black">EmoCoins</div>
            <div class="text-yellow-200 text-sm font-semibold mt-1">Earn. Redeem. Win.</div>
          </div>
          <!-- Orbiting labels -->
          <div class="absolute -top-4 right-8 bg-white rounded-full px-3 py-1 shadow-lg">
            <span class="text-xs font-black text-yellow-600">📦 Free Products</span>
          </div>
          <div class="absolute -bottom-4 left-8 bg-white rounded-full px-3 py-1 shadow-lg">
            <span class="text-xs font-black text-orange-600">💸 Discounts</span>
          </div>
          <div class="absolute top-1/2 -right-10 bg-white rounded-full px-3 py-1 shadow-lg">
            <span class="text-xs font-black text-green-600">🎓 Course Access</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== FRANCHISE ===================== -->
<section id="franchise" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-12">
      <div class="section-tag">Business Opportunity</div>
      <h2 class="text-3xl md:text-4xl font-black text-gray-900">Bring EmoIntel to Your City</h2>
      <p class="text-gray-500 mt-2 max-w-xl mx-auto">Start your own education business with EmoIntel's proven model, complete training, and ongoing support.</p>
    </div>

    <!-- Why franchise -->
    <div class="grid md:grid-cols-3 gap-6 mb-14">
      <div class="text-center p-6 rounded-2xl bg-purple-50 border border-purple-100">
        <div class="text-5xl mb-4">💼</div>
        <h4 class="font-black text-gray-900 mb-2">Low Investment</h4>
        <p class="text-gray-600 text-sm">Get started with a competitive franchise fee and low operating cost compared to traditional businesses.</p>
      </div>
      <div class="text-center p-6 rounded-2xl bg-blue-50 border border-blue-100">
        <div class="text-5xl mb-4">🛠️</div>
        <h4 class="font-black text-gray-900 mb-2">Full Support</h4>
        <p class="text-gray-600 text-sm">Complete training, marketing materials, technology platform access, and dedicated support team.</p>
      </div>
      <div class="text-center p-6 rounded-2xl bg-green-50 border border-green-100">
        <div class="text-5xl mb-4">📈</div>
        <h4 class="font-black text-gray-900 mb-2">Proven Model</h4>
        <p class="text-gray-600 text-sm">Leverage EmoIntel's established brand and model that is already successfully running in Bhubaneswar.</p>
      </div>
    </div>

    <!-- Top Franchises -->
    <h3 class="text-2xl font-black text-gray-900 mb-6">Our Top Franchise Partners</h3>
    <div class="grid md:grid-cols-3 gap-6 mb-10">
      <div class="franchise-card p-6 flex items-center gap-4">
        <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">👨‍💼</div>
        <div>
          <h4 class="font-black text-gray-900">Subrat Samantaray</h4>
          <p class="text-xs text-gray-500 mb-2">Bhubaneswar, Odisha</p>
          <div class="stars text-xs">★★★★★</div>
          <p class="text-xs text-gray-400 mt-1">"Unmatched excellence in education"</p>
        </div>
      </div>
      <div class="franchise-card p-6 flex items-center gap-4">
        <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">👨‍💼</div>
        <div>
          <h4 class="font-black text-gray-900">Souvik Balabantaray</h4>
          <p class="text-xs text-gray-500 mb-2">Bhubaneswar, Odisha</p>
          <div class="stars text-xs">★★★★★</div>
          <p class="text-xs text-gray-400 mt-1">"Bringing quality education to all"</p>
        </div>
      </div>
      <div class="franchise-card p-6 flex items-center gap-4">
        <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">👨‍💼</div>
        <div>
          <h4 class="font-black text-gray-900">Rituraj Mohapatra</h4>
          <p class="text-xs text-gray-500 mb-2">Bhubaneswar, Odisha</p>
          <div class="stars text-xs">★★★★☆</div>
          <p class="text-xs text-gray-400 mt-1">"Fun and educational programs"</p>
        </div>
      </div>
    </div>

    <!-- Apply CTA -->
    <div class="bg-gradient-to-br from-purple-600 to-indigo-700 rounded-3xl p-10 text-center text-white">
      <h3 class="text-3xl font-black mb-3">Ready to be an EmoIntel Franchise Partner?</h3>
      <p class="text-purple-200 mb-8 text-lg max-w-xl mx-auto">Join our growing network of franchise partners across India. Apply now and a team member will contact you within 48 hours.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="#" class="bg-white text-purple-700 font-black px-8 py-3.5 rounded-full hover:shadow-xl transition-all">Apply for Franchise →</a>
        <a href="#" class="border-2 border-white/40 text-white font-bold px-8 py-3.5 rounded-full hover:bg-white/10 transition-all">Download Brochure</a>
      </div>
    </div>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-12">
      <div class="section-tag">Parent Reviews</div>
      <h2 class="text-3xl md:text-4xl font-black text-gray-900">What Parents Say About Us</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
      <div class="testimonial-card p-6">
        <div class="stars mb-3">★★★★★</div>
        <p class="text-gray-600 italic mb-5 leading-relaxed">"My daughter joined the chess and maths classes through EmoIntel. The tutors are excellent and the platform is so easy to use. Highly recommended for all parents!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center font-black text-orange-600">S</div>
          <div>
            <div class="font-black text-gray-900 text-sm">Sandeep Pattanaik</div>
            <div class="text-xs text-gray-400">Parent, Bhubaneswar</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card p-6">
        <div class="stars mb-3">★★★★★</div>
        <p class="text-gray-600 italic mb-5 leading-relaxed">"The school listing feature helped me compare 10 schools in our city within minutes. We found the perfect CBSE school for our son. Thank you EmoIntel!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-black text-blue-600">A</div>
          <div>
            <div class="font-black text-gray-900 text-sm">Abhinash Tripathy</div>
            <div class="text-xs text-gray-400">Parent, Nashik</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card p-6">
        <div class="stars mb-3">★★★★☆</div>
        <p class="text-gray-600 italic mb-5 leading-relaxed">"Ordered STEM kits from the EmoIntel shop and earned coins that gave me a discount on my son's robotics class enrollment. Great value for money!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center font-black text-green-600">P</div>
          <div>
            <div class="font-black text-gray-900 text-sm">Priya Dash</div>
            <div class="text-xs text-gray-400">Parent, Pune</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== EVENTS ===================== -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
      <div>
        <div class="section-tag">Events & Contests</div>
        <h2 class="text-3xl md:text-4xl font-black text-gray-900">Upcoming Events</h2>
      </div>
      <a href="#" class="text-orange-500 font-bold text-sm hover:underline mt-3 md:mt-0">View All Events →</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <div class="rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
        <div class="h-24 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-4xl">🎨</div>
        <div class="p-4">
          <div class="flex gap-2 mb-2">
            <span class="bg-blue-50 text-blue-600 text-xs font-bold px-2 py-0.5 rounded-full">Online</span>
            <span class="bg-orange-50 text-orange-500 text-xs font-bold px-2 py-0.5 rounded-full">Free Entry</span>
          </div>
          <h4 class="font-black text-gray-900 text-sm mb-1">All India Painting Competition</h4>
          <div class="text-xs text-gray-400 flex items-center gap-1">📅 1 July &nbsp; ⏰ 10am–12pm</div>
          <a href="#" class="mt-3 w-full block text-center bg-orange-500 text-white font-bold text-xs py-2 rounded-xl hover:bg-orange-600 transition-colors">Register →</a>
        </div>
      </div>

      <div class="rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
        <div class="h-24 bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center text-4xl">♟️</div>
        <div class="p-4">
          <div class="flex gap-2 mb-2">
            <span class="bg-green-50 text-green-600 text-xs font-bold px-2 py-0.5 rounded-full">Online</span>
            <span class="bg-orange-50 text-orange-500 text-xs font-bold px-2 py-0.5 rounded-full">Free Entry</span>
          </div>
          <h4 class="font-black text-gray-900 text-sm mb-1">Free Online Chess Class for Kids</h4>
          <div class="text-xs text-gray-400 flex items-center gap-1">📅 10 May &nbsp; ⏰ 5pm–9pm</div>
          <a href="#" class="mt-3 w-full block text-center bg-orange-500 text-white font-bold text-xs py-2 rounded-xl hover:bg-orange-600 transition-colors">Register →</a>
        </div>
      </div>

      <div class="rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
        <div class="h-24 bg-gradient-to-br from-green-500 to-emerald-700 flex items-center justify-center text-4xl">💃</div>
        <div class="p-4">
          <div class="flex gap-2 mb-2">
            <span class="bg-yellow-50 text-yellow-600 text-xs font-bold px-2 py-0.5 rounded-full">Virtual</span>
            <span class="bg-purple-50 text-purple-600 text-xs font-bold px-2 py-0.5 rounded-full">Prizes</span>
          </div>
          <h4 class="font-black text-gray-900 text-sm mb-1">Virtual Dance Competition for Kids</h4>
          <div class="text-xs text-gray-400 flex items-center gap-1">📅 8 May &nbsp; ⏰ 5pm–9pm</div>
          <a href="#" class="mt-3 w-full block text-center bg-orange-500 text-white font-bold text-xs py-2 rounded-xl hover:bg-orange-600 transition-colors">Register →</a>
        </div>
      </div>

      <div class="rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
        <div class="h-24 bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-4xl">🏃</div>
        <div class="p-4">
          <div class="flex gap-2 mb-2">
            <span class="badge-offline text-xs font-bold px-2 py-0.5 rounded-full">Offline</span>
            <span class="bg-blue-50 text-blue-600 text-xs font-bold px-2 py-0.5 rounded-full">All Ages</span>
          </div>
          <h4 class="font-black text-gray-900 text-sm mb-1">Sports Day — Bhubaneswar</h4>
          <div class="text-xs text-gray-400 flex items-center gap-1">📅 12 May &nbsp; ⏰ 8am–6pm</div>
          <a href="#" class="mt-3 w-full block text-center bg-orange-500 text-white font-bold text-xs py-2 rounded-xl hover:bg-orange-600 transition-colors">Register →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== BLOG TEASER ===================== -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-8">
      <div>
        <div class="section-tag">Blog</div>
        <h2 class="text-2xl md:text-3xl font-black text-gray-900">Tips for Parents & Students</h2>
      </div>
      <a href="#" class="text-orange-500 font-bold text-sm hover:underline hidden md:block">Read All →</a>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
        <div class="h-40 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-6xl">📖</div>
        <div class="p-5">
          <div class="text-xs text-gray-400 font-semibold mb-2">23 Nov 2023 · Admin</div>
          <h4 class="font-black text-gray-900 mb-2 group-hover:text-orange-500 transition-colors">10 Strategies to Increase School Admissions in India</h4>
          <p class="text-xs text-gray-500 leading-relaxed">Proven strategies to attract more admissions through digital marketing, community engagement, and quality education...</p>
          <a href="#" class="mt-3 text-orange-500 font-bold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">Read More <i class="fa fa-arrow-right text-xs"></i></a>
        </div>
      </div>
      <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
        <div class="h-40 bg-gradient-to-br from-yellow-100 to-orange-100 flex items-center justify-center text-6xl">🧠</div>
        <div class="p-5">
          <div class="text-xs text-gray-400 font-semibold mb-2">10 Nov 2022 · Admin</div>
          <h4 class="font-black text-gray-900 mb-2 group-hover:text-orange-500 transition-colors">Best Online Pre-School Classes for Kids in India</h4>
          <p class="text-xs text-gray-500 leading-relaxed">Explore how online preschool is shaping early childhood education and what to look for when choosing a class...</p>
          <a href="#" class="mt-3 text-orange-500 font-bold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">Read More <i class="fa fa-arrow-right text-xs"></i></a>
        </div>
      </div>
      <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all group">
        <div class="h-40 bg-gradient-to-br from-green-100 to-teal-100 flex items-center justify-center text-6xl">🌟</div>
        <div class="p-5">
          <div class="text-xs text-gray-400 font-semibold mb-2">16 Jan 2023 · Admin</div>
          <h4 class="font-black text-gray-900 mb-2 group-hover:text-orange-500 transition-colors">Leadership & Personal Development Skills for Kids</h4>
          <p class="text-xs text-gray-500 leading-relaxed">How to nurture leadership, confidence and creativity in children from ages 6–17 through structured activities...</p>
          <a href="#" class="mt-3 text-orange-500 font-bold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">Read More <i class="fa fa-arrow-right text-xs"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== BOTTOM CTA ===================== -->
<section class="py-20 bg-gradient-to-br from-orange-500 via-orange-600 to-pink-600">
  <div class="max-w-3xl mx-auto text-center px-4">
    <div class="text-5xl mb-4">🚀</div>
    <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Start Your Child's Learning Journey Today</h2>
    <p class="text-orange-100 text-lg mb-8">Join 5,000+ students already learning, growing and winning with EmoIntel. Enroll in a course, find a school, or explore our shop.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="#" class="bg-white text-orange-600 font-black px-8 py-4 rounded-full hover:shadow-2xl transition-all text-lg">Enroll Now — Free →</a>
      <a href="#" class="border-2 border-white/50 text-white font-bold px-8 py-4 rounded-full hover:bg-white/10 transition-all text-lg">Contact Us</a>
    </div>
  </div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer class="py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
      <!-- Brand -->
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
            <span class="text-white font-black text-sm">EI</span>
          </div>
          <span class="text-xl font-black text-white" style="font-family:'Baloo 2',cursive">
            <span style="color:#F97316">Emo</span>intel
          </span>
        </div>
        <p class="text-gray-400 text-sm leading-relaxed mb-5">India's all-in-one platform for schools, coaching, educational products and franchising. Starting in Bhubaneswar, Odisha.</p>
        <div class="flex gap-3">
          <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fab fa-facebook-f text-gray-400 hover:text-white text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fab fa-instagram text-gray-400 text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fab fa-youtube text-gray-400 text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
            <i class="fab fa-whatsapp text-gray-400 text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h5 class="text-white font-black mb-4 text-sm uppercase tracking-wider">Quick Links</h5>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Academics</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Casual Courses</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Shop</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Contests</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Events</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Blog</a></li>
        </ul>
      </div>

      <!-- For Schools / Tutors -->
      <div>
        <h5 class="text-white font-black mb-4 text-sm uppercase tracking-wider">For Partners</h5>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Register Your School</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Become a Tutor</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Apply for Franchise</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Franchise Login</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">School Portal Login</a></li>
          <li><a href="#" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">Career</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h5 class="text-white font-black mb-4 text-sm uppercase tracking-wider">Contact Us</h5>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fa fa-phone text-orange-400 mt-0.5"></i>
            <a href="tel:+917676250860" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">+91 7676250860</a>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa fa-envelope text-orange-400 mt-0.5"></i>
            <a href="mailto:support@emointel.in" class="text-gray-400 text-sm hover:text-orange-400 transition-colors">support@emointel.in</a>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa fa-map-marker text-orange-400 mt-0.5"></i>
            <span class="text-gray-400 text-sm">3269, Kotitirtha Lane, Gaurinagar, Old Town, Bhubaneswar - 751002</span>
          </li>
        </ul>
        <div class="mt-5 bg-gray-800 rounded-xl p-3 flex items-center gap-2">
          <i class="fa fa-map-marker text-orange-400"></i>
          <span class="text-gray-400 text-xs">Starting in Bhubaneswar, Odisha 🏠</span>
        </div>
      </div>
    </div>

    <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
      <div class="text-gray-500 text-sm">© 2025 EmoIntel — Jagluck Services Pvt. Ltd. All rights reserved.</div>
      <div class="flex gap-5">
        <a href="#" class="text-gray-500 text-xs hover:text-gray-300 transition-colors">Privacy Policy</a>
        <a href="#" class="text-gray-500 text-xs hover:text-gray-300 transition-colors">Terms & Conditions</a>
        <a href="#" class="text-gray-500 text-xs hover:text-gray-300 transition-colors">Refund Policy</a>
        <a href="#" class="text-gray-500 text-xs hover:text-gray-300 transition-colors">FAQ</a>
      </div>
    </div>
  </div>
</footer>

<script>
  // Course filtering
  function filterCourses(type, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => {
      b.classList.remove('active');
      b.classList.add('text-gray-600');
    });
    btn.classList.add('active');
    btn.classList.remove('text-gray-600');

    const cards = document.querySelectorAll('#course-grid .course-card');
    cards.forEach(card => {
      const cardType = card.getAttribute('data-type') || '';
      if (type === 'all' || cardType.includes(type)) {
        card.style.display = '';
        card.style.animation = 'fadeUp 0.4s ease both';
      } else {
        card.style.display = 'none';
      }
    });
  }

  // Scroll animations
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeUp 0.6s ease both';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.module-card, .course-card, .school-card, .stat-card, .testimonial-card, .franchise-card').forEach(el => {
    observer.observe(el);
  });
</script>
</body>
</html>
