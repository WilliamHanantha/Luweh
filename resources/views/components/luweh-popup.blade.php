{{--
    Komponen pop up bertema LUWEH.
    Pakai di halaman mana pun dengan: <x-luweh-popup />
    - Otomatis muncul jika ada session('pesan') dari controller.
    - Bisa dipanggil dari JavaScript dengan: showPopup('isi pesan');
--}}
<style>
    .luweh-popup-backdrop { position: fixed; inset: 0; background: rgba(38, 52, 8, .45); display: flex; align-items: center; justify-content: center; padding: 16px; z-index: 2000; opacity: 0; visibility: hidden; transition: opacity .2s ease, visibility .2s ease; }
    .luweh-popup-backdrop.show { opacity: 1; visibility: visible; }
    .luweh-popup { background: #fff; border-radius: 28px; padding: 28px 24px 24px; width: 100%; max-width: 340px; text-align: center; box-shadow: 0 12px 32px rgba(0,0,0,.25); transform: translateY(12px) scale(.96); transition: transform .2s ease; }
    .luweh-popup-backdrop.show .luweh-popup { transform: translateY(0) scale(1); }
    .luweh-popup-icon { width: 64px; height: 64px; margin: 0 auto 14px; border-radius: 50%; background: #ffd62e; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,.15); }
    .luweh-popup-title { font-size: 18px; font-weight: 800; color: #4f6a12; margin-bottom: 6px; }
    .luweh-popup-text { font-size: 14px; color: #6b7a3a; margin-bottom: 20px; }
    .luweh-popup-btn { background: #ffd62e; color: #4f6a12; border: 0; border-radius: 30px; padding: 10px 40px; font-weight: 800; letter-spacing: .5px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.2); transition: transform .15s ease; }
    .luweh-popup-btn:hover { transform: translateY(-2px); }
</style>

<div class="luweh-popup-backdrop" id="luwehPopup" role="dialog" aria-modal="true" aria-labelledby="luwehPopupTitle">
    <div class="luweh-popup">
        <div class="luweh-popup-icon">
            {{-- Ikon tanda seru (solid) --}}
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#4f6a12" aria-hidden="true">
                <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
        </div>
        <div class="luweh-popup-title" id="luwehPopupTitle">Oops!</div>
        <div class="luweh-popup-text" id="luwehPopupText"></div>
        <button type="button" class="luweh-popup-btn" id="luwehPopupOk">OK</button>
    </div>
</div>

<script>
    function showPopup(pesan) {
        document.getElementById('luwehPopupText').textContent = pesan;
        document.getElementById('luwehPopup').classList.add('show');
        document.getElementById('luwehPopupOk').focus();
    }

    function hidePopup() {
        document.getElementById('luwehPopup').classList.remove('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Tutup pop up: tombol OK, klik area gelap di luar kotak, atau tombol Esc
        document.getElementById('luwehPopupOk').addEventListener('click', hidePopup);
        document.getElementById('luwehPopup').addEventListener('click', function (e) {
            if (e.target === this) hidePopup();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') hidePopup();
        });

        // Pesan dari controller, misalnya ->with('pesan', '...')
        @if (session('pesan'))
            showPopup(@json(session('pesan')));
        @endif
    });
</script>
