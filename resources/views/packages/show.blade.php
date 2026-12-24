@extends('layouts.app')
@section('title', $package->name)
@section('content')

<section class="section" style="padding-top: 36px">
  <div class="container">
    <div style="margin-bottom: 20px">
      <a href="{{ route('packages.index') }}" class="btn btn-sm btn-outline">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
      </a>
    </div>

    <div class="grid grid-2" style="align-items: start; gap: 40px">
      <div>
        <div class="card" style="height: 340px; background: linear-gradient(135deg, var(--green-900), var(--green-700)); border-radius: var(--radius-lg); display: flex; flex-direction:column; align-items: center; justify-content: center; color: var(--gold-300); box-shadow: var(--shadow-md); border: 1px solid rgba(197, 160, 89, 0.3)">
          <i class="bi bi-bus-front" style="font-size: 72px; margin-bottom: 12px"></i>
          <span style="font-size: 15px; color: var(--gold-200); letter-spacing: 1px; text-transform: uppercase; font-weight: 600">Wisata Ziarah Nusantara</span>
        </div>
      </div>

      <div>
        <span class="badge badge-gold" style="margin-bottom: 12px">Paket Perjalanan Ziarah</span>
        <h1 style="font-family: var(--font-serif); font-size: 32px; color: var(--green-900); margin-bottom: 8px; line-height: 1.25">
          {{ $package->name }}
        </h1>
        <p style="color: var(--ink-500); font-size: 15px; display: flex; align-items: center; gap: 8px; margin-bottom: 16px">
          <i class="bi bi-clock-history" style="color: var(--gold-500)"></i>
          <span>Durasi: {{ $package->duration }}</span>
        </p>

        @if($package->price)
          <div style="background-color: var(--cream-100); border: 1px solid var(--border-light); padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 24px; display: inline-block">
            <span style="font-size: 13px; color: var(--ink-500); display: block">Estimasi Biaya Mulai:</span>
            <span style="font-size: 26px; font-weight: 800; color: var(--green-900); font-family: var(--font-sans)">
              Rp {{ number_format($package->price, 0, ',', '.') }}
            </span>
            <span style="font-size: 13px; color: var(--ink-400)">/ orang</span>
          </div>
        @endif

        <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
          <h3 style="font-size: 20px; margin-bottom: 10px">Gambaran Perjalanan</h3>
          <p style="color: var(--ink-700); line-height: 1.75; font-size: 16px">
            {{ $package->description }}
          </p>
        </div>

        @if($package->facilities)
          <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
            <h3 style="font-size: 20px; margin-bottom: 10px"><i class="bi bi-check-circle" style="color:var(--green-600)"></i> Fasilitas Termasuk</h3>
            <p style="color: var(--ink-700); line-height: 1.75; font-size: 15px; white-space: pre-line">{{ $package->facilities }}</p>
          </div>
        @endif

        @if($package->exclusions)
          <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
            <h3 style="font-size: 20px; margin-bottom: 10px"><i class="bi bi-x-circle" style="color:#b91c1c"></i> Tidak Termasuk</h3>
            <p style="color: var(--ink-500); line-height: 1.75; font-size: 15px; white-space: pre-line">{{ $package->exclusions }}</p>
          </div>
        @endif

        @if($package->destinations->count())
          <div style="border-top: 1px solid var(--border-light); padding-top: 20px; margin-bottom: 24px">
            <h3 style="font-size: 20px; margin-bottom: 12px"><i class="bi bi-geo-alt" style="color:var(--gold-500)"></i> Destinasi yang Dikunjungi</h3>
            <div style="display:flex; flex-wrap:wrap; gap:8px">
              @foreach($package->destinations as $d)
                <a href="{{ route('destinations.show', $d->slug) }}" class="badge" style="padding: 6px 14px; font-size: 13.5px">
                  <i class="bi bi-pin-map-fill" style="color:var(--gold-500); margin-right:4px"></i> {{ $d->name }} ({{ $d->city }})
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <div class="whatsapp-box" style="padding: 28px; text-align: left">
          <h3 style="font-size: 20px; margin-bottom: 8px">Booking & Konsultasi Rombongan</h3>
          <p style="font-size: 14.5px; margin-bottom: 18px; color: rgba(255,255,255,0.9)">
            Hubungi admin untuk ketersediaan jadwal ziarah, penyesuaian rute, atau penawaran rombongan jamaah.
          </p>
          <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Nusa Religi, saya tertarik dengan: '.$package->name) }}" target="_blank" class="btn btn-wa">
            <i class="bi bi-whatsapp"></i> Pesan via WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
