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
      <div>
        <div class="card" style="padding: 0; overflow: hidden; border-radius: var(--radius-lg); box-shadow: var(--shadow-md)">
          @if($destination->image_url)
            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
          @else
            <img src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $destination->name }}" style="width: 100%; aspect-ratio: 4/3; object-fit: cover" loading="lazy">
          @endif
        </div>
      </div>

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
