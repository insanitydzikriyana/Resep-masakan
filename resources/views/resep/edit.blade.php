<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep - MAMASAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Resep</h2>
        <form action="{{ route('resep.update', $resep->id_resep) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_makanan" class="form-label">Nama Makanan</label>
                <input type="text" name="nama_makanan" class="form-control" value="{{ old('nama_makanan', $resep->nama_makanan) }}" required>
            </div>

            <div class="mb-3">
                <label for="asal_makanan" class="form-label">Asal Makanan</label>
                <input type="text" name="asal_makanan" class="form-control" value="{{ old('asal_makanan', $resep->asal_makanan) }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $resep->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar (opsional)</label>
                @if($resep->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('images/'.$resep->gambar) }}" width="100" alt="gambar">
                    </div>
                @endif
                <input type="file" name="gambar" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
