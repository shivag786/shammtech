<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>EmoIntel — School & Institute Listing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Baloo+2:wght@500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --primary: #F97316;
            --primary-dark: #EA580C;
            --primary-light: #FFF7ED;
            --secondary: #0EA5E9;
            --accent: #10B981;
            --yellow: #FBBF24;
            --purple: #8B5CF6;
            --dark: #0F172A;
            --mid: #334155;
            --muted: #64748B;
            --border: #E2E8F0;
            --surface: #F8FAFC;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--surface);
            color: var(--dark);
            overflow-x: hidden;
            margin: 0;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Baloo 2', cursive;
        }

        /* ── Navbar ── */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            height: 64px;
            display: flex;
            align-items: center;
        }

        /* ── Hero banner ── */
        .hero-schools {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 60%, #1a2a40 100%);
            padding: 96px 0 64px;
            position: relative;
            overflow: hidden;
        }

        .hero-schools::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 700px 400px at 80% 50%, rgba(249, 115, 22, 0.15) 0%, transparent 70%),
                radial-gradient(ellipse 500px 300px at 10% 80%, rgba(14, 165, 233, 0.1) 0%, transparent 70%);
        }

        .hero-dot-grid {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        /* ── Search bar ── */
        .search-hero {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.2);
            padding: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            font-family: 'Nunito', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
            background: transparent;
            padding: 10px 16px;
        }

        .search-divider {
            width: 1px;
            height: 32px;
            background: var(--border);
        }

        /* ── Filter sidebar ── */
        .filter-panel {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            position: sticky;
            top: 80px;
            overflow: hidden;
        }

        .filter-section {
            border-bottom: 1px solid var(--border);
            padding: 18px 20px;
        }

        .filter-section:last-child {
            border-bottom: none;
        }

        .filter-title {
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .chip-btn {
            display: inline-flex;
            align-items: center;
            gap-4px;
            padding: 5px 14px;
            border-radius: 50px;
            border: 1.5px solid var(--border);
            font-size: 13px;
            font-weight: 700;
            color: var(--mid);
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            margin: 3px;
        }

        .chip-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .chip-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .range-slider {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            border-radius: 3px;
            background: #E2E8F0;
            outline: none;
            cursor: pointer;
        }

        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 2px 8px rgba(249, 115, 22, 0.4);
        }

        /* ── Sort bar ── */
        .sort-bar {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* ── School card ── */
        .school-card {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            position: relative;
        }

        .school-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 56px rgba(0, 0, 0, 0.12);
            border-color: #FED7AA;
        }

        .school-card .card-thumb {
            height: 160px;
            position: relative;
            overflow: hidden;
        }

        .card-thumb-inner {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 72px;
            transition: transform 0.4s ease;
        }

        .school-card:hover .card-thumb-inner {
            transform: scale(1.08);
        }

        .verified-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #10B981;
            color: white;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .new-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #F97316;
            color: white;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .featured-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #FBBF24, #F59E0B);
            color: white;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stars {
            color: #FBBF24;
        }

        .star-empty {
            color: #E2E8F0;
        }

        .tag-pill {
            background: var(--surface);
            color: var(--mid);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 2px 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .fav-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            transition: all 0.2s;
            z-index: 2;
        }

        .fav-btn:hover {
            transform: scale(1.15);
        }

        .fav-btn.active i {
            color: #EF4444;
        }

        /* ── List view ── */
        .school-card-list {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.28s;
            cursor: pointer;
            display: flex;
        }

        .school-card-list:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            border-color: #FED7AA;
        }

        .list-thumb {
            width: 180px;
            min-width: 180px;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            flex-shrink: 0;
        }

        /* ── Pagination ── */
        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: white;
            color: var(--mid);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-btn:hover,
        .page-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* ── School Detail Page ── */
        #school-detail {
            display: none;
        }

        #school-listing {
            display: block;
        }

        .detail-hero {
            background: linear-gradient(135deg, #1E293B, #0F172A);
            padding: 100px 0 40px;
            position: relative;
            overflow: hidden;
        }

        .detail-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 600px 400px at 70% 50%, rgba(249, 115, 22, 0.2) 0%, transparent 70%);
        }

        .detail-tab-btn {
            padding: 10px 20px;
            border-bottom: 3px solid transparent;
            font-weight: 700;
            font-size: 14px;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .detail-tab-btn.active {
            border-bottom-color: var(--primary);
            color: var(--primary);
        }

        .detail-section {
            display: none;
        }

        .detail-section.active {
            display: block;
        }

        .info-card {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 20px;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--surface);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .facility-card {
            background: var(--surface);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 16px;
            text-align: center;
            transition: all 0.2s;
        }

        .facility-card:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .review-card {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 20px;
        }

        .gallery-thumb {
            border-radius: 14px;
            overflow: hidden;
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .gallery-thumb:hover {
            transform: scale(1.03);
        }

        /* ── Sticky enquiry ── */
        .enquiry-sidebar {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            position: sticky;
            top: 80px;
        }

        .enquiry-header {
            background: linear-gradient(135deg, #F97316, #EA580C);
            padding: 20px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            background: white;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: var(--primary);
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .fade-up {
            animation: fadeUp 0.5s ease both;
        }

        .fade-in {
            animation: fadeIn 0.3s ease both;
        }

        /* ── Breadcrumb ── */
        .breadcrumb a {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: white;
        }

        .breadcrumb span {
            color: rgba(255, 255, 255, 0.4);
            margin: 0 8px;
        }

        .breadcrumb .current {
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            font-weight: 700;
        }

        /* ── Compare bar ── */
        .compare-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            border-radius: 50px;
            padding: 14px 28px;
            display: none;
            align-items: center;
            gap: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            z-index: 200;
            white-space: nowrap;
        }

        .compare-bar.show {
            display: flex;
        }

        /* ── Tags scrollable ── */
        .tags-scroll {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        /* ── Rating bar ── */
        .rating-bar-track {
            height: 8px;
            background: #E2E8F0;
            border-radius: 4px;
            overflow: hidden;
            flex: 1;
        }

        .rating-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(90deg, #FBBF24, #F59E0B);
        }

        /* ── CTA Buttons ── */
        .btn-orange {
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 15px;
            padding: 13px 28px;
            transition: all 0.25s;
            box-shadow: 0 4px 18px rgba(249, 115, 22, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-orange:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(249, 115, 22, 0.45);
        }

        .btn-outline {
            background: white;
            color: var(--dark);
            border: 2px solid var(--border);
            border-radius: 50px;
            cursor: pointer;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 14px;
            padding: 11px 24px;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ── Map placeholder ── */
        .map-placeholder {
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(135deg, #EFF6FF, #F0FDF4);
            height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1.5px dashed #CBD5E1;
            gap: 8px;
        }

        /* ── Mobile filter toggle ── */
        #filter-sidebar {
            display: block;
        }

        @media(max-width:1023px) {
            #filter-sidebar {
                display: none;
            }

            #filter-sidebar.mobile-open {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 150;
                overflow-y: auto;
                border-radius: 0;
                top: 64px;
            }
        }

        /* progress ring */
        .ring-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .ring-wrap svg {
            transform: rotate(-90deg);
        }

        .ring-label {
            position: absolute;
            font-weight: 900;
            font-size: 20px;
            font-family: 'Baloo 2', cursive;
        }

        /* section tag */
        .sec-tag {
            display: inline-block;
            background: linear-gradient(135deg, #FFF7ED, #FEF3C7);
            color: #EA580C;
            border: 1px solid #FED7AA;
            border-radius: 50px;
            padding: 3px 14px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }

        /* Notification toast */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--dark);
            color: white;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            display: none;
            align-items: center;
            gap: 10px;
            z-index: 999;
        }

        .toast.show {
            display: flex;
            animation: fadeUp 0.3s ease;
        }

        select.form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 36px;
        }

        .school-logo-circle {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: white;
            border: 3px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>

    <!-- ════════════════════ NAVBAR ════════════════════ -->
    <nav class="navbar">
        <div class="w-full max-w-screen-xl mx-auto px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="backToListing()" class="lg:hidden w-8 h-8 flex items-center justify-center"
                    id="back-btn" style="display:none">
                    <i class="fa fa-arrow-left text-gray-600"></i>
                </button>
                <a href="#" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center"
                        style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
                        <span class="text-white font-black text-xs">EI</span>
                    </div>
                    <span class="text-lg font-black" style="font-family:'Baloo 2',cursive">
                        <span style="color:#F97316">Emo</span><span style="color:#0F172A">intel</span>
                    </span>
                </a>
            </div>
            <div class="hidden md:flex items-center gap-1 text-sm">
                <a href="{{url('/')}}"
                    class="px-3 py-2 font-700 text-gray-500 hover:text-orange-500 transition-colors font-bold">Home</a>
                <a href="#" class="px-3 py-2 font-bold text-orange-500 border-b-2 border-orange-500">Schools</a>
                <a href="#"
                    class="px-3 py-2 font-bold text-gray-500 hover:text-orange-500 transition-colors">Courses</a>
                <a href="#"
                    class="px-3 py-2 font-bold text-gray-500 hover:text-orange-500 transition-colors">Shop</a>
                <a href="#"
                    class="px-3 py-2 font-bold text-gray-500 hover:text-orange-500 transition-colors">Franchise</a>
            </div>
            <div class="flex items-center gap-3">
                <a href="#"
                    class="hidden sm:block text-sm font-bold text-gray-600 hover:text-orange-500 transition-colors">Login</a>
                <button class="btn-orange text-sm py-2 px-5">Register School</button>
            </div>
        </div>
    </nav>

    <!-- ════════════════════ SCHOOL LISTING PAGE ════════════════════ -->
    <div id="school-listing">

        <!-- Hero -->
        <div class="hero-schools">
            <div class="hero-dot-grid"></div>
            <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6">
                <div class="breadcrumb flex items-center mb-5">
                    <a href="#">Home</a><span>/</span>
                    <span class="current">Schools & Institutes</span>
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-white mb-3">Find the <span style="color:#F97316">Best
                        Schools</span><br />in Your City</h1>
                <p class="text-slate-300 text-lg mb-8 max-w-xl">Explore 200+ verified schools & institutes across India.
                    Compare facilities, boards, fees, and reviews — all in one place.</p>

                <!-- Search bar -->
                <div class="search-hero max-w-3xl">
                    <i class="fa fa-search text-gray-400 ml-3 text-lg"></i>
                    <input class="search-input" type="text" placeholder="Search school name, city or area..."
                        oninput="filterSchools()" />
                    <div class="search-divider hidden sm:block"></div>
                    <select class="hidden sm:block form-select form-input" style="max-width:160px;"
                        onchange="filterSchools()">
                        <option value="">All Cities</option>
                        <option value="Bhubaneswar">Bhubaneswar</option>
                        <option value="Nashik">Nashik</option>
                        <option value="Pune">Pune</option>
                        <option value="Mumbai">Mumbai</option>
                        <option value="Nagpur">Nagpur</option>
                        <option value="Akola">Akola</option>
                        <option value="Bangalore">Bangalore</option>
                    </select>
                    <div class="search-divider hidden sm:block"></div>
                    <select class="hidden sm:block form-select form-input" style="max-width:140px;"
                        onchange="filterSchools()">
                        <option value="">All Boards</option>
                        <option value="CBSE">CBSE</option>
                        <option value="ICSE">ICSE</option>
                        <option value="State">State Board</option>
                        <option value="IB">IB</option>
                    </select>
                    <button class="btn-orange ml-1 text-sm py-2.5 px-6" onclick="filterSchools()">Search</button>
                </div>

                <!-- Quick stats -->
                <div class="flex flex-wrap gap-6 mt-10">
                    <div class="flex items-center gap-2 text-white">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center"><i
                                class="fa fa-school text-orange-400 text-sm"></i></div>
                        <div>
                            <div class="font-black text-lg leading-none">200+</div>
                            <div class="text-xs text-slate-400 font-semibold">Schools Listed</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-white">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center"><i
                                class="fa fa-city text-blue-400 text-sm"></i></div>
                        <div>
                            <div class="font-black text-lg leading-none">15+</div>
                            <div class="text-xs text-slate-400 font-semibold">Cities Covered</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-white">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center"><i
                                class="fa fa-check-circle text-green-400 text-sm"></i></div>
                        <div>
                            <div class="font-black text-lg leading-none">100%</div>
                            <div class="text-xs text-slate-400 font-semibold">Verified Schools</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-white">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center"><i
                                class="fa fa-star text-yellow-400 text-sm"></i></div>
                        <div>
                            <div class="font-black text-lg leading-none">4.7★</div>
                            <div class="text-xs text-slate-400 font-semibold">Avg Rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex gap-7">

                <!-- ── Sidebar Filters ── -->
                <div id="filter-sidebar" class="w-72 shrink-0">
                    <div class="filter-panel">
                        <div class="filter-section flex items-center justify-between" style="padding:14px 20px">
                            <span class="font-black text-gray-900 text-base"
                                style="font-family:'Baloo 2',cursive">Filters</span>
                            <button onclick="clearFilters()"
                                class="text-xs font-bold text-orange-500 hover:underline">Clear All</button>
                        </div>

                        <!-- Board -->
                        <div class="filter-section">
                            <div class="filter-title">Board / Curriculum</div>
                            <div>
                                <button class="chip-btn active" onclick="toggleChip(this,'board')"
                                    data-val="all">All</button>
                                <button class="chip-btn" onclick="toggleChip(this,'board')"
                                    data-val="CBSE">CBSE</button>
                                <button class="chip-btn" onclick="toggleChip(this,'board')"
                                    data-val="ICSE">ICSE</button>
                                <button class="chip-btn" onclick="toggleChip(this,'board')" data-val="State">State
                                    Board</button>
                                <button class="chip-btn" onclick="toggleChip(this,'board')"
                                    data-val="IB">IB</button>
                                <button class="chip-btn" onclick="toggleChip(this,'board')"
                                    data-val="IGCSE">IGCSE</button>
                            </div>
                        </div>

                        <!-- Medium -->
                        <div class="filter-section">
                            <div class="filter-title">Medium of Instruction</div>
                            <div>
                                <button class="chip-btn active" onclick="toggleChip(this,'medium')"
                                    data-val="all">All</button>
                                <button class="chip-btn" onclick="toggleChip(this,'medium')"
                                    data-val="English">English</button>
                                <button class="chip-btn" onclick="toggleChip(this,'medium')"
                                    data-val="Hindi">Hindi</button>
                                <button class="chip-btn" onclick="toggleChip(this,'medium')"
                                    data-val="Odia">Odia</button>
                                <button class="chip-btn" onclick="toggleChip(this,'medium')"
                                    data-val="Bilingual">Bilingual</button>
                            </div>
                        </div>

                        <!-- Class Range -->
                        <div class="filter-section">
                            <div class="filter-title">Class Range</div>
                            <div>
                                <button class="chip-btn active" onclick="toggleChip(this,'class')"
                                    data-val="all">All</button>
                                <button class="chip-btn" onclick="toggleChip(this,'class')" data-val="Pre-K">Pre-K /
                                    Nursery</button>
                                <button class="chip-btn" onclick="toggleChip(this,'class')" data-val="1-5">Class
                                    1–5</button>
                                <button class="chip-btn" onclick="toggleChip(this,'class')" data-val="1-10">Class
                                    1–10</button>
                                <button class="chip-btn" onclick="toggleChip(this,'class')" data-val="1-12">Class
                                    1–12</button>
                                <button class="chip-btn" onclick="toggleChip(this,'class')" data-val="6-12">Class
                                    6–12</button>
                            </div>
                        </div>

                        <!-- School Type -->
                        <div class="filter-section">
                            <div class="filter-title">School Type</div>
                            <div>
                                <button class="chip-btn active" onclick="toggleChip(this,'type')"
                                    data-val="all">All</button>
                                <button class="chip-btn" onclick="toggleChip(this,'type')"
                                    data-val="Co-Ed">Co-Ed</button>
                                <button class="chip-btn" onclick="toggleChip(this,'type')"
                                    data-val="Boys">Boys</button>
                                <button class="chip-btn" onclick="toggleChip(this,'type')"
                                    data-val="Girls">Girls</button>
                                <button class="chip-btn" onclick="toggleChip(this,'type')" data-val="Day">Day
                                    School</button>
                                <button class="chip-btn" onclick="toggleChip(this,'type')"
                                    data-val="Boarding">Boarding</button>
                            </div>
                        </div>

                        <!-- Facilities -->
                        <div class="filter-section">
                            <div class="filter-title">Key Facilities</div>
                            <div class="space-y-2 mt-1">
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Transport Available</span></label>
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Hostel / Boarding</span></label>
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Smart Classrooms</span></label>
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Sports Ground</span></label>
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Lab Facility</span></label>
                                <label class="flex items-center gap-3 cursor-pointer"><input type="checkbox"
                                        class="w-4 h-4 rounded accent-orange-500" onchange="filterSchools()"> <span
                                        class="text-sm font-700 text-gray-700">Library</span></label>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="filter-section">
                            <div class="filter-title">Minimum Rating</div>
                            <div class="flex gap-2 mt-1">
                                <button class="chip-btn active" onclick="toggleChip(this,'rating')"
                                    data-val="all">All</button>
                                <button class="chip-btn" onclick="toggleChip(this,'rating')"
                                    data-val="3">3★+</button>
                                <button class="chip-btn" onclick="toggleChip(this,'rating')"
                                    data-val="4">4★+</button>
                                <button class="chip-btn" onclick="toggleChip(this,'rating')"
                                    data-val="4.5">4.5★+</button>
                            </div>
                        </div>

                        <!-- Fee Range -->
                        <div class="filter-section">
                            <div class="filter-title">Annual Fee Range</div>
                            <div class="flex justify-between text-xs font-bold text-gray-500 mb-2 mt-1">
                                <span>₹10,000</span>
                                <span id="fee-val" class="text-orange-500">₹1,00,000</span>
                            </div>
                            <input type="range" class="range-slider" min="10000" max="200000" step="5000"
                                value="100000"
                                oninput="document.getElementById('fee-val').innerText='₹'+parseInt(this.value).toLocaleString('en-IN')" />
                        </div>

                        <!-- Register CTA -->
                        <div class="filter-section" style="background:linear-gradient(135deg,#FFF7ED,#FEF3C7)">
                            <div class="text-center">
                                <div class="text-2xl mb-2">🏫</div>
                                <div class="font-black text-gray-900 text-sm mb-1">Register Your School</div>
                                <div class="text-xs text-gray-500 mb-3">Get listed and reach thousands of parents</div>
                                <button class="btn-orange w-full text-sm py-2.5" style="border-radius:12px">Register
                                    Now →</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Main Results ── -->
                <div class="flex-1 min-w-0">

                    <!-- Sort Bar -->
                    <div class="sort-bar mb-6 fade-up">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-gray-500"><span id="results-count"
                                    class="text-gray-900 font-black text-base">12</span> schools found</span>
                            <!-- Mobile filter btn -->
                            <button onclick="document.getElementById('filter-sidebar').classList.toggle('mobile-open')"
                                class="lg:hidden btn-outline text-xs py-2 px-4">
                                <i class="fa fa-sliders-h"></i> Filters
                            </button>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- View toggle -->
                            <div class="flex items-center gap-1 bg-gray-100 rounded-xl p-1">
                                <button id="grid-btn" onclick="setView('grid')"
                                    class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-orange-500 transition-all">
                                    <i class="fa fa-th-large text-sm"></i>
                                </button>
                                <button id="list-btn" onclick="setView('list')"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 transition-all">
                                    <i class="fa fa-list text-sm"></i>
                                </button>
                            </div>
                            <select class="form-select form-input text-sm py-2" style="max-width:180px;"
                                onchange="sortSchools(this.value)">
                                <option value="rating">Sort: Top Rated</option>
                                <option value="newest">Sort: Newest First</option>
                                <option value="fee-asc">Sort: Fee Low→High</option>
                                <option value="fee-desc">Sort: Fee High→Low</option>
                                <option value="name">Sort: A–Z</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grid View -->
                    <div id="grid-view" class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">

                        @foreach ($schools as $school)
                            <div class="school-card fade-up" style="animation-delay:{{ $loop->iteration * 0.05 }}s"
                                onclick="openSchool('{{ $school->slug ?? '#' }}')"
                                data-board="{{ $school->board ?? '--' }}" data-city="{{ $school->city ?? '--' }}"
                                data-rating="5">

                                <div class="card-thumb"
                                    style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE); display: flex; align-items: center; justify-content: center;">
                                    <!-- Sirf yahan 'flex' aur 'p-2' add kiya hai image ko center aur fit karne ke liye -->
                                    <div class="card-thumb-inner"
                                        style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; padding: 15px;">
                                        @if (!empty($school->logo))
                                            <img src="{{ asset('storage/' . $school->logo) }}"
                                                style="max-width: 100%; max-height: 100%; object-fit: contain;"
                                                alt="logo"
                                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&background=2563eb&color=fff&size=128';">
                                        @else
                                            <span style="font-size: 40px;">🏫</span>
                                        @endif
                                    </div>

                                    @if ($school->is_featured)
                                        <div class="featured-badge">⭐ Featured</div>
                                    @endif

                                    <div class="verified-badge">
                                        <i
                                            class="fa {{ $school->status == 'active' ? 'fa-check-circle' : 'fa-clock' }} text-xs"></i>
                                        {{ $school->status == 'active' ? 'Verified' : ucfirst($school->status ?? 'Pending') }}
                                    </div>
                                </div>

                                <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                    style="top:auto;bottom:150px;right:12px;">
                                    <i class="far fa-heart text-gray-400"></i>
                                </button>

                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h3 class="font-black text-gray-900 text-base leading-tight">
                                            {{ $school->name ?? 'Untitled School' }}
                                        </h3>
                                        <span
                                            class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">
                                            {{ $school->city ?? '--' }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1 text-sm mb-3">
                                        <span class="stars text-yellow-400">★★★★★</span>
                                        <span class="text-gray-400 text-xs font-bold">(142)</span>
                                        @if ($school->status == 'active')
                                            <span class="ml-auto text-xs text-green-600 font-bold">✓ Admissions
                                                Open</span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap gap-1 mb-4">
                                        <span class="tag-pill">{{ $school->board ?? '--' }}</span>
                                        <span class="tag-pill">Est. {{ $school->established_year ?? '--' }}</span>
                                        <span class="tag-pill">English</span>
                                        <span class="tag-pill">{{ $school->type ?? '--' }}</span>
                                    </div>

                                    <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                        <span>🏊 Pool</span><span>⚽ Sports</span><span>🔬 Labs</span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                            <div class="font-black text-gray-900 text-sm">₹45,000 – ₹80,000</div>
                                        </div>

                                        <a href="{{ url('school/' . ($school->slug ?? '#')) }}"
                                            class="btn-orange text-xs py-2 px-4 no-underline inline-block text-center"
                                            style="border-radius:12px" onclick="event.stopPropagation();">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        {{-- <div class="school-card fade-up" style="animation-delay:0.05s" onclick="openSchool('ryan')"
                            data-board="CBSE" data-city="Nashik" data-rating="5">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE)">
                                <div class="card-thumb-inner">🏫</div>
                                <div class="featured-badge">⭐ Featured</div>
                                <div class="verified-badge"><i class="fa fa-check-circle text-xs"></i> Verified</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">Ryan International
                                        School</h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Nashik</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★★</span>
                                    <span class="text-gray-400 text-xs font-bold">(142)</span>
                                    <span class="ml-auto text-xs text-green-600 font-bold">✓ Admissions Open</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">CBSE</span>
                                    <span class="tag-pill">Class 1–12</span>
                                    <span class="tag-pill">English</span>
                                    <span class="tag-pill">Co-Ed</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>🏊 Pool</span><span>⚽ Sports</span><span>🔬 Labs</span><span>📚 Library</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹45,000 – ₹80,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px"
                                        onclick="event.stopPropagation(); openSchool('ryan')">View Details</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="school-card fade-up" style="animation-delay:0.1s" onclick="openSchool('aditya')"
                            data-board="ICSE" data-city="Pune" data-rating="4">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#DCFCE7,#BBF7D0)">
                                <div class="card-thumb-inner">🎓</div>
                                <div class="verified-badge"><i class="fa fa-check-circle text-xs"></i> Verified</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">Aditya English Medium
                                        School</h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Pune</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★</span><span class="star-empty">★</span>
                                    <span class="text-gray-400 text-xs font-bold">(89)</span>
                                    <span class="ml-auto text-xs text-yellow-600 font-bold">⏳ Limited Seats</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">ICSE</span>
                                    <span class="tag-pill">Class 1–10</span>
                                    <span class="tag-pill">English</span>
                                    <span class="tag-pill">Co-Ed</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>⚽ Sports</span><span>🔬 Labs</span><span>📚 Library</span><span>🚌
                                        Transport</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹35,000 – ₹60,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px">View
                                        Details</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="school-card fade-up" style="animation-delay:0.15s"
                            onclick="openSchool('nirmala')" data-board="State" data-city="Akola" data-rating="5">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#F3E8FF,#E9D5FF)">
                                <div class="card-thumb-inner">🏛️</div>
                                <div class="new-badge">New ✦</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">Nirmala Convent School
                                    </h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Akola</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★★</span>
                                    <span class="text-gray-400 text-xs font-bold">(55)</span>
                                    <span class="ml-auto text-xs text-green-600 font-bold">✓ Admissions Open</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">State</span>
                                    <span class="tag-pill">Class 1–12</span>
                                    <span class="tag-pill">Hindi+Eng</span>
                                    <span class="tag-pill">Girls</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>📚 Library</span><span>🎨 Arts</span><span>🚌 Transport</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹18,000 – ₹32,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px">View
                                        Details</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="school-card fade-up" style="animation-delay:0.2s" onclick="openSchool('dav')"
                            data-board="CBSE" data-city="Bhubaneswar" data-rating="4.5">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#FEF3C7,#FDE68A)">
                                <div class="card-thumb-inner">🌟</div>
                                <div class="featured-badge">⭐ Featured</div>
                                <div class="verified-badge"><i class="fa fa-check-circle text-xs"></i> Verified</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">DAV Public School</h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Bhubaneswar</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★</span><span class="stars" style="opacity:0.5">★</span>
                                    <span class="text-gray-400 text-xs font-bold">(210)</span>
                                    <span class="ml-auto text-xs text-green-600 font-bold">✓ Admissions Open</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">CBSE</span>
                                    <span class="tag-pill">Class 1–12</span>
                                    <span class="tag-pill">English</span>
                                    <span class="tag-pill">Co-Ed</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>🏊 Pool</span><span>⚽ Sports</span><span>🔬 Labs</span><span>🏠 Hostel</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹40,000 – ₹70,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px">View
                                        Details</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="school-card fade-up" style="animation-delay:0.25s" data-board="CBSE"
                            data-city="Nagpur" data-rating="4">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#FFE4E6,#FECDD3)">
                                <div class="card-thumb-inner">🎒</div>
                                <div class="verified-badge"><i class="fa fa-check-circle text-xs"></i> Verified</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">Ramesh Chandak English
                                        School</h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Nagpur</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★</span><span class="star-empty">★</span>
                                    <span class="text-gray-400 text-xs font-bold">(78)</span>
                                    <span class="ml-auto text-xs text-red-500 font-bold">⚠ Closing Soon</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">CBSE</span>
                                    <span class="tag-pill">Class 1–10</span>
                                    <span class="tag-pill">English</span>
                                    <span class="tag-pill">Co-Ed</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>⚽ Sports</span><span>🔬 Labs</span><span>📚 Library</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹25,000 – ₹45,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px">View
                                        Details</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="school-card fade-up" style="animation-delay:0.3s" data-board="CBSE"
                            data-city="Mumbai" data-rating="4.5">
                            <div class="card-thumb" style="background:linear-gradient(135deg,#ECFDF5,#D1FAE5)">
                                <div class="card-thumb-inner">🌿</div>
                                <div class="featured-badge">⭐ Featured</div>
                                <div class="verified-badge"><i class="fa fa-check-circle text-xs"></i> Verified</div>
                            </div>
                            <button class="fav-btn" onclick="event.stopPropagation(); toggleFav(this)"
                                style="top:auto;bottom:150px;right:12px;"><i
                                    class="far fa-heart text-gray-400"></i></button>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base leading-tight">Parle Tilak Vidyalaya
                                        School</h3>
                                    <span
                                        class="text-xs bg-orange-50 text-orange-500 font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Mumbai</span>
                                </div>
                                <div class="flex items-center gap-1 text-sm mb-3">
                                    <span class="stars">★★★★</span><span class="stars" style="opacity:0.5">★</span>
                                    <span class="text-gray-400 text-xs font-bold">(187)</span>
                                    <span class="ml-auto text-xs text-green-600 font-bold">✓ Admissions Open</span>
                                </div>
                                <div class="flex flex-wrap gap-1 mb-4">
                                    <span class="tag-pill">CBSE</span>
                                    <span class="tag-pill">Class 1–12</span>
                                    <span class="tag-pill">English</span>
                                    <span class="tag-pill">Co-Ed</span>
                                </div>
                                <div class="flex gap-2 text-xs text-gray-500 font-semibold mb-4">
                                    <span>🏊 Pool</span><span>🎨 Arts</span><span>🔬 Labs</span><span>🚌
                                        Transport</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Annual Fee</div>
                                        <div class="font-black text-gray-900 text-sm">₹55,000 – ₹95,000</div>
                                    </div>
                                    <button class="btn-orange text-xs py-2 px-4" style="border-radius:12px">View
                                        Details</button>
                                </div>
                            </div>
                        </div> --}}

                    </div>

                    <!-- List View (hidden by default) -->
                    <div id="list-view" class="space-y-4" style="display:none">
                        <div class="school-card-list" onclick="openSchool('ryan')">
                            <div class="list-thumb" style="background:linear-gradient(135deg,#DBEAFE,#BFDBFE)">🏫
                            </div>
                            <div class="flex-1 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h3 class="font-black text-gray-900 text-lg">Ryan International School</h3>
                                        <div class="flex items-center gap-2 flex-shrink-0">
                                            <span class="verified-badge" style="position:static">✓ Verified</span>
                                            <span class="tag-pill">Nashik</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm mb-2">
                                        <span class="stars">★★★★★</span>
                                        <span class="text-gray-400 text-xs font-bold">(142 reviews)</span>
                                        <span class="text-green-600 text-xs font-bold ml-2">✓ Admissions Open</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1 mb-3">
                                        <span class="tag-pill">CBSE</span><span class="tag-pill">Class 1–12</span>
                                        <span class="tag-pill">English</span><span class="tag-pill">Co-Ed</span>
                                        <span class="tag-pill">Pool</span><span class="tag-pill">Sports</span><span
                                            class="tag-pill">Labs</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div><span class="text-xs text-gray-400 font-semibold">Annual Fee: </span><span
                                            class="font-black text-gray-900">₹45,000 – ₹80,000</span></div>
                                    <button class="btn-orange text-sm py-2 px-5" style="border-radius:12px">View
                                        Details →</button>
                                </div>
                            </div>
                        </div>
                        <div class="school-card-list">
                            <div class="list-thumb" style="background:linear-gradient(135deg,#DCFCE7,#BBF7D0)">🎓
                            </div>
                            <div class="flex-1 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h3 class="font-black text-gray-900 text-lg">Aditya English Medium School</h3>
                                        <div class="flex items-center gap-2 flex-shrink-0"><span
                                                class="verified-badge" style="position:static">✓ Verified</span><span
                                                class="tag-pill">Pune</span></div>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm mb-2">
                                        <span class="stars">★★★★</span><span class="star-empty">★</span>
                                        <span class="text-gray-400 text-xs font-bold">(89 reviews)</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1 mb-3"><span class="tag-pill">ICSE</span><span
                                            class="tag-pill">Class 1–10</span><span
                                            class="tag-pill">English</span><span class="tag-pill">Co-Ed</span></div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div><span class="text-xs text-gray-400 font-semibold">Annual Fee: </span><span
                                            class="font-black text-gray-900">₹35,000 – ₹60,000</span></div>
                                    <button class="btn-orange text-sm py-2 px-5" style="border-radius:12px">View
                                        Details →</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="flex items-center justify-center gap-2 mt-10 hidden">
                        <button class="page-btn"><i class="fa fa-chevron-left text-xs"></i></button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <span class="text-gray-400 font-bold">...</span>
                        <button class="page-btn">12</button>
                        <button class="page-btn"><i class="fa fa-chevron-right text-xs"></i></button>
                    </div>

                    <!-- Register CTA Banner -->
                    <div class="mt-12 rounded-3xl overflow-hidden relative"
                        style="background:linear-gradient(135deg,#0F172A,#1E293B)">
                        <div class="absolute inset-0"
                            style="background:radial-gradient(ellipse 500px 300px at 80% 50%, rgba(249,115,22,0.2), transparent)">
                        </div>
                        <div class="relative p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6">
                            <div>
                                <div class="text-3xl mb-3">🏫</div>
                                <h3 class="text-2xl font-black text-white mb-2">Is your school not listed?</h3>
                                <p class="text-slate-400">Register your school on EmoIntel for free. Reach thousands of
                                    parents actively searching in your city.</p>
                            </div>
                            <div class="flex flex-col gap-3 items-center flex-shrink-0">
                                <button class="btn-orange whitespace-nowrap">Register Your School Free →</button>
                                <span class="text-slate-400 text-xs">No setup fee · Approved in 48 hours</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ════════════════════ SCHOOL DETAIL PAGE ════════════════════ -->
    <div id="school-detail">

        <!-- Detail Hero -->
        <div class="detail-hero">
            <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6">
                <div class="breadcrumb flex items-center mb-6">
                    <a href="#">Home</a><span>/</span>
                    <a href="#" onclick="backToListing(); return false;">Schools</a><span>/</span>
                    <span class="current">Ryan International School</span>
                </div>

                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <!-- Logo -->
                    <div class="school-logo-circle flex-shrink-0">🏫</div>

                    <!-- Info -->
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <span class="verified-badge" style="position:static;font-size:12px"><i
                                    class="fa fa-check-circle"></i> EmoIntel Verified</span>
                            <span class="bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full">⭐ Featured
                                School</span>
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">✓ Admissions
                                Open 2025–26</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black text-white mb-2">Ryan International School</h1>
                        <div class="flex flex-wrap items-center gap-4 text-slate-300 text-sm mb-4">
                            <span><i class="fa fa-map-marker-alt mr-1 text-orange-400"></i> Nashik, Maharashtra</span>
                            <span><i class="fa fa-phone mr-1 text-blue-400"></i> +91 98765 43210</span>
                            <span><i class="fa fa-globe mr-1 text-green-400"></i> www.ryanschools.com</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">CBSE</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Class
                                1–12</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">English
                                Medium</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Co-Education</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Day
                                School</span>
                        </div>
                    </div>

                    <!-- Rating snapshot -->
                    <div class="bg-white/10 backdrop-blur rounded-2xl p-5 flex-shrink-0 text-center"
                        style="min-width:160px">
                        <div class="text-5xl font-black text-white mb-1">4.9</div>
                        <div class="stars text-xl mb-1">★★★★★</div>
                        <div class="text-slate-300 text-xs font-semibold">Based on 142 reviews</div>
                        <div class="mt-3 flex justify-center gap-1">
                            <button
                                class="text-xs bg-white/20 hover:bg-white/30 text-white font-bold px-3 py-1.5 rounded-full transition-colors"
                                onclick="event.preventDefault()"><i class="far fa-heart mr-1"></i>Save</button>
                            <button
                                class="text-xs bg-white/20 hover:bg-white/30 text-white font-bold px-3 py-1.5 rounded-full transition-colors"><i
                                    class="fa fa-share-alt mr-1"></i>Share</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="bg-white border-b border-gray-100 sticky top-16 z-40">
            <div class="max-w-screen-xl mx-auto px-4 sm:px-6">
                <div class="flex overflow-x-auto gap-1" style="scrollbar-width:none">
                    <button class="detail-tab-btn active" onclick="showTab('overview',this)">Overview</button>
                    <button class="detail-tab-btn" onclick="showTab('facilities',this)">Facilities</button>
                    <button class="detail-tab-btn" onclick="showTab('academics',this)">Academics</button>
                    <button class="detail-tab-btn" onclick="showTab('gallery',this)">Gallery</button>
                    <button class="detail-tab-btn" onclick="showTab('admissions',this)">Admissions</button>
                    <button class="detail-tab-btn" onclick="showTab('reviews',this)">Reviews (142)</button>
                    <button class="detail-tab-btn" onclick="showTab('location',this)">Location</button>
                </div>
            </div>
        </div>

        <!-- Detail Content -->
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex gap-8 items-start">

                <!-- Main column -->
                <div class="flex-1 min-w-0 space-y-8">

                    <!-- ── OVERVIEW ── -->
                    <div id="tab-overview" class="detail-section active space-y-6">
                        <!-- About -->
                        <div class="info-card">
                            <div class="sec-tag">About</div>
                            <h2 class="text-2xl font-black text-gray-900 mb-3">About Ryan International School</h2>
                            <p class="text-gray-600 leading-relaxed mb-4">Ryan International School, Nashik is one of
                                India's premier educational institutions, committed to making the world a better place
                                through innovative, student-centered education. Established under the Ryan International
                                Group of Institutions, the school offers a holistic learning environment that blends
                                academic rigor with co-curricular excellence.</p>
                            <p class="text-gray-600 leading-relaxed">The school follows the CBSE curriculum and is
                                affiliated with the Central Board of Secondary Education, New Delhi. With
                                state-of-the-art infrastructure, a dedicated faculty, and a focus on emotional
                                intelligence alongside academics, Ryan Nashik prepares students to become confident
                                leaders of tomorrow.</p>
                            <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-orange-500">1985</div>
                                    <div class="text-xs text-gray-500 font-semibold">Est. Year</div>
                                </div>
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-blue-500">4500+</div>
                                    <div class="text-xs text-gray-500 font-semibold">Students</div>
                                </div>
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-green-500">280+</div>
                                    <div class="text-xs text-gray-500 font-semibold">Faculty</div>
                                </div>
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-purple-500">12</div>
                                    <div class="text-xs text-gray-500 font-semibold">Acres Campus</div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Info -->
                        <div class="info-card">
                            <div class="sec-tag">School Information</div>
                            <h2 class="text-xl font-black text-gray-900 mb-2">Key Details</h2>
                            <div>
                                <div class="info-row">
                                    <div class="info-icon">🏫</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">School Type</div>
                                        <div class="font-black text-gray-900">CBSE Affiliated, Co-Education, Day School
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📚</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Classes Offered</div>
                                        <div class="font-black text-gray-900">Nursery / Pre-K to Class XII (Science,
                                            Commerce, Arts)</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">🌐</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Medium of Instruction</div>
                                        <div class="font-black text-gray-900">English Medium</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">👨‍👩‍👧</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Student–Teacher Ratio</div>
                                        <div class="font-black text-gray-900">1 : 25 (approx.)</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">🏛️</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Board Affiliation</div>
                                        <div class="font-black text-gray-900">CBSE — Affiliation No. 1122033</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">⏰</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">School Timing</div>
                                        <div class="font-black text-gray-900">7:30 AM – 2:00 PM (Monday to Saturday)
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">💰</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Annual Fee Range</div>
                                        <div class="font-black text-gray-900">₹45,000 – ₹80,000 (depending on class)
                                        </div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📞</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Contact</div>
                                        <div class="font-black text-gray-900">+91 98765 43210 &nbsp;|&nbsp;
                                            admin@ryanschoolnashik.edu.in</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📍</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Address</div>
                                        <div class="font-black text-gray-900">Ryan International Campus, Nashik–Pune
                                            Highway, Nashik, Maharashtra – 422101</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── FACILITIES ── -->
                    <div id="tab-facilities" class="detail-section space-y-6">
                        <div class="info-card">
                            <div class="sec-tag">Campus & Facilities</div>
                            <h2 class="text-2xl font-black text-gray-900 mb-5">World-Class Infrastructure</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🏊</div>
                                    <div class="font-black text-sm text-gray-900">Swimming Pool</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Olympic size</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">⚽</div>
                                    <div class="font-black text-sm text-gray-900">Sports Ground</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Football, Cricket, Athletics</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🔬</div>
                                    <div class="font-black text-sm text-gray-900">Science Labs</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Physics, Chem, Bio</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">💻</div>
                                    <div class="font-black text-sm text-gray-900">Computer Lab</div>
                                    <div class="text-xs text-gray-500 mt-0.5">200+ workstations</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">📚</div>
                                    <div class="font-black text-sm text-gray-900">Library</div>
                                    <div class="text-xs text-gray-500 mt-0.5">10,000+ books</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🎨</div>
                                    <div class="font-black text-sm text-gray-900">Art Studio</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Painting & Craft</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🎵</div>
                                    <div class="font-black text-sm text-gray-900">Music Room</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Classical & Western</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🍽️</div>
                                    <div class="font-black text-sm text-gray-900">Cafeteria</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Hygienic & nutritious</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🚌</div>
                                    <div class="font-black text-sm text-gray-900">Transport</div>
                                    <div class="text-xs text-gray-500 mt-0.5">GPS-tracked buses</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🖥️</div>
                                    <div class="font-black text-sm text-gray-900">Smart Classes</div>
                                    <div class="text-xs text-gray-500 mt-0.5">All classrooms</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🏋️</div>
                                    <div class="font-black text-sm text-gray-900">Gymnasium</div>
                                    <div class="text-xs text-gray-500 mt-0.5">Fully equipped</div>
                                </div>
                                <div class="facility-card">
                                    <div class="text-3xl mb-2">🛡️</div>
                                    <div class="font-black text-sm text-gray-900">CCTV Security</div>
                                    <div class="text-xs text-gray-500 mt-0.5">24×7 surveillance</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── ACADEMICS ── -->
                    <div id="tab-academics" class="detail-section space-y-6">
                        <div class="info-card">
                            <div class="sec-tag">Academic Programs</div>
                            <h2 class="text-2xl font-black text-gray-900 mb-5">Curriculum & Programs</h2>
                            <div class="space-y-4">
                                <div class="rounded-xl p-4"
                                    style="background:var(--surface);border:1.5px solid var(--border)">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="bg-orange-100 text-orange-600 font-black text-xs px-3 py-1 rounded-full">Pre-Primary</span>
                                        <span class="font-bold text-gray-500 text-sm">Nursery – KG</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Play-based learning, early literacy, numeracy, and
                                        social skills development in a nurturing environment.</p>
                                </div>
                                <div class="rounded-xl p-4"
                                    style="background:var(--surface);border:1.5px solid var(--border)">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="bg-blue-100 text-blue-600 font-black text-xs px-3 py-1 rounded-full">Primary</span>
                                        <span class="font-bold text-gray-500 text-sm">Class I – V</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Core subjects including English, Maths, EVS,
                                        Hindi, Computer Science, Art & Craft, and Physical Education.</p>
                                </div>
                                <div class="rounded-xl p-4"
                                    style="background:var(--surface);border:1.5px solid var(--border)">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="bg-green-100 text-green-600 font-black text-xs px-3 py-1 rounded-full">Middle
                                            School</span>
                                        <span class="font-bold text-gray-500 text-sm">Class VI – VIII</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Science, Social Studies, Mathematics, English,
                                        Hindi, Sanskrit, IT & Value Education following CBSE guidelines.</p>
                                </div>
                                <div class="rounded-xl p-4"
                                    style="background:var(--surface);border:1.5px solid var(--border)">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="bg-purple-100 text-purple-600 font-black text-xs px-3 py-1 rounded-full">Secondary</span>
                                        <span class="font-bold text-gray-500 text-sm">Class IX – X</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Board-prep focused curriculum with Maths, Science,
                                        English, Social Science, Hindi/Sanskrit. Internal assessments + Term exams.</p>
                                </div>
                                <div class="rounded-xl p-4"
                                    style="background:var(--surface);border:1.5px solid var(--border)">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="bg-red-100 text-red-600 font-black text-xs px-3 py-1 rounded-full">Senior
                                            Secondary</span>
                                        <span class="font-bold text-gray-500 text-sm">Class XI – XII</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Streams available: <strong>Science</strong>
                                        (PCM/PCB), <strong>Commerce</strong>, <strong>Humanities</strong>. Strong focus
                                        on board + competitive exam preparation (JEE, NEET, CA).</p>
                                </div>
                            </div>
                        </div>
                        <!-- Board results -->
                        <div class="info-card">
                            <h3 class="text-xl font-black text-gray-900 mb-4">Board Exam Results 2024</h3>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <div class="flex items-center justify-between mb-2"><span
                                            class="text-sm font-bold text-gray-700">Class X Pass %</span><span
                                            class="font-black text-green-600">98.4%</span></div>
                                    <div class="rating-bar-track">
                                        <div class="rating-bar-fill"
                                            style="width:98.4%;background:linear-gradient(90deg,#10B981,#34D399)">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between mt-3 mb-2"><span
                                            class="text-sm font-bold text-gray-700">90%+ scorers</span><span
                                            class="font-black text-blue-600">67%</span></div>
                                    <div class="rating-bar-track">
                                        <div class="rating-bar-fill"
                                            style="width:67%;background:linear-gradient(90deg,#0EA5E9,#38BDF8)"></div>
                                    </div>
                                    <div class="flex items-center justify-between mt-3 mb-2"><span
                                            class="text-sm font-bold text-gray-700">Class XII Pass %</span><span
                                            class="font-black text-orange-600">96.8%</span></div>
                                    <div class="rating-bar-track">
                                        <div class="rating-bar-fill" style="width:96.8%"></div>
                                    </div>
                                </div>
                                <div class="rounded-xl p-4 text-center"
                                    style="background:linear-gradient(135deg,#FFF7ED,#FEF3C7);border:1px solid #FED7AA">
                                    <div class="text-4xl font-black text-orange-500 mb-1">42</div>
                                    <div class="text-sm font-bold text-gray-700">Students scored 95%+</div>
                                    <div class="text-xs text-gray-500 mt-1">in CBSE Class XII 2024</div>
                                    <div class="mt-3 text-3xl font-black text-gray-900">3</div>
                                    <div class="text-sm font-bold text-gray-700">District Toppers</div>
                                    <div class="text-xs text-gray-500 mt-1">from this school in 2024</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── GALLERY ── -->
                    <div id="tab-gallery" class="detail-section">
                        <div class="info-card">
                            <div class="sec-tag">Photo Gallery</div>
                            <h2 class="text-xl font-black text-gray-900 mb-5">Campus & Events</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#DBEAFE,#93C5FD)">
                                    <span>🏫</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#DCFCE7,#86EFAC)">
                                    <span>⚽</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#FEF3C7,#FCD34D)">
                                    <span>🔬</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#F3E8FF,#C4B5FD)">
                                    <span>🎵</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#FFE4E6,#FCA5A5)">
                                    <span>🎨</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#ECFDF5,#6EE7B7)">
                                    <span>🏊</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#FFF7ED,#FED7AA)">
                                    <span>🎭</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#EFF6FF,#BFDBFE)">
                                    <span>💻</span></div>
                                <div class="gallery-thumb" style="background:linear-gradient(135deg,#F0FDF4,#A7F3D0)">
                                    <span>🏆</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- ── ADMISSIONS ── -->
                    <div id="tab-admissions" class="detail-section space-y-6">
                        <div class="info-card">
                            <div class="sec-tag">Admissions 2025–26</div>
                            <h2 class="text-2xl font-black text-gray-900 mb-2">Admission Process</h2>
                            <div class="flex items-center gap-2 mb-5"><span
                                    class="w-2 h-2 rounded-full bg-green-400 animate-pulse inline-block"></span><span
                                    class="text-green-600 font-bold text-sm">Admissions currently open for 2025–26
                                    academic year</span></div>
                            <div class="space-y-4">
                                <div class="flex gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-orange-500 text-white font-black flex items-center justify-center text-sm flex-shrink-0">
                                        1</div>
                                    <div>
                                        <h4 class="font-black text-gray-900 mb-1">Submit Enquiry / Application</h4>
                                        <p class="text-sm text-gray-600">Fill the online enquiry form or visit the
                                            school office. Required documents: Birth certificate, previous class report
                                            card, Aadhar card of student and parents.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-500 text-white font-black flex items-center justify-center text-sm flex-shrink-0">
                                        2</div>
                                    <div>
                                        <h4 class="font-black text-gray-900 mb-1">Entrance Test / Interaction</h4>
                                        <p class="text-sm text-gray-600">Students applying for Class I and above may be
                                            called for an interaction/assessment. Results are communicated within 5–7
                                            working days.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-green-500 text-white font-black flex items-center justify-center text-sm flex-shrink-0">
                                        3</div>
                                    <div>
                                        <h4 class="font-black text-gray-900 mb-1">Seat Confirmation & Fee Payment</h4>
                                        <p class="text-sm text-gray-600">Upon selection, pay the registration fee
                                            (₹2,000) to confirm the seat. Admission fee and first term fee to be paid
                                            within 7 days.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-purple-500 text-white font-black flex items-center justify-center text-sm flex-shrink-0">
                                        4</div>
                                    <div>
                                        <h4 class="font-black text-gray-900 mb-1">Document Submission & Enrollment</h4>
                                        <p class="text-sm text-gray-600">Submit all original documents for
                                            verification. Receive student ID, timetable, and access to the school's
                                            parent portal.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Fee Structure -->
                        <div class="info-card">
                            <h3 class="text-xl font-black text-gray-900 mb-4">Fee Structure 2025–26</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr style="background:var(--surface)">
                                            <th class="text-left p-3 font-black text-gray-700 rounded-tl-xl">Class</th>
                                            <th class="text-left p-3 font-black text-gray-700">Admission Fee</th>
                                            <th class="text-left p-3 font-black text-gray-700">Tuition (Annual)</th>
                                            <th class="text-left p-3 font-black text-gray-700 rounded-tr-xl">Total
                                                Approx.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-gray-50">
                                            <td class="p-3 font-bold text-gray-600">Nursery – KG</td>
                                            <td class="p-3 font-bold">₹5,000</td>
                                            <td class="p-3 font-bold">₹40,000</td>
                                            <td class="p-3 font-black text-orange-500">₹45,000</td>
                                        </tr>
                                        <tr class="border-b border-gray-50">
                                            <td class="p-3 font-bold text-gray-600">Class I – V</td>
                                            <td class="p-3 font-bold">₹5,000</td>
                                            <td class="p-3 font-bold">₹45,000</td>
                                            <td class="p-3 font-black text-orange-500">₹50,000</td>
                                        </tr>
                                        <tr class="border-b border-gray-50">
                                            <td class="p-3 font-bold text-gray-600">Class VI – VIII</td>
                                            <td class="p-3 font-bold">₹5,000</td>
                                            <td class="p-3 font-bold">₹52,000</td>
                                            <td class="p-3 font-black text-orange-500">₹57,000</td>
                                        </tr>
                                        <tr class="border-b border-gray-50">
                                            <td class="p-3 font-bold text-gray-600">Class IX – X</td>
                                            <td class="p-3 font-bold">₹5,000</td>
                                            <td class="p-3 font-bold">₹60,000</td>
                                            <td class="p-3 font-black text-orange-500">₹65,000</td>
                                        </tr>
                                        <tr>
                                            <td class="p-3 font-bold text-gray-600">Class XI – XII</td>
                                            <td class="p-3 font-bold">₹5,000</td>
                                            <td class="p-3 font-bold">₹75,000</td>
                                            <td class="p-3 font-black text-orange-500">₹80,000</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-xs text-gray-400 font-semibold mt-3">* Transport charges ₹8,000–₹15,000/year
                                extra depending on route. Fees subject to annual revision.</p>
                        </div>
                    </div>

                    <!-- ── REVIEWS ── -->
                    <div id="tab-reviews" class="detail-section space-y-6">
                        <!-- Rating Summary -->
                        <div class="info-card">
                            <div class="sec-tag">Parent Reviews</div>
                            <h2 class="text-xl font-black text-gray-900 mb-5">Rating & Reviews</h2>
                            <div class="grid md:grid-cols-2 gap-8">
                                <div class="flex items-center gap-6">
                                    <div class="text-center">
                                        <div class="text-6xl font-black text-gray-900">4.9</div>
                                        <div class="stars text-2xl my-1">★★★★★</div>
                                        <div class="text-xs text-gray-400 font-semibold">142 reviews</div>
                                    </div>
                                    <div class="flex-1 space-y-2">
                                        <div class="flex items-center gap-2"><span
                                                class="text-xs font-bold w-6">5★</span>
                                            <div class="rating-bar-track">
                                                <div class="rating-bar-fill" style="width:82%"></div>
                                            </div><span class="text-xs font-bold text-gray-500 w-8">82%</span>
                                        </div>
                                        <div class="flex items-center gap-2"><span
                                                class="text-xs font-bold w-6">4★</span>
                                            <div class="rating-bar-track">
                                                <div class="rating-bar-fill" style="width:12%"></div>
                                            </div><span class="text-xs font-bold text-gray-500 w-8">12%</span>
                                        </div>
                                        <div class="flex items-center gap-2"><span
                                                class="text-xs font-bold w-6">3★</span>
                                            <div class="rating-bar-track">
                                                <div class="rating-bar-fill" style="width:4%"></div>
                                            </div><span class="text-xs font-bold text-gray-500 w-8">4%</span>
                                        </div>
                                        <div class="flex items-center gap-2"><span
                                                class="text-xs font-bold w-6">2★</span>
                                            <div class="rating-bar-track">
                                                <div class="rating-bar-fill" style="width:1%"></div>
                                            </div><span class="text-xs font-bold text-gray-500 w-8">1%</span>
                                        </div>
                                        <div class="flex items-center gap-2"><span
                                                class="text-xs font-bold w-6">1★</span>
                                            <div class="rating-bar-track">
                                                <div class="rating-bar-fill" style="width:1%"></div>
                                            </div><span class="text-xs font-bold text-gray-500 w-8">1%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between"><span
                                            class="text-sm font-bold text-gray-600">Teaching Quality</span>
                                        <div class="flex items-center gap-1"><span
                                                class="stars text-sm">★★★★★</span><span
                                                class="text-xs font-bold text-gray-500">4.9</span></div>
                                    </div>
                                    <div class="flex items-center justify-between"><span
                                            class="text-sm font-bold text-gray-600">Infrastructure</span>
                                        <div class="flex items-center gap-1"><span
                                                class="stars text-sm">★★★★★</span><span
                                                class="text-xs font-bold text-gray-500">4.8</span></div>
                                    </div>
                                    <div class="flex items-center justify-between"><span
                                            class="text-sm font-bold text-gray-600">Safety & Security</span>
                                        <div class="flex items-center gap-1"><span
                                                class="stars text-sm">★★★★★</span><span
                                                class="text-xs font-bold text-gray-500">4.9</span></div>
                                    </div>
                                    <div class="flex items-center justify-between"><span
                                            class="text-sm font-bold text-gray-600">Co-curricular Activities</span>
                                        <div class="flex items-center gap-1"><span
                                                class="stars text-sm">★★★★</span><span
                                                class="star-empty text-sm">★</span><span
                                                class="text-xs font-bold text-gray-500">4.7</span></div>
                                    </div>
                                    <div class="flex items-center justify-between"><span
                                            class="text-sm font-bold text-gray-600">Value for Money</span>
                                        <div class="flex items-center gap-1"><span
                                                class="stars text-sm">★★★★</span><span
                                                class="star-empty text-sm">★</span><span
                                                class="text-xs font-bold text-gray-500">4.6</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Individual reviews -->
                        <div class="space-y-4">
                            <div class="review-card">
                                <div class="flex items-start gap-3 mb-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center font-black text-orange-600">
                                        S</div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="font-black text-gray-900 text-sm">Sandeep Pattanaik</div><span
                                                class="text-xs text-gray-400">2 months ago</span>
                                        </div>
                                        <div class="text-xs text-gray-400 font-semibold">Parent of Class VIII student
                                        </div>
                                        <div class="stars text-sm mt-0.5">★★★★★</div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 leading-relaxed">"Excellent school with highly
                                    qualified teachers. My son's confidence has grown tremendously since joining Ryan.
                                    The smart classrooms make learning engaging and interactive. The sports facilities
                                    are top-notch. Highly recommended for parents who want holistic development for
                                    their children."</p>
                                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-50">
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-orange-500 transition-colors"><i
                                            class="far fa-thumbs-up mr-1"></i>Helpful (12)</button>
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors">Reply</button>
                                </div>
                            </div>
                            <div class="review-card">
                                <div class="flex items-start gap-3 mb-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-black text-blue-600">
                                        R</div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="font-black text-gray-900 text-sm">Rekha Kulkarni</div><span
                                                class="text-xs text-gray-400">3 months ago</span>
                                        </div>
                                        <div class="text-xs text-gray-400 font-semibold">Parent of Class XI student
                                        </div>
                                        <div class="stars text-sm mt-0.5">★★★★</div><span
                                            class="star-empty text-sm">★</span>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 leading-relaxed">"Very good school overall. The PCB
                                    stream preparation is strong and my daughter is well-prepared for NEET. The labs are
                                    excellent. Only suggestion would be to have more flexibility in fee payment
                                    schedule. Teachers are approachable and caring."</p>
                                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-50">
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-orange-500 transition-colors"><i
                                            class="far fa-thumbs-up mr-1"></i>Helpful (8)</button>
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors">Reply</button>
                                </div>
                            </div>
                            <div class="review-card">
                                <div class="flex items-start gap-3 mb-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center font-black text-green-600">
                                        A</div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="font-black text-gray-900 text-sm">Abhishek Sharma</div><span
                                                class="text-xs text-gray-400">5 months ago</span>
                                        </div>
                                        <div class="text-xs text-gray-400 font-semibold">Parent of Class V student
                                        </div>
                                        <div class="stars text-sm mt-0.5">★★★★★</div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 leading-relaxed">"The primary section teachers are
                                    amazing. My daughter loves going to school every day. The activity-based learning
                                    approach they follow is really effective. The annual day and sports day are
                                    brilliantly organized. The GPS tracking on school buses gives us great peace of
                                    mind."</p>
                                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-50">
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-orange-500 transition-colors"><i
                                            class="far fa-thumbs-up mr-1"></i>Helpful (21)</button>
                                    <button
                                        class="text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors">Reply</button>
                                </div>
                            </div>
                        </div>
                        <!-- Write review -->
                        <div class="info-card">
                            <h3 class="font-black text-gray-900 text-lg mb-4">Write a Review</h3>
                            <div class="flex items-center gap-3 mb-4">
                                <span class="text-sm font-bold text-gray-600">Your Rating:</span>
                                <div class="flex gap-1">
                                    <i class="far fa-star text-2xl text-yellow-400 cursor-pointer hover:fas transition-all"
                                        onclick="setStarRating(1)"></i>
                                    <i class="far fa-star text-2xl text-yellow-400 cursor-pointer hover:fas transition-all"
                                        onclick="setStarRating(2)"></i>
                                    <i class="far fa-star text-2xl text-yellow-400 cursor-pointer hover:fas transition-all"
                                        onclick="setStarRating(3)"></i>
                                    <i class="far fa-star text-2xl text-yellow-400 cursor-pointer hover:fas transition-all"
                                        onclick="setStarRating(4)"></i>
                                    <i class="far fa-star text-2xl text-yellow-400 cursor-pointer hover:fas transition-all"
                                        onclick="setStarRating(5)"></i>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <input class="form-input" placeholder="Your Name" type="text" />
                                <input class="form-input" placeholder="Your Relation (Parent/Alumni)"
                                    type="text" />
                            </div>
                            <textarea class="form-input mb-3" rows="3" placeholder="Share your experience with this school..."></textarea>
                            <button class="btn-orange text-sm py-2.5 px-6" style="border-radius:12px"
                                onclick="showToast('Review submitted successfully!')">Submit Review</button>
                        </div>
                    </div>

                    <!-- ── LOCATION ── -->
                    <div id="tab-location" class="detail-section space-y-6">
                        <div class="info-card">
                            <div class="sec-tag">Location</div>
                            <h2 class="text-xl font-black text-gray-900 mb-4">School Location & Nearby</h2>
                            <div class="map-placeholder mb-5">
                                <div class="text-5xl">📍</div>
                                <div class="font-black text-gray-700 text-center">Ryan International School, Nashik
                                </div>
                                <div class="text-sm text-gray-500 text-center px-8">Nashik–Pune Highway, Maharashtra –
                                    422101</div>
                                <button class="btn-outline text-sm py-2 px-5 mt-3" style="border-radius:50px"><i
                                        class="fab fa-google mr-1 text-red-500"></i>Open in Google Maps</button>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-black text-gray-900 mb-3">Nearby Landmarks</h4>
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2 text-sm text-gray-600"><span>🏥</span>
                                            Civil Hospital — 2.3 km</div>
                                        <div class="flex items-center gap-2 text-sm text-gray-600"><span>🚌</span>
                                            Nashik Bus Stand — 4.1 km</div>
                                        <div class="flex items-center gap-2 text-sm text-gray-600"><span>🚂</span>
                                            Nashik Road Railway Station — 5.6 km</div>
                                        <div class="flex items-center gap-2 text-sm text-gray-600"><span>✈️</span>
                                            Ozar Airport — 18 km</div>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-black text-gray-900 mb-3">Transport Routes Available</h4>
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2"><span
                                                class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded">Route
                                                A</span><span class="text-sm text-gray-600">Gangapur Road –
                                                School</span></div>
                                        <div class="flex items-center gap-2"><span
                                                class="bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded">Route
                                                B</span><span class="text-sm text-gray-600">Dwarka – Panchvati –
                                                School</span></div>
                                        <div class="flex items-center gap-2"><span
                                                class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-0.5 rounded">Route
                                                C</span><span class="text-sm text-gray-600">Satpur – Ambad –
                                                School</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ── Enquiry Sidebar ── -->
                <div class="w-80 shrink-0 hidden lg:block">
                    <div class="enquiry-sidebar">
                        <div class="enquiry-header">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="w-2 h-2 rounded-full bg-green-300 animate-pulse"></span>
                                <span class="text-white font-black text-sm">Admissions Open 2025–26</span>
                            </div>
                            <h3 class="text-white font-black text-xl">Enquire Now</h3>
                            <p class="text-orange-100 text-xs mt-1">Free consultation · Response within 2 hours</p>
                        </div>
                        <div class="p-5 space-y-3">
                            <input class="form-input" placeholder="Parent / Guardian Name *" type="text" />
                            <input class="form-input" placeholder="Phone Number *" type="tel" />
                            <input class="form-input" placeholder="Email Address" type="email" />
                            <input class="form-input" placeholder="Child's Name" type="text" />
                            <select class="form-input form-select">
                                <option value="">Admission for Class *</option>
                                <option>Nursery / LKG / UKG</option>
                                <option>Class I – III</option>
                                <option>Class IV – V</option>
                                <option>Class VI – VIII</option>
                                <option>Class IX – X</option>
                                <option>Class XI – XII</option>
                            </select>
                            <select class="form-input form-select">
                                <option value="">Academic Year</option>
                                <option selected>2025–26</option>
                                <option>2026–27</option>
                            </select>
                            <textarea class="form-input" rows="2" placeholder="Any specific queries?"></textarea>
                            <button class="btn-orange w-full" style="border-radius:14px;justify-content:center"
                                onclick="showToast('Enquiry sent! School will contact you soon.')">
                                Send Enquiry <i class="fa fa-paper-plane ml-1"></i>
                            </button>
                            <button class="btn-outline w-full" style="border-radius:14px;justify-content:center">
                                <i class="fab fa-whatsapp text-green-500"></i> WhatsApp School
                            </button>
                        </div>
                    </div>

                    <!-- Quick Contact -->
                    <div class="mt-5 info-card">
                        <h4 class="font-black text-gray-900 mb-3 text-sm">Quick Contact</h4>
                        <div class="space-y-3">
                            <a href="tel:+919876543210"
                                class="flex items-center gap-3 text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">
                                <div class="w-8 h-8 rounded-xl bg-orange-50 flex items-center justify-center"><i
                                        class="fa fa-phone text-orange-500 text-xs"></i></div>
                                +91 98765 43210
                            </a>
                            <a href="mailto:admin@ryan.edu.in"
                                class="flex items-center gap-3 text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">
                                <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center"><i
                                        class="fa fa-envelope text-blue-500 text-xs"></i></div>
                                admin@ryan.edu.in
                            </a>
                            <a href="#"
                                class="flex items-center gap-3 text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">
                                <div class="w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center"><i
                                        class="fa fa-globe text-green-500 text-xs"></i></div>
                                www.ryanschools.com
                            </a>
                        </div>
                    </div>

                    <!-- Similar schools -->
                    <div class="mt-5 info-card">
                        <h4 class="font-black text-gray-900 mb-4 text-sm">Similar Schools in Nashik</h4>
                        <div class="space-y-3">
                            <div
                                class="flex items-center gap-3 cursor-pointer hover:bg-orange-50 rounded-xl p-2 transition-colors">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-xl flex-shrink-0">
                                    🎓</div>
                                <div>
                                    <div class="font-black text-gray-900 text-xs">Flying Colours School</div>
                                    <div class="text-xs text-gray-400 font-semibold">CBSE · Class 1–10</div>
                                    <div class="stars text-xs">★★★★</div>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 cursor-pointer hover:bg-orange-50 rounded-xl p-2 transition-colors">
                                <div
                                    class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center text-xl flex-shrink-0">
                                    🏛️</div>
                                <div>
                                    <div class="font-black text-gray-900 text-xs">DPS Nashik</div>
                                    <div class="text-xs text-gray-400 font-semibold">CBSE · Class 1–12</div>
                                    <div class="stars text-xs">★★★★★</div>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 cursor-pointer hover:bg-orange-50 rounded-xl p-2 transition-colors">
                                <div
                                    class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-xl flex-shrink-0">
                                    🌟</div>
                                <div>
                                    <div class="font-black text-gray-900 text-xs">Oxford Academy</div>
                                    <div class="text-xs text-gray-400 font-semibold">ICSE · Class 1–10</div>
                                    <div class="stars text-xs">★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Back to listing -->
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 pb-10">
            <button onclick="backToListing()" class="btn-outline">
                <i class="fa fa-arrow-left"></i> Back to All Schools
            </button>
        </div>
    </div>

    <!-- Toast notification -->
    <div class="toast" id="toast">
        <i class="fa fa-check-circle text-green-400"></i>
        <span id="toast-msg">Action completed!</span>
    </div>

    <script>
        // ── View switching ──
        function setView(v) {
            const gv = document.getElementById('grid-view');
            const lv = document.getElementById('list-view');
            const gb = document.getElementById('grid-btn');
            const lb = document.getElementById('list-btn');
            if (v === 'grid') {
                gv.style.display = '';
                lv.style.display = 'none';
                gb.classList.add('bg-white', 'shadow-sm', 'text-orange-500');
                lb.classList.remove('bg-white', 'shadow-sm', 'text-orange-500');
                lb.classList.add('text-gray-400');
            } else {
                gv.style.display = 'none';
                lv.style.display = '';
                lb.classList.add('bg-white', 'shadow-sm', 'text-orange-500');
                gb.classList.remove('bg-white', 'shadow-sm', 'text-orange-500');
                gb.classList.add('text-gray-400');
            }
        }

        // ── Tab navigation (detail) ──
        function showTab(name, btn) {
            document.querySelectorAll('.detail-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.detail-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            btn.classList.add('active');
            document.getElementById('tab-' + name).scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        // ── Chip filters ──
        function toggleChip(el, group) {
            document.querySelectorAll(`.chip-btn[onclick*="'${group}'"]`).forEach(b => b.classList.remove('active'));
            el.classList.add('active');
            filterSchools();
        }

        // ── School open / close ──
        function openSchool(id) {
            document.getElementById('school-listing').style.display = 'none';
            document.getElementById('school-detail').style.display = 'block';
            document.getElementById('school-detail').style.animation = 'fadeIn 0.4s ease';
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            document.getElementById('back-btn').style.display = 'flex';
        }

        function backToListing() {
            document.getElementById('school-detail').style.display = 'none';
            document.getElementById('school-listing').style.display = 'block';
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            document.getElementById('back-btn').style.display = 'none';
        }

        // ── Filter ──
        function filterSchools() {
            // Simulate count update
            const counts = [12, 8, 5, 10, 7, 3, 9, 4];
            document.getElementById('results-count').innerText = counts[Math.floor(Math.random() * counts.length)];
        }

        function clearFilters() {
            document.querySelectorAll('.chip-btn').forEach(b => {
                if (b.dataset.val === 'all') b.classList.add('active');
                else b.classList.remove('active');
            });
            document.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false);
            filterSchools();
        }

        // ── Sort ──
        function sortSchools(v) {
            showToast('Sorted by: ' + v.replace('-', ' ').replace(/\b\w/g, c => c.toUpperCase()));
        }

        // ── Fav ──
        function toggleFav(btn) {
            btn.classList.toggle('active');
            btn.querySelector('i').classList.toggle('far');
            btn.querySelector('i').classList.toggle('fas');
            if (btn.classList.contains('active')) {
                btn.querySelector('i').classList.add('text-red-500');
                btn.querySelector('i').classList.remove('text-gray-400');
                showToast('School saved to your wishlist ❤️');
            } else {
                btn.querySelector('i').classList.remove('text-red-500');
                btn.querySelector('i').classList.add('text-gray-400');
            }
        }

        // ── Toast ──
        function showToast(msg) {
            const t = document.getElementById('toast');
            document.getElementById('toast-msg').innerText = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000);
        }

        // ── Star rating ──
        function setStarRating(n) {
            const stars = document.querySelectorAll('#tab-reviews .fa-star:not(.text-2xl)');
            // (basic interaction for the write-review section)
        }

        // ── Page btn hover ──
        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
                if (!this.querySelector('i')) this.classList.add('active');
            });
        });
    </script>
</body>

</html>
