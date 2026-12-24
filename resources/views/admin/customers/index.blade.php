@extends('layouts.admin')
@section('title', 'Data Customer')
@section('content')

<div style="margin-bottom: 24px">
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Data Customer Terdaftar</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Daftar pengguna dan jamaah yang telah mendaftarkan akun di Nusa Religi.</p>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th style="width: 25%">Nama Customer</th>
        <th style="width: 25%">Email</th>
        <th style="width: 20%">No. Telepon / WhatsApp</th>
        <th style="width: 15%">Tanggal Bergabung</th>
        <th style="width: 15%; text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($customers as $c)
        <tr>
          <td>
            <strong>{{ $c->name }}</strong>
          </td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->phone ?: '-' }}</td>
          <td>{{ $c->created_at->format('d/m/Y') }}</td>
          <td style="text-align:right">
            <div style="display:inline-flex; align-items:center; gap:6px">
              <a href="{{ route('admin.customers.show', $c) }}" class="btn btn-sm btn-outline">
                <i class="bi bi-eye"></i> Detail
              </a>
              <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" style="display:inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data customer {{ $c->name }}?')">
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
          <td colspan="5" class="empty">
            <i class="bi bi-people" style="font-size:36px; display:block; margin-bottom:8px"></i>
            Belum ada customer yang terdaftar.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="pagination">{{ $customers->links() }}</div>

@endsection
