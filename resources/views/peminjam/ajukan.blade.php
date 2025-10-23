<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Peminjaman Ruang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin-top: 60px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h3 {
            font-weight: bold;
            color: #1e293b;
        }
        .btn-primary {
            background-color: #1e40af;
            border: none;
        }
        .btn-primary:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="mb-4 text-center">Ajukan Peminjaman Ruang</h3>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        {{-- Validasi error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulir pengajuan --}}
        <form action="{{ route('peminjam.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="ruang_id" class="form-label">Pilih Ruangan</label>
                <select name="ruang_id" id="ruang_id" class="form-select" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($ruangs as $r)
                        <option value="{{ $r->id }}">{{ $r->nama_ruang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
    <label for="tanggal" class="form-label">Tanggal</label>
    <input 
        type="date" 
        name="tanggal" 
        id="tanggal" 
        class="form-control" 
        required
        min="{{ date('Y-m-d') }}" 
        max="{{ date('Y-m-d', strtotime('+1 day')) }}"
    >
</div>


            <div class="mb-3">
                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="keperluan" class="form-label">Keperluan</label>
                <input type="text" name="keperluan" id="keperluan" class="form-control" placeholder="Contoh: Rapat, Seminar..." required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Ajukan Sekarang</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('peminjam.dashboard') }}" class="btn btn-outline-secondary rounded-pill">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
