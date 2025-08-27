@extends('layouts.app')

@section('title', 'Tambah Resep')

@section('content')
<div class="card shadow p-4">
    <h3 class="mb-4">Tambah Resep Baru</h3>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nama_makanan" class="form-label">Nama Makanan</label>
            <input type="text" name="nama_makanan" id="nama_makanan" class="form-control" value="{{ old('nama_makanan') }}" required>
        </div>

        <div class="mb-3">
            <label for="asal_makanan" class="form-label">Asal Makanan</label>
            <input type="text" name="asal_makanan" id="asal_makanan" class="form-control" value="{{ old('asal_makanan') }}" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Upload Gambar</label>
            <input type="file" name="gambar" id="gambar" class="form-control">
            <small class="text-muted">Format: jpg, jpeg, png. Max 2MB</small>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('makanan.saya') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
