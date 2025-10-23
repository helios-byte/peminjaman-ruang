<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Peminjaman</title>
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

        /* ===== TABLE CONTAINER ===== */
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
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('ruang.index') }}"><i class="bi bi-building"></i> Kelola Ruangan</a>
    <a href="{{ route('jadwal_reguler.index') }}"><i class="bi bi-calendar-week"></i> Kelola Jadwal</a>
    <a href="{{ route('admin.peminjaman.index') }}" class="active"><i class="bi bi-journal-check"></i> Kelola Peminjaman</a>
    <a href="{{ route('users.index') }}"><i class="bi bi-people"></i> Kelola User</a>
    <a href="{{ route('admin.peminjaman.history') }}"><i class="bi bi-clock-history"></i> History</a>
    <a href="{{ route('logout') }}" class="text-light"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <h3 class="fw-bold text-primary">Kelola Peminjaman</h3>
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

    <!-- TABLE -->
    <div class="table-container">
        <h5 class="fw-semibold text-primary mb-3">Daftar Peminjaman</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Peminjam</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($p->jam_selesai)->format('H:i') }}</td>
                        <td>{{ $p->keperluan }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status == 'pending' ? 'warning' : ($p->status == 'disetujui' ? 'success' : 'danger') }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            @if($p->status == 'pending')
                                <form action="{{ route('admin.peminjaman.approve', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.peminjaman.reject', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
