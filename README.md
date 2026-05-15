# UzTruck-Master

Laravel 13 diagnostic bridge for Chinese trucks (Howo, Shacman, FAW, Foton, Sitrak, Weichai) — built for mechanics in Uzbekistan.

## Stack

- Laravel 13, PHP 8.4
- Laravel Sail (Docker): MySQL 8.4, Redis 7
- Service-Repository pattern, strict typing
- Workshop UI: Tailwind CSS 4 + Alpine.js

## One-command launch

Requires **Docker Desktop** running.

```bash
make init
# or
chmod +x scripts/init.sh && ./scripts/init.sh
```

This will:

1. `composer install` (via Docker if needed)
2. `./vendor/bin/sail up -d`
3. `./vendor/bin/sail artisan key:generate` (only if `APP_KEY` is empty)
4. `./vendor/bin/sail artisan migrate --seed`
5. `./vendor/bin/sail npm install` + **`npm run build`** inside the container

Open **http://localhost** — Usta xonasi workshop UI.

### Makefile shortcuts

| Command | Action |
|---------|--------|
| `make init` | Full bootstrap (see above) |
| `make up` | Start containers |
| `make down` | Stop containers |
| `make assets` | `sail npm run build` |
| `make migrate` | Run migrations |
| `make seed` | Run seeders |
| `make fresh` | `migrate:fresh --seed` |
| `make optimize` | Config / route / view cache |
| `make prod-up` | Production compose overlay |

## Manual setup

```bash
make composer    # or: docker run ... composer install
make up
make key
make migrate
make seed
make assets
```

## Production

1. Set `APP_ENV=production`, `APP_DEBUG=false`, strong `DB_PASSWORD` and `REDIS_PASSWORD` in `.env`.
2. Deploy:

```bash
make prod-up
./vendor/bin/sail artisan migrate --force
./vendor/bin/sail npm ci && ./vendor/bin/sail npm run build
make optimize
```

`docker-compose.yml` includes performance tuning:

- **App:** `:cached` bind mount, dedicated `node_modules` volume, OPcache env vars
- **MySQL:** `docker/mysql/my.cnf` (256M buffer pool), `shm_size: 256mb`
- **Redis:** 256MB LRU cache, AOF persistence, tuned keepalive

Production overlay (`docker-compose.prod.yml`) hides DB/Redis ports, enforces Redis password, disables OPcache timestamp validation.

## Fault code database (407 codes)

Seeded from `database/seeders/Catalog/RealWorldFaultCatalog.php`:

| Brand | Engines | Code types |
|-------|---------|------------|
| Weichai | WP12 | Blink + P-Code |
| Howo | MC11 | P-Code + SPN |
| Sitrak | MC11 | P-Code + SPN (J1939) |
| Shacman | WP12 / Bosch | P-Code |
| FAW | CA6DM (J6/J7) | P-Code |
| Foton | ISF2.8, ISG12 | P-Code + SPN |

Reload after edits:

```bash
./vendor/bin/sail artisan db:seed --class=DiagnosticSeeder
```

Mechanics should refresh the app once online to sync offline cache.

## Offline mode (Uzbekistan Special)

On first visit (with internet), the app syncs all fault codes to **IndexedDB** via `GET /api/diagnostics/sync`. A **Service Worker** caches the app shell and assets so mechanics can search without 4G.

- Fuzzy offline search: `141` → `1-4-1` (same logic as server)
- Repair-step progress stays in `localStorage`
- Header shows offline status and cached code count

## Telegram report

On each repair card, **Telegramga yuborish** builds an Uzbek report (Brend, Kod, Muammo, Joylashuv, Ta'mirlash) for copy-paste or share via Telegram.

## Diagnostic API

| Method | Endpoint | Params |
|--------|----------|--------|
| GET | `/api/diagnostics/sync` | Full database for offline cache |
| GET | `/api/diagnostics/search` | `q` (required), `brand` (optional) |
| GET | `/api/diagnostics/codes/{code}` | exact or fuzzy lookup |

```bash
curl "http://localhost/api/diagnostics/search?q=141"
```

## FaultCode model

| Field | Description |
|-------|-------------|
| `brand` | Howo, Shacman, FAW, Foton, Sitrak, Weichai |
| `code` | P0101, 1-4-1, 639-9 |
| `code_type` | SPN, P-Code, Blink |
| `engine_model` | WP12, MC11, ISG, … |
| `title_uz` | Error title (Uzbek) |
| `fix_steps_uz` | JSON array of repair steps |
| `location_uz` | Sensor/part location on truck |
