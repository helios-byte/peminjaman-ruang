@extends('layouts.petugas')

@section('title', 'Kelola Jadwal Reguler')

@section('content')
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
    <a href="{{ route('petugas.history') }}" class="{{ request()->routeIs('petugas.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> History
    </a>
    <a href="{{ route('logout') }}" class="text-light">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <h3 class="fw-bold text-primary">Kelola Jadwal Reguler</h3>
        <div class="d-flex align-items-center gap-4">
            <div class="search-box">
                <input type="text" placeholder="Search here">
            </div>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small class="text-muted">Petugas</small>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Daftar Jadwal Reguler</h5>
            <a href="{{ route('petugas.jadwal.create') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                <i class="bi bi-plus-circle"></i> Tambah Jadwal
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
                    <th>Ruangan</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kegiatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ optional($jadwal->ruang)->nama_ruang ?? '-' }}</td>
                        <td>{{ $jadwal->hari ?? '-' }}</td>
                        <td>
                            {{ $jadwal->jam_mulai ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') : '-' }}
                            -
                            {{ $jadwal->jam_selesai ? \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') : '-' }}
                        </td>
                        <td>{{ $jadwal->kegiatan ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('petugas.jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('petugas.jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus jadwal ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data jadwal</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection