# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Breebook** is a Laravel 9 web platform for browsing and reading manga (漫画/cartoons) and novels (小说/books). The UI is in Chinese. It uses a modular package system under `packages/haxibiao/` developed by the Haxibiao team.

## Commands

### Frontend
```bash
npm run dev      # Start Vite dev server with hot reload
npm run build    # Build frontend assets for production
```

### Backend
```bash
php artisan serve              # Start local dev server
php artisan migrate            # Run database migrations
php artisan migrate --seed     # Migrate and seed database
php artisan test               # Run PHPUnit tests
vendor/bin/phpunit --filter TestName  # Run a single test
./vendor/bin/pint              # Run Laravel Pint PHP linter
```

### Cache / Ops
```bash
php artisan view:clear         # Clear compiled views
php artisan cache:clear        # Clear application cache
php artisan opcache:reset      # Reset OPcache
php artisan cloudflare:cdn     # Manage Cloudflare CDN cache
```

### Deployment (via ops/ scripts)
```bash
bash ops/install.sh            # Install dependencies, set up storage
bash ops/data.sh               # Run migrations and seeders
bash ops/cdn.sh                # Purge CDN cache
```

## Architecture

### Request Flow
1. `public/index.php` → Laravel HTTP kernel
2. Routes in `routes/page.php` (public manga/book pages), `routes/api.php` (REST API), `routes/web.php` (authenticated dashboard)
3. Controllers in `app/Http/Controllers/` (`CartoonController`, `BookController`)
4. Eloquent models in `app/Models/` extend `Haxibiao\Breeze\Model`
5. Blade views in `resources/views/`

### Key Routes
- `/` → manga homepage (CartoonController@index)
- `/cartoon/{id}/chapter/{chapter}` → manga chapter reader
- `/book/{id}/chapter/{chapter}` → novel chapter reader
- `/nova` → Laravel Nova admin panel

### Modular Package System
Core functionality is split across local packages under `packages/haxibiao/`:
- **breeze** — Base model, middleware (CORS, auth, cache), CDN/ops commands, GraphQL helpers, SEO helpers
- **content** — Content management features
- **media** — Media upload/handling, S3/B2 integration
- **helpers** — Shared utility functions (including `cdn_path()`, `cdnimg()`, `get_kw()`)
- **sns** — Social features (follows, likes, comments)
- **task** / **question** / **store** / **wallet** — Domain-specific features

All app models extend `Haxibiao\Breeze\Model` (not Laravel's base Model directly).

### Data / Storage
- **Database**: MySQL (port 3366 in dev)
- **Search**: Meilisearch via Laravel Scout — `Cartoon` and `Book` models are `Searchable`; index name is `{scout.meilisearch.index}_cartoon` / `_book`
- **File Storage**: Backblaze B2 (primary) or AWS S3; images are served via Cloudflare CDN using `cdnimg()` / `cdn_path()` helpers
- **Cache**: Results are cached aggressively with `cache()->rememberForEver(...)` — cache keys like `fuman_index`, `type_{type}_page_{page}` are used for homepage and listing pages

### Admin Panel (Nova)
Nova resources are in `app/Nova/`. Main resources: `Cartoon`, `Book`, `CartoonRecommend`, `User`. Content curation is done via `CartoonRecommend` model — rows with `name` = `recommend`, `continue`, `update`, or `hot` control which cartoons appear in each homepage section.

### Frontend Stack
- **Tailwind CSS** (with `@tailwindcss/forms`, `@tailwindcss/typography`)
- **Alpine.js** for interactive UI components
- **Swiper** for carousels/sliders
- **Vite** bundles `resources/css/app.css` + `resources/js/app.js`; Livewire hot reload also configured

### GraphQL
Lighthouse GraphQL is configured at `/graphql`. Schema files live in `graphql/` and each package may also contribute its own schema.

### CI/CD
`.gitlab-ci.yml` deploys to two production servers (`us003` = boylove, `us004` = fuhouse) on push to `main` via SSH + Docker Compose. Each deployment runs install, env config, data migration, PHP-FPM restart, and CDN purge.
