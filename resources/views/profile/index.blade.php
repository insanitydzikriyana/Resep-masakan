@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container">

    <!-- Card Profile -->
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <!-- Header dengan gradient -->
        <div class="bg-primary bg-gradient text-white text-center py-4">
            <h3 class="mb-0 fw-bold">👤 Profil Saya</h3>
        </div>

        <div class="card-body text-center">
            <!-- Foto Profil -->
            <div class="mb-3">
                <img src="{{ $user->foto ? asset('images/foto_user/'.$user->foto) : asset('images/user.png') }}"
                     alt="Foto User"
                     class="rounded-circle border border-3 border-light shadow"
                     width="140" height="140">
            </div>

            <!-- Info User -->
            <h5 class="fw-bold mb-1">{{ $user->nama }}</h5>
            <p class="text-muted">{{ $user->email }}</p>

            <!-- Form Upload Foto -->
           <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data" class="mt-3 text-center">

                @csrf
                <div class="mb-3">
                    <input type="file" name="foto" class="form-control">
                </div>
                <button type="submit" class="btn btn-success w-50">
                    <i class="bi bi-upload me-1"></i> Ubah Foto
                </button>
            </form>
        </div>

        <!-- Footer Aksi -->
        <div class="card-footer bg-light text-center">
            <a href="/dashboard" class="btn btn-outline-primary btn-sm me-2">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
            <a href="/logout" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

</div>
@endsection
