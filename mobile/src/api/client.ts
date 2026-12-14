// ListIt mobile - API client for the Laravel Sanctum API.
// Routes live in the Laravel app at routes/api.php. No second backend.
// Base URL comes from EXPO_PUBLIC_API_URL, never hard-coded in code.
import * as SecureStore from 'expo-secure-store';

export const API_BASE_URL: string =
  (process.env.EXPO_PUBLIC_API_URL as string | undefined) ?? 'http://localhost:8000';

const TOKEN_KEY = 'listit-sanctum-token';

export async function saveToken(token: string): Promise<void> {
  await SecureStore.setItemAsync(TOKEN_KEY, token);
}

export async function getToken(): Promise<string | null> {
  return SecureStore.getItemAsync(TOKEN_KEY);
}

export async function clearToken(): Promise<void> {
  await SecureStore.deleteItemAsync(TOKEN_KEY);
}

export interface ApiResult<T> {
  ok: boolean;
  data: T | null;
  error: string | null;
}

export async function apiGet<T>(path: string): Promise<ApiResult<T>> {
  try {
    const token = await getToken();
    const response = await fetch(`${API_BASE_URL}/api${path}`, {
      headers: {
        Accept: 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
    });
    if (!response.ok) {
      return { ok: false, data: null, error: `Request failed with status ${response.status}` };
    }
    const data = (await response.json()) as T;
    return { ok: true, data, error: null };
  } catch (err) {
    return { ok: false, data: null, error: err instanceof Error ? err.message : 'Network error' };
  }
}

export async function apiPost<T>(path: string, body: Record<string, unknown>): Promise<ApiResult<T>> {
  try {
    const token = await getToken();
    const response = await fetch(`${API_BASE_URL}/api${path}`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
      body: JSON.stringify(body),
    });
    if (!response.ok) {
      return { ok: false, data: null, error: `Request failed with status ${response.status}` };
    }
    const data = (await response.json()) as T;
    return { ok: true, data, error: null };
  } catch (err) {
    return { ok: false, data: null, error: err instanceof Error ? err.message : 'Network error' };
  }
}

export async function apiDelete<T>(path: string, body: Record<string, unknown>): Promise<ApiResult<T>> {
  try {
    const token = await getToken();
    const response = await fetch(`${API_BASE_URL}/api${path}`, {
      method: 'DELETE',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
      body: JSON.stringify(body),
    });
    if (!response.ok) {
      return { ok: false, data: null, error: `Request failed with status ${response.status}` };
    }
    const data = (await response.json()) as T;
    return { ok: true, data, error: null };
  } catch (err) {
    return { ok: false, data: null, error: err instanceof Error ? err.message : 'Network error' };
  }
}

// Quick reachability check. Used on launch to decide live API vs seed fallback.
export async function apiReachable(): Promise<boolean> {
  try {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 4000);
    const response = await fetch(`${API_BASE_URL}/api/browse`, {
      signal: controller.signal,
      headers: { Accept: 'application/json' },
    });
    clearTimeout(timer);
    return response.ok;
  } catch {
    return false;
  }
}
