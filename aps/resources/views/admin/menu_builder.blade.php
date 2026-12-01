<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Builder | EmoIntel ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
</head>

<body class="bg-surface text-ink font-sans">
    <div class="flex min-h-screen">
        <aside class="w-[260px] bg-ink text-white hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-6 border-b border-white/10 font-serif text-2xl italic">EmoIntel</div>
            <nav class="p-4 space-y-2">
                @include('admin.layout.navbar')
            </nav>
        </aside>

        <main class="flex-1 p-6">
            <header class="mb-8">
                <h1 class="font-serif text-3xl italic">Menu Architect <span class="text-sm font-sans bg-accent/10 text-accent px-3 py-1 rounded-full ml-2">Drag, Drop & Edit</span></h1>
                <p class="text-sm text-ink-3 mt-1">School select karte hi uska saved menu live load ho jayega jise aap aaram se edit kar sakte hain.</p>
            </header>

            <form id="menuForm" action="{{ route('admin.menu.save') }}" method="POST">
                @csrf

                <div class="grid grid-cols-12 gap-6 items-start">

                    <div class="col-span-12 md:col-span-3">
                        <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                            <div class="p-4 bg-ink text-white flex items-center gap-2">
                                <i data-lucide="school" class="w-4 h-4"></i>
                                <span class="text-[10px] font-bold uppercase tracking-widest">1. Select School</span>
                            </div>
                            <div class="p-4">
                                <select name="school_id" id="school_selector" required onchange="loadSchoolMenu()"
                                    class="w-full p-3 rounded-xl border border-gray-200 bg-surface text-sm font-bold outline-none focus:ring-2 focus:ring-accent">
                                    <option value="">-- Choose School --</option>
                                    @foreach ($schools as $school)
                                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="cat_column" class="col-span-12 md:col-span-4 opacity-30 pointer-events-none transition-all">
                        <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                            <div class="p-4 bg-gray-50 flex items-center justify-between border-b">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="grip-vertical" class="w-4 h-4 text-ink-3"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-ink">2. Select & Rank Categories</span>
                                </div>
                                <span class="text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-bold">Live Sorting</span>
                            </div>

                            <div class="p-3 bg-amber-50/50 text-[11px] text-amber-800 border-b border-amber-100/50 flex gap-2">
                                <i data-lucide="info" class="w-3.5 h-3.5 shrink-0 mt-0.5"></i>
                                <span>Checked items are part of active menu. Drag up/down to rearrange order.</span>
                            </div>

                            <div id="category_list" class="p-2 space-y-2 min-h-[200px]">
                                </div>
                        </div>
                    </div>

                    <div id="sub_column" class="col-span-12 md:col-span-5 opacity-30 pointer-events-none">
                        <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden">
                            <div class="p-4 bg-gray-50 flex items-center gap-2 border-b">
                                <i data-lucide="list-tree" class="w-4 h-4 text-ink-3"></i>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-ink">3. Manage Sub-Menus inside Categories</span>
                            </div>

                            <div id="sub_parent_container" class="p-4 space-y-6">
                                <div id="empty_sub_msg" class="text-center py-20 opacity-20 italic text-sm">
                                    Select / Check a Category to manage its submenus...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-center">
                    <button type="submit" onclick="updateOrderValues()"
                        class="px-16 py-4 bg-ink text-white rounded-2xl font-bold text-sm shadow-2xl hover:bg-black transition-all active:scale-95">
                        Save & Publish Menu Changes
                    </button>
                </div>
            </form>
        </main>

        <script>
            lucide.createIcons();

            let catSortable;
            const catList = document.getElementById('category_list');

            // Initialize Main Category Sortable
            catSortable = new Sortable(catList, {
                animation: 150,
                ghostClass: 'bg-accent/5',
                handle: '.drag-handle',
                onEnd: updateOrderValues
            });

            function loadSchoolMenu() {
                const schoolId = document.getElementById('school_selector').value;
                const catCol = document.getElementById('cat_column');
                const subCol = document.getElementById('sub_column');
                const catListDiv = document.getElementById('category_list');
                const subContainer = document.getElementById('sub_parent_container');

                if (!schoolId) {
                    catCol.classList.add('opacity-30', 'pointer-events-none');
                    subCol.classList.add('opacity-30', 'pointer-events-none');
                    return;
                }

                // Loader effect
                catListDiv.innerHTML = '<div class="text-sm p-4 text-center text-ink-3">Loading school configurations...</div>';

                fetch(`/admin/get-school-menu?school_id=${schoolId}`)
                    .then(response => response.json())
                    .then(data => {
                        catListDiv.innerHTML = '';
                        subContainer.innerHTML = '<div id="empty_sub_msg" class="text-center py-20 opacity-20 italic text-sm">Select / Check a Category to manage its submenus...</div>';

                        if (!data.categories || data.categories.length === 0) {
                            catListDiv.innerHTML = '<div class="text-sm text-gray-400 p-4 italic">No categories available in the database.</div>';
                            return;
                        }

                        // Unlock main containers
                        catCol.classList.remove('opacity-30', 'pointer-events-none');
                        subCol.classList.remove('opacity-30', 'pointer-events-none');

                        // [CRITICAL FIX]: Backend se aane wale orders ko respect karne ke liye client-side sort logic
                        let sortedCategories = data.categories.sort((a, b) => {
                            let orderA = a.saved_order !== undefined && a.saved_order !== null ? parseInt(a.saved_order) : 9999;
                            let orderB = b.saved_order !== undefined && b.saved_order !== null ? parseInt(b.saved_order) : 9999;
                            return orderA - orderB;
                        });

                        sortedCategories.forEach(cat => {
                            const isChecked = cat.is_saved ? 'checked' : '';
                            const activeBorder = cat.is_saved ? 'border-accent/40 bg-accent/[0.01]' : 'border-gray-100';

                            // Database ka purana saved sequence input box me hold karega default values
                            const currentOrder = cat.saved_order ? cat.saved_order : '';

                            // 1. Append Categories to List
                            let catHtml = `
                                <div class="group flex items-center justify-between p-3 rounded-xl bg-white border ${activeBorder} hover:border-accent transition-all" data-id="${cat.id}">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="categories[]" value="${cat.id}" ${isChecked}
                                            onchange="toggleSubCategoryPanel(this, 'sub_group_${cat.id}')"
                                            class="cat-checkbox w-4 h-4 rounded border-gray-300 text-accent focus:ring-accent">
                                        <span class="text-xs font-bold text-ink uppercase">${cat.name}</span>
                                        ${cat.is_saved ? `<span class="text-[9px] font-bold px-1.5 py-0.2 bg-accent/10 text-accent rounded">Active</span>` : ''}
                                    </div>
                                    <div class="drag-handle cursor-move p-1 text-gray-300 group-hover:text-accent">
                                        <i data-lucide="grip-vertical" class="w-4 h-4"></i>
                                    </div>
                                    <input type="hidden" name="cat_order[${cat.id}]" class="cat-order-input" value="${currentOrder}">
                                </div>`;
                            catListDiv.insertAdjacentHTML('beforeend', catHtml);

                            // 2. Build Subcategories if any exist (Sorted by their internal saved sequence)
                            if (cat.subcategories && cat.subcategories.length > 0) {
                                let subListHtml = '';

                                // Subcategories ko unke saved menu order se sort karna compulsory hai
                                let sortedSubs = cat.subcategories.sort((a, b) => {
                                    let subOrderA = a.saved_order !== undefined && a.saved_order !== null ? parseInt(a.saved_order) : 9999;
                                    let subOrderB = b.saved_order !== undefined && b.saved_order !== null ? parseInt(b.saved_order) : 9999;
                                    return subOrderA - subOrderB;
                                });

                                sortedSubs.forEach(sub => {
                                    const isSubChecked = sub.is_saved ? 'checked' : '';
                                    const currentSubOrder = sub.saved_order ? sub.saved_order : '';

                                    subListHtml += `
                                        <div class="flex items-center justify-between p-3 bg-surface rounded-xl border border-gray-100 cursor-move hover:shadow-sm" data-sub-id="${sub.id}">
                                            <div class="flex items-center gap-3">
                                                <input type="checkbox" name="subcategories[]" value="${sub.id}" ${isSubChecked} class="w-4 h-4 rounded border-gray-300 text-accent">
                                                <span class="text-xs font-medium text-ink-3">${sub.title}</span>
                                            </div>
                                            <i data-lucide="menu" class="w-3 h-3 text-gray-300"></i>
                                            <input type="hidden" name="sub_order[${sub.id}]" class="sub-order-input" value="${currentSubOrder}">
                                        </div>`;
                                });

                                const panelDisplayClass = cat.is_saved ? '' : 'hidden';

                                let subGroupHtml = `
                                    <div id="sub_group_${cat.id}" class="${panelDisplayClass} space-y-2 p-3 border border-dashed border-gray-200 rounded-2xl bg-gray-50/50">
                                        <div class="flex items-center justify-between mb-1">
                                            <h4 class="text-[10px] font-black text-ink uppercase tracking-wider">${cat.name} Submenus</h4>
                                            <span class="text-[9px] text-ink-3">Drag items to rank</span>
                                        </div>
                                        <div class="sub-sortable-list space-y-2" data-cat-id="${cat.id}">
                                            ${subListHtml}
                                        </div>
                                    </div>`;
                                subContainer.insertAdjacentHTML('beforeend', subGroupHtml);
                            }
                        });

                        // Re-trigger visual components
                        lucide.createIcons();
                        initSubSortables();
                        checkEmptyMessageState();
                        // Is step ko bas loop end par execute karein bina hidden value overwrite kiye
                        updateOrderValues();
                    });
            }

            function initSubSortables() {
                document.querySelectorAll('.sub-sortable-list').forEach(el => {
                    new Sortable(el, {
                        animation: 150,
                        ghostClass: 'bg-blue-50',
                        onEnd: updateOrderValues
                    });
                });
            }

            function toggleSubCategoryPanel(cb, groupId) {
                const group = document.getElementById(groupId);
                const parentCard = cb.closest('[data-id]');
                if(cb.checked) {
                    parentCard.classList.remove('border-gray-100');
                    parentCard.classList.add('border-accent/40', 'bg-accent/[0.01]');
                    if (group) group.classList.remove('hidden');
                } else {
                    parentCard.classList.remove('border-accent/40', 'bg-accent/[0.01]');
                    parentCard.classList.add('border-gray-100');
                    if (group) {
                        group.classList.add('hidden');
                        group.querySelectorAll('input[type="checkbox"]').forEach(subCb => subCb.checked = false);
                    }
                }
                checkEmptyMessageState();
                updateOrderValues(); // Checkbox toggle hone par live keys maintain karega
            }

            function checkEmptyMessageState() {
                const emptyMsg = document.getElementById('empty_sub_msg');
                if(!emptyMsg) return;

                const visiblePanels = document.querySelectorAll('#sub_parent_container > div:not(.hidden):not(#empty_sub_msg)');
                if (visiblePanels.length > 0) {
                    emptyMsg.classList.add('hidden');
                } else {
                    emptyMsg.classList.remove('hidden');
                }
            }

            function updateOrderValues() {
                // Main Category hidden positions sync loop
                document.querySelectorAll('#category_list > div').forEach((el, index) => {
                    const input = el.querySelector('.cat-order-input');
                    if(input) input.value = index + 1;
                });

                // Sub-Category hidden positions sync loop
                document.querySelectorAll('.sub-sortable-list').forEach(list => {
                    list.querySelectorAll(':scope > div').forEach((el, index) => {
                        const input = el.querySelector('.sub-order-input');
                        if(input) input.value = index + 1;
                    });
                });
            }
        </script>
    </div>
</body>

</html>
