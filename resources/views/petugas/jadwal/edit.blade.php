<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal Reguler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fff8e1, #fdf6d3);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            width: 100%;
            max-width: 600px;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            background: #fff;
            padding: 30px;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h3 {
            font-weight: 700;
            color: #f1b700;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
        }

        input, select {
            font-size: 14px;
            border-radius: 10px !important;
        }

        .btn-warning {
            background: #f1b700;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 0;
            color: #fff;
            transition: 0.3s;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: scale(1.02);
        }

        .btn-outline-secondary {
            border-color: #d0d7e3;
            color: #555;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-outline-secondary:hover {
            background: #f8f9fa;
            color: #f1b700;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="card">
        <h3>Edit Jadwal Reguler</h3>

        {{-- Tampilkan error --}}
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
                <label for="ruang_id" class="form-label fw-semibold">Ruangan</label>
                <select name="ruang_id" id="ruang_id" class="form-select" required>
                    <option value="">Pilih Ruangan</option>
                    @foreach($ruangs as $ruang)
                        <option value="{{ $ruang->id }}" {{ $jadwal->ruang_id == $ruang->id ? 'selected' : '' }}>
                            {{ $ruang->nama_ruang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="hari" class="form-label fw-semibold">Hari</label>
                <select name="hari" id="hari" class="form-select" required>
                    <option value="">Pilih Hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                           value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                           value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="kegiatan" class="form-label fw-semibold">Kegiatan</label>
                <input type="text" name="kegiatan" id="kegiatan" class="form-control"
                       value="{{ old('kegiatan', $jadwal->kegiatan) }}" required>
            </div>

            <button type="submit" class="btn btn-warning w-100 mt-2">
                <i class="bi bi-save me-1"></i> Update Jadwal
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('petugas.jadwal.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>

</body>
</html>
