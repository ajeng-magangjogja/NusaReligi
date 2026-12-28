@extends('layouts.admin')
@section('title', 'Kelola Paket Ziarah')
@section('content')

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom: 24px; flex-wrap:wrap; gap:16px">
  <div>
    <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Daftar Paket Perjalanan Ziarah</h2>
    <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Kelola paket wisata ziarah, rute, durasi, dan estimasi biaya.</p>
  </div>
  <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Tambah Paket
  </a>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th style="width: 22%">Nama Paket</th>
        <th style="width: 22%">Rute / Itinerary</th>
        <th style="width: 12%">Durasi</th>
        <th style="width: 14%">Estimasi Biaya</th>
        <th style="width: 10%">Destinasi</th>
        <th style="width: 8%">Status</th>
        <th style="width: 12%; text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($packages as $p)
        <tr>
          <td>
            <strong>{{ $p->name }}</strong>
          </td>
          <td style="max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $p->itinerary }}">
            {{ $p->itinerary ?: '-' }}
          </td>
          <td>{{ $p->duration }}</td>
          <td>
            <strong>{{ $p->price ? 'Rp '.number_format($p->price, 0, ',', '.') : '-' }}</strong>
          </td>
          <td>
            <span class="badge badge-gold">{{ $p->destinations->count() }} Lokasi</span>
          </td>
          <td>
            @if($p->is_published)
              <span class="badge badge-green">Tayang</span>
            @else
              <span class="badge" style="background:#fee2e2; color:#991b1b; border-color:#fca5a5">Draf</span>
            @endif
          </td>
          <td style="text-align:right">
            <div style="display:inline-flex; align-items:center; gap:6px">
              <a href="{{ route('admin.packages.edit', $p) }}" class="btn btn-sm btn-outline">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <form method="POST" action="{{ route('admin.packages.destroy', $p) }}" style="display:inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket {{ $p->name }}?')">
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
            Belum ada paket wisata. Klik tombol di atas untuk menambah paket baru.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="pagination">{{ $packages->links() }}</div>

@endsection