@extends('layouts.app')

@section('title', 'Dashboard - MAMASAK')

@section('content')
    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Search -->
    <form method="GET" action="/dashboard" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control rounded-pill"
                   placeholder="Cari Makanan..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary ms-2 rounded-pill">Cari</button>
        </div>
    </form>

    <!-- List Resep -->
    @forelse($resep as $item)
        <div class="resep-item">
            @if($item->gambar)
                <img src="{{ asset('images/' . $item->gambar) }}" class="resep-img" alt="Gambar Makanan">
            @else
                <img src="{{ asset('images/noimage.png') }}" class="resep-img" alt="No Image">
            @endif

            <div class="resep-text w-100">
                <h5>{{ $item->nama_makanan }}</h5>
                <p>{{ $item->deskripsi }}</p>
                <small>Asal: {{ $item->asal_makanan }}</small>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">Belum ada resep.</p>
    @endforelse
@endsection
