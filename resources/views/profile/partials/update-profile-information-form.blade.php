<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="profile-form">
    @csrf
    @method('patch')

    {{-- NAMA LENGKAP --}}
    <div class="profile-field">
        <label for="name">Nama Lengkap</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $user->name) }}"
            required
            autofocus
            autocomplete="name"
        >
        @error('name')
            <p class="profile-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- ALAMAT EMAIL --}}
    <div class="profile-field">
        <label for="email">Alamat Email</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $user->email) }}"
            required
            autocomplete="username"
        >
        @error('email')
            <p class="profile-error">{{ $message }}</p>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="profile-verification">
                Email Anda belum diverifikasi.

                <button form="send-verification">
                    Kirim ulang tautan verifikasi
                </button>

                @if (session('status') === 'verification-link-sent')
                    <p class="profile-success">
                        Tautan verifikasi baru telah dikirim.
                    </p>
                @endif
            </div>
        @endif
    </div>

    {{-- NOMOR HP --}}
    <div class="profile-field">
        <label for="phone">Nomor HP</label>
        <input
            id="phone"
            name="phone"
            type="tel"
            value="{{ old('phone', $user->phone) }}"
            placeholder="Contoh: 081234567890"
            autocomplete="tel"
            inputmode="tel"
        >
        @error('phone')
            <p class="profile-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- TOMBOL SIMPAN --}}
    <div>
        <button type="submit" class="profile-button">
            Simpan Perubahan
        </button>

        @if (session('status') === 'profile-updated')
            <span class="profile-success">
                Perubahan berhasil disimpan.
            </span>
        @endif
    </div>
</form>
