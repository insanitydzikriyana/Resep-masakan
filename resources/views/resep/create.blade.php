<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Makanan - MAMASAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Tambah Makanan</h3>

        <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    {{-- Nama --}}
    <div class="mb-3">
        <label for="nama_makanan" class="form-label">Nama Makanan</label>
        <input type="text" class="form-control" id="nama_makanan" name="nama_makanan" required>
    </div>

    {{-- Asal --}}
    <div class="mb-3">
        <label for="asal_makanan" class="form-label">Asal Makanan</label>
        <input type="text" class="form-control" id="asal_makanan" name="asal_makanan">
    </div>

    {{-- Deskripsi --}}
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
    </div>

    {{-- Upload Gambar --}}
    <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        <input type="file" class="form-control" id="gambar" name="gambar">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
</form>

</body>
</html>
