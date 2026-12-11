{{-- VITRIN Theme PWA Service Worker — فاز ۲۶۹ --}}
const CACHE_NAME = 'vitrin-theme-v{{ config("front.version", "1") }}';
const STATIC_ASSETS = [
    '/',
    '/blog',
    '/blog/articles',
];

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function (cache) {
            return cache.addAll(STATIC_ASSETS).catch(function () {});
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys().then(function (names) {
            return Promise.all(
                names.filter(function (name) { return name !== CACHE_NAME; })
                    .map(function (name) { return caches.delete(name); })
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', function (event) {
    var req = event.request;
    if (req.method !== 'GET') return;
    var url = new URL(req.url);

    if (req.headers.get('X-Requested-With') === 'XMLHttpRequest') return;
    if (url.pathname.startsWith('/livewire/')) return;
    if (url.pathname.startsWith('/api/')) return;
    if (url.pathname.startsWith('/admin')) return;
    if (url.pathname.startsWith('/profile')) return;
    if (url.pathname.startsWith('/cart')) return;
    if (url.pathname.startsWith('/checkout')) return;
    if (url.pathname.startsWith('/login')) return;
    if (url.pathname.startsWith('/newsletter/')) return;
    if (url.pathname.startsWith('/blog/poll/')) return;
    if (url.pathname.startsWith('/manifest.json')) return;
    if (url.pathname === '/sw.js') return;

    if (/\.(css|js|png|jpg|jpeg|gif|webp|svg|ico|woff2?|ttf|eot)(\?|$)/i.test(url.pathname)) {
        event.respondWith(
            caches.match(req).then(function (cached) {
                return cached || fetch(req).then(function (res) {
                    if (res && res.status === 200 && url.origin === self.location.origin) {
                        var clone = res.clone();
                        caches.open(CACHE_NAME).then(function (cache) { cache.put(req, clone); });
                    }
                    return res;
                }).catch(function () { return cached; });
            })
        );
        return;
    }

    if (req.mode === 'navigate' || (req.headers.get('accept') || '').includes('text/html')) {
        event.respondWith(
            fetch(req).then(function (res) {
                if (res && res.status === 200 && url.origin === self.location.origin) {
                    var clone = res.clone();
                    caches.open(CACHE_NAME).then(function (cache) { cache.put(req, clone); });
                }
                return res;
            }).catch(function () {
                return caches.match(req).then(function (cached) {
                    return cached || caches.match('/');
                });
            })
        );
        return;
    }
});
