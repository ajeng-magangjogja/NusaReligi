@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')

<section class="about-hero">
  <div class="container">
    <h1>Tentang Nusa Religi</h1>
    <p>Platform informasi destinasi ziarah makam para Sunan dan wisata religi untuk merawat warisan spiritual Nusantara.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items: start; gap: 48px">
      <div>
        <span class="badge badge-gold" style="margin-bottom: 12px">Visi & Misi</span>
        <h2 class="section-title">Merawat Jejak Dakwah & Sejarah Bangsa</h2>
        <p style="color: var(--ink-700); line-height: 1.8; margin-bottom: 24px">
          Nusa Religi didirikan dengan niat luhur menghubungkan jamaah dengan tempat-tempat bersejarah syiar Islam di tanah air. Kami percaya bahwa ziarah bukan sekadar perjalanan fisik, melainkan ikhtiar spiritual untuk meneladani keteladanan para wali dan ulama terdahulu.
        </p>

        <h3 style="font-size: 20px; color: var(--green-900); margin-bottom: 12px">Misi Utama Kami</h3>
        <ul class="feature-list">
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Menyediakan basis data destinasi ziarah makam para Sunan yang sahih, terperinci, dan mudah diakses.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Memberikan layanan konsultasi rute ziarah yang ramah dan responsif melalui saluran WhatsApp langsung ke admin.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Menyusun paket perjalanan religi terkurasi yang memprioritaskan keselamatan, ketertiban, dan kenyamanan jamaah.</span>
          </li>
          <li>
            <i class="bi bi-check-circle-fill"></i>
            <span>Mendukung pelestarian cagar budaya dan situs makam bersejarah di berbagai penjuru Nusantara.</span>
          </li>
        </ul>
      </div>

      <div>
        <div class="card card-body" style="padding: 32px; border-left: 4px solid var(--gold-500); margin-bottom: 28px">
          <h3 style="font-size: 20px; color: var(--green-900); margin-bottom: 14px">Kontak & Layanan Informasi</h3>
          <p style="margin-bottom: 12px; display:flex; align-items:center; gap:10px">
            <i class="bi bi-whatsapp" style="color: var(--gold-500); font-size: 18px"></i>
            <span>WhatsApp Admin: <a href="https://wa.me/{{ $whatsapp }}" target="_blank"><strong>+{{ $whatsapp }}</strong></a></span>
          </p>
          <p style="margin-bottom: 12px; display:flex; align-items:center; gap:10px">
            <i class="bi bi-envelope" style="color: var(--gold-500); font-size: 18px"></i>
            <span>Email Resmi: <a href="mailto:info@nusareligi.id">info@nusareligi.id</a></span>
          </p>
          <p style="margin-bottom: 12px; display:flex; align-items:center; gap:10px">
            <i class="bi bi-geo-alt" style="color: var(--gold-500); font-size: 18px"></i>
            <span>Jejak Spiritual & Wisata Ziarah Nusantara, Indonesia</span>
          </p>
        </div>

        <div class="card" style="padding: 0; overflow: hidden; border-radius: var(--radius-lg); box-shadow: var(--shadow-md)">
          <img src="{{ asset('images/destinations/masjid-menara-kudus.svg') }}" alt="Masjid Menara Kudus" style="width: 100%; aspect-ratio: 4/3; object-fit: cover" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
