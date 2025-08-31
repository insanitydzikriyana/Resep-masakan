@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container mt-4">

    {{-- Pesan sukses / error --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger rounded-3 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="card bg-dark text-light shadow rounded-4">
        <div class="card-body text-center">
            <img src="{{ asset('images/user.png') }}" 
                 class="rounded-circle mb-3 border border-info"
                 width="100" height="100" alt="User">

            <h4 class="fw-bold text-info">{{ $user['name'] }}</h4>
            <p class="text-muted">{{ $user['email'] }}</p>

            <div class="mt-3">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-info rounded-pill">
                    ✏ Edit Profil
                </a>
                <a href="{{ route('profile.password') }}" class="btn btn-outline-warning rounded-pill">
                    🔑 Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
