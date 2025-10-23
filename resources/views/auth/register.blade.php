<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6a1b9a, #f9a825);
        }
        .register-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .register-left {
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }
        .register-right {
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
        .btn-register {
            width: 100%;
            border-radius: 30px;
            background: linear-gradient(90deg, #f9a825, #6a1b9a);
            color: #fff;
            font-weight: bold;
        }
        .btn-register:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="register-card row g-0">
    <!-- Left Side (Image / Illustration) -->
    <div class="col-md-6 login-left">
        <img src="{{ asset('assets/loginUKK-removebg-preview.png') }}"
            alt="Register Illustration" class="img-fluid" style="max-height: 350px;">
    </div>

    <!-- Right Side (Form) -->
    <div class="col-md-6 register-right">
        <h3 class="mb-4 fw-bold text-center">CREATE YOUR <br><span class="text-primary">ACCOUNT</span></h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf

            <div class="mb-3 position-relative">
                <span class="input-icon">👤</span>
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>

            <div class="mb-3 position-relative">
                <span class="input-icon">📧</span>
                <input type="email" name="email" class="form-control" placeholder="Email address" required>
            </div>

            <div class="mb-3 position-relative">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-register">REGISTER</button>
        </form>

        <p class="text-center mt-3">
            Already have an account? <a href="/login" class="fw-bold text-decoration-none">Login Here</a>
        </p>
    </div>
</div>
</body>
</html>
