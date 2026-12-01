<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>School Management System | Admin Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        .login-card {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="max-w-[1000px] w-full grid md:grid-cols-2 bg-white rounded-3xl overflow-hidden login-card border border-slate-100">

        <!-- Left Side: Branding (ERP Image/Welcome) -->
        <div class="hidden md:flex bg-indigo-600 p-12 flex-col justify-between text-white">
            <div>
                <div class="flex items-center gap-2 mb-8">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i data-lucide="graduation-cap" class="w-8 h-8 text-white"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Emointel ERP</span>
                </div>
                <h2 class="text-4xl font-extrabold leading-tight">Managing Excellence <br> in Education.</h2>
                <p class="text-indigo-100 mt-4 text-lg">Centralized system for students, staff, and administration.</p>
            </div>
            <div class="text-indigo-200 text-sm">
                &copy; 2026 Emointel Solutions. All rights reserved.
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="p-8 md:p-14 bg-white">
            <div class="mb-10 text-center md:text-left">
                <h3 class="text-2xl font-bold text-slate-800">Admin Login</h3>
                <p class="text-slate-500 mt-1">Please enter your institutional credentials.</p>
            </div>

            <form id="erpLoginForm" class="space-y-6">
                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Institutional ID / Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                        <input type="text" id="username" name="username" required
                            class="block w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all text-slate-800"
                            placeholder="admin_101">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-sm font-semibold text-slate-700">Access Password</label>
                        <a href="#" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">Forgot Password?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="block w-full pl-12 pr-12 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all text-slate-800"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePass()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-indigo-600">
                            <i id="eyeIcon" data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" id="loginBtn"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-200 transition-all active:scale-[0.98] flex items-center justify-center gap-3 mt-4">
                    <span>Login to Dashboard</span>
                    <i data-lucide="arrow-right-circle" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePass() {
            const passField = $('#password');
            const icon = $('#eyeIcon');
            if (passField.attr('type') === 'password') {
                passField.attr('type', 'text');
                icon.attr('data-lucide', 'eye-off');
            } else {
                passField.attr('type', 'password');
                icon.attr('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // Professional AJAX Handling
        $('#erpLoginForm').on('submit', function(e) {
            e.preventDefault();

            // SweetAlert Processing State
            Swal.fire({
                title: 'Authenticating...',
                text: 'Connecting to School Secure Server',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: "/admin-login-process", // Aapka Laravel Route
                method: "POST",
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: $(this).serialize(),
                success: function(res) {
                    if(res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Successful',
                            text: 'Welcome back, Principal/Admin',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = res.redirect;
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unauthorized Access',
                        text: xhr.responseJSON.message || 'Invalid Credentials',
                        confirmButtonColor: '#4f46e5'
                    });
                }
            });
        });
    </script>
</body>
</html>
