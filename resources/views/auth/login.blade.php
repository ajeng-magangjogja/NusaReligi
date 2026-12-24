<x-guest-layout>
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <h2 style="color:var(--green);margin:0 0 16px;text-align:center">Masuk</h2>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" class="form-control" type="email" name="email"
                value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <div class="password-wrapper">
                <input id="password" class="form-control" type="password"
                    name="password" required autocomplete="current-password">

                <button type="button" class="password-toggle"
                    onclick="togglePassword('password', this)"
                    aria-label="Tampilkan password">
                    <svg class="eye-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <div style="color:#991b1b;font-size:13px;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label style="display:flex;align-items:center;gap:8px;font-weight:400">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:13px">Lupa password?</a>
            @endif

            <button type="submit" class="btn btn-primary" style="margin-left:auto">Masuk</button>
        </div>

        <p style="text-align:center;margin-top:16px;font-size:14px">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </p>
    </form>

    <style>
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 45px;
            box-sizing: border-box;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8b7965;
            cursor: pointer;
            padding: 5px;
            display: flex;
            align-items: center;
        }

        .password-toggle:hover {
            color: #a17b38;
        }

        .eye-icon {
            width: 20px;
            height: 20px;
        }
    </style>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            button.setAttribute(
                'aria-label',
                visible ? 'Sembunyikan password' : 'Tampilkan password'
            );

            button.innerHTML = visible
                ? `<svg class="eye-icon" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                    <path d="M9.9 5.2A10.7 10.7 0 0112 5c6.4 0 10 7 10 7a15 15 0 01-3.1 3.8"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 004-.8"/>
                </svg>`
                : `<svg class="eye-icon" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;
        }
    </script>
</x-guest-layout>
