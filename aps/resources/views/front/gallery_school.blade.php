<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $album->name }} | Photo Gallery</title>
  
  <!-- Production Scripts & Styling Asset Libraries Loaded -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  
  <style>
    :root { --primary: #F97316; --secondary: #0EA5E9; --accent: #8B5CF6; --green: #22C55E; --yellow: #FBBF24; --dark: #0F172A; --light: #F8FAFC; }
    * { scroll-behavior: smooth; }
    body { font-family: 'Nunito', sans-serif; background: #F8FAFC; overflow-x: hidden; }
    h1,h2,h3,h4 { font-family: 'Baloo 2', cursive; }
    .navbar { backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }
    .btn-primary { background: linear-gradient(135deg, #F97316, #EA580C); color: white; border-radius: 50px; padding: 14px 32px; font-weight: 700; font-size: 16px; transition: all 0.3s; box-shadow: 0 4px 20px rgba(249,115,22,0.4); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(249,115,22,0.5); }
    #mobile-menu { display: none; } #mobile-menu.open { display: block; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen pt-20">

<!-- ===================== DYNAMIC NAVBAR (CRASH PROOF FIXED) ===================== -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16">
      
      <!-- Logo Branding Area -->
      <div class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#8B5CF6)">
          <span class="text-white font-black text-sm">EI</span>
        </div>
        <span class="text-xl font-black" style="font-family:'Baloo 2',cursive">
          <span style="color:#F97316">Emo</span><span style="color:#0F172A">intel</span>
        </span>
      </div>

      <!-- Desktop Nav Menu Loop (Safe Checks Built-in) -->
      <div class="hidden lg:flex items-center gap-1">
        <a href="{{ url('/') }}" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Home</a>

        @if(isset($menuTree) && is_iterable($menuTree))
          @foreach($menuTree as $menu)
            @php
              $hasSubmenus = isset($menu['submenus']) && (is_array($menu['submenus']) || $menu['submenus'] instanceof \Countable) && count($menu['submenus']) > 0;
            @endphp

            @if($hasSubmenus)
              <div class="relative group">
                <button class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 flex items-center gap-1 transition-colors cursor-pointer">
                  {{ $menu['name'] }} <i class="fa fa-chevron-down text-xs mt-0.5"></i>
                </button>
                <div class="absolute top-full left-0 bg-white rounded-xl shadow-xl py-2 w-48 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto border border-gray-100">
                  @foreach($menu['submenus'] as $sub)
                    <a href="{{ url('front.submenu.show', $sub['id']) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                      {{ $sub['name'] }}
                    </a>
                  @endforeach
                </div>
              </div>
            @else
              <a href="{{ url('/#cat-' . $menu['id']) }}" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">
                {{ $menu['name'] }}
              </a>
            @endif
          @endforeach
        @endif

        <a href="{{url('/contact')}}/{{$schoolId??1}}" class="px-3 py-2 text-sm font-bold text-gray-800 hover:text-orange-500 transition-colors">Contact</a>
      </div>

      <!-- Right CTA Buttons -->
      <div class="hidden lg:flex items-center gap-3">
        <a href="#" class="text-sm font-bold text-gray-700 hover:text-orange-500 transition-colors">Login</a>
        <a href="#" class="btn-primary text-sm py-2.5 px-5">Enroll Now</a>
      </div>

      <!-- Mobile Menu Button -->
      <button onclick="document.getElementById('mobile-menu').classList.toggle('open')" class="lg:hidden p-2 text-gray-700">
        <i class="fa fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Drawer (Safe Mode) -->
  <div id="mobile-menu" class="lg:hidden bg-white border-t border-gray-100 px-4 pb-4">
    <div class="flex flex-col gap-2 pt-3">
      <a href="{{ url('/') }}" class="py-2 font-bold text-gray-800 border-b border-gray-100">Home</a>
      
      @if(isset($menuTree) && is_iterable($menuTree))
        @foreach($menuTree as $menu)
          @php
            $hasMobileSubmenus = isset($menu['submenus']) && (is_array($menu['submenus']) || $menu['submenus'] instanceof \Countable) && count($menu['submenus']) > 0;
          @endphp

          @if($hasMobileSubmenus)
            <div class="border-b border-gray-100 py-2">
              <span class="font-bold text-gray-400 text-xs uppercase block mb-1">{{ $menu['name'] }}</span>
              <div class="pl-3 flex flex-col gap-1.5">
                @foreach($menu['submenus'] as $sub)
                  <a href="{{ url('front.submenu.show', $sub['id']) }}" class="text-sm font-bold text-gray-700 hover:text-orange-500">{{ $sub['name'] }}</a>
                @endforeach
              </div>
            </div>
          @else
            <a href="{{ url('/#cat-' . $menu['id']) }}" class="py-2 font-bold text-gray-800 border-b border-gray-100">{{ $menu['name'] }}</a>
          @endif
        @endforeach
      @endif
      
      <a href="#" class="btn-primary text-center mt-2">Enroll Now</a>
    </div>
  </div>
</nav>

<!-- ===================== ALBUM IMAGES INNER GALLERY PAGE ===================== -->
<section class="py-12 bg-white min-h-screen mt-4">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

      <!-- Dynamic Header Section -->
      <div class="mb-10 border-b-2 border-orange-500 pb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div>
              <a href="{{ url('/') }}/school/city/{{$album->school_id??0}}/{{last(request()->segments())}}" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-500 hover:text-orange-600 transition-colors uppercase tracking-wider mb-2">
                  <i class="fa fa-arrow-left"></i> Back to All Albums
              </a>
              <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                  {{ $album->name }}
              </h1>
              <div class="flex flex-wrap items-center gap-4 mt-2 text-xs text-gray-500 font-semibold">
                  <span><i class="fa fa-calendar-alt text-orange-500 mr-1"></i> Date: {{ date('d F, Y', strtotime($album->event_date)) }}</span>
                  <span><i class="fa fa-images text-orange-500 mr-1"></i> Total: {{ isset($photos) ? count($photos) : 0 }} Images</span>
              </div>
          </div>
      </div>

      @if(!empty($album->description))
          <div class="mb-8 p-4 bg-gray-50 border-l-4 border-orange-500 text-sm text-gray-700 rounded-r-md leading-relaxed">
              {{ $album->description }}
          </div>
      @endif

      <!-- Images Grid Layout (Uncropped object-contain style) -->
      @if(isset($photos) && count($photos) > 0)
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
              @foreach($photos as $index => $photo)
                  @php $imageUrl = asset($photo->file_path); @endphp
                  
                  <div class="group bg-gray-50 border border-gray-200 rounded-lg overflow-hidden shadow-2xs hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                      <div class="w-full h-[220px] p-3 flex items-center justify-center bg-gray-50 overflow-hidden relative">
                          <img src="{{ $imageUrl }}" 
                               alt="Gallery Asset #{{ $index + 1 }}" 
                               class="max-w-full max-h-full object-contain rounded-sm select-none transition-transform duration-300 group-hover:scale-105"
                               loading="lazy">

                          <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300 cursor-pointer"
                               onclick="openLightbox('{{ $imageUrl }}', {{ $index }})">
                              <span class="w-10 h-10 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-md transform translate-y-2 group-hover:translate-y-0 transition-transform">
                                  <i class="fa fa-magnifying-glass-plus text-sm"></i>
                              </span>
                          </div>
                      </div>

                      <div class="bg-white px-3 py-2 border-t border-gray-100 text-[11px] font-bold text-gray-400 flex items-center justify-between">
                          <span>IMAGE #{{ $index + 1 }}</span>
                          <button type="button" onclick="openLightbox('{{ $imageUrl }}', {{ $index }})" class="text-orange-500 hover:text-orange-600 text-[10px] uppercase tracking-wider">
                              Full Screen <i class="fa fa-expand ml-0.5"></i>
                          </button>
                      </div>
                  </div>
              @endforeach
          </div>
      @else
          <div class="text-center py-16 border border-dashed border-gray-300 rounded-xl max-w-sm mx-auto my-12 bg-gray-50/50 p-6">
              <span class="text-4xl block mb-3">🖼️</span>
              <h3 class="text-sm font-bold text-gray-700">No Images Found</h3>
              <p class="text-xs text-gray-400 mt-1.5">There are no image files inside this specific album folder yet.</p>
          </div>
      @endif

  </div>
</section>

<!-- ===================== LIGHTBOX MODAL CAPTURE ===================== -->
<div id="gallery-lightbox" class="fixed inset-0 z-50 bg-black/95 backdrop-blur-md hidden opacity-0 transition-opacity duration-300 flex flex-col justify-between p-4 select-none">
  <div class="w-full flex items-center justify-between text-white py-2 px-4">
      <span id="lightbox-counter" class="text-xs font-bold tracking-wider opacity-70">IMAGE 1 OF 10</span>
      <button type="button" onclick="closeLightbox()" class="w-10 h-10 bg-white/10 hover:bg-orange-500 rounded-full flex items-center justify-center transition-colors text-sm">
          <i class="fa fa-times"></i>
      </button>
  </div>

  <div class="w-full flex-1 flex items-center justify-between relative px-2 sm:px-12">
      <button type="button" onclick="navigateLightbox(-1)" class="absolute left-2 sm:left-4 z-20 w-11 h-11 bg-white/10 hover:bg-orange-500 text-white rounded-full flex items-center justify-center transition-all">
          <i class="fa fa-chevron-left text-xs"></i>
      </button>

      <div class="w-full h-full max-h-[75vh] flex items-center justify-center p-2">
          <img id="lightbox-target-img" src="" alt="Lightbox Zoom" class="max-w-full max-h-full object-contain rounded shadow-2xl">
      </div>

      <button type="button" onclick="navigateLightbox(1)" class="absolute right-2 sm:right-4 z-20 w-11 h-11 bg-white/10 hover:bg-orange-500 text-white rounded-full flex items-center justify-center transition-all">
          <i class="fa fa-chevron-right text-xs"></i>
      </button>
  </div>

  <div class="w-full text-center text-white/60 text-xs font-semibold py-4 uppercase tracking-widest">
      <span class="border border-white/20 rounded px-2.5 py-1 bg-black/40">View Mode</span>
  </div>
</div>

<!-- ===================== JS ENGINE CONTROLLER ===================== -->
<script>
  const photosListArray = @json($photos ?? []);
  let currentPhotoIndex = 0;
  
  const lightboxElement = document.getElementById('gallery-lightbox');
  const targetImgNode = document.getElementById('lightbox-target-img');
  const counterTextNode = document.getElementById('lightbox-counter');

  function openLightbox(srcString, arrayIndexPosition) {
      currentPhotoIndex = parseInt(arrayIndexPosition);
      updateLightboxViewContent();
      lightboxElement.classList.remove('hidden');
      setTimeout(() => { lightboxElement.classList.remove('opacity-0'); }, 10);
      document.body.classList.add('overflow-hidden');
  }

  function closeLightbox() {
      lightboxElement.classList.add('opacity-0');
      setTimeout(() => { lightboxElement.classList.add('hidden'); }, 300);
      document.body.classList.remove('overflow-hidden');
  }

  function navigateLightbox(directionPointer) {
      let totalRecordsCount = photosListArray.length;
      if (totalRecordsCount <= 1) return;

      let nextIndex = currentPhotoIndex + parseInt(directionPointer);
      if (nextIndex >= totalRecordsCount) currentPhotoIndex = 0;
      else if (nextIndex < 0) currentPhotoIndex = totalRecordsCount - 1;
      else currentPhotoIndex = nextIndex;

      updateLightboxViewContent();
  }

  function updateLightboxViewContent() {
      if (!photosListArray || photosListArray.length === 0) return;
      const currentRecordObj = photosListArray[currentPhotoIndex];
      let resolvedTargetUrl = currentRecordObj.file_path;
      if (!resolvedTargetUrl.startsWith('http://') && !resolvedTargetUrl.startsWith('https://')) {
          resolvedTargetUrl = window.location.origin + '/' + resolvedTargetUrl.replace(/^\/+/, '');
      }
      targetImgNode.src = resolvedTargetUrl;
      counterTextNode.innerText = `IMAGE ${currentPhotoIndex + 1} OF ${photosListArray.length}`;
  }

  document.addEventListener('keydown', (e) => {
      if (!lightboxElement.classList.contains('hidden')) {
          if (e.key === 'Escape') closeLightbox();
          if (e.key === 'ArrowRight') navigateLightbox(1);
          if (e.key === 'ArrowLeft') navigateLightbox(-1);
      }
  });
</script>

</body>
</html>