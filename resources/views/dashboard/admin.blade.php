<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #1e3a8a);
            color: #fff;
            position: fixed;
            width: 230px;
            top: 0;
            left: 0;
            padding: 25px 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
        }

        .sidebar h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: #e2e8f0;
            display: flex;
            align-items: center;
            padding: 12px 25px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a i {
            margin-right: 10px;
            font-size: 18px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #ffffff;
            border-radius: 8px;
            color: #fff;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 230px;
            padding: 30px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-box input {
            border: none;
            background: #e8eef7;
            padding: 8px 15px;
            border-radius: 25px;
            width: 250px;
        }

        .search-box input:focus {
            outline: none;
            background: #dee6f5;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
        }

        /* ===== CARD STAT ===== */
        .card-stat {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s;
        }

        .card-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.08);
        }

        .card-stat .icon {
            font-size: 28px;
            color: #0d6efd;
            background: #e0ebff;
            padding: 10px;
            border-radius: 10px;
        }

        .card-stat h3 {
            margin: 0;
            font-weight: 700;
            color: #1e293b;
        }

        .card-stat p {
            margin: 0;
            color: #6b7280;
            font-size: 15px;
        }

        /* ===== TABLE ===== */
        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            padding: 20px;
        }

        .table th {
            background: #e9f2ff;
            color: #1e3a8a;
        }

        .btn-outline-blue {
            border-color: #0d6efd;
            color: #0d6efd;
        }

        .btn-outline-blue:hover {
            background: #0d6efd;
            color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar { position: relative; width: 100%; height: auto; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Admin Panel</h4>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('ruang.index') }}" class="{{ request()->routeIs('ruang.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Kelola Ruangan
    </a>
    <a href="{{ route('jadwal_reguler.index') }}" class="{{ request()->routeIs('jadwal_reguler.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-week"></i> Kelola Jadwal
    </a>
    <a href="{{ route('admin.peminjaman.index') }}" class="{{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Kelola Peminjaman
    </a>
    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Kelola User
    </a>
    <a href="{{ route('petugas.history') }}" class="{{ request()->routeIs('petugas.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> History
    </a>
    <a href="{{ route('logout') }}" class="text-light">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>


<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <h3 class="fw-bold text-primary">Dashboard</h3>
        <div class="d-flex align-items-center gap-4">
            <div class="search-box">
                <input type="text" placeholder="Search here">
            </div>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $totalRuangan ?? 0 }}</h3>
                    <p>Jumlah Ruangan</p>
                </div>
                <div class="icon"><i class="bi bi-building"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $totalPeminjaman ?? 0 }}</h3>
                    <p>Total Peminjaman</p>
                </div>
                <div class="icon"><i class="bi bi-journal-check"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $pendingPeminjaman ?? 0 }}</h3>
                    <p>Peminjaman Pending</p>
                </div>
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card-stat">
                <div>
                    <h3>{{ $totalUsers ?? 0 }}</h3>
                    <p>Jumlah User</p>
                </div>
                <div class="icon"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Peminjaman Terbaru</h5>
            <a href="/peminjaman" class="btn btn-sm btn-outline-blue fw-semibold">Lihat Semua</a>
        </div>
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Peminjam</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestPeminjaman as $p)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->ruang->nama_ruang }}</td>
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
                        <td colspan="6" class="text-center text-muted">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
