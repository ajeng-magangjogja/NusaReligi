<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') - Nusa Religi Admin</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230f3d2e'/><text x='50%' y='54%' dominant-baseline='middle' text-anchor='middle' fill='%23d4af37' font-family='Georgia, serif' font-size='65' font-weight='bold'>N</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
<div class="admin-shell">
  <!-- Admin Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
      <span class="logo">&gt;&lt;</span>
      <div>
        <div class="brand-title">Nusa Religi</div>
        <div class="brand-badge">Panel Administrator</div>
      </div>
    </a>

    <div class="section-label">Manajemen Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2"></i>
      <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.destinations.index') }}" class="nav-item {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
      <i class="bi bi-geo-alt"></i>
      <span>Kelola Destinasi</span>
    </a>
    <a href="{{ route('admin.packages.index') }}" class="nav-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
      <i class="bi bi-box-seam"></i>
      <span>Kelola Paket Ziarah</span>
    </a>

    <div class="section-label">Data Pengguna</div>
    <a href="{{ route('admin.customers.index') }}" class="nav-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
      <i class="bi bi-people"></i>
      <span>Data Customer</span>
    </a>

    <div class="section-label">Pengaturan & Profil</div>
    <a href="{{ route('admin.settings.edit') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
      <i class="bi bi-gear"></i>
      <span>Pengaturan Website</span>
    </a>
    <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
      <i class="bi bi-person-circle"></i>
      <span>Profil Saya</span>
    </a>

    <div class="logout">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-light" style="width:100%; justify-content:center">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </button>
      </form>
    </div>
  </aside>

  <!-- Mobile Overlay -->
  <div class="admin-overlay" id="adminOverlay" onclick="document.getElementById('adminSidebar').classList.remove('open');this.classList.remove('open')"></div>

  <!-- Admin Main Area -->
  <div class="admin-main">
    <header class="admin-topbar">
      <div style="display:flex; align-items:center; gap:14px">
        <button class="hamburger" id="adminHamburger" style="color:var(--green-900)" onclick="document.getElementById('adminSidebar').classList.toggle('open');document.getElementById('adminOverlay').classList.toggle('open')" aria-label="Menu Sidebar">
          <i class="bi bi-list"></i>
        </button>
        <h1 class="title">@yield('title', 'Dashboard')</h1>
      </div>
      <div class="actions">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline">
          <i class="bi bi-box-arrow-up-right"></i> Lihat Situs
        </a>
        <div class="profile">
          <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
          <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>
      </div>
    </header>

    <main class="admin-content">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

@stack('scripts')
</body>
</html>