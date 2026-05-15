import {
    getOfflineMeta,
    searchOffline,
    syncFromNetwork,
} from './offline-db';
import { buildTelegramReport, buildTelegramShareUrl } from './telegram-report';

const STORAGE_PREFIX = 'uztruck_steps_';

export function workshop() {
    return {
        selectedBrand: null,
        query: '',
        results: [],
        loading: false,
        showDropdown: false,
        selectedFault: null,
        checkedSteps: {},
        searchTimer: null,

        mpa: '',
        celsius: '',
        sidebarOpen: false,

        isOnline: navigator.onLine,
        offlineReady: false,
        offlineCount: 0,
        offlineSyncedAt: null,
        syncInProgress: false,

        showTelegramModal: false,
        telegramReport: '',
        telegramCopied: false,

        brands: [
            { id: 'Howo', label: 'HOWO', sub: 'Sinotruk MAX / T', color: 'from-amber-600 to-amber-800' },
            { id: 'Shacman', label: 'SHACMAN', sub: 'X3000 / X5000', color: 'from-blue-600 to-blue-800' },
            { id: 'FAW', label: 'FAW', sub: 'J6 / J7', color: 'from-red-600 to-red-800' },
            { id: 'Foton', label: 'FOTON', sub: 'Auman / Ollin', color: 'from-emerald-600 to-emerald-800' },
            { id: 'Sitrak', label: 'SITRAK', sub: 'C7H / A7', color: 'from-violet-600 to-violet-800' },
            { id: 'Weichai', label: 'WEICHAI', sub: 'Universal motor', color: 'from-cyan-600 to-cyan-800', universal: true },
        ],

        async init() {
            this.loadCheckedSteps();
            this.refreshOfflineMeta();

            window.addEventListener('online', () => {
                this.isOnline = true;
                this.syncOfflineDatabase();
            });
            window.addEventListener('offline', () => {
                this.isOnline = false;
            });

            await this.syncOfflineDatabase();
        },

        refreshOfflineMeta() {
            const meta = getOfflineMeta();
            if (meta) {
                this.offlineReady = meta.count > 0;
                this.offlineCount = meta.count;
                this.offlineSyncedAt = meta.synced_at;
            }
        },

        async syncOfflineDatabase() {
            if (this.syncInProgress) {
                return;
            }

            if (!navigator.onLine) {
                this.refreshOfflineMeta();
                return;
            }

            this.syncInProgress = true;

            try {
                const result = await syncFromNetwork();
                this.offlineReady = result.count > 0;
                this.offlineCount = result.count;
                this.offlineSyncedAt = result.synced_at;
            } catch {
                this.refreshOfflineMeta();
            } finally {
                this.syncInProgress = false;
            }
        },

        selectBrand(brandId) {
            this.selectedBrand = this.selectedBrand === brandId ? null : brandId;
            if (this.query.length >= 1) {
                this.runSearch();
            }
        },

        onQueryInput() {
            clearTimeout(this.searchTimer);
            if (this.query.trim().length < 1) {
                this.results = [];
                this.showDropdown = false;
                return;
            }
            this.searchTimer = setTimeout(() => this.runSearch(), 280);
        },

        async runSearch() {
            const q = this.query.trim();
            if (q.length < 1) {
                return;
            }

            this.loading = true;
            this.showDropdown = true;

            try {
                if (navigator.onLine) {
                    try {
                        const params = new URLSearchParams({ q });
                        if (this.selectedBrand) {
                            params.set('brand', this.selectedBrand);
                        }
                        const response = await fetch(`/api/diagnostics/search?${params}`, {
                            headers: { Accept: 'application/json' },
                        });

                        if (response.ok) {
                            const data = await response.json();
                            this.results = data.results ?? [];
                            return;
                        }
                    } catch {
                        /* fall through to IndexedDB */
                    }
                }

                if (this.offlineReady) {
                    this.results = await searchOffline(q, this.selectedBrand);
                } else {
                    this.results = [];
                }
            } catch {
                this.results = this.offlineReady
                    ? await searchOffline(q, this.selectedBrand)
                    : [];
            } finally {
                this.loading = false;
            }
        },

        selectResult(fault) {
            this.selectedFault = fault;
            this.showDropdown = false;
            this.ensureSteps(fault);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        clearSelection() {
            this.selectedFault = null;
            this.showTelegramModal = false;
        },

        ensureSteps(fault) {
            const key = this.stepKey(fault);
            if (!this.checkedSteps[key]) {
                this.checkedSteps[key] = fault.fix_steps_uz.map(() => false);
            }
        },

        stepKey(fault) {
            return `${fault.id}`;
        },

        isStepChecked(fault, index) {
            const key = this.stepKey(fault);
            return this.checkedSteps[key]?.[index] ?? false;
        },

        toggleStep(fault, index) {
            const key = this.stepKey(fault);
            this.ensureSteps(fault);
            this.checkedSteps[key][index] = !this.checkedSteps[key][index];
            this.persistCheckedSteps();
        },

        completedCount(fault) {
            const key = this.stepKey(fault);
            const steps = this.checkedSteps[key] ?? [];
            return steps.filter(Boolean).length;
        },

        loadCheckedSteps() {
            try {
                const raw = localStorage.getItem(STORAGE_PREFIX + 'progress');
                if (raw) {
                    this.checkedSteps = JSON.parse(raw);
                }
            } catch {
                this.checkedSteps = {};
            }
        },

        persistCheckedSteps() {
            try {
                localStorage.setItem(STORAGE_PREFIX + 'progress', JSON.stringify(this.checkedSteps));
            } catch {
                /* storage unavailable */
            }
        },

        openTelegramReport() {
            if (!this.selectedFault) {
                return;
            }
            this.telegramReport = buildTelegramReport(
                this.selectedFault,
                (id) => this.brandLabel(id),
            );
            this.telegramCopied = false;
            this.showTelegramModal = true;
        },

        closeTelegramModal() {
            this.showTelegramModal = false;
        },

        async copyTelegramReport() {
            try {
                await navigator.clipboard.writeText(this.telegramReport);
                this.telegramCopied = true;
                setTimeout(() => {
                    this.telegramCopied = false;
                }, 2500);
            } catch {
                const ta = document.getElementById('telegram-report-text');
                if (ta) {
                    ta.select();
                    document.execCommand('copy');
                    this.telegramCopied = true;
                }
            }
        },

        shareTelegramReport() {
            window.open(buildTelegramShareUrl(this.telegramReport), '_blank', 'noopener,noreferrer');
        },

        offlineStatusLabel() {
            if (this.syncInProgress) {
                return 'Baza yuklanmoqda...';
            }
            if (!this.isOnline) {
                return this.offlineReady
                    ? `Offline — ${this.offlineCount} ta kod`
                    : 'Offline — baza yo\'q';
            }
            if (this.offlineReady) {
                return `${this.offlineCount} ta kod saqlangan`;
            }
            return 'Onlayn';
        },

        get barFromMpa() {
            const v = parseFloat(this.mpa);
            if (Number.isNaN(v)) {
                return '—';
            }
            return (v * 10).toFixed(2);
        },

        get fahrenheitFromCelsius() {
            const v = parseFloat(this.celsius);
            if (Number.isNaN(v)) {
                return '—';
            }
            return ((v * 9) / 5 + 32).toFixed(1);
        },

        brandLabel(brandId) {
            return this.brands.find((b) => b.id === brandId)?.label ?? brandId;
        },
    };
}
