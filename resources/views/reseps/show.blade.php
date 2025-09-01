@extends('layouts.app')

@section('title', $resep->nama_makanan)

@section('content')
<div class="container py-5">
    <div class="row g-5 align-items-start">

        <!-- Gambar -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <img src="{{ asset('images/' . ($resep->gambar ?? 'default.png')) }}" 
                     class="img-fluid w-100" 
                     alt="{{ $resep->nama_makanan }}">
            </div>
        </div>

        <!-- Detail -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 p-4 bg-white bg-gradient">

                <!-- Judul -->
                <h1 class="fw-bold text-dark mb-3">{{ $resep->nama_makanan }}</h1>

                <!-- Asal Makanan -->
                @php
                    $asalColors = [
                        'indonesia' => 'linear-gradient(135deg, #f9f9f9, #e8f5e9)',
                        'asia'      => 'linear-gradient(135deg, #f9f9f9, #e3f2fd)',
                        'eropa'     => 'linear-gradient(135deg, #f9f9f9, #ede7f6)',
                        'amerika'   => 'linear-gradient(135deg, #f9f9f9, #fff3e0)',
                        'default'   => 'linear-gradient(135deg, #f9f9f9, #f1f3f5)'
                    ];
                    $asal = strtolower($resep->asal_makanan);
                    $bgColor = $asalColors[$asal] ?? $asalColors['default'];
                @endphp
                <div class="mb-4">
                    <span class="asal-chip px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center"
                          style="background: {{ $bgColor }}; color:#212529; font-size: 0.9rem; font-weight: 500;">
                        <i class="bi bi-globe2 me-2 text-primary"></i> 
                        {{ ucfirst($resep->asal_makanan) }}
                    </span>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-2">📖 Deskripsi</h5>
                    <p class="text-secondary fs-6">
                        {{ $resep->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                <!-- Bahan -->
                <div class="mb-4">
                    <h5 class="fw-bold text-success mb-3">🥗 Bahan-bahan</h5>
                    <ul class="list-group list-group-flush">
                        @foreach(explode("\n", $resep->bahan) as $bahan)
                            @if(!empty(trim($bahan)))
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    {{ $bahan }}
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <!-- Cara Masak -->
                <div class="mb-4">
                    <h5 class="fw-bold text-danger mb-3">👨‍🍳 Cara Memasak</h5>
                    @php $steps = array_filter(explode("\n", $resep->cara_masak)); @endphp
                    <div class="timeline">
                        @foreach($steps as $index => $langkah)
                            <div class="timeline-step">
                                <span class="step-number">{{ $index + 1 }}</span>
                                <p class="mb-0">{{ $langkah }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Navigasi -->
                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="{{ route('makanan.saya') }}" 
                       class="btn btn-outline-primary rounded-pill px-4 fw-semibold shadow-sm hover-scale">
                        ⬅ Makanan Saya
                    </a>
                    <a href="{{ route('dashboard') }}" 
                       class="btn btn-dark rounded-pill px-4 fw-semibold shadow-sm hover-scale">
                        🏠 Halaman Utama
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Rekomendasi Resep Lainnya -->
    <div class="mt-5">
        <h3 class="fw-bold text-center mb-4">🍴 Rekomendasi Resep Lainnya</h3>
        <div class="row g-4">
            @foreach($resepLainnya as $item)
                <div class="col-md-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 hover-scale">
                        <img src="{{ asset('images/' . ($item->gambar ?? 'default.png')) }}" 
                             class="card-img-top rounded-top-4" 
                             style="height:160px; object-fit:cover;" 
                             alt="{{ $item->nama_makanan }}">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $item->nama_makanan }}</h6>
                            <p class="text-muted small mb-2">🌍 {{ $item->asal_makanan }}</p>
                            <a href="{{ route('reseps.show', $item->id_resep) }}" 
                               class="btn btn-sm btn-primary rounded-pill px-3">
                                Lihat Resep
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

<!-- Styling modern -->
<style>
    .hover-scale {
        transition: all 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* Timeline step untuk cara masak */
    .timeline {
        border-left: 3px solid #dc3545;
        padding-left: 15px;
        margin-left: 10px;
    }
    .timeline-step {
        position: relative;
        margin-bottom: 20px;
    }
    .timeline-step .step-number {
        position: absolute;
        left: -35px;
        top: 0;
        background: #dc3545;
        color: #ffffffff;
        font-weight: bold;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* Chip asal makanan */
    .asal-chip {
        transition: all 0.3s ease;
    }
    .asal-chip:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
</style>
@endsection
