# ListIt Phase 1 Checklist - Web MVP

Date: 2026-12-14. Built on top of the Phase 0 scaffold (commit 1d9ea0db).
Do NOT push to GitHub yet. Leave everything in the workspace for a single
batched push later, together with the mobile app work in mobile/.

## Scope delivered

### 1. Home
- Hero search: keyword, location (Chicago, IL), category.
- 8 category tiles with live counts from the database, including subcategories.
- Trending Listings (most viewed live listings), Featured Free Items
  (featured free listings, with a fallback to any free listings if none are
  featured), Recent Free Listings, Why ListIt section, footer with links to
  About, Safety, Help, Terms.
- Uses the seed catalog: Trek Marlin 5, Office Desk and Chair, MacBook Air M1,
  2012 Honda Civic, Leather Sofa Couch, Acoustic Guitar, Apartment Studio,
  Wooden Dining Table, plus the 5 mountain bikes from the mobile search mockup.

### 2. Browse
- Keyword search, category filter (top level and subcategory), price range
  min/max, Show Free Items Only, distance within 5/10/15/25 miles of Chicago
  centre (41.8781, -87.6298), condition filter, seller type All / Private /
  Business / Verified, date posted Last 24h / Last 7 days / Anytime.
- Sort: Recommended (featured first, then views, then newest), Newest,
  Price Low to High, Price High to Low.
- Grid View and List View toggle, pagination (24 per page), result count from
  the database (never the mockup placeholder 1,248), Clear Filters, save a
  search, run a saved search from Profile.
- Livewire SearchFilters component drives the filter sidebar and redirects to
  browse with the filters as query parameters.

### 3. Listing detail
- Photo gallery with thumbnails and cover photo, price or FREE, condition
  badge, category, posted time, views count (increments on view), listing ID,
  description, specifications table (brand, model, year, mileage where seeded),
  neighbourhood location card (no exact address, no live map yet).
- Seller card in the David Miller style: Verified badge, rating, member since,
  responds within 1 hour, seller type, contact method.
- Chat with Seller (opens a thread, first message can be sent), Show Phone
  Number (only if the seller allows it), Make an Offer (creates a thread with
  an offer message), Save to Favorites, Share (copy link), Report Ad.

### 4. Post wizard
- Web 4 steps: Category and Title, Details and Photos, Location and Price,
  Publish (review). Same fields on mobile (same routes, responsive layout).
- Title max 100 with character count, category, condition, price in dollars
  or Mark as FREE, description, up to 10 photos JPG/PNG up to 10MB each with
  cover selection and reorder/remove, location neighbourhood, phone, contact
  method (chat only / chat and phone / phone only), show phone flag.
- Save as Draft, Review step, Publish. New listings are always drafts first
  and go live only from the review step or Profile.
- Published listings appear in Browse, Home, and My Listings. Drafts appear
  in Profile Drafts.
- Livewire PostWizard component is the full wizard, with per-step validation.

### 5. Favourites and Saved Items
- Favourite/unfavourite from browse cards and listing detail (Livewire
  FavouriteButton), Saved Items tab in Profile, saved searches list in
  Profile, /favourites page.

### 6. Profile
- My Listings with Edit, Promote, Mark Sold, Publish Draft, Delete.
- Saved Items, Reviews, Account Stats (Active Listings, Saved/Favorites,
  Drafts counts from the database), Notifications note, Safety and
  Verification, Help and Support, Terms.

### 7. Admin light
- Admin-only /admin: categories list with counts, listings list with
  flag / approve / featured toggle, users list, reports list with review
  action, featured/trending control (toggle featured on a listing).

### 8. Responsive
- Desktop header, mobile bottom tab bar (Home, Search, Post, Messages,
  Profile), no phone-width overflow, same routes on all sizes.

### 9. Static pages and sitemap
- /about, /safety, /help, /terms, /sitemap.xml (live listings only).

## Livewire components completed from Phase 0 placeholders
- SearchFilters: all filters, apply redirects to browse, clear resets.
- PostWizard: full 4-step wizard with per-step validation, photo upload,
  cover selection, remove, brand/model specs, price in dollars, contact
  method, save as draft or publish review.
- FavouriteButton: toggle with live count state.
- ChatBox: send a message and send an offer. Chat sending itself is Phase 2
  (live Reverb), but Chat with Seller already opens a thread and a first
  message can be sent from the thread view.

## New and changed backend pieces
- Migration 2026_12_14_000006: contact_method, phone, phone_visible,
  is_featured on listings; seller_type on users.
- Listing model: CONDITIONS now new, like_new, very_good, good, fair with
  labels; CONTACT_METHODS; distanceFrom() haversine in miles; displayPhone()
  respects the show-phone flag; labelForCondition() static helper.
- User model: seller_type with sellerTypeLabel() (Business / Private Seller).
- SearchService: rewritten with haversine distance filter, seller type
  (private / business / verified), condition validation, featured first in
  recommended sort.
- StoreListingRequest: price_dollars, contact_method, phone_visible, specs,
  cover index, listingData() converting dollars to cents, free forces null.
- PhotoService: accepts Illuminate and Livewire uploaded files, setCover,
  deletePhoto, reorder.
- PostController: store always creates a draft first, then review or profile;
  promote, setCover, deletePhoto, saveSpecs, photo handling on update.
- ListingController: detail with favourites, related listings, favourite
  state; offer action creates or finds a chat and sends an offer message.
- ProfileController: tab param, listings, drafts, active/draft/sold counts,
  favourites, saved searches, reviews.
- AdminController: listings, users, categories with counts, featured list,
  flag / approve / toggleFeatured / resolveReport.
- StaticPageController: about, safety, help, terms, sitemap.
- Routes: offer route, promote, photo cover/delete, admin featured toggle,
  static pages, throttles (login 20/min, post store/update 60/min, messages
  send 120/min, offer 30/min).
- Seeders: ListingSeeder sets very_good for the Diamondback, neighbourhood
  coordinates for all 12 listings, contact method chat_and_phone, phone
  (312) 555-0192, phone visible, featured flag for Trek Marlin 5, Office Desk
  and Chair, Leather Sofa Couch. UserSeeder sets David Miller private and
  Sarah Jenkins business. New ReviewSeeder (2 reviews for David Miller) and
  ChatSeeder (the 6 mockup chat threads). DatabaseSeeder calls both.

## Verification - run on this VM
- Baseline before changes: php artisan test 19 passed, 45 assertions.
- php artisan test after Phase 1: 52 passed, 194 assertions, 0 failed.
- New test files: HomeTest (3), BrowseTest (8), ListingDetailTest (7),
  PostFlowTest (5), ProfileAdminTest (5), LivewireTest (5). Existing tests
  kept: ListingTest, SearchTest, MessagingTest, FavouritesTest, AuthTest,
  ExampleTest and others, 19 in total.
- php artisan migrate --seed on file SQLite: 9 migrations run, seeders create
  9 categories, 6 users, 12 listings, 6 chats, 6 messages, 2 reviews.
  Verified by sqlite3 query.
- php -l passes on all PHP files in app, routes, database, tests, config.
- No em dash character in any new or changed file (grep scan of app, routes,
  database, resources, config, plans, docs, tests).

## Bugs found and fixed by running the tests
- config/broadcasting.php default was reverb with a null key, so
  composer install / package:discover failed with no .env. Default changed
  to null.
- Listing::conditionLabel() was declared both static and instance, which PHP
  does not allow. Static helper renamed to labelForCondition(), 4 Blade
  usages updated.
- Phase 0 ListingTest assumed posting with action=publish sets status live
  immediately. Phase 1 flow is draft first, then publish from review. Test
  updated to assert draft after store, not visible in browse, then live
  after publish, then visible in browse.
- SearchService distance filter never filtered: the miles value was bound as
  a float, and SQLite compares a number with a bound float string as text,
  and numbers sort before text, so every distance test passed. Fixed by
  casting miles to int (the UI only offers whole miles: 5/10/15/25).
- PhotoService::setCover left is_cover false on every photo: the model was
  fetched before the mass update that set all covers false, so it still held
  is_cover=true in memory and Eloquent skipped the UPDATE as not dirty.
  Fixed with query-builder updates for both steps.
- Admin view had a duplicate @empty in the All Listings section. Fixed.
- Test-only fixes, no app change: the photo test used
  UploadedFile::fake()->image(), which needs the GD extension that is not
  installed on this VM, so it now builds a real 1x1 JPEG from bytes; the
  sitemap test asserted a listing title, but a sitemap only contains URLs,
  so it now asserts the listing slug; the Livewire redirect test had the
  query parameters in the wrong order; the admin test checked a guest after
  actingAs, and actingAs persists across requests in one test, so the guest
  check now runs first.

## Cleanup after verification
- vendor/ deleted, .env deleted, database/database.sqlite deleted,
  storage/logs cleared. composer.lock kept. No vendor/, node_modules/, .env,
  or binary files in the new work. The 11 JPGs in samples/ are pre-existing
  mockups and must stay out of the GitHub text push.
- Do NOT push to GitHub. Leave everything in the workspace for a single
  batched push later.

## Not verified
- Docker build/run, live Postgres 16 migrate/seed (SQLite only), live Reverb
  chat, Horizon dashboard, S3 photo storage, Vite/Tailwind build, live HTTP
  smoke test.
- expo start on a device, EAS build, store submission, live API, push
  notifications (mobile app, separate parallel work).

## Still open
- Map provider: not chosen. Listing detail shows a neighbourhood text card,
  no live map yet.
- Verification rules for Verified Seller: not locked. Seed data marks David
  Miller verified, rules are still to confirm (phone, email, ID, or manual
  review).
- Breeze / Fortify: not installed. Auth is a small AuthController with
  session login. Add Breeze or Fortify if Amin wants password reset, email
  verification, and two-factor auth out of the box.
- Image thumbnails: ProcessPhoto currently uses the uploaded file as its own
  thumbnail. No image library is installed. Add Intervention Image to create
  real resized thumbnails.
- GD extension is not installed on this VM, so UploadedFile::fake()->image()
  cannot be used in tests here; the photo test builds a real JPEG from bytes.
