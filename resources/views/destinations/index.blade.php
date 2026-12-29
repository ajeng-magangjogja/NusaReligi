@extends('layouts.app')
@section('title', 'Destinasi Ziarah')
@section('content')

<section class="about-hero" style="padding: 36px 0 !important; min-height: 150px !important; display: flex; align-items: center; background-color: var(--green-900) !important; color: #fff !important; text-align: center;">
  <div class="container">
    <h1 style="font-size: 28px !important; line-height: 1.3 !important; margin-bottom: 6px !important; color: #fff !important;">Destinasi Wisata Religi & Ziarah</h1>
    <p style="font-size: 13px !important; line-height: 1.5 !important; margin-bottom: 0 !important; color: rgba(255,255,255,0.85) !important;">Jelajahi makam para Wali Songo, ulama karismatik, dan masjid bersejarah di seluruh Nusantara.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    {{-- Fitur Pencarian & Filter (diperbesar sedikit) --}}
    <form method="GET" action="{{ route('destinations.index') }}" class="filter-bar" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; padding: 20px; margin-bottom: 28px; background: var(--cream-100, #faf8f3); border: 1px solid var(--border-light, #e5e0d5); border-radius: var(--radius-md, 10px); align-items: end;">
      <div class="form-group" style="margin-bottom: 0;">
        <label for="q" style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">
          <i class="bi bi-search" style="color:var(--gold-500)"></i> Cari Destinasi
        </label>
        <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, tokoh, kota..." style="height: 42px; font-size: 14px; padding: 8px 12px; width: 100%;">
      </div>

      <div class="form-group" style="margin-bottom: 0;">
        <label for="province" style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">
          <i class="bi bi-geo-alt" style="color:var(--gold-500)"></i> Provinsi
        </label>
        <select id="province" name="province" class="form-control" style="height: 42px; font-size: 14px; padding: 8px 12px; width: 100%;">
          <option value="">Semua Provinsi</option>
          @foreach($provinces as $p)
            <option value="{{ $p }}" {{ request('province') == $p ? 'selected' : '' }}>{{ $p }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 0;">
        <label for="island" style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">
          <i class="bi bi-map" style="color:var(--gold-500)"></i> Wilayah
        </label>
        <select id="island" name="island" class="form-control" style="height: 42px; font-size: 14px; padding: 8px 12px; width: 100%;">
          <option value="">Semua Wilayah</option>
          @foreach($islands as $i)
            <option value="{{ $i }}" {{ request('island') == $i ? 'selected' : '' }}>{{ $i }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 0;">
        <label for="category" style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">
          <i class="bi bi-tag" style="color:var(--gold-500)"></i> Kategori
        </label>
        <select id="category" name="category" class="form-control" style="height: 42px; font-size: 14px; padding: 8px 12px; width: 100%;">
          <option value="">Semua Kategori</option>
          @foreach($categories as $c)
            <option value="{{ $c }}" {{ request('category') == $c ? 'selected' : '' }}>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 0;">
        <label for="sort" style="font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block;">
          <i class="bi bi-arrow-down-up" style="color:var(--gold-500)"></i> Urutkan
        </label>
        <select id="sort" name="sort" class="form-control" style="height: 42px; font-size: 14px; padding: 8px 12px; width: 100%;">
          <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
          <option value="province" {{ request('sort') == 'province' ? 'selected' : '' }}>Provinsi</option>
        </select>
      </div>

      <div class="form-group" style="display:flex; gap:8px; margin-bottom: 0;">
        <button type="submit" class="btn btn-primary" style="height:42px; font-size:14px; padding:0 16px; flex:1;">
          <i class="bi bi-filter"></i> Terapkan
        </button>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline" style="height:42px; font-size:14px; padding:0 14px; display:inline-flex; align-items:center;" title="Reset filter">
          Reset
        </a>
      </div>
    </form>

    @if($destinations->count())
      <div style="display: flex; align-items: center; gap: 12px;">
        {{-- Tombol Kiri (<) --}}
        @if($destinations->onFirstPage())
          <span aria-disabled="true" style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; flex-shrink:0; border-radius:50%; border:1px solid var(--border-light, #e5e0d5); background:#fff; color:var(--ink-700, #1f3b2c); font-size:16px; opacity:0.35; cursor:not-allowed;">
            <i class="bi bi-chevron-left"></i>
          </span>
        @else
          <a href="{{ $destinations->previousPageUrl() }}" aria-label="Halaman sebelumnya" style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; flex-shrink:0; border-radius:50%; border:1px solid var(--border-light, #e5e0d5); background:#fff; color:var(--ink-700, #1f3b2c); font-size:16px; text-decoration:none; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <i class="bi bi-chevron-left"></i>
          </a>
        @endif

        {{-- Grid Kartu Destinasi --}}
        <div class="grid grid-3" style="flex: 1; gap: 16px;">
          @foreach($destinations as $d)
            <a href="{{ route('destinations.show', $d->slug) }}" class="dest-card">
              <div class="img-wrap" style="height: 155px; aspect-ratio: 16 / 10; overflow: hidden;">
                <img 
                  src="{{ $d->image_url ?: asset('images/destinations/default-destination.svg') }}" 
                  alt="{{ $d->name }}" 
                  loading="lazy"
                  style="width: 100%; height: 100%; object-fit: cover; display: block;"
                  onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'"
                >
              </div>
              <div class="meta" style="padding: 14px;">
                <div class="badges" style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px;">
                  @if($d->category)
                    <span class="badge badge-gold" style="font-size: 11px; padding: 3px 8px;">{{ $d->category }}</span>
                  @endif
                  @if($d->figure_name)
                    <span class="badge" style="font-size: 11px; padding: 3px 8px;">{{ $d->figure_name }}</span>
                  @endif
                </div>
                <h3 style="font-size: 16px; margin-bottom: 6px;">{{ $d->name }}</h3>
                <p class="loc" style="font-size: 12px; margin-bottom: 6px;">
                  <i class="bi bi-geo-alt-fill"></i> {{ $d->city }}, {{ $d->province }}
                </p>
                @if($d->description)
                  <p class="desc" style="font-size: 12.5px; line-height: 1.45; margin-bottom: 10px;">
                    {{ \Illuminate\Support\Str::limit($d->description, 95) }}
                  </p>
                @endif
                <div class="card-footer-btn" style="padding-top: 10px; font-size: 12.5px;">
                  <span>Lihat Detail Lengkap <i class="bi bi-arrow-right"></i></span>
                </div>
              </div>
            </a>
          @endforeach
        </div>

        {{-- Tombol Kanan (>) --}}
        @if($destinations->hasMorePages())
          <a href="{{ $destinations->nextPageUrl() }}" aria-label="Halaman berikutnya" style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; flex-shrink:0; border-radius:50%; border:1px solid var(--border-light, #e5e0d5); background:#fff; color:var(--ink-700, #1f3b2c); font-size:16px; text-decoration:none; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <i class="bi bi-chevron-right"></i>
          </a>
        @else
          <span aria-disabled="true" style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; flex-shrink:0; border-radius:50%; border:1px solid var(--border-light, #e5e0d5); background:#fff; color:var(--ink-700, #1f3b2c); font-size:16px; opacity:0.35; cursor:not-allowed;">
            <i class="bi bi-chevron-right"></i>
          </span>
        @endif
      </div>

      {{-- Angka Halaman di Tengah Bawah --}}
      @if($destinations->lastPage() > 1)
        <div style="text-align: center; margin-top: 24px; font-size: 14px; color: var(--ink-500, #555);">
          Halaman <strong style="font-weight: 600; color: inherit;">{{ $destinations->currentPage() }}</strong> dari {{ $destinations->lastPage() }}
        </div>
      @endif
    @else
      <div class="empty">
        <div class="icon"><i class="bi bi-search"></i></div>
        <h3>Tidak ada destinasi yang sesuai</h3>
        <p>Coba gunakan kata kunci lain atau ubah filter pencarian Anda.</p>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline" style="margin-top:12px">Lihat Semua Destinasi</a>
      </div>
    @endif
  </div>
</section>

@endsection