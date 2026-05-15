export function registerServiceWorker() {
    if (!('serviceWorker' in navigator)) {
        return Promise.resolve(null);
    }

    return navigator.serviceWorker
        .register('/sw.js', { scope: '/' })
        .then((registration) => {
            registration.addEventListener('updatefound', () => {
                const worker = registration.installing;
                if (worker) {
                    worker.addEventListener('statechange', () => {
                        if (worker.state === 'installed' && navigator.serviceWorker.controller) {
                            console.info('[UzTruck] Yangi versiya tayyor — sahifani yangilang.');
                        }
                    });
                }
            });
            return registration;
        })
        .catch((err) => {
            console.warn('[UzTruck] Service Worker ro\'yxatdan o\'tmadi:', err);
            return null;
        });
}
