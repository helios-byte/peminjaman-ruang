@extends('layouts.petugas')

@section('title', 'Edit Jadwal Reguler')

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
        <h3 class="fw-bold text-primary">Edit Jadwal Reguler</h3>
        <div class="d-flex align-items-center gap-4">
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small class="text-muted">Petugas</small>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold text-primary">Form Edit Jadwal</h5>
            <a href="{{ route('petugas.jadwal.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('petugas.jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Ruangan</label>
                <select name="ruang_id" class="form-select" required>
                    <option value="">Pilih Ruangan</option>
                    @foreach($ruangs as $ruang)
                        <option value="{{ $ruang->id }}" {{ $jadwal->ruang_id == $ruang->id ? 'selected' : '' }}>
                            {{ $ruang->nama_ruang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Hari</label>
                <select name="hari" class="form-select" required>
                    <option value="">Pilih Hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" 
                               value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" 
                               value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kegiatan</label>
                <input type="text" name="kegiatan" class="form-control" value="{{ old('kegiatan', $jadwal->kegiatan) }}" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection