// ListIt mobile - Expo Push registration.
// Phase 3: the server side is POST /api/push-tokens in the Laravel app.
// The token is stored in expo-secure-store, never in plain storage.
// No push is sent from the app itself; the server sends pushes when a
// new message, offer, or saved-search match creates a notification.
// Live delivery needs EXPO_PUSH_ENABLED=true on the server and a real
// device. Simulators cannot receive pushes.
import * as Device from 'expo-device';
import * as Notifications from 'expo-notifications';
import * as SecureStore from 'expo-secure-store';
import { apiDelete, apiPost, getToken } from './client';

const PUSH_TOKEN_KEY = 'listit-expo-push-token';

// Show a notification while the app is open instead of dropping it.
Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowAlert: true,
    shouldPlaySound: false,
    shouldSetBadge: false,
  }),
});

export async function registerPushToken(): Promise<string | null> {
  // Push only works on a physical device, and only for a signed-in user:
  // the register endpoint needs a Sanctum token.
  if (!Device.isDevice) {
    return null;
  }
  if (!(await getToken())) {
    return null;
  }
  const stored = await SecureStore.getItemAsync(PUSH_TOKEN_KEY);
  if (stored) {
    return stored;
  }
  const { status: existingStatus } = await Notifications.getPermissionsAsync();
  let status = existingStatus;
  if (status !== 'granted') {
    status = (await Notifications.requestPermissionsAsync()).status;
  }
  if (status !== 'granted') {
    return null;
  }
  const expoToken = (await Notifications.getExpoPushTokenAsync()).data;
  const result = await apiPost<{ id: number; token: string }>('/push-tokens', {
    token: expoToken,
    platform: Device.osName === 'iOS' ? 'ios' : 'android',
    device_name: Device.deviceName ?? undefined,
  });
  if (!result.ok || !result.data) {
    return null;
  }
  await SecureStore.setItemAsync(PUSH_TOKEN_KEY, expoToken);
  return expoToken;
}

export async function unregisterPushToken(): Promise<void> {
  const stored = await SecureStore.getItemAsync(PUSH_TOKEN_KEY);
  if (!stored) {
    return;
  }
  await apiDelete<{ deleted: number }>('/push-tokens', { token: stored });
  await SecureStore.deleteItemAsync(PUSH_TOKEN_KEY);
}

// Open the right screen when a push is tapped. data comes from the
// server notification: chat_id opens the thread, listing_id opens the
// listing, anything else opens Messages.
export function pushTarget(data: Record<string, unknown>): { kind: 'chat'; chatId: string } | { kind: 'listing'; listingId: string } | { kind: 'messages' } {
  if (typeof data.chat_id === 'string' || typeof data.chat_id === 'number') {
    return { kind: 'chat', chatId: String(data.chat_id) };
  }
  if (typeof data.listing_id === 'string' || typeof data.listing_id === 'number') {
    return { kind: 'listing', listingId: String(data.listing_id) };
  }
  return { kind: 'messages' };
}

export { Notifications };
