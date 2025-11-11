<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            overflow-x: hidden;
        }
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
            z-index: 1000;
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
        .main-content {
            margin-left: 250px;
            padding: 30px 40px;
            min-height: 100vh;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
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
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            transition: 0.3s;
            position: relative;
        }
        .user-info:hover { background: #e9f2ff; }
        .user-info img {
            width: 40px; height: 40px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
        }
        .profile-popup {
            position: absolute;
            top: 60px; right: 0;
            width: 230px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            display: none;
            animation: fadeIn 0.25s ease;
            z-index: 999;
        }
        .profile-popup .popup-header {
            padding: 15px 10px 5px;
            text-align: center;
        }
        .profile-popup .popup-avatar {
            width: 60px; height: 60px;
            border-radius: 50%;
            border: 3px solid #0d6efd;
        }
        .profile-popup .popup-body {
            display: flex; flex-direction: column; padding: 10px 0;
        }
        .profile-popup .popup-item {
            padding: 10px 18px;
            color: #1e293b;
            text-decoration: none;
            display: flex; align-items: center;
            transition: 0.3s;
        }
        .profile-popup .popup-item i { margin-right: 8px; font-size: 16px; }
        .profile-popup .popup-item:hover {
            background: #e9f2ff;
            color: #0d6efd;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-stat {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            display: flex; align-items: center; justify-content: space-between;
            transition: 0.3s; position: relative; z-index: 1;
        }
        .card-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.2);
            z-index: 2;
        }
        .card-stat .icon {
            font-size: 28px;
            color: #0d6efd;
            background: #e0ebff;
            padding: 10px;
            border-radius: 10px;
        }
        .card-stat h3 { margin: 0; font-weight: 700; color: #1e293b; }
        .card-stat p { margin: 0; color: #6b7280; font-size: 15px; }
        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            padding: 20px;
            overflow-x: auto;
        }
        .table th {
            background: #e9f2ff;
            color: #1e3a8a;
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
    <h4>Petugas Panel</h4>
    <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('petugas.jadwal.index') }}" class="{{ request()->routeIs('petugas.jadwal.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-week"></i> Kelola Jadwal
    </a>
    <a href="{{ route('petugas.peminjaman.index') }}" class="{{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Kelola Peminjaman
    </a>
    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i> Laporan
    </a>
    <a href="{{ route('petugas.history') }}" class="{{ request()->routeIs('petugas.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> History
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <h3 class="fw-bold text-primary">Dashboard</h3>

        <div class="d-flex align-items-center gap-4 flex-wrap">
            <div class="search-box">
                <input type="text" placeholder="Cari data...">
            </div>

            <div class="user-info" id="userMenuToggle">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small class="text-muted">Petugas</small>
                </div>

                <!-- DROPDOWN -->
                <div id="profileDropdown" class="profile-popup">
                    <div class="popup-header">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="popup-avatar" alt="user">
                        <h6 class="mt-2 mb-0 fw-semibold">{{ auth()->user()->name }}</h6>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    <hr class="my-2">
                    <div class="popup-body">
                        <a href="{{ route('profile.show') }}" class="popup-item">
                            <i class="bi bi-person-circle"></i> Lihat Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                            @csrf
                            <button 
                                type="submit" 
                                class="popup-item text-danger w-100 border-0 bg-transparent text-start"
                                onclick="event.stopPropagation();"
                            >
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-stat">
                <div>
                    <h3>{{ $totalPeminjaman ?? 0 }}</h3>
                    <p>Total Peminjaman</p>
                </div>
                <div class="icon"><i class="bi bi-journal-check"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat">
                <div>
                    <h3>{{ $pendingPeminjaman ?? 0 }}</h3>
                    <p>Peminjaman Pending</p>
                </div>
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat">
                <div>
                    <h3>{{ $approvedPeminjaman ?? 0 }}</h3>
                    <p>Peminjaman Disetujui</p>
                </div>
                <div class="icon"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Peminjaman Terbaru</h5>
            <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">Lihat Semua</a>
        </div>
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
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
                    <tr>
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
                    <tr><td colspan="6" class="text-muted">Belum ada data peminjaman</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
    const dropdown = $('#profileDropdown');
    const toggleBtn = $('#userMenuToggle');

    toggleBtn.on('click', function(e){
        e.stopPropagation();
        dropdown.fadeToggle(150);
    });

    $(document).on('click', function(e){
        if (!$(e.target).closest('#profileDropdown, #userMenuToggle').length) {
            dropdown.fadeOut(150);
        }
    });

    dropdown.on('click', function(e){ e.stopPropagation(); });

    $('input[placeholder="Cari data..."]').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('table tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>

</body>
</html>
