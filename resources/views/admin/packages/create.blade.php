@extends('layouts.admin')
@section('title', 'Tambah Paket')
@section('content')

<div style="margin-bottom: 24px">
  <div style="margin-bottom: 8px">
    <a href="{{ route('admin.packages.index') }}" style="font-size: 13.5px; color: var(--ink-500)">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
    </a>
  </div>
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Tambah Paket Ziarah Baru</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Isi informasi rute ziarah, jadwal durasi, fasilitas, dan biaya per jamaah.</p>
</div>

<div class="card-form">
  <form method="POST" action="{{ route('admin.packages.store') }}">
    @csrf

    <div class="form-group" style="margin-bottom: 20px">
      <label for="name">Nama Paket Ziarah <span style="color:#b91c1c">*</span></label>
      <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Paket Ziarah Wali Songo 3 Hari" required>
    </div>

    <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
      <div class="form-group">
        <label for="duration">Durasi Perjalanan</label>
        <input type="text" id="duration" name="duration" class="form-control" value="{{ old('duration') }}" placeholder="Contoh: 3 Hari 2 Malam">
      </div>
      <div class="form-group">
        <label for="price">Estimasi Biaya per Orang (Rp)</label>
        <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}" placeholder="Contoh: 1500000">
      </div>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="description">Deskripsi Ringkas</label>
      <textarea id="description" name="description" class="form-control" rows="3" placeholder="Jelaskan ringkasan perjalanan ziarah ini...">{{ old('description') }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="facilities">Fasilitas Termasuk</label>
      <textarea id="facilities" name="facilities" class="form-control" rows="3" placeholder="Transportasi AC, Hotel, Tiket Masuk, Pemandu...">{{ old('facilities') }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="exclusions">Tidak Termasuk</label>
      <textarea id="exclusions" name="exclusions" class="form-control" rows="3" placeholder="Pengeluaran pribadi, makan di luar jadwal...">{{ old('exclusions') }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 24px">
      <label for="destinations">Destinasi yang Dikunjungi</label>
      <select id="destinations" name="destinations[]" class="form-control" multiple style="min-height: 150px">
        @foreach($destinations as $d)
          <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->city }})</option>
        @endforeach
      </select>
      <small style="color:var(--ink-500); display:block; margin-top:6px">Tahan tombol Ctrl (Windows) / Cmd (Mac) untuk memilih beberapa destinasi.</small>
    </div>

    <div class="form-group" style="margin-bottom: 28px">
      <label style="display:flex; align-items:center; gap:10px; cursor:pointer; font-weight:500">
        <input type="checkbox" name="is_published" value="1" checked style="width:18px; height:18px">
        <span>Publikasikan paket perjalanan ini</span>
      </label>
    </div>

    <div style="display:flex; align-items:center; gap:12px">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Simpan Paket
      </button>
      <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

@endsection
