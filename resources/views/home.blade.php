@extends('layouts.app')
@section('title', 'Beranda')
@section('content')

<!-- 1. Hero Section -->
<section class="hero">
  <div class="hero-bg" style="background-image: url('{{ asset('images/hero-menara-kudus-opt.jpg') }}')"></div>
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="hero-content">
      <span class="eyebrow"><i class="bi bi-moon-stars"></i> Jejak Spiritual Nusantara</span>
      <h1>Menelusuri Jejak Para Sunan, Merawat Warisan Luhur Nusantara</h1>
      <p>Temukan destinasi ziarah makam para Wali Songo dan situs religi bersejarah di seluruh penjuru Nusantara. Rencanakan perjalanan spiritual yang khidmat, nyaman, dan penuh keberkahan bersama Nusa Religi.</p>
      <div class="hero-actions">
        <a href="{{ route('destinations.index') }}" class="btn btn-gold btn-lg">
          <i class="bi bi-compass"></i> Jelajahi Destinasi
        </a>
        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="btn btn-wa btn-lg">
          <i class="bi bi-whatsapp"></i> Konsultasi WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 2. Search & Filter Bar -->
<section class="section-sm" style="background-color: var(--cream-100); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <div class="text-center" style="margin-bottom: 24px">
      <h2 class="section-title" style="font-size: 26px; margin-bottom: 6px">Pencarian Destinasi Ziarah</h2>
      <p class="section-sub" style="margin-bottom: 0">Cari makam Sunan atau situs bersejarah berdasarkan nama, provinsi, atau wilayah.</p>
    </div>
    <form action="{{ route('destinations.index') }}" method="GET" class="filter-bar">
      <div class="form-group">
        <label for="q"><i class="bi bi-search" style="color:var(--gold-500)"></i> Nama Sunan / Lokasi</label>
        <input type="text" id="q" name="q" class="form-control" placeholder="Contoh: Sunan Kalijaga, Kudus, Demak..." value="{{ request('q') }}">
      </div>
      <div class="form-group">
        <label for="province"><i class="bi bi-geo-alt" style="color:var(--gold-500)"></i> Provinsi</label>
        <select id="province" name="province" class="form-control">
          <option value="">Semua Provinsi</option>
          @foreach($provinces as $p)
            <option value="{{ $p }}" {{ request('province') == $p ? 'selected' : '' }}>{{ $p }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="island"><i class="bi bi-map" style="color:var(--gold-500)"></i> Wilayah</label>
        <select id="island" name="island" class="form-control">
          <option value="">Semua Wilayah</option>
          @foreach($islands as $i)
            <option value="{{ $i }}" {{ request('island') == $i ? 'selected' : '' }}>{{ $i }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>&nbsp;</label>
        <button type="submit" class="btn btn-primary" style="width:100%; height:44px">
          <i class="bi bi-search"></i> Cari
        </button>
      </div>
    </form>
  </div>
</section>

<!-- 3. Featured Destinations (Grid 4 & Compact Cards) -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Destinasi Ziarah Unggulan</h2>
        <p class="section-sub">Pilihan destinasi makam para Sunan dan masjid bersejarah yang paling banyak diziarahi jamaah.</p>
      </div>
      <a href="{{ route('destinations.index') }}" class="btn btn-outline">
        Lihat Semua Destinasi <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="grid grid-4" style="gap: 16px">
      @forelse($featuredDestinations->take(4) as $d)
        <a href="{{ route('destinations.show', $d->slug) }}" class="dest-card">
          <div class="img-wrap" style="height: 140px; aspect-ratio: 16/10;">
            @if($d->image_url)
              <img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
            @else
              <img src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $d->name }}" loading="lazy">
            @endif
          </div>
          <div class="meta" style="padding: 12px;">
            <div class="badges" style="gap: 5px; margin-bottom: 6px;">
              @if($d->category)
                <span class="badge badge-gold" style="font-size: 10.5px; padding: 2px 7px;">{{ $d->category }}</span>
              @endif
              @if($d->figure_name)
                <span class="badge" style="font-size: 10.5px; padding: 2px 7px;">{{ $d->figure_name }}</span>
              @endif
            </div>
            <h3 style="font-size: 15px; line-height: 1.35; margin-bottom: 4px;">{{ $d->name }}</h3>
            <p class="loc" style="font-size: 11.5px; margin-bottom: 6px;">
              <i class="bi bi-geo-alt-fill"></i> {{ $d->city }}, {{ $d->province }}
            </p>
            @if($d->description)
              <p class="desc" style="font-size: 12px; line-height: 1.4; margin-bottom: 8px;">{{ \Illuminate\Support\Str::limit($d->description, 75) }}</p>
            @endif
            <div class="card-footer-btn" style="padding-top: 8px; font-size: 12px;">
              <span>Lihat Detail Lengkap <i class="bi bi-arrow-right"></i></span>
            </div>
          </div>
        </a>
      @empty
        <div class="empty" style="grid-column: 1 / -1">
          <div class="icon"><i class="bi bi-inbox"></i></div>
          <p>Belum ada destinasi unggulan yang ditambahkan.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- 4. Regions Section -->
<section class="section" style="background-color: var(--white); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <div class="text-center" style="margin-bottom: 36px">
      <h2 class="section-title">Jelajahi Berdasarkan Wilayah</h2>
      <p class="section-sub">Temukan sebaran makam para wali dan masjid bersejarah di berbagai pulau Nusantara.</p>
      <div class="divider-gold"></div>
    </div>
    <div class="grid grid-4">
      @forelse($regions as $r)
        <a href="{{ route('destinations.index', ['island' => $r->island]) }}" 
           class="region-card"
           style="background: linear-gradient(to top, rgba(10, 40, 20, 0.85), rgba(10, 40, 20, 0.3)), url('{{ asset('images/peta-indonesia.jpeg') }}') center/cover no-repeat;"
        >
          <i class="bi bi-geo-alt-fill icon"></i>
          <div class="content">
            <h3>{{ $r->island }}</h3>
            <p><i class="bi bi-pin-map"></i> {{ $r->total }} Destinasi Terdaftar</p>
          </div>
        </a>
      @empty
        <div class="empty" style="grid-column: 1 / -1">
          <p>Belum ada data wilayah destinasi.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- 5. Tour Packages (Grid 4 & Compact Cards) -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title">Paket Perjalanan Ziarah</h2>
        <p class="section-sub">Rangkaian perjalanan ziarah terorganisir dengan akomodasi nyaman dan pemandu berpengalaman.</p>
      </div>
      <a href="{{ route('packages.index') }}" class="btn btn-outline">
        Lihat Semua Paket <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="grid grid-4" style="gap: 16px;">
      @forelse($packages->take(4) as $p)
        <a href="{{ route('packages.show', $p->slug) }}" class="pkg-card">
          <div class="img" style="overflow: hidden; padding: 0; height: 140px;">
            <img 
              src="{{ !empty($p->image) ? asset('storage/' . $p->image) : asset('images/storage/packages/Paket-Ziarah.default.png') }}" 
              alt="{{ $p->name }}" 
              style="width: 100%; height: 100%; object-fit: cover; display: block;"
              loading="lazy"
            >
          </div>
          <div class="meta" style="padding: 12px;">
            <span class="badge badge-gold" style="align-self:flex-start; margin-bottom:6px; font-size:10.5px; padding:2px 7px;">Paket Resmi</span>
            <h3 style="font-size: 15px; line-height: 1.35; margin-bottom: 6px;">{{ $p->name }}</h3>
            <p class="route" style="font-size: 11.5px; margin-bottom: 4px;">
              <i class="bi bi-signpost-split" style="color:var(--gold-500)"></i>
              {{ $p->itinerary ? \Illuminate\Support\Str::limit(trim($p->itinerary), 45) : ($p->route ?? 'Rute fleksibel & terorganisir') }}
            </p>
            <p class="duration" style="font-size: 11.5px; margin-bottom: 8px;">
              <i class="bi bi-clock-history" style="color:var(--gold-500)"></i> {{ $p->duration }}
            </p>
            @if($p->price)
              <p class="price" style="font-size: 14px; margin-top: auto;">
                Rp {{ number_format($p->price, 0, ',', '.') }}
                <span style="font-size:11px; font-weight:normal; color:var(--ink-400)">/ orang</span>
              </p>
            @endif
          </div>
        </a>
      @empty
        <div class="empty" style="grid-column: 1 / -1">
          <div class="icon"><i class="bi bi-box-seam"></i></div>
          <p>Belum ada paket ziarah yang dipublikasikan.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- 6. About Nusa Religi Preview -->
<section class="section" style="background-color: var(--white); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <div class="grid grid-2" style="align-items: center; gap: 48px">
      <div>
        <span class="badge badge-gold" style="margin-bottom: 14px">Warisan Spiritual</span>
        <h2 class="section-title" style="margin-bottom: 16px">Mengenal Nusa Religi</h2>
        <p style="color: var(--ink-700); line-height: 1.8; margin-bottom: 20px">
          Nusa Religi hadir sebagai rujukan terpercaya untuk memudahkan umat Islam menapaki jejak dakwah para Sunan dan ulama Nusantara. Kami menyajikan informasi komprehensif mulai dari sejarah, rute ziarah, fasilitas lokasi, hingga paket perjalanan yang terkurasi.
        </p>
        <ul class="feature-list">
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span><strong>Informasi Akurat & Terverifikasi:</strong> Profil makam para Sunan dan masjid bersejarah dirangkum secara faktual.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span><strong>Konsultasi Cepat via WhatsApp:</strong> Terhubung langsung dengan tim admin untuk tanya jawab rute dan tata cara ziarah.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span><strong>Paket Ziarah Terorganisir:</strong> Fasilitas transportasi dan akomodasi yang memprioritaskan kenyamanan jamaah.</span>
          </li>
        </ul>
        <a href="{{ route('about') }}" class="btn btn-outline" style="margin-top: 12px">
          Pelajari Profil Lengkap <i class="bi bi-arrow-right"></i>
        </a>
      </div>
      <div>
        <div class="card" style="padding: 0; overflow: hidden; border-radius: var(--radius-lg); box-shadow: var(--shadow-md)">
          <img src="{{ asset('images/Hal-Beranda.jpeg') }}" alt="NusaReligi.id" style="width:100%; aspect-ratio: 4/3; object-fit: cover" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 7. Value Propositions / Keunggulan Layanan -->
<section class="section">
  <div class="container">
    <div class="text-center" style="margin-bottom: 36px">
      <h2 class="section-title">Keunggulan Nusa Religi</h2>
      <p class="section-sub">Komitmen kami dalam memberikan layanan informasi dan pendampingan ziarah terbaik.</p>
      <div class="divider-gold"></div>
    </div>
    <div class="grid grid-4">
      <div class="card card-body text-center">
        <i class="bi bi-shield-check" style="font-size: 38px; color: var(--gold-500)"></i>
        <h3 style="font-size: 18px; margin: 14px 0 8px">Informasi Sahih</h3>
        <p style="color: var(--ink-500); font-size: 14px; margin: 0; line-height: 1.6">Data sejarah dan lokasi diverifikasi secara cermat untuk kenyamanan ziarah Anda.</p>
      </div>
      <div class="card card-body text-center">
        <i class="bi bi-chat-dots" style="font-size: 38px; color: var(--gold-500)"></i>
        <h3 style="font-size: 18px; margin: 14px 0 8px">Konsultasi Ramah</h3>
        <p style="color: var(--ink-500); font-size: 14px; margin: 0; line-height: 1.6">Layanan tanya jawab langsung dengan admin via WhatsApp siap membantu jamaah.</p>
      </div>
      <div class="card card-body text-center">
        <i class="bi bi-map" style="font-size: 38px; color: var(--gold-500)"></i>
        <h3 style="font-size: 18px; margin: 14px 0 8px">Rute Terencana</h3>
        <p style="color: var(--ink-500); font-size: 14px; margin: 0; line-height: 1.6">Pilihan rute ziarah efisien menghemat waktu dan tenaga rombongan jamaah.</p>
      </div>
      <div class="card card-body text-center">
        <i class="bi bi-phone" style="font-size: 38px; color: var(--gold-500)"></i>
        <h3 style="font-size: 18px; margin: 14px 0 8px">Akses Mudah</h3>
        <p style="color: var(--ink-500); font-size: 14px; margin: 0; line-height: 1.6">Tampilan website responsif dan nyaman diakses dari ponsel, tablet, maupun komputer.</p>
      </div>
    </div>
  </div>
</section>

<!-- 8. WhatsApp Call-to-Action Banner -->
<section class="section-sm">
  <div class="container">
    <div class="whatsapp-box">
      <h3>Ingin Merencanakan Ziarah Bersama Rombongan?</h3>
      <p>Konsultasikan kebutuhan perjalanan ziarah makam para Sunan Anda dengan admin Nusa Religi. Kami siap membantu merekomendasikan rute terbaik dan paket yang sesuai.</p>
      <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="btn btn-wa btn-lg">
        <i class="bi bi-whatsapp"></i> Chat WhatsApp Sekarang
      </a>
    </div>
  </div>
</section>

@endsection