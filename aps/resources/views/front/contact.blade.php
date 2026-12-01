<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us — EmoIntel Platform</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Premium Institutional & Brand Typography Combination -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Baloo+2:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root { --primary: #F97316; --secondary: #0EA5E9; --dark: #0F172A; --light: #F8FAFC; }
    * { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; background: #F8FAFC; overflow-x: hidden; }
    h1, h2, h3, h4, .brand-font { font-family: 'Baloo 2', cursive; }
    .navbar { backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }
    .hero-bg { background: linear-gradient(135deg, #FFF7ED 0%, #EFF6FF 50%, #F0FDF4 100%); position: relative; }
    .btn-primary { background: linear-gradient(135deg, #F97316, #EA580C); color: white; border-radius: 6px; padding: 12px 28px; font-weight: 600; font-size: 15px; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .btn-primary:hover { transform: translateY(-1px); opacity: 0.95; }
    .section-tag { display: inline-block; background: #FFF7ED; color: #EA580C; border: 1px solid #FED7AA; border-radius: 4px; padding: 4px 12px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; }

    /* Left-Border Highlights Dynamic Framework Cards */
    .institutional-block { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03); border-left: 4px solid var(--primary); }
    #mobile-menu { display: none; } #mobile-menu.open { display: block; }

    /* Smooth Animations for Toast Messages */
    .toast-anim { animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes slideIn { from { transform: translateY(1rem); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  </style>
</head>
<body class="bg-light text-dark">

<!-- ===================== DYNAMIC NAVBAR ===================== -->
<nav class="navbar fixed top-0 left-0 right-0 z-50 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-2">
        <a href="/" class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-md flex items-center justify-center" style="background:linear-gradient(135deg,#F97316,#EA580C)">
            <span class="text-white font-bold text-xs">EI</span>
          </div>
          <span class="text-xl font-extrabold tracking-tight text-slate-900 brand-font">
            <span style="color:#F97316">Emo</span><span>intel</span>
          </span>
        </a>
      </div>

      <!-- Desktop Nav Menu Loop (DB Data Framework) -->
      <div class="hidden lg:flex items-center gap-1">
        <a href="/" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">Home</a>

        @foreach($menuTree as $menu)
          @if(count($menu['submenus']) > 0)
            <div class="relative group">
              <button class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 flex items-center gap-1 transition-colors cursor-pointer">
                {{ $menu['name'] }} <i class="fa fa-chevron-down text-xs mt-0.5 opacity-70"></i>
              </button>
              <div class="absolute top-full left-0 bg-white rounded-lg shadow-lg py-2 w-48 opacity-0 group-hover:opacity-100 transition-all pointer-events-none group-hover:pointer-events-auto border border-slate-200">
                @foreach($menu['submenus'] as $sub)
                  <a href="{{ route('front.submenu.show', $sub['id']) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-orange-600">
                    {{ $sub['name'] }}
                  </a>
                @endforeach
              </div>
            </div>
          @else
            <a href="/#cat-{{ $menu['id'] }}" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">
              {{ $menu['name'] }}
            </a>
          @endif
        @endforeach

        <a href="{{ url('/contact') }}" class="px-3 py-2 text-sm font-semibold text-orange-600 transition-colors">Contact</a>
      </div>

      <div class="hidden lg:flex items-center gap-4">
        <a href="#" class="text-sm font-semibold text-slate-700 hover:text-orange-600 transition-colors">Login</a>
        <a href="#" class="btn-primary text-sm py-2 px-4 shadow-none rounded-[6px]">Enroll Now</a>
      </div>

      <button onclick="document.getElementById('mobile-menu').classList.toggle('open')" class="lg:hidden p-2 text-slate-700">
        <i class="fa fa-bars text-xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Drawer View -->
  <div id="mobile-menu" class="lg:hidden bg-white border-t border-slate-200 px-4 pb-4">
    <div class="flex flex-col gap-1 pt-3">
      <a href="/" class="py-2 font-semibold text-slate-800 border-b border-slate-100">Home</a>
      @foreach($menuTree as $menu)
        @if(count($menu['submenus']) > 0)
          <div class="border-b border-slate-100 py-2">
            <span class="font-bold text-slate-400 text-xs uppercase block mb-1">{{ $menu['name'] }}</span>
            <div class="pl-3 flex flex-col gap-1">
              @foreach($menu['submenus'] as $sub)
                <a href="{{ route('front.submenu.show', $sub['id']) }}" class="text-sm font-semibold text-slate-700 hover:text-orange-600">{{ $sub['name'] }}</a>
              @endforeach
            </div>
          </div>
        @else
          <a href="/#cat-{{ $menu['id'] }}" class="py-2 font-semibold text-slate-800 border-b border-slate-100">{{ $menu['name'] }}</a>
        @endif
      @endforeach
      <a href="{{ url('/contact') }}" class="py-2 font-semibold text-orange-600 border-b border-slate-100">Contact</a>
      <a href="#" class="btn-primary text-center mt-3 block rounded-[6px]">Enroll Now</a>
    </div>
  </div>
</nav>

<!-- ===================== MAIN HUB ROUTER SECTION ===================== -->
<section id="contact" class="py-28 hero-bg min-h-screen flex items-center">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 w-full">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- LEFT SIDE PANEL: Operational Institutional Meta & Desk Info (5 Columns) -->
      <div class="lg:col-span-5 space-y-6">
        <div>
          <div class="section-tag">Support Desk Matrix</div>
          <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-3">Connect With Us</h1>
          <p class="text-sm text-slate-500 leading-relaxed">Have questions about our training systems, modules, or registration protocols? Submit your details directly to our central response database.</p>
        </div>

        <!-- Communications Hub Boxes Layout (Matches your design language) -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 space-y-5 shadow-sm">

          <!-- Office Node Address -->
          <div class="flex gap-4 items-start">
            <div class="w-10 h-10 rounded bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-600 shrink-0">
              <i class="fa-solid fa-building-shield text-sm"></i>
            </div>
            <div>
              <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Central Headquarters</h5>
              <p class="text-sm font-bold text-slate-900 mt-0.5">EmoIntel Hub Node, Sector 62</p>
              <p class="text-xs text-slate-500 font-medium mt-0.5">Noida, Uttar Pradesh, India</p>
            </div>
          </div>

          <!-- Electronic Mail Terminal -->
          <div class="flex gap-4 items-start border-t border-slate-100 pt-4">
            <div class="w-10 h-10 rounded bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 shrink-0">
              <i class="fa-solid fa-envelope-open-text text-sm"></i>
            </div>
            <div>
              <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Electronic Support Mail</h5>
              <p class="text-sm font-bold text-slate-900 mt-0.5 hover:text-sky-600 transition-colors"><a href="mailto:support@emointel.com">support@emointel.com</a></p>
              <p class="text-xs text-slate-500 font-medium mt-0.5">Operational turnaround: under 24 hours</p>
            </div>
          </div>

          <!-- System Network Operations uptime -->
          <div class="flex gap-4 items-start border-t border-slate-100 pt-4">
            <div class="w-10 h-10 rounded bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600 shrink-0">
              <i class="fa-solid fa-clock-rotate-left text-sm"></i>
            </div>
            <div>
              <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Console Availability</h5>
              <p class="text-sm font-bold text-slate-900 mt-0.5">Monday — Saturday</p>
              <p class="text-xs text-slate-500 font-medium mt-0.5">09:00 AM to 06:00 PM IST</p>
            </div>
          </div>

        </div>

        <!-- Portal Safety Notice Message -->
        <div class="bg-slate-900 text-slate-400 p-4 rounded-xl text-[11px] font-medium leading-relaxed shadow-sm border border-slate-800 flex items-start gap-2">
          <i class="fa-solid fa-shield-halved text-orange-500 text-sm shrink-0 mt-0.5"></i>
          <span><strong>Security Protocol Notice:</strong> Every operational package passing into our communications buffer is encrypted and double-checked against structural scripts to prevent injection parameters. Your data privacy remains secure.</span>
        </div>
      </div>

      <!-- RIGHT SIDE PANEL: Core Institutional Data Entry Ledger Sheet (7 Columns) -->
      <div class="lg:col-span-7">
        <div class="institutional-block bg-white p-6 md:p-8 border border-slate-200 shadow-sm">
          <h3 class="text-xl font-bold text-slate-900 mb-1 flex items-center gap-2">
            <i class="fa-solid fa-file-signature text-slate-700"></i> Dispatch Communication Sheet
          </h3>
          <p class="text-xs text-slate-500 mb-6 border-b border-slate-100 pb-3">Fill out all standard institutional parameter inputs below to submit clean data logs.</p>

          <!-- Asynchronous Data Submission Form Interface -->
          <form id="institutionalContactForm" class="space-y-4">
            <!-- Security Anti-Forgery Field Payload Validation -->
            <input type="hidden" id="form_csrf" value="{{ csrf_token() }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Legal Name</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs"><i class="fa-solid fa-user"></i></span>
                  <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-50 border border-slate-200 rounded pl-9 pr-3 py-2 text-sm font-medium focus:outline-none focus:border-orange-500 focus:bg-white transition-all">
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs"><i class="fa-solid fa-envelope"></i></span>
                  <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 rounded pl-9 pr-3 py-2 text-sm font-medium focus:outline-none focus:border-orange-500 focus:bg-white transition-all">
                </div>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Subject Matter Reference</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs"><i class="fa-solid fa-circle-info"></i></span>
                <input type="text" name="subject" required placeholder="Query regarding Course Enrollment Architecture" class="w-full bg-slate-50 border border-slate-200 rounded pl-9 pr-3 py-2 text-sm font-medium focus:outline-none focus:border-orange-500 focus:bg-white transition-all">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Detailed Message Log</label>
              <textarea name="message" rows="5" required placeholder="Type your context query details here..." class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-sm font-medium focus:outline-none focus:border-orange-500 focus:bg-white transition-all"></textarea>
            </div>

            <!-- Client Notification Alert Area Container (Dynamically Inserted via JS) -->
            <div id="formAlertBox" class="hidden"></div>

            <!-- Execution Control Button Core -->
            <button type="submit" id="submitBtn" class="w-full bg-slate-900 text-white font-semibold rounded text-xs py-3 px-4 shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-paper-plane"></i> Send Message Data
            </button>
          </form>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===================== FIXED NOTIFICATION TOAST OVERLAY FRAMEWORK ===================== -->
<div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full px-4 sm:px-0"></div>

<!-- ===================== INSTITUTIONAL FOOTER ===================== -->
<footer class="bg-slate-900 text-slate-400 py-8 text-center text-xs border-t border-slate-800 tracking-wider">
  <p>&copy; 2026 EmoIntel Platform. Educational Framework Operations. All rights reserved.</p>
</footer>

<!-- ===================== ASYNCHRONOUS CONTROLLER PIPELINE AJAX ===================== -->
<script>
document.getElementById('institutionalContactForm').addEventListener('submit', async function(e) {
    e.preventDefault(); // Stop standard traditional HTTP request loops

    const form = this;
    const btn = document.getElementById('submitBtn');
    const alertBox = document.getElementById('formAlertBox');
    const csrfToken = document.getElementById('form_csrf').value;
    const toastContainer = document.getElementById('toastContainer');

    // UI state locking animation trigger
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-circle-notch animate-spin"></i> Synchronizing Package Data...';

    // Initialize Alert Screen States
    alertBox.className = "hidden";
    alertBox.innerHTML = "";

    // Gather system form payload fields
    const formData = new FormData(form);

    try {
        // Dynamic fetch matching named router parameters
        const response = await fetch("{{ route('contact.submit') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            // Success Matrix Configuration
            showToast('success', result.message || 'Data saved successfully!');
            form.reset(); // Flush entries clean
        } else {
            // Error Handling: Capture Backend Request Exception Validation Blocks
            let errorDetails = '';
            if (result.errors) {
                errorDetails = `<ul class="list-disc pl-4 mt-1 space-y-0.5 text-xs">
                    ${result.errors.map(err => `<li>${err}</li>`).join('')}
                </ul>`;
            } else {
                errorDetails = `<p class="text-xs mt-0.5">${result.message}</p>`;
            }

            alertBox.className = "p-3 rounded border bg-red-50 border-red-200 text-red-700 block space-y-1";
            alertBox.innerHTML = `
                <div class="flex items-center gap-2 font-bold text-xs">
                    <i class="fa-solid fa-triangle-exclamation"></i> Transaction Registry Blocked:
                </div>
                ${errorDetails}
            `;
            showToast('error', 'Form submission failed. Please verify fields.');
        }
    } catch (error) {
        // Endpoint failure exception handling
        alertBox.className = "p-3 rounded border bg-amber-50 border-amber-200 text-amber-800 block text-xs font-semibold";
        alertBox.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Connection node fault linking to server dataset endpoint.';
        showToast('error', 'Network failure interfacing database pipeline.');
        console.error('System Pipeline Log Exception:', error);
    } finally {
        // Unlock button execution states
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Message Data';
    }

    // Premium Toast Rendering Component Closure Logic
    function showToast(type, text) {
        const toast = document.createElement('div');
        toast.className = `toast-anim p-4 rounded-lg shadow-lg border text-white text-xs font-semibold flex items-center justify-between gap-3 ${
            type === 'success' ? 'bg-emerald-600 border-emerald-500' : 'bg-rose-600 border-rose-500'
        }`;

        const icon = type === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation';

        toast.innerHTML = `
            <div class="flex items-center gap-2">
                <i class="${icon} text-sm"></i>
                <span>${text}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100"><i class="fa-solid fa-xmark"></i></button>
        `;

        toastContainer.appendChild(toast);

        // Auto dismiss sequence logs
        setTimeout(() => {
            if(toast) toast.remove();
        }, 5000);
    }
});
</script>

</body>
</html>
