@extends('layouts.petugas')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="table-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold text-primary">Daftar Peminjaman</h5>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card tabel --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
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
                                {{ \Carbon\Carbon::parse($p->jam_mulai)->format('H:i') }} -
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
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('petugas.peminjaman.approve', $p->id) }}" method="POST" onsubmit="return confirm('Yakin menyetujui peminjaman ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('petugas.peminjaman.reject', $p->id) }}" method="POST" onsubmit="return confirm('Yakin menolak peminjaman ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-x-circle"></i>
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
</div>
@endsection
