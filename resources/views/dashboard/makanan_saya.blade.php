@extends('layouts.app')

@section('title', 'Makanan Saya')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">🍽️ Resep Saya</h2>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Button Tambah Resep --}}
    <div class="mb-4">
        <a href="{{ route('resep.create') }}" class="btn btn-success">
            ➕ Tambah Resep
        </a>
    </div>

    @if($reseps->isEmpty())
        <div class="alert alert-info">
            Kamu belum menambahkan resep. Yuk tambah resep baru! 😊
        </div>
    @else
        <div class="row g-4">
            @foreach($reseps as $resep)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        {{-- Gambar --}}
                        <img src="{{ asset('images/' . ($resep->gambar ?? 'default.png')) }}" 
                             class="card-img-top" 
                             alt="{{ $resep->nama_makanan }}" 
                             style="height:200px; object-fit:cover;">

                        {{-- Isi Card --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $resep->nama_makanan }}</h5>
                            <p class="text-muted">Asal: {{ $resep->asal_makanan }}</p>

                            <p class="card-text text-truncate" style="max-height: 60px;">
                                {{ $resep->deskripsi }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('reseps.show', $resep->id_resep) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    👀 Detail
                                </a>
                                <a href="{{ route('resep.edit', $resep->id_resep) }}" 
                                   class="btn btn-sm btn-warning">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('resep.destroy', $resep->id_resep) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin mau hapus resep ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
