<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Enquiries — EmoIntel ERP</title>

    <!-- UI Core -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- DataTables & Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#0d0f14', 'ink-2': '#3a3d47', 'ink-3': '#7a7e8c', 'ink-4': '#b0b4c2',
                        surface: '#f7f6f3', 'surface-2': '#eeecea', 'surface-3': '#e4e1dd',
                        accent: '#2a5cff', 'accent-soft': '#e8eeff'
                    },
                    fontFamily: { sans: ['DM Sans', 'sans-serif'], serif: ['Instrument Serif', 'serif'] }
                }
            }
        }
    </script>

    <style>
        /* Compact DataTables */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e4e1dd; border-radius: 10px; padding: 6px 12px;
            background: white; outline: none; margin-bottom: 10px; font-size: 13px;
        }
        .dt-buttons { margin-bottom: 10px; gap: 4px; display: flex; }
        .dt-button {
            background: #0d0f14 !important; color: white !important; border: none !important;
            border-radius: 8px !important; font-size: 11px !important; font-weight: 600 !important;
            padding: 6px 12px !important;
        }
        table.dataTable thead th { border-bottom: 1px solid #eeecea !important; padding: 10px 8px !important; font-size: 11px; }
        table.dataTable td { border-bottom: 1px solid #f7f6f3 !important; padding: 10px 8px !important; }
        .dataTables_info, .dataTables_paginate { font-size: 12px; margin-top: 10px; }
    </style>
</head>
<body class="bg-surface text-ink font-sans min-h-screen">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed lg:sticky top-0 left-0 h-screen w-[240px] bg-ink text-white hidden lg:flex flex-col z-[200]">
        <div class="p-5 border-b border-white/10 flex items-center gap-2">
            <div class="w-7 h-7 bg-accent rounded-lg flex items-center justify-center text-xs">🎓</div>
            <span class="font-serif text-xl tracking-tight">EmoIntel</span>
        </div>
        <nav class="flex-1 p-3 space-y-1">
            <div class="text-[9px] font-bold tracking-widest text-white/30 px-3 mt-4 mb-2 uppercase">Menu</div>

            <!-- Dashboard Link Updated -->
            <a href="/admin/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all text-white/60 hover:bg-white/10 hover:text-white">
                <i data-lucide="layout-grid" class="w-4 h-4"></i> Dashboard
            </a>

            <!-- Enquiry Link Active -->
            <a href="/admin/enquiries" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all bg-white/10 text-white border border-white/5 font-medium">
                <i data-lucide="mail" class="w-4 h-4"></i> Enquiries
            </a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-2">
                <div class="w-8 h-8 rounded-full bg-accent-soft text-accent flex items-center justify-center font-bold text-xs">AD</div>
                <div class="text-[11px] font-medium opacity-60">Administrator</div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <header class="h-[52px] bg-white border-b border-surface-3 px-6 flex items-center justify-between sticky top-0 z-10">
            <div class="text-[10px] text-ink-3 font-bold tracking-wider uppercase">Administration <span class="mx-1 opacity-30">/</span> Enquiries</div>
            <div class="flex items-center gap-4">
                <div class="w-8 h-8 bg-surface-2 rounded-lg border border-surface-3 flex items-center justify-center font-serif text-accent">E</div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="p-5 lg:p-6 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="font-serif text-3xl tracking-tight text-ink leading-none">Admission Enquiries</h1>
                    <p class="text-xs text-ink-3 mt-1 font-medium italic">Monitor student interest and funnel leads.</p>
                </div>

                <!-- Filters -->
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-2 bg-white p-1.5 border border-surface-3 rounded-xl shadow-sm">
                        <div class="flex flex-col px-2">
                            <span class="text-[8px] uppercase font-bold text-ink-4">Start</span>
                            <input type="date" id="minDate" class="text-[11px] font-bold outline-none bg-transparent">
                        </div>
                        <div class="w-px h-6 bg-surface-3"></div>
                        <div class="flex flex-col px-2">
                            <span class="text-[8px] uppercase font-bold text-ink-4">End</span>
                            <input type="date" id="maxDate" class="text-[11px] font-bold outline-none bg-transparent">
                        </div>
                    </div>

                    <button id="btnReset" class="p-2.5 bg-white border border-surface-3 rounded-xl hover:bg-surface-2 transition-all active:scale-95 shadow-sm" title="Reset">
                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-ink-3"></i>
                    </button>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white border border-surface-3 rounded-[24px] shadow-sm overflow-hidden p-4 lg:p-5">
                <table id="enquiryTable" class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] text-ink-4 uppercase tracking-[0.1em] font-bold">
                            <th>Date</th>
                            <th>Parent Name</th>
                            <th>Contact Info</th>
                            <th>Class</th>
                            <th>Session</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-[13px] text-ink-2">
                        @foreach($enquiries as $enquiry)
                        <tr class="hover:bg-surface/50 transition-colors">
                            <td class="font-mono text-[10px] text-ink-4">
                                {{ date('Y-m-d', strtotime($enquiry->created_at)) }}
                            </td>
                            <td class="font-bold text-ink">{{ $enquiry->parent_name }}</td>
                            <td>
                                <div class="flex flex-col leading-tight">
                                    <span class="font-medium">{{ $enquiry->phone_number }}</span>
                                    <span class="text-[10px] text-ink-4">{{ $enquiry->email ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="px-2 py-0.5 bg-accent-soft text-accent rounded-md text-[9px] font-bold uppercase">
                                    {{ $enquiry->admission_class }}
                                </span>
                            </td>
                            <td class="font-medium text-ink-3">{{ $enquiry->academic_year }}</td>
                            <td class="text-right">
                                <button onclick="viewQueries('{{ addslashes($enquiry->queries) }}')" class="p-2 hover:bg-ink hover:text-white rounded-lg transition-all inline-flex items-center">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Logic -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
    lucide.createIcons();

    $(document).ready(function() {
        // Date Logic
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            let min = $('#minDate').val();
            let max = $('#maxDate').val();
            let date = data[0];

            if ((min === "" && max === "") ||
                (min === "" && date <= max) ||
                (min <= date && max === "") ||
                (min <= date && date <= max)) { return true; }
            return false;
        });

        const table = $('#enquiryTable').DataTable({
            dom: '<"flex justify-between items-center"Bf>rtip',
            buttons: [
                { extend: 'csv', text: 'CSV' },
                { extend: 'pdf', text: 'PDF' }
            ],
            pageLength: 10,
            order: [[0, 'desc']],
            language: { search: "", searchPlaceholder: "Search enquiries..." }
        });

        $('#minDate, #maxDate').on('change', () => table.draw());

        $('#btnReset').on('click', function() {
            $('#minDate, #maxDate').val('');
            table.search('').draw();
            table.draw();
        });
    });

    function viewQueries(msg) {
        Swal.fire({
            title: 'Parent Inquiry',
            text: msg || 'No extra comments.',
            confirmButtonColor: '#0d0f14',
            customClass: { popup: 'rounded-[20px] shadow-2xl border-0' }
        });
    }
</script>
</body>
</html>
