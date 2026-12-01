<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Banner Manager | EmoIntel ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { ink: '#0d0f14', 'ink-3': '#7a7e8c', surface: '#f7f6f3', accent: '#2a5cff' } } } }
    </script>
</head>
<body class="bg-surface text-ink font-sans">
    <div class="flex min-h-screen">
        <aside class="w-[260px] bg-ink text-white hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 border-b border-white/10 font-serif text-2xl italic">EmoIntel</div>
            <nav class="p-4 space-y-2">
                @include('admin.layout.navbar')
                
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <header class="mb-10"><h1 class="font-serif text-4xl">Banner Manager</h1></header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Upload Form -->
                <div class="lg:col-span-4 bg-white p-6 rounded-[24px] border border-gray-200 h-fit">
                    <h2 class="text-sm font-bold uppercase mb-4 text-ink-3">Upload New Banner</h2>
                    <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <select name="school_id" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface font-bold text-sm outline-none">
                            <option value="">-- Select School --</option>
                            @foreach($schools as $s)<option value="{{$s->id}}">{{$s->name}}</option>@endforeach
                        </select>
                        <input type="text" name="title" placeholder="Banner Title" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none">
                        <textarea name="content" placeholder="Content" class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none"></textarea>
                        <input type="file" name="banner_image" required class="block w-full text-xs text-gray-500">
                        <button type="submit" class="w-full py-4 bg-ink text-white rounded-xl font-bold">Save Banner</button>
                    </form>
                </div>

                <!-- Filter & Table -->
                <div class="lg:col-span-8">
                    <div class="mb-6 bg-white p-4 rounded-2xl border border-gray-200">
                        <form method="GET" action="{{ route('admin.banner.index') }}" id="filterForm">
                            <label class="text-xs font-bold text-ink-3 uppercase">Filter by School</label>
                            <select name="school_id" onchange="this.form.submit()" class="w-full mt-2 p-3 rounded-xl border border-gray-200 bg-surface font-bold text-sm outline-none cursor-pointer">
                                <option value="">-- Select a School to View Banners --</option>
                                @foreach($schools as $s)
                                    <option value="{{$s->id}}" {{ request('school_id') == $s->id ? 'selected' : '' }}>{{$s->name}}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="bg-white rounded-[24px] border border-gray-200 shadow-sm overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b text-[10px] uppercase font-bold text-ink-3">
                                <tr><th class="px-6 py-4 text-left">Banner</th><th class="px-6 py-4 text-left">Details</th><th class="px-6 py-4 text-center">Status</th><th class="px-6 py-4 text-right">Action</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($banners as $b)
                                <tr>
                                    <td class="px-6 py-4"><img src="{{ asset($b->image_path) }}" class="w-16 h-10 rounded-lg object-cover"></td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-sm">{{ $b->title }}</div>
                                        <div class="text-xs text-ink-3">{{ $b->content }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $b->status ? 'bg-green-100' : 'bg-red-100' }}">{{ $b->status ? 'ACTIVE' : 'HIDDEN' }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <form action="{{ route('admin.banner.toggle', $b->id) }}" method="POST">@csrf <button class="p-2 bg-gray-100 rounded-lg"><i data-lucide="eye" class="w-4 h-4"></i></button></form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-ink-3">Select a school to see data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>