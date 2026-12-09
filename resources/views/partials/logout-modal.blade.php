<div id="logoutModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:380px; width:100%; padding:24px; text-align:center; box-shadow:0 12px 30px rgba(0,0,0,.18); font-family:Arial, sans-serif;">
        <div style="width:50px; height:50px; border-radius:50%; background:#fff0f0; color:#941919; display:flex; align-items:center; justify-content:center; margin:0 auto 14px; font-size:20px;">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>
        <h3 style="margin:0 0 8px; font-size:18px; color:#292929;">Konfirmasi Logout</h3>
        <p style="margin:0 0 20px; font-size:13px; color:#666;">Apakah kamu yakin ingin keluar dari akun ini?</p>
        <div style="display:flex; gap:10px;">
            <button type="button" onclick="closeLogoutModal()" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:8px; background:#f5f5f5; color:#333; font-size:13px; font-weight:600; cursor:pointer;">
                Batal
            </button>
            <form action="{{ route('logout') }}" method="POST" style="flex:1; margin:0;">
                @csrf
                <button type="submit" style="width:100%; padding:10px; border:0; border-radius:8px; background:#941919; color:#fff; font-size:13px; font-weight:600; cursor:pointer;">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('click', function (e) {
        const modal = document.getElementById('logoutModal');
        if (modal && e.target === modal) {
            closeLogoutModal();
        }
    });
</script>