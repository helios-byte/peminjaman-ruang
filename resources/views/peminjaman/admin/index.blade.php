<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
        }

        /* SIDEBAR */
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

        /* MAIN CONTENT */
        .main-content {
            margin-left: 230px;
            padding: 30px;
        }

        /* TOPBAR */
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

        /* PROFILE DROPDOWN */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .user-info:hover {
            background: #e9f2ff;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
        }

        .profile-popup {
            position: absolute;
            top: 55px;
            right: 0;
            width: 230px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            display: none;
            z-index: 999;
        }

        .profile-popup .popup-header {
            text-align: center;
            padding: 15px;
        }

        .profile-popup .popup-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
        }

        .popup-item {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            transition: 0.2s;
        }

        .popup-item:hover {
            background: #f0f4ff;
        }

        /* TABLE */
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
    <a href="{{ route('peminjaman.admin.index') }}" class="{{ request()->routeIs('peminjaman.admin.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Kelola Peminjaman
    </a>
    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Kelola User
    </a>
    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i> Laporan
    </a>
    <a href="{{ route('peminjaman.admin.history') }}" class="{{ request()->routeIs('peminjaman.admin.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> History
    </a>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center">
            <h3 class="fw-bold text-primary mb-0">Kelola Peminjaman</h3>
            <span class="text-muted ms-2 fw-light">/ Peminjaman</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <form action="{{ route('peminjaman.admin.index') }}" method="GET" class="search-box">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID atau nama">
            </form>

            {{-- PROFILE DROPDOWN --}}
            <div class="user-info" id="userMenuToggle">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small class="text-muted">Admin</small>
                </div>

                <div id="profileDropdown" class="profile-popup">
                    <div class="popup-header">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="User" class="popup-avatar">
                        <h6 class="mt-2 mb-0 fw-semibold">{{ auth()->user()->name }}</h6>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    <hr class="my-2">
                    <a href="{{ route('profile.show') }}" class="popup-item">
                        <i class="bi bi-person-circle"></i> Lihat Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="popup-item w-100 border-0 bg-transparent text-start text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary mb-0">Daftar Peminjaman</h5>
        </div>

        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Peminjam</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $peminjaman)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peminjaman->user->name ?? '-' }}</td>
                        <td>{{ $peminjaman->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $peminjaman->tanggal }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($peminjaman->jam_mulai)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($peminjaman->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $peminjaman->keperluan }}</td>
                        <td>
                            <span class="badge bg-{{ $peminjaman->status == 'pending' ? 'warning' : ($peminjaman->status == 'disetujui' ? 'success' : 'danger') }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </td>
                        <td>
                            @if($peminjaman->status == 'pending')
                                <form action="{{ route('peminjaman.admin.approve', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui peminjaman ini?')">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('peminjaman.admin.reject', $peminjaman->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman ini?')">
                                        <i class="bi bi-x-circle"></i>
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

<script>
$(document).ready(function () {
    const dropdown = $('#profileDropdown');

    $('#userMenuToggle').on('click', function (e) {
        e.stopPropagation();
        dropdown.fadeToggle(150);
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#userMenuToggle, #profileDropdown').length) {
            dropdown.fadeOut(150);
        }
    });
});
</script>

</body>
</html>
