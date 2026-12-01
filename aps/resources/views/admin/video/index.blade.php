<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Gallery | EmoIntel ERP</title>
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
        <!-- Sidebar -->
        <aside class="w-[260px] bg-ink text-white hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 border-b border-white/10 font-serif text-2xl italic">EmoIntel</div>
            <nav class="p-4 space-y-2">
                @include('admin.layout.navbar')
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="font-serif text-4xl">Video Gallery</h1>
                    <p class="text-ink-3">Manage and organize school video links and files.</p>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Left Section: Controls & Form -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- School Selector -->
                    <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4 bg-ink text-white flex items-center gap-2">
                            <i data-lucide="school" class="w-4 h-4"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">1. Select School</span>
                        </div>
                        <div class="p-4">
                            <select name="school_id" id="school_selector" required form="video-gallery-form"
                                onchange="fetchVideos(this.value)"
                                class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent transition-all">
                                <option value="">-- Choose School --</option>
                                @if(isset($schools))
                                    @foreach ($schools as $school)
                                        <option value="{{ $school->id }}"
                                            data-city="{{ Str::slug($school->city ?? 'city') }}"
                                            data-name="{{ Str::slug($school->name ?? 'na') }}"
                                            @selected(session('last_school_id') == $school->id || (isset($selected_school_id) && $selected_school_id == $school->id))>
                                            {{ $school->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <!-- Add Video Form -->
                    <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm h-fit">
                        {{-- 💡 Badlav: enctype="multipart/form-data" jodh diya taaki files upload ho sakein --}}
                        <form id="video-gallery-form" action="{{ route('admin.video.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            <div id="video-fields-container" class="space-y-6">
                                <div class="video-group border-b pb-6 border-gray-100 last:border-0" data-index="0">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[10px] font-bold text-accent tracking-widest uppercase">Video #1</span>
                                    </div>
                                    <div class="space-y-3">
                                        <input type="text" name="videos[0][title]" placeholder="Video Title / Caption" required
                                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent transition-all">

                                        {{-- 💡 Upload Type Selector --}}
                                        <select name="videos[0][type]" onchange="toggleInputType(this, 0)"
                                            class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-xs font-bold outline-none focus:ring-2 focus:ring-accent transition-all">
                                            <option value="url">🔗 Video Link (YouTube/URL)</option>
                                            <option value="file">📁 Upload Video File (.mp4/.mov)</option>
                                        </select>

                                        {{-- Dynamic Input Container --}}
                                        <div id="input-container-0">
                                            <input type="url" name="videos[0][video_url]" placeholder="YouTube / Video URL" required
                                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent transition-all">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-more-btn" onclick="addVideoField()"
                                class="w-full py-3 border-2 border-dashed border-gray-200 text-ink-3 rounded-xl font-bold text-xs hover:border-accent hover:text-accent transition-all">
                                Add More Videos
                            </button>
                            <button type="submit" class="w-full py-4 bg-ink text-white rounded-xl font-bold hover:bg-opacity-90 transition-all">
                                Save Gallery
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Section: Video Table -->
                <div class="lg:col-span-8 bg-white rounded-[24px] border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left" id="videoTable">
                        <thead class="bg-gray-50 border-b border-gray-100 text-[10px] uppercase font-bold text-ink-3">
                            <tr>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Title / Caption</th>
                                <th class="px-6 py-4">Type / Source</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="video_table_body">
                            @fragment('table-rows')
                                @if(isset($videos) && $videos->count() > 0)
                                    @foreach ($videos as $video)
                                        <tr class="hover:bg-surface/50 transition-colors">
                                            <td class="px-6 py-4">
                                                @if($video->status == 1)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Hidden
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 font-bold text-sm text-ink max-w-[200px] truncate">{{ $video->title }}</td>
                                            <td class="px-6 py-4">
                                                {{-- Check if it is a link or a file path --}}
                                                @if(Str::startsWith($video->video_url, ['http://', 'https://']))
                                                    <a href="{{ $video->video_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-mono text-accent hover:underline">
                                                        <i data-lucide="link-2" class="w-3.5 h-3.5"></i> Web Link
                                                    </a>
                                                @else
                                                    <a href="{{ asset('storage/' . $video->video_url) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-mono text-purple-600 hover:underline">
                                                        <i data-lucide="file-video" class="w-3.5 h-3.5"></i> Local File
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="px-8 py-5 text-right flex justify-end gap-2">
                                                <button onclick="openEditModal('{{ $video->id }}', '{{ addslashes($video->title) }}', '{{ $video->video_url }}', '{{ $video->status }}')"
                                                    class="p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white transition-all">
                                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                                </button>

                                                <form id="delete-form-{{ $video->id }}" action="{{ route('admin.video.delete', $video->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDelete('{{ $video->id }}')"
                                                        class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center p-6 text-gray-400">No videos found in this gallery.</td>
                                    </tr>
                                @endif
                            @endfragment
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[32px] p-8">
            <h2 class="font-serif text-2xl mb-6 italic">Edit Video Info</h2>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <input type="hidden" name="school_id" id="edit_school_id" value="">

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Video Title</label>
                    <input type="text" name="title" id="edit_title" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent transition-all">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Change Type</label>
                    <select name="type" id="edit_type" onchange="toggleEditInputType(this)" class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent transition-all">
                        <option value="url">🔗 Web Link (URL)</option>
                        <option value="file">📁 Upload New File</option>
                    </select>
                </div>

                <div class="space-y-1" id="edit-input-wrapper">
                    <label class="text-xs font-bold text-ink-3 uppercase">Video Resource</label>
                    <input type="url" name="video_url" id="edit_video_url" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent transition-all">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Visibility Status</label>
                    <select name="status" id="edit_status" class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent transition-all">
                        <option value="1">Active / Public</option>
                        <option value="0">Draft / Hidden</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 bg-gray-100 rounded-xl font-bold text-sm">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-accent text-white rounded-xl font-bold text-sm shadow-md hover:bg-opacity-90 transition-all">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const updateRouteTemplate = "{{ route('admin.video.update', ':id') }}";

        // 💡 Toggle Input based on select type (Form)
        function toggleInputType(selectElement, index) {
            const container = document.getElementById(`input-container-${index}`);
            if (selectElement.value === 'file') {
                container.innerHTML = `<input type="file" name="videos[${index}][video_file]" accept="video/*" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-surface text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-ink file:text-white outline-none focus:ring-2 focus:ring-accent transition-all">`;
            } else {
                container.innerHTML = `<input type="url" name="videos[${index}][video_url]" placeholder="YouTube / Video URL" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent transition-all">`;
            }
        }

        // 💡 Toggle Input for Modal Edit
        function toggleEditInputType(selectElement) {
            const wrapper = document.getElementById('edit-input-wrapper');
            if (selectElement.value === 'file') {
                wrapper.innerHTML = `<label class="text-xs font-bold text-ink-3 uppercase">Upload New Video File</label>
                    <input type="file" name="video_file" accept="video/*" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm file:bg-ink file:text-white file:rounded-lg file:border-0 file:px-3 file:py-1">`;
            } else {
                wrapper.innerHTML = `<label class="text-xs font-bold text-ink-3 uppercase">Video URL</label>
                    <input type="url" name="video_url" id="edit_video_url" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent transition-all">`;
            }
        }

        function fetchVideos(schoolId) {
            if (!schoolId) {
                document.getElementById('video_table_body').innerHTML =
                    '<tr><td colspan="4" class="text-center p-6 text-gray-400">Please choose a school to view videos.</td></tr>';
                return;
            }

            fetch(`{{ route('admin.video.index') }}?school_id=${schoolId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const tbody = document.getElementById('video_table_body');
                    if (html.trim() === "") {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center p-6 text-gray-400">No videos found in this gallery.</td></tr>';
                    } else {
                        tbody.innerHTML = html;
                    }
                    lucide.createIcons();
                })
                .catch(error => console.error('Error fetching videos:', error));
        }

        window.addEventListener('DOMContentLoaded', () => {
            const selector = document.getElementById('school_selector');
            if (selector.value) {
                fetchVideos(selector.value);
            }
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Remove this video from gallery?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d0f14',
                cancelButtonColor: '#7a7e8c',
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel',
                borderRadius: '24px'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false,
                borderRadius: '24px'
            });
        @endif

        const maxFields = 10;
        function addVideoField() {
            const currentFieldsCount = document.querySelectorAll('.video-group').length;
            if (currentFieldsCount >= maxFields) return alert("You can add up to 10 videos at once!");

            const container = document.getElementById('video-fields-container');
            const uniqueId = Date.now();
            const newField = document.createElement('div');

            newField.className = "video-group border-b pb-6 border-gray-100 last:border-0 pt-2";
            newField.innerHTML = `
                <div class="flex justify-between items-center mb-3">
                    <span class="text-[10px] font-bold text-accent uppercase">Video #${currentFieldsCount + 1}</span>
                    <button type="button" onclick="this.closest('.video-group').remove(); updateLabels();" class="text-red-400">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="space-y-3">
                    <input type="text" name="videos[${uniqueId}][title]" placeholder="Video Title / Caption" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent transition-all">

                    <select name="videos[${uniqueId}][type]" onchange="toggleInputType(this, '${uniqueId}')"
                        class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-xs font-bold outline-none focus:ring-2 focus:ring-accent transition-all">
                        <option value="url">🔗 Video Link (YouTube/URL)</option>
                        <option value="file">📁 Upload Video File (.mp4/.mov)</option>
                    </select>

                    <div id="input-container-${uniqueId}">
                        <input type="url" name="videos[${uniqueId}][video_url]" placeholder="YouTube / Video URL" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface text-sm outline-none focus:ring-2 focus:ring-accent transition-all">
                    </div>
                </div>
            `;
            container.appendChild(newField);
            lucide.createIcons();
        }

        function updateLabels() {
            document.querySelectorAll('.video-group').forEach((el, index) => {
                const label = el.querySelector('span');
                if (label) label.innerText = `Video #${index + 1}`;
            });
        }

        function openEditModal(id, title, videoUrl, status) {
            const modal = document.getElementById('editModal');
            const currentSchoolId = document.getElementById('school_selector').value;

            document.getElementById('edit_title').value = title;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_school_id').value = currentSchoolId;

            // Detect type for modal init
            const isUrl = videoUrl.startsWith('http://') || videoUrl.startsWith('https://');
            const typeSelect = document.getElementById('edit_type');

            if (isUrl) {
                typeSelect.value = 'url';
                toggleEditInputType(typeSelect);
                setTimeout(() => { document.getElementById('edit_video_url').value = videoUrl; }, 10);
            } else {
                typeSelect.value = 'file';
                toggleEditInputType(typeSelect);
            }

            document.getElementById('editForm').action = updateRouteTemplate.replace(':id', id);
            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        lucide.createIcons();
    </script>
</body>
</html>
