// ListIt mobile - Messages. Mockup 10-mobile-messages.jpg.
// Tabs All Chats / Buying 2 / Selling 1, search messages, 6 threads.
import React, { useMemo, useState } from 'react';
import { FlatList, Image, Pressable, StyleSheet, Text, TextInput, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { useApp } from '../store/AppContext';
import type { Navigation } from '../navigation/types';

type Tab = 'all' | 'buying' | 'selling';

export function MessagesScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { threads, markThreadRead } = useApp();
  const [tab, setTab] = useState<Tab>('all');
  const [query, setQuery] = useState('');
  const buying = threads.filter((t) => t.role === 'buying').length;
  const selling = threads.filter((t) => t.role === 'selling').length;

  const shown = useMemo(() => {
    const q = query.trim().toLowerCase();
    return threads.filter((thread) => {
      if (tab === 'buying' && thread.role !== 'buying') return false;
      if (tab === 'selling' && thread.role !== 'selling') return false;
      if (q && !`${thread.otherPerson} ${thread.listingTitle} ${thread.lastMessage}`.toLowerCase().includes(q)) return false;
      return true;
    });
  }, [threads, tab, query]);

  return (
    <View style={styles.root}>
      <Text style={styles.title}>Messages</Text>
      <View style={styles.tabs}>
        {(
          [
            { key: 'all', label: 'All Chats' },
            { key: 'buying', label: `Buying ${buying}` },
            { key: 'selling', label: `Selling ${selling}` },
          ] as { key: Tab; label: string }[]
        ).map((item) => (
          <Pressable key={item.key} onPress={() => setTab(item.key)}>
            <Text style={[styles.tab, tab === item.key && styles.tabActive]}>{item.label}</Text>
          </Pressable>
        ))}
      </View>
      <TextInput style={styles.search} placeholder="Search messages..." value={query} onChangeText={setQuery} />
      <FlatList
        data={shown}
        keyExtractor={(item) => item.id}
        renderItem={({ item }) => (
          <Pressable
            style={styles.row}
            onPress={() => {
              markThreadRead(item.id);
              navigation.goToChat(item.id);
            }}
          >
            <Image source={{ uri: item.otherAvatar }} style={styles.avatar} />
            <Image source={{ uri: item.listingPhoto }} style={styles.listingPhoto} />
            <View style={styles.body}>
              <View style={styles.rowTop}>
                <Text style={styles.name}>{item.otherPerson}</Text>
                <Text style={styles.time}>{item.timeLabel}</Text>
              </View>
              <Text style={styles.listingTitle}>{item.listingTitle}</Text>
              <Text style={styles.message} numberOfLines={2}>
                {item.lastMessage}
              </Text>
            </View>
            <View style={styles.right}>
              {item.unread > 0 && (
                <Text style={styles.unread}>{item.unread}</Text>
              )}
              <Text style={styles.price}>{item.listingPriceLabel}</Text>
            </View>
          </Pressable>
        )}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, paddingHorizontal: spacing.md, paddingTop: spacing.sm },
  title: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink, textAlign: 'center' },
  tabs: { flexDirection: 'row', justifyContent: 'space-around', marginTop: spacing.md, borderBottomWidth: 1, borderBottomColor: colors.border, paddingBottom: spacing.sm },
  tab: { fontSize: fontSize.md, color: colors.muted },
  tabActive: { color: colors.primary, fontWeight: '800' },
  search: { backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border, borderRadius: radius.card, padding: spacing.sm, marginTop: spacing.md, fontSize: fontSize.md },
  row: { flexDirection: 'row', backgroundColor: colors.card, borderRadius: radius.card, borderWidth: 1, borderColor: colors.border, padding: spacing.sm, marginTop: spacing.sm },
  avatar: { width: 40, height: 40, borderRadius: 20, backgroundColor: colors.primaryLightBg },
  listingPhoto: { width: 48, height: 48, borderRadius: radius.card, marginLeft: spacing.sm, backgroundColor: colors.primaryLightBg },
  body: { flex: 1, paddingLeft: spacing.sm },
  rowTop: { flexDirection: 'row', justifyContent: 'space-between' },
  name: { fontSize: fontSize.md, fontWeight: '800', color: colors.ink },
  time: { fontSize: fontSize.sm, color: colors.muted },
  listingTitle: { fontSize: fontSize.sm, color: colors.ink, fontWeight: '600' },
  message: { fontSize: fontSize.sm, color: colors.muted, marginTop: 2 },
  right: { alignItems: 'flex-end', justifyContent: 'space-between' },
  unread: { backgroundColor: colors.primary, color: colors.card, borderRadius: 10, width: 20, height: 20, textAlign: 'center', fontWeight: '700' },
  price: { fontSize: fontSize.md, fontWeight: '800', color: colors.ink },
});
