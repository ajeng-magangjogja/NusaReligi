<x-app-layout>
    <div class="profile-page">
        <div class="profile-container">

            <div class="profile-heading">
                <span class="profile-eyebrow">PENGATURAN AKUN</span>
                <h1>Kelola Profil Anda</h1>
                <p>Perbarui informasi pribadi dan keamanan akun Nusa Religi Anda.</p>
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

                {{-- HAPUS AKUN --}}
                @include('profile.partials.delete-user-form')

            </div>
        </div>
    </div>

    <style>
        .profile-page {
            background: #f8f5ef;
            min-height: 75vh;
            padding: 50px 25px 65px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .profile-container {
            max-width: 1100px;
            width: 100%;
            margin: auto;
        }

        .profile-heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .profile-eyebrow {
            color: #a17b38;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .profile-heading h1 {
            color: #493525;
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin: 10px 0;
        }

        .profile-heading p {
            color: #887b6c;
            font-size: 13px;
        }

        .profile-sections {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            align-items: start;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #eee5d8;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 0;
            min-width: 0;
            box-shadow: 0 5px 20px rgba(70, 48, 25, .04);
        }

        .profile-card-danger {
            grid-column: 1 / -1;
            width: fit-content;
            max-width: 100%;
            border-color: #f0d6d4;
            cursor: pointer;
            transition: .2s;
        }

        .profile-card-danger:hover {
            background: #fffafa;
        }

        .profile-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 17px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee8df;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f6efe2;
            color: #a17b38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .profile-icon-danger {
            background: #fdf2f2;
            color: #c0392b;
        }

        .profile-card-heading h2 {
            color: #493525;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .profile-card-heading p {
            color: #938578;
            font-size: 11px;
            margin: 0;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .profile-field label {
            display: block;
            color: #594737;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .profile-field input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #e6ddd1;
            border-radius: 8px;
            padding: 11px 13px;
            color: #493525;
            font-size: 12px;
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
            font-size: 11px;
            margin-top: 6px;
        }

        .profile-button {
            border: none;
            border-radius: 8px;
            background: #87683c;
            color: white;
            padding: 11px 21px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            width: fit-content;
        }

        .profile-button:hover {
            background: #6f532e;
        }

        .profile-button-danger {
            border: none;
            border-radius: 8px;
            background: #c0392b;
            color: white;
            padding: 11px 21px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            width: fit-content;
        }

        .profile-button-danger:hover {
            background: #a93226;
        }

        .profile-button-secondary {
            border: 1px solid #e6ddd1;
            border-radius: 8px;
            background: #fff;
            color: #594737;
            padding: 11px 21px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .profile-button-secondary:hover {
            background: #f6efe2;
        }

        .profile-success {
            color: #47734c;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        .profile-verification {
            color: #8b6a36;
            font-size: 11px;
            margin-top: 10px;
        }

        .profile-verification button {
            color: #8b6a36;
            text-decoration: underline;
            cursor: pointer;
            border: none;
            background: none;
        }

        @media (max-width: 700px) {
            .profile-page {
                padding: 35px 15px 50px;
            }

            .profile-sections {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .profile-heading h1 {
                font-size: 26px;
            }

            .profile-card {
                padding: 19px;
            }
        }
    </style>
</x-app-layout>