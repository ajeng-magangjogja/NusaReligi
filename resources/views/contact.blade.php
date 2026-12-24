@extends('layouts.app')
@section('title', 'Hubungi Admin')
@section('content')

<section class="about-hero">
  <div class="container">
    <h1>Hubungi Admin Nusa Religi</h1>
    <p>Kami siap membantu Anda merencanakan perjalanan ziarah dan menjawab pertanyaan seputar destinasi religi.</p>
  </div>
</section>

<section class="section">
  <div class="container-narrow">
    <div class="whatsapp-box" style="margin-bottom: 32px">
      <i class="bi bi-whatsapp" style="font-size: 48px; color: var(--gold-300); margin-bottom: 14px; display: inline-block"></i>
      <h3>Layanan Konsultasi Langsung via WhatsApp</h3>
      <p>Hubungi admin untuk konsultasi rute ziarah, panduan rombongan, atau konfirmasi ketersediaan paket wisata.</p>
      <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Nusa Religi, saya ingin konsultasi perjalanan ziarah.') }}" target="_blank" class="btn btn-wa btn-lg">
        <i class="bi bi-whatsapp"></i> Chat WhatsApp (+{{ $whatsapp }})
      </a>
    </div>

    <div class="card card-body" style="padding: 32px; border-top: 3px solid var(--gold-500)">
      <h3 style="font-size: 20px; color: var(--green-900); margin-bottom: 16px">Informasi Operasional</h3>
      <div style="display:flex; flex-direction:column; gap:16px; font-size:15px; color:var(--ink-700)">
        <div style="display:flex; align-items:flex-start; gap:12px">
          <i class="bi bi-clock-history" style="color:var(--gold-500); font-size:20px; margin-top:2px"></i>
          <div>
            <strong>Jam Operasional Admin:</strong><br>
            Senin &ndash; Sabtu, Pukul 08.00 &ndash; 17.00 WIB
          </div>
        </div>
        <div style="display:flex; align-items:flex-start; gap:12px">
          <i class="bi bi-envelope-at" style="color:var(--gold-500); font-size:20px; margin-top:2px"></i>
          <div>
            <strong>Surat Elektronik:</strong><br>
            info@nusareligi.id
          </div>
        </div>
        <div style="display:flex; align-items:flex-start; gap:12px">
          <i class="bi bi-shield-check" style="color:var(--gold-500); font-size:20px; margin-top:2px"></i>
          <div>
            <strong>Layanan Terpercaya:</strong><br>
            Informasi akurat dan transparan untuk seluruh jamaah peziarah.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
