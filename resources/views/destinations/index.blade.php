@extends('layouts.app')
@section('title', 'Destinasi Ziarah')
@section('content')

<section class="section-sm" style="background-color: var(--cream-100); border-bottom: 1px solid var(--border-light)">
  <div class="container">
    <div style="margin-bottom: 24px">
      <h1 class="section-title" style="margin-bottom: 8px">Destinasi Wisata Religi & Ziarah</h1>
      <p class="section-sub" style="margin-bottom: 0">Jelajahi makam para Wali Songo, ulama karismatik, dan masjid bersejarah di seluruh Nusantara.</p>
    </div>

    <form method="GET" action="{{ route('destinations.index') }}" class="filter-bar">
      <div class="form-group">
        <label for="q"><i class="bi bi-search" style="color:var(--gold-500)"></i> Cari Destinasi</label>
        <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, tokoh, kota...">
      </div>
      <div class="form-group">
        <label for="province"><i class="bi bi-geo-alt" style="color:var(--gold-500)"></i> Provinsi</label>
        <select id="province" name="province" class="form-control">
          <option value="">Semua Provinsi</option>
          @foreach($provinces as $p)
            <option value="{{ $p }}" {{ request('province') == $p ? 'selected' : '' }}>{{ $p }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="island"><i class="bi bi-map" style="color:var(--gold-500)"></i> Wilayah</label>
        <select id="island" name="island" class="form-control">
          <option value="">Semua Wilayah</option>
          @foreach($islands as $i)
            <option value="{{ $i }}" {{ request('island') == $i ? 'selected' : '' }}>{{ $i }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="category"><i class="bi bi-tag" style="color:var(--gold-500)"></i> Kategori</label>
        <select id="category" name="category" class="form-control">
          <option value="">Semua Kategori</option>
          @foreach($categories as $c)
            <option value="{{ $c }}" {{ request('category') == $c ? 'selected' : '' }}>{{ $c }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="sort"><i class="bi bi-arrow-down-up" style="color:var(--gold-500)"></i> Urutkan</label>
        <select id="sort" name="sort" class="form-control">
          <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
          <option value="province" {{ request('sort') == 'province' ? 'selected' : '' }}>Provinsi</option>
        </select>
      </div>
      <div class="form-group" style="display:flex; gap:8px">
        <button type="submit" class="btn btn-primary" style="height:44px; flex:1">
          <i class="bi bi-filter"></i> Terapkan
        </button>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline" style="height:44px" title="Reset filter">
          Reset
        </a>
      </div>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    @if($destinations->count())
      <div class="grid grid-3">
        @foreach($destinations as $d)
          <a href="{{ route('destinations.show', $d->slug) }}" class="dest-card">
            <div class="img-wrap">
              @if($d->image_url)
                <img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/destinations/default-destination.svg') }}'">
              @else
                <img src="{{ asset('images/destinations/default-destination.svg') }}" alt="{{ $d->name }}" loading="lazy">
              @endif
            </div>
            <div class="meta">
              <div class="badges">
                @if($d->category)
                  <span class="badge badge-gold">{{ $d->category }}</span>
                @endif
                @if($d->figure_name)
                  <span class="badge">{{ $d->figure_name }}</span>
                @endif
              </div>
              <h3>{{ $d->name }}</h3>
              <p class="loc">
                <i class="bi bi-geo-alt-fill"></i> {{ $d->city }}, {{ $d->province }}
              </p>
              @if($d->description)
                <p class="desc">{{ \Illuminate\Support\Str::limit($d->description, 95) }}</p>
              @endif
              <div class="card-footer-btn">
                <span>Lihat Detail Lengkap <i class="bi bi-arrow-right"></i></span>
              </div>
            </div>
          </a>
        @endforeach
      </div>
      <div class="pagination">{{ $destinations->links() }}</div>
    @else
      <div class="empty">
        <div class="icon"><i class="bi bi-search"></i></div>
        <h3>Tidak ada destinasi yang sesuai</h3>
        <p>Coba gunakan kata kunci lain atau ubah filter pencarian Anda.</p>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline" style="margin-top:12px">Lihat Semua Destinasi</a>
      </div>
    @endif
  </div>
</section>

@endsection
