<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAMASAK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <!-- animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-light shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="/dashboard">REUSED MARKET</a>

            <div class="d-flex align-items-center gap-3">
                <!-- ✅ Nama user tampil hanya kalau login -->
               @if(session('user'))
    <span class="fw-semibold text-dark typewriter">
        👤 {{ session('user') }}
    </span>
@endif


                <!-- Hamburger Menu -->
                <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Sidebar Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <!-- Profil User -->
            @if(session('user'))
                <div class="text-center bg-light py-4 shadow-sm">
                    <img src="{{ asset('images/user.png') }}" alt="User" class="rounded-circle mb-2" width="80" height="80">
                    <h6 class="mb-0">{{ session('user') }}</h6>
                    <small class="text-muted">{{ session('email') }}</small>
                </div>
            @endif

            <!-- Menu -->
            <ul class="list-group list-group-flush mt-2">
                <li class="list-group-item">
                    <i class="bi bi-house-door me-2"></i>
                    <a href="/dashboard" class="text-decoration-none text-dark">Dashboard</a>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-journal-text me-2"></i>
                    <a href="{{ route('makanan.saya') }}" class="text-decoration-none text-dark">Makanan Saya</a>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-person me-2"></i>
                    <a href="/profile" class="text-decoration-none text-dark">Profil</a>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-gear me-2"></i>
                    <a href="/settings" class="text-decoration-none text-dark">Pengaturan</a>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-box-arrow-right me-2 text-danger"></i>
                    <a href="/logout" class="text-decoration-none text-danger">Logout</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
