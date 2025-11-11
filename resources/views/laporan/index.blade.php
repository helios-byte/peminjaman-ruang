<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Peminjaman Ruang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f4f8;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      height: 100vh;
      background: linear-gradient(180deg, #0d6efd, #1e3a8a);
      color: #fff;
      position: fixed;
      width: 230px;
      top: 0;
      left: 0;
      padding: 25px 0;
      border-top-right-radius: 15px;
      border-bottom-right-radius: 15px;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
    }

    .sidebar h4 {
      font-weight: 700;
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      color: #e2e8f0;
      display: flex;
      align-items: center;
      padding: 12px 25px;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
      border-left: 4px solid transparent;
    }

    .sidebar a i {
      margin-right: 10px;
      font-size: 18px;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: rgba(255, 255, 255, 0.15);
      border-left: 4px solid #ffffff;
      border-radius: 8px;
      color: #fff;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
      margin-left: 230px;
      padding: 30px;
    }

    /* ===== TOPBAR ===== */
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    /* ===== PROFILE DROPDOWN ===== */
    .user-info {
      display: flex;
      align-items: center;
      gap: 10px;
      position: relative;
      cursor: pointer;
      padding: 6px 10px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .user-info:hover {
      background: #e9f2ff;
    }

    .user-info img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid #0d6efd;
    }

    .profile-popup {
      position: absolute;
      top: 55px;
      right: 0;
      width: 230px;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      display: none;
      z-index: 999;
    }

    .profile-popup .popup-header {
      text-align: center;
      padding: 15px;
    }

    .profile-popup .popup-avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      border: 2px solid #0d6efd;
    }

    .popup-item {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
      transition: 0.2s;
    }

    .popup-item:hover {
      background: #f0f4ff;
    }

    /* ===== TABLE ===== */
    .table-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
      padding: 20px;
    }

    .table th {
      background: #e9f2ff;
      color: #1e3a8a;
    }

    @media (max-width: 768px) {
      .sidebar { position: relative; width: 100%; height: auto; }
      .main-content { margin-left: 0; }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  @if(Auth::user()->role === 'admin')
    <h4>Admin Panel</h4>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('ruang.index') }}" class="{{ request()->routeIs('ruang.*') ? 'active' : '' }}">
      <i class="bi bi-building"></i> Kelola Ruangan
    </a>
    <a href="{{ route('jadwal_reguler.index') }}" class="{{ request()->routeIs('jadwal_reguler.*') ? 'active' : '' }}">
      <i class="bi bi-calendar-week"></i> Kelola Jadwal
    </a>
    <a href="{{ route('peminjaman.admin.index') }}" class="{{ request()->routeIs('peminjaman.admin.*') ? 'active' : '' }}">
      <i class="bi bi-journal-check"></i> Kelola Peminjaman
    </a>
    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
      <i class="bi bi-people"></i> Kelola User
    </a>
    <a href="{{ route('laporan.index') }}" class="active">
      <i class="bi bi-file-earmark-text"></i> Laporan
    </a>
    <a href="{{ route('peminjaman.admin.history') }}" class="{{ request()->routeIs('peminjaman.admin.history') ? 'active' : '' }}">
      <i class="bi bi-clock-history"></i> History
    </a>
  @else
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
    <a href="{{ route('laporan.index') }}" class="active">
      <i class="bi bi-file-earmark-text"></i> Laporan
    </a>
    <a href="{{ route('petugas.history') }}" class="{{ request()->routeIs('petugas.history') ? 'active' : '' }}">
      <i class="bi bi-clock-history"></i> History
    </a>
  @endif
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
  <div class="topbar">
    <h4 class="fw-bold text-primary mb-0">Laporan Peminjaman Ruang ({{ ucfirst($role) }})</h4>

    <div class="user-info" id="userMenuToggle">
      <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
      <div>
        <strong>{{ auth()->user()->name }}</strong><br>
        <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
      </div>

      <div id="profileDropdown" class="profile-popup">
        <div class="popup-header">
          <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="User" class="popup-avatar">
          <h6 class="mt-2 mb-0 fw-semibold">{{ auth()->user()->name }}</h6>
          <small class="text-muted">{{ auth()->user()->email }}</small>
        </div>
        <hr class="my-2">
        <a href="{{ route('profile.show') }}" class="popup-item">
          <i class="bi bi-person-circle"></i> Lihat Profil
        </a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="popup-item w-100 border-0 bg-transparent text-start text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- FILTER & TABEL -->
  <div class="table-container">
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 mb-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary w-50" type="submit">
          <i class="bi bi-filter"></i> Filter
        </button>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary w-50">
          <i class="bi bi-arrow-repeat"></i> Reset
        </a>
      </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="text-muted">Total Data: {{ $peminjaman->count() }}</span>
      <a href="{{ route('laporan.generate', request()->all()) }}" target="_blank" class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="text-center">
          <tr>
            <th>#</th>
            <th>Peminjam</th>
            <th>Ruang</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($peminjaman as $p)
            <tr class="text-center">
              <td>{{ $loop->iteration }}</td>
              <td>{{ $p->user->name }}</td>
              <td>{{ $p->ruang->nama_ruang }}</td>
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
              <td colspan="6" class="text-center text-muted">Tidak ada data</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
  const dropdown = $('#profileDropdown');

  $('#userMenuToggle').on('click', function (e) {
    e.stopPropagation();
    dropdown.fadeToggle(150);
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('#userMenuToggle, #profileDropdown').length) {
      dropdown.fadeOut(150);
    }
  });
});
</script>

</body>
</html>
