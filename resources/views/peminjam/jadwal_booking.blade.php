<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Booking Ruangan</title>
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
            background: linear-gradient(rgba(30,58,138,0.7), rgba(37,99,235,0.7)),
                        url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 16px;
            margin: 30px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .hero h2 {
            font-weight: 700;
            font-size: 2rem;
            text-shadow: 0 3px 8px rgba(0,0,0,0.3);
        }
        .hero p {
            font-size: 1rem;
            opacity: 0.95;
        }

        /* ===== TABLE CONTAINER ===== */
        .table-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            padding: 25px;
            overflow-x: auto;
            animation: fadeInUp 0.6s ease;
        }

        .table th {
            background: #e9f2ff;
            color: #1e3a8a;
            font-weight: 600;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }

        .badge-status {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 8px;
        }

        /* ===== SEARCH ===== */
        #searchBooking {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            transition: 0.3s;
        }
        #searchBooking:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
            outline: none;
        }

        /* ===== ANIMASI ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero { padding: 40px 15px; }
            .hero h2 { font-size: 1.5rem; }
            .hero p { font-size: 0.9rem; }

            #searchBooking { width: 100%; margin-top: 10px; }
            .table th, .table td { font-size: 0.85rem; white-space: nowrap; }
        }

        @media (max-width: 480px) {
            table thead { display: none; }
            table, table tbody, table tr, table td { display: block; width: 100%; }
            table tr {
                background: #f9fafb;
                margin-bottom: 10px;
                border-radius: 10px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.05);
                padding: 10px 12px;
            }
            table td {
                text-align: left;
                padding: 6px 10px;
                font-size: 0.9rem;
                position: relative;
            }
            table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #1e3a8a;
                display: block;
                margin-bottom: 2px;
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
                <li><a class="nav-link {{ request()->routeIs('peminjam.peminjaman.index') ? 'active' : '' }}" href="{{ route('peminjam.peminjaman.index') }}"><i class="bi bi-journal-plus"></i> Ajukan Peminjaman</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.jadwal_reguler') ? 'active' : '' }}" href="{{ route('peminjam.jadwal_reguler') }}"><i class="bi bi-calendar-week"></i> Jadwal Reguler</a></li>
                <li><a class="nav-link active" href="{{ route('peminjam.jadwal_booking') }}"><i class="bi bi-calendar-check"></i> Jadwal Booking</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.history') ? 'active' : '' }}" href="{{ route('peminjam.history') }}"><i class="bi bi-clock-history"></i> History</a></li>
            </ul>

            <!-- User Dropdown -->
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
        <h2>Jadwal Booking Ruangan</h2>
        <p class="lead">Lihat daftar semua ruangan yang telah dibooking dan disetujui oleh petugas.</p>
    </div>
</div>

<!-- ===== TABLE ===== -->
<div class="container">
    <div class="table-container animate__animated animate__fadeInUp">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h5 class="fw-semibold text-primary mb-2 mb-md-0">
                <i class="bi bi-calendar-check me-2"></i> Daftar Jadwal Booking
            </h5>
            <input type="text" id="searchBooking" class="form-control w-auto" placeholder="Cari ruang..." autocomplete="off">
        </div>

        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Peminjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="bookingTable">
                @forelse($jadwalBooking as $j)
                    <tr>
                        <td data-label="#"> {{ $loop->iteration }}</td>
                        <td data-label="Ruang"> {{ $j->ruang->nama_ruang ?? '-' }}</td>
                        <td data-label="Tanggal"> {{ \Carbon\Carbon::parse($j->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</td>
                        <td data-label="Jam"> {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                        <td data-label="Peminjam"> {{ $j->user->name ?? '-' }}</td>
                        <td data-label="Status"><span class="badge bg-success badge-status">Disetujui</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted">Belum ada ruangan yang dibooking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#searchBooking').on('keyup', function () {
    let value = $(this).val().toLowerCase();
    $('#bookingTable tr').filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});
</script>
</body>
</html>
