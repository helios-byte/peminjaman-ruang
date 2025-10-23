@extends('layouts.petugas')

@section('title', 'Kelola Peminjaman')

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
        <h3 class="fw-bold text-primary">Kelola Peminjaman</h3>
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
            <h5 class="fw-semibold text-primary">Daftar Peminjaman</h5>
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
                    <th>Peminjam</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($p->jam_mulai)->format('H:i') }} 
                            - 
                            {{ \Carbon\Carbon::parse($p->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $p->keperluan }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status == 'pending' ? 'warning' : ($p->status == 'disetujui' ? 'success' : 'danger') }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            @if($p->status == 'pending')
                                <div class="d-flex gap-1 justify-content-center">
                                    <form action="{{ route('petugas.peminjaman.approve', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Yakin menyetujui peminjaman ini?')">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.reject', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin menolak peminjaman ini?')">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                </div>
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
@endsection

@section('content')
<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Petugas Panel</h4>
    <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('jadwal_reguler.index') }}" class="{{ request()->routeIs('jadwal_reguler.*') ? 'active' : '' }}">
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
        <h3 class="fw-bold text-primary">Kelola Peminjaman</h3>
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
        <h5 class="fw-semibold text-primary mb-3">Daftar Peminjaman</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Peminjam</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td>{{ $p->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($p->jam_selesai)->format('H:i') }}</td>
                        <td>{{ $p->keperluan }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status == 'pending' ? 'warning' : ($p->status == 'disetujui' ? 'success' : 'danger') }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            @if($p->status == 'pending')
                                <form action="{{ route('petugas.peminjaman.approve', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('petugas.peminjaman.reject', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x-circle"></i> Tolak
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
@endsection