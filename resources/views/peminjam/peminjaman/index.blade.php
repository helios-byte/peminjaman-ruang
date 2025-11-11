<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Peminjaman Ruang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Poppins', sans-serif;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 0.75rem 1rem;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.25rem;
        }
        .navbar-nav .nav-link {
            color: #e2e8f0 !important;
            font-weight: 500;
            margin-right: 10px;
            border-radius: 6px;
            padding: 8px 12px;
            transition: 0.3s;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff !important;
        }
        .dropdown-menu {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        @media (max-width: 992px) {
            .navbar-collapse {
                background: linear-gradient(90deg, #1e3a8a, #2563eb);
                border-radius: 10px;
                padding: 10px;
                margin-top: 10px;
            }
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(rgba(30,58,138,0.65), rgba(37,99,235,0.65)),
                        url('https://images.unsplash.com/photo-1596496050312-42b3d69b3b8f?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 16px;
            margin: 30px 0;
        }
        .hero h2 {
            font-weight: 700;
            font-size: 2rem;
            text-shadow: 0 2px 6px rgba(0,0,0,0.25);
        }
        .hero p {
            font-size: 1rem;
            opacity: 0.95;
        }

        /* ===== CARD GRID ===== */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .ruang-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .ruang-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 6px 16px rgba(37,99,235,0.15);
        }

        .ruang-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .ruang-card .card-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ruang-card h5 {
            font-weight: 600;
            color: #1e3a8a;
        }

        .ruang-card p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .ruang-card .btn {
            font-weight: 500;
            border-radius: 10px;
            transition: 0.3s;
        }

        .ruang-card .btn:hover {
            background-color: #1e40af;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero {
                padding: 40px 15px;
            }
            .hero h2 {
                font-size: 1.5rem;
            }
            .hero p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }
            .text-white.fw-semibold {
                font-size: 13px;
            }
            .hero {
                margin: 20px 0;
            }
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Dashboard Peminjam</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li><a class="nav-link {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}" href="{{ route('peminjam.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a></li>
                <li><a class="nav-link active" href="{{ route('peminjam.peminjaman.index') }}"><i class="bi bi-journal-plus"></i> Ajukan Peminjaman</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.jadwal_reguler') ? 'active' : '' }}" href="{{ route('peminjam.jadwal_reguler') }}"><i class="bi bi-calendar-week"></i> Jadwal Reguler</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.jadwal_booking') ? 'active' : '' }}" href="{{ route('peminjam.jadwal_booking') }}"><i class="bi bi-calendar-check"></i> Jadwal Booking</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.history') ? 'active' : '' }}" href="{{ route('peminjam.history') }}"><i class="bi bi-clock-history"></i> History</a></li>
            </ul>

            <div class="dropdown">
                <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" alt="user" width="38" height="38" class="rounded-circle me-2 border border-light">
                    <span>{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end mt-2">
                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-circle me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- ===== HERO ===== -->
<div class="container">
    <div class="hero animate__animated animate__fadeIn">
        <h2>Ajukan Peminjaman Ruang</h2>
        <p class="lead">Pilih ruang yang ingin kamu pinjam dan ajukan permohonan dengan mudah.</p>
    </div>
</div>

<!-- ===== DAFTAR RUANG ===== -->
<div class="container">
    <div class="card-container animate__animated animate__fadeInUp">
        @forelse($ruangs as $ruang)
        <div class="ruang-card">
            <img src="{{ $ruang->foto ?? 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $ruang->nama_ruang }}">
            <div class="card-body">
                <div>
                    <h5>{{ $ruang->nama_ruang }}</h5>
                    <p>{{ $ruang->deskripsi ?? 'Tidak ada deskripsi ruang.' }}</p>
                </div>
                <a href="{{ route('peminjam.ajukan', ['ruang_id' => $ruang->id]) }}" class="btn btn-primary w-100 mt-3">
                    <i class="bi bi-send"></i> Ajukan Peminjaman
                </a>
            </div>
        </div>
        @empty
            <div class="text-center text-muted w-100 py-5">Belum ada data ruang tersedia.</div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
