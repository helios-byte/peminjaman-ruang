<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ penting agar responsive -->
    <title>Formulir Peminjaman Ruang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff, #f8fafc);
            font-family: 'Poppins', sans-serif;
        }

        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 35px;
            margin: 40px auto;
            max-width: 650px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .form-card h4 {
            text-align: center;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        .btn-submit {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            border: none;
            padding: 10px 25px;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: linear-gradient(90deg, #1e3a8a, #2563eb);
            transform: scale(1.02);
        }

        .btn-back {
            background-color: #e5e7eb;
            border: none;
            color: #1e3a8a;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            margin-left: 10px;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: #d1d5db;
        }

        .alert {
            border-radius: 10px;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .form-card {
                padding: 25px 20px;
                margin: 20px;
            }

            .btn-submit, .btn-back {
                width: 100%;
                margin: 5px 0;
            }

            .row > div {
                margin-bottom: 15px;
            }
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 20px 15px;
            }

            h4 {
                font-size: 1.2rem;
            }

            .form-control, .form-select {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-card">
        <h4>Formulir Pengajuan Peminjaman Ruang</h4>

        {{-- ✅ Pesan error global --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong> Mohon periksa kembali isian Anda.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Pesan sukses --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="ruang_id" class="form-label">Pilih Ruangan</label>
                <select name="ruang_id" class="form-select @error('ruang_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Ruang --</option>
                    @foreach($ruangs as $ruang)
                        <option value="{{ $ruang->id }}" 
                            {{ old('ruang_id', $selectedRuang?->id) == $ruang->id ? 'selected' : '' }}>
                            {{ $ruang->nama_ruang }}
                        </option>
                    @endforeach
                </select>
                @error('ruang_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Peminjaman</label>
                <input type="date" name="tanggal" id="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal') }}" required  
                       min="{{ date('Y-m-d') }}" 
                       max="{{ date('Y-m-d', strtotime('+1 day')) }}">
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jam_mulai" class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai"
                           class="form-control @error('jam_mulai') is-invalid @enderror"
                           value="{{ old('jam_mulai') }}" required>
                    @error('jam_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jam_selesai" class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai"
                           class="form-control @error('jam_selesai') is-invalid @enderror"
                           value="{{ old('jam_selesai') }}" required>
                    @error('jam_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="keperluan" class="form-label">Keperluan</label>
                <input type="text" name="keperluan" id="keperluan"
                       class="form-control @error('keperluan') is-invalid @enderror"
                       value="{{ old('keperluan') }}"
                       placeholder="Contoh: Rapat tim, seminar, pelatihan..." required>
                @error('keperluan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-center d-flex flex-wrap justify-content-center gap-2">
                <button type="submit" class="btn-submit">Ajukan Sekarang</button>
                <a href="{{ route('peminjam.peminjaman.index') }}" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
