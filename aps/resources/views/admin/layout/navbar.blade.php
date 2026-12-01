<div class="text-[10px] font-bold tracking-widest text-white/60 px-3 mt-4 mb-2 uppercase">Main Menu</div>
<a href="{{ url('/admin/dashboard') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all bg-white/10 text-white border border-white/5">
    <i data-lucide="layout-grid" class="w-4 h-4"></i> Dashboard
</a>

<a href="{{ route('admin.schools.index') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="school" class="w-4 h-4"></i> Schools Registry
</a>

<a href="#"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="book-marked" class="w-4 h-4"></i> Courses
</a>

<a href="{{ url('/admin/manage-categories') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="table" class="w-4 h-4"></i> Manage Category
</a>
<a href="{{ url('/admin/subcategory') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="table" class="w-4 h-4"></i> Manage Subcategory
</a>
<a href="{{url('/admin/menu-builder')}}" class="flex items-center gap-3 p-3 rounded-xl bg-white/10 text-white/60"><i data-lucide="settings-2" class="w-4 h-4 text-acscent"></i> Menu Config</a>
<a href="{{ route('admin.album.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="image" class="w-4 h-4"></i> Gallery Album
</a>
<a href="{{url('admin/banners')}}" class="flex items-center gap-3 p-3 rounded-xl bg-white/10 text-white/60"><i data-lucide="image" class="w-4 h-4"></i> Banner Manager</a>
<a href="{{ url('/admin/announcements') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="table" class="w-4 h-4"></i> Manage Announcements
</a>
<a href="{{ url('/admin/video-gallery') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="table" class="w-4 h-4"></i> Video Gallery
</a>
<div class="text-[10px] font-bold tracking-widest text-white/30 px-3 mt-6 mb-2 uppercase">Reports</div>

<a href="#"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl  transition-all text-white/60 hover:bg-white/10 hover:text-white">
    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Analytics
</a>
