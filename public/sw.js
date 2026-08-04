/**
 * IDReady (ID Tracker) - Service Worker
 * Provides offline support and PWA functionality
 */

const CACHE_NAME = 'idready-v1';

// Static assets to cache on install
const STATIC_ASSETS = [
    '/idready/',
    '/idready/index.html',
    '/idready/pages/status.html',
    '/idready/pages/about.html',
    '/idready/pages/contact.html',
    '/idready/pages/privacy.html',
    '/idready/404.html',
    '/idready/manifest.json',
    '/idready/assets/css/style.css',
    '/idready/assets/js/main.js',
    '/idready/assets/images/icons/icon.svg',
    '/idready/assets/images/icons/icon-192.png',
    '/idready/assets/images/icons/icon-512.png',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'
];

// Install event - cache static assets
self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function (cache) {
                console.log('[SW] Caching static assets');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(function () {
                return self.skipWaiting();
            })
    );
});

// Activate event - clean old caches
self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys().then(function (cacheNames) {
            return Promise.all(
                cacheNames
                    .filter(function (name) {
                        return name !== CACHE_NAME;
                    })
                    .map(function (name) {
                        console.log('[SW] Clearing old cache:', name);
                        return caches.delete(name);
                    })
            );
        }).then(function () {
            return self.clients.claim();
        })
    );
});

// Fetch event - serve from cache, fall back to network
self.addEventListener('fetch', function (event) {
    // Skip non-GET requests
    if (event.request.method !== 'GET') return;

    // Skip API calls (don't cache dynamic data)
    if (event.request.url.includes('/api/')) {
        event.respondWith(networkFirst(event.request));
        return;
    }

    // For static assets, use cache-first strategy
    event.respondWith(cacheFirst(event.request));
});

/**
 * Cache-first strategy: try cache, then network
 */
function cacheFirst(request) {
    return caches.match(request)
        .then(function (cachedResponse) {
            if (cachedResponse) {
                return cachedResponse;
            }
            return fetchAndCache(request);
        })
        .catch(function () {
            // If both cache and network fail, return offline fallback
            if (request.mode === 'navigate') {
                return caches.match('/idready/index.html');
            }
            return new Response('Offline', { status: 503 });
        });
}

/**
 * Network-first strategy: try network, then cache
 */
function networkFirst(request) {
    return fetch(request)
        .then(function (response) {
            // Cache successful responses
            if (response.ok) {
                var clone = response.clone();
                caches.open(CACHE_NAME).then(function (cache) {
                    cache.put(request, clone);
                });
            }
            return response;
        })
        .catch(function () {
            return caches.match(request)
                .then(function (cached) {
                    return cached || new Response(
                        JSON.stringify({ success: false, message: 'You are offline. Please check your connection.' }),
                        { headers: { 'Content-Type': 'application/json' } }
                    );
                });
        });
}

/**
 * Fetch and cache a resource
 */
function fetchAndCache(request) {
    return fetch(request)
        .then(function (response) {
            if (!response || response.status !== 200) {
                return response;
            }
            var clone = response.clone();
            caches.open(CACHE_NAME).then(function (cache) {
                cache.put(request, clone);
            });
            return response;
        })
        .catch(function () {
            return new Response('Offline', { status: 503 });
        });
}
