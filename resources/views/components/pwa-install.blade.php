{{-- Enregistrement Service Worker & bannière discrète d'installation PWA --}}
<div id="bsPwaBanner" style="display:none;position:fixed;left:1rem;right:1rem;bottom:4.85rem;z-index:1045;max-width:420px;margin:0 auto;background:#ffffff;border:1.5px solid #cbd5e1;border-radius:14px;padding:.75rem .9rem;box-shadow:0 12px 32px rgba(15,23,42,.18);align-items:center;gap:.75rem;font-family:'Inter',sans-serif;">
    <img src="{{ asset('icons/icon-192.png') }}" alt="BamaStages" style="width:40px;height:40px;border-radius:10px;flex-shrink:0;display:block">
    <div style="flex:1;min-width:0">
        <div style="font-weight:700;font-size:.85rem;color:#0f172a;line-height:1.2">Installer BamaStages</div>
        <div id="bsPwaSub" style="font-size:.74rem;color:#64748b;margin-top:2px;line-height:1.3">Accès rapide depuis votre écran d'accueil</div>
    </div>
    <button type="button" id="bsPwaInstallBtn" style="background:#1447e6;color:#fff;border:none;border-radius:9px;padding:.45rem .85rem;font-size:.78rem;font-weight:700;cursor:pointer;white-space:nowrap;flex-shrink:0">
        Installer
    </button>
    <button type="button" id="bsPwaCloseBtn" aria-label="Fermer" style="background:none;border:none;color:#94a3b8;font-size:1.1rem;cursor:pointer;padding:.2rem;line-height:1;flex-shrink:0">
        &times;
    </button>
</div>

<script>
(function () {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }

    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone || localStorage.getItem('bs_pwa_dismissed') === '1') return;

    const banner = document.getElementById('bsPwaBanner');
    const installBtn = document.getElementById('bsPwaInstallBtn');
    const closeBtn = document.getElementById('bsPwaCloseBtn');
    const sub = document.getElementById('bsPwaSub');
    if (!banner || !installBtn || !closeBtn) return;

    let deferredPrompt = null;

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        banner.style.display = 'flex';
    });

    installBtn.addEventListener('click', async function () {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const choice = await deferredPrompt.userChoice;
        if (choice && choice.outcome === 'accepted') {
            banner.style.display = 'none';
        }
        deferredPrompt = null;
    });

    closeBtn.addEventListener('click', function () {
        banner.style.display = 'none';
        localStorage.setItem('bs_pwa_dismissed', '1');
    });

    // iOS Safari hint (no beforeinstallprompt event)
    const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
    const isSafari = /safari/i.test(navigator.userAgent) && !/crios|fxios|edgios/i.test(navigator.userAgent);
    if (isIos && isSafari) {
        sub.textContent = 'Appuyez sur Partager puis « Sur l\'écran d\'accueil »';
        installBtn.style.display = 'none';
        banner.style.display = 'flex';
    }
})();
</script>
