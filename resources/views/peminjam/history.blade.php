<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- penting -->
  <title>Riwayat Peminjaman Ruang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    body {
      background-color: #f3f6fb;
      font-family: 'Poppins', sans-serif;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      background: linear-gradient(90deg, #2563eb, #1e3a8a);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 10px 0;
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .navbar-nav .nav-link {
      color: #e2e8f0 !important;
      font-weight: 500;
      margin-right: 10px;
      border-radius: 8px;
      padding: 8px 12px;
      transition: 0.3s;
    }
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: rgba(255,255,255,0.15);
      color: #fff !important;
    }

    .navbar-toggler {
      border: none;
      background: rgba(255,255,255,0.2);
      border-radius: 6px;
    }

    /* === MOBILE NAV COLLAPSE === */
    @media (max-width: 992px) {
      .navbar-collapse {
        background: linear-gradient(90deg, #1e3a8a, #2563eb);
        border-radius: 10px;
        padding: 10px;
        margin-top: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      }
    }

    /* ===== HERO ===== */
    .hero {
      background: linear-gradient(rgba(30,58,138,0.7), rgba(37,99,235,0.7)),
                  url('https://images.unsplash.com/photo-1581092335107-25ef424df3f6?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: #fff;
      padding: 70px 20px;
      text-align: center;
      border-radius: 12px;
      margin-top: 20px;
      margin-bottom: 40px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .hero h2 {
      font-weight: 700;
      text-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }

    /* ===== TABLE CONTAINER ===== */
    .table-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
      padding: 25px;
      max-width: 1100px;
      margin: 40px auto;
      animation: fadeInUp 0.5s ease;
    }

    .table th {
      background: #1e3a8a;
      color: #fff;
      font-weight: 600;
      white-space: nowrap;
    }

    .status {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
      text-transform: capitalize;
    }
    .status.pending { background: #fff3cd; color: #856404; }
    .status.disetujui { background: #d1e7dd; color: #0f5132; }
    .status.ditolak { background: #f8d7da; color: #842029; }

    /* ===== SEARCH ===== */
    #searchInput {
      border-radius: 10px;
      padding: 8px 15px;
      border: 1px solid #ccc;
      width: 100%;
      max-width: 300px;
    }
    #searchInput:focus {
      border-color: #2563eb;
      outline: none;
      box-shadow: 0 0 4px rgba(37,99,235,0.4);
    }

    /* ===== ANIMASI ===== */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .hero { padding: 50px 15px; }
      .table-container { padding: 15px; }
      .d-flex.flex-wrap input { width: 100%; margin-bottom: 10px; }
      .btn { width: 100%; }
      .navbar-brand { font-size: 1rem; }
      .navbar .dropdown-toggle span { display: none; }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Dashboard Peminjam</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li><a class="nav-link" href="{{ route('peminjam.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li><a class="nav-link" href="{{ route('peminjam.peminjaman.index') }}"><i class="bi bi-journal-plus"></i> Ajukan Peminjaman</a></li>
        <li><a class="nav-link" href="{{ route('peminjam.jadwal_reguler') }}"><i class="bi bi-calendar-week"></i> Jadwal Reguler</a></li>
        <li><a class="nav-link" href="{{ route('peminjam.jadwal_booking') }}"><i class="bi bi-calendar-check"></i> Jadwal Booking</a></li>
        <li><a class="nav-link active" href="{{ route('peminjam.history') }}"><i class="bi bi-clock-history"></i> History</a></li>
      </ul>

      <div class="dropdown">
        <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
          <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" alt="user" width="38" height="38" class="rounded-circle me-2 border border-light">
          <span>{{ auth()->user()->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end mt-2">
          <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-circle me-2"></i> Profil</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<div class="container">
  <div class="hero animate__animated animate__fadeIn">
    <h2>Riwayat Peminjaman</h2>
    <p class="lead">Lihat catatan semua peminjaman ruang yang telah kamu lakukan.</p>
  </div>
</div>

<!-- TABLE CONTAINER -->
<div class="table-container">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <input type="text" id="searchInput" placeholder="Cari riwayat..." class="form-control flex-grow-1 flex-md-grow-0">
   
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>No</th>
          <th>Ruang</th>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Keperluan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="historyTableBody">
        @forelse($latestPeminjaman as $p)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->ruang->nama_ruang ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
            <td>{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</td>
            <td>{{ $p->keperluan }}</td>
            <td><span class="status {{ $p->status }}">{{ $p->status }}</span></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-muted">Belum ada riwayat peminjaman.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
  $('#searchInput').on('keyup', function(){
    let query = $(this).val();
    $.ajax({
      url: "{{ route('peminjam.search') }}",
      method: 'GET',
      data: { q: query },
      success: function(data){
        let rows = '';
        if(data.length > 0){
          data.forEach((p, i) => {
            rows += `
              <tr>
                <td>${i+1}</td>
                <td>${p.ruang.nama_ruang}</td>
                <td>${p.tanggal}</td>
                <td>${p.jam_mulai} - ${p.jam_selesai}</td>
                <td>${p.keperluan}</td>
                <td><span class="status ${p.status}">${p.status}</span></td>
              </tr>`;
          });
        } else {
          rows = `<tr><td colspan="6" class="text-muted">Tidak ada hasil ditemukan</td></tr>`;
        }
        $('#historyTableBody').html(rows);
      }
    });
  });
});
</script>
</body>
</html>
