<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Peppo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle at 20% 20%, #dbeafe, #c7d2fe, #a5b4fc, #818cf8);
      background-size: cover;
      font-family: 'Inter', sans-serif;
    }
    .register-wrapper {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      padding: 40px;
      text-align: center;
    }
    .register-wrapper h3 {
      font-weight: 700;
      color: #111827;
      margin-bottom: 10px;
    }
    .register-wrapper p {
      color: #6b7280;
      margin-bottom: 30px;
    }
    .form-control {
      border-radius: 12px;
      padding: 12px 15px;
      border: 1px solid #e5e7eb;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: #6366f1;
      box-shadow: none;
    }
    .btn-register {
      width: 100%;
      border-radius: 12px;
      background-color: #6366f1;
      color: #fff;
      font-weight: 600;
      padding: 10px;
      transition: background 0.3s;
    }
    .btn-register:hover {
      background-color: #4f46e5;
    }
    .text-link {
      color: #6366f1;
      text-decoration: none;
      font-weight: 600;
    }
    .text-link:hover {
      text-decoration: underline;
    }
    .alert {
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="register-wrapper">
    <div class="mb-3">
      <h3>Create Account</h3>
      <p>Buat akun untuk mengakses layanan peminjaman ruang.</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger text-start">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="/register">
      @csrf
      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Full name" required>
      </div>
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email address" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
      </div>
      <button type="submit" class="btn btn-register">Sign up</button>
    </form>

    <p class="mt-4 small">Already have an account? <a href="/login" class="text-link">Sign in</a></p>
  </div>
</body>
</html>
