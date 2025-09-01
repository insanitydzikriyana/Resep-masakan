@extends('layouts.app')

@section('title', 'Edit Resep')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4">✏️ Edit Resep</h3>

    <form action="{{ route('resep.update', $resep->id_resep) }}" method="POST" enctype="multipart/form-data" class="shadow-sm p-4 rounded-4 bg-white">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Makanan</label>
            <input type="text" name="nama_makanan" class="form-control" value="{{ old('nama_makanan', $resep->nama_makanan) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Asal Makanan</label>
            <input type="text" name="asal_makanan" class="form-control" value="{{ old('asal_makanan', $resep->asal_makanan) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $resep->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Bahan-bahan <small>(pisahkan dengan Enter)</small></label>
            <textarea name="bahan" class="form-control" rows="4">{{ old('bahan', $resep->bahan ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Cara Memasak <small>(pisahkan dengan Enter)</small></label>
            <textarea name="cara_masak" class="form-control" rows="6">{{ old('cara_masak', $resep->cara_masak ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label><br>
            @if($resep->gambar)
                <img src="{{ asset('images/' . $resep->gambar) }}" alt="Gambar Resep" class="rounded mb-2" style="width:150px;height:100px;object-fit:cover"><br>
            @endif
            <input type="file" name="gambar" class="form-control mt-2">
        </div>

        <button type="submit" class="btn btn-success px-4">Update</button>
        <a href="{{ route('makanan.saya') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
