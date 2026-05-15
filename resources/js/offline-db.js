const DB_NAME = 'uztruck-master';
const DB_VERSION = 1;
const STORE = 'fault_codes';
const META_KEY = 'uztruck_offline_meta';

let dbPromise = null;

function openDb() {
    if (dbPromise) {
        return dbPromise;
    }

    dbPromise = new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);

        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains(STORE)) {
                const store = db.createObjectStore(STORE, { keyPath: 'id' });
                store.createIndex('brand', 'brand', { unique: false });
                store.createIndex('code', 'code', { unique: false });
            }
        };
    });

    return dbPromise;
}

export function digitsOnly(value) {
    return String(value).replace(/\D/g, '');
}

export function compactAlphanumeric(value) {
    return String(value).toLowerCase().replace(/[^a-z0-9]/g, '');
}

export function matchesFuzzy(fault, query) {
    const q = query.trim();
    if (q === '') {
        return false;
    }

    const lowerQ = q.toLowerCase();
    const digits = digitsOnly(q);
    const compact = compactAlphanumeric(q);

    if (fault.code.toLowerCase().includes(lowerQ)) {
        return true;
    }
    if (fault.title_uz.toLowerCase().includes(lowerQ)) {
        return true;
    }
    if (digits !== '' && digitsOnly(fault.code).includes(digits)) {
        return true;
    }
    if (compact !== '' && compactAlphanumeric(fault.code).includes(compact)) {
        return true;
    }

    return false;
}

export async function saveFaultCodes(records) {
    const db = await openDb();

    return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readwrite');
        const store = tx.objectStore(STORE);

        store.clear();

        for (const record of records) {
            store.put(record);
        }

        tx.oncomplete = () => {
            localStorage.setItem(
                META_KEY,
                JSON.stringify({
                    count: records.length,
                    synced_at: new Date().toISOString(),
                }),
            );
            resolve(records.length);
        };
        tx.onerror = () => reject(tx.error);
    });
}

export async function getAllFaultCodes() {
    const db = await openDb();

    return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readonly');
        const request = tx.objectStore(STORE).getAll();

        request.onsuccess = () => resolve(request.result ?? []);
        request.onerror = () => reject(request.error);
    });
}

export async function searchOffline(query, brand = null) {
    const all = await getAllFaultCodes();
    const q = query.trim();

    if (q === '') {
        return [];
    }

    return all
        .filter((fault) => (brand === null || fault.brand === brand))
        .filter((fault) => matchesFuzzy(fault, q))
        .sort((a, b) => {
            if (a.code === q) {
                return -1;
            }
            if (b.code === q) {
                return 1;
            }
            return a.brand.localeCompare(b.brand) || a.code.localeCompare(b.code);
        })
        .slice(0, 50);
}

export function getOfflineMeta() {
    try {
        const raw = localStorage.getItem(META_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

async function fetchSyncPayload() {
    try {
        const response = await fetch('/api/diagnostics/sync', {
            headers: { Accept: 'application/json' },
        });

        if (response.ok) {
            return response.json();
        }
    } catch {
        /* try service worker cache */
    }

    if ('caches' in window) {
        const cached = await caches.match('/api/diagnostics/sync');
        if (cached) {
            return cached.json();
        }
    }

    throw new Error('Sync unavailable');
}

export async function syncFromNetwork() {
    const data = await fetchSyncPayload();
    const records = data.results ?? [];
    await saveFaultCodes(records);

    return {
        count: records.length,
        synced_at: data.synced_at ?? new Date().toISOString(),
    };
}
