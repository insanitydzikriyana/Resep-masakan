@extends('layouts.app')

@section('title', 'Tambah Resep')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Card -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient text-white rounded-top-4" 
                     style="background: linear-gradient(90deg, #0d6efd, #6610f2);">
                    <h4 class="mb-0 fw-bold">➕ Tambah Resep Baru</h4>
                </div>

                <div class="card-body p-4 bg-light">

                    <!-- Form -->
                    <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Nama Makanan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🍽️ Nama Makanan</label>
                            <input type="text" name="nama_makanan" class="form-control text-dark" placeholder="Contoh: Rendang" required>
                        </div>

                        <!-- Asal Makanan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🌍 Asal Makanan</label>
                            <input type="text" name="asal_makanan" class="form-control text-dark" placeholder="Contoh: Padang" required>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">📝 Deskripsi</label>
                            <textarea name="deskripsi" class="form-control text-dark" rows="3" placeholder="Ceritakan tentang makanan ini..."></textarea>
                        </div>

                        <!-- Bahan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🥗 Bahan-bahan <small class="text-muted">(pisahkan dengan Enter)</small></label>
                            <textarea name="bahan" class="form-control text-dark" rows="4" placeholder="Contoh: 
- 500gr daging sapi
- 2 siung bawang putih
- 3 sdm kecap manis"></textarea>
                        </div>

                        <!-- Cara Memasak -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">👨‍🍳 Cara Memasak <small class="text-muted">(pisahkan dengan Enter)</small></label>
                            <textarea name="cara_masak" class="form-control text-dark" rows="6" placeholder="Contoh: 
1. Haluskan bumbu
2. Tumis hingga harum
3. Masukkan daging dan masak hingga matang"></textarea>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">📷 Upload Gambar</label>
                            <input type="file" name="gambar" class="form-control text-dark">
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('makanan.saya') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-success px-4 rounded-pill">
                                💾 Simpan Resep
                            </button>
                        </div>
                    </form>

                </div>
            </div>
            <!-- End Card -->

        </div>
    </div>
</div>
@endsection
