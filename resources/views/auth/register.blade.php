<x-guest-layout>
    <style>
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #765746;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }
    </style>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <h2 style="color:var(--green);margin:0 0 16px;text-align:center">Daftar Akun</h2>

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')<div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="phone">No. WhatsApp (opsional)</label>
            <input id="phone" class="form-control" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel">
            @error('phone')<div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
                <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password">
                <button type="button" class="password-toggle" aria-label="Lihat password" onclick="togglePassword('password', this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password')<div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="password-wrapper">
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
                <button type="button" class="password-toggle" aria-label="Lihat password" onclick="togglePassword('password_confirmation', this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password_confirmation')<div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>@enderror
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:24px;">
            <a href="{{ route('login') }}" style="font-size:13px">Sudah punya akun?</a>
            <button type="submit" class="btn btn-primary" style="margin-left:auto">Daftar</button>
        </div>
    </form>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.setAttribute('aria-label', 'Sembunyikan password');
                button.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a15.8 15.8 0 01-4 4.7"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.8 10.8 0 004-.8"/>
                    </svg>
                `;
            } else {
                input.type = 'password';
                button.setAttribute('aria-label', 'Lihat password');
                button.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;
            }
        }
    </script>
</x-guest-layout>