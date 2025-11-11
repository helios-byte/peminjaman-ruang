<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Reguler Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background-color: #f3f6fb;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 10px 0;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .navbar-nav .nav-link {
            color: #e2e8f0 !important;
            font-weight: 500;
            margin-right: 10px;
            border-radius: 8px;
            transition: 0.3s;
            padding: 8px 12px;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: #fff !important;
        }

        .navbar-toggler {
            border: none;
            background: rgba(255,255,255,0.2);
            border-radius: 6px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        /* Collapse background same as booking */
        @media (max-width: 992px) {
            .navbar-collapse {
                background: linear-gradient(90deg, #1e3a8a, #2563eb);
                border-radius: 10px;
                padding: 10px;
                margin-top: 10px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(rgba(30,58,138,0.75), rgba(37,99,235,0.75)),
                        url('https://images.unsplash.com/photo-1581092335107-25ef424df3f6?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: #fff;
            padding: 70px 20px;
            text-align: center;
            border-radius: 12px;
            margin-top: 20px;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .hero h2 {
            font-weight: 700;
            text-shadow: 0 3px 8px rgba(0,0,0,0.3);
        }
        .hero p {
            font-size: 1.1rem;
        }

        /* ===== MAIN CARD ===== */
        .main-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto 60px auto;
            animation: fadeInUp 0.6s ease;
        }

        /* ===== TAB BUTTON ===== */
        .tab-btn {
            background-color: #e2e8f0;
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 8px;
            margin: 5px;
            color: #1e3a8a;
            transition: all 0.3s ease;
        }
        .tab-btn.active,
        .tab-btn:hover {
            background-color: #2563eb;
            color: #fff;
            transform: scale(1.05);
        }

        /* ===== JADWAL CARD ===== */
        .jadwal-card {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .jadwal-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.08);
        }
        .jadwal-card h6 {
            color: #2563eb;
            font-weight: 600;
        }
        .jadwal-card .time {
            color: #334155;
            font-weight: 500;
        }
        .jadwal-card p {
            margin-bottom: 0;
            color: #475569;
        }

        .title-section {
            color: #1e3a8a;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
        }

        .no-jadwal {
            text-align: center;
            color: #94a3b8;
            padding: 15px 0;
            font-style: italic;
        }

        /* ===== ANIMASI ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .navbar-brand { font-size: 1rem; }
            .navbar-nav .nav-link { margin: 4px 0; }
            .dropdown-toggle span { display: none; }
        }

        @media (max-width: 768px) {
            .hero { padding: 50px 15px; margin-top: 15px; }
            .hero h2 { font-size: 1.5rem; }
            .hero p { font-size: 0.95rem; }
            .main-card { padding: 20px; border-radius: 12px; }
            .tab-btn { padding: 8px 14px; font-size: 14px; }
            .jadwal-card { padding: 14px 16px; }
        }

        @media (max-width: 480px) {
            .tab-btn {
                flex: 1 0 45%;
                margin: 4px;
                font-size: 13px;
                padding: 8px 10px;
            }
            .hero h2 { font-size: 1.3rem; }
            .hero p { font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Dashboard Peminjam</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li><a class="nav-link {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}" href="{{ route('peminjam.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjam.peminjaman.index') }}"><i class="bi bi-journal-plus"></i> Ajukan Peminjaman</a></li>
                <li><a class="nav-link active" href="{{ route('peminjam.jadwal_reguler') }}"><i class="bi bi-calendar-week"></i> Jadwal Reguler</a></li>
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

<!-- HERO -->
<div class="container">
    <div class="hero animate__animated animate__fadeIn">
        <h2>Jadwal Reguler Ruangan</h2>
        <p class="lead">Lihat daftar jadwal rutin dari Senin hingga Jumat.</p>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container">
    <div class="main-card">
        <h3 class="title-section">Daftar Jadwal Per Hari</h3>

        <!-- Tabs Hari -->
        <div class="d-flex justify-content-center flex-wrap mb-4">
            @php $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat']; @endphp
            @foreach ($hariList as $hari)
                <button class="tab-btn {{ $loop->first ? 'active' : '' }}" data-target="{{ strtolower($hari) }}">{{ $hari }}</button>
            @endforeach
        </div>

        <!-- Jadwal per Hari -->
        @foreach ($hariList as $hari)
            @php $jadwalHari = $jadwals->where('hari', $hari); @endphp
            <div class="jadwal-container" id="{{ strtolower($hari) }}" style="display: {{ $loop->first ? 'block' : 'none' }}">
                <h5 class="fw-bold mb-3 text-primary">{{ $hari }}</h5>
                @forelse ($jadwalHari as $j)
                    <div class="jadwal-card">
                        <h6><i class="bi bi-door-closed"></i> {{ $j->ruang->nama_ruang ?? '-' }}</h6>
                        <div class="time"><i class="bi bi-clock"></i> {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</div>
                        <p class="mt-2">{{ $j->kegiatan }}</p>
                    </div>
                @empty
                    <div class="no-jadwal">Belum ada jadwal untuk hari ini</div>
                @endforelse
            </div>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('.tab-btn').click(function(){
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        let target = $(this).data('target');
        $('.jadwal-container').hide();
        $('#' + target).fadeIn(250);
    });
});
</script>
</body>
</html>
