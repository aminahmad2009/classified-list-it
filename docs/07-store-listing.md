# ListIt - Store Listing Drafts

Status: Draft, Phase 3. Nothing here has been submitted to any store.
Do not invent store accounts, bundle ids, or credentials.

## App identity

- App name: ListIt
- Tagline: Buy, Sell and Find Anything for Free
- Subtitle (iOS, 30 characters max): Free Classifieds and Listings
- Bundle id (placeholder, Amin must confirm before the first submission): `com.listit.app`
- iOS bundle id: `com.listit.app`
- Android package: `com.listit.app`
- Version for the first store release: 1.0.0, in `mobile/app.json`
- Scheme / deep link: `listit://`
- Privacy policy URL: the production domain plus `/privacy`
- Terms URL: the production domain plus `/terms`

Warning: confirm the bundle id before the first submission. Changing
it later means a new app listing, and existing users cannot update to
it. Do not pick a bundle id that belongs to another app.

## Description (App Store and Google Play)

ListIt is the fastest, simplest way to list and discover local
classifieds. Post 100% free ads in 30 seconds, browse cars, homes,
jobs, electronics, furniture, services, fashion, and free stuff near
you, and chat with sellers in the app.

- 100% free to post, no commission
- Local and trusted: verified sellers, safety tips on every listing
- Quick messaging with offers, read receipts, and chat
- Save favourites and saved searches, and get alerts when a matching
  listing appears
- Post from your phone in 3 steps: photos, details, location and price

Listings are always 100% free. Meet in a public, well-lit place and
inspect the item before paying.

## Keywords (App Store, 100 characters max)

free classifieds,buy sell,local ads,free stuff,cars,jobs,furniture

## Categories

- iOS: Shopping
- Android: Shopping

## Screenshots to take (from the mockups in samples/)

Take these on a real device before submission, in both phone sizes
the stores ask for. The mockups are the layout reference, not the
screenshots themselves.

1. Mobile home - banner, categories, Featured Free Items, Trending Near You
2. Mobile search - Mountain bike results with distance and condition
3. Mobile listing detail - Trek Marlin 5, seller card, Call and Chat bar
4. Mobile post - Step 1 of 3, photos, price, location
5. Mobile messages - All / Buying / Selling threads
6. Mobile profile - stats, My Listings, Saved Items

## App icons

Sources are SVG files in `mobile/assets/`, with export notes in
`mobile/assets/README.md`. Export PNGs before an EAS build:

- `icon.png` - 1024x1024, from `icon.svg`
- `adaptive-icon.png` - 1024x1024 foreground, from `adaptive-icon.svg`
- `splash.png` - from `splash.svg`
- `favicon.png` - 64x64, from `favicon.svg`

Do not commit PNGs through the Muse GitHub connector. Push them from
a local git checkout, or upload them through the GitHub web upload,
the same way as the JPGs in `samples/`.

## What Amin must supply before submission

- Apple Developer account and Google Play account (not created yet)
- Confirmed bundle id / package name
- Exported PNG icons and splash, and real device screenshots
- Production domain for the privacy policy and terms links
- EXPO_PUSH_ENABLED=true on the server if push notifications are
  wanted at launch, otherwise leave push off for the first release
