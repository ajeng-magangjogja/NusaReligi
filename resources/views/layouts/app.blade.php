<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Nusa Religi') - Wisata Religi Nusantara</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230f3d2e'/><text x='50%' y='54%' dominant-baseline='middle' text-anchor='middle' fill='%23d4af37' font-family='Georgia, serif' font-size='65' font-weight='bold'>N</text></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('head')

    <style>
        .account-dropdown {
            position: relative;
        }

        .account-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .account-menu {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 190px;
            padding: 8px;
            background: #fff;
            border: 1px solid #EDE2D8;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(70, 48, 35, .15);
            z-index: 1100;
        }

        .account-menu.show {
            display: block;
        }

        .account-menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 11px 12px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: #765746;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
        }

        .account-menu-link:hover {
            background: #F3E9DF;
            color: #765746;
        }

        .account-logout {
            color: #A34D42;
        }

        .account-divider {
            height: 1px;
            margin: 6px 0;
            background: #EDE2D8;
        }

        .mobile-account-name {
            color: #fff;
            font-weight: 600;
            padding: 10px 0;
        }

        .mobile-account-links {
            display: grid;
            gap: 8px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

@php
    $wa = \App\Models\Setting::get('whatsapp_number', '6289681198159');
    $siteName = \App\Models\Setting::get('site_name', 'Nusa Religi');
@endphp

<nav class="navbar">
    <div class="inner">

        <!-- Brand -->
        <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('customer.dashboard') : route('home') }}" class="brand">
            <span class="logo">&gt;&lt;</span>
            <span class="brand-text">
                <span class="brand-title">{{ $siteName }}</span>
                <span class="brand-sub">Ziarah Nusantara</span>
            </span>
        </a>

        <!-- Navigation Menu -->
        <div class="nav-menu">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ route('destinations.index') }}"
               class="{{ request()->routeIs('destinations.*') ? 'active' : '' }}">
                Destinasi Ziarah
            </a>

            <a href="{{ route('packages.index') }}"
               class="{{ request()->routeIs('packages.*') ? 'active' : '' }}">
                Paket Ziarah
            </a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}">
                Tentang Kami
            </a>

            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                Hubungi Admin
            </a>
        </div>

        <!-- Right Actions -->
        <div class="nav-actions">

            @auth
                <div class="account-dropdown">

                    <button
                        type="button"
                        id="accountTrigger"
                        class="btn btn-sm btn-outline-light account-trigger"
                        aria-expanded="false"
                        aria-controls="accountMenu"
                    >
                        <i class="bi bi-person-circle"></i>
                        <span>{{ auth()->user()->name }}</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>

                    <div id="accountMenu" class="account-menu">

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="account-menu-link">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}"
                               class="account-menu-link">
                                <i class="bi bi-grid"></i>
                                Dashboard
                            </a>
                        @endif

                        <a href="{{ route('profile.edit') }}"
                           class="account-menu-link">
                            <i class="bi bi-person"></i>
                            Profil Saya
                        </a>

                        <div class="account-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="account-menu-link account-logout">
                                <i class="bi bi-box-arrow-right"></i>
                                Keluar
                            </button>
                        </form>

                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="btn btn-sm btn-gold">
                    Daftar
                </a>
            @endauth

            <a href="https://wa.me/{{ $wa }}"
               target="_blank"
               class="btn btn-sm btn-wa">
                <i class="bi bi-whatsapp"></i>
                WhatsApp
            </a>
        </div>

        <!-- Mobile Hamburger -->
        <button
            class="hamburger"
            id="navbarToggle"
            aria-label="Buka Menu"
            aria-expanded="false"
            type="button"
        >
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Mobile Drawer -->
    <div class="mobile-nav" id="mobileNavDrawer">

        <a href="{{ route('home') }}"
           class="mobile-link {{ request()->routeIs('home') ? 'active' : '' }}">
            Beranda
        </a>

        <a href="{{ route('destinations.index') }}"
           class="mobile-link {{ request()->routeIs('destinations.*') ? 'active' : '' }}">
            Destinasi Ziarah
        </a>

        <a href="{{ route('packages.index') }}"
           class="mobile-link {{ request()->routeIs('packages.*') ? 'active' : '' }}">
            Paket Ziarah
        </a>

        <a href="{{ route('about') }}"
           class="mobile-link {{ request()->routeIs('about') ? 'active' : '' }}">
            Tentang Kami
        </a>

        <a href="{{ route('contact') }}"
           class="mobile-link {{ request()->routeIs('contact') ? 'active' : '' }}">
            Hubungi Admin
        </a>

        <div class="mobile-actions">

            @auth
                <div class="mobile-account-name">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                </div>

                <div class="mobile-account-links">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-gold">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}"
                           class="btn btn-outline-light">
                            Dashboard
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-outline-light">
                        Profil Saya
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn btn-outline-light"
                                style="width:100%">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-gold">
                        Daftar
                    </a>
                </div>
            @endauth

            <a href="https://wa.me/{{ $wa }}"
               target="_blank"
               class="btn btn-wa">
                <i class="bi bi-whatsapp"></i>
                Konsultasi WhatsApp
            </a>
        </div>
    </div>
</nav>

<!-- Notifications -->
@if(session('success'))
    <div class="container" style="margin-top:20px">
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container" style="margin-top:20px">
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    </div>
@endif

<!-- Page Content -->
@yield('content')

{{ $slot ?? '' }}

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="grid grid-3" style="grid-template-columns: 1.2fr 0.6fr 1.2fr;">

            <div>
                <h3>{{ $siteName }}</h3>

                <p>
                    Platform informasi destinasi ziarah makam para Sunan dan wisata religi Nusantara.
                    Merawat warisan spiritual dan sejarah luhur bangsa dengan penuh khidmat.
                </p>

                <p style="margin-top:16px">
                    <a href="https://wa.me/{{ $wa }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-gold">
                        <i class="bi bi-whatsapp"></i>
                        Chat Admin
                    </a>
                </p>
            </div>

            <div>
                <h4>Navigasi Cepat</h4>

                <div class="links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('destinations.index') }}">Destinasi Ziarah</a>
                    <a href="{{ route('packages.index') }}">Paket Ziarah</a>
                    <a href="{{ route('about') }}">Tentang Kami</a>
                    <a href="{{ route('contact') }}">Hubungi Admin</a>
                </div>
            </div>

            <div>
                <h4>Informasi & Layanan</h4>

                <p>
                    <i class="bi bi-whatsapp"
                       style="color:var(--gold-300);margin-right:8px"></i>
                    WhatsApp:
                    <a href="https://wa.me/{{ $wa }}" target="_blank">
                        +{{ $wa }}
                    </a>
                </p>

                <p>
                    <i class="bi bi-envelope"
                    style="color:var(--gold-300);margin-right:8px"></i>
                    Email:
                    <a href="mailto:info@nusareligi.id">
                        info@nusareligi.id
                    </a>
                </p>

                <p>
                    <i class="bi bi-geo-alt"
                    style="color:var(--gold-300);margin-right:8px"></i>
                    <a href="https://www.google.com/maps/search/?api=1&query=Yogyakarta%2C+Indonesia" target="_blank" rel="noopener noreferrer">
                        Jejak Spiritual & Budaya Nusantara, Yogyakarta, Indonesia.
                    </a>
                </p>
            </div>

        </div>

        <hr>

        <p class="copy">
            &copy; {{ date('Y') }} {{ $siteName }}.
            Seluruh hak cipta dilindungi undang-undang.
        </p>
    </div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/{{ $wa }}"
   target="_blank"
   class="wa-float"
   aria-label="Konsultasi WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Navbar Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.getElementById('accountTrigger');
        const menu = document.getElementById('accountMenu');

        if (trigger && menu) {
            trigger.addEventListener('click', function (event) {
                event.stopPropagation();

                const isOpen = menu.classList.toggle('show');
                trigger.setAttribute('aria-expanded', isOpen);
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target) && !trigger.contains(event.target)) {
                    menu.classList.remove('show');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        }

        const navbarToggle = document.getElementById('navbarToggle');
        const mobileNav = document.getElementById('mobileNavDrawer');

        if (navbarToggle && mobileNav) {
            navbarToggle.addEventListener('click', function () {
                const isOpen = mobileNav.classList.toggle('open');
                navbarToggle.setAttribute('aria-expanded', isOpen);
            });
        }
    });
</script>

@stack('scripts')

</body>
</html>