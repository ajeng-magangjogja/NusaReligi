@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
    <div style="max-width: 1100px; width: 100%;">
        <div style="margin-bottom: 24px;">
            <h1 style="color: #493525; font-family: 'Playfair Display', serif; font-size: 28px; margin: 0 0 6px;">Kelola Profil Anda</h1>
            <p style="color: #887b6c; font-size: 13px; margin: 0;">Perbarui informasi pribadi dan keamanan akun Nusa Religi Anda.</p>
        </div>

        <div class="profile-sections">
            {{-- INFORMASI PRIBADI --}}
            <div class="profile-card">
                <div class="profile-card-heading">
                    <div class="profile-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div>
                        <h2>Informasi Pribadi</h2>
                        <p>Perbarui nama, alamat email, dan nomor HP akun Anda.</p>
                    </div>
                </div>

                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- KEAMANAN AKUN --}}
            <div class="profile-card">
                <div class="profile-card-heading">
                    <div class="profile-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h2>Keamanan Akun</h2>
                        <p>Gunakan password yang kuat untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>

    <style>
        .profile-sections { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
        .profile-card { background: #fff; border: 1px solid #eee5d8; border-radius: 12px; padding: 25px; min-width: 0; box-shadow: 0 5px 20px rgba(70, 48, 25, .04); }
        .profile-card-heading { display: flex; align-items: center; gap: 13px; padding-bottom: 17px; margin-bottom: 20px; border-bottom: 1px solid #eee8df; }
        .profile-icon { width: 40px; height: 40px; border-radius: 10px; background: #f6efe2; color: #a17b38; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
        .profile-card-heading h2 { color: #493525; font-size: 16px; font-weight: 700; margin: 0 0 4px; }
        .profile-card-heading p { color: #938578; font-size: 11px; margin: 0; }
        .profile-form { display: flex; flex-direction: column; gap: 17px; }
        .profile-field label { display: block; color: #594737; font-size: 12px; font-weight: 600; margin-bottom: 7px; }
        .profile-field input { width: 100%; box-sizing: border-box; border: 1px solid #e6ddd1; border-radius: 8px; padding: 11px 13px; color: #493525; font-size: 12px; background: #fffdfa; outline: none; transition: .2s; }
        .profile-field input:focus { border-color: #b18b4d; box-shadow: 0 0 0 3px rgba(177, 139, 77, .12); }
        .profile-error { color: #c0392b; font-size: 11px; margin-top: 6px; }
        .profile-button { border: none; border-radius: 8px; background: #0f3d2e; color: white; padding: 11px 21px; font-size: 12px; font-weight: 600; cursor: pointer; transition: .2s; width: fit-content; }
        .profile-button:hover { background: #09291e; }
        .profile-success { color: #47734c; font-size: 12px; font-weight: 600; margin-left: 8px; }
        @media (max-width: 768px) { .profile-sections { grid-template-columns: 1fr; } }
    </style>
@endsection