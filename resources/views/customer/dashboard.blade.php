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
    <div class="section-head">
      <div>
        <h2 class="section-title">Rekomendasi Destinasi Ziarah</h2>
        <p class="section-sub">Destinasi makam para Sunan yang dapat Anda kunjungi.</p>
      </div>
      <a href="{{ route('destinations.index') }}" class="btn btn-outline">Lihat Semua Destinasi</a>
    </div>

    <div class="grid grid-3" style="margin-bottom: 56px">
      @foreach($destinations as $d)
        <a href="{{ route('destinations.show', $d->slug) }}" class="dest-card">
          <div class="img-wrap">
            @if($d->image_url)
              <img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
            @else
              <img src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $d->name }}" loading="lazy">
            @endif
          </div>
          <div class="meta">
            <div class="badges">
              @if($d->category)<span class="badge badge-gold">{{ $d->category }}</span>@endif
            </div>
            <h3>{{ $d->name }}</h3>
            <p class="loc"><i class="bi bi-geo-alt-fill"></i> {{ $d->city }}, {{ $d->province }}</p>
            <div class="card-footer-btn">
              <span>Lihat Detail Lengkap <i class="bi bi-arrow-right"></i></span>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    <div class="section-head">
      <div>
        <h2 class="section-title">Pilihan Paket Perjalanan</h2>
        <p class="section-sub">Paket wisata ziarah terorganisir untuk kenyamanan perjalanan Anda.</p>
      </div>
      <a href="{{ route('packages.index') }}" class="btn btn-outline">Lihat Semua Paket</a>
    </div>

    <div class="grid grid-3">
      @foreach($packages as $p)
        <a href="{{ route('packages.show', $p->slug) }}" class="pkg-card">
          <div class="img" style="overflow: hidden; padding: 0;">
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
          <div class="meta">
            <span class="badge badge-gold" style="align-self:flex-start; margin-bottom:10px">Paket Resmi</span>
            <h3>{{ $p->name }}</h3>
            <p class="route"><i class="bi bi-signpost-split" style="color:var(--gold-500)"></i> {{ $p->route ?? 'Rute terkurasi' }}</p>
            <p class="duration"><i class="bi bi-clock-history" style="color:var(--gold-500)"></i> {{ $p->duration }}</p>
            @if($p->price)
              <p class="price">
                Rp {{ number_format($p->price, 0, ',', '.') }}
                <span style="font-size:12px; font-weight:normal; color:var(--ink-400)">/ orang</span>
              </p>
            @endif
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

@endsection