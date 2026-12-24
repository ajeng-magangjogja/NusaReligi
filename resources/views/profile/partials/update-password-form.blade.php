<form method="post" action="{{ route('password.update') }}" class="profile-form">
    @csrf
    @method('put')

    <div class="profile-field">
        <label for="update_password_current_password">Password Saat Ini</label>

        <div style="position: relative; width: 100%;">
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                style="padding-right: 45px;"
            >

            <button
                type="button"
                onclick="toggleProfilePassword('update_password_current_password', this)"
                aria-label="Lihat password"
                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; padding: 4px; color: #8B6B56; cursor: pointer; z-index: 2;"
            >
                <i class="bi bi-eye" style="font-size: 18px;"></i>
            </button>
        </div>

        @if ($errors->updatePassword->get('current_password'))
            <p class="profile-error">
                {{ $errors->updatePassword->first('current_password') }}
            </p>
        @endif
    </div>

    <div class="profile-field">
        <label for="update_password_password">Password Baru</label>

        <div style="position: relative; width: 100%;">
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                style="padding-right: 45px;"
            >

            <button
                type="button"
                onclick="toggleProfilePassword('update_password_password', this)"
                aria-label="Lihat password"
                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; padding: 4px; color: #8B6B56; cursor: pointer; z-index: 2;"
            >
                <i class="bi bi-eye" style="font-size: 18px;"></i>
            </button>
        </div>

        @if ($errors->updatePassword->get('password'))
            <p class="profile-error">
                {{ $errors->updatePassword->first('password') }}
            </p>
        @endif
    </div>

    <div class="profile-field">
        <label for="update_password_password_confirmation">Konfirmasi Password Baru</label>

        <div style="position: relative; width: 100%;">
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                style="padding-right: 45px;"
            >

            <button
                type="button"
                onclick="toggleProfilePassword('update_password_password_confirmation', this)"
                aria-label="Lihat password"
                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: transparent; padding: 4px; color: #8B6B56; cursor: pointer; z-index: 2;"
            >
                <i class="bi bi-eye" style="font-size: 18px;"></i>
            </button>
        </div>

        @if ($errors->updatePassword->get('password_confirmation'))
            <p class="profile-error">
                {{ $errors->updatePassword->first('password_confirmation') }}
            </p>
        @endif
    </div>

    <div>
        <button type="submit" class="profile-button">
            Perbarui Password
        </button>

        @if (session('status') === 'password-updated')
            <span class="profile-success">Password berhasil diperbarui.</span>
        @endif
    </div>
</form>

<script>
    function toggleProfilePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
            button.setAttribute('aria-label', 'Lihat password');
        }
    }
</script>
