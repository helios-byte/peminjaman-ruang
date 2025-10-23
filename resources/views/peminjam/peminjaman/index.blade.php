@extends('layouts.app')

@section('title', 'Peminjaman Ruang')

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
        <h3 class="fw-bold text-primary">Peminjaman Ruang</h3>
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

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Daftar Peminjaman</h5>
            <a href="{{ route('peminjam.peminjaman.create') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Ruang</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $peminjaman)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peminjaman->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $peminjaman->tanggal }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($peminjaman->jam_mulai)->format('H:i') }} 
                            - 
                            {{ \Carbon\Carbon::parse($peminjaman->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $peminjaman->keperluan }}</td>
                        <td>
                            <span class="badge bg-{{ $peminjaman->status == 'disetujui' ? 'success' : ($peminjaman->status == 'ditolak' ? 'danger' : 'warning') }}">
                                {{ ucfirst($peminjaman->status) }}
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

        {{ $peminjamans->links() }}
    </div>
</div>
@endsection