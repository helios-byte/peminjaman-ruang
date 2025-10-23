<div class="col-md-2 sidebar">
    <h5>{{ strtoupper(auth()->user()->role) }} PANEL</h5>
    <a href="/dashboard">Dashboard</a>

    {{-- hanya admin yang bisa kelola ruang --}}
    @if(auth()->user()->role === 'admin')
        <a href="/ruang">Kelola Ruangan</a>
    @endif

    <a href="{{ route('jadwal_reguler.index') }}">Kelola Jadwal</a>
    <a href="{{ route('peminjaman.index') }}">Kelola Peminjaman</a>

    {{-- hanya admin yang bisa kelola user --}}
    @if(auth()->user()->role === 'admin')
        <a href="/users">Kelola User</a>
    @endif

    <a href="{{ route('history.index') }}">History Peminjaman</a>
    <a href="/logout" class="text-danger">Logout</a>
</div>
