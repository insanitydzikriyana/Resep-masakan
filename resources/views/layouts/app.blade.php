<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'MAMASAK')</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-dark text-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg glass-nav shadow-sm fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand fw-bold text-info" href="/dashboard">🍽️ MAMASAK</a>

      <div class="d-flex align-items-center gap-3">
        @if(session('user'))
          <span class="fw-semibold text-light">
            <i class="bi bi-person-circle text-info"></i> {{ session('user') }}
          </span>
        @endif

        <!-- Hamburger -->
        <button class="btn btn-outline-info" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
          <i class="bi bi-list"></i>
        </button>
      </div>
    </div>
  </nav>

  <!-- Spacer -->
  <div style="margin-top: 80px;"></div>

  <!-- Sidebar Offcanvas -->
  <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasMenu">
    <div class="offcanvas-header border-bottom border-secondary">
      <h5 class="offcanvas-title text-info">⚙️ Menu</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">

      <!-- Profil -->
      @if(session('user'))
        <div class="text-center bg-dark py-4 shadow-sm">
          <img src="{{ asset('images/user.png') }}" alt="User" class="rounded-circle mb-2 border border-info" width="80" height="80">
          <h6 class="mb-0 text-light">{{ session('user') }}</h6>
          <small class="text-muted">{{ session('email') }}</small>
        </div>
      @endif

      <!-- Menu -->
      <ul class="list-group list-group-flush mt-2">
        <li class="list-group-item bg-dark text-light">
          <i class="bi bi-house-door me-2 text-info"></i>
          <a href="/dashboard" class="text-decoration-none text-light">Dashboard</a>
        </li>
        <li class="list-group-item bg-dark text-light">
          <i class="bi bi-journal-text me-2 text-info"></i>
          <a href="{{ route('makanan.saya') }}" class="text-decoration-none text-light">Makanan Saya</a>
        </li>
        <li class="list-group-item bg-dark text-light">
          <i class="bi bi-person me-2 text-info"></i>
          <a href="{{ route('profile.index') }}" class="text-decoration-none text-light">Profil</a>
        </li>
        <li class="list-group-item bg-dark text-light">
          <i class="bi bi-gear me-2 text-info"></i>
          <a href="/settings" class="text-decoration-none text-light">Pengaturan</a>
        </li>
        <li class="list-group-item bg-dark text-danger">
          <i class="bi bi-box-arrow-right me-2 text-danger"></i>
          <a href="/logout" class="text-decoration-none text-danger">Logout</a>
        </li>
      </ul>
    </div>
  </div>

  <!-- Konten -->
  <div class="container mt-4">
    @yield('content')
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/theme.css') }}">

</body>
</html>
