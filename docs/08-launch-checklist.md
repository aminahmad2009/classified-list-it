# ListIt - Launch Checklist

Status: Phase 3. This is the checklist for a staging deploy first,
then production. Nothing here is deployed yet.

## 1. Pre-launch checks

- [ ] `php artisan test` passes on the deploy branch (Phase 2: 65 passed / 252 assertions, Phase 3 adds more)
- [ ] `php artisan migrate --seed` runs on a fresh database
- [ ] `composer audit` reports no advisories
- [ ] `php -l` passes on all PHP files
- [ ] `npx tsc --noEmit` passes in `mobile/`
- [ ] No `.env`, `vendor/`, `node_modules/`, or sqlite file is committed
- [ ] No secret is committed anywhere. Rotate any key that was ever committed.
- [ ] Design tokens are in one file, `resources/css/design-tokens.css`, with no hard-coded colours outside it
- [ ] Sitemap at `/sitemap.xml` lists live listings and categories, robots at `/robots.txt` points at it
- [ ] Privacy page at `/privacy` and Terms at `/terms` load

## 2. Environment (Coolify, set in the dashboard, never commit)

- [ ] APP_KEY generated, APP_ENV=production, APP_DEBUG=false, APP_URL set to the production domain
- [ ] Postgres 16 linked, DB_* from the linked service
- [ ] Redis 7 linked, CACHE_STORE=redis, QUEUE_CONNECTION=redis, SESSION_DRIVER=redis
- [ ] FILESYSTEM_DISK=s3 in production, with AWS_* / S3-compatible keys and bucket
- [ ] REVERB_APP_ID / KEY / SECRET set, Reverb running
- [ ] MAIL_* set, MAIL_FROM_ADDRESS set, test mail sends
- [ ] EXPO_PUSH_ENABLED=true only when push is wanted; false for the first release is fine
- [ ] GD or Imagick installed on the deploy host (php8.3-gd), so thumbnails are real 400px images instead of the uploaded file

## 3. Coolify deploy - single container

See `docs/coolify.md` for the full steps. Summary:

- [ ] Source: GitHub repo `aminahmad2009/classified-list-it`, branch `main`
- [ ] Build type: Dockerfile, path `docker/Dockerfile`, port 80
- [ ] One service only. No second service for a frontend.
- [ ] Deploy commands, in order: `php artisan migrate --force`, `php artisan storage:link`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`
- [ ] Queue worker running in the same stack: `php artisan horizon` (preferred) or `php artisan queue:work --tries=3`
- [ ] Staging first: deploy to a staging domain, run the smoke test below, then promote the same image to production

## 4. Smoke test after each deploy

- [ ] Home loads, hero search works, category counts match the database
- [ ] Browse filters, sort, grid/list, pagination work
- [ ] Listing detail loads with gallery, seller card, safety tips, JSON-LD in the page source
- [ ] Post a listing as a test user, publish it, see it in Browse and My Listings, then delete it
- [ ] Send a chat message, see it in Messages, check the notification
- [ ] Make an offer, accept it, check the listing is reserved
- [ ] Report a listing, check it appears in the admin moderation queue
- [ ] Favourite a listing, check Saved Items
- [ ] Check the app at phone width: no horizontal overflow, bottom tab bar works, filter drawer opens, sticky Call / Chat bar shows on detail

## 5. Performance checklist

- [ ] Pagination everywhere (browse 24 per page, messages 20, notifications 20)
- [ ] Eager loading on listing queries (`with(['category', 'user', 'coverPhoto'])`), no N+1 on home, browse, or detail
- [ ] Browse and home use thumbnail URLs (`thumb_url`), not full photos
- [ ] Category counts and trending listings cached for 5 minutes (`home.categories`, `home.trending`)
- [ ] Images have `loading="lazy"` on cards, `width`/`height` behaviour via CSS aspect ratio on the gallery
- [ ] Cache headers: static assets are served with long cache times by the web server, HTML is not cached
- [ ] Queue worker is running, so photo thumbnails and notifications do not block requests
- [ ] Check the slow query log after the first week of real traffic

## 6. Rollback plan

- [ ] Every deploy is one GitHub commit on `main`, so rollback is: deploy the previous commit in Coolify
- [ ] Migrations are additive where possible. A migration that drops a column needs its own deploy and a backup first
- [ ] Database backup before the first production deploy, and a daily backup after that
- [ ] If a deploy fails the smoke test, roll back the image first and investigate second

## 7. Post-launch monitoring

- [ ] Logs: check `storage/logs/laravel.log` daily for the first week, then set up a log watcher
- [ ] Queue: check Horizon for failed jobs (photo processing, notifications, push)
- [ ] Moderation: check the admin queue daily for reports and flagged listings
- [ ] Signups, listings posted, chats started, and offers made, counted weekly from the database

## 8. Still open (Amin to decide)

- Map provider: detail shows a neighbourhood text card only, no live map yet
- Breeze / Fortify: not installed, small AuthController only. Add in a later phase if password reset, email verification, and 2FA are wanted out of the box
- GD / Imagick on the deploy host (see section 2)
- Store accounts and bundle id: `com.listit.app` is a placeholder, see `docs/07-store-listing.md`
- Push provider credentials: Expo Push needs none, but Firebase and OneSignal would need server credentials if Amin switches to them
- App icons: SVG sources exist in `mobile/assets/`, PNGs must be exported before an EAS build
- Launch market: Chicago, IL only at launch, then expand
