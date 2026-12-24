@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('content')

<div style="margin-bottom: 24px">
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Pengaturan Identitas Website</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Ubah konfigurasi nomor WhatsApp admin, nama situs, dan tagline utama.</p>
</div>

<div class="card-form">
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <div class="form-group" style="margin-bottom: 22px">
      <label for="whatsapp_number">Nomor WhatsApp Admin (Format internasional tanpa simbol +) <span style="color:#b91c1c">*</span></label>
      <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $whatsapp) }}" placeholder="6289681198159" required>
      <small style="color:var(--ink-500); display:block; margin-top:6px">
        <i class="bi bi-info-circle"></i> Awali dengan kode negara Indonesia 62 (contoh: <code>6289681198159</code>). Nomor ini digunakan untuk seluruh tombol konsultasi WhatsApp di situs.
      </small>
    </div>

    <div class="form-group" style="margin-bottom: 22px">
      <label for="site_name">Nama Website / Portal <span style="color:#b91c1c">*</span></label>
      <input type="text" id="site_name" name="site_name" class="form-control" value="{{ old('site_name', $siteName) }}" placeholder="Nusa Religi" required>
    </div>

    <div class="form-group" style="margin-bottom: 28px">
      <label for="tagline">Tagline Utama</label>
      <input type="text" id="tagline" name="tagline" class="form-control" value="{{ old('tagline', $tagline) }}" placeholder="Wisata Religi Nusantara">
    </div>

    <div style="display:flex; align-items:center; gap:12px">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Simpan Pengaturan
      </button>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Kembali</a>
    </div>
  </form>
</div>

@endsection
