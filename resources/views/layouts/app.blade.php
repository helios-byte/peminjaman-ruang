
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Peminjaman Ruang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ===== RESET & GLOBAL ===== */
        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            overflow-x: hidden; /* hilangkan scroll horizontal */
        }

        body {
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 230px;
            background: linear-gradient(180deg, #0d6efd, #1e3a8a);
            color: #fff;
            padding: 25px 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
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
            margin-left: 230px; /* beri ruang agar tidak tertutup sidebar */
            flex: 1;
            padding: 30px;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-box {
            position: relative;
            background: #f8f9fa;
            border-radius: 50px;
            padding: 6px 15px;
            display: flex;
            align-items: center;
            width: 300px;
            transition: all 0.3s;
        }

        .search-box:focus-within {
            background: #fff;
            box-shadow: 0 0 0 2px #e2e8f0;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 5px;
            width: 100%;
        }

        .search-box input:focus {
            outline: none;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .user-info:hover {
            background: #f8f9fa;
        }

        .user-info img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
            overflow-x: auto;
        }

        .table th {
            background: #e9f2ff;
            color: #1e3a8a;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 0;
                box-shadow: none;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4>Peminjam Panel</h4>
        <a href="{{ route('peminjam.dashboard') }}" class="{{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('peminjam.peminjaman.index') }}" class="{{ request()->routeIs('peminjam.peminjaman.*') ? 'active' : '' }}">
            <i class="bi bi-journal-plus"></i> Peminjaman Ruang
        </a>
        <a href="{{ route('peminjam.jadwal_reguler') }}" class="{{ request()->routeIs('peminjam.jadwal_reguler') ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Lihat Jadwal
        </a>
        <a href="{{ route('peminjam.history') }}" class="{{ request()->routeIs('peminjam.history') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> History
        </a>
    </div>

    <div class="main-content">
        {{-- 🔹 TOPBAR --}}
        @include('partials.topbar')

        {{-- 🔹 ISI HALAMAN --}}
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>
