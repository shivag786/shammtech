<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements | EmoIntel ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#0d0f14',
                        'ink-3': '#7a7e8c',
                        surface: '#f7f6f3',
                        accent: '#2a5cff'
                    },
                    fontFamily: {
                        sans: ['DM Sans'],
                        serif: ['Instrument Serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-surface text-ink font-sans">
    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="w-[260px] bg-ink text-white hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 border-b border-white/10 font-serif text-2xl italic">EmoIntel</div>
            <nav class="p-4 space-y-2">
                @include('admin.layout.navbar')
            </nav>
        </aside>

        <!-- MAIN WINDOW -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="font-serif text-4xl">Announcements</h1>
                    <p class="text-ink-3">Manage school notices, latest news, and upcoming events.</p>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- LEFT CONTENT: CONFIGURATION & INPUT PANEL -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- School Selector Widget -->
                    <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4 bg-ink text-white flex items-center gap-2">
                            <i data-lucide="school" class="w-4 h-4"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">1. Select School Scope</span>
                        </div>
                        <div class="p-4">
                            <form action="{{ route('admin.announcement.index') }}" method="GET" id="school-filter-form">
                                <select name="school_id" id="school_selector" required onchange="document.getElementById('school-filter-form').submit()"
                                    class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                    <option value="">-- Choose School --</option>
                                    @foreach ($schools as $school)
                                        <option value="{{ $school->id }}" @selected(isset($selected_school_id) && $selected_school_id == $school->id)>
                                            {{ $school->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>

                    <!-- Creation Form Component -->
                    <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm h-fit">
                        <form id="announcement-form" action="{{ route('admin.announcement.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            <!-- Hidden Linkage to School Identifier -->
                            <input type="hidden" name="school_id" value="{{ $selected_school_id ?? '' }}">

                            <div class="space-y-4">
                                <span class="text-[10px] font-bold text-accent tracking-widest uppercase block mb-1">New Entry Properties</span>

                                <!-- Category Selection -->
                                <div>
                                    <label class="text-[11px] font-bold text-ink-3 uppercase block mb-1">Category Type</label>
                                    <select name="type" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent">
                                        <option value="latest_news">Latest News</option>
                                        <option value="notice">Notice</option>
                                        <option value="upcoming_event">Upcoming Event</option>
                                    </select>
                                </div>

                                <!-- Announcement Heading -->
                                <div>
                                    <label class="text-[11px] font-bold text-ink-3 uppercase block mb-1">Announcement Title</label>
                                    <input type="text" name="title" placeholder="Enter title summary..." required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent">
                                </div>

                                <!-- Operational Schedule Intervals -->
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="text-[9px] font-bold text-ink-3 uppercase block mb-1">From</label>
                                        <input type="date" name="from_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-bold text-ink-3 uppercase block mb-1">End</label>
                                        <input type="date" name="end_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-bold text-ink-3 uppercase block mb-1">Show</label>
                                        <input type="date" name="show_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                                    </div>
                                </div>

                                <!-- Status Control -->
                                <div>
                                    <label class="text-[11px] font-bold text-ink-3 uppercase block mb-1">Visibility Status</label>
                                    <select name="status" class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>

                                <!-- Content Structural Switcher -->
                                <div>
                                    <label class="text-[11px] font-bold text-ink-3 uppercase block mb-1">Content Format</label>
                                    <select name="content_type" id="content_type_selector" onchange="toggleContentFields(this.value, 'create')"
                                        class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                        <option value="text">Plain Text Block</option>
                                        <option value="pdf">PDF Document Upload</option>
                                        <option value="image">Image Attachment (.webp)</option>
                                        <option value="link">External Web URL Link</option>
                                    </select>
                                </div>

                                <!-- DYNAMIC CONDITION CONTAINER -->
                                <div class="p-3 bg-surface/60 border border-gray-100 rounded-2xl">
                                    <div id="create_field_text" class="create-content-group">
                                        <textarea name="content_text" rows="3" placeholder="Type data description here..." class="w-full p-3 rounded-xl border border-gray-200 bg-white text-sm outline-none"></textarea>
                                    </div>
                                    <div id="create_field_pdf" class="create-content-group hidden">
                                        <input type="file" name="content_pdf" accept="application/pdf" class="block w-full text-xs text-gray-500">
                                    </div>
                                    <div id="create_field_image" class="create-content-group hidden">
                                        <input type="file" name="content_image" accept="image/*" class="block w-full text-xs text-gray-500">
                                    </div>
                                    <div id="create_field_link" class="create-content-group hidden">
                                        <input type="url" name="content_link" placeholder="https://example.com" class="w-full p-3 rounded-xl border border-gray-200 bg-white text-sm outline-none">
                                    </div>
                                </div>
                            </div>

                            @if(!$selected_school_id)
                                <div class="text-xs text-red-500 text-center font-medium">⚠️ Please select a school first to enable save operation.</div>
                            @endif
                            <button type="submit" @disabled(!$selected_school_id) class="w-full py-4 bg-ink text-white rounded-xl font-bold disabled:opacity-40 disabled:cursor-not-allowed transition-opacity">Save Announcement</button>
                        </form>
                    </div>
                </div>

                <!-- RIGHT CONTENT: THE DATA PRESENTATION MATRIX -->
                <div class="lg:col-span-8 bg-white rounded-[24px] border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left" id="announcementTable">
                        <thead class="bg-gray-50 border-b border-gray-100 text-[10px] uppercase font-bold text-ink-3">
                            <tr>
                                <th class="px-6 py-4">Announcement Meta</th>
                                <th class="px-6 py-4">Classification</th>
                                <th class="px-6 py-4">Resource Payload</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="announcement_table_body">
                            @forelse ($announcements as $ann)
                                <tr class="hover:bg-surface/50 transition-colors">
                                    <!-- Title and Date tracking data columns -->
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-sm text-ink max-w-[180px] truncate" title="{{ $ann->title }}">{{ $ann->title }}</div>
                                        <div class="text-[10px] text-ink-3 mt-0.5 flex items-center gap-1">
                                            <i data-lucide="calendar" class="w-3 h-3"></i>
                                            <span>Show: {{ \Carbon\Carbon::parse($ann->show_date)->format('d M, Y') }}</span>
                                        </div>
                                    </td>

                                    <!-- Category Badges aligned perfectly -->
                                    <td class="px-6 py-4">
                                        @if($ann->type === 'latest_news')
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-md">News</span>
                                        @elseif($ann->type === 'notice')
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-red-600 bg-red-50 border border-red-100 px-2 py-0.5 rounded-md">Notice</span>
                                        @else
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600 bg-purple-50 border border-purple-100 px-2 py-0.5 rounded-md">Upcomming Event</span>
                                        @endif
                                    </td>

                                    <!-- Payload Content Switch Matrix Rendering -->
                                    <td class="px-6 py-4">
                                        @if ($ann->content_type === 'image')
                                            <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 flex items-center justify-center">
                                                <img src="{{ url($ann->content_value) }}" class="w-full h-full object-cover">
                                            </div>
                                        @elseif($ann->content_type === 'pdf')
                                            <a href="{{ url($ann->content_value) }}" target="_blank" class="text-xs text-red-500 font-bold flex items-center gap-1 hover:underline">
                                                <i data-lucide="file-text" class="w-3 h-3"></i> PDF Link
                                            </a>
                                        @elseif($ann->content_type === 'link')
                                            <a href="{{ $ann->content_value }}" target="_blank" class="text-xs text-accent font-bold flex items-center gap-1 hover:underline">
                                                <i data-lucide="external-link" class="w-3 h-3"></i> External URL
                                            </a>
                                        @else
                                            <span class="text-xs text-ink-3 block max-w-[120px] truncate" title="{{ $ann->content_value }}">{{ $ann->content_value }}</span>
                                        @endif
                                    </td>

                                    <!-- Status mapping -->
                                    <td class="px-6 py-4">
                                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $ann->status === 'active' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($ann->status) }}
                                        </span>
                                    </td>

                                    <!-- Actions (Edit & Delete Buttons) -->
                                    <td class="px-6 py-4 text-right flex justify-end gap-2 items-center">
                                        <button onclick="openEditModal('{{ $ann->id }}', '{{ $ann->title }}', '{{ $ann->type }}', '{{ $ann->from_date }}', '{{ $ann->end_date }}', '{{ $ann->show_date }}', '{{ $ann->status }}', '{{ $ann->content_type }}', '{{ $ann->content_value }}')"
                                            class="p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </button>

                                        <form id="delete-form-{{ $ann->id }}" action="{{ route('admin.announcement.delete', $ann->id) }}" method="POST" class="m-0">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $ann->id }}')"
                                                class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center p-8 text-gray-400 font-medium italic">
                                        No announcements found. Please configure scope selection or enter items.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- MODERN SYSTEM EDIT MODAL -->
    <div id="editModal" class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[32px] p-8 max-h-[90vh] overflow-y-auto">
            <h2 class="font-serif text-2xl mb-6 italic">Edit Announcement</h2>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-ink-3 uppercase">Category Type</label>
                        <select name="type" id="edit_type" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none">
                            <option value="latest_news">Latest News</option>
                            <option value="notice">Notice</option>
                            <option value="upcoming_event">Upcoming Event</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-ink-3 uppercase">Visibility Status</label>
                        <select name="status" id="edit_status" class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Announcement Title</label>
                    <input type="text" name="title" id="edit_title" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none">
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">From Date</label>
                        <input type="date" name="from_date" id="edit_from_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">End Date</label>
                        <input type="date" name="end_date" id="edit_end_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">Show Date</label>
                        <input type="date" name="show_date" id="edit_show_date" required class="w-full p-2 rounded-xl border border-gray-200 bg-surface text-xs outline-none">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Content Format Blueprint</label>
                    <select name="content_type" id="edit_content_type" onchange="toggleContentFields(this.value, 'edit')" class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none">
                        <option value="text">Plain Text Block</option>
                        <option value="pdf">PDF Document Upload</option>
                        <option value="image">Image Attachment (.webp)</option>
                        <option value="link">External Web URL Link</option>
                    </select>
                </div>

                <!-- DYNAMIC EDIT VALUE SUB-BLOCK -->
                <div class="p-4 bg-surface rounded-2xl">
                    <div id="edit_field_text" class="edit-content-group">
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">Text Description</label>
                        <textarea name="content_text" id="edit_content_text" rows="3" class="w-full p-3 rounded-xl border border-gray-200 bg-white text-sm outline-none"></textarea>
                    </div>
                    <div id="edit_field_pdf" class="edit-content-group hidden">
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">Upload New PDF Asset (Optional)</label>
                        <input type="file" name="content_pdf" accept="application/pdf" class="block w-full text-xs text-gray-500 mt-1">
                        <div id="edit_pdf_preview" class="text-xs text-red-500 font-bold mt-2"></div>
                    </div>
                    <div id="edit_field_image" class="edit-content-group hidden">
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">Current Attached Graphic</label>
                        <div id="edit_image_preview" class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 my-2 flex items-center justify-center text-xs text-gray-400"></div>
                        <input type="file" name="content_image" accept="image/*" class="block w-full text-xs text-gray-500">
                    </div>
                    <div id="edit_field_link" class="edit-content-group hidden">
                        <label class="text-[10px] font-bold text-ink-3 uppercase block mb-1">Target Redirection Web Link</label>
                        <input type="url" name="content_link" id="edit_content_link" class="w-full p-3 rounded-xl border border-gray-200 bg-white text-sm outline-none">
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 bg-gray-100 rounded-xl font-bold text-sm">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-accent text-white rounded-xl font-bold text-sm">Update Block</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT INFRASTRUCTURE -->
    <script>
        // Smoothly display only the active selection parameters
        function toggleContentFields(formatValue, contextualPrefix) {
            document.querySelectorAll(`.${contextualPrefix}-content-group`).forEach(el => el.classList.add('hidden'));
            const targetingElement = document.getElementById(`${contextualPrefix}_field_${formatValue}`);
            if (targetingElement) {
                targetingElement.classList.remove('hidden');
            }
        }

        // Setup triggers for Modal window parameters mappings
        function openEditModal(id, title, type, fromDate, endDate, showDate, status, contentType, contentValue) {
            const modal = document.getElementById('editModal');

            document.getElementById('edit_title').value = title;
            document.getElementById('edit_type').value = type;
            document.getElementById('edit_from_date').value = fromDate;
            document.getElementById('edit_end_date').value = endDate;
            document.getElementById('edit_show_date').value = showDate;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_content_type').value = contentType;

            // Reset state fields inside sublayers
            document.getElementById('edit_content_text').value = '';
            document.getElementById('edit_content_link').value = '';
            document.getElementById('edit_image_preview').innerHTML = '<span>NA</span>';
            document.getElementById('edit_pdf_preview').innerText = '';

            // Handle conditions metrics
            if (contentType === 'text') {
                document.getElementById('edit_content_text').value = contentValue;
            } else if (contentType === 'link') {
                document.getElementById('edit_content_link').value = contentValue;
            } else if (contentType === 'image') {
                if (contentValue) {
                    document.getElementById('edit_image_preview').innerHTML = `<img src="/${contentValue}" class="w-full h-full object-cover">`;
                }
            } else if (contentType === 'pdf') {
                if (contentValue) {
                    document.getElementById('edit_pdf_preview').innerText = `Current File: ${contentValue.split('/').pop()}`;
                }
            }

            // Fire structural switch view logic
            toggleContentFields(contentType, 'edit');

            // Post action endpoint route binding
            document.getElementById('editForm').action = `/admin/announcement/update/${id}`;
            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // SweetAlert Delete execution pipeline
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete this announcement block permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d0f14',
                cancelButtonColor: '#7a7e8c',
                confirmButtonText: 'Yes, Delete!',
                cancelButtonText: 'No',
                background: '#fff',
                customClass: {
                    popup: 'rounded-[24px] font-sans',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        // Fire auto validation response alerts from session
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false,
                customClass: { popup: 'rounded-[24px] font-sans' }
            });
        @endif

        // Boot lucide interface engine rendering
        lucide.createIcons();
    </script>
</body>

</html>
