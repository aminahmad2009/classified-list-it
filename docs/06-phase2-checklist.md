# ListIt Phase 2 - Chat and Trust - Checklist

## Verified Seller rules (locked)

A seller shows the Verified badge only when one of these passes:

- Auto: phone verified + email verified + member for at least 30 days + at least 1 completed sale.
- Manual: an admin approved a manual verification review.

`verified_at` on the user is the cached badge. `VerificationService::refresh()` sets it
when the rules pass and clears it when they stop passing and there is no manual approval.
Suspending a user clears the badge. See `app/Services/VerificationService.php` and
`docs/02-data-model.md` (add the rules there if the data model doc is revised).

## What was built

- Live chat: Reverb broadcast on `chat.{id}` (`MessageSent` event), ChatBox Livewire with
  5-second poll, typing indicator (5-second cache key), read receipts via
  `buyer_read_at` / `seller_read_at`, unread counts in the header, bottom tab bar and
  Messages tabs (All / Buying / Selling), message search.
- Offers: create from listing detail or chat, accept / decline / counter / withdraw.
  Accepting reserves the listing (`reserved` + `reserved_at`); the seller marks it sold
  from the post flow, which increments `items_sold` and refreshes verification.
- Report / block / safety: Report Ad and Report User with reason, Block User (blocked
  users cannot message each other, their listings are hidden from each other in browse
  and listing detail), Safety Tips on listing detail and in chat.
- Scam check: keyword patterns flag a message for human review and create an open
  Report. The message is still delivered. Keywords never auto-ban.
- Moderation queue in `/admin`: reports with open / reviewed / actioned, outcomes
  (no action, flag listing, remove listing, warn user, suspend user), flagged listings
  hidden from browse until approved, flagged messages list, verification requests,
  audit log of every admin action.
- Notifications: database + mail via `ListItNotification` for new message, offer
  made / accepted / declined, report actioned, listing flagged / approved / removed.
  In-app list at `/notifications` with read / unread. API at `GET /api/notifications`.
  Push notifications are Phase 3: these records and the API are what the push sender
  will read from later.
- Photo upload: `POST /api/listings/{id}/photos`, Sanctum, owner only, JPG/PNG up to
  10MB, max 10 photos per listing, cover selection, S3-compatible disk with local
  fallback in dev. Mobile `uploadPhoto` / `uploadPhotos` use it.
- Thumbnails: Intervention Image 3, 400px wide, when a GD or Imagick driver exists.
  GD is not installed on this VM, so thumbnails fall back to the uploaded file there.
  Install `php8.3-gd` on the deploy host to get real thumbnails.
- Reviews: one review per buyer / seller / listing, only after a sold listing with a
  chat. Seller rating average and count refresh from reviews. Shown on the public
  seller profile at `/users/{user}`.
- Saved search alerts: publishing a live listing that matches a saved search creates
  a notification for that user (query, category, price, free-only, condition).

## API added (all in the same Laravel app, no second backend)

- `GET /api/browse`, `GET /api/listing/{id}` - now return JSON when the request asks
  for it (mobile client sends `Accept: application/json`).
- `POST /api/post` - accepts the mobile category slug and field names, returns 201 JSON.
- `POST /api/post/{listing}/publish`, `POST /api/listings/{listing}/photos`.
- `GET /api/messages`, `GET /api/messages/{chat}`, `POST /api/messages/{chat}`,
  `POST /api/messages/{chat}/typing`.
- `POST /api/offers/{offer}/accept|decline|counter|withdraw`.
- `GET /api/notifications`.

## Verification status

- `php artisan test`: 65 passed, 252 assertions (was 52 passed / 194 assertions in
  Phase 1). 13 new Phase 2 tests in `tests/Feature/Phase2Test.php`.
- `php artisan migrate --seed` on SQLite: 7 users, 12 listings, 6 chats, 6 messages,
  2 reviews. David Miller verified, admin user present, $160 offer thread intact.
- `php -l` passes on all PHP files under app/, routes/, database/, tests/.
- Mobile `npx tsc --noEmit`: zero errors (install in /tmp, node_modules removed after).
- Warnings in the test run are only phpdotenv noting the missing `.env` file.
- Not verified: Docker build/run, live Postgres, live Reverb server, live S3,
  Vite build, live HTTP smoke test, expo start on a device, EAS build, push.

## Open decisions (carried from Phase 1, still open)

- Map provider for listing detail and browse.
- Breeze / Fortify not installed; the small AuthController is still in place.
- Push provider for Phase 3 notifications.
- Store accounts and bundle ids for the mobile app (placeholder `com.listit.app`).
- App icons not yet added (referenced in `mobile/app.json` but not in the repo).
- GD / Imagick on the deploy host for real thumbnails.
- Live Reverb / Horizon / S3 need a real deploy to verify.
