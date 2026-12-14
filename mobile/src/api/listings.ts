// ListIt mobile - listing API calls, with seed fallback.
// When the API is unreachable the caller uses the seed catalog in src/data/seed.ts
// and labels it as seed data. Nothing here invents a live listing.
import { apiGet, apiPost, API_BASE_URL, getToken } from './client';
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
  // The API accepts the mobile category slug and maps it server-side.
  const result = await apiPost<Listing>('/post', {
    title: input.title,
    description: input.description,
    category: input.categoryId,
    condition: input.condition,
    price_cents: input.priceCents,
    is_free: input.isFree,
    neighbourhood: input.neighbourhood,
    phone: input.phone,
    show_phone: input.showPhone,
  });
  if (!result.ok || !result.data) {
    return null;
  }
  const listing = result.data;
  if (input.photoUris.length > 0) {
    await uploadPhotos(String(listing.id), input.photoUris);
  }
  return listing;
}

export async function publishListing(id: string): Promise<Listing | null> {
  const result = await apiPost<Listing>(`/post/${id}/publish`, {});
  return result.ok ? result.data : null;
}

// Photo upload: POST /api/listings/{id}/photos with a multipart form.
// One photo per request; the server accepts JPG/PNG up to 10MB, max 10 photos.
export async function uploadPhoto(listingId: string, photoUri: string): Promise<boolean> {
  try {
    const token = await getToken();
    const filename = photoUri.split('/').pop() ?? 'photo.jpg';
    const form = new FormData();
    form.append('photo', {
      uri: photoUri,
      name: filename,
      type: filename.toLowerCase().endsWith('.png') ? 'image/png' : 'image/jpeg',
    } as unknown as Blob);
    const response = await fetch(`${API_BASE_URL}/api/listings/${listingId}/photos`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
      body: form,
    });
    return response.ok;
  } catch {
    return false;
  }
}

export async function uploadPhotos(listingId: string, photoUris: string[]): Promise<number> {
  let uploaded = 0;
  for (const uri of photoUris.slice(0, 10)) {
    if (await uploadPhoto(listingId, uri)) {
      uploaded += 1;
    }
  }
  return uploaded;
}

export async function fetchMessages(): Promise<unknown | null> {
  const result = await apiGet<unknown>('/messages');
  return result.ok ? result.data : null;
}

export async function sendMessage(chatId: string, body: string): Promise<boolean> {
  const result = await apiPost<unknown>(`/messages/${chatId}`, { body });
  return result.ok;
}
