<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f9a825, #6a1b9a);
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .login-left {
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }
        .login-right {
            padding: 40px;
        }
        .form-control {
            border-radius: 30px;
            padding-left: 45px;
        }
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #6c757d;
        }
        .btn-login {
            width: 100%;
            border-radius: 30px;
            background: linear-gradient(90deg, #6a1b9a, #f9a825);
            color: #fff;
            font-weight: bold;
        }
        .btn-login:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="login-card row g-0">
    <!-- Left Side (Image / Illustration) -->
    <div class="col-md-6 login-left">
        <img src="{{ asset('assets/loginUKK-removebg-preview.png') }}"
             alt="Login Illustration" class="img-fluid" style="max-height: 350px;">
    </div>

    <!-- Right Side (Form) -->
    <div class="col-md-6 login-right">
        <h3 class="mb-4 fw-bold text-center">WELCOME BACK <br><span class="text-primary">LOGIN PAGE</span></h3>

        @if(session('error'))
            <p class="text-danger text-center">{{ session('error') }}</p>
        @endif

        <form method="POST" action="/login">
            @csrf   {{-- penting untuk hindari error Page Expired --}}

            <div class="mb-3 position-relative">
                <span class="input-icon">📧</span>
                <input type="email" name="email" class="form-control" placeholder="Email address" required>
            </div>

            <div class="mb-3 position-relative">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <a href="#" class="text-muted small">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-login">SIGN IN</button>
        </form>

        <p class="text-center mt-3">
            Don’t have an account? <a href="/register" class="fw-bold text-decoration-none">Create an Account</a>
        </p>
    </div>
</div>
</body>
</html>
