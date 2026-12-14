# ListIt - Mobile Plan

Status: Plan v1, 2026-12-14
Owner: Amin
Scope: one mobile app, built in parallel with Phase 1 web work. No GitHub push yet for the mobile app.

## 1. Decision - one app, not two

One Expo React Native app, not one app for buyers and one for sellers, and not separate iOS and Android codebases.

- One codebase in `mobile/`, TypeScript, React Native.
- One app serves buyers and sellers. The Messages tabs (Buying / Selling) and the Profile tabs (My Listings / Saved Items) are roles inside one app, not two apps.
- iOS and Android from the same code, with platform-specific config only in `app.json`.

## 2. Why Expo

- Expo SDK 52, managed workflow. No native Xcode / Android Studio setup to start, no native code to maintain in v1.
- `npx expo start` runs the app on a phone with Expo Go for review, and EAS Build produces store builds later.
- Built-in modules used in v1: `expo-secure-store` for the Sanctum token, `expo-image-picker` for listing photos, `expo-location` for the neighbourhood / distance display (permission only, no background tracking).
- If a native module is ever needed that Expo does not support, eject or move to a development build later. Do not eject in v1.

## 3. Stack

- React Native with Expo SDK 52, TypeScript (strict).
- Navigation: a small state-based navigator in `mobile/src/navigation/AppNavigator.tsx`, bottom tabs plus a stack. It matches React Navigation conventions, so moving to React Navigation later is mechanical. React Navigation is not a dependency in v1.
- State: a small React context (`AppContext`) over the API client, with local seed fallback. No Redux in v1.
- API: the Laravel Sanctum API in `routes/api.php` - `GET /api/browse`, `GET /api/listing/{id}`, `POST /api/post`, `GET /api/messages`, `POST /api/messages/{chat}`. Same controllers, same rules, same auth as the web. No second backend.
- Token: stored in `expo-secure-store` only. Never in plain AsyncStorage, never in a plain text file, never logged.
- Photos: picked on device with `expo-image-picker`, uploaded to the Laravel API, which stores them on S3-compatible storage. In v1 the picker stores local URIs and marks the upload as pending until the API accepts them - see Section 8.
- Design tokens: the same as the web in `docs/01-design-system.md` - primary teal #0E9F8A, dark #0B7A6E, ink #0F1E2E, muted #64748B, bg #F8FAFB, border #E5E7EB, success #16A34A. One tokens file, `mobile/src/theme.ts`. No hard-coded colours outside it.

## 4. Screens and navigation

Bottom tabs, on all main screens: Home, Search, Post (centre teal + button), Messages / Chat, Profile.

| Tab / screen | Source mockup | What it does |
|---|---|---|
| Home | `06-mobile-home.jpg` | ListIt header, Chicago IL, bell, search with camera / filter icons, banner, category row, Featured Free Items rail, Trending Near You 2-column grid |
| Search | `08-mobile-search.jpg` | Search Mountain bike, Chicago Within 15 miles, List / Map view toggle, result count, sort, filter chips, list cards with distance in miles, condition badge, heart |
| Listing Detail | `07-mobile-listing-detail.jpg` | Photo 1/4, title, $180, Like New badge, seller card, Key Details chips, neighbourhood map card, Safety Tips, sticky Call / Chat bar |
| Post | `09-mobile-post-free-listing.jpg` | Step 1 of 3, photos up to 10 with Main marked, title 42/100, category, condition, description, price, Mark as FREE toggle, location, phone, show phone toggle, Next: Review and Post |
| Post Review | Post step 2-3 | Review the listing as it will appear, then Publish. Published listings appear in Browse, Home, and My Listings. Drafts appear in Profile Drafts. |
| Messages | `10-mobile-messages.jpg` | Tabs All Chats / Buying 2 / Selling 1, search messages, 6 threads from the mockups |
| Chat Thread | Messages thread | Messages for one listing, working message input, offer line. Sending stores the message locally and posts to the API when online. |
| Profile | `11-mobile-profile.jpg` | David Miller, Verified, 4.9 (24 reviews), 32 Items Sold, 100% Response Rate, stats 3 Active / 14 Saved / 2 Drafts, tabs My Listings / Saved Items / Reviews, menu rows |

Deep links (later, with the store build): `listit://listing/{id}`, `listit://messages/{chat}`.

## 5. Data - seed catalog, same as web

The app uses the same seed catalog as the web, not invented listings:

- Trek Marlin 5 Mountain Bike, $180, Like New, Lincoln Park, Chicago (3.2 mi), David Miller, Verified 4.9 (24 reviews), 21-speed Shimano, hydraulic disc brakes, 29-inch wheels, medium frame.
- Office Desk and Chair, FREE, Wicker Park, Good condition.
- MacBook Air M1, $450, Loop, Chicago, 8GB RAM.
- 2012 Honda Civic, $5,200, Evanston, IL, 120k miles.
- Leather Sofa / Comfy Fabric Sofa, FREE, Logan Square.
- Acoustic Guitar, $90, Lakeview.
- Apartment Studio, $1,250/mo, Gold Coast.
- Wooden Dining Table, $50, Lincolnwood, IL.
- Mountain bikes: Specialized 24 inch Youth, FREE, Lakeview (4.1 mi); Giant Boulder 21-speed, $120, Good, Wicker Park (2.8 mi); Trek 820 Vintage, $90, Fair, Logan Square (5.0 mi); Diamondback 26 inch, $150, Very Good, Evanston (12 mi).
- Message threads: David Miller ($160 offer on the bike), Sarah Jenkins (sofa), Marcus Vance (desk), Elena Rostova (MacBook), Jordan Lee (Civic test drive), Amy Peterson (guitar).

Result counts in the mockups (148 mountain bikes, 1,248 results) are placeholder totals. Real counts come from the API or, in seed mode, from the seed catalog.

## 6. API use and offline behaviour

- API base URL comes from `EXPO_PUBLIC_API_URL` (see `mobile/.env.example`). Default in dev is the local Laravel server. No hard-coded production URL in code.
- On launch the app tries the API. If the API is not reachable, it runs on the local seed data in `mobile/src/data/seed.ts` and shows a small "Offline - seed data" note on Home. That is seed fallback, not live data, and it is labelled as such in the app and in `docs/05-mobile-app.md`.
- Favourites, posted listings, and sent messages are stored locally first and then synced to the API when it is reachable. A posted listing is never lost because the API was down: it stays in My Listings as a draft / pending item.
- No background location tracking. Distance is computed from the device location only when the user opens Search, with permission, and no location is sent to the server. The server ranks by neighbourhood; the phone only displays the distance.
- Chat is polling in v1 (refresh on open, and on send). Live Reverb / push is Phase 2 - see Section 8.

## 7. What is in v1, and what is not

In v1:
- All 8 screens above, with the mockup layouts, bottom tab bar, search and filters, favourites, post with review, messages with working input, profile with tabs.
- Seed fallback so the screens can be reviewed without a running server.
- Secure token storage, API client with error handling.

Not in v1:
- Push notifications (needs a provider and store accounts).
- Store submission (needs Apple Developer and Google Play accounts, bundle ids).
- Live map (neighbourhood card only, same as web v1).
- Photo upload to S3 (picker works, upload is queued until the API photo endpoint is live - the Phase 1 web agent owns the Laravel side).
- Payments, delivery, in-app purchase.

## 8. Open decisions for Amin

- Push provider: Expo Push, Firebase Cloud Messaging, or OneSignal. Expo Push is the simplest with Expo, but it needs a project id.
- Store accounts: Apple Developer account and Google Play account, bundle ids (`com.listit.app` is the placeholder in `app.json`, change it before submission).
- Live map: react-native-maps with Google Maps, or MapLibre, or keep the neighbourhood card.
- Photo upload endpoint: the Laravel API needs a `POST /api/listings/{id}/photos` endpoint - the Phase 1 web agent owns this, the mobile app queues uploads until it exists.
- Verified Seller rules: same open decision as the web (phone, email, ID, manual review).

## 9. Build order

1. Plan (this file) and docs (`docs/05-mobile-app.md`).
2. Scaffold: Expo app, navigation, theme, seed data, API client, context.
3. Screens in order: Home, Search, Listing Detail, Post, Messages, Profile.
4. Typecheck the shared code, fix what it finds.
5. Review on a phone with Expo Go (needs Amin or a device - not done in this sandbox).
6. Store submission, only after the API is live and push is decided.
