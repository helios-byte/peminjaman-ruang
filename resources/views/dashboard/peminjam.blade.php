<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Peminjam</title>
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

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(rgba(30,58,138,0.65), rgba(37,99,235,0.65)),
                        url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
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

        /* ===== STAT CARDS ===== */
        .card-stat {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s;
            height: 100%;
        }
        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.15);
        }
        .card-stat h3 {
            font-size: 1.6rem;
            margin: 0;
            color: #1e3a8a;
        }
        .card-stat p {
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }
        .card-stat .icon {
            font-size: 32px;
            color: #2563eb;
            background: #e0ebff;
            padding: 12px;
            border-radius: 12px;
        }

        /* ===== TABLE ===== */
        .table-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            padding: 20px;
            overflow-x: auto;
        }
        .table th {
            background: #e9f2ff;
            color: #1e3a8a;
            font-weight: 600;
            font-size: 0.9rem;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .table td {
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: #f6f9ff;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .navbar-collapse {
                background: linear-gradient(90deg, #1e3a8a, #2563eb);
                border-radius: 10px;
                padding: 10px;
                margin-top: 10px;
            }
        }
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
            .card-stat {
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
                gap: 10px;
            }
            .card-stat .icon {
                align-self: flex-end;
            }
        }
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }
            .text-white.fw-semibold {
                font-size: 13px;
            }
            .table-container {
                padding: 10px;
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
                <li><a class="nav-link {{ request()->routeIs('peminjam.peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjam.peminjaman.index') }}"><i class="bi bi-journal-plus"></i> Ajukan Peminjaman</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.jadwal_reguler') ? 'active' : '' }}" href="{{ route('peminjam.jadwal_reguler') }}"><i class="bi bi-calendar-week"></i> Jadwal Reguler</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.jadwal_booking') ? 'active' : '' }}" href="{{ route('peminjam.jadwal_booking') }}"><i class="bi bi-calendar-check"></i> Jadwal Booking</a></li>
                <li><a class="nav-link {{ request()->routeIs('peminjam.history') ? 'active' : '' }}" href="{{ route('peminjam.history') }}"><i class="bi bi-clock-history"></i> History</a></li>
            </ul>

            @php
                $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                $now = now();
                $tanggalLengkap = $hari[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bulan[$now->month - 1] . ' ' . $now->year;
            @endphp

            <div class="text-white fw-semibold me-4 d-none d-lg-flex align-items-center">
                <i class="bi bi-calendar-event me-2"></i>
                <span>{{ $tanggalLengkap }}</span>
            </div>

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

<!-- ===== MAIN CONTENT ===== -->
<div class="container py-4">
    <div class="hero animate__animated animate__fadeIn">
        <h2>Booking Ruang dengan Mudah</h2>
        <p>Selamat datang, {{ auth()->user()->name }}. Atur dan pantau semua peminjaman ruangmu dengan cepat dan praktis.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $total ?? 0 }}</h3>
                    <p>Total Peminjaman</p>
                </div>
                <div class="icon"><i class="bi bi-journal-check"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $pending ?? 0 }}</h3>
                    <p>Pending</p>
                </div>
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $disetujui ?? 0 }}</h3>
                    <p>Disetujui</p>
                </div>
                <div class="icon"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $ditolak ?? 0 }}</h3>
                    <p>Ditolak</p>
                </div>
                <div class="icon"><i class="bi bi-x-circle"></i></div>
            </div>
        </div>
    </div>

    <div class="table-container animate__animated animate__fadeInUp">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h5 class="fw-semibold text-primary mb-2 mb-md-0">Peminjaman Terbaru Saya</h5>
            <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">Lihat Semua</a>
        </div>
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari peminjaman..." autocomplete="off">

        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="peminjamanTableBody">
                @forelse($latestPeminjaman ?? [] as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status == 'disetujui' ? 'success' : ($p->status == 'ditolak' ? 'danger' : 'warning') }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#searchInput').on('keyup', function () {
    let query = $(this).val();
    $.ajax({
        url: "{{ route('peminjam.search') }}",
        method: 'GET',
        data: { q: query },
        success: function (data) {
            let rows = '';
            if (data.length > 0) {
                data.forEach((p, i) => {
                    let statusClass = p.status === 'disetujui' ? 'success' :
                                      p.status === 'ditolak' ? 'danger' : 'warning';
                    rows += `
                        <tr class="animate__animated animate__fadeIn text-center">
                            <td>${i + 1}</td>
                            <td>${p.ruang.nama_ruang}</td>
                            <td>${p.tanggal}</td>
                            <td>${p.jam_mulai} - ${p.jam_selesai}</td>
                            <td><span class="badge bg-${statusClass}">${p.status}</span></td>
                        </tr>`;
                });
            } else {
                rows = `<tr><td colspan="5" class="text-muted">Tidak ada hasil ditemukan</td></tr>`;
            }
            $('#peminjamanTableBody').html(rows);
        },
        error: function () {
            $('#peminjamanTableBody').html('<tr><td colspan="5" class="text-danger">Terjadi kesalahan.</td></tr>');
        }
    });
});
</script>
</body>
</html>
