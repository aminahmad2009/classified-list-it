# ListIt - Build Plan - Single Codebase

Status: Plan v3, 2026-12-14 - Stack locked by Amin: Laravel 12 monolith
Rule: Do not create separate frontend and backend. One repo, one codebase, one deployment.

## 1. Why one codebase

The RMS project had a separate Laravel backend and React frontend, in two folders, two containers, two deploys. Amin asked why, and for ListIt he said do not do that.

For ListIt, one codebase means:
- One repo, `aminahmad2009/classified-list-it`, branch main.
- One app server that serves pages and the API together.
- One deploy, one service in Coolify, one database.
- No CORS between frontend and backend, no two version skews, no two deploys to keep in sync.
- Mobile later uses the same server, it does not need a second backend.

## 2. Stack choice - LOCKED 2026-12-14 by Amin

### Locked: Laravel 12 monolith

- Language: PHP 8.3, Laravel 12.
- Pages: Blade + Tailwind CSS, with Livewire for interactive parts (search filters, favourites, chat, post steps). No separate React app.
- If Amin wants React components inside pages later, add Inertia.js in the same Laravel app, still one codebase, still one deploy. Do not add a separate Vite React app folder.
- Database: PostgreSQL 16.
- Queue and cache: Redis 7, Laravel Horizon for jobs (image processing, notifications).
- Storage: S3-compatible storage for listing photos, local disk in dev.
- Auth: Laravel Breeze / Fortify, email + phone verification, sessions with httpOnly cookies, no token in localStorage.
- Tests: PHPUnit / Pest, feature tests for posting, search, chat, favourites.
- Deploy: Docker, one app container + Postgres + Redis, on Coolify, one service.

### Rejected: Next.js monolith

- Next.js 15, TypeScript, App Router, Prisma, NextAuth was considered and rejected on 2026-12-14.
- Reason: Amin ships faster in Laravel, classifieds is CRUD plus search not a complex SPA, Blade gives server-rendered SEO with less JavaScript to maintain, and Laravel has auth, queues, Reverb chat, and photo handling built in. Do not run both stacks. Do not reopen this decision without Amin saying so.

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

### Phase 0 - Setup and design lock, 1 to 2 days - STARTED 2026-12-14
- Stack locked: Laravel 12 monolith. Hosting: Coolify, one service. Database: PostgreSQL 16. Cache and queue: Redis 7.
- Design tokens locked from `docs/01-design-system.md`: primary teal approx #0E9F8A, dark #0B7A6E, light bg #E6F7F3, ink #0F1E2E, muted #64748B, page bg #F8FAFB, border #E5E7EB, success green #16A34A. Copy into one CSS tokens file. No hard-coded colours outside it.
- Categories locked, 8: Cars and Vehicles, Real Estate, Jobs, Electronics and Mobile, Home and Furniture, Services, Fashion and Clothing, Free Stuff.
- Listing fields locked: title max 100, category, condition (New, Like New, Good, Fair, Very Good), price_cents or FREE, description, up to 10 photos JPG/PNG up to 10MB, location neighbourhood, city, state, phone, contact method, show phone flag.
- Map provider and verification rules: still open, see Section 9 in plans/01. Default for Phase 0: neighbourhood circle map, no exact address, verification by phone and email first, manual review for Verified badge.
- Seed catalog from the mockups.
- Auth, profile, categories.
- Phase 0 deliverable: Laravel scaffold in this repo, with migrations, models, seeders, Blade layout with tokens, routes in Section 4, Docker and Coolify docs, and passing tests. No code in `frontend/` or `backend/` folders.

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

## 10. Phase 0 build log - 2026-12-14

Stack locked by Amin: Laravel 12 monolith. Scaffold built in this workspace, not pushed to GitHub yet.

### What was added
- Laravel 12.77.0 skeleton, PHP 8.3, composer.json and composer.lock (370K), package.json and vite.config.js for Tailwind 4.
- `app/`: 11 models, 11 controllers (including AuthController with login, register, logout), StoreListingRequest, 3 policies, 4 services, 2 jobs, 1 notification, 4 Livewire components, 2 providers, 1 middleware, ExpireListings command.
- `routes/`: web.php with home, browse, listing, post, messages, profile, favourites, saved searches, report, admin; api.php with Sanctum routes for the future mobile app, same controllers; console.php and channels.php.
- `database/`: 8 migrations covering 11 tables plus cache, jobs, sessions; 3 factories; 4 seeders.
- `resources/`: design-tokens.css with all tokens in one place, app.css with header, cards, grids, bottom tab bar and mobile breakpoints, app.js, layouts, 5 components (listing-card, filter-sidebar, seller-card, safety-tips, bottom-nav), 15 pages, 4 Livewire views.
- `tests/`: 19 Pest tests (5 files), phpunit.xml with sqlite memory config.
- `docker/`: Dockerfile (php:8.3-apache, one container), apache.conf, docker-compose.yml (app + Postgres 16 + Redis 7 + worker), entrypoint.sh.
- `docs/coolify.md` and `docs/02-phase0-checklist.md`.

### What was verified - all run on this VM
- `php -l` passes on all PHP files in app, routes, database, tests.
- `composer validate` passes. `composer audit` reports no security vulnerability advisories.
- `composer install` downloaded 122 packages, then `laravel/reverb` and `mockery/mockery` were added (Reverb for chat, Mockery required by Laravel TestCase).
- `php artisan --version` reports Laravel Framework 12.77.0. `php artisan route:list` shows all web, api, Horizon, and Livewire routes.
- `php artisan migrate --seed` on SQLite: 8 migrations run, seeders create 9 categories (8 top level plus Bicycles and Cycling subcategory), 6 users, 12 listings. Verified by sqlite3 query.
- `php artisan test`: 19 passed, 45 assertions, 0 failed.
- No em dash character in any new file (grep scan of app, routes, database, resources, config, plans, docs, tests, docker).
- No `frontend/` or `backend/` folder. No separate React app. No separate Node API server.

### Bugs found and fixed during Phase 0
- config/app.php had an empty providers list, so no default Laravel providers were registered and artisan failed with "Target class [files] does not exist". Fixed by restoring ServiceProvider::defaultProviders() plus the two app providers.
- Broadcast default was reverb but laravel/reverb was not installed, so artisan failed with "Class Pusher\Pusher not found". Fixed by adding laravel/reverb to composer.json and installing it.
- Tests failed with "Class Mockery not found". Fixed by adding mockery/mockery to require-dev.
- Tests failed with "Route [login] not defined" (7 failures). Fixed by adding AuthController with real login, register, and logout routes instead of a Breeze placeholder.
- SearchService used Postgres-only `ilike`. Fixed to use LOWER() with LIKE, which works on both Postgres and SQLite.

### Cleanup after verification
- vendor/ (79M) deleted, .env deleted, database/database.sqlite deleted, storage/logs cleared. composer.lock kept. No vendor/, node_modules/, .env, or binary files in the new scaffold. The 11 JPGs in samples/ are pre-existing mockups, not part of this scaffold, and must stay out of the GitHub text push.

### Still open
- Map provider: not chosen. Listing detail shows a neighbourhood text card, no live map yet.
- Verification rules for Verified Seller: not locked. Seed data marks David Miller verified, rules are still to confirm (phone, email, ID, or manual review).
- Breeze / Fortify: not installed. Auth is a small AuthController with session login in Phase 0. Add Breeze or Fortify in Phase 1 if Amin wants password reset, email verification, and two-factor auth out of the box.
- Docker build and run: not run on this VM. Dockerfile and docker-compose.yml are written but not built.
- Live Postgres 16 migrate and seed: not run. Verified on SQLite only. Postgres is the production target.
- Live Reverb chat, Horizon dashboard, S3 photo storage: configured, not run live.
- Tailwind build (npm / Vite): not run. CSS is plain CSS with tokens, no build step needed for Phase 0.
- Mobile native app: not started. Web is responsive with a bottom tab bar on small screens, same routes.

---

## Phase 1 Build Log - Web MVP - 2026-12-14

Built on top of Phase 0 (commit 1d9ea0db). Do NOT push to GitHub yet. Leave
everything in the workspace for a single batched push later.

### Delivered
- Home: hero search (keyword, location Chicago IL, category), 8 category
  tiles with live counts from the database, Trending Listings, Featured Free
  Items, Recent Free Listings, Why ListIt, footer. Seed catalog used.
- Browse: keyword, category, price min/max, free only, distance 5/10/15/25
  miles, condition, seller type All/Private/Business/Verified, date posted
  24h/7d/anytime, sort Recommended/Newest/Price Low to High/Price High to
  Low, grid/list view, pagination, result count from the database, Clear
  Filters, save search and run saved search from Profile.
- Listing detail: gallery with thumbnails and cover, price or FREE, condition
  badge, category, posted time, views count, ID, description, specs table,
  neighbourhood location card (no exact address, no live map), seller card
  (Verified badge, rating, member since, responds within 1 hour), Chat with
  Seller, Show Phone Number (only if seller allows), Make an Offer, Save to
  Favorites, Share, Report Ad.
- Post wizard: 4 steps (Category and Title, Details and Photos, Location and
  Price, Publish review), title max 100 with character count, up to 10 photos
  JPG/PNG up to 10MB with cover selection and reorder/remove, phone, contact
  method, show phone flag, Save as Draft, Review, Publish. Draft first, then
  publish. Published listings appear in Browse, Home, My Listings. Drafts in
  Profile Drafts.
- Favourites and Saved Items: toggle from browse and detail, Saved Items tab,
  saved searches list, /favourites page.
- Profile: My Listings with Edit, Promote, Mark Sold, Publish Draft, Delete,
  Saved Items, Reviews, Account Stats from the database, Notifications,
  Safety and Verification, Help and Support, Terms.
- Admin light: admin-only /admin with categories, listings (flag/approve/
  featured), users, reports with review action, featured/trending control.
- Responsive: desktop header, mobile bottom tab bar (Home, Search, Post,
  Messages, Profile), same routes.
- Static pages /about, /safety, /help, /terms and /sitemap.xml.
- Livewire completed: SearchFilters, PostWizard, FavouriteButton, ChatBox
  (send message and send offer; live Reverb chat itself is Phase 2).
- New migration: contact_method, phone, phone_visible, is_featured on
  listings; seller_type on users. New seeders: ReviewSeeder, ChatSeeder.
- Throttles: login 20/min, post store/update 60/min, messages send 120/min,
  offer 30/min.

### Verified on this VM
- php artisan test: 52 passed, 194 assertions, 0 failed (was 19 passed, 45
  assertions in Phase 0). New test files: HomeTest, BrowseTest,
  ListingDetailTest, PostFlowTest, ProfileAdminTest, LivewireTest.
- php artisan migrate --seed on file SQLite: 9 categories, 6 users,
  12 listings, 6 chats, 6 messages, 2 reviews.
- php -l passes on all PHP files in app, routes, database, tests, config.
- No em dash character in any new or changed file.

### Bugs found and fixed by running the tests
- config/broadcasting.php default was reverb with a null key, so artisan
  failed with no .env. Default changed to null.
- Listing::conditionLabel() was declared both static and instance. Static
  helper renamed to labelForCondition().
- Phase 0 ListingTest assumed posting with action=publish sets status live
  immediately. Phase 1 flow is draft first, then publish from review.
- SearchService distance filter never filtered: miles bound as a float, and
  SQLite compares a number with a bound float string as text, and numbers
  sort before text, so every distance test passed. Fixed by casting miles
  to int.
- PhotoService::setCover left is_cover false on every photo: the model was
  fetched before the mass update, still held is_cover=true in memory, and
  Eloquent skipped the UPDATE as not dirty. Fixed with query-builder updates.
- Admin view had a duplicate @empty in the All Listings section. Fixed.

### Cleanup after verification
- vendor/ deleted, .env deleted, database/database.sqlite deleted,
  storage/logs cleared. composer.lock kept. No vendor/, node_modules/, .env,
  or binary files. The 11 JPGs in samples/ stay out of the GitHub text push.

### Still open after Phase 1
- Map provider not chosen, no live map, neighbourhood text card only.
- Verified Seller rules not locked.
- Breeze/Fortify not installed, small AuthController only.
- Docker build/run, live Postgres, live Reverb, Horizon, S3, Vite build, live
  HTTP smoke test: not run.
- Image thumbnails: ProcessPhoto uses the uploaded file as its own thumbnail.
  Add Intervention Image for real resized thumbnails.
- Full checklist: docs/04-phase1-checklist.md.

## Phase 2 - Chat and Trust - build log (2026-12-14)

### What was built
- Live chat: MessageSent event on private channel chat.{id} (Reverb), ChatBox
  Livewire with 5s poll, typing indicator (5s cache key), read receipts via
  buyer_read_at / seller_read_at, unread counts in header, bottom tab bar and
  Messages tabs (All / Buying / Selling), message search. Seed threads kept
  working: David Miller $160 offer, Sarah Jenkins sofa, Marcus Vance desk,
  Elena Rostova MacBook, Jordan Lee Civic, Amy Peterson guitar.
- Offers: create from listing detail or chat, accept / decline / counter /
  withdraw. Accepting reserves the listing; mark sold increments items_sold
  and refreshes verification.
- Report / block / safety: Report Ad and Report User, Block User (no messaging
  either way, listings hidden from each other in browse and detail), Safety
  Tips on listing detail and in chat. ScamCheck flags keyword patterns for
  human review and opens a Report; the message is still delivered, never
  auto-banned on keywords alone.
- Moderation queue in /admin: reports with open / reviewed / actioned and
  outcomes (no action, flag listing, remove listing, warn user, suspend user),
  flagged listings hidden from browse until approved, flagged messages list,
  verification requests, audit log of admin actions.
- Verified Seller rules locked: phone + email verified + member 30+ days +
  1 completed sale, OR manual admin review. verified_at is the cached badge.
  Profile verification page shows each check; admin approve/reject step.
- Notifications: database + mail via ListItNotification (new message, offer
  made/accepted/declined, report actioned, listing flagged/approved/removed).
  In-app list at /notifications, API at GET /api/notifications. Push is
  Phase 3; these records and the API are what the push sender will read.
- Photo upload: POST /api/listings/{id}/photos, Sanctum, owner only, JPG/PNG
  up to 10MB, max 10 photos, cover selection, S3-compatible disk with local
  fallback. Accepts one `photo` file (mobile) or a `photos` array.
- Thumbnails: Intervention Image 3, 400px wide, when a GD or Imagick driver
  exists; falls back to the uploaded file when no driver is available. GD is
  not installed on this VM, so real thumbnails need php8.3-gd on the host.
- Reviews: one per buyer/seller/listing, only after a sold listing with a
  chat. Seller rating average and count refresh from reviews. Public seller
  profile at /users/{user} shows reviews and a review form.
- Saved search alerts: publishing a live listing that matches a saved search
  creates a notification for that user.
- Mobile API now returns real JSON: GET /api/browse and GET /api/listing/{id}
  return JSON when Accept: application/json is sent; POST /api/post accepts
  the mobile category slug and field names and returns 201 JSON;
  POST /api/post/{id}/publish added. Mobile listings.ts now uploads photos
  through the endpoint and publishes through the API.
- .env.example recreated (it was missing from the workspace).

### Bugs found and fixed by running the tests
- ChatController index search used a top-level orWhereHas, so a message-text
  search could return chats belonging to other users. Wrapped in a where
  closure so the participant filter always applies.
- User::verified_at was not in $fillable, so VerificationService::refresh()
  reported success but the badge never persisted. Added verified_at and
  phone_verified_at to $fillable (also fixes suspend clearing the badge).
- Admin resolveReport required an outcome, breaking the Phase 1 test that
  posts without one. Outcome is now optional and defaults to no_action; a
  resolve with an outcome marks the report actioned (Phase 1 test updated
  from reviewed to actioned).
- ApiPhotoController only accepted a `photos` array, but the mobile client
  sends one `photo` file. It now accepts both.
- Review form on the public seller profile sent `comment`, but
  ReviewController validates `body`. Field renamed to `body`.
- Mobile post sent category_id as a slug and `showPhone` / `neighbourhood`
  field names the web request did not know. StoreListingRequest now maps the
  mobile slug (with aliases) to a category id and maps the mobile field names.
- Photo test used UploadedFile::fake()->image(), which needs GD. It now uses
  a real JPG from samples/.
- Typing test read isTyping from the typing user's side; isTyping is defined
  from the other party's side. Test fixed, implementation unchanged.

### Verification
- php artisan test: 65 passed, 252 assertions (was 52 passed / 194 in
  Phase 1). 13 new tests in tests/Feature/Phase2Test.php.
- php artisan migrate --seed on SQLite: 7 users, 12 listings, 6 chats,
  6 messages, 2 reviews. David Miller verified, admin user present, $160
  offer thread intact.
- php -l passes on all PHP files under app/, routes/, database/, tests/.
- Mobile npx tsc --noEmit: zero errors (install in /tmp, node_modules
  removed after; /tmp is a 512M tmpfs, so the old Phase 1 check copy had to
  be cleared first).
- Test-run warnings are only phpdotenv noting the missing .env file.

### Cleanup after verification
- vendor/ deleted, .env deleted, database/database.sqlite deleted,
  storage/logs cleared, /tmp mobile check copy removed. composer.lock kept.
  No vendor/, node_modules/, .env, or binary files. The 11 JPGs in samples/
  stay out of the GitHub text push.

### Still open after Phase 2
- Map provider not chosen, no live map, neighbourhood text card only.
- Breeze/Fortify not installed, small AuthController only.
- Docker build/run, live Postgres, live Reverb, Horizon, S3, Vite build, live
  HTTP smoke test: not run.
- Push notifications are Phase 3 (provider still open).
- Store accounts and bundle ids, app icons, EAS build: not done.
- Real thumbnails need GD or Imagick on the deploy host.
- Full checklist: docs/06-phase2-checklist.md.

## Phase 3 - Mobile Polish and Launch Prep - build log (2026-12-14)

### Responsive audit and polish
- CSS polish in `resources/css/theme.css`: skip link, visible focus
  states, empty states, loading states, error states, filter drawer
  (slide-in from the right on mobile, sidebar on desktop), sticky
  Call / Chat action bar on listing detail, gallery thumbnails,
  overflow guards (`overflow-x: hidden` on html/body, wrapping long
  titles and URLs).
- Browse filter sidebar collapses to a drawer with open/close buttons
  and a backdrop. Filter state is preserved through the GET form.
- Empty states added to home, browse, messages, profile, saved
  searches, and notifications, with a clear action for each.
- Bottom tab bar on mobile is `position: fixed` with body padding so
  content is never hidden under it. `safe-area-inset-bottom` used.
- Gallery on small screens uses the 4:3 thumb, with clickable
  thumbnails. Gallery main image switches without a reload.

### SEO
- `Listing::metaTitle()`, `metaDescription()`, `ogImageUrl()`,
  `jsonLd()` and `breadcrumbJsonLd()` in `app/Models/Listing.php`.
  All values come from the database, no invented counts.
- Layout head (`resources/views/layouts/app.blade.php`) now emits
  title, description, canonical, Open Graph, Twitter card, JSON-LD
  Product/Offer and BreadcrumbList.
- Sitemap `routes/web.php` `/sitemap.xml` now includes all live
  listings (lastmod from updated_at) and all categories, not just
  static pages. `HomeController::sitemap` was replaced by a route
  closure to keep the controller lean.
- `robots.txt` route added: allows all, disallows /admin, /login,
  /register, /messages, /profile, /favourites, /post, and points at
  the sitemap.
- Privacy page added at `/privacy` (`resources/views/pages/privacy.blade.php`,
  route in `routes/web.php`), linked from the footer next to Terms.

### Performance
- `HomeController` caches category counts (`home.categories`,
  5 minutes) and trending listings (`home.trending`, 5 minutes).
  The featured rail is cached for 2 minutes.
- `Listing::with(['category', 'user', 'coverPhoto'])` eager loaded
  on home and browse. Detail eager loads category, user, photos,
  and reviews.
- Browse and home use `thumb_url` (400px) from the card, not the
  full photo. `resources/views/components/listing-card.blade.php`
  uses `thumb_url ?? photo_url` with `loading="lazy"` and an alt
  attribute with the listing title.
- Cache headers: `Cache-Control: public, max-age=300` on the home
  page response, `max-age=600` on sitemap and robots.
- Performance checklist is section 5 of docs/08-launch-checklist.md.

### Push notifications - Expo Push (default)
- Provider decision: Expo Push is the default because the app is
  already Expo, it needs no server credentials for a first launch,
  and it works on both platforms from one endpoint. Firebase
  Cloud Messaging and OneSignal are the alternatives; both need
  server credentials (FCM service account key, or OneSignal REST
  key and app id) if Amin switches to them later.
- Server side: migration `2026_12_14_000008_phase3_push_tokens`
  (expo_push_tokens table), model `App\Models\ExpoPushToken`,
  service `App\Services\PushNotificationService`, queue job
  `App\Jobs\SendPushNotification`, controller
  `App\Http\Controllers\Api\PushTokenController`, routes
  `POST /api/push-tokens` and `DELETE /api/push-tokens`, both
  Sanctum auth and throttled at 10 per minute.
- A new message, offer, or saved-search alert sends a push through
  the Phase 2 notification records, via `NotificationService::notify`.
- Expo receipt handling: a `DeviceNotRegistered` receipt deletes the
  token so dead devices do not keep getting pushes.
- `EXPO_PUSH_ENABLED` in `config/services.php` and `.env.example`.
  Off by default; no push is sent while it is off.
- Mobile side: `mobile/src/api/push.ts` registers the Expo token
  (physical device only, signed-in user only), stores it in
  expo-secure-store, and handles a tap by opening the chat, the
  listing, or Messages. `mobile/src/navigation/deepLink.ts` bridges
  the state-based navigator. `App.tsx` wires registration and the
  response listener. `expo-notifications` ~0.28.0 and `expo-device`
  ~6.0.0 added to `mobile/package.json`.

### App icons and store prep
- SVG sources in `mobile/assets/`: `icon.svg` (1024x1024),
  `adaptive-icon.svg` (foreground, transparent background, safe
  area), `splash.svg`, `favicon.svg`, plus `mobile/assets/README.md`
  with export steps. No binary PNGs are committed.
- `mobile/app.json` updated: name ListIt, slug listit, version
  1.0.0, description, splash config, `expo-notifications` plugin.
  Bundle id `com.listit.app` is a placeholder; Amin must confirm it
  before the first submission (see docs/07-store-listing.md).
- Store listing drafts: docs/07-store-listing.md (name, tagline,
  description, keywords, categories, screenshot list, icon export,
  what Amin must supply).

### Launch checklist
- docs/08-launch-checklist.md: pre-launch checks, Coolify env,
  single-container deploy steps, smoke test, performance checklist,
  rollback plan, post-launch monitoring, still-open items.
- docs/coolify.md updated with EXPO_PUSH_ENABLED and the GD note.

### Accessibility and safety
- All listing-card and gallery images have alt text (the listing
  title). Form fields have labels in the post wizard and auth forms.
  Focus states use the brand colour with a 2px outline.
- Report and block flows are reachable from mobile: report button
  on the mobile listing detail screen, block from the chat thread
  header, both already backed by the Phase 2 API.

### Verification
- php artisan test: 77 passed, 303 assertions (was 65 passed / 252 in
  Phase 2). 12 new tests in tests/Feature/Phase3Test.php.
- php artisan migrate --seed on SQLite: 7 users, 12 listings, 6 chats,
  6 messages, 2 reviews, 9 categories, expo_push_tokens table created
  and empty. David Miller verified, admin user present, $160 offer
  thread intact.
- php -l passes on all PHP files under app/, routes/, database/, tests/.
- composer audit: no security vulnerability advisories found.
- Mobile npx tsc --noEmit: zero errors (install in /tmp, node_modules
  removed after; new deps expo-notifications ~0.28.0 and expo-device
  ~6.0.0 installed and typechecked fine).
- Two real bugs found by running the tests and fixed in this phase:
  tests failed with a BroadcastException because the .env created
  during verification set BROADCAST_CONNECTION=reverb while no Reverb
  server was running; phpunit.xml now pins BROADCAST_CONNECTION=null
  so tests never depend on a live broadcaster. The Phase 3 thumbnail
  test assumed seeded listings have photos; they do not, so the test
  now creates a cover photo and asserts the thumb URL is used and the
  full photo URL is not.

### Cleanup after verification
- vendor/ deleted, .env deleted, database/database.sqlite deleted,
  storage/logs cleared, /tmp mobile check copy removed. composer.lock
  kept. No vendor/, node_modules/, .env, or binary files. The 11
  JPGs in samples/ stay out of the GitHub text push.

### Still open after Phase 3
- Map provider not chosen, no live map, neighbourhood text card only.
- Breeze/Fortify not installed, small AuthController only.
- Docker build/run, live Postgres, live Reverb, Horizon, S3, Vite
  build, live HTTP smoke test: not run.
- Live push delivery not verified (needs a real device and
  EXPO_PUSH_ENABLED=true). Expo Push needs no credentials, but the
  first real push must be tested on a device.
- Store accounts, bundle id confirmation, PNG icon export,
  screenshots, EAS build: not done, Amin to supply.
- Real thumbnails need GD or Imagick on the deploy host.
- Full checklist: docs/08-launch-checklist.md.
