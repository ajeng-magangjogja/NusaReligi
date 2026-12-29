@extends('layouts.app')
@section('title', 'Dashboard Saya')
@section('content')

<section class="section-sm" style="background-color: var(--cream-100); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <span class="badge badge-gold" style="margin-bottom: 10px">Akun Jamaah</span>
    <h1 class="section-title" style="margin-bottom: 6px">Assalamu'alaikum, {{ auth()->user()->name }}</h1>
    <p class="section-sub" style="margin-bottom: 0">Selamat datang di akun Nusa Religi. Temukan inspirasi ziarah spiritual terbaik untuk Anda dan keluarga.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    {{-- Rekomendasi Destinasi Ziarah --}}
    <div class="section-head">
      <div>
        <h2 class="section-title">Rekomendasi Destinasi Ziarah</h2>
        <p class="section-sub">Destinasi makam para Sunan yang dapat Anda kunjungi.</p>
      </div>
      <a href="{{ route('destinations.index') }}" class="btn btn-outline">Lihat Semua Destinasi</a>
    </div>

    <div class="grid grid-4" style="gap: 16px; margin-bottom: 48px">
      @foreach($destinations as $d)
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
            </div>
            <h3 style="font-size: 15px; line-height: 1.35; margin-bottom: 4px;">{{ $d->name }}</h3>
            <p class="loc" style="font-size: 11.5px; margin-bottom: 8px;">
              <i class="bi bi-geo-alt-fill"></i> {{ $d->city }}, {{ $d->province }}
            </p>
            <div class="card-footer-btn" style="padding-top: 8px; font-size: 12px;">
              <span>Lihat Detail Lengkap <i class="bi bi-arrow-right"></i></span>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    {{-- Pilihan Paket Perjalanan --}}
    <div class="section-head">
      <div>
        <h2 class="section-title">Pilihan Paket Perjalanan</h2>
        <p class="section-sub">Paket wisata ziarah terorganisir untuk kenyamanan perjalanan Anda.</p>
      </div>
      <a href="{{ route('packages.index') }}" class="btn btn-outline">Lihat Semua Paket</a>
    </div>

    <div class="grid grid-4" style="gap: 16px">
      @foreach($packages as $p)
        <a href="{{ route('packages.show', $p->slug) }}" class="pkg-card">
          <div class="img" style="overflow: hidden; padding: 0; height: 140px;">
            @if($p->image)
              <img 
                src="{{ asset('storage/' . $p->image) }}" 
                alt="{{ $p->name }}" 
                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                loading="lazy"
              >
            @else
              <i class="bi bi-bus-front"></i>
            @endif
          </div>
          <div class="meta" style="padding: 12px;">
            <span class="badge badge-gold" style="align-self:flex-start; margin-bottom:6px; font-size:10.5px; padding:2px 7px;">Paket Resmi</span>
            <h3 style="font-size: 15px; line-height: 1.35; margin-bottom: 6px;">{{ $p->name }}</h3>
            <p class="route" style="font-size: 12px; margin-bottom: 4px;">
              <i class="bi bi-signpost-split" style="color:var(--gold-500)"></i>
              {{ $p->itinerary ? \Illuminate\Support\Str::limit(trim($p->itinerary), 50) : 'Rute terkurasi' }}
            </p>
            <p class="duration" style="font-size: 12px; margin-bottom: 8px;">
              <i class="bi bi-clock-history" style="color:var(--gold-500)"></i> {{ $p->duration }}
            </p>
            @if($p->price)
              <p class="price" style="font-size: 15px; margin-top: auto;">
                Rp {{ number_format($p->price, 0, ',', '.') }}
                <span style="font-size:11px; font-weight:normal; color:var(--ink-400)">/ orang</span>
              </p>
            @endif
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

@endsection