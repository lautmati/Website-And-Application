const CACHE_NAME = 'bdg-ultra-v1';
const ASSETS_TO_CACHE = [
  '/bdg_ultra/',
  '/bdg_ultra/index.php',
  '/bdg_ultra/includes/header.php',
  '/bdg_ultra/includes/navbar.php',
  '/bdg_ultra/manifest.json'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(ASSETS_TO_CACHE);
    }).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cache) => {
          if (cache !== CACHE_NAME) {
            return caches.delete(cache);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  // Simple network-first approach for dynamic PHP templates to support DB additions
  event.respondWith(
    fetch(event.request).catch(() => {
      return caches.match(event.request);
    })
  );
});
