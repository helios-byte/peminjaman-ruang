<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Petugas Panel')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <style>
    body { font-family: 'Poppins', sans-serif; background: #f0f4f8; }

    /* SIDEBAR */
    .sidebar {
      height: 100vh; background: linear-gradient(180deg, #0d6efd, #1e3a8a); color: #fff;
      position: fixed; width: 230px; top: 0; left: 0; padding: 25px 0;
      border-top-right-radius: 15px; border-bottom-right-radius: 15px;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
    }
    .sidebar h4 { font-weight: 700; text-align: center; margin-bottom: 30px; }
    .sidebar a {
      color: #e2e8f0; display: flex; align-items: center; padding: 12px 25px;
      font-weight: 500; text-decoration: none; transition: 0.3s;
      border-left: 4px solid transparent; border-radius: 8px;
    }
    .sidebar a i { margin-right: 10px; font-size: 18px; }
    .sidebar a:hover, .sidebar a.active {
      background: rgba(255, 255, 255, 0.15);
      border-left: 4px solid #fff; color: #fff;
    }

    /* MAIN */
    .main-content { margin-left: 230px; padding: 30px; }

    /* TOPBAR */
    .topbar {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 30px; flex-wrap: wrap; gap: 15px;
    }

    /* SEARCH BAR */
    .search-box {
      position: relative; flex: 1; max-width: 400px;
    }
    .search-box input {
      width: 100%; padding: 8px 40px 8px 15px;
      border-radius: 20px; border: 1px solid #d1d5db;
      transition: 0.3s; font-size: 14px;
    }
    .search-box input:focus {
      outline: none; box-shadow: 0 0 0 3px rgba(13,110,253,0.15);
      border-color: #0d6efd;
    }
    .search-box i {
      position: absolute; right: 15px; top: 50%;
      transform: translateY(-50%); color: #6b7280;
    }

    /* USER PROFILE */
    .user-info {
      display: flex; align-items: center; gap: 10px; position: relative;
      cursor: pointer; padding: 6px 10px; border-radius: 8px; transition: 0.3s;
    }
    .user-info:hover { background: #e9f2ff; }
    .user-info img {
      width: 40px; height: 40px; border-radius: 50%; border: 2px solid #0d6efd;
    }

    .profile-popup {
      position: absolute; top: 55px; right: 0; width: 230px;
      background: #ffffff; border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      display: none; z-index: 999;
    }
    .profile-popup .popup-header {
      text-align: center; padding: 15px;
    }
    .profile-popup .popup-avatar {
      width: 60px; height: 60px; border-radius: 50%;
      border: 2px solid #0d6efd;
    }
    .popup-item {
      display: block; padding: 10px 15px; color: #333;
      text-decoration: none; transition: 0.2s;
    }
    .popup-item:hover { background: #f0f4ff; }

    @media (max-width: 768px) {
      .sidebar { position: relative; width: 100%; height: auto; }
      .main-content { margin-left: 0; padding: 20px; }
      .topbar { flex-direction: column; align-items: stretch; }
      .search-box { width: 100%; }
    }
  </style>
</head>
<body>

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
  <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Laporan
  </a>
  <a href="{{ route('petugas.history') }}" class="{{ request()->routeIs('petugas.history') ? 'active' : '' }}">
    <i class="bi bi-clock-history"></i> History
  </a>
</div>

<!-- MAIN -->
<div class="main-content">
  <div class="topbar">
    <h3 class="fw-bold text-primary mb-0">@yield('title')</h3>

    <!-- SEARCH -->
    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Cari data...">
      <i class="bi bi-search"></i>
    </div>

    <!-- PROFILE -->
    <div class="user-info" id="userMenuToggle">
      <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
      <div>
        <strong>{{ auth()->user()->name }}</strong><br>
        <small class="text-muted">Petugas</small>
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

  {{-- MAIN CONTENT --}}
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

  // Optional: Simple client-side search filter (if used with tables)
  $('#searchInput').on('keyup', function () {
    const value = $(this).val().toLowerCase();
    $('table tbody tr').filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</body>
</html>
