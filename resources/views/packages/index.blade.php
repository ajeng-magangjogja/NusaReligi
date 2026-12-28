@extends('layouts.app')
@section('title', 'Paket Ziarah')
@section('content')

<section class="section-sm" style="background-color: var(--cream-100); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <h1 class="section-title" style="margin-bottom: 8px">Paket Perjalanan Ziarah Religi</h1>
    <p class="section-sub" style="margin-bottom: 0">Pilihan paket wisata ziarah terkurasi dengan jadwal teratur, akomodasi nyaman, dan pemandu berpengalaman.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    @if($packages->count())
      <div class="grid grid-3">
        @foreach($packages as $p)
          <a href="{{ route('packages.show', $p->slug) }}" class="pkg-card">
            <div class="img" style="overflow: hidden; padding: 0;">
              @php
                // Sesuaikan slug paket dan nama file gambar di folder public/images/
                $pkgImage = match($p->slug) {
                  'paket-ziarah-wali-songo-3-hari' => 'paket-ziarah.jpeg',
                  'paket-ziarah-demak-kudus'       => 'hero-menara-kudus-opt.jpg',
                  default                          => 'paket-ziarah.jpeg',
                };
              @endphp

              <img 
                src="{{ $p->image ? asset('storage/' . $p->image) : asset('images/paket-ziarah.jpeg') }}" 
                alt="{{ $p->name }}"
                style="width: 100%; height: 100%; object-fit: cover; display: block;"
              >
            </div>
            <div class="meta">
              <span class="badge badge-gold" style="align-self:flex-start; margin-bottom:10px">Paket Resmi</span>
              <h3>{{ $p->name }}</h3>
              <p class="route"><i class="bi bi-signpost-split" style="color:var(--gold-500)"></i> {{ $p->route ?? 'Rute terkurasi' }}</p>
              <p class="duration"><i class="bi bi-clock-history" style="color:var(--gold-500)"></i> {{ $p->duration }}</p>
              <p style="font-size:14px; color:var(--ink-700); line-height:1.5; margin-bottom:14px">
                {{ \Illuminate\Support\Str::limit($p->description, 100) }}
              </p>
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
      <div class="pagination">{{ $packages->links() }}</div>
    @else
      <div class="empty">
        <div class="icon"><i class="bi bi-inbox"></i></div>
        <h3>Belum ada paket perjalanan yang aktif</h3>
        <p>Silakan hubungi admin kami untuk memesan paket ziarah rombongan khusus.</p>
      </div>
    @endif
  </div>
</section>

@endsection