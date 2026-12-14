// ListIt mobile - app entry. Expo SDK 52, React Native, TypeScript.
import React, { useEffect, useRef } from 'react';
import { StatusBar } from 'expo-status-bar';
import { AppProvider } from './src/store/AppContext';
import { AppNavigator } from './src/navigation/AppNavigator';
import { apiReachable } from './src/api/client';
import { useApp } from './src/store/AppContext';
import { Notifications, pushTarget, registerPushToken } from './src/api/push';
import { openPushTarget } from './src/navigation/deepLink';

function ReachabilityProbe(): null {
  const { setLive } = useApp();
  useEffect(() => {
    apiReachable().then(setLive).catch(() => setLive(false));
  }, [setLive]);
  return null;
}

// Phase 3: register this device for Expo Push on launch, and open the
// right screen when a push is tapped. Registration is a no-op on a
// simulator and when the user is not signed in.
function PushRegistration(): null {
  const receivedRef = useRef<ReturnType<typeof Notifications.addNotificationReceivedListener> | null>(null);
  const responseRef = useRef<ReturnType<typeof Notifications.addNotificationResponseReceivedListener> | null>(null);
  useEffect(() => {
    registerPushToken().catch(() => undefined);
    receivedRef.current = Notifications.addNotificationReceivedListener(() => undefined);
    responseRef.current = Notifications.addNotificationResponseReceivedListener((response) => {
      const data = response.notification.request.content.data as Record<string, unknown>;
      openPushTarget(pushTarget(data));
    });
    return () => {
      receivedRef.current?.remove();
      responseRef.current?.remove();
    };
  }, []);
  return null;
}

export default function App(): React.JSX.Element {
  return (
    <AppProvider>
      <ReachabilityProbe />
      <PushRegistration />
      <StatusBar style="dark" />
      <AppNavigator />
    </AppProvider>
  );
}
