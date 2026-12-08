/* sw.js — Eastern Samar Household Registry service worker
 *
 * Rules:
 *  - Pages (PHP) are ALWAYS fetched from the network. Resident and household
 *    data is never stored on the device. If the network is down, the
 *    offline page is shown instead.
 *  - POST requests, APIs and anything under /backend/ other than page
 *    navigations are never touched.
 *  - Static files (app icons, logo, images, CDN CSS/JS/fonts) are cached
 *    so the app opens fast.
 *
 * Bump VERSION whenever you change this file or offline.html.
 */
const VERSION      = 'v1';
const SHELL_CACHE  = 'esh-shell-' + VERSION;
const STATIC_CACHE = 'esh-static-' + VERSION;
const OFFLINE_URL  = '/offline.html';

const SHELL = [
  OFFLINE_URL,
  '/assets/logo/mcl-cares-lg.png',
  '/assets/pwa/icon-192.png',
  '/assets/pwa/icon-512.png'
];

const CDN_HOSTS = [
  'cdn.jsdelivr.net',
  'cdn.datatables.net',
  'cdnjs.cloudflare.com',
  'fonts.googleapis.com',
  'fonts.gstatic.com'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(SHELL_CACHE).then((c) => c.addAll(SHELL)).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(
        keys.filter((k) => k.startsWith('esh-') && k !== SHELL_CACHE && k !== STATIC_CACHE)
            .map((k) => caches.delete(k))
      ))
      .then(() => self.clients.claim())
  );
});

function isStaticAsset(url) {
  if (CDN_HOSTS.includes(url.hostname)) return true;
  if (url.origin !== self.location.origin) return false;
  if (url.pathname.startsWith('/uploads/')) return false;            // user photos: always fresh
  return url.pathname.startsWith('/assets/') &&
         /\.(png|jpe?g|webp|gif|svg|ico|css|js|woff2?)$/i.test(url.pathname);
}

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);

  // Page navigations: network only, offline page as fallback
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => caches.match(OFFLINE_URL))
    );
    return;
  }

  // Static files: serve from cache, refresh in the background
  if (isStaticAsset(url)) {
    event.respondWith(
      caches.open(STATIC_CACHE).then((cache) =>
        cache.match(req).then((cached) => {
          const network = fetch(req).then((res) => {
            if (res && (res.ok || res.type === 'opaque')) cache.put(req, res.clone());
            return res;
          }).catch(() => cached);
          return cached || network;
        })
      )
    );
  }
  // Everything else (AJAX, APIs, PHP endpoints): browser default, no caching
});
