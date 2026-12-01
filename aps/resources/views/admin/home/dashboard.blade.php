{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard — EmoIntel ERP</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#0d0f14', 'ink-2': '#3a3d47', 'ink-3': '#7a7e8c', 'ink-4': '#b0b4c2',
                        surface: '#f7f6f3', 'surface-2': '#eeecea', 'surface-3': '#e4e1dd',
                        accent: '#2a5cff', 'accent-soft': '#e8eeff', 'accent-2': '#ff5c35',
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Instrument Serif', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-transition { transition: transform .28s cubic-bezier(.4,0,.2,1); }
        .stat-card:hover .stat-icon { transform: scale(1.1) rotate(-5deg); }
        .pulse-dot { animation: pulse-soft 2s infinite; }
        @keyframes pulse-soft { 0%,100%{opacity:1} 50%{opacity:.4} }
    </style>
</head>
<body class="bg-surface text-ink font-sans min-h-screen">

<div id="sidebar-overlay" onclick="closeSidebar()" class="fixed inset-0 bg-black/45 z-[199] hidden opacity-0 transition-opacity duration-250"></div>

<div class="flex min-h-screen">
    <aside id="sidebar" class="sidebar-transition fixed lg:sticky top-0 left-0 h-screen w-[260px] bg-ink text-white flex flex-col z-[200] -translate-x-full lg:translate-x-0">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center text-lg">🎓</div>
                <span class="font-serif text-xl tracking-tight">EmoIntel</span>
            </div>
            <div class="text-[10px] text-white/40 uppercase tracking-widest">ERP Administration</div>
        </div>

        <nav class="flex-1 p-4 overflow-y-auto space-y-1">


            @include('admin.layout.navbar')
        </nav>

        <div class="p-4 border-t border-white/10">
            <button onclick="confirmLogout()" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm font-bold text-red-400 hover:bg-red-500/10 transition-all">
                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
            </button>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="h-[60px] bg-white border-b border-surface-3 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="lg:hidden p-2 border border-surface-3 rounded-lg text-ink">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="text-xs text-ink-3">System <span class="text-ink font-medium mx-1">→</span> <span class="text-ink">Overview</span></div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="text-xs font-bold text-ink">System Admin</span>
                    <span class="text-[10px] text-accent uppercase font-bold tracking-tighter">Super User</span>
                </div>
                <div class="w-10 h-10 bg-surface-2 rounded-xl border border-surface-3 flex items-center justify-center font-serif text-lg text-accent">A</div>
            </div>
        </header>

        <div class="p-4 lg:p-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl tracking-tight text-ink">Dashboard Overview</h1>
                    <p class="text-sm text-ink-3 mt-1">Monitor your educational ecosystem in real-time.</p>
                </div>
                <a href="{{ route('admin.schools.create') }}" class="px-6 py-3 bg-ink text-white rounded-xl text-sm font-bold hover:bg-black transition-all flex items-center gap-2 w-fit">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add New Institution
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="stat-card bg-white border border-surface-3 p-6 rounded-[24px] shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start mb-4">
                        <div class="stat-icon w-10 h-10 rounded-xl bg-accent-soft text-accent flex items-center justify-center transition-transform">
                            <i data-lucide="school"></i>
                        </div>
                        <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg">+12%</span>
                    </div>
                    <div class="font-serif text-3xl text-ink">{{ $stats['schools'] ?? 0 }}</div>
                    <div class="text-[10px] text-ink-4 uppercase tracking-widest mt-1 font-bold">Total Schools</div>
                </div>

                <div class="stat-card bg-white border border-surface-3 p-6 rounded-[24px] shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start mb-4">
                        <div class="stat-icon w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center transition-transform">
                            <i data-lucide="users"></i>
                        </div>
                    </div>
                    <div class="font-serif text-3xl text-ink">{{ $stats['students'] ?? 0 }}</div>
                    <div class="text-[10px] text-ink-4 uppercase tracking-widest mt-1 font-bold">Active Students</div>
                </div>

                <div class="stat-card bg-ink p-6 rounded-[24px] shadow-xl relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-accent/20 rounded-full blur-3xl group-hover:bg-accent/30 transition-all"></div>
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div class="w-10 h-10 rounded-xl bg-white/10 text-white flex items-center justify-center">
                            <i data-lucide="trending-up"></i>
                        </div>
                    </div>
                    <div class="font-serif text-3xl text-white">₹{{ number_format($stats['revenue'] ?? 0) }}</div>
                    <div class="text-[10px] text-white/40 uppercase tracking-widest mt-1 font-bold">Total Revenue</div>
                </div>

                <div class="stat-card bg-white border border-surface-3 p-6 rounded-[24px] shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start mb-4">
                        <div class="stat-icon w-10 h-10 rounded-xl bg-accent-soft text-accent flex items-center justify-center transition-transform">
                            <i data-lucide="star"></i>
                        </div>
                    </div>
                    <div class="font-serif text-3xl text-ink">{{ $stats['reviews'] ?? 0 }}</div>
                    <div class="text-[10px] text-ink-4 uppercase tracking-widest mt-1 font-bold">Total Feedbacks</div>
                </div>
            </div>

            <div class="bg-white border border-surface-3 rounded-[24px] shadow-sm overflow-hidden">
                <div class="p-6 border-b border-surface-2 flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-xl text-ink">Latest School Registrations</h3>
                        <p class="text-xs text-ink-3">Manage and verify new entries.</p>
                    </div>
                    <button class="text-xs font-bold text-accent hover:underline">View All Registry →</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] text-ink-4 uppercase tracking-widest border-b border-surface-2">
                                <th class="px-6 py-4">Institution Name</th>
                                <th class="px-6 py-4">Board</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Ratio (S:T)</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-2 text-sm">
                            @forelse($recent_enrollments as $school)
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-6 py-4 font-bold text-ink-2">{{ $school->name }}</td>
                                <td class="px-6 py-4"><span class="px-2 py-1 bg-surface-2 rounded-md text-[10px] font-bold">{{ $school->board }}</span></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full {{ $school->status == 'approved' ? 'bg-green-500' : 'bg-amber-500' }}"></div>
                                        <span class="capitalize text-xs font-medium">{{ $school->status }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs">{{ $school->total_students }}:{{ $school->total_teachers }}</td>
                                <td class="px-6 py-4 text-right">
                                    <button class="p-2 hover:bg-accent-soft hover:text-accent rounded-lg transition-all">
                                        <i data-lucide="external-link" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-ink-4 font-medium italic">No recent registrations found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // Initialize Icons
    lucide.createIcons();

    // Sidebar Logic (From your create page)
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.replace('hidden', 'block');
        setTimeout(() => document.getElementById('sidebar-overlay').classList.add('opacity-100'), 10);
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.remove('opacity-100');
        setTimeout(() => document.getElementById('sidebar-overlay').classList.replace('block', 'hidden'), 250);
    }

    // Logout Confirmation
    function confirmLogout() {
        Swal.fire({
            title: 'Sign Out?',
            text: "Are you sure you want to exit the ERP system?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d0f14',
            cancelButtonColor: '#ff5c35',
            confirmButtonText: 'Yes, Sign Out',
            background: '#f7f6f3',
            customClass: {
                popup: 'rounded-[24px]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ url('/admin/logout') }}";
            }
        });
    }
</script>
</body>
</html>
