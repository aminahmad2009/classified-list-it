// ListIt mobile - app navigator. State-based stack over the bottom tabs.
// Tabs: Home, Search, Post, Messages, Profile. Stack screens: Listing Detail,
// Chat Thread, Post Review. Back returns to the previous screen.
import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { registerDeepLinkHandler } from './deepLink';
import { SafeAreaView, StyleSheet } from 'react-native';
import { colors } from '../theme';
import type { Navigation, Screen, TabKey } from './types';
import { BottomTabBar } from '../components/BottomTabBar';
import { HomeScreen } from '../screens/HomeScreen';
import { SearchScreen } from '../screens/SearchScreen';
import { ListingDetailScreen } from '../screens/ListingDetailScreen';
import { PostScreen } from '../screens/PostScreen';
import { PostReviewScreen } from '../screens/PostReviewScreen';
import { MessagesScreen } from '../screens/MessagesScreen';
import { ChatThreadScreen } from '../screens/ChatThreadScreen';
import { ProfileScreen } from '../screens/ProfileScreen';

export function AppNavigator(): React.JSX.Element {
  const [stack, setStack] = useState<Screen[]>([{ name: 'tabs', tab: 'home' }]);
  const current = stack[stack.length - 1];

  const goToListing = useCallback((listingId: string) => {
    setStack((prev) => [...prev, { name: 'listing', listingId }]);
  }, []);
  const goToChat = useCallback((chatId: string) => {
    setStack((prev) => [...prev, { name: 'chat', chatId }]);
  }, []);
  const goToTab = useCallback((tab: TabKey) => {
    setStack([{ name: 'tabs', tab }]);
  }, []);
  const goToPostReview = useCallback(() => {
    setStack((prev) => [...prev, { name: 'postReview' }]);
  }, []);
  const goBack = useCallback(() => {
    setStack((prev) => (prev.length > 1 ? prev.slice(0, -1) : prev));
  }, []);

  const navigation = useMemo<Navigation>(
    () => ({ goToListing, goToChat, goToTab, goToPostReview, goBack }),
    [goToListing, goToChat, goToTab, goToPostReview, goBack],
  );

  // Phase 3: let push taps open the right screen.
  useEffect(() => {
    registerDeepLinkHandler({
      goToChat,
      goToListing,
      goToMessages: () => goToTab('messages'),
    });
  }, [goToChat, goToListing, goToTab]);

  const activeTab: TabKey = current.name === 'tabs' ? current.tab : 'home';

  return (
    <SafeAreaView style={styles.safe}>
      {current.name === 'tabs' && current.tab === 'home' && <HomeScreen navigation={navigation} />}
      {current.name === 'tabs' && current.tab === 'search' && <SearchScreen navigation={navigation} />}
      {current.name === 'tabs' && current.tab === 'post' && <PostScreen navigation={navigation} />}
      {current.name === 'tabs' && current.tab === 'messages' && <MessagesScreen navigation={navigation} />}
      {current.name === 'tabs' && current.tab === 'profile' && <ProfileScreen navigation={navigation} />}
      {current.name === 'listing' && <ListingDetailScreen navigation={navigation} listingId={current.listingId} />}
      {current.name === 'chat' && <ChatThreadScreen navigation={navigation} chatId={current.chatId} />}
      {current.name === 'postReview' && <PostReviewScreen navigation={navigation} />}
      <BottomTabBar active={activeTab} onTab={goToTab} />
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: colors.bg },
});
