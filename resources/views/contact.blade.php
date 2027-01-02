@extends('layouts.app')
@section('title', 'Hubungi Admin')
@section('content')

<section class="about-hero" style="padding: 36px 0 !important; min-height: 150px !important; display: flex; align-items: center; background-color: var(--green-900) !important; color: #fff !important; text-align: center;">
  <div class="container">
    <h1 style="font-size: 28px !important; line-height: 1.3 !important; margin-bottom: 6px !important; color: #fff !important;">Hubungi Admin Nusa Religi</h1>
    <p style="font-size: 13px !important; line-height: 1.5 !important; margin-bottom: 0 !important; color: rgba(255,255,255,0.85) !important;">Kami siap membantu Anda merencanakan perjalanan ziarah dan menjawab pertanyaan seputar destinasi religi.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="grid grid-2" style="gap: 16px; align-items: stretch;">
      
      {{-- Kolom Kiri: Konsultasi WhatsApp --}}
      <div class="whatsapp-box" style="margin-bottom: 0; padding: 20px 24px; display: flex; flex-direction: column; justify-content: center;">
        <i class="bi bi-whatsapp" style="font-size: 32px; color: var(--gold-300); margin-bottom: 8px; display: inline-block"></i>
        <h3 style="font-size: 17px; margin-bottom: 6px;">Layanan Konsultasi Langsung via WhatsApp</h3>
        <p style="font-size: 13px; line-height: 1.5; margin-bottom: 14px;">Hubungi admin untuk konsultasi rute ziarah, panduan rombongan, atau konfirmasi ketersediaan paket wisata.</p>
        <div>
          <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Nusa Religi, saya ingin konsultasi perjalanan ziarah.') }}" target="_blank" class="btn btn-wa btn-sm" style="font-size: 13px; padding: 8px 14px;">
            <i class="bi bi-whatsapp"></i> Chat WhatsApp (+{{ $whatsapp }})
          </a>
        </div>
      </div>

      {{-- Kolom Kanan: Informasi Operasional --}}
      <div class="card card-body" style="padding: 20px 24px; border-top: 3px solid var(--gold-500); display: flex; flex-direction: column; justify-content: center;">
        <h3 style="font-size: 17px; color: var(--green-900); margin-bottom: 12px;">Informasi Operasional</h3>
        <div style="display:flex; flex-direction:column; gap:10px; font-size:13px; color:var(--ink-700); line-height:1.45;">
          <div style="display:flex; align-items:flex-start; gap:10px">
            <i class="bi bi-clock-history" style="color:var(--gold-500); font-size:16px; margin-top:2px"></i>
            <div>
              <strong>Jam Operasional Admin:</strong><br>
              Senin &ndash; Sabtu, Pukul 08.00 &ndash; 17.00 WIB
            </div>
          </div>
          <div style="display:flex; align-items:flex-start; gap:10px">
            <i class="bi bi-envelope-at" style="color:var(--gold-500); font-size:16px; margin-top:2px"></i>
            <div>
              <strong>Surat Elektronik:</strong><br>
              <a href="mailto:info@nusareligi.id">info@nusareligi.id</a>
            </div>
          </div>
          <div style="display:flex; align-items:flex-start; gap:10px">
            <i class="bi bi-shield-check" style="color:var(--gold-500); font-size:16px; margin-top:2px"></i>
            <div>
              <strong>Layanan Terpercaya:</strong><br>
              NusaReligi.id adalah platform resmi untuk informasi ziarah makam Sunan dan wisata religi di Nusantara. Semua layanan kami dikelola oleh tim profesional yang berpengalaman dalam perjalanan spiritual.
              Informasi akurat dan transparan untuk seluruh jamaah peziarah.
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection