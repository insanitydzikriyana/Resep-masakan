<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makanan Saya - MAMASAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/dashboard">MAMASAK</a>
            <div class="d-flex">
                <span class="me-3">👋 Halo, {{ session('user') }}</span>
                <a href="/logout" class="btn btn-outline-dark btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h4 class="mb-3">🍴 Makanan Saya</h4>

        <!-- Tombol Tambah -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('resep.create') }}" class="btn btn-primary rounded-pill">
                + Tambah Makanan
            </a>
        </div>

        @forelse($resepUser as $item)
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    {{-- Gambar --}}
                    @if($item->gambar)
                        <img src="{{ asset('images/' . $item->gambar) }}" 
                             alt="Gambar {{ $item->nama_makanan }}" 
                             class="me-3 rounded" 
                             style="width:60px; height:60px; object-fit:cover;">
                    @else
                        <img src="{{ asset('images/noimage.png') }}" 
                             alt="No Image" 
                             class="me-3 rounded" 
                             style="width:60px; height:60px; object-fit:cover;">
                    @endif

                    {{-- Detail --}}
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $item->nama_makanan }}</h5>
                        <p class="mb-1 text-muted">{{ $item->deskripsi }}</p>
                        <small class="text-secondary">Asal: {{ $item->asal_makanan }}</small>
                    </div>

                    {{-- Aksi --}}
                    <div>
                        <a href="{{ route('resep.edit', $item->id_resep) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('resep.destroy', $item->id_resep) }}" method="POST" 
                              onsubmit="return confirm('Yakin mau hapus resep ini?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada resep kamu.</p>
        @endforelse
    </div>
</body>
</html>
