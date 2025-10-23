@extends('layouts.petugas')

@section('title', 'History Peminjaman')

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
        <h3 class="fw-bold text-primary">History Peminjaman</h3>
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
            <h5 class="fw-semibold text-primary">Riwayat Peminjaman</h5>
            <div class="d-flex gap-2">
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-filter"></i> Filter Status
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('petugas.history', ['status' => 'all']) }}">Semua</a></li>
                        <li><a class="dropdown-item" href="{{ route('petugas.history', ['status' => 'disetujui']) }}">Disetujui</a></li>
                        <li><a class="dropdown-item" href="{{ route('petugas.history', ['status' => 'ditolak']) }}">Ditolak</a></li>
                    </ul>
                </div>
                <a href="{{ route('petugas.history', ['export' => 'pdf']) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download"></i> Export PDF
                </a>
            </div>
        </div>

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
                    <th>Tanggal Diproses</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $p)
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
                            <span class="badge bg-{{ $p->status == 'disetujui' ? 'success' : 'danger' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>{{ $p->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada riwayat peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($history->hasPages())
            <div class="d-flex justify-content-end mt-3">
                {{ $history->links() }}
            </div>
        @endif
    </div>
</div>
@endsection