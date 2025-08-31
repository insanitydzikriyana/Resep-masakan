@extends('layouts.app')

@section('title', 'Makanan Saya')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">🍽️ Resep Saya</h2>
        <a href="{{ route('resep.create') }}" class="btn btn-primary rounded-pill">
            + Tambah Resep
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Grid Resep --}}
    <div class="row g-4">
        @forelse($reseps as $item)
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    
                    {{-- Gambar Resep --}}
                    @if($item->gambar)
                        <img src="{{ asset('images/'.$item->gambar) }}" 
                             class="card-img-top" 
                             alt="{{ $item->nama_makanan }}" 
                             style="height:200px;object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" 
                             class="card-img-top" 
                             alt="No Image">
                    @endif

                    {{-- Body --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">{{ $item->nama_makanan }}</h5>
                        <p class="text-muted small mb-1">Asal: {{ $item->asal_makanan }}</p>
                        <p class="small flex-grow-1">{{ Str::limit($item->deskripsi, 80) }}</p>

                        {{-- Tombol aksi --}}
                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('resep.edit', $item->id_resep) }}" 
                               class="btn btn-sm btn-outline-primary rounded-pill">
                                ✏ Edit
                            </a>

                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger rounded-pill" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#hapusModal{{ $item->id_resep }}">
                                🗑 Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Konfirmasi Hapus --}}
            <div class="modal fade" id="hapusModal{{ $item->id_resep }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('resep.destroy', $item->id_resep) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-content rounded-4 shadow-lg">
                            <div class="modal-header bg-danger text-white rounded-top-4">
                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                Yakin ingin menghapus resep <strong>{{ $item->nama_makanan }}</strong>?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger rounded-pill">Ya, Hapus</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center rounded-4 shadow-sm">
                    😢 Belum ada resep buatanmu. Yuk tambah resep pertama!
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
