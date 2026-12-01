<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Army Public School Jhansi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <div class="bg-emerald-950 text-white text-xs py-2 px-4 md:px-8 flex justify-between items-center shadow-inner">
        <div class="flex items-center space-x-4">
            <span><i class="fa-solid fa-phone mr-1 text-emerald-400"></i> +91-XXXX-XXXXXX</span>
            <span class="hidden sm:inline">|</span>
            <span><i class="fa-solid fa-envelope mr-1 text-emerald-400"></i> apsjhansi@gmail.com</span>
            <span class="hidden sm:inline">|</span>
            <span class="hidden md:inline"><i class="fa-solid fa-location-dot mr-1 text-emerald-400"></i> Jhansi,
                UP</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="#" class="hover:text-emerald-300 transition-colors">CBSE</a>
            <span>|</span>
            <a href="#" class="hover:text-emerald-300 transition-colors">AWES</a>
        </div>
    </div>

    <header class="bg-white sticky top-0 z-50 shadow-md">
        <!-- max-w-7xl ko grid/flex alignment ke liye customize kiya hai -->
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center relative">

            <!-- 1. LEFT SECTION: School Name Text -->
            <div class="flex items-center min-w-max">
                <div>
                    <h1
                        class="text-emerald-900 font-extrabold text-base md:text-xl tracking-wide uppercase leading-tight">
                        Army Public School</h1>
                    <p class="text-xs text-red-700 font-bold uppercase tracking-widest">Jhansi</p>
                </div>
            </div>

            <!-- 2. CENTER SECTION: Dynamic Navigation Menu -->
            <nav
                class="hidden lg:flex items-center justify-center space-x-6 text-sm font-semibold text-emerald-950 absolute left-1/2 transform -translate-x-1/2 z-10 w-auto">
                <!-- Home Link -->
                <a href="{{ url('/') }}/school/{{ $school->city }}/{{ $school->id }}/{{ isset($school) ? Str::slug($school->name) : 'aps-jhansi' }}"
                    class="text-red-700 border-b-2 border-red-700 pb-1">Home</a>

                {{-- Loop through your dynamic $menuTree --}}
                @foreach ($menuTree as $menu)
                    {{-- Check if this menu has any submenus --}}
                    @if (!empty($menu['submenus']))
                        <!-- Dropdown Menu Item -->
                        <div class="relative group py-1">
                            <button
                                class="hover:text-red-700 transition-colors flex items-center space-x-1 focus:outline-none">
                                <span class="capitalize whitespace-nowrap">{{ $menu['name'] }}</span>
                                <i
                                    class="fa-solid fa-chevron-down text-[10px] group-hover:rotate-180 transition-transform duration-200"></i>
                            </button>

                            <!-- Dropdown List -->
                            <div
                                class="absolute left-1/2 transform -translate-x-1/2 top-full mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-1">
                                @foreach ($menu['submenus'] as $submenu)
                                    <a href="{{ route('front.submenu.show', $submenu['id']) }}/{{ Str::slug($school->name) }}"
                                        class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-950 transition-colors capitalize">
                                        {{ $submenu['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Simple Menu Item (If no submenus exist) -->
                        <a href="#"
                            class="hover:text-red-700 transition-colors pb-1 capitalize whitespace-nowrap">
                            {{ $menu['name'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <!-- 3. RIGHT SECTION: Official School Logo Image & Mobile Toggle -->
            <div class="flex items-center space-x-4">
                <!-- Official Logo Link Image -->
                <img src="https://www.apsjhansi.com/Website/images/headerlogo.png" alt="APS Jhansi Logo"
                    class="h-12 md:h-14 w-auto object-contain">

                <!-- Mobile Menu Button (Will show only on smaller screens) -->
                <button class="lg:hidden p-2 text-emerald-950 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>

        </div>
    </header>
    <section
        class="relative bg-gradient-to-r from-emerald-950 to-emerald-900 overflow-hidden text-white min-h-[400px] flex items-center">
        <div
            class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]">
        </div>

        <div
            class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10 w-full">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div
                    class="inline-block bg-red-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-sm">
                    Welcome to APS Jhansi
                </div>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight leading-tight">
                    Nurturing Excellence, <br>
                    <span class="text-yellow-400">Building Future Leaders</span>
                </h2>
                <p class="text-gray-300 text-sm md:text-base max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Empowering students for success and leadership through holistic education, state-of-the-art
                    infrastructure, and strong moral values.
                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-2">
                    <button
                        class="bg-red-700 hover:bg-red-800 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition-all transform hover:-translate-y-0.5 text-sm uppercase">Explore
                        Academics</button>
                    <button
                        class="bg-yellow-500 hover:bg-yellow-600 text-emerald-950 font-bold px-6 py-3 rounded-lg shadow-lg transition-all transform hover:-translate-y-0.5 text-sm uppercase">View
                        Achievements</button>
                </div>
            </div>

            <div class="lg:col-span-5 flex justify-center items-center">
                <div
                    class="relative flex space-x-2 bg-white/10 p-3 rounded-2xl backdrop-blur-sm border border-white/10 shadow-2xl">
                    <div
                        class="bg-emerald-800 text-white p-6 rounded-xl text-center flex flex-col justify-center items-center w-64 h-64 shadow-md">
                        <i class="fa-solid fa-trophy text-5xl text-yellow-400 mb-4 animate-bounce"></i>
                        <span class="font-extrabold text-lg">Proud Achievers</span>
                        <span class="text-xs text-emerald-200 mt-1">Session 2025-2026</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-emerald-900 border-t border-emerald-800 text-white py-4 shadow-md">
        <div
            class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-center text-xs md:text-sm font-semibold">
            <div class="flex items-center justify-center space-x-2 p-2 border-r border-emerald-800 last:border-0"><i
                    class="fa-solid fa-shield-halved text-yellow-400"></i> <span>Top Southern Command</span></div>
            <div class="flex items-center justify-center space-x-2 p-2 border-r border-emerald-800 last:border-0"><i
                    class="fa-solid fa-star text-yellow-400"></i> <span>100% Board Results</span></div>
            <div class="flex items-center justify-center space-x-2 p-2 border-r border-emerald-800 last:border-0"><i
                    class="fa-solid fa-children text-yellow-400"></i> <span>Active Clubs & Activities</span></div>
            <div class="flex items-center justify-center space-x-2 p-2 last:border-0"><i
                    class="fa-solid fa-graduation-cap text-yellow-400"></i> <span>100% CBSE Results</span></div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-4">
                <h3 class="text-2xl md:text-3xl font-extrabold text-emerald-950">About Army Public School Jhansi</h3>
                <div class="w-16 h-1 bg-red-700 rounded"></div>
                <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                    Fostering Academic Excellence and Holistic Development in a Nurturing Environment. Army Public
                    School Jhansi has been a pioneer in imparting high-quality education to the wards of Army personnel
                    and local residents. With top-tier teaching paradigms and values deeply rooted in discipline, we
                    build tomorrow's torchbearers.
                </p>
                <button
                    class="bg-emerald-950 hover:bg-emerald-900 text-white font-bold text-xs px-5 py-2.5 rounded shadow transition-colors uppercase">Read
                    More <i class="fa-solid fa-arrow-right ml-1"></i></button>
            </div>
            <div class="lg:col-span-5">
                <div
                    class="bg-gray-200 border border-gray-300 rounded-xl overflow-hidden h-64 shadow-lg relative flex items-center justify-center">
                    <div class="text-center p-4">
                        <i class="fa-solid fa-school text-5xl text-emerald-800 mb-2"></i>
                        <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">School Infrastructure View
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-100 border-y border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="space-y-1">
                <p class="text-3xl md:text-4xl font-black text-emerald-950">1000+</p>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Students</p>
            </div>
            <div class="space-y-1">
                <p class="text-3xl md:text-4xl font-black text-emerald-950">50+</p>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Dedicated Staff</p>
            </div>
            <div class="space-y-1">
                <p class="text-3xl md:text-4xl font-black text-emerald-950">20+</p>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Activities & Clubs</p>
            </div>
            <div class="space-y-1">
                <p class="text-3xl md:text-4xl font-black text-emerald-950">100%</p>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">CBSE Results</p>
            </div>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 py-16 text-center">
        <h3 class="text-2xl font-extrabold text-emerald-950 mb-2">A Glimpse of APS Jhansi</h3>
        <p class="text-xs text-gray-500 uppercase tracking-widest font-bold mb-8">Take a virtual tour of our sprawling
            campus</p>

        <div
            class="relative bg-emerald-950 rounded-2xl overflow-hidden shadow-2xl group border-4 border-white aspect-video max-w-3xl mx-auto flex items-center justify-center">
            <div
                class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-colors z-10 flex items-center justify-center">
                <button
                    class="w-16 h-16 md:w-20 md:h-20 bg-red-700 hover:bg-red-800 text-white rounded-full flex items-center justify-center text-2xl md:text-3xl shadow-2xl transform group-hover:scale-110 transition-all focus:outline-none">
                    <i class="fa-solid fa-play ml-1"></i>
                </button>
            </div>
            <div class="text-emerald-700 opacity-20 text-9xl"><i class="fa-solid fa-clapperboard"></i></div>
        </div>
    </section>

    <section class="bg-white border-t border-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <!-- Three Column Grid (Equivalent to Bootstrap col-md-4 each) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">

                <!-- COLUMN 1: LATEST CAMPUS NEWS -->
                <div
                    class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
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
                                    } catch (\Exception $e) {
                                        $displayDate = $newsDate;
                                    }
                                @endphp
                                <div class="border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                                    <span class="text-[10px] font-bold text-gray-400 block uppercase tracking-wider">
                                        Date: {{ $displayDate }}
                                    </span>

                                    <h4
                                        class="text-xs font-bold text-gray-900 hover:text-orange-500 transition-colors mt-0.5 leading-snug">
                                        <a
                                            href="{{ url('/announcements/' . $news->id) }}">{{ Str::limit($news->title, 75) }}</a>
                                    </h4>

                                    @if ($news->content_value)
                                        <div class="mt-1.5">
                                            {{-- Check directly using database content_type column --}}
                                            @if ($news->content_type === 'text')
                                                <p class="text-[11px] text-gray-600 leading-relaxed">
                                                    {{ Str::limit($news->content_value, 120) }}</p>
                                            @else
                                                <a href="{{ url($news->content_value) }}" target="_blank"
                                                    class="inline-flex items-center gap-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                                    <i class="fa fa-download text-[10px]"></i> Click Here to
                                                    View/Download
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
                <div
                    class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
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
                                    } catch (\Exception $e) {
                                        $eventMonth = 'EVNT';
                                        $eventDay = substr($eventDateText, 8, 2) ?: '01';
                                    }

                                    $badgeBg = 'bg-orange-500';
                                    $badgeBorder = 'border-orange-600';
                                    $badgeHeader = 'bg-orange-600';
                                    $textHover = 'hover:text-orange-500';

                                    if ($index === 1) {
                                        $badgeBg = 'bg-blue-500';
                                        $badgeBorder = 'border-blue-600';
                                        $badgeHeader = 'bg-blue-600';
                                        $textHover = 'hover:text-blue-500';
                                    } elseif ($index >= 2) {
                                        $badgeBg = 'bg-green-500';
                                        $badgeBorder = 'border-green-600';
                                        $badgeHeader = 'bg-green-600';
                                        $textHover = 'hover:text-green-500';
                                    }
                                @endphp

                                <div
                                    class="flex items-start gap-3 @if ($index > 0) border-t border-gray-100 pt-3 @endif">
                                    <!-- Date Badge Component -->
                                    <div
                                        class="w-12 {{ $badgeBg }} text-white text-center rounded-md overflow-hidden flex-shrink-0 border {{ $badgeBorder }}">
                                        <div
                                            class="text-[10px] uppercase font-bold {{ $badgeHeader }} py-0.5 tracking-wider">
                                            {{ $eventMonth }}</div>
                                        <div class="text-base font-black py-0.5">{{ $eventDay }}</div>
                                    </div>
                                    <!-- Event Description text -->
                                    <div class="flex-1">
                                        <h4
                                            class="text-xs font-bold text-gray-900 {{ $textHover }} transition-colors">
                                            <a
                                                href="{{ url('/announcements/' . $event->id) }}">{{ Str::limit($event->title, 70) }}</a>
                                        </h4>
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            <i class="fa fa-clock text-[10px]"></i>
                                            @if (!empty($event->from_date) && !empty($event->end_date) && $event->from_date === $event->end_date)
                                                Single Day Event
                                            @else
                                                Scheduled Event
                                            @endif
                                        </p>

                                        @if ($event->content_value)
                                            <div class="mt-1">
                                                {{-- Check directly using database content_type column --}}
                                                @if ($event->content_type === 'text')
                                                    <p class="text-[11px] text-gray-600 leading-relaxed">
                                                        {{ Str::limit($event->content_value, 100) }}</p>
                                                @else
                                                    <a href="{{ url($event->content_value) }}" target="_blank"
                                                        class="inline-flex items-center gap-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                                        <i class="fa fa-download text-[10px]"></i> Click Here to
                                                        View/Download
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 italic py-4">No upcoming events scheduled right now.
                                </p>
                            @endforelse
                        </div>
                    </div>


                </div>


                <!-- COLUMN 3: NOTICE BOARD -->
                <div
                    class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs h-full min-h-[380px] flex flex-col justify-between">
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
                                    } catch (\Exception $e) {
                                        $noticeDisplayDate = $noticeDateText;
                                    }

                                    $borderColor = 'border-orange-500';
                                    $noticeHover = 'hover:text-orange-500';

                                    if ($index === 1) {
                                        $borderColor = 'border-blue-500';
                                        $noticeHover = 'hover:text-blue-500';
                                    } elseif ($index >= 2) {
                                        $borderColor = 'border-green-500';
                                        $noticeHover = 'hover:text-green-500';
                                    }
                                @endphp

                                <div class="p-2.5 bg-gray-50 rounded border-l-4 {{ $borderColor }} relative">
                                    <span class="text-[10px] font-bold text-gray-400 block">Posted:
                                        {{ $noticeDisplayDate }}</span>
                                    <a href="{{ url('/announcements/' . $notice->id) }}"
                                        class="text-xs font-bold text-gray-800 {{ $noticeHover }} hover:underline inline-block mt-0.5">
                                        {{ Str::limit($notice->title, 75) }}
                                    </a>

                                    @if ($index === 0)
                                        <span
                                            class="inline-block bg-red-100 text-red-600 text-[9px] font-extrabold px-1 py-0.2 rounded ml-1 animate-pulse">NEW</span>
                                    @endif

                                    @if ($notice->content_value)
                                        <div class="mt-1">
                                            {{-- Check directly using database content_type column --}}
                                            @if ($notice->content_type === 'text')
                                                <p class="text-[11px] text-gray-600 leading-relaxed">
                                                    {{ Str::limit($notice->content_value, 120) }}</p>
                                            @else
                                                <a href="{{ url($notice->content_value) }}" target="_blank"
                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                                    <i class="fa fa-file-download text-[10px]"></i> Click Here to
                                                    View/Download
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 italic py-4">No active notices found on the dashboard.
                                </p>
                            @endforelse
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </section>
    <section class="py-16 bg-white font-sans {{ count($albums) > 0 ? '' : 'hidden' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="mb-10 border-b-2 border-emerald-800 pb-3 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2">
                <div>
                    <h2
                        class="text-xl md:text-2xl font-black text-emerald-950 uppercase tracking-tight flex items-center gap-2">
                        <i class="fa fa-images text-red-700"></i> School Photo Gallery
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Glimpses of various school events, functions, and annual
                        celebrations.</p>
                </div>
                @if (count($albums) > 0)
                    <span
                        class="text-xs font-mono bg-emerald-50 text-emerald-900 px-3 py-1 rounded-full border border-emerald-100 font-bold shadow-xs">
                        Total Albums: {{ count($albums) }}
                    </span>
                @endif
            </div>

            @if (count($albums) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($albums as $album)
                        @php
                            // Pehli photo ko cover image banayenge, fallback placeholder ke sath
                            $coverPhoto =
                                count($album->photos) > 0
                                    ? asset($album->photos->first()->file_path)
                                    : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80';
                            $albumDate = date('d M, Y', strtotime($album->event_date));
                        @endphp

                        <div
                            class="group bg-white rounded-2xl border border-gray-200/70 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden">

                            <div class="relative aspect-video bg-gray-100 overflow-hidden">
                                <img src="{{ $coverPhoto }}" alt="{{ $album->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy">

                                <div
                                    class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent p-4 flex justify-between items-end">
                                    <span
                                        class="text-[10px] font-mono font-bold text-white bg-red-700/90 backdrop-blur-xs px-2.5 py-1 rounded shadow-sm uppercase tracking-wider flex items-center gap-1">
                                        <i class="fa fa-calendar-alt"></i> {{ $albumDate }}
                                    </span>
                                    <span
                                        class="text-[10px] font-bold text-emerald-950 bg-white px-2 py-1 rounded shadow-sm">
                                        {{ count($album->photos) }} Photos
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 flex flex-col flex-1 justify-between space-y-4">
                                <div class="space-y-2">
                                    <h3
                                        class="text-base font-extrabold text-emerald-950 leading-snug group-hover:text-red-700 transition-colors line-clamp-1">
                                        {{ $album->name }}
                                    </h3>
                                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">
                                        {{ $album->description ?? 'No detailed description available for this particular school event or function.' }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-gray-100">
                                    <a href="{{ url('/album') }}/{{ $album->id }}/{{ last(request()->segments()) }}"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-900 hover:bg-emerald-950 text-white text-xs font-bold rounded-xl shadow-xs transition-colors tracking-wide">
                                        <i class="fa fa-folder-open text-xs"></i> View Album Photos
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="text-center py-16 border border-dashed border-gray-300 rounded-2xl max-w-md mx-auto my-6 text-gray-500 bg-gray-50/50">
                    <i class="fa fa-folder-open text-4xl mb-3 text-gray-300 block"></i>
                    <p class="text-sm font-bold text-emerald-950">No school albums listed at the moment.</p>
                    <p class="text-xs text-gray-400 mt-1">Please check back later for updates.</p>
                </div>
            @endif

        </div>
    </section>

    <section class="py-16 bg-slate-50 text-slate-900 antialiased">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="relative mb-12 pb-4 border-b border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
                <div class="space-y-2">
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold tracking-wider uppercase border border-emerald-100 shadow-inner">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                        Campus Media Hub
                    </div>
                    <h2 class="text-xl md:text-2xl font-black text-emerald-950 uppercase tracking-tight">
                        {{ $school->name ?? 'Our Campus' }} <span class="font-light text-slate-500">Video
                            Gallery</span>
                    </h2>
                    <p class="text-xs text-slate-500 max-w-xl leading-relaxed">
                        Explore active institutional highlights, visual event coverage, and academic archives managed
                        directly by our administration.
                    </p>
                </div>

                <div
                    class="flex items-center gap-2 px-4 py-2 bg-white rounded-xl border border-slate-200/80 shadow-xs text-xs font-mono text-slate-500">
                    <i class="fa-solid fa-video text-red-700"></i>
                    Total Records: <span class="font-bold text-slate-900">{{ $videos->count() }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($videos as $video)
                    @php
                        $isLocalFile = !Str::startsWith($video->video_url, ['http://', 'https://']);
                    @endphp

                    <div
                        class="group bg-white rounded-2xl border border-slate-200/60 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden">

                        <div
                            class="relative aspect-video bg-slate-950 overflow-hidden flex items-center justify-center">
                            @if ($isLocalFile)
                                <video src="{{ asset($video->video_url) }}" controls
                                    class="w-full h-full object-cover z-10" preload="metadata"></video>
                            @else
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-emerald-950 to-slate-950 flex flex-col justify-center items-center p-6 text-center transition-all duration-300 group-hover:scale-105">
                                    <div
                                        class="absolute inset-0 opacity-5 font-mono text-[8px] text-white overflow-hidden pointer-events-none select-none p-2">
                                        CAMPUS_STREAM_TRACKER_ACTIVE_{{ $video->id }}
                                    </div>

                                    <button type="button"
                                        onclick="playOnlineVideo('{{ $video->video_url }}', '{{ addslashes($video->title) }}')"
                                        class="w-12 h-12 rounded-full bg-white text-emerald-900 flex items-center justify-center shadow-md group-hover:bg-red-700 group-hover:text-white transform group-hover:scale-110 transition-all duration-300 z-20 cursor-pointer">
                                        <i class="fa-solid fa-play text-lg ml-1"></i>
                                    </button>

                                    <span
                                        class="z-20 text-[9px] font-mono tracking-widest uppercase text-white/60 mt-3 px-2 py-0.5 bg-white/10 backdrop-blur-xs rounded border border-white/5">
                                        ⚡ Click to Stream
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex flex-col flex-1 justify-between bg-white space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    @if ($isLocalFile)
                                        <span
                                            class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                            <i class="fa-solid fa-hard-drive"></i> Internal Storage
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 text-[10px] font-bold text-red-700 bg-red-50 px-2 py-0.5 rounded border border-red-100">
                                            <i class="fa-solid fa-globe"></i> YouTube / External
                                        </span>
                                    @endif

                                    <span class="text-[10px] font-mono text-slate-400">ID:
                                        #00{{ $video->id }}</span>
                                </div>

                                <h3
                                    class="font-bold text-emerald-950 text-sm md:text-base line-clamp-2 leading-snug group-hover:text-red-700 transition-colors duration-200">
                                    {{ $video->title }}
                                </h3>
                            </div>

                            <div
                                class="flex items-center justify-between pt-3 border-t border-slate-100 text-[10px] font-medium text-slate-500">
                                <span class="flex items-center gap-1 text-slate-400">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Verified Upload
                                </span>
                                <span class="font-mono text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ \Carbon\Carbon::parse($video->created_at)->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300 shadow-inner">
                        <i class="fa-solid fa-video-slash text-3xl text-slate-300 mb-2 block"></i>
                        <h4 class="text-slate-800 font-bold text-sm">No Video Stream Available</h4>
                        <p class="text-slate-400 text-xs mt-1 max-w-xs mx-auto">
                            No video streams are currently published for this school node.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <div id="videoModalOverlay"
        class="fixed inset-0 bg-black/90 z-[999] hidden flex-col items-center justify-center p-4 backdrop-blur-xs transition-all duration-300">
        <div
            class="w-full max-w-4xl bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-slate-800 relative">

            <div class="p-4 bg-slate-950 flex items-center justify-between text-white border-b border-slate-800">
                <h4 id="modalVideoTitle" class="text-xs md:text-sm font-bold truncate pr-4 text-slate-200">Streaming
                    Media Content</h4>
                <button type="button" onclick="closeOnlineVideo()"
                    class="text-slate-400 hover:text-white transition-colors p-1 text-sm focus:outline-none">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="relative aspect-video w-full bg-black">
                <div id="modalVideoPlayerContainer" class="w-full h-full">
                </div>
            </div>
        </div>
    </div>

    <script>
        function playOnlineVideo(url, title) {
            const modal = document.getElementById('videoModalOverlay');
            const titleContainer = document.getElementById('modalVideoTitle');
            const playerContainer = document.getElementById('modalVideoPlayerContainer');

            titleContainer.innerText = title;
            playerContainer.innerHTML = ''; // Box flush clean

            let embedHtml = '';

            if (url.includes('youtube.com') || url.includes('youtu.be')) {
                // YouTube Handler engine
                let videoId = '';
                if (url.includes('youtube.com/watch?v=')) {
                    videoId = url.split('v=')[1].split('&')[0];
                } else if (url.includes('youtu.be/')) {
                    videoId = url.split('youtu.be/')[1].split('?')[0];
                } else if (url.includes('youtube.com/embed/')) {
                    videoId = url.split('youtube.com/embed/')[1].split('?')[0];
                }
                embedHtml =
                    `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                // Generic dynamic cloud stream element or external raw video fallback
                embedHtml = `<video src="${url}" autoplay controls class="w-full h-full object-contain"></video>`;
            }

            playerContainer.innerHTML = embedHtml;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; // Stop background content scrolls
        }

        function closeOnlineVideo() {
            const modal = document.getElementById('videoModalOverlay');
            const playerContainer = document.getElementById('modalVideoPlayerContainer');

            playerContainer.innerHTML = ''; // Immediately stop audio streams
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto'; // Reset standard viewport scrolling
        }
    </script>


    <footer class="bg-emerald-950 text-white/90 text-sm border-t-4 border-red-700">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-5 space-y-4">
                <h4 class="text-base font-extrabold uppercase tracking-wider text-yellow-400">Contact Us</h4>
                <div class="w-8 h-0.5 bg-red-700 rounded"></div>
                <ul class="space-y-3 text-xs font-medium text-gray-300">
                    <li class="flex items-start space-x-3">
                        <i class="fa-solid fa-location-dot mt-0.5 text-red-500 text-sm"></i>
                        <span>Army Public School Jhansi,<br>Jhansi Cantt, Uttar Pradesh - 284001</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-phone text-emerald-400"></i>
                        <span>+91-XXXX-XXXXXX</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fa-solid fa-envelope text-emerald-400"></i>
                        <span>apsjhansi@gmail.com</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-7 w-full">
                <div
                    class="bg-emerald-900 border border-emerald-800 rounded-xl p-2 shadow-2xl h-44 relative overflow-hidden flex items-center justify-center">
                    <div
                        class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1.5px,transparent_1.5px)] [background-size:20px_20px]">
                    </div>
                    <div class="text-center z-10 space-y-1">
                        <i class="fa-solid fa-map-location-dot text-4xl text-yellow-400 mb-1"></i>
                        <p class="text-xs font-bold uppercase tracking-wider">Interactive Map Location Area</p>
                        <p class="text-[10px] text-emerald-300 font-medium">Jhansi Cantonment Region View</p>
                    </div>
                </div>
            </div>

        </div>

        <div
            class="bg-emerald-950/80 border-t border-emerald-900/60 py-4 text-center text-xs font-semibold text-gray-400 tracking-wide">
            &copy; 2026 Army Public School Jhansi. All Rights Reserved.
        </div>
    </footer>

</body>

</html>
