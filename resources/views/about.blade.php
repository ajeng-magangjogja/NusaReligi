@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')

<section class="about-hero" style="padding: 36px 0 !important; min-height: 150px !important; display: flex; align-items: center; background-color: var(--green-900) !important; color: #fff !important; text-align: center;">
  <div class="container">
    <h1 style="font-size: 28px !important; line-height: 1.3 !important; margin-bottom: 6px !important; color: #fff !important;">Tentang Nusa Religi</h1>
    <p style="font-size: 13px !important; line-height: 1.5 !important; margin-bottom: 0 !important; color: rgba(255,255,255,0.85) !important;">Informasi destinasi ziarah makam para Sunan dan wisata religi untuk merawat warisan spiritual Nusantara.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="grid grid-2" style="align-items: start; gap: 28px">
      {{-- Kolom Kiri: Visi & Misi --}}
      <div>
        <span class="badge badge-gold" style="margin-bottom: 8px; font-size: 11px; padding: 3px 8px;">Visi & Misi</span>
        <h2 class="section-title" style="font-size: 22px; margin-bottom: 10px;">Merawat Jejak Dakwah & Sejarah Bangsa</h2>
        <p style="color: var(--ink-700); font-size: 13.5px; line-height: 1.65; margin-bottom: 16px">
          Nusa Religi didirikan dengan niat luhur menghubungkan jamaah dengan tempat-tempat bersejarah syiar Islam di tanah air. Kami percaya bahwa ziarah bukan sekadar perjalanan fisik, melainkan ikhtiar spiritual untuk meneladani keteladanan para wali dan ulama terdahulu.
        </p>

        <h3 style="font-size: 16px; color: var(--green-900); margin-bottom: 10px">Misi Utama Kami</h3>
        <ul class="feature-list" style="font-size: 13px; line-height: 1.5; gap: 8px;">
          <li>
            <i class="bi bi-check-circle-fill" style="font-size: 14px;"></i>
            <span>Menyediakan layanan destinasi ziarah makam para Sunan yang sahih, terperinci, dan mudah diakses.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill" style="font-size: 14px;"></i>
            <span>Memberikan layanan konsultasi rute ziarah yang ramah dan responsif melalui saluran WhatsApp langsung ke admin.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill" style="font-size: 14px;"></i>
            <span>Menyusun paket perjalanan religi terkurasi yang memprioritaskan keselamatan, ketertiban, dan kenyamanan jamaah.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill" style="font-size: 14px;"></i>
            <span>Mendukung pelestarian cagar budaya dan situs makam bersejarah di berbagai penjuru Nusantara.</span>
          </li>
        </ul>
      </div>

      {{-- Kolom Kanan: Kontak & Gambar --}}
      <div>
        <div class="card card-body" style="padding: 18px 20px; border-left: 4px solid var(--gold-500); margin-bottom: 16px">
          <h3 style="font-size: 16px; color: var(--green-900); margin-bottom: 10px">Kontak & Layanan Informasi</h3>
          <p style="font-size: 13px; margin-bottom: 8px; display:flex; align-items:center; gap:8px">
            <i class="bi bi-whatsapp" style="color: var(--gold-500); font-size: 15px"></i>
            <span>WhatsApp Admin: <a href="https://wa.me/{{ $whatsapp }}" target="_blank"><strong>+{{ $whatsapp }}</strong></a></span>
          </p>
          <p style="font-size: 13px; margin-bottom: 8px; display:flex; align-items:center; gap:8px">
            <i class="bi bi-envelope" style="color: var(--gold-500); font-size: 15px"></i>
            <span>Email Resmi: <a href="mailto:info@nusareligi.id">info@nusareligi.id</a></span>
          </p>
          <p style="font-size: 13px; margin-bottom: 0; display:flex; align-items:center; gap:8px">
            <i class="bi bi-geo-alt" style="color: var(--gold-500); font-size: 15px"></i>
            <a href="https://www.google.com/maps/search/?api=1&query=Yogyakarta,+Indonesia" target="_blank" rel="noopener noreferrer">
              Jejak Spiritual & Wisata Ziarah Nusantara, Yogyakarta, Indonesia
            </a>
          </p>
        </div>

        <div class="card" style="padding: 0; overflow: hidden; border-radius: var(--radius-lg); box-shadow: var(--shadow-md)">
          <img src="{{ asset('images/Hal-Beranda.jpeg') }}" alt="NusaReligi.id" style="width: 100%; max-height: 220px; object-fit: cover; display: block;" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

@endsection