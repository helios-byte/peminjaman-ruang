<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Ruangan</title>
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
    <a href="/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/ruang" class="active"><i class="bi bi-building"></i> Kelola Ruangan</a>
    <a href="{{ route('jadwal_reguler.index') }}"><i class="bi bi-calendar-week"></i> Kelola Jadwal</a>
    <a href="/peminjaman"><i class="bi bi-journal-check"></i> Kelola Peminjaman</a>
    <a href="/users"><i class="bi bi-people"></i> Kelola User</a>
    <a href="/history"><i class="bi bi-clock-history"></i> History</a>
    <a href="/logout" class="text-light"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <h3 class="fw-bold text-primary">Kelola Ruangan</h3>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Daftar Ruangan</h5>
            <a href="{{ route('ruang.create') }}" class="btn btn-sm btn-outline-blue fw-semibold">
                <i class="bi bi-plus-circle"></i> Tambah Ruangan
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Ruang</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ruangs as $ruang)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $ruang->kode_ruang }}</td>
                        <td>{{ $ruang->nama_ruang }}</td>
                        <td>{{ $ruang->kapasitas }}</td>
                        <td>{{ $ruang->lokasi }}</td>
                        <td>
                            <span class="badge bg-{{ $ruang->status == 'AVAILABLE' ? 'success' : 'danger' }}">
                                {{ $ruang->status }}
                            </span>
                        </td>
                        <td>
                            @if($ruang->foto)
                                <img src="{{ asset('storage/'.$ruang->foto) }}" width="70" class="rounded">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('ruang.edit', $ruang->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('ruang.destroy', $ruang->id) }}" method="POST" style="display:inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus ruangan ini?')" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data ruangan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
