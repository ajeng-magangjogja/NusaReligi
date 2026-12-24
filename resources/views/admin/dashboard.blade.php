@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div style="margin-bottom: 28px">
  <h2 style="font-family: var(--font-serif); font-size: 26px; color: var(--green-950); margin-bottom: 6px">Ringkasan Sistem</h2>
  <p style="color: var(--ink-500); font-size: 14.5px; margin-bottom: 0">Selamat datang kembali di panel administrasi portal Nusa Religi.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="icon"><i class="bi bi-geo-alt"></i></div>
    <div>
      <div class="num">{{ $destCount }}</div>
      <div class="label">Total Destinasi</div>
      <a href="{{ route('admin.destinations.index') }}" class="link">Kelola Destinasi &rarr;</a>
    </div>
  </div>

  <div class="stat-card">
    <div class="icon"><i class="bi bi-box-seam"></i></div>
    <div>
      <div class="num">{{ $packageCount }}</div>
      <div class="label">Total Paket Ziarah</div>
      <a href="{{ route('admin.packages.index') }}" class="link">Kelola Paket &rarr;</a>
    </div>
  </div>

  <div class="stat-card">
    <div class="icon"><i class="bi bi-people"></i></div>
    <div>
      <div class="num">{{ $customerCount }}</div>
      <div class="label">Total Customer Terdaftar</div>
      <a href="{{ route('admin.customers.index') }}" class="link">Lihat Customer &rarr;</a>
    </div>
  </div>
</div>

<!-- Recent Tables Grid -->
<div class="grid grid-2">
  <div class="card">
    <div class="card-body">
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px">
        <h3 style="font-size: 18px; color: var(--green-900); margin: 0">Destinasi Terbaru</h3>
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-sm btn-outline">Semua Destinasi</a>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Nama Destinasi</th>
              <th>Kota</th>
              <th>Status</th>
              <th style="text-align:right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentDestinations as $d)
              <tr>
                <td><strong>{{ $d->name }}</strong></td>
                <td>{{ $d->city }}</td>
                <td>
                  @if($d->is_published)
                    <span class="badge badge-green">Tayang</span>
                  @else
                    <span class="badge" style="background:#fee2e2; color:#991b1b; border-color:#fca5a5">Draf</span>
                  @endif
                </td>
                <td style="text-align:right">
                  <a href="{{ route('admin.destinations.edit', $d) }}" class="btn btn-sm btn-outline">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="empty" style="padding: 30px">Belum ada data destinasi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px">
        <h3 style="font-size: 18px; color: var(--green-900); margin: 0">Customer Baru</h3>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline">Semua Customer</a>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Bergabung</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentCustomers as $c)
              <tr>
                <td><strong>{{ $c->name }}</strong></td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->created_at->format('d/m/Y') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="empty" style="padding: 30px">Belum ada customer terdaftar.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
