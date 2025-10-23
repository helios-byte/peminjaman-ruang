<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Ruangan</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('ruang.update', $ruang->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="kode_ruang" class="form-label">Kode Ruang</label>
                    <input type="text" name="kode_ruang" value="{{ $ruang->kode_ruang }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="nama_ruang" class="form-label">Nama Ruang</label>
                    <input type="text" name="nama_ruang" value="{{ $ruang->nama_ruang }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas" value="{{ $ruang->kapasitas }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ $ruang->lokasi }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="AVAILABLE" {{ $ruang->status == 'AVAILABLE' ? 'selected' : '' }}>AVAILABLE</option>
                        <option value="NOT AVAILABLE" {{ $ruang->status == 'NOT AVAILABLE' ? 'selected' : '' }}>NOT AVAILABLE</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control">
                    @if($ruang->foto)
                        <p class="mt-2">
                            <img src="{{ asset('storage/'.$ruang->foto) }}" width="120" class="rounded">
                        </p>
                    @endif
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('ruang.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
