@extends('layouts.admin')
@section('title', 'Edit Destinasi')
@section('content')

<div style="margin-bottom: 24px">
  <div style="margin-bottom: 8px">
    <a href="{{ route('admin.destinations.index') }}" style="font-size: 13.5px; color: var(--ink-500)">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar Destinasi
    </a>
  </div>
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Edit Destinasi: {{ $destination->name }}</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Perbarui rincian informasi dan gambar destinasi ziarah.</p>
</div>

<div class="card-form">
  <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="form-group" style="margin-bottom: 20px">
      <label for="name">Nama Destinasi <span style="color:#b91c1c">*</span></label>
      <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $destination->name) }}" required>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="figure_name">Nama Tokoh / Figur</label>
      <input type="text" id="figure_name" name="figure_name" class="form-control" value="{{ old('figure_name', $destination->figure_name) }}">
    </div>

    <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
      <div class="form-group">
        <label for="city">Kota / Kabupaten</label>
        <input type="text" id="city" name="city" class="form-control" value="{{ old('city', $destination->city) }}">
      </div>
      <div class="form-group">
        <label for="province">Provinsi</label>
        <input type="text" id="province" name="province" class="form-control" value="{{ old('province', $destination->province) }}">
      </div>
    </div>

    <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
      <div class="form-group">
        <label for="island">Pulau / Wilayah</label>
        <input type="text" id="island" name="island" class="form-control" value="{{ old('island', $destination->island) }}">
      </div>
      <div class="form-group">
        <label for="category">Kategori Destinasi</label>
        <input type="text" id="category" name="category" class="form-control" value="{{ old('category', $destination->category) }}">
      </div>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="location">Alamat / Lokasi Lengkap</label>
      <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $destination->location) }}">
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="description">Deskripsi Ringkas</label>
      <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $destination->description) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="history">Sejarah & Informasi Tambahan</label>
      <textarea id="history" name="history" class="form-control" style="min-height: 150px">{{ old('history', $destination->history) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 24px">
      <label for="image">Gambar / Foto Destinasi</label>
      @if($destination->image_url)
        <div style="margin-bottom: 12px; display:flex; align-items:center; gap:16px">
          <img src="{{ $destination->image_url }}" alt="Preview" style="height: 90px; aspect-ratio: 4/3; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border-light)">
          <span style="font-size: 13px; color: var(--ink-500)">Gambar saat ini. Pilih berkas baru di bawah jika ingin mengganti.</span>
        </div>
      @endif
      <input type="file" id="image" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-group" style="margin-bottom: 28px">
      <label style="display:flex; align-items:center; gap:10px; cursor:pointer; font-weight:500">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $destination->is_published) ? 'checked' : '' }} style="width:18px; height:18px">
        <span>Publikasikan destinasi ini</span>
      </label>
    </div>

    <div style="display:flex; align-items:center; gap:12px">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Simpan Perubahan
      </button>
      <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

@endsection
