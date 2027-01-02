@extends('layouts.admin')
@section('title', 'Tambah Destinasi')
@section('content')

<style>
  .form-center-wrap {
    max-width: 820px;
    margin: 0 auto;
  }
</style>

<div class="form-center-wrap">
  <div style="margin-bottom: 24px">
    <div style="margin-bottom: 8px">
    </div>
    <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Tambah Destinasi Ziarah Baru</h2>
    <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Lengkapi formulir di bawah ini untuk menambahkan situs makam atau masjid bersejarah.</p>
  </div>

  <div class="card-form">
    @if($errors->any())
      <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:20px">
        <ul style="margin:0; padding-left:18px">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data">
      @csrf
      
      <div class="form-group" style="margin-bottom: 20px">
        <label for="name">Nama Destinasi <span style="color:#b91c1c">*</span></label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Makam Sunan Kalijaga" required>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="figure_name">Nama Tokoh / Figur</label>
        <input type="text" id="figure_name" name="figure_name" class="form-control" value="{{ old('figure_name') }}" placeholder="Contoh: Raden Said / Sunan Kalijaga">
      </div>

      <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
        <div class="form-group">
          <label for="city">Kota / Kabupaten</label>
          <input type="text" id="city" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Demak">
        </div>
        <div class="form-group">
          <label for="province">Provinsi</label>
          <input type="text" id="province" name="province" class="form-control" value="{{ old('province') }}" placeholder="Contoh: Jawa Tengah">
        </div>
      </div>

      <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
        <div class="form-group">
          <label for="island">Pulau / Wilayah</label>
          <input type="text" id="island" name="island" class="form-control" value="{{ old('island', 'Jawa') }}" placeholder="Contoh: Jawa">
        </div>
        <div class="form-group">
          <label for="category">Kategori Destinasi</label>
          <input type="text" id="category" name="category" class="form-control" value="{{ old('category', 'Makam Wali') }}" placeholder="Makam Wali / Masjid Bersejarah">
        </div>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="location">Alamat / Lokasi Lengkap</label>
        <input type="text" id="location" name="location" class="form-control" value="{{ old('location') }}" placeholder="Contoh: Kadilangu, Demak, Jawa Tengah">
      </div>

      <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
        <div class="form-group">
          <label for="opening_hours">Jam Operasional / Waktu Ziarah</label>
          <textarea id="opening_hours" name="opening_hours" class="form-control" rows="3" placeholder="Contoh:&#10;Senin - Kamis: 08.00 - 17.00 WIB&#10;Jumat Pon/Kliwon/Pahing: hingga 17.00 WIB">{{ old('opening_hours') }}</textarea>
        </div>
        <div class="form-group">
          <label for="maps_url">Link Peta Lokasi (Google Maps)</label>
          <input type="url" id="maps_url" name="maps_url" class="form-control" value="{{ old('maps_url') }}" placeholder="https://maps.app.goo.gl/...">
        </div>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="description">Deskripsi Ringkas</label>
        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Tuliskan gambaran ringkas mengenai destinasi ini...">{{ old('description') }}</textarea>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="history">Sejarah & Informasi Tambahan</label>
        <textarea id="history" name="history" class="form-control" style="min-height: 150px" placeholder="Tuliskan sejarah jejak dakwah dan keistimewaan makam/masjid...">{{ old('history') }}</textarea>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="image">Foto / Gambar Utama Destinasi</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
        <small style="color:var(--ink-500); display:block; margin-top:6px">Format: JPG, PNG, WEBP (maksimal 2MB).</small>
      </div>

      <div class="form-group" style="margin-bottom: 24px">
        <label for="gallery">Galeri Foto Tambahan (Opsional)</label>
        <input type="file" id="gallery" name="gallery[]" class="form-control" accept="image/*" multiple>
        <small style="color:var(--ink-500); display:block; margin-top:6px">Bisa memilih lebih dari 1 foto sekaligus. Format: JPG, PNG, WEBP (maksimal 2MB/foto).</small>
      </div>

      <div class="form-group" style="margin-bottom: 28px">
        <label style="display:flex; align-items:center; gap:10px; cursor:pointer; font-weight:500">
          <input type="checkbox" name="is_published" value="1" checked style="width:18px; height:18px">
          <span>Publikasikan destinasi ini agar langsung tayang di website</span>
        </label>
      </div>

      <div style="display:flex; align-items:center; gap:12px">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check2"></i> Simpan Destinasi
        </button>
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

@endsection