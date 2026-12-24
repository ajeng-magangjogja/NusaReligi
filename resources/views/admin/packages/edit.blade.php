@extends('layouts.admin')
@section('title', 'Edit Paket Ziarah')
@section('content')

<div style="margin-bottom: 24px">
  <div style="margin-bottom: 8px">
    <a href="{{ route('admin.packages.index') }}" style="font-size: 13.5px; color: var(--ink-500)">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
    </a>
  </div>
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Edit Paket: {{ $package->name }}</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Perbarui informasi fasilitas, durasi, dan daftar destinasi.</p>
</div>

<div class="card-form">
  <form method="POST" action="{{ route('admin.packages.update', $package) }}">
    @csrf
    @method('PUT')

    <div class="form-group" style="margin-bottom: 20px">
      <label for="name">Nama Paket Ziarah <span style="color:#b91c1c">*</span></label>
      <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
    </div>

    <div class="grid grid-2" style="gap: 16px; margin-bottom: 20px">
      <div class="form-group">
        <label for="duration">Durasi Perjalanan</label>
        <input type="text" id="duration" name="duration" class="form-control" value="{{ old('duration', $package->duration) }}">
      </div>
      <div class="form-group">
        <label for="price">Estimasi Biaya per Orang (Rp)</label>
        <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $package->price) }}">
      </div>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="description">Deskripsi Ringkas</label>
      <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $package->description) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="facilities">Fasilitas Termasuk</label>
      <textarea id="facilities" name="facilities" class="form-control" rows="3">{{ old('facilities', $package->facilities) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 20px">
      <label for="exclusions">Tidak Termasuk</label>
      <textarea id="exclusions" name="exclusions" class="form-control" rows="3">{{ old('exclusions', $package->exclusions) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom: 24px">
      <label for="destinations">Destinasi yang Dikunjungi</label>
      @php $selected = $package->destinations->pluck('id')->toArray(); @endphp
      <select id="destinations" name="destinations[]" class="form-control" multiple style="min-height: 150px">
        @foreach($destinations as $d)
          <option value="{{ $d->id }}" {{ in_array($d->id, old('destinations', $selected)) ? 'selected' : '' }}>
            {{ $d->name }} ({{ $d->city }})
          </option>
        @endforeach
      </select>
      <small style="color:var(--ink-500); display:block; margin-top:6px">Tahan tombol Ctrl (Windows) / Cmd (Mac) untuk memilih beberapa destinasi.</small>
    </div>

    <div class="form-group" style="margin-bottom: 28px">
      <label style="display:flex; align-items:center; gap:10px; cursor:pointer; font-weight:500">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $package->is_published) ? 'checked' : '' }} style="width:18px; height:18px">
        <span>Publikasikan paket perjalanan ini</span>
      </label>
    </div>

    <div style="display:flex; align-items:center; gap:12px">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Simpan Perubahan
      </button>
      <a href="{{ route('admin.packages.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

@endsection
