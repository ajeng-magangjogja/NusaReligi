<x-guest-layout>
    <h2 style="color:var(--green);margin:0 0 12px;text-align:center">Lupa Password</h2>

    <p style="font-size:13.5px; color:var(--ink-700, #4b5563); line-height:1.6; text-align:center; margin:0 0 20px;">
        Lupa password? Tidak masalah. Masukkan alamat email Anda, dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.
    </p>

    <!-- Pesan Status (jika email berhasil dikirim) -->
    @if (session('status'))
        <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:10px 12px; border-radius:8px; font-size:13px; margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Alamat Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
            @error('email')
                <div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:24px;">
            <a href="{{ route('login') }}" style="font-size:13px">Kembali ke Login</a>
            <button type="submit" class="btn btn-primary" style="margin-left:auto">Lanjut Reset Password</button>
        </div>
    </form>
</x-guest-layout>