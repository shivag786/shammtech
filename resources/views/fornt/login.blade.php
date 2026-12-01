<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            animation: fadeIn 0.7s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e3c72;
        }

        .btn-custom {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            border: none;
            transition: 0.3s;
        }
        .btn-custom:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        .form-control {
            border-radius: 50px;
            height: 48px;
            padding-left: 20px;
        }

        .icon-eye {
            cursor: pointer;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="login-card">

                <!-- Header -->
                <div class="text-center mb-4">
                    <img src="{{ URL::to('/') }}/front_assets/images/logo/logo_new.png"
                         width="80" class="mb-3" 
                         style="filter: drop-shadow(0 3px 5px rgba(0,0,0,0.2));">
                    <p class="text-muted">Login to access your dashboard</p>
                </div>

                <!-- Form -->
                <form action="{{ URL::current() }}" method="POST" id="loginForm">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="Enter your email" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>

                        <div class="position-relative">
                            <input type="password" name="password" id="passwordField"
                                   class="form-control pe-5"
                                   placeholder="Enter your password" required>

                            <span class="position-absolute top-50 end-0 translate-middle-y me-3 icon-eye"
                                  onclick="togglePassword()">
                                <i id="eyeIcon" class="fa fa-eye-slash text-secondary"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Button -->
                    <button type="submit" id="loginBtn"
                            class="btn btn-custom w-100 py-2 fw-bold text-white rounded-pill">
                        🔑 Login
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>


<!-- Script -->
<script>
function togglePassword() {
    const input = document.getElementById('passwordField');
    const icon = document.getElementById('eyeIcon');

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    }
}

document.getElementById("loginForm").addEventListener("submit", function () {
    const btn = document.getElementById("loginBtn");
    btn.disabled = true;
    btn.innerHTML = "Processing...";
});
</script>

</body>
</html>
