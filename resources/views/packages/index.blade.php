@extends('layouts.app')
@section('title', 'Paket Ziarah')
@section('content')

<section class="about-hero" style="padding: 36px 0 !important; min-height: 150px !important; display: flex; align-items: center; background-color: var(--green-900) !important; color: #fff !important; text-align: center;">
  <div class="container">
    <h1 style="font-size: 28px !important; line-height: 1.3 !important; margin-bottom: 6px !important; color: #fff !important;">Paket Perjalanan Ziarah Religi</h1>
    <p style="font-size: 13px !important; line-height: 1.5 !important; margin-bottom: 0 !important; color: rgba(255,255,255,0.85) !important;">Pilihan paket wisata ziarah terkurasi dengan jadwal teratur, akomodasi nyaman, dan pemandu berpengalaman.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    @if($packages->count())
      {{-- Grid Kartu Paket --}}
      <div class="grid grid-4" style="gap: 16px;">
        @foreach($packages as $p)
          <a href="{{ route('packages.show', $p->slug) }}" class="pkg-card">
            <div class="img" style="overflow: hidden; padding: 0; height: 145px;">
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
              <p class="route" style="font-size: 12px; margin-bottom: 4px;">
                <i class="bi bi-signpost-split" style="color:var(--gold-500)"></i>
                {{ $p->itinerary ? \Illuminate\Support\Str::limit(trim($p->itinerary), 55) : 'Rute terkurasi' }}
              </p>
              <p class="duration" style="font-size: 12px; margin-bottom: 6px;"><i class="bi bi-clock-history" style="color:var(--gold-500)"></i> {{ $p->duration }}</p>
              <p style="font-size:12px; color:var(--ink-700); line-height:1.4; margin-bottom:10px">
                {{ \Illuminate\Support\Str::limit($p->description, 75) }}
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

      {{-- Pagination Kapsul di Tengah Bawah --}}
      @if($packages->hasPages())
        @php
          $current = $packages->currentPage();
          $last = $packages->lastPage();

          if ($current == 1) {
              $start = 1;
              $end = min(2, $last);
          } elseif ($current == $last) {
              $start = max(1, $last - 1);
              $end = $last;
          } elseif ($current % 2 == 0) {
              $start = $current;
              $end = min($current + 1, $last);
          } else {
              $start = max(1, $current - 1);
              $end = $current;
          }
        @endphp

        <div style="display:flex; align-items:center; justify-content:center; gap:8px; margin-top:28px;">
          {{-- Tombol Sebelumnya («) --}}
          @if($packages->onFirstPage())
            <span style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; border:1px solid #133827; color:#133827; font-size:15px; opacity:0.35; cursor:not-allowed;">&laquo;</span>
          @else
            <a href="{{ $packages->previousPageUrl() }}" style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; border:1px solid #133827; color:#133827; font-size:15px; text-decoration:none;">&laquo;</a>
          @endif

          {{-- Nomor Halaman (Maksimal 2 angka) --}}
          @for($page = $start; $page <= $end; $page++)
            @if($page == $current)
              <span style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; background:#0d3320; border:1px solid #0d3320; color:#ffffff; font-size:14px; font-weight:500;">{{ $page }}</span>
            @else
              <a href="{{ $packages->url($page) }}" style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; border:1px solid #133827; color:#133827; font-size:14px; text-decoration:none;">{{ $page }}</a>
            @endif
          @endfor

          {{-- Tombol Berikutnya (») --}}
          @if($packages->hasMorePages())
            <a href="{{ $packages->nextPageUrl() }}" style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; border:1px solid #133827; color:#133827; font-size:15px; text-decoration:none;">&raquo;</a>
          @else
            <span style="display:inline-flex; align-items:center; justify-content:center; min-width:44px; height:36px; padding:0 14px; border-radius:999px; border:1px solid #133827; color:#133827; font-size:15px; opacity:0.35; cursor:not-allowed;">&raquo;</span>
          @endif
        </div>
      @endif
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