@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    <!-- Search -->
    <form method="GET" action="{{ route('dashboard') }}" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" placeholder="Cari makanan..." value="{{ $search ?? '' }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <!-- Slider -->
    <div id="sliderMakanan" class="carousel slide carousel-fade mb-4 shadow-sm rounded" data-bs-ride="carousel">
        <!-- Indikator bulat -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#sliderMakanan" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#sliderMakanan" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#sliderMakanan" data-bs-slide-to="2"></button>
        </div>

        <!-- Gambar -->
        <div class="carousel-inner rounded">
            <div class="carousel-item active" data-bs-interval="2000">
                <img src="{{ asset('images/slider1.jpg') }}" class="d-block w-100 slider-img">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="{{ asset('images/slider2.jpg') }}" class="d-block w-100 slider-img">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="{{ asset('images/slider3.jpg') }}" class="d-block w-100 slider-img">
            </div>
        </div>

        <!-- Tombol kiri-kanan -->
        <button class="carousel-control-prev" type="button" data-bs-target="#sliderMakanan" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#sliderMakanan" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Slider kecil kategori -->
    <div id="kategoriCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner text-center">
            <div class="carousel-item active">
                <h5 class="fw-bold">🍜 Makanan Nusantara</h5>
            </div>
            <div class="carousel-item">
                <h5 class="fw-bold">🍕 Makanan Internasional</h5>
            </div>
            <div class="carousel-item">
                <h5 class="fw-bold">🍰 Dessert & Minuman</h5>
            </div>
        </div>
    </div>

    <!-- Card Resep -->
    <div class="row g-3">
    @foreach($resep as $index => $item)
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm h-100 card-custom" style="animation-delay: {{ $index * 0.2 }}s">
            @if($item->gambar)
                <img src="{{ asset('images/' . $item->gambar) }}" class="card-img-top card-img-custom">
            @else
                <img src="{{ asset('images/default.png') }}" class="card-img-top card-img-custom">
            @endif

            <div class="card-body">
                <h6 class="card-title fw-bold">{{ $item->nama_makanan }}</h6>
                <p class="text-muted mb-1 small">Asal: {{ $item->asal_makanan }}</p>
                <p class="small">{{ Str::limit($item->deskripsi, 50) }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>


</div>
@endsection
