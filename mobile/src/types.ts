// ListIt mobile - shared types. Matches docs/03-data-model.md and routes/api.php.
// Money is integer cents. priceCents is null when the listing is free.
export type Condition = 'New' | 'Like New' | 'Good' | 'Fair' | 'Very Good';
export type ListingStatus = 'draft' | 'live' | 'sold' | 'expired' | 'flagged';
export type SellerType = 'Private Seller' | 'Business';

export interface Category {
  id: string;
  name: string;
  slug: string;
  icon: string;
  count: number;
}

export interface Seller {
  id: string;
  name: string;
  avatarUrl: string;
  location: string;
  memberSince: string;
  verified: boolean;
  rating: number;
  reviewCount: number;
  itemsSold: number;
  responseRate: number;
  respondsWithin: string;
  phone: string;
  sellerType: SellerType;
}

export interface Listing {
  id: string;
  title: string;
  description: string;
  priceCents: number | null;
  isFree: boolean;
  priceType: 'sale' | 'rent_monthly';
  condition: Condition;
  categoryId: string;
  categoryName: string;
  neighbourhood: string;
  city: string;
  state: string;
  distanceMiles: number;
  photos: string[];
  specs: { key: string; value: string }[];
  seller: Seller;
  status: ListingStatus;
  views: number;
  postedAtLabel: string;
  postedHoursAgo: number;
}

export interface ChatThread {
  id: string;
  listingId: string;
  listingTitle: string;
  listingPriceLabel: string;
  listingPhoto: string;
  otherPerson: string;
  otherAvatar: string;
  lastMessage: string;
  timeLabel: string;
  unread: number;
  role: 'buying' | 'selling';
}

export interface ChatMessage {
  id: string;
  chatId: string;
  sender: 'me' | 'them';
  body: string;
  timeLabel: string;
  offerCents?: number | null;
}

export interface SearchFilters {
  query: string;
  categoryId: string | null;
  minPrice: number | null;
  maxPrice: number | null;
  freeOnly: boolean;
  maxDistanceMiles: number | null;
  condition: Condition | null;
}

export function priceLabel(listing: Listing): string {
  if (listing.isFree) {
    return 'FREE';
  }
  if (listing.priceCents === null) {
    return 'FREE';
  }
  const dollars = listing.priceCents / 100;
  const text = dollars >= 1000 ? dollars.toLocaleString('en-US') : String(dollars);
  return listing.priceType === 'rent_monthly' ? `$${text}/mo` : `$${text}`;
}

export function conditionBadge(condition: Condition): { label: string; tone: 'green' | 'blue' | 'amber' | 'grey' } {
  if (condition === 'Like New' || condition === 'Very Good') {
    return { label: condition, tone: 'green' };
  }
  if (condition === 'New') {
    return { label: condition, tone: 'blue' };
  }
  if (condition === 'Fair') {
    return { label: condition, tone: 'amber' };
  }
  return { label: condition, tone: 'grey' };
}
