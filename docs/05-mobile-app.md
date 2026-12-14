# ListIt - Mobile App

Status: v1 scaffold, 2026-12-14. Built in parallel with Phase 1 web work.
Plan: `plans/03-mobile-plan.md`. Code: `mobile/`.

## Stack

- One Expo React Native app, SDK 52, TypeScript strict.
- Navigation: a small state-based navigator in `mobile/src/navigation/AppNavigator.tsx` (tabs plus stack). It matches React Navigation conventions, so moving to React Navigation later is mechanical.
- State: React context in `mobile/src/store/AppContext.tsx`. No Redux in v1.
- API: Laravel Sanctum API in `routes/api.php`. Token in `expo-secure-store` only.
- Design tokens: `mobile/src/theme.ts`, same as the web - teal #0E9F8A, dark #0B7A6E, ink #0F1E2E, muted #64748B, bg #F8FAFB, border #E5E7EB, success #16A34A.

## Setup

```sh
cd mobile
npm install
cp .env.example .env
npx expo start
```

Set `EXPO_PUBLIC_API_URL` in `.env` to your Laravel server. On a real phone use your machine IP, not localhost, because localhost is the phone itself. Example: `http://192.168.1.10:8000`.

Scan the QR code with Expo Go. If the API is not running, the app runs on local seed data and shows "Offline - seed data" on Home. That is seed fallback, not live data.

## Screens

- Home: header, Chicago IL, search, banner, category row, Featured Free Items rail, Trending Near You grid.
- Search: query, distance, List / Map view, sort, filter chips, list cards with distance, condition badge, heart.
- Listing Detail: photo 1/4 with tap to advance, price, condition badge, seller card, Key Details chips, neighbourhood card, Safety Tips, sticky Call / Chat bar.
- Post: Step 1 of 3, photos up to 10 with Main marked, title 42/100, category, condition, description, price, Mark as FREE toggle, location, phone, show phone toggle, Next: Review and Post.
- Post Review: review as it will appear, then Publish. Published listings appear in Browse, Home, and My Listings locally, and are posted to the API when it is reachable.
- Messages: All Chats / Buying 2 / Selling 1, search, 6 threads from the mockups.
- Chat Thread: messages for one listing, working input. Sending stores locally and tops the Messages list.
- Profile: David Miller, Verified, 4.9, stats, tabs My Listings / Saved Items / Reviews, menu rows.

Bottom tab bar on all main screens: Home, Search, Post (centre teal +), Messages / Chat, Profile.

## API mapping

| App action | API | Notes |
|---|---|---|
| Browse / search | `GET /api/browse?q=&category=&min_price=&max_price=&free_only=&distance=&condition=&sort=` | Same controllers as web |
| Listing detail | `GET /api/listing/{id}` | |
| Post a listing | `POST /api/post` | Photo upload queued until the photo endpoint exists |
| Messages list | `GET /api/messages` | |
| Send a message | `POST /api/messages/{chat}` | Local copy is stored first, so a message is never lost |

The Laravel API in `routes/api.php` has browse, listing, post, messages, and photo upload (`POST /api/listings/{id}/photos`, added in Phase 2). Favourites, saved searches, and profile are still local-only in the app in v1 and sync what the API supports.

## Push notifications (Phase 3)

- Provider: Expo Push, the default. No server credential is needed.
  Firebase and OneSignal are the alternatives if Amin switches later.
- Server side: `POST /api/push-tokens` and `DELETE /api/push-tokens`,
  Sanctum auth, throttled. The server sends a push when a new message,
  offer, or saved-search alert creates a notification, only when
  `EXPO_PUSH_ENABLED=true`.
- Mobile side: `mobile/src/api/push.ts` registers the Expo token on
  launch (physical device and signed-in user only), stores it in
  expo-secure-store, and a tap opens the chat, the listing, or
  Messages through `mobile/src/navigation/deepLink.ts`.
- Live delivery is not verified yet: it needs a real device and
  `EXPO_PUSH_ENABLED=true` on the server. Simulators cannot receive
  pushes.

## What is not yet done

- Store accounts: no Apple Developer or Google Play account yet. Bundle ids in `app.json` are placeholders: `com.listit.app`. Change them before submission.
- App icons: SVG sources are in `mobile/assets/` (Phase 3). Export PNGs from them before an EAS build - see `mobile/assets/README.md`. No binary PNGs are committed on purpose.
- Live map: neighbourhood card only, no live map. Map provider is still open (react-native-maps, MapLibre, or keep the card).
- Live testing: no run on a real device, no Expo Go review, no store submission. Typecheck was attempted in the sandbox - see below.

## Verification

- TypeScript: `npx tsc --noEmit` in `mobile/` passed with zero errors on 2026-12-14. Note the sandbox quirk: `npm install` inside the workspace failed with EPERM on chown (a known sandbox limit), but the same install worked in `/tmp`, and the typecheck was run with those dependencies copied in, then the copied `node_modules/` was deleted. No `node_modules/` or `package-lock.json` is left in `mobile/`. Run `npm install` then `npx tsc --noEmit` again on a normal machine before a device review.
- Navigation: the app uses a small state-based navigator (`src/navigation/AppNavigator.tsx`), not React Navigation. The package list does not include React Navigation for that reason.
- Not verified: `npx expo start` on a device, Expo Go review, EAS build, App Store / Play submission, live API against a running Laravel server, live push delivery.

## Open decisions for Amin

- Store accounts and bundle ids.
- Live map provider.
- Verified Seller rules (same open decision as the web).
