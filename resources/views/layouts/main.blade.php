<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; }
        .sidebar {
            height: 100vh;
            background: #1e293b;
            color: #fff;
            padding-top: 20px;
            position: fixed;
            left: 0; top: 0;
        }
        .sidebar h5 { padding-left: 20px; margin-bottom: 20px; font-weight: bold; font-size: 16px; }
        .sidebar a { color: #cbd5e1; display: block; padding: 12px 20px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .main-content { margin-left: 16.7%; padding: 20px; }
        .stat-card { border-radius: 10px; padding: 20px; color: #fff; margin-bottom: 20px; }
        .bg-blue { background: #3b82f6; }
        .bg-green { background: #10b981; }
        .bg-yellow { background: #f59e0b; }
        .bg-red { background: #ef4444; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h5>
                @if(auth()->user()->role == 'admin')
                    ADMIN PANEL
                @elseif(auth()->user()->role == 'petugas')
                    PETUGAS PANEL
                @else
                    USER PANEL
                @endif
            </h5>

            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                Dashboard {{ ucfirst(auth()->user()->role) }}
            </a>

            @if(auth()->user()->role == 'admin')
                <a href="/ruang" class="{{ request()->is('ruang*') ? 'active' : '' }}">Kelola Ruangan</a>
            @endif

            <a href="{{ route('jadwal_reguler.index') }}" class="{{ request()->is('jadwal_reguler*') ? 'active' : '' }}">Kelola Jadwal</a>
            <a href="/peminjaman" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">Kelola Peminjaman</a>

            @if(auth()->user()->role == 'admin')
                <a href="/users" class="{{ request()->is('users*') ? 'active' : '' }}">Kelola User</a>
            @endif

            <a href="/history" class="{{ request()->is('history') ? 'active' : '' }}">History Peminjaman</a>
            <a href="/logout" class="text-danger">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
