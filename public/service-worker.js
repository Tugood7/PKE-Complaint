// Basic Service Worker for PKE Complaint
const CACHE_NAME = 'pke-cache-v1';
const urlsToCache = [
    '/',
    '/assets/app/css/style.css',
    '/assets/app/css/bootstrap.css',
    '/assets/admin/img/pke_logo.png'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return cache.addAll(urlsToCache);
            })
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                if (response) {
                    return response;
                }
                return fetch(event.request);
            })
    );
});
