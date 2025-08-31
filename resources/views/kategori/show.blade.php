@extends('layouts.app')

@section('title', 'Kategori: ' . ucfirst($nama))

@section('content')
<div class="container py-5">
    <h3 class="fw-bold mb-4">Kategori: {{ ucfirst($nama) }}</h3>

    <div class="row g-4">
        @forelse($reseps as $resep)
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm rounded-4">
                    <img src="{{ asset('images/' . ($resep->gambar ?? 'default.png')) }}"
                         class="card-img-top rounded-top-4"
                         style="height:180px;object-fit:cover">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $resep->nama_makanan }}</h6>
                        <p class="text-muted small">{{ Str::limit($resep->deskripsi, 60) }}</p>
                        <a href="{{ route('reseps.show', $resep->id_resep) }}" class="btn btn-sm btn-success rounded-pill">Lihat</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">😢 Tidak ada resep di kategori ini.</p>
        @endforelse
    </div>
</div>
@endsection
