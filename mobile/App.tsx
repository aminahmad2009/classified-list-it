// ListIt mobile - app entry. Expo SDK 52, React Native, TypeScript.
import React, { useEffect } from 'react';
import { StatusBar } from 'expo-status-bar';
import { AppProvider } from './src/store/AppContext';
import { AppNavigator } from './src/navigation/AppNavigator';
import { apiReachable } from './src/api/client';
import { useApp } from './src/store/AppContext';

function ReachabilityProbe(): null {
  const { setLive } = useApp();
  useEffect(() => {
    apiReachable().then(setLive).catch(() => setLive(false));
  }, [setLive]);
  return null;
}

export default function App(): React.JSX.Element {
  return (
    <AppProvider>
      <ReachabilityProbe />
      <StatusBar style="dark" />
      <AppNavigator />
    </AppProvider>
  );
}
