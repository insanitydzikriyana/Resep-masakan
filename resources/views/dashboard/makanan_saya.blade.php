@extends('layouts.app')

@section('title', 'Makanan Saya')

@section('content')
<div class="container">
    <h3 class="fw-bold mb-4">🍽️ Makanan Saya</h3>
  
        <!-- Tombol Tambah Resep -->
        <a href="{{ route('resep.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Resep
        </a>
    </div>

    <div class="row g-3">
        @foreach($resepUser as $item)
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm h-100">
                <!-- Gambar -->
                @if($item->gambar)
                    <img src="{{ asset('images/' . $item->gambar) }}" class="card-img-top">
                @else
                    <img src="{{ asset('images/default.png') }}" class="card-img-top">
                @endif

                <!-- Body -->
                <div class="card-body text-center">
                    <h6 class="fw-bold">{{ $item->nama_makanan }}</h6>
                    <p class="text-muted small">Asal: {{ $item->asal_makanan }}</p>
                </div>

                <!-- Footer aksi -->
                <div class="card-footer d-flex justify-content-between">
                    <!-- Tombol Edit -->
                    <a href="{{ route('resep.edit', $item->id_resep) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>

                    <!-- Tombol Delete pakai modal -->
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id_resep }}">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal konfirmasi delete -->
        <div class="modal fade" id="deleteModal{{ $item->id_resep }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Apakah kamu yakin ingin menghapus <b>{{ $item->nama_makanan }}</b>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('resep.destroy', $item->id_resep) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
