{{-- resources/views/admin/schools/create.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>EmoIntel — Add School</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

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
        @keyframes pulse-soft { 0%,100%{opacity:1} 50%{opacity:.4} }
        .pulse-dot { animation: pulse-soft 2s infinite; }
    </style>
</head>
<body class="bg-surface text-ink font-sans min-h-screen">

<div id="submit-overlay" class="fixed inset-0 z-[9999] bg-ink/60 backdrop-blur-sm hidden items-center justify-center transition-opacity duration-200">
    <div class="bg-white rounded-[20px] p-10 text-center min-w-[300px] shadow-2xl flex flex-col items-center gap-5">
        <div class="w-12 h-12 border-4 border-accent-soft border-t-accent rounded-full animate-spin"></div>
        <div>
            <div id="loader-title" class="font-serif text-2xl text-ink">Saving School...</div>
            <p class="text-ink-3 text-sm mt-2">Please wait, do not close this tab.</p>
        </div>
        <div class="w-full space-y-3 border-t border-surface-2 pt-4 text-left">
            <div id="lstep-1" class="flex items-center gap-3 text-sm text-accent font-medium">
                <span class="step-dot w-5 h-5 rounded-full bg-accent-soft flex items-center justify-center text-[10px]">⋯</span>
                <span>Validating fields</span>
            </div>
            <div id="lstep-2" class="flex items-center gap-3 text-sm text-ink-3">
                <span class="step-dot w-5 h-5 rounded-full bg-surface-2 flex items-center justify-center text-[10px]">2</span>
                <span>Uploading logo</span>
            </div>
            <div id="lstep-3" class="flex items-center gap-3 text-sm text-ink-3">
                <span class="step-dot w-5 h-5 rounded-full bg-surface-2 flex items-center justify-center text-[10px]">3</span>
                <span>Creating record</span>
            </div>
        </div>
    </div>
</div>

<div id="sidebar-overlay" onclick="closeSidebar()" class="fixed inset-0 bg-black/45 z-[199] hidden opacity-0 transition-opacity duration-250"></div>

<div class="flex min-h-screen">
    <aside id="sidebar" class="sidebar-transition fixed lg:sticky top-0 left-0 h-screen w-[260px] bg-ink text-white flex flex-col z-[200] -translate-x-full lg:translate-x-0">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center text-lg">🎓</div>
                <span class="font-serif text-xl tracking-tight">EmoIntel</span>
            </div>
            <div class="text-[10px] text-white/40 uppercase tracking-widest">School Management</div>
        </div>

        <nav class="flex-1 p-4 overflow-y-auto space-y-1">
            <div class="text-[10px] font-bold tracking-widest text-white/30 px-3 mt-4 mb-2 uppercase">New School</div>

            <button onclick="goSection('sec-0', this)" class="nav-item group flex items-center w-full gap-3 px-3 py-2 rounded-lg text-sm transition-all text-white/60 hover:bg-white/10 hover:text-white {{ $errors->hasAny(['name','type','board']) ? 'border border-red-500/50' : '' }}">
                <span>🏫</span> Basic Info
                <span class="ml-auto w-5 h-5 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold group-[.active]:bg-accent group-[.active]:text-white">1</span>
            </button>

            <button onclick="goSection('sec-1', this)" class="nav-item group flex items-center w-full gap-3 px-3 py-2 rounded-lg text-sm transition-all text-white/60 hover:bg-white/10 hover:text-white">
                <span>📍</span> Location
                <span class="ml-auto w-5 h-5 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold group-[.active]:bg-accent group-[.active]:text-white">2</span>
            </button>

            </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-2 px-3 py-2 bg-white/5 rounded-lg text-xs text-white/50">
                <div class="w-2 h-2 rounded-full bg-amber-500 pulse-dot"></div>
                Draft — not published
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="h-[60px] bg-white border-b border-surface-3 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" class="lg:hidden p-2 border border-surface-3 rounded-lg text-xl leading-none">☰</button>
                <div class="text-xs text-ink-3">Schools <span class="text-ink font-medium mx-1">→</span> <span class="text-ink">Add New</span></div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.schools.index') }}" class="hidden md:flex px-4 py-2 text-sm font-medium border border-surface-3 rounded-lg hover:bg-surface transition-all">← Back</a>
                <button type="button" onclick="submitAs('approved')" class="px-4 py-2 bg-accent text-white text-sm font-medium rounded-lg hover:bg-blue-700 shadow-lg shadow-accent/20 transition-all">
                    Approve & Save →
                </button>
            </div>
        </header>

        <div class="p-4 lg:p-8 flex-1 max-w-5xl mx-auto w-full">
            <form id="school-form" method="POST" action="{{ route('admin.schools.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-8">
                    <h1 class="font-serif text-3xl tracking-tight text-ink">Add New School</h1>
                    <p class="text-sm text-ink-3 mt-1">Fields marked <span class="text-accent-2">*</span> are required.</p>
                </div>

                @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-8 flex gap-4 animate-[slideDown_0.3s]">
                    <div class="text-xl">⚠️</div>
                    <div>
                        <div class="text-red-800 font-semibold text-sm flex items-center gap-2">
                            <span class="bg-red-500 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px]">{{ $errors->count() }}</span>
                            Errors found — please fix before submitting
                        </div>
                        <ul class="mt-2 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-xs text-red-700 flex gap-2"><span>→</span> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <section id="sec-0" class="bg-white border border-surface-3 rounded-xl p-6 shadow-sm mb-4 {{ $errors->has('type') ? 'ring-2 ring-red-500/20 border-red-500' : '' }}">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-surface-2">
                        <div class="w-8 h-8 rounded-lg bg-accent-soft text-accent flex items-center justify-center text-sm">🏫</div>
                        <div>
                            <h2 class="text-sm font-bold">School Type <span class="text-accent-2">*</span></h2>
                            <p class="text-xs text-ink-3">What kind of institution is this?</p>
                        </div>
                    </div>

                    <input type="hidden" name="type" id="type-value" value="{{ old('type', 'private') }}"/>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach(['public' => '🏛️', 'private' => '🏫', 'international' => '🌍', 'coaching' => '📚'] as $type => $emoji)
                        <div onclick="setType('{{ $type }}', this)"
                             class="type-card cursor-pointer p-4 border-2 border-surface-3 rounded-xl text-center transition-all hover:border-accent {{ old('type','private') == $type ? 'border-accent bg-accent-soft' : '' }}">
                            <div class="text-2xl mb-2">{{ $emoji }}</div>
                            <div class="text-xs font-bold capitalize text-ink-2">{{ $type }}</div>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section class="bg-white border border-surface-3 rounded-xl p-6 shadow-sm mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2 space-y-1">
                            <label class="text-xs font-semibold text-ink-2">School Name <span class="text-accent-2">*</span></label>
                            <input type="text" name="name" id="school-name" value="{{ old('name') }}" oninput="updateSlug(this.value)" required class="w-full px-3 py-2 border-2 border-surface-3 rounded-lg focus:border-accent outline-none text-sm transition-all">
                        </div>

                        <div class="md:col-span-2 space-y-1 bg-surface rounded-lg p-3">
                            <label class="text-xs font-semibold text-ink-4 uppercase tracking-wider">URL Slug (Auto)</label>
                            <div class="text-xs font-mono text-ink-3">emointel.in/schools/<span id="slug-preview" class="text-accent font-bold">{{ old('slug', 'your-slug-here') }}</span></div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-ink-2">Board</label>
                            <select name="board" class="w-full px-3 py-2 border-2 border-surface-3 rounded-lg focus:border-accent outline-none text-sm">
                                <option value="">Select Board</option>
                                @foreach(['CBSE','ICSE','State Board'] as $b)
                                    <option value="{{ $b }}" {{ old('board') == $b ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                        </div>
                </section>

                <section id="sec-2" class="bg-white border border-surface-3 rounded-xl p-6 shadow-sm mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-ink-2">Total Students</label>
                            <input type="number" id="total-students" name="total_students" oninput="updateStats()" value="{{ old('total_students', 0) }}" class="w-full px-3 py-2 border-2 border-surface-3 rounded-lg focus:border-accent outline-none text-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-ink-2">Total Teachers</label>
                            <input type="number" id="total-teachers" name="total_teachers" oninput="updateStats()" value="{{ old('total_teachers', 0) }}" class="w-full px-3 py-2 border-2 border-surface-3 rounded-lg focus:border-accent outline-none text-sm">
                        </div>
                    </div>

                    <div class="bg-ink rounded-xl p-6 flex flex-wrap gap-8 relative overflow-hidden">
                        <div class="absolute -top-8 -right-8 w-24 h-24 bg-accent/20 rounded-full blur-2xl"></div>
                        <div>
                            <div id="sv-students" class="font-serif text-3xl text-white">0</div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest mt-1">Students</div>
                        </div>
                        <div class="w-px h-10 bg-white/10 hidden md:block"></div>
                        <div>
                            <div id="sv-teachers" class="font-serif text-3xl text-white">0</div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest mt-1">Teachers</div>
                        </div>
                        <div>
                            <div id="sv-ratio" class="font-serif text-3xl text-white">—</div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest mt-1">Ratio (S:T)</div>
                        </div>
                    </div>
                </section>

                <div class="sticky bottom-0 bg-white border-t border-surface-3 p-4 flex flex-col md:flex-row items-center justify-between gap-4 z-10">
                    <div class="text-xs text-ink-3">
                        @if($errors->any())
                            <span class="text-red-500 font-bold">⚠️ {{ $errors->count() }} errors to fix</span>
                        @else
                            <span class="text-accent-2 font-bold">*</span> required fields must be filled
                        @endif
                    </div>
                    <div class="flex gap-2 w-full md:w-auto">
                        <button type="button" onclick="submitAs('pending')" class="flex-1 md:flex-none px-6 py-2 border-2 border-surface-3 rounded-lg text-sm font-bold hover:bg-surface transition-all">💾 Save Draft</button>
                        <button type="button" onclick="submitAs('approved')" class="flex-1 md:flex-none px-6 py-2 bg-accent text-white rounded-lg text-sm font-bold hover:bg-blue-700 shadow-lg shadow-accent/20 transition-all">✅ Approve & Save</button>
                    </div>
                </div>

                <input type="hidden" name="status" id="status-select" value="pending">
            </form>
        </div>
    </main>
</div>

<script>
    // Logic: Sidebar Toggle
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

    // Logic: Section Navigation
    function goSection(id, el) {
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active', 'bg-white/10', 'text-white'));
        el.classList.add('active', 'bg-white/10', 'text-white');
        document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: 'start' });
        if(window.innerWidth < 1024) closeSidebar();
    }

    // Logic: School Type Selection
    function setType(t, el) {
        document.querySelectorAll('.type-card').forEach(c => c.classList.remove('border-accent', 'bg-accent-soft'));
        el.classList.add('border-accent', 'bg-accent-soft');
        document.getElementById('type-value').value = t;
    }

    // Logic: Slug Generator
    function updateSlug(v) {
        const s = v.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
        document.getElementById('slug-preview').textContent = s || 'your-slug-here';
    }

    // Logic: Stats Calculator
    function updateStats() {
        const s = parseInt(document.getElementById('total-students').value) || 0;
        const t = parseInt(document.getElementById('total-teachers').value) || 0;
        document.getElementById('sv-students').textContent = s.toLocaleString('en-IN');
        document.getElementById('sv-teachers').textContent = t.toLocaleString('en-IN');
        document.getElementById('sv-ratio').textContent = t > 0 ? Math.round(s/t) + ':1' : '—';
    }

    // Logic: Submit with Animated Loader
    function submitAs(statusValue) {
        document.getElementById('status-select').value = statusValue;
        const overlay = document.getElementById('submit-overlay');
        overlay.classList.replace('hidden', 'flex');

        const steps = ['lstep-1', 'lstep-2', 'lstep-3'];
        steps.forEach((id, i) => {
            setTimeout(() => {
                const el = document.getElementById(id);
                el.classList.add('text-accent', 'font-medium');
                el.querySelector('.step-dot').innerHTML = '✓';
                el.querySelector('.step-dot').classList.replace('bg-surface-2', 'bg-green-100');
                el.querySelector('.step-dot').classList.add('text-green-600');
            }, i * 600);
        });

        setTimeout(() => document.getElementById('school-form').submit(), 2000);
    }

    // Initial Stats
    window.onload = updateStats;
</script>
</body>
</html>
