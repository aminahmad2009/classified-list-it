# ListIt - Build Plan - Single Codebase

Status: Plan v2, 2026-12-14
Rule: Do not create separate frontend and backend. One repo, one codebase, one deployment.

## 1. Why one codebase

The RMS project had a separate Laravel backend and React frontend, in two folders, two containers, two deploys. Amin asked why, and for ListIt he said do not do that.

For ListIt, one codebase means:
- One repo, `aminahmad2009/classified-list-it`, branch main.
- One app server that serves pages and the API together.
- One deploy, one service in Coolify, one database.
- No CORS between frontend and backend, no two version skews, no two deploys to keep in sync.
- Mobile later uses the same server, it does not need a second backend.

## 2. Stack choice - recommended

### Recommended: Laravel 12 monolith

- Language: PHP 8.3, Laravel 12.
- Pages: Blade + Tailwind CSS, with Livewire for interactive parts (search filters, favourites, chat, post steps). No separate React app.
- If Amin wants React components inside pages later, add Inertia.js in the same Laravel app, still one codebase, still one deploy. Do not add a separate Vite React app folder.
- Database: PostgreSQL 16.
- Queue and cache: Redis 7, Laravel Horizon for jobs (image processing, notifications).
- Storage: S3-compatible storage for listing photos, local disk in dev.
- Auth: Laravel Breeze / Fortify, email + phone verification, sessions with httpOnly cookies, no token in localStorage.
- Tests: PHPUnit / Pest, feature tests for posting, search, chat, favourites.
- Deploy: Docker, one app container + Postgres + Redis, on Coolify, one service.

### Alternative: Next.js monolith

- Next.js 15, TypeScript, App Router, React Server Components.
- Pages and API routes in the same app, Prisma + PostgreSQL, NextAuth, Tailwind.
- One deploy on Coolify / Vercel.
- Use this only if Amin prefers TypeScript over PHP for this product. Do not run both stacks.

Decision needed from Amin before Phase 1 code: Laravel or Next.js. The rest of this plan is written for Laravel, and maps 1 to 1 to Next.js if he chooses that.

## 3. Folder layout - one app

Laravel monolith, in this repo:

```
app/
  Http/Controllers/        # Listing, Category, Search, Chat, Profile, Admin
  Models/                  # User, Category, Listing, ListingPhoto, Chat, Message, Favourite, SavedSearch, Report
  Services/                # SearchService, PhotoService, ChatService, ModerationService
  Policies/                # ListingPolicy, ChatPolicy, UserPolicy
  Jobs/                    # ProcessPhoto, SendNotification
  Notifications/
resources/views/           # Blade pages: home, browse, listing, post, messages, profile, admin
  layouts/
  components/              # listing-card, filter-sidebar, seller-card, safety-tips, chat-thread
  livewire/                # SearchFilters, PostWizard, ChatBox, Favourites
resources/css/             # Tailwind, design tokens
routes/
  web.php                  # pages + form posts, one file, no separate API server
  api.php                  # only for the future mobile app, same controllers, same auth
database/
  migrations/
  seeders/                 # seed catalog from the mockups, see plans/01
  factories/
public/                    # built CSS/JS, no source code here
tests/Feature/             # posting, search, chat, favourites, auth
docker/
  Dockerfile               # one app image
  docker-compose.yml       # app + Postgres + Redis, one stack
```

No `frontend/` folder. No `backend/` folder. No second `package.json` for a separate app. One `composer.json`, one deploy.

## 4. Routes - web, one app

- `/` - home: hero search, categories, trending, featured free, recent.
- `/browse` - search results, filters in query string, sort, grid / list view.
- `/browse/{category}` - category browse.
- `/listing/{id}-{slug}` - detail, with seller card, specs, safety tips, chat, offer, favourite, report.
- `/post` - post wizard, steps 1 to 4 on web, 1 to 3 on mobile, same controller.
- `/post/{id}/edit`, `/post/{id}/review` - edit and review.
- `/messages` - All / Buying / Selling, thread view `/messages/{chat}`.
- `/profile` - My Listings, Saved Items, Reviews, stats, settings.
- `/favourites`, `/saved-searches` - under profile.
- `/admin` - categories, listings, users, reports, featured control. Admin only.

Mobile is the same routes, responsive. Bottom tab bar on small screens, header on desktop. No separate mobile web codebase.

## 5. Data model

See `docs/03-data-model.md` for full tables. Summary:
- users, categories, listings, listing_photos, listing_specs, chats, messages, favourites, saved_searches, reports, reviews.
- Money in integer cents, price_cents nullable, is_free boolean. Rent listings use price_cents per month, with a price_type field.
- Listing status: draft, live, sold, expired, flagged.
- Photos: up to 10 per listing, JPG / PNG up to 10MB, processed to thumbnails, first photo is cover.
- Location: neighbourhood text, city, state, lat / lng for distance, shown as an approximate circle, never an exact address.

## 6. Build order

### Phase 0 - Setup and design lock, 1 to 2 days
- Lock stack (Laravel or Next.js), hosting, map provider, verification rules.
- Copy design tokens from `docs/01-design-system.md` into one CSS file. No hard-coded colours outside it.
- Seed catalog from the mockups.
- Auth, profile, categories.

### Phase 1 - Web MVP, 2 to 3 weeks
- Home, browse with filters and sort, listing detail.
- Post wizard with photo upload, draft, review, publish.
- Favourites, saved searches.
- Admin light.

### Phase 2 - Chat and trust, 1 to 2 weeks
- Messages, All / Buying / Selling, offer flow, unread counts.
- Report, block, moderation queue, verified badge.
- Notifications by email, push later.

### Phase 3 - Mobile and polish, 1 to 2 weeks
- Responsive audit at phone width, bottom tab bar, no overflow.
- SEO: listing pages, sitemap, share cards, meta.
- Performance: image thumbnails, pagination, caching.

### Phase 4 - Launch
- Production deploy on Coolify, one service, Postgres + Redis.
- Backups, logs, error tracking, rate limits, spam checks.
- Launch in Chicago only, then expand.

## 7. Testing

- Feature tests: post a listing, edit it, mark sold, delete it; search by keyword, category, price, free only, distance; favourite and unfavourite; send a chat message; report a listing; admin flags a listing.
- Browser check: desktop and phone width, no console errors, no overflow, photos load.
- Security: auth on post / chat / profile, owner-only edit, no IDOR on listings or chats, photo upload type and size checks, rate limits on post and chat, no secrets in code.

## 8. Deployment - one service

- One Coolify service, one Docker image, with Postgres and Redis as linked services.
- Env from Coolify, never committed: APP_KEY, DB_PASSWORD, REDIS_PASSWORD, storage keys.
- Migrations run on deploy, queue worker in the same stack.
- No second service for a frontend. The app serves pages, forms, and the future mobile API together.

## 9. What not to do

- Do not split into `frontend/` and `backend/` folders.
- Do not add a separate Node API server.
- Do not add a second deploy for the web UI.
- Do not store tokens in localStorage.
- Do not show exact home addresses on the map.
- Do not invent listing counts. Counts come from the database.
