@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    <!-- 🔍 Search -->
    <form method="GET" action="{{ route('dashboard') }}" class="mb-5">
        <div class="search-bar shadow-sm">
            <input type="text" name="search" class="form-control border-0" placeholder="🔍 Cari resep makanan..." value="{{ $search ?? '' }}">
            <button class="btn btn-primary px-4">Cari</button>
            @if(request('search') || isset($kategoriDipilih))
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Reset</a>
            @endif
        </div>
    </form>

    <!-- 🎠 Slider -->
    <div id="sliderMakanan" class="carousel slide carousel-fade mb-5 shadow rounded-4 overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/slider1.jpg') }}" class="d-block w-100 slider-img">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h2 class="fw-bold">Makanan Nusantara</h2>
                    <p>Cita rasa khas Indonesia</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/slider2.jpg') }}" class="d-block w-100 slider-img">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h2 class="fw-bold">Makanan Internasional</h2>
                    <p>Eksplorasi rasa dunia</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/slider3.jpg') }}" class="d-block w-100 slider-img">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h2 class="fw-bold">Dessert & Minuman</h2>
                    <p>Manis dan segar</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#sliderMakanan" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#sliderMakanan" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- 📌 Kategori Populer -->
    <h4 class="fw-bold text-center mb-4">📌 Kategori Populer</h4>
    <div class="row g-4 mb-5 text-center">
        @php
            $kategori = [
                ['nama' => 'Seafood', 'icon' => 'food.png'],
                ['nama' => 'Sup', 'icon' => 'sup.png'],
                ['nama' => 'Pasta', 'icon' => 'pasta.png'],
                ['nama' => 'Minuman', 'icon' => 'drinks.jpg']
            ];
        @endphp

        @foreach($kategori as $item)
        <div class="col-6 col-md-3">
            <a href="{{ route('kategori.show', $item['nama']) }}" class="text-decoration-none text-dark">
                <div class="kategori-card shadow-sm rounded-4 p-3">
                    <img src="{{ asset('images/' . $item['icon']) }}" class="mb-3" style="height:80px;object-fit:contain">
                    <h6 class="fw-semibold">{{ $item['nama'] }}</h6>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <!-- 🍴 Resep Terbaru -->
    <h4 class="fw-bold text-center mb-4">🍴 Resep Terbaru</h4>
    <div class="row g-4">
      @forelse($resep as $item)
<div class="col-md-3 col-sm-6">
    <div class="card border-0 shadow-sm h-100 rounded-4 resep-card">
        <img src="{{ asset('images/' . ($item->gambar ?? 'default.png')) }}" 
             class="card-img-top rounded-top-4" 
             style="height:180px;object-fit:cover">
        <div class="card-body">
            <h6 class="card-title fw-bold">{{ $item->nama_makanan }}</h6>
            <p class="text-muted small mb-1">Asal: {{ $item->asal_makanan }}</p>
            <p class="small">{{ Str::limit($item->deskripsi, 60) }}</p>

            {{-- ✅ perbaikan: pakai id_resep --}}
            <a href="{{ route('reseps.show', $item->id_resep) }}" 
               class="btn btn-sm btn-primary rounded-pill px-3 mt-2">
               Lihat Resep
            </a>
        </div>
    </div>
</div>
@empty
<div class="col-12 text-center py-5">
    <p class="text-muted">😢 Belum ada resep ditemukan.</p>
</div>
@endforelse


</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4 mt-5 rounded-top shadow">
    <p class="mb-0">&copy; 2025 Mamasak Project | Rekayasa Perangkat Lunak</p>
</footer>

@endsection
