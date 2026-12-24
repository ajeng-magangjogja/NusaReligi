<x-app-layout>
    <div class="profile-page">
        <div class="profile-container">

            <div class="profile-heading">
                <span class="profile-eyebrow">PENGATURAN AKUN</span>
                <h1>Kelola Profil Anda</h1>
                <p>Perbarui informasi pribadi dan keamanan akun Nusa Religi Anda.</p>
            </div>

            <div class="profile-card">
                <div class="profile-card-heading">
                    <div class="profile-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div>
                        <h2>Informasi Pribadi</h2>
                        <p>Perbarui nama dan alamat email akun Anda.</p>
                    </div>
                </div>

                @include('profile.partials.update-profile-information-form')
            </div>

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
        .profile-page {
            background: #f8f5ef;
            min-height: 75vh;
            padding: 65px 20px 80px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .profile-container {
            max-width: 850px;
            margin: auto;
        }

        .profile-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .profile-eyebrow {
            color: #a17b38;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .profile-heading h1 {
            color: #493525;
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin: 12px 0;
        }

        .profile-heading p {
            color: #887b6c;
            font-size: 14px;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #eee5d8;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px rgba(70, 48, 25, .04);
        }

        .profile-card-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 22px;
            margin-bottom: 24px;
            border-bottom: 1px solid #eee8df;
        }

        .profile-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #f6efe2;
            color: #a17b38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .profile-card-heading h2 {
            color: #493525;
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .profile-card-heading p {
            color: #938578;
            font-size: 12px;
            margin: 0;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .profile-field label {
            display: block;
            color: #594737;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .profile-field input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #e6ddd1;
            border-radius: 8px;
            padding: 12px 14px;
            color: #493525;
            font-size: 13px;
            background: #fffdfa;
            outline: none;
            transition: .2s;
        }

        .profile-field input:focus {
            border-color: #b18b4d;
            box-shadow: 0 0 0 3px rgba(177, 139, 77, .12);
        }

        .profile-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        .profile-button {
            border: none;
            border-radius: 8px;
            background: #87683c;
            color: white;
            padding: 12px 23px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            width: fit-content;
        }

        .profile-button:hover {
            background: #6f532e;
        }

        .profile-success {
            color: #47734c;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-verification {
            color: #8b6a36;
            font-size: 12px;
            margin-top: 10px;
        }

        .profile-verification button {
            color: #8b6a36;
            text-decoration: underline;
            cursor: pointer;
            border: none;
            background: none;
        }

        @media (max-width: 600px) {
            .profile-page {
                padding: 40px 15px 55px;
            }

            .profile-heading h1 {
                font-size: 27px;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>
</x-app-layout>