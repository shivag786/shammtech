<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Category | EmoIntel ERP</title>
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
        <aside class="w-[260px] bg-ink text-white hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 border-b border-white/10 font-serif text-2xl italic">EmoIntel</div>
            <nav class="p-4 space-y-2">
                @include('admin.layout.navbar')
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="font-serif text-4xl">Main Category</h1>
                    <p class="text-ink-3">Manage school groups and registries.</p>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4 bg-ink text-white flex items-center gap-2">
                            <i data-lucide="school" class="w-4 h-4"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">1. Select School</span>
                        </div>
                        <div class="p-4">
                            <select name="school_id" id="school_selector" required form="main-category-form"
                                onchange="fetchCategories(this.value)"
                                class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                <option value="">-- Choose School --</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->id }}"
                                        data-city="{{ Str::slug($school->city ?? 'city') }}" data-name="{{ Str::slug($school->name ?? 'na') }}"
                                        @selected(session('last_school_id') == $school->id || (isset($selected_school_id) && $selected_school_id == $school->id))>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="school-url-container"
                            class="mx-4 mb-4 p-4 bg-accent/5 border border-accent/10 rounded-2xl hidden">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-ink-3 block mb-1">School Public URL</span>
                            <a href="#" id="school-public-url" target="_blank"
                                class="text-xs text-accent font-mono break-all hover:underline flex items-center gap-1.5">
                                <i data-lucide="external-link" class="w-3 h-3 text-accent flex-shrink-0"></i>
                                <span id="url-text"></span>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[24px] border border-gray-200 shadow-sm h-fit">
                        <form id="main-category-form" action="{{ route('admin.category.store') }}" method="POST"
                            enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            <div id="category-fields-container" class="space-y-6">
                                <div class="category-group border-b pb-6 border-gray-100 last:border-0">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[10px] font-bold text-accent tracking-widest uppercase">Entry #1</span>
                                    </div>
                                    <div class="space-y-4">
                                        <input type="text" name="categories[0][name]" placeholder="Category Name"
                                            required
                                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent">
                                        <input type="file" name="categories[0][image]"
                                            class="block w-full text-xs text-gray-500">
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-more-btn" onclick="addCategoryField()"
                                class="w-full py-3 border-2 border-dashed border-gray-200 text-ink-3 rounded-xl font-bold text-xs hover:border-accent hover:text-accent transition-all">Add More</button>
                            <button type="submit" class="w-full py-4 bg-ink text-white rounded-xl font-bold">Save All</button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-8 bg-white rounded-[24px] border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left" id="categoryTable">
                        <thead class="bg-gray-50 border-b border-gray-100 text-[10px] uppercase font-bold text-ink-3">
                            <tr>
                                <th class="px-6 py-4">Image</th>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="category_table_body">
                            @foreach ($categories as $cat)
                                <tr class="hover:bg-surface/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden text-xs flex items-center justify-center text-gray-400">
                                            @if ($cat->image)
                                                <img src="{{ url($cat->image) }}" class="w-full h-full object-cover">
                                            @else
                                                NA
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-sm">{{ $cat->name }}</td>
                                    <td class="px-8 py-5 text-right flex justify-end gap-2">
                                        <button
                                            onclick="openEditModal('{{ $cat->id }}', '{{ $cat->name }}', '{{ $cat->image ? url( $cat->image) : '' }}', '{{ $cat->status }}')"
                                            class="p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </button>

                                        <form id="delete-form-{{ $cat->id }}"
                                            action="{{ route('admin.category.delete', $cat->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $cat->id }}')"
                                                class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="editModal"
        class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[32px] p-8">
            <h2 class="font-serif text-2xl mb-6 italic">Edit Category</h2>

            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <input type="hidden" name="status" id="edit_status" value="1">

                <input type="hidden" name="school_id" id="edit_school_id" value="">

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Category Name</label>
                    <input type="text" name="name" id="edit_name" required class="w-full p-3 rounded-xl border border-gray-200 bg-surface outline-none focus:ring-2 focus:ring-accent">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-ink-3 uppercase block">Current Image</label>
                    <div id="edit_image_preview_container" class="w-20 h-20 rounded-xl bg-gray-100 overflow-hidden border border-gray-200 flex items-center justify-center text-xs text-gray-400">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-ink-3 uppercase">Upload New Image (Optional)</label>
                    <input type="file" name="image" class="block w-full text-xs text-gray-500 mt-1">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 py-3 bg-gray-100 rounded-xl font-bold text-sm">Cancel</button>
                    <button type="submit"
                        class="flex-1 py-3 bg-accent text-white rounded-xl font-bold text-sm">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function fetchCategories(schoolId) {
            const urlContainer = document.getElementById('school-url-container');
            const urlAnchor = document.getElementById('school-public-url');
            const urlText = document.getElementById('url-text');
            const selector = document.getElementById('school_selector');

            if (!schoolId) {
                document.getElementById('category_table_body').innerHTML =
                    '<tr><td colspan="3" class="text-center p-6 text-gray-400">Please choose a school to view categories.</td></tr>';
                urlContainer.classList.add('hidden');
                return;
            }

            const selectedOption = selector.options[selector.selectedIndex];
            const cityName = selectedOption.getAttribute('data-city') || 'city';
            const schName = selectedOption.getAttribute('data-name') || 'name';
            const baseUrl = window.location.origin;
            const generatedUrl = `${baseUrl}/school/${cityName}/${schoolId}/${schName}`;

            urlText.innerText = generatedUrl;
            urlAnchor.href = generatedUrl;
            urlContainer.classList.remove('hidden');

            fetch(`{{ route('admin.category.index') }}?school_id=${schoolId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const tbody = document.getElementById('category_table_body');
                    if (html.trim() === "") {
                        tbody.innerHTML =
                            '<tr><td colspan="3" class="text-center p-6 text-gray-400">No categories found for this school.</td></tr>';
                    } else {
                        tbody.innerHTML = html;
                    }
                    lucide.createIcons();
                })
                .catch(error => {
                    console.error('Error fetching categories:', error);
                });
        }

        window.addEventListener('DOMContentLoaded', () => {
            const selector = document.getElementById('school_selector');
            const urlContainer = document.getElementById('school-url-container');

            if (selector.value) {
                fetchCategories(selector.value);
            }
            else if (selector.options.length > 1) {
                selector.selectedIndex = 1;
                fetchCategories(selector.value);
            }
            else {
                urlContainer.classList.add('hidden');
            }
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Category",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d0f14',
                cancelButtonColor: '#7a7e8c',
                confirmButtonText: 'Yes!',
                cancelButtonText: 'No',
                background: '#fff',
                borderRadius: '24px',
                customClass: {
                    popup: 'rounded-[24px] font-sans',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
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

        let categoryCount = 1;
        const maxFields = 5;

        function addCategoryField() {
            if (categoryCount >= maxFields) return alert("Limit reached!");
            const container = document.getElementById('category-fields-container');
            const newField = document.createElement('div');
            newField.className = "category-group border-b pb-6 border-gray-100 last:border-0 pt-2";
            newField.innerHTML = `
                <div class="flex justify-between items-center mb-3">
                    <span class="text-[10px] font-bold text-accent uppercase">Entry #${categoryCount + 1}</span>
                    <button type="button" onclick="this.closest('.category-group').remove(); categoryCount--;" class="text-red-400"><i data-lucide="x-circle" class="w-4 h-4"></i></button>
                </div>
                <input type="text" name="categories[${categoryCount}][name]" placeholder="Category Name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-surface outline-none mb-2">
                <input type="file" name="categories[${categoryCount}][image]" class="block w-full text-xs text-gray-500">
            `;
            container.appendChild(newField);
            categoryCount++;
            lucide.createIcons();
        }

        // FIXED: Modal kholte waqt ab dropdown ki current school ID nikal kar hidden input me automatically set ho jayegi
        function openEditModal(id, name, imageUrl, status) {
            const modal = document.getElementById('editModal');
            const previewContainer = document.getElementById('edit_image_preview_container');
            const currentSchoolId = document.getElementById('school_selector').value;

            document.getElementById('edit_name').value = name;
            document.getElementById('edit_status').value = (status !== undefined && status !== '') ? status : 1;

            // Current selected school ki ID hidden field me daal rahe hain
            document.getElementById('edit_school_id').value = currentSchoolId;

            document.getElementById('editForm').action = `/admin/category/update/${id}`;

            if (imageUrl) {
                previewContainer.innerHTML = `<img src="${imageUrl}" class="w-full h-full object-cover">`;
            } else {
                previewContainer.innerHTML = '<span>NA</span>';
            }

            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        lucide.createIcons();
    </script>
</body>

</html>
