# ListIt - Free Classifieds and Listings - Project Plan v2

Status: Plan v2, 2026-12-14
Owner: Amin
Repo: aminahmad2009/classified-list-it, branch main, public, empty at creation
Rule from Amin: Do not create separate frontend and backend. One codebase, one deployment.

## 1. Vision

Free to post, free to browse. Local first, trust first, simple posting.

- Buy, sell and find anything for free, in your neighbourhood.
- Post 100% free ads in 30 seconds.
- No commission, local and trusted, quick messaging.

## 2. Screens in the mockups - 11 total

See `samples/README.md` for the full inventory, and `docs/02-screens.md` for fields and behaviour.

Web, 5 screens:
1. Overview board (also shows mobile)
2. Homepage
3. Browse / Search results
4. Listing detail
5. Post a free listing

Mobile, 6 screens:
6. Home
7. Listing detail
8. Search
9. Post a free listing
10. Messages
11. Profile

## 3. Categories - canonical 8

From the web homepage, use these 8 everywhere, web and mobile:
1. Cars and Vehicles
2. Real Estate (also called Properties in some mockups)
3. Jobs
4. Electronics and Mobile
5. Home and Furniture (also called Home and Garden in browse filters)
6. Services
7. Fashion and Clothing
8. Free Stuff

Subcategories to confirm in Phase 0. Bicycles and Cycling / Bicycles and Sports is a subcategory under Electronics and Mobile in the mockups, or under Sports. Keep it as a subcategory, do not make it a top category.

## 4. Core flows

1. Browse: home, categories, trending, recent, search, filters, sort, grid / list view.
2. Listing detail: gallery, price, condition, specs, location, seller, chat, call, offer, favourite, share, report.
3. Post: 4 steps on web, 3 steps on mobile, same fields. Photos up to 10, JPG / PNG up to 10MB each, title max 100 characters, price or FREE, description, location, phone, contact method. Save as draft, review, publish.
4. Chat: threads linked to a listing, All / Buying / Selling tabs, search messages, unread count, offer in chat.
5. Profile: My Listings, Saved Items, Reviews, account stats, notifications, safety and verification, help, terms.

## 5. Scope - v1

### In scope
- Auth and profile, with verified seller badge rules to confirm.
- Categories and listings, with states Draft, Live, Sold / Closed, Expired, Flagged.
- Search and filters: keyword, category, price range, free only, distance, condition, seller type, date posted, sort.
- Listing detail, seller card, safety tips, report.
- Post flow with photo upload, draft, review, publish, edit, promote, mark sold, delete.
- Chat with offer, favourites, saved searches.
- Admin light: categories, listings, users, reports, featured / trending control.
- Responsive web: desktop header, mobile bottom tab bar (Home, Search, Post, Messages, Profile).

### Out of scope for v1
- Payments, escrow, delivery, shipping.
- Paid featured / boost, subscriptions, business accounts.
- Jobs apply flow beyond contact, property booking, car finance.
- Multi-language, multi-currency. Launch is Chicago, IL, USD, English.

## 6. Data in the mockups - seed catalog

Use the mockup listings as seed data, not invented listings:
- Trek Marlin 5 Mountain Bike, $180, Like New, Lincoln Park, Chicago, David Miller, Verified Seller 4.9 (24 reviews), Member since 2022, Views 142, ID #849201, Posted 3 hours ago.
- Office Desk and Chair, FREE, Wicker Park, Good condition.
- MacBook Air M1, $450, Loop, Chicago, 8GB RAM.
- 2012 Honda Civic, $5,200, Evanston, IL, 120k miles.
- Leather Sofa Couch / Comfy Fabric Sofa, FREE, Logan Square.
- Acoustic Guitar, $90, Lakeview.
- Apartment Studio, $1,250/mo, Gold Coast.
- Wooden Dining Table, $50, Lincolnwood, IL.
- Mountain bikes in mobile search: Specialized 24 inch Youth FREE, Giant Boulder $120 Good, Trek 820 Vintage $90 Fair, Diamondback 26 inch $150 Very Good.
- Message threads: David Miller, Sarah Jenkins, Marcus Vance, Elena Rostova, Jordan Lee, Amy Peterson. See `samples/README.md`.

Result counts in the mockups (1,248 results, 148 mountain bikes) are placeholder totals. Real counts come from the real catalog.

## 7. Trust and safety

- Verified Seller badge, with rules to confirm in Phase 0: phone, email, ID, or manual review.
- Safety tips on every detail page: meet in a public, well-lit place, inspect before paying, never wire funds or pay in advance, bring a friend if possible.
- Report listing, report user, block user, admin review queue.
- Location shown as neighbourhood with an approximate circle on the map, not an exact home address.

## 8. Phases

- Phase 0 - Design lock and single-codebase setup. Lock tokens, categories, fields, stack. See `plans/02-build-plan-single-codebase.md`.
- Phase 1 - Web MVP in the single codebase: home, browse, detail, post, auth, profile, favourites.
- Phase 2 - Chat, messages, saved searches, notifications.
- Phase 3 - Mobile polish in the same web app (responsive, bottom tab bar), then a native Expo app only if Amin wants it, sharing the same server.
- Phase 4 - Trust, moderation, SEO for listing pages, launch.

## 9. Open decisions for Amin

1. Stack: Laravel monolith (recommended, see build plan) or Next.js monolith.
2. Launch market: Chicago / US only at launch, or wider.
3. Verification: what makes a seller Verified.
4. Monetisation later: featured / boost, or stay 100% free.
5. Mobile native app: responsive web first, Expo app in Phase 3, or Expo from the start.
6. Hosting: Coolify single service, or other.
7. Photo storage: S3-compatible, local disk in dev, or other.
8. Map provider: OpenStreetMap, Google Maps, or a static neighbourhood card with no live map in v1.

## 10. What is already built

A working prototype was built in Muse on 2026-12-14 (slug `listit`) from the same mockups, for preview and testing. It is not the production code. This repo is where the production single-codebase build lives.
