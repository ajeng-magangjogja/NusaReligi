@extends('layouts.admin')
@section('title', 'Edit Paket Ziarah')
@section('content')

<style>
  .form-center-wrap {
    max-width: 820px;
    margin: 0 auto;
  }

  .dest-grid input[type="checkbox"] {
    width: 16px !important;
    height: 16px !important;
    min-width: 16px !important;
    min-height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    padding: 0 !important;
    margin: 2px 0 0 0 !important;
    flex: 0 0 16px !important;
    display: inline-block !important;
    box-sizing: border-box !important;
    cursor: pointer;
  }
</style>

<div class="form-center-wrap">
  <div style="margin-bottom: 24px">
    <div style="margin-bottom: 8px">
    </div>
    <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Edit Paket: {{ $package->name }}</h2>
    <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Perbarui informasi fasilitas, durasi, dan daftar destinasi.</p>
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

    <form method="POST" action="{{ route('admin.packages.update', $package) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group" style="margin-bottom: 20px">
        <label for="name">Nama Paket Ziarah <span style="color:#b91c1c">*</span></label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
      </div>

      <div class="form-group" style="margin-bottom: 20px">
        <label for="image">Foto Sampul Paket</label>
        @if($package->image)
          <div style="margin-bottom: 10px">
            <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}" style="max-width: 240px; height: 140px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-light); display: block">
            <small style="color: var(--ink-500)">Foto saat ini. Upload file baru di bawah jika ingin menggantinya.</small>
          </div>
        @endif
        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp">
        <small style="color:var(--ink-500); display:block; margin-top:6px">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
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
        <label for="itinerary">Rute / Itinerary Perjalanan</label>
        <textarea id="itinerary" name="itinerary" class="form-control" rows="4" placeholder="Hari 1: Berangkat - Makam Sunan Kalijaga - Masjid Agung Demak&#10;Hari 2: Makam Sunan Kudus - Makam Sunan Muria">{{ old('itinerary', $package->itinerary) }}</textarea>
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
        <label style="display:block; margin-bottom:8px">Destinasi yang Dikunjungi</label>
        @php $selected = old('destinations', $package->destinations->pluck('id')->toArray()); @endphp
        <div class="dest-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:10px; max-height:240px; overflow-y:auto; padding:12px; border:1px solid var(--border-light); border-radius:8px; background:#fff">
          @forelse($destinations as $d)
            <label style="display:flex; align-items:flex-start; gap:8px; font-weight:400; cursor:pointer; margin:0; font-size:14px; line-height:1.4">
              <input type="checkbox" name="destinations[]" value="{{ $d->id }}" {{ in_array($d->id, $selected) ? 'checked' : '' }}>
              <span>{{ $d->name }} <small style="color:var(--ink-500)">({{ $d->city }})</small></span>
            </label>
          @empty
            <span style="color:var(--ink-500); font-size:13.5px">Belum ada destinasi tersedia.</span>
          @endforelse
        </div>
        <small style="color:var(--ink-500); display:block; margin-top:6px">Centang satu atau lebih destinasi yang termasuk dalam paket ini.</small>
      </div>

      <div class="form-group" style="margin-bottom: 28px">
        <label style="display:flex; align-items:center; gap:10px; cursor:pointer; font-weight:500">
          <input type="checkbox" name="is_published" value="1" {{ old('is_published', $package->is_published) ? 'checked' : '' }} style="width:18px !important; height:18px !important; flex:0 0 18px !important;">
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
</div>

@endsection