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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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
        /* #school-detail { display: none; } */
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
        .is-invalid {
    border: 1px solid red !important;
    background-color: #fff5f5 !important;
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
                <a href="{{url('/')}}" class="px-3 py-2 font-bold text-orange-500 border-b-2 border-orange-500">Schools</a>
                <a href="{{url('/')}}"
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



    <!-- ════════════════════ SCHOOL DETAIL PAGE ════════════════════ -->
    <div id="school-detail">

        <!-- Detail Hero -->
        <div class="detail-hero">
            <div class="relative max-w-screen-xl mx-auto px-4 sm:px-6">
                <div class="breadcrumb flex items-center mb-6">
                    <a href="/">Home</a><span>/</span>
                    <a href="{{ route('schools.index') }}">Schools</a><span>/</span>
                    <span class="current">{{ $school->name }}</span>
                </div>

                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="school-logo-circle flex-shrink-0"
                        style="width: 140px; height: 140px; background: #fff; border: 1px solid #ddd; border-radius: 30px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                        @if ($school->logo)
                            <img src="{{ asset('storage/' . $school->logo) }}" alt="{{ $school->name }}"
                                style="width: 100%; height: 100%; object-fit: contain;"
                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&background=2563eb&color=fff&size=128';">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($school->name) }}&background=2563eb&color=fff&size=128"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            @if ($school->status == 'approved')
                                <span class="verified-badge" style="position:static;font-size:12px"><i
                                        class="fa fa-check-circle"></i> EmoIntel Verified</span>
                            @endif

                            @if ($school->is_featured)
                                <span class="bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full">⭐
                                    Featured School</span>
                            @endif

                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">✓ Admissions
                                Open 2025–26</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black text-white mb-2">{{ $school->name }}</h1>
                        <div class="flex flex-wrap items-center gap-4 text-slate-300 text-sm mb-4">
                            <span><i class="fa fa-map-marker-alt mr-1 text-orange-400"></i> {{ $school->city }},
                                {{ $school->state }}</span>
                            <span><i class="fa fa-phone mr-1 text-blue-400"></i>
                                {{ $school->phone ?? '+91 XXXXX XXXXX' }}</span>
                            <span><i class="fa fa-globe mr-1 text-green-400"></i>
                                {{ $school->website ?? 'N/A' }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">{{ $school->board }}</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Class
                                1–12</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">English
                                Medium</span>
                            <span class="tag-pill capitalize"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white ">{{ $school->type }}</span>
                            <span class="tag-pill"
                                style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:white">Day
                                School</span>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur rounded-2xl p-5 flex-shrink-0 text-center"
                        style="min-width:160px">
                        <div class="text-5xl font-black text-white mb-1">4.9</div>
                        <div class="stars text-xl mb-1">★★★★★</div>
                        <div class="text-slate-300 text-xs font-semibold">Based on 142 reviews</div>
                        <div class="mt-3 flex justify-center gap-1">
                            <button
                                class="text-xs bg-white/20 hover:bg-white/30 text-white font-bold px-3 py-1.5 rounded-full transition-colors"><i
                                    class="far fa-heart mr-1"></i>Save</button>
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
                        <div class="info-card">
                            <div class="sec-tag">About</div>
                            <h2 class="text-2xl font-black text-gray-900 mb-3">About {{ $school->name }}</h2>
                            <p class="text-gray-600 leading-relaxed mb-4">{{ $school->description }}</p>

                            <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-orange-500">
                                        {{ $school->established_year ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500 font-semibold">Est. Year</div>
                                </div>
                                <div class="text-center p-3 rounded-xl" style="background:var(--surface)">
                                    <div class="text-2xl font-black text-blue-500">
                                        {{ $school->total_students ?? '0' }}+</div>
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

                        <div class="info-card">
                            <div class="sec-tag">School Information</div>
                            <h2 class="text-xl font-black text-gray-900 mb-2">Key Details</h2>
                            <div>
                                <div class="info-row">
                                    <div class="info-icon">🏫</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">School Type</div>
                                        <div class="font-black text-gray-900">{{ $school->board }} Affiliated, <span
                                                style="text-transform: capitalize;">{{ $school->type }}</span>, Day
                                            School</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📚</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Classes Offered</div>
                                        <div class="font-black text-gray-900">Nursery / Pre-K to Class XII</div>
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
                                        <div class="font-black text-gray-900">{{ $school->board }} — Affiliated</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">⏰</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">School Timing</div>
                                        <div class="font-black text-gray-900">7:30 AM – 2:00 PM</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">💰</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Annual Fee Range</div>
                                        <div class="font-black text-gray-900">₹45,000 – ₹80,000</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📞</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Contact</div>
                                        <div class="font-black text-gray-900">{{ $school->phone }} &nbsp;|&nbsp;
                                            {{ $school->email }}</div>
                                    </div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon">📍</div>
                                    <div>
                                        <div class="font-bold text-xs text-gray-400">Address</div>
                                        <div class="font-black text-gray-900">{{ $school->address }},
                                            {{ $school->city }}, {{ $school->state }} – {{ $school->pincode }}</div>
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
                            <h2 class="text-xl font-black text-gray-900 mb-5 hidden">Campus & Events</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @forelse($school_gallery as $sch_g)
                                    <div class="gallery-thumb" style="background: linear-gradient(135deg, #DBEAFE, #93C5FD); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        @if(!empty($sch_g->img))
                                            <img src="{{ $sch_g->img }}" alt="School Gallery Image" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <span style="font-size: 2rem;">🏫</span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="no-image-placeholder" style="background: #F3F4F6; border: 2px dashed #D1D5DB; border-radius: 8px; padding: 20px; text-align: center; color: #6B7280; width: 100%;">
                                        <div style="font-size: 2.5rem; margin-bottom: 8px;">🖼️</div>
                                        <p style="margin: 0; font-size: 0.95rem; font-weight: 500;">No Images Available</p>
                                    </div>
                                @endforelse
                                @forelse($school_videos as $sch_v) 
                                    <div class="video-thumb" style="background: #111827; border-radius: 8px; overflow: hidden; position: relative; width: 100%; aspect-ratio: 16/9; display: flex; align-items: center; justify-content: center;">
                                        
                                        @if(!empty($sch_v->video_link))
                                            @if(str_contains($sch_v->video_link, 'youtube.com') || str_contains($sch_v->video_link, 'youtu.be'))
                                                @php
                                                    // YouTube Video ID nikalne ke liye logic
                                                    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $sch_v->video_link, $match);
                                                    $youtube_id = $match[1] ?? null;
                                                @endphp
                                                
                                                @if($youtube_id)
                                                    <iframe src="https://www.youtube.com/embed/{{ $youtube_id }}" style="width:100%; height:100%; border:0;" allowfullscreen></iframe>
                                                @else
                                                    <span style="color: #EF4444;">Invalid YouTube Link</span>
                                                @endif
                                            @else
                                                <video src="{{ $sch_v->video_link }}" controls style="width: 100%; height: 100%; object-fit: cover;"></video>
                                            @endif
                                        @else
                                            <span style="font-size: 2.5rem;">📹</span>
                                        @endif
                                        
                                    </div>
                                @empty
                                    <div class="no-video-placeholder" style="background: #F3F4F6; border: 2px dashed #D1D5DB; border-radius: 8px; padding: 25px; text-align: center; color: #6B7280; width: 100%;">
                                        <div style="font-size: 2.5rem; margin-bottom: 8px;">🎬</div>
                                        <p style="margin: 0; font-size: 0.95rem; font-weight: 500;">No Videos Available</p>
                                    </div>
                                @endforelse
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
                                <div class="font-black text-gray-700 text-center">{{$school->name??'--'}}
                                </div>
                                <div class="text-sm text-gray-500 text-center px-8">{{$school->address??'--'}} , {{$school->city??'--'}}, {{$school->state??'--'}}, {{$school->pincode??'--'}}</div>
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
                                        <div class="flex items-center gap-2 text-sm text-gray-600"><span>✈️</span> Ozar
                                            Airport — 18 km</div>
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
                            <input class="form-input" placeholder="Parent / Guardian Name *" type="text"
                                id="parent_name" />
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
                            <button class="btn-orange w-full btn-enq"
                                style="border-radius:14px;justify-content:center">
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
            <button onclick="location.assign('{{url('/school')}}')" class="btn-outline">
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

        // Function to show toast (Aapka existing function)
        function showSerToast1(msg) {
            const t = document.getElementById('toast');
            const msgElement = document.getElementById('toast-msg');
            if (msgElement && t) {
                msgElement.innerText = msg;
                t.classList.add('show');
                setTimeout(() => t.classList.remove('show'), 3000);
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            $('.btn-enq').on('click', function(e) {
                e.preventDefault();

                let $btn = $(this);

                // Purane error highlights hatao
                $('.form-input, .form-select').removeClass('is-invalid');

                $btn.prop('disabled', true).text('Sending...');

                let formData = {
                    _token: "{{ csrf_token() }}",
                    parent_name: $('#parent_name').val(),
                    phone_number: $('input[type="tel"]').val(),
                    email: $('input[type="email"]').val(),
                    child_name: $('input[placeholder*="Child"]').val(),
                    admission_class: $('.form-select').eq(0).val(),
                    academic_year: $('.form-select').eq(1).val(),
                    queries: $('textarea').val()
                };

                $.ajax({
                    url: "{{ route('enquiry.store') }}",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            showSerToast1(response.message);
                            $('.form-input, textarea').val('');
                            $('.form-select').prop('selectedIndex', 0);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors; // Laravel validation errors


                            $.each(errors, function(key, value) {

                                $('[name="' + key + '"]').addClass('is-invalid');

                                // Agar name nahi diye, toh ID ya logic se:
                                if (key == 'parent_name') $('#parent_name').addClass(
                                    'is-invalid');
                                if (key == 'phone_number') $('input[type="tel"]')
                                    .addClass('is-invalid');
                                if (key == 'admission_class') $('.form-select').eq(0)
                                    .addClass('is-invalid');
                            });

                            showSerToast1(xhr.responseJSON.message);
                        } else {
                            showSerToast1("Something went wrong!");
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(
                            'Send Enquiry <i class="fa fa-paper-plane ml-1"></i>');
                    }
                });
            });

            // Jab user input par click kare, toh red color hat jaye
            $('.form-input, .form-select').on('input change', function() {
                $(this).removeClass('is-invalid');
            });
        });

    </script>
</body>

</html>
