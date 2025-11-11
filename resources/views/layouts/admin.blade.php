<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            margin: 0;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            height: 100vh;
            background: #0d6efd;
            color: white;
            position: fixed;
            width: 240px;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
        }

        .sidebar .brand {
            padding: 25px 20px;
            font-weight: bold;
            font-size: 22px;
            text-align: center;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 14px 25px;
            border-radius: 10px;
            margin: 5px 15px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar a:hover, .sidebar a.active {
            background: white;
            color: #0d6efd;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        /* ===== NAVBAR / TOPBAR ===== */
        .navbar-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 12px;
            padding: 10px 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        /* ===== CARD STAT ===== */
        .card-stat {
            border-radius: 15px;
            background: white;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .card-stat .icon {
            font-size: 28px;
            color: #0d6efd;
        }

        /* ===== TABLE SECTION ===== */
        .table-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 10px;
            color: #6c757d;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 0;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="brand">Accusoft</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('ruang.index') }}" class="{{ request()->routeIs('ruang.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Kelola Ruangan
            </a>
            <a href="{{ route('jadwal_reguler.index') }}" class="{{ request()->routeIs('jadwal_reguler.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i> Kelola Jadwal
            </a>
            <a href="{{ route('peminjaman.admin.index') }}" class="{{ request()->is('admin/peminjaman*') ? 'active' : '' }}">Kelola Peminjaman</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Kelola User
            </a>
            <a href="{{ route('peminjaman.admin.history') }}" class="{{ request()->routeIs('peminjaman.admin.history') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> History
            </a>
        </div>
        <div>
            <a href="{{ route('logout') }}" class="text-center text-light mb-3">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="navbar-custom">
            <h4>@yield('page-title', 'Dashboard')</h4>
            <div>
                <span class="fw-semibold">{{ auth()->user()->name }}</span>
                <small class="text-muted d-block">Admin</small>
            </div>
        </div>

        @yield('content')

        <footer>
            <small>&copy; {{ date('Y') }} Accusoft - Sistem Peminjaman Ruangan</small>
        </footer>
    </div>

    @yield('scripts')
</body>
</html>
