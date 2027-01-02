<div class="profile-card profile-card-danger" onclick="openDeleteModal()">
    <div class="profile-card-heading" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
        <div class="profile-icon profile-icon-danger">
            <i class="bi bi-trash3"></i>
        </div>
        <div>
            <h2>Hapus Akun</h2>
            <p>Hapus akun Anda beserta seluruh datanya secara permanen.</p>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Akun --}}
<div id="deleteAccountModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #fff; border-radius: 12px; width: 100%; max-width: 440px; padding: 24px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); font-family: 'Plus Jakarta Sans', sans-serif;">
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <h2 style="color: #493525; font-size: 17px; font-weight: 700; margin: 0 0 8px;">
                Yakin ingin menghapus akun Anda?
            </h2>

            <p style="color: #887b6c; font-size: 12.5px; line-height: 1.6; margin: 0;">
                Tindakan ini tidak dapat dibatalkan. Seluruh data akun Anda akan dihapus secara permanen.
            </p>

            <div style="margin-top: 22px; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="profile-button-secondary" onclick="closeDeleteModal()">
                    Batal
                </button>

                <button type="submit" class="profile-button-danger">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeleteModal() {
        const modal = document.getElementById('deleteAccountModal');
        modal.style.display = 'flex';
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteAccountModal');
        modal.style.display = 'none';
    }

    // Tutup modal kalau klik di luar kotak putih
    document.getElementById('deleteAccountModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>