# ListIt - Phase 0 Checklist

- [x] Stack locked: Laravel 12 monolith, Blade + Tailwind + Livewire, PostgreSQL 16, Redis 7, one Coolify service.
- [x] Design tokens in one file: `resources/css/design-tokens.css`.
- [x] Migrations for all 11 tables in `docs/03-data-model.md`.
- [x] Models, policies, services, jobs, Livewire components.
- [x] Routes for home, browse, listing, post, messages, profile, favourites, admin.
- [x] Blade layout, listing card, filter sidebar, seller card, safety tips, bottom tab bar.
- [x] Seeders: 8 categories, 6 users, 12 listings from the mockups.
- [x] Feature tests for posting, search, favourites, chat, auth.
- [x] Docker: one app image, docker-compose with Postgres + Redis + worker.
- [x] Coolify docs: `docs/coolify.md`.
- [ ] Run `composer install` and `php artisan test` on a machine with network access - see Phase 0 build log.
- [ ] Run `php artisan migrate --seed` against Postgres 16.
- [ ] Decide map provider - open, see plans/02.
- [ ] Decide verification rules for Verified Seller - open, see plans/02.
- [ ] Add Breeze / Fortify auth scaffolding in Phase 1 - login and register views are placeholders in Phase 0.
