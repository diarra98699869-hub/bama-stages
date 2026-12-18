const CACHE_NAME = 'bamastages-pwa-v1';
const STATIC_ASSETS = [
  '/favicon.png',
  '/icons/icon-192.png',
  '/icons/icon-512.png',
  '/manifest.json'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  // Static images/icons: cache-first with network fallback
  if (url.pathname.startsWith('/icons/') || url.pathname.startsWith('/images/') || url.pathname === '/favicon.png') {
    event.respondWith(
      caches.match(req).then((cached) => cached || fetch(req).then((res) => {
        if (res && res.status === 200) {
          const clone = res.clone();
          caches.open(CACHE_NAME).then((c) => c.put(req, clone));
        }
        return res;
      }))
    );
    return;
  }

  // HTML navigations: network-first (keeps Laravel sessions & CSRF fresh), clean offline page if disconnected
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => new Response(
        '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hors ligne — BamaStages</title><style>body{margin:0;min-height:100dvh;display:flex;align-items:center;justify-content:center;font-family:Inter,Arial,sans-serif;background:#f4f7ff;color:#0f172a;padding:1.25rem;text-align:center}.box{background:#fff;border:1px solid #e2e8f5;border-radius:16px;padding:2rem 1.5rem;max-width:380px;width:100%;box-shadow:0 10px 30px rgba(15,23,42,.08)}img{width:56px;height:56px;border-radius:12px;margin-bottom:1rem}h1{font-size:1.2rem;margin:0 0 .5rem}p{font-size:.88rem;color:#64748b;line-height:1.55;margin:0 0 1.25rem}button{background:#1447e6;color:#fff;border:none;border-radius:10px;padding:.7rem 1.4rem;font-weight:700;font-size:.9rem;cursor:pointer}</style></head><body><div class="box"><img src="/icons/icon-192.png" alt="BamaStages"><h1>Connexion internet indisponible</h1><p>Vérifiez votre réseau mobile ou Wi-Fi puis réessayez pour accéder à votre espace BamaStages.</p><button onclick="location.reload()">Réessayer</button></div></body></html>',
        { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
      ))
    );
  }
});
