@extends('layouts.app')

@section('title', 'Edit Resep')

@section('content')
<div class="card shadow p-4">
    <h3 class="mb-4">Edit Resep</h3>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('resep.update', $resep->id_resep) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_makanan" class="form-label">Nama Makanan</label>
            <input type="text" name="nama_makanan" id="nama_makanan" 
                   class="form-control" value="{{ old('nama_makanan', $resep->nama_makanan) }}" required>
        </div>

        <div class="mb-3">
            <label for="asal_makanan" class="form-label">Asal Makanan</label>
            <input type="text" name="asal_makanan" id="asal_makanan" 
                   class="form-control" value="{{ old('asal_makanan', $resep->asal_makanan) }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $resep->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label><br>
            @if($resep->gambar)
                <img src="{{ asset('images/'.$resep->gambar) }}" alt="Gambar Resep" width="120" class="rounded mb-2">
            @else
                <p class="text-muted">Belum ada gambar</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Upload Gambar Baru (opsional)</label>
            <input type="file" name="gambar" id="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('makanan.saya') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
