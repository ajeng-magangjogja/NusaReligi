@extends('layouts.admin')
@section('title', 'Detail Customer')
@section('content')

<div style="margin-bottom: 24px">
  <div style="margin-bottom: 8px">
    <a href="{{ route('admin.customers.index') }}" style="font-size: 13.5px; color: var(--ink-500)">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar Customer
    </a>
  </div>
  <h2 style="font-family: var(--font-serif); font-size: 24px; color: var(--green-950); margin-bottom: 4px">Rincian Data Customer</h2>
  <p style="color: var(--ink-500); font-size: 14px; margin-bottom: 0">Informasi akun pengguna terdaftar.</p>
</div>

<div class="card card-form" style="max-width: 600px">
  <div style="display:flex; align-items:center; gap:16px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-light)">
    <div class="avatar" style="width: 52px; height: 52px; font-size: 22px">
      {{ strtoupper(substr($customer->name, 0, 1)) }}
    </div>
    <div>
      <h3 style="font-size: 20px; margin: 0 0 4px; color: var(--green-950)">{{ $customer->name }}</h3>
      <span class="badge badge-gold">{{ ucfirst($customer->role) }}</span>
    </div>
  </div>

  <div style="display:flex; flex-direction:column; gap: 14px; font-size: 15px; margin-bottom: 28px">
    <div>
      <span style="color: var(--ink-500); display:block; font-size: 13px">Alamat Email:</span>
      <strong>{{ $customer->email }}</strong>
    </div>
    <div>
      <span style="color: var(--ink-500); display:block; font-size: 13px">Nomor Telepon / WhatsApp:</span>
      <strong>{{ $customer->phone ?: 'Tidak diisi' }}</strong>
    </div>
    <div>
      <span style="color: var(--ink-500); display:block; font-size: 13px">Terdaftar Sejak:</span>
      <span>{{ $customer->created_at->format('d F Y, H:i') }} WIB</span>
    </div>
  </div>

  <div style="display:flex; align-items:center; gap:12px">
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    @if($customer->phone)
      <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" class="btn btn-wa">
        <i class="bi bi-whatsapp"></i> Hubungi WhatsApp
      </a>
    @endif
  </div>
</div>

@endsection
