<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Resep Masakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">Resep Masakan</a>
            <div class="d-flex">
                <span class="text-white me-3">
                    👋 Halo, {{ session('user') }}
                </span>
                <a href="/logout" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-4">
        <h2 class="mb-4">Daftar Resep</h2>

        <!-- Search -->
        <form method="GET" action="/dashboard" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari resep..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        <!-- Tabel Resep -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Makanan</th>
                    <th>Asal</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($resep as $item)
                    <tr>
                        <td>{{ $item->id_resep }}</td>
                        <td>{{ $item->nama_makanan }}</td>
                        <td>{{ $item->asal_makanan }}</td>
                        <td>{{ $item->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada resep.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
