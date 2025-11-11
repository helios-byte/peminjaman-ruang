<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- penting untuk responsif -->
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff, #f8fafc);
            font-family: 'Poppins', sans-serif;
        }

        .profile-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            padding: 30px;
            max-width: 480px;
            margin: auto;
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .profile-img {
            width: 90px;
            height: 90px;
            border: 3px solid #2563eb;
            border-radius: 50%;
            object-fit: cover;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #1e3a8a;
        }

        .alert {
            border-radius: 10px;
        }

        /* Responsif */
        @media (max-width: 576px) {
            .profile-card {
                padding: 20px;
            }
            .profile-img {
                width: 70px;
                height: 70px;
            }
            h5 {
                font-size: 1rem;
            }
            .btn {
                font-size: 0.9rem;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="profile-card text-center">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}" alt="Avatar" class="profile-img mb-3">
        <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
        <p class="text-muted mb-4">{{ $user->email }}</p>

        {{-- Pesan sukses / info --}}
        @if(session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-warning py-2">{{ session('info') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="text-start mt-4">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru (Opsional)</label>
                <input type="password" name="new_password" class="form-control" placeholder="••••••••">
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="new_password_confirmation" class="form-control" placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100 mt-2"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
