<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Album & Photos | EmoIntel ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=DM+Sans:wght@400;500;700&display=swap"
        rel="stylesheet">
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
        <main class="flex-1 p-8 space-y-8">
            <header class="flex justify-between items-center">
                <div>
                    <h1 class="font-serif text-4xl">Gallery Media Manager</h1>
                    <p class="text-ink-3">Create albums, bulk upload photos, and manage the event registry from a single dashboard.</p>
                </div>
            </header>

            <!-- TOP SECTION: Album Creation & Bulk Photo Upload -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- 1. Left Side: Album Creation Panel (5 Columns) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4 bg-ink text-white flex items-center gap-2">
                            <i data-lucide="school" class="w-4 h-4"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">School Scope</span>
                        </div>
                        <div class="p-4">
                            <select name="school_id" id="school_selector" required form="album-form" onchange="fetchAlbums(this.value)"
                                class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                <option value="">-- Choose School --</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Create Album Form -->
                    <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="folder-plus" class="text-accent w-5 h-5"></i>
                            <h2 class="font-serif text-2xl italic">Create New Album</h2>
                        </div>
                        <form id="album-form" action="{{ route('admin.album.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Album Name</label>
                                <input type="text" name="name" placeholder="e.g., Annual Sports Day 2026" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Event Date</label>
                                <input type="date" name="event_date" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent font-medium text-sm text-ink">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Status Layout Scope</label>
                                <select name="status" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent text-ink">
                                    <option value="1">Active (Visible)</option>
                                    <option value="0">Inactive (Hidden)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Cover Thumbnail Image</label>
                                <input type="file" name="image" required class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-accent/10 file:text-accent hover:file:bg-accent/20">
                            </div>
                            <button type="submit" class="w-full py-3.5 bg-ink text-white rounded-xl font-bold transition-all hover:bg-ink/90">
                                Save Album
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 2. Right Side: Bulk Photos Upload Panel (7 Columns) -->
                <div class="lg:col-span-7">
                    <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm h-full flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <i data-lucide="upload-cloud" class="text-accent w-5 h-5"></i>
                                <h2 class="font-serif text-2xl italic">Upload Photos to Album</h2>
                            </div>

                            <form id="photo-upload-form" action="{{ route('admin.album.photos.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                                @csrf
                                <div>
                                    <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Target Album</label>
                                    <select name="album_id" id="target_album_selector" required onchange="filterPhotosByAlbum(this.value)"
                                        class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                        <option value="">-- First Select School scope --</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-[10px] font-bold uppercase text-ink-3 block mb-1">Choose Images (Multiple allowed)</label>
                                    <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center bg-surface relative hover:border-accent transition-all">
                                        <input type="file" name="photos[]" multiple required id="bulk_photos_input" class="absolute inset-0 opacity-0 cursor-pointer">
                                        <i data-lucide="images" class="w-8 h-8 text-ink-3 mx-auto mb-2"></i>
                                        <p class="text-xs font-bold text-ink">Click or Drag images here to upload</p>
                                        <p class="text-[10px] text-ink-3 mt-1">Supports JPEG, PNG, WebP up to 5MB each</p>
                                    </div>
                                    <div id="file-preview-count" class="text-xs text-accent font-bold mt-2 hidden"></div>
                                </div>
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 bg-accent text-white rounded-xl font-bold transition-all hover:bg-accent/90 shadow-sm shadow-accent/20">
                                Start Uploading Process
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- BOTTOM SECTION: Master Grid View List -->
            <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b pb-4 border-gray-100">
                    <div>
                        <h2 class="font-serif text-2xl italic">Album Media Library</h2>
                        <p class="text-xs text-ink-3">Showing albums and image records based on selected target scope.</p>
                    </div>
                    <div class="flex gap-2 p-1 bg-surface rounded-xl text-xs font-bold">
                        <button onclick="switchTab('albums')" id="btn-tab-albums" class="px-4 py-2 rounded-lg bg-white shadow-sm text-ink">Albums List</button>
                        <button onclick="switchTab('photos')" id="btn-tab-photos" class="px-4 py-2 rounded-lg text-ink-3 hover:text-ink">Photos Gallery Grid</button>
                    </div>
                </div>

                <!-- Tab 1: Albums List Table -->
                <div id="tab-content-albums" class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100 text-[10px] uppercase font-bold text-ink-3">
                            <tr>
                                <th class="px-6 py-4">Cover Image</th>
                                <th class="px-6 py-4">Album Title</th>
                                <th class="px-6 py-4">Event Date</th>
                                <th class="px-6 py-4">Live State</th>
                                <th class="px-6 py-4 text-right">Action Operations</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="album_table_body">
                            <tr>
                                <td colspan="5" class="text-center p-6 text-gray-400">Please choose a school to load data ecosystem.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tab 2: Individual Photos Grid List -->
                <div id="tab-content-photos" class="hidden">
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4" id="photo_grid_container">
                        <div class="col-span-full text-center p-8 text-gray-400 text-sm font-medium">
                            Select target album option from dropdown to view image gallery files grid.
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Album Modal Box Layer -->
    <div id="editModal" class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[32px] p-8 animate-in fade-in zoom-in-95 duration-150">
            <h2 class="font-serif text-2xl mb-6 italic">Edit Existing Album Details</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold uppercase tracking-wider text-ink-3 block mb-1">Update Album Name</label>
                    <input type="text" name="name" id="edit_name" required class="w-full p-3 rounded-xl border bg-surface outline-none focus:ring-2 focus:ring-accent font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase tracking-wider text-ink-3 block mb-1">Update Event Date</label>
                    <input type="date" name="event_date" id="edit_event_date" required class="w-full p-3 rounded-xl border bg-surface outline-none focus:ring-2 focus:ring-accent font-medium text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase tracking-wider text-ink-3 block mb-1">Update Visibility Status</label>
                    <select name="status" id="edit_status" required class="w-full p-3 rounded-xl border bg-surface outline-none focus:ring-2 focus:ring-accent text-sm font-bold text-ink">
                        <option value="1">Active (Show)</option>
                        <option value="0">Inactive (Hide)</option>
                    </select>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 bg-gray-100 rounded-xl font-bold text-sm transition-all hover:bg-gray-200">Cancel</button>
                    <button type="submit" class="flex-1 py-3 bg-accent text-white rounded-xl font-bold text-sm transition-all hover:bg-accent/90">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(type) {
            const tabAlbums = document.getElementById('tab-content-albums');
            const tabPhotos = document.getElementById('tab-content-photos');
            const btnAlbums = document.getElementById('btn-tab-albums');
            const btnPhotos = document.getElementById('btn-tab-photos');

            if(type === 'albums') {
                tabAlbums.classList.remove('hidden');
                tabPhotos.classList.add('hidden');
                btnAlbums.className = "px-4 py-2 rounded-lg bg-white shadow-sm text-ink";
                btnPhotos.className = "px-4 py-2 rounded-lg text-ink-3 hover:text-ink";
            } else {
                tabAlbums.classList.add('hidden');
                tabPhotos.classList.remove('hidden');
                btnAlbums.className = "px-4 py-2 rounded-lg text-ink-3 hover:text-ink";
                btnPhotos.className = "px-4 py-2 rounded-lg bg-white shadow-sm text-ink";
            }
        }

        document.getElementById('bulk_photos_input').addEventListener('change', function(e) {
            const previewCount = document.getElementById('file-preview-count');
            if(this.files.length > 0) {
                previewCount.textContent = `✓ ${this.files.length} images selected ready to stream.`;
                previewCount.classList.remove('hidden');
            } else {
                previewCount.classList.add('hidden');
            }
        });

        function fetchAlbums(schoolId) {
            const tableBody = document.getElementById('album_table_body');
            const targetSelect = document.getElementById('target_album_selector');

            if (!schoolId) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center p-6 text-gray-400">Please choose a school scope.</td></tr>';
                targetSelect.innerHTML = '<option value="">-- Choose School First --</option>';
                return;
            }

            fetch(`{{ route('admin.album.index') }}?school_id=${schoolId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if(data.albums && data.albums.length > 0) {
                    let rows = '';
                    let selectOptions = '<option value="">-- Choose Target Album --</option>';

                    data.albums.forEach(album => {
                        let imgTag = album.image ? `<img src="{{url('/')}}/${album.image}" class="w-full h-full object-cover">` : `<div class="w-full h-full flex items-center justify-center text-gray-300 text-[10px] font-bold">NA</div>`;

                        let rawDate = new Date(album.event_date);
                        let formattedDate = rawDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });

                        let statusBadge = (album.status == 1 )
                            ? `<span class="px-2.5 py-1 text-[10px] font-bold bg-green-50 text-green-700 rounded-full border border-green-200/50">Active</span>`
                            : `<span class="px-2.5 py-1 text-[10px] font-bold bg-gray-100 text-gray-500 rounded-full border border-gray-200/50">Inactive</span>`;

                        rows += `
                            <tr class="hover:bg-surface/50 transition-colors">
                                <td class="px-6 py-4"><div class="w-12 h-12 rounded-xl bg-gray-100 overflow-hidden border border-gray-200 shadow-inner">${imgTag}</div></td>
                                <td class="px-6 py-4 font-bold text-sm text-ink">${album.name}</td>
                                <td class="px-6 py-4 text-xs font-semibold text-ink-3">${formattedDate}</td>
                                <td class="px-6 py-4 text-xs">${statusBadge}</td>
                                <td class="px-6 py-4 text-right flex justify-end gap-2 items-center h-20">
                                    <button type="button" onclick="openEditModal('${album.id}', '${album.name}', '${album.event_date}', '${album.status}')" class="p-2.5 bg-gray-100 text-ink rounded-xl hover:bg-ink hover:text-white"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                                    <form id="delete-form-${album.id}" action="/album/delete/${album.id}" method="POST" class="inline">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="button" onclick="confirmDelete('${album.id}', 'album')" class="p-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </form>
                                </td>
                            </tr>`;

                        selectOptions += `<option value="${album.id}">${album.name}</option>`;
                    });

                    tableBody.innerHTML = rows;
                    targetSelect.innerHTML = selectOptions;
                } else {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center p-6 text-gray-400">No active albums found for this context school root.</td></tr>';
                    targetSelect.innerHTML = '<option value="">-- No Album Available --</option>';
                }
                lucide.createIcons();
            })
            .catch(err => console.error('Error handling fetch:', err));
        }

        function filterPhotosByAlbum(albumId) {
            const gridContainer = document.getElementById('photo_grid_container');
            if(!albumId) return;

            fetch(`{{ route('admin.album.photos.fetch') }}?album_id=${albumId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if(data.photos && data.photos.length > 0) {
                    let elements = '';
                    data.photos.forEach(photo => {
                        elements += `
                            <div class="group relative bg-surface aspect-square rounded-2xl overflow-hidden border border-gray-100 shadow-sm animate-in fade-in duration-200">
                                <img src="{{url('/')}}/${photo.file_path}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-3 flex flex-col justify-end">
                                    <form id="photo-delete-${photo.id}" action="{{url('/admin')}}/photos/delete/${photo.id}" method="POST">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="button" onclick="confirmDelete('${photo.id}', 'photo')" class="p-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all ml-auto block">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>`;
                    });
                    gridContainer.innerHTML = elements;
                } else {
                    gridContainer.innerHTML = '<div class="col-span-full text-center p-8 text-gray-400 text-sm font-medium">No images uploaded inside this album yet.</div>';
                }
                lucide.createIcons();
            });
        }

        function confirmDelete(id, type) {
            const targetFormId = (type === 'album') ? 'delete-form-' + id : 'photo-delete-' + id;
            const messageString = (type === 'album') ? "Delete this Entire Album and all assets inside?" : "Remove this permanent asset thumbnail?";

            Swal.fire({
                title: 'Are you sure?',
                text: messageString,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d0f14',
                cancelButtonColor: '#7a7e8c',
                confirmButtonText: 'Yes, proceed!',
                cancelButtonText: 'Cancel',
                background: '#fff',
                customClass: {
                    popup: 'rounded-[24px] font-sans',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(targetFormId).submit();
                }
            });
        }

        function openEditModal(id, name, eventDate, status) {
            const modal = document.getElementById('editModal');
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_event_date').value = eventDate;
            document.getElementById('edit_status').value = status;
            document.getElementById('editForm').action = `{{url('/admin')}}/album/update/${id}`;
            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false,
                customClass: { popup: 'rounded-[24px]' }
            });
        @endif
        @if (session('error'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('error') }}",
                timer: 2000,
                showConfirmButton: false,
                customClass: { popup: 'rounded-[24px]' }
            });
        @endif

        lucide.createIcons();
    </script>
</body>

</html>
