@extends('layouts.app')

@section('title', 'Jadwal Reguler')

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
        <h3 class="fw-bold text-primary">Jadwal Reguler</h3>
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
            <h5 class="fw-semibold text-primary">Daftar Jadwal Reguler</h5>
        </div>

        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Ruang</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $jadwal->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} 
                            - 
                            {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $jadwal->kegiatan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada jadwal reguler</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
