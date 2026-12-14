// ListIt mobile - listing API calls, with seed fallback.
// When the API is unreachable the caller uses the seed catalog in src/data/seed.ts
// and labels it as seed data. Nothing here invents a live listing.
import { apiGet, apiPost } from './client';
import type { Listing, SearchFilters } from '../types';

export interface BrowseResponse {
  listings: Listing[];
  total: number;
}

export function buildBrowseQuery(filters: SearchFilters, sort: string): string {
  const params = new URLSearchParams();
  if (filters.query) {
    params.set('q', filters.query);
  }
  if (filters.categoryId) {
    params.set('category', filters.categoryId);
  }
  if (filters.minPrice !== null) {
    params.set('min_price', String(filters.minPrice * 100));
  }
  if (filters.maxPrice !== null) {
    params.set('max_price', String(filters.maxPrice * 100));
  }
  if (filters.freeOnly) {
    params.set('free_only', '1');
  }
  if (filters.maxDistanceMiles !== null) {
    params.set('distance', String(filters.maxDistanceMiles));
  }
  if (filters.condition) {
    params.set('condition', filters.condition);
  }
  params.set('sort', sort);
  return `?${params.toString()}`;
}

export async function fetchBrowse(filters: SearchFilters, sort: string): Promise<BrowseResponse | null> {
  const result = await apiGet<BrowseResponse>(`/browse${buildBrowseQuery(filters, sort)}`);
  return result.ok ? result.data : null;
}

export async function fetchListing(id: string): Promise<Listing | null> {
  const result = await apiGet<Listing>(`/listing/${id}`);
  return result.ok ? result.data : null;
}

export interface PostListingInput {
  title: string;
  description: string;
  categoryId: string;
  condition: string;
  priceCents: number | null;
  isFree: boolean;
  neighbourhood: string;
  phone: string;
  showPhone: boolean;
  photoUris: string[];
}

export async function postListing(input: PostListingInput): Promise<Listing | null> {
  // Photo upload to S3 is queued until the Laravel photo endpoint exists.
  // The API call below posts the listing fields; photoUris are kept locally
  // and uploaded by the Post screen when the endpoint is live.
  const result = await apiPost<Listing>('/post', {
    title: input.title,
    description: input.description,
    category_id: input.categoryId,
    condition: input.condition,
    price_cents: input.priceCents,
    is_free: input.isFree,
    neighbourhood: input.neighbourhood,
    phone: input.phone,
    show_phone: input.showPhone,
  });
  return result.ok ? result.data : null;
}

export async function fetchMessages(): Promise<unknown | null> {
  const result = await apiGet<unknown>('/messages');
  return result.ok ? result.data : null;
}

export async function sendMessage(chatId: string, body: string): Promise<boolean> {
  const result = await apiPost<unknown>(`/messages/${chatId}`, { body });
  return result.ok;
}
