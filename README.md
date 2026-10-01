# Alireeza

Personal site of Alireeza: writing, podcasts, projects, about and contact pages. All content is editable in a Filament admin panel. Pages are server-rendered with Inertia SSR.

## Stack

| Layer | Version |
| --- | --- |
| PHP (FrankenPHP, classic mode) | 8.4 |
| Laravel | 13 |
| Inertia (Laravel adapter / Vue adapter) | 3 / 3 |
| Vue | 3.5 |
| Vite | 8 |
| Filament + spatie/laravel-settings | 5 / 3 |
| PostgreSQL | 17 |
| Redis (cache, sessions, queue) | 7 |
| Node (Vite, SSR server) | 24 |
| three.js (home page 3D scenes) | 0.186 |

## Prerequisites

Docker (with Compose v2) and `make`. Nothing else: PHP, Composer and Node run in containers. Do not use a host PHP.

## Quick start

```sh
make build up install fresh
```

`make install` installs Composer and npm dependencies, creates `.env` from `.env.example`, generates the app key and links storage. `make fresh` migrates and seeds the design content.

| URL | What |
| --- | --- |
| http://localhost:8080 | Site |
| http://localhost:8080/admin | Admin |
| http://localhost:5173 | Vite dev server (HMR) |
| http://localhost:8025 | Mailpit (outgoing mail) |

Admin login: `admin@example.com` / `password`. The seeder creates this user only outside production. In production, create a user with `make prod-user`.

## Make targets

Run `make help` for the full list. The most used:

| Target | Does |
| --- | --- |
| `up` / `down` | Start / stop the dev stack |
| `shell` | Bash in the app container |
| `artisan ARG="..."` | Run an artisan command |
| `fresh` | Drop the database, migrate and seed |
| `test` | Run the PHPUnit suite (sqlite in memory) |
| `lint` | Fix code style with Pint |
| `npm-build` | Build client and SSR bundles |
| `ssr` | Build and start the local SSR server |
| `deploy` | Production deploy (see below) |

## SSR locally

Dev mode renders on the client. To check server rendering:

1. `make ssr` (builds both bundles and starts the `ssr` service on :13714).
2. `docker compose stop vite` and make sure `public/hot` is gone.
3. Set `INERTIA_SSR_ENABLED=true` in `.env`.
4. `curl -s http://localhost:8080 | grep data-server-rendered`

Undo afterwards: `INERTIA_SSR_ENABLED=false`, `docker compose start vite`, `docker compose --profile ssr stop ssr`.

## Content management

Everything lives under `/admin`:

- **Posts** and **Categories**: blog articles (markdown body, cover, tags, optional audio, featured flag, draft/published with a publish date).
- **Shows**: podcasts with colours and listening links; **Episodes** are managed inside each show.
- **Projects**: case studies with a section builder (text, screenshots, quote, list).
- **Contact messages** and **Subscribers**: form submissions and newsletter sign-ups.
- **Users**: admin accounts.
- **Settings**: General (name, logo, avatar, navigation, socials, default SEO), Home, About, Contact and Pages (index page copy). In settings text, `*word*` renders as the serif accent and a new line breaks the heading.

Every post, show and project has its own SEO fields (meta title, description, OG image). Uploads go to the `public` disk (`storage/app/public`, served from `/storage`).

Logo: drop your logo in `public/images/logo.png` or upload it in Admin → Settings → General.

## SEO

- Meta tags rendered by Blade on the first response: title, description, canonical, robots, OpenGraph, Twitter card.
- JSON-LD: Person, WebSite, Blog/BlogPosting, PodcastSeries/PodcastEpisode, CreativeWork, FAQPage.
- `/sitemap.xml`, `/feed.xml` (RSS) and `/robots.txt`.
- Full HTML from Inertia SSR, so crawlers see real content.

## Production

The production stack is `docker-compose.prod.yml`:

| Service | Role |
| --- | --- |
| `caddy` | Edge proxy on 80/443, automatic HTTPS, compression, security headers |
| `app` | FrankenPHP serving Laravel on :8000 (internal only) |
| `ssr` | Inertia SSR server on :13714 (internal only) |
| `queue` | `queue:work` (contact notifications) |
| `scheduler` | `schedule:work` |
| `db`, `redis` | PostgreSQL 17, Redis 7 (AOF on) |

Images are built on the server from the checked-out code: `prod` (PHP, vendor, built assets, Filament assets) and `ssr` (only the self-contained `bootstrap/ssr` bundle). Framework caches are built when a container starts, because env is only known at runtime.

### First deploy

1. Server: Linux with Docker, Compose v2, `make` and `git`. Ports 80 and 443 open.
2. DNS: point an A (and AAAA) record for your domain to the server. Caddy needs this to get a certificate.
3. Clone the repo, then `cp .env.production.example .env.production` and fill it in: `APP_KEY`, `APP_URL`, `DOMAIN`, `DB_PASSWORD`, `MAIL_*`. Generate the key with `echo "base64:$(openssl rand -base64 32)"`.
4. `make deploy`
5. Optional sample content: `make prod-artisan ARG="db:seed --force"`.
6. `make prod-user` to create your admin account.

### Updates

`make deploy` runs `git pull --ff-only`, builds the images, restarts the stack and waits until it is healthy, then runs `migrate --force`, `optimize` and `queue:restart`, and prints the container status.

Other targets: `prod-up`, `prod-down`, `prod-logs`, `prod-shell`, `prod-artisan ARG="..."`, `prod-migrate`. Override `PROD_ENV` and `PROD_PROJECT` to run a second stack, e.g. for a test.

### Rollback

`make rollback` prints the procedure. In short: check out the previous tag or commit and run `make prod-build prod-up`. Database rollbacks are manual: `make prod-artisan ARG="migrate:rollback --step=1 --force"`, and only when that migration is reversible. Otherwise restore a backup.

### Backups

Database:

```sh
docker compose -p portfolio-prod -f docker-compose.prod.yml --env-file .env.production \
  exec -T db pg_dump -U portfolio -Fc portfolio > portfolio-$(date +%F).dump
```

Restore with `pg_restore -U portfolio -d portfolio --clean` through `exec -T db` the same way.

Uploads live in the `portfolio-prod_storage-app` volume:

```sh
docker run --rm -v portfolio-prod_storage-app:/data -v "$PWD":/backup alpine \
  tar czf /backup/storage-$(date +%F).tar.gz -C /data .
```

Keep the `caddy-data` volume too: it holds the TLS certificates.
