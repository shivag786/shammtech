
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sub Category Management | EmoIntel ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { ink: '#0d0f14', 'ink-3': '#7a7e8c', surface: '#f7f6f3', accent: '#2a5cff' }, fontFamily: { sans: ['DM Sans'], serif: ['Instrument Serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #F8FAFC; overflow-x: hidden; }
        .preview-box { min-height: 80px; display: flex; flex-direction: column; justify-content: center; }
    </style>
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
            <header class="mb-10">
                <h1 class="font-serif text-4xl">Sub-Category Management</h1>
                <p class="text-ink-3">Upload PDF, Image, and Content for Schools.</p>
            </header>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200 flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5"></i> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-[24px] border border-gray-100 shadow-sm mb-8">
                <h3 class="font-bold mb-4 flex items-center gap-2 text-sm"><i data-lucide="plus-circle" class="w-4 h-4 text-accent"></i> Create New Entry</h3>

                <form id="addForm" action="{{ route('admin.subcategory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-ink-3">Select School</label>
                            <select name="school_id" id="school_select" required class="w-full mt-1 p-2.5 rounded-xl border border-gray-100 bg-surface text-sm outline-none focus:ring-1 focus:ring-accent">
                                <option value="">-- Select School Name --</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-ink-3">Main Category</label>
                            <select name="category_id" id="category_select" required class="w-full mt-1 p-2.5 rounded-xl border border-gray-100 bg-surface text-sm outline-none focus:ring-1 focus:ring-accent">
                                <option value="">-- First Select a School --</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-ink-3">Sub-Category Title</label>
                            <input type="text" name="title" required placeholder="Enter title..." class="w-full mt-1 p-2.5 rounded-xl border border-gray-100 bg-surface text-sm outline-none focus:ring-1 focus:ring-accent">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-ink-3">Content</label>
                        <textarea name="content" id="add_editor"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-3 bg-red-50 rounded-xl border border-red-100 flex flex-col justify-center min-h-[70px]">
                            <label class="text-[9px] font-bold text-red-600 uppercase">PDF File</label>
                            <input type="file" name="pdf_file" accept=".pdf" onchange="previewFile(this, 'add_pdf_preview')" class="block w-full text-[10px] mt-1">
                            <div id="add_pdf_preview" class="hidden mt-1 text-[9px] font-medium text-red-700 truncate bg-white/60 px-1 rounded">
                                <span class="file-name"></span>
                            </div>
                        </div>

                        <div class="p-3 bg-blue-50 rounded-xl border border-blue-100 flex flex-col justify-center min-h-[70px]">
                            <label class="text-[9px] font-bold text-blue-600 uppercase">Image File</label>
                            <input type="file" name="image_file" accept="image/*" onchange="previewImage(this, 'add_img_preview')" class="block w-full text-[10px] mt-1">
                            <img id="add_img_preview" src="" class="hidden mt-1 w-6 h-6 object-cover rounded border border-white shadow-sm">
                        </div>

                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 flex flex-col justify-center min-h-[70px]">
                            <label class="text-[9px] font-bold text-ink-3 uppercase">Status</label>
                            <select name="status" class="w-full text-xs bg-transparent outline-none font-bold mt-1">
                                <option value="1">Active</option>
                                <option value="0">Hide</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-center gap-3 pt-2">
                        <button type="submit" class="px-10 py-2.5 bg-ink text-white rounded-xl font-bold text-sm hover:bg-black transition-all active:scale-95 shadow-md">Save Record</button>
                        <button type="reset" onclick="resetForm('addForm', 'add_img_preview', 'add_pdf_preview')" class="px-10 py-2.5 bg-red-500 text-white rounded-xl font-bold text-sm hover:bg-red-600 transition-all active:scale-95 shadow-md">Reset</button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-4 rounded-t-[32px] border-t border-x border-gray-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4 text-accent"></i>
                    <span class="text-xs font-bold uppercase tracking-wider text-ink-3">Filter Records</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 w-full md:w-auto">
                    <select id="filter_school" class="p-2 bg-surface text-xs rounded-xl border border-gray-100 outline-none min-w-[200px]">
                        <option value="">-- Select School --</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                    <select id="filter_category" class="p-2 bg-surface text-xs rounded-xl border border-gray-100 outline-none min-w-[200px]">
                        <option value="">-- First Select School --</option>
                    </select>
                </div>
            </div>

            <div class="bg-white rounded-b-[32px] border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-[10px] uppercase font-bold text-ink-3">
                        <tr>
                            <th class="px-8 py-5">Parent Category</th>
                            <th class="px-8 py-5">Sub-Category Title</th>
                            <th class="px-8 py-5 text-center">Resources</th>
                            <th class="px-8 py-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="subcategory_table_body" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-ink-3 text-sm font-medium">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="info" class="w-5 h-5 text-accent animate-pulse"></i>
                                    <span>Kripya upar se School aur Main Category select karein data dekhne ke liye.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="subEditModal" class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-3xl rounded-[40px] p-10 shadow-2xl">
            <div class="flex justify-between items-center mb-8">
                <h2 class="font-serif text-3xl italic">Update Sub-Category</h2>
                <button onclick="closeSubModal()" class="p-2 bg-gray-100 rounded-full"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form id="subEditForm" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-6">
                    <input type="text" name="title" id="edit_title" required class="w-full p-3.5 rounded-2xl border bg-surface">
                    <select name="category_id" id="edit_cat_id" required class="w-full p-3.5 rounded-2xl border bg-surface"></select>
                </div>
                <textarea name="content" id="edit_editor"></textarea>
                <div class="grid grid-cols-3 gap-4">
                    <div class="p-3 border rounded-2xl preview-box">
                        <input type="file" name="pdf_file" onchange="previewFile(this, 'edit_pdf_preview')" class="text-[10px]">
                        <div id="edit_pdf_preview" class="mt-1 hidden text-[8px] font-bold text-red-600 truncate"><span class="file-name"></span></div>
                    </div>
                    <div class="p-3 border rounded-2xl preview-box">
                        <input type="file" name="image_file" onchange="previewImage(this, 'edit_img_preview')" class="text-[10px]">
                        <img id="edit_img_preview" src="" class="mt-1 hidden w-8 h-8 object-cover rounded shadow-sm">
                    </div>
                    <select name="status" id="edit_status" class="border rounded-2xl p-2 text-xs">
                        <option value="1">Active</option>
                        <option value="0">Hide</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-4 bg-accent text-white rounded-2xl font-bold shadow-lg">Update Record</button>
            </form>
        </div>
    </div>

    <script>
        // Global system token variables to ensure AJAX safety
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.addEventListener("DOMContentLoaded", function() {
            lucide.createIcons();
            const addEditor = CKEDITOR.replace('add_editor');
            const editEditor = CKEDITOR.replace('edit_editor');

            // Dropdown triggers (Create Entry Section)
            document.getElementById('school_select').addEventListener('change', function() {
                loadCategories(this.value, document.getElementById('category_select'), false);
            });

            // Filter Bar Triggers (Table Filter Section)
            const filterSchool = document.getElementById('filter_school');
            const filterCategory = document.getElementById('filter_category');

            filterSchool.addEventListener('change', function() {
                if(!this.value) {
                    filterCategory.innerHTML = '<option value="">-- First Select School --</option>';
                    resetTablePlaceholder();
                    return;
                }
                loadCategories(this.value, filterCategory, true, function() {
                    resetTablePlaceholder();
                });
            });

            filterCategory.addEventListener('change', function() {
                if(this.value) filterTableData();
                else resetTablePlaceholder();
            });
        });

        // Fetch Dropdown Categories via AJAX
        function loadCategories(schoolId, targetSelect, isFilter = false, callback) {
            if (!schoolId) {
                targetSelect.innerHTML = isFilter ? '<option value="">-- First Select School --</option>' : '<option value="">-- First Select a School --</option>';
                if(callback) callback();
                return;
            }
            targetSelect.innerHTML = '<option value="">-- Loading Categories... --</option>';

            fetch(`/admin/get-categories-by-school/${schoolId}`)
                .then(response => response.json())
                .then(data => {
                    targetSelect.innerHTML = '<option value="">-- Select Category --</option>';
                    if(data.length > 0) {
                        data.forEach(cat => {
                            const opt = document.createElement('option');
                            opt.value = cat.id; opt.textContent = cat.name;
                            targetSelect.appendChild(opt);
                        });
                    } else {
                        targetSelect.innerHTML = '<option value="">-- No categories found --</option>';
                    }
                    if(callback) callback();
                })
                .catch(err => {
                    console.error("Category fetch error:", err);
                });
        }

        // Placeholder UI Function
        function resetTablePlaceholder() {
            document.getElementById('subcategory_table_body').innerHTML = `
                <tr>
                    <td colspan="4" class="px-8 py-12 text-center text-ink-3 text-sm font-medium">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <i data-lucide="info" class="w-5 h-5 text-accent animate-pulse"></i>
                            <span>Kripya upar se School aur Main Category select karein data dekhne ke liye.</span>
                        </div>
                    </td>
                </tr>`;
            lucide.createIcons();
        }

        // Live Table Render Engine (Fetches filtered rows only)
        function filterTableData() {
            const schoolId = document.getElementById('filter_school').value;
            const categoryId = document.getElementById('filter_category').value;
            const tbody = document.getElementById('subcategory_table_body');

            if(!schoolId || !categoryId) { resetTablePlaceholder(); return; }
            tbody.innerHTML = '<tr><td colspan="4" class="px-8 py-5 text-center text-xs text-ink-3">Data load ho raha hai...</td></tr>';

            fetch(`/admin/get-subcategories-filtered?school_id=${schoolId}&category_id=${categoryId}`)
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(sub => {
                            let pdfHTML = sub.pdf_path ? `
                                <div class="relative flex items-center gap-1 bg-red-50 p-1 pr-2 rounded-lg border border-red-100">
                                    <a href="/${sub.pdf_path}" target="_blank" class="p-1 text-red-600 hover:bg-red-100 rounded">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                    </a>
                                    <button type="button" onclick="deleteResource('${sub.id}', 'pdf')" class="text-red-400 hover:text-red-600">
                                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>` : '';

                            let imgHTML = sub.image_path ? `
                                <div class="relative flex items-center gap-1 bg-blue-50 p-1 pr-2 rounded-lg border border-blue-100">
                                    <button type="button" onclick="window.open('/${sub.image_path}')" class="p-1 text-blue-600 hover:bg-blue-100 rounded">
                                        <i data-lucide="image" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="deleteResource('${sub.id}', 'image')" class="text-blue-400 hover:text-blue-600">
                                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>` : '';

                            let row = `
                            <tr class="hover:bg-surface/40">
                                <td class="px-8 py-5"><span class="px-3 py-1 bg-gray-100 rounded-full text-[10px] font-bold">${sub.parent_name || ''}</span></td>
                                <td class="px-8 py-5 font-bold text-sm">${sub.title}</td>
                                <td class="px-8 py-5"><div class="flex justify-center gap-3">${pdfHTML} ${imgHTML}</div></td>
                                <td class="px-8 py-5 text-right flex justify-end gap-2">
                                    <button type="button" class="edit-btn p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white" data-id="${sub.id}" data-school="${sub.school_id}" data-category="${sub.category_id}" data-title="${sub.title}" data-status="${sub.status}" data-content='${sub.content || ""}'>
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="deleteRow('${sub.id}')" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                    <form id="delete-row-form-${sub.id}" action="/admin/subcategory/delete/${sub.id}" method="POST" class="hidden">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <input type="hidden" name="_method" value="DELETE">
                                    </form>
                                </td>
                            </tr>`;
                            tbody.insertAdjacentHTML('beforeend', row);
                        });
                        lucide.createIcons();
                    } else {
                        tbody.innerHTML = '<tr><td colspan="4" class="px-8 py-10 text-center text-ink-3 text-sm">Koi sub-category nahi mili.</td></tr>';
                    }
                });
        }

        // Edit Button Click Logic (Modal data populate)
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.edit-btn');
            if (btn) {
                const id = btn.getAttribute('data-id');
                const schoolId = btn.getAttribute('data-school');
                const catId = btn.getAttribute('data-category');
                const title = btn.getAttribute('data-title');
                const status = btn.getAttribute('data-status');
                const content = btn.getAttribute('data-content');

                document.getElementById('edit_title').value = title;
                document.getElementById('edit_status').value = status;
                CKEDITOR.instances['edit_editor'].setData(content);
                document.getElementById('subEditForm').action = `/admin/subcategory/update/${id}`;

                const editCatSelect = document.getElementById('edit_cat_id');
                loadCategories(schoolId, editCatSelect, false, function() {
                    editCatSelect.value = catId;
                });
                document.getElementById('subEditModal').classList.remove('hidden');
            }
        });

        // 1. DELETE RESOURCE SPECIFIC FUNCTION (AJAX + SWEETALERT2)
        function deleteResource(id, type) {
            Swal.fire({
                title: 'Kya aap sure hain?',
                text: `Is sub-category ka sirf ${type.toUpperCase()} file delete ho jayega!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d0f14',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Haan, uda do!',
                cancelButtonText: 'Nahi, ruko'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/subcategory/delete-resource/${id}/${type}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: `${type.toUpperCase()} successfully ud gaya.`,
                                icon: 'success',
                                confirmButtonColor: '#0d0f14'
                            }).then(() => {
                                filterTableData();
                            });
                        }
                    });
                }
            });
        }

        // 2. FULL ROW DELETE FUNCTION
        function deleteRow(id) {
            Swal.fire({
                title: 'Pakka pure record ko delete karna hai?',
                text: "Iske andar ka data aur files sab hamesha ke liye chala jayega!",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#7a7e8c',
                confirmButtonText: 'Haan, delete karo!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-row-form-${id}`).submit();
                }
            });
        }

        // Miscellaneous Frontend Previews Utilities
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => { preview.src = e.target.result; preview.classList.remove('hidden'); };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewFile(input, previewId) {
            const container = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                container.querySelector('.file-name').textContent = input.files[0].name;
                container.classList.remove('hidden');
            }
        }

        function resetForm(formId, imgId, pdfId) {
            document.getElementById(formId).reset();
            CKEDITOR.instances['add_editor'].setData('');
            document.getElementById(imgId).classList.add('hidden');
            document.getElementById(pdfId).classList.add('hidden');
            document.getElementById('category_select').innerHTML = '<option value="">-- First Select a School --</option>';
        }

        function closeSubModal() { document.getElementById('subEditModal').classList.add('hidden'); }
    </script>
</body>
</html>
