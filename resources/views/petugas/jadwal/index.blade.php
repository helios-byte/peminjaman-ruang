@extends('layouts.petugas')

@section('title', 'Kelola Jadwal Reguler')

@section('content')
<div class="table-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold text-primary">Daftar Jadwal Reguler</h5>
        <a href="{{ route('petugas.jadwal.create') }}" class="btn btn-sm btn-outline-primary fw-semibold">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel daftar jadwal --}}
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
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('petugas.jadwal.edit', $jadwal->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('petugas.jadwal.destroy', $jadwal->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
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
@endsection
