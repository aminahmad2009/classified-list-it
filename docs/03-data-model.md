# ListIt - Data Model

## Tables

### users
- id, name, avatar_url, email, phone, phone_visible, location_city, location_state, verified_at, rating_avg, rating_count, items_sold, response_rate, created_at, updated_at.

### categories
- id, name, slug, icon, parent_id nullable, sort_order, listing_count cached.

### listings
- id, user_id, category_id, title max 100, description, price_cents nullable integer, is_free boolean, price_type: sale or rent_monthly, condition: new, like_new, good, fair, status: draft, live, sold, expired, flagged, location_neighbourhood, location_city, location_state, lat, lng, views, created_at, updated_at, expires_at.
- Rule: if is_free is true, price_cents is null and the card shows FREE.

### listing_photos
- id, listing_id, url, thumb_url, sort_order, is_cover, created_at. Max 10 per listing.

### listing_specs
- id, listing_id, key, value. Example: Brand Trek, Model Marlin 5, Frame Size Medium, Wheel Size 29 inch, Speed 21-speed, Color Matte Charcoal.

### chats
- id, listing_id, buyer_id, seller_id, last_message_at, created_at. One chat per buyer, seller, listing.

### messages
- id, chat_id, sender_id, body, offer_cents nullable, is_read, created_at.

### favourites
- id, user_id, listing_id, created_at. Unique per user and listing.

### saved_searches
- id, user_id, query, filters json, created_at.

### reports
- id, reporter_id, listing_id nullable, user_id nullable, reason, status: open, reviewed, actioned, created_at.

### reviews
- id, reviewer_id, seller_id, listing_id nullable, rating 1 to 5, body, created_at.

## Rules

- Only the owner can edit, promote, mark sold, publish a draft, or delete a listing.
- Only chat participants can read a chat.
- A listing with status flagged is hidden from browse until reviewed.
- Location lat / lng are for distance only. The public map shows a neighbourhood circle, never an exact address.
- Money is integer cents. Rent is price_cents per month.
