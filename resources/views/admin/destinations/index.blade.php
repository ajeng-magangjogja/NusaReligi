@extends('layouts.admin')
@section('title', 'Kelola Destinasi')
@section('content')

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom: 24px; flex-wrap:wrap; gap:16px">
  <div>
    <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Daftar Destinasi Ziarah</h2>
    <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Kelola informasi makam para Sunan, masjid bersejarah, dan situs ziarah.</p>
  </div>
  <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Tambah Destinasi
  </a>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th style="width: 22%">Nama Destinasi</th>
        <th style="width: 16%">Tokoh / Figur</th>
        <th style="width: 17%">Lokasi</th>
        <th style="width: 13%">Jam Operasional</th>
        <th style="width: 12%">Kategori</th>
        <th style="width: 10%">Status</th>
        <th style="width: 10%; text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($destinations as $d)
        <tr>
          <td>
            <strong>{{ $d->name }}</strong>
          </td>
          <td>{{ $d->figure_name ?: '-' }}</td>
          <td>{{ $d->city }}, {{ $d->province }}</td>
          <td title="{{ $d->opening_hours }}">
            {{ $d->opening_hours ? \Illuminate\Support\Str::words($d->opening_hours, 6, '...') : '-' }}
          </td>
          <td>
            <span class="badge badge-gold">{{ $d->category ?: 'Ziarah' }}</span>
          </td>
          <td>
            @if($d->is_published)
              <span class="badge badge-green">Tayang</span>
            @else
              <span class="badge" style="background:#fee2e2; color:#991b1b; border-color:#fca5a5">Draf</span>
            @endif
          </td>
          <td style="text-align:right">
            <div style="display:inline-flex; align-items:center; gap:6px">
              <a href="{{ route('admin.destinations.edit', $d) }}" class="btn btn-sm btn-outline">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <form method="POST" action="{{ route('admin.destinations.destroy', $d) }}" style="display:inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi {{ $d->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="empty">
            <i class="bi bi-inbox" style="font-size:36px; display:block; margin-bottom:8px"></i>
            Belum ada destinasi. Klik tombol di atas untuk menambah destinasi baru.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="pagination">{{ $destinations->links() }}</div>

@endsection