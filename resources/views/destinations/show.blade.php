@extends('layouts.app')
@section('title', $destination->name)
@section('content')

<section class="section" style="padding-top: 36px">
  <div class="container">
    <div style="margin-bottom: 20px">
      <a href="{{ route('destinations.index') }}" class="btn btn-sm btn-outline">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Destinasi
      </a>
    </div>

    <div class="grid grid-2" style="align-items: start; gap: 40px">
      {{-- Kolom Kiri: Foto Utama, Galeri, Jam Operasional & Peta Lokasi --}}
      <div>
        <div class="card" style="padding: 0; overflow: hidden; border-radius: var(--radius-lg); box-shadow: var(--shadow-md)">
          @if($destination->image_url)
            <img id="main-destination-img" src="{{ $destination->image_url }}" alt="{{ $destination->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
          @else
            <img id="main-destination-img" src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $destination->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block" loading="lazy">
          @endif
        </div>

        {{-- 1. Galeri Foto Tambahan --}}
        @if(!empty($destination->gallery) && count($destination->gallery) > 0)
          <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 14px">
            @foreach($destination->gallery as $photo)
              <button type="button"
                onclick="document.getElementById('main-destination-img').src='{{ asset($photo) }}'"
                style="padding: 0; border: 2px solid var(--border-light); border-radius: 10px; overflow: hidden; cursor: pointer; background: none;">
                <img src="{{ asset($photo) }}"
                     alt="Galeri {{ $destination->name }}"
                     style="width: 100%; height: 72px; object-fit: cover; display: block"
                     loading="lazy">
              </button>
            @endforeach
          </div>
        @endif

        {{-- 2. Jam Operasional / Waktu Ziarah & 3. Tombol Peta Lokasi --}}
        <div class="card" style="margin-top: 20px; padding: 22px; border-radius: var(--radius-lg); border: 1px solid var(--border-light); box-shadow: var(--shadow-sm)">
          <h3 style="font-size: 16px; font-weight: 600; color: var(--green-900); margin-bottom: 16px; display: flex; align-items: center; gap: 8px">
            <i class="bi bi-clock-fill" style="color: var(--gold-500)"></i>
            Jam Operasional & Waktu Ziarah
          </h3>

          <div style="display: flex; flex-direction: column; gap: 14px; font-size: 14.5px; color: var(--ink-700); margin-bottom: 20px">
            <div style="padding-bottom: 12px; border-bottom: 1px solid var(--border-light)">
              <div style="font-size: 12.5px; color: var(--ink-500); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.4px; font-weight: 600">
                Waktu Buka
              </div>
              <div style="color: var(--green-900); font-weight: 600; line-height: 1.55; white-space: pre-line">{{ $destination->opening_hours ?? '05.00 – 22.00 WIB' }}</div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center">
              <span style="color: var(--ink-500)">Rekomendasi Waktu</span>
              <strong style="color: var(--green-900)">Pagi atau Sore hari</strong>
            </div>
          </div>

          @php
            $mapsQuery = $destination->name . ' ' . ($destination->location ?: ($destination->city . ', ' . $destination->province));
            $mapsUrl = !empty($destination->maps_url)
              ? $destination->maps_url
              : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapsQuery);
          @endphp
          <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
             class="btn"
             style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; background: var(--green-900); color: #fff; padding: 12px 16px; border-radius: 10px; text-decoration: none; font-weight: 500">
            <i class="bi bi-geo-alt-fill" style="color: var(--gold-500)"></i>
            Buka Peta Lokasi (Google Maps)
          </a>
        </div>
      </div>

      {{-- Kolom Kanan: Info Destinasi --}}
      <div>
        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px">
          @if($destination->category)
            <span class="badge badge-gold">{{ $destination->category }}</span>
          @endif
          @if($destination->figure_name)
            <span class="badge">{{ $destination->figure_name }}</span>
          @endif
        </div>

        <h1 style="font-family: var(--font-serif); font-size: 34px; color: var(--green-900); margin-bottom: 12px; line-height: 1.25">
          {{ $destination->name }}
        </h1>

        <p style="color: var(--ink-500); font-size: 15px; display:flex; align-items:center; gap:8px; margin-bottom: 20px">
          <i class="bi bi-geo-alt-fill" style="color: var(--gold-500)"></i>
          <span>{{ $destination->location ?: ($destination->city.', '.$destination->province) }}</span>
          @if($destination->island)
            <span>&bull; Pulau {{ $destination->island }}</span>
          @endif
        </p>

        <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
          <h3 style="font-size: 20px; margin-bottom: 10px">Tentang Destinasi</h3>
          <p style="color: var(--ink-700); line-height: 1.75; font-size: 16px">
            {{ $destination->description }}
          </p>
        </div>

        @if($destination->history)
          <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
            <h3 style="font-size: 20px; margin-bottom: 10px">Sejarah & Jejak Dakwah</h3>
            <p style="color: var(--ink-700); line-height: 1.75; font-size: 16px; white-space: pre-line">
              {{ $destination->history }}
            </p>
          </div>
        @endif

        <div class="whatsapp-box" style="padding: 28px; text-align: left">
          <h3 style="font-size: 20px; margin-bottom: 8px">Tertarik Mengunjungi Destinasi Ini?</h3>
          <p style="font-size: 14.5px; margin-bottom: 18px; color: rgba(255,255,255,0.9)">
            Dapatkan informasi rute ziarah terbaik, waktu kunjungan yang nyaman, dan panduan ziarah bersama admin Nusa Religi.
          </p>
          <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Nusa Religi, saya ingin bertanya tentang destinasi ziarah: '.$destination->name) }}" target="_blank" class="btn btn-wa">
            <i class="bi bi-whatsapp"></i> Tanya Info via WhatsApp
          </a>
        </div>
      </div>
    </div>

    @if($nearby->count())
      <div style="margin-top: 64px; padding-top: 48px; border-top: 1px solid var(--border-light)">
        <h2 class="section-title">Destinasi Ziarah Lainnya</h2>
        <p class="section-sub">Destinasi ziarah bersejarah lain yang berada di wilayah terdekat.</p>
        <div class="grid grid-3">
          @foreach($nearby as $n)
            <a href="{{ route('destinations.show', $n->slug) }}" class="dest-card">
              <div class="img-wrap">
                @if($n->image_url)
                  <img src="{{ $n->image_url }}" alt="{{ $n->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
                @else
                  <img src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $n->name }}" loading="lazy">
                @endif
              </div>
              <div class="meta">
                <div class="badges">
                  @if($n->category)
                    <span class="badge badge-gold">{{ $n->category }}</span>
                  @endif
                </div>
                <h3>{{ $n->name }}</h3>
                <p class="loc"><i class="bi bi-geo-alt-fill"></i> {{ $n->city }}, {{ $n->province }}</p>
                <div class="card-footer-btn">
                  <span>Lihat Detail <i class="bi bi-arrow-right"></i></span>
                </div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endsection