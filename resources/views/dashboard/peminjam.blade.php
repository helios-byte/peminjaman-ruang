@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<!-- SIDEBAR -->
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
                    <small class="text-muted">Peminjam</small>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-stat">
                <div>
                    <h3>{{ $total ?? 0 }}</h3>
                    <p>Total Peminjaman</p>
                </div>
                <div class="icon">
                    <i class="bi bi-journal-check"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div>
                    <h3>{{ $pending ?? 0 }}</h3>
                    <p>Peminjaman Pending</p>
                </div>
                <div class="icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div>
                    <h3>{{ $disetujui ?? 0 }}</h3>
                    <p>Peminjaman Disetujui</p>
                </div>
                <div class="icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div>
                    <h3>{{ $ditolak ?? 0 }}</h3>
                    <p>Peminjaman Ditolak</p>
                </div>
                <div class="icon">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Peminjaman Terbaru Saya</h5>
            <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                Lihat Semua
            </a>
        </div>
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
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
                        <td colspan="5" class="text-center text-muted">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
