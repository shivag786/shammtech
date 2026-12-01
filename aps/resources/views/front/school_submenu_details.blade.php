<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $submenu->title ?? 'Details' }} - Army Public School Jhansi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <div class="bg-emerald-950 text-white text-xs py-2 px-4 md:px-8 flex justify-between items-center shadow-inner">
        <div class="flex items-center space-x-4">
            <span><i class="fa-solid fa-phone mr-1 text-emerald-400"></i> +91-XXXX-XXXXXX</span>
            <span class="hidden sm:inline">|</span>
            <span><i class="fa-solid fa-envelope mr-1 text-emerald-400"></i> apsjhansi@gmail.com</span>
            <span class="hidden sm:inline">|</span>
            <span class="hidden md:inline"><i class="fa-solid fa-location-dot mr-1 text-emerald-400"></i> Jhansi, UP</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="#" class="hover:text-emerald-300 transition-colors">CBSE</a>
            <span>|</span>
            <a href="#" class="hover:text-emerald-300 transition-colors">AWES</a>
        </div>
    </div>

    <header class="bg-white sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center relative">

            <div class="flex items-center min-w-max">
                <div>
                    <h1 class="text-emerald-900 font-extrabold text-base md:text-xl tracking-wide uppercase leading-tight">Army Public School</h1>
                    <p class="text-xs text-red-700 font-bold uppercase tracking-widest">Jhansi</p>
                </div>
            </div>

            <nav class="hidden lg:flex items-center justify-center space-x-6 text-sm font-semibold text-emerald-950 absolute left-1/2 transform -translate-x-1/2 z-10 w-auto">
                <a href="{{ url('/') }}/school/{{$school->city}}/{{ $school->id }}/{{ isset($school) ? Str::slug($school->name) : 'aps-jhansi' }}" class="hover:text-red-700 transition-colors pb-1">Home</a>

                @foreach($menuTree as $menu)
                    @if(!empty($menu['submenus']))
                        <div class="relative group py-1">
                            <button class="hover:text-red-700 transition-colors flex items-center space-x-1 focus:outline-none">
                                <span class="capitalize whitespace-nowrap">{{ $menu['name'] }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] group-hover:rotate-180 transition-transform duration-200"></i>
                            </button>

                            <div class="absolute left-1/2 transform -translate-x-1/2 top-full mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-1">
                                @foreach($menu['submenus'] as $sub)
                                    <a href="{{ route('front.submenu.show', $sub['id']) }}/{{ isset($school) ? Str::slug($school->name) : 'aps-jhansi' }}" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-950 transition-colors capitalize">
                                        {{ $sub['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="#" class="hover:text-red-700 transition-colors pb-1 capitalize whitespace-nowrap">
                            {{ $menu['name'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center space-x-4">
                <img src="https://www.apsjhansi.com/Website/images/headerlogo.png" alt="APS Jhansi Logo" class="h-12 md:h-14 w-auto object-contain">
                <button class="lg:hidden p-2 text-emerald-950 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>

        </div>
    </header>

    <main class="flex-grow">

        <section class="bg-gradient-to-r from-emerald-950 to-emerald-900 text-white py-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <h2 class="text-2xl md:text-4xl font-black tracking-tight capitalize mb-2">
                    {{ $submenu->title ?? '' }}
                </h2>
                <div class="flex items-center space-x-2 text-xs font-semibold text-emerald-300 uppercase tracking-wider">
                    <a href="{{ url('/') }}" class="hover:text-white transition-colors">Home</a>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-gray-300">Details</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-white capitalize">{{ $submenu->title ?? '' }}</span>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-8 bg-white p-6 md:p-8 rounded-2xl border border-gray-200/80 shadow-sm space-y-8">

                    @if(!empty($submenu->content))
                        <div class="prose max-w-none text-gray-600 leading-relaxed text-sm md:text-base space-y-4">
                            {!! $submenu->content !!}
                        </div>
                    @endif

                    @if(!empty($submenu->image_path))
                        <div class="space-y-2">
                            <span class="text-[11px] font-bold tracking-widest text-emerald-900 uppercase block"><i class="fa-regular fa-image mr-1"></i> Associated Media</span>
                            <div class="w-full rounded-xl overflow-hidden shadow-md border border-gray-100">
                                <img src="{{ asset($submenu->image_path) }}" alt="{{ $submenu->title ?? 'Image Content' }}" class="w-full h-auto object-contain max-h-[550px] mx-auto bg-gray-50">
                            </div>
                        </div>
                    @endif

                    @if(!empty($submenu->pdf_path))
                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <div class="flex flex-wrap items-center justify-between gap-4 bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-red-100 text-red-700 rounded-lg flex items-center justify-center text-lg shadow-sm">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-emerald-950">Official Circular / Document</p>
                                        <p class="text-[10px] text-gray-500">Scroll inside the window below or use the download button</p>
                                    </div>
                                </div>
                                <a href="{{ asset($submenu->pdf_path) }}" target="_blank" class="bg-red-700 hover:bg-red-800 text-white font-bold text-xs px-4 py-2.5 rounded shadow transition-all flex items-center space-x-2 uppercase tracking-wider">
                                    <i class="fa-solid fa-up-right-from-square"></i>
                                    <span>Open In New Tab</span>
                                </a>
                            </div>

                            <div class="w-full h-[600px] rounded-xl overflow-hidden shadow-inner border border-gray-200">
                                <iframe src="{{ asset($submenu->pdf_path) }}" class="w-full h-full border-none" type="application/pdf">
                                    <p class="text-xs text-center p-4">Your browser doesn't support built-in PDFs. <a href="{{ asset($submenu->pdf_path) }}" class="text-red-700 underline font-bold">Click here to download</a>.</p>
                                </iframe>
                            </div>
                        </div>
                    @endif

                </div>

                <div class="lg:col-span-4 space-y-6">

                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200/80 shadow-sm">
                        <h4 class="text-sm font-extrabold text-emerald-950 mb-4 pb-2 border-b-2 border-red-700 flex items-center justify-between">
                            <span>Important Links</span>
                            <i class="fa-solid fa-link text-red-700 text-xs"></i>
                        </h4>
                        <ul class="space-y-3 text-xs font-medium text-gray-700">
                            <li class="flex items-center space-x-2 bg-white p-2 rounded shadow-sm border border-gray-100 hover:text-emerald-950 transition-colors">
                                <i class="fa-solid fa-circle-chevron-right text-emerald-600"></i>
                                <a href="#">Academic Calendar</a>
                            </li>
                            <li class="flex items-center space-x-2 bg-white p-2 rounded shadow-sm border border-gray-100 hover:text-emerald-950 transition-colors">
                                <i class="fa-solid fa-circle-chevron-right text-emerald-600"></i>
                                <a href="#">Admission Guidelines</a>
                            </li>
                            <li class="flex items-center space-x-2 bg-white p-2 rounded shadow-sm border border-gray-100 hover:text-emerald-950 transition-colors">
                                <i class="fa-solid fa-circle-chevron-right text-emerald-600"></i>
                                <a href="#">Fee Structure</a>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-emerald-900 text-white p-6 rounded-2xl relative overflow-hidden shadow-lg">
                        <div class="absolute -right-6 -bottom-6 opacity-10 text-9xl"><i class="fa-solid fa-shield-halved"></i></div>
                        <h5 class="font-extrabold text-base text-yellow-400 mb-1">Need Assistance?</h5>
                        <p class="text-xs text-emerald-200 mb-4">Contact school administration helpdesk for details.</p>
                        <div class="text-xs font-semibold space-y-2">
                            <p><i class="fa-solid fa-phone text-emerald-400 mr-2"></i> +91-XXXX-XXXXXX</p>
                            <p><i class="fa-solid fa-envelope text-emerald-400 mr-2"></i> apsjhansi@gmail.com</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </main>

    <footer class="bg-emerald-950 text-white/90 text-sm border-t-4 border-red-700 mt-auto">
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
                <div class="bg-emerald-900 border border-emerald-800 rounded-xl p-2 shadow-2xl h-44 relative overflow-hidden flex items-center justify-center">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1.5px,transparent_1.5px)] [background-size:20px_20px]"></div>
                    <div class="text-center z-10 space-y-1">
                        <i class="fa-solid fa-map-location-dot text-4xl text-yellow-400 mb-1"></i>
                        <p class="text-xs font-bold uppercase tracking-wider">Interactive Map Location Area</p>
                        <p class="text-[10px] text-emerald-300 font-medium">Jhansi Cantonment Region View</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="bg-emerald-950/80 border-t border-emerald-900/60 py-4 text-center text-xs font-semibold text-gray-400 tracking-wide">
            &copy; 2026 Army Public School Jhansi. All Rights Reserved.
        </div>
    </footer>

</body>
</html>
