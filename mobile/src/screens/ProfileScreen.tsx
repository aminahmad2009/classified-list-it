// ListIt mobile - Profile. Mockup 11-mobile-profile.jpg.
// David Miller, Verified, 4.9, 32 Items Sold, 100% Response Rate,
// stats 3 Active / 14 Saved / 2 Drafts, tabs My Listings / Saved Items / Reviews.
import React, { useState } from 'react';
import { Image, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { priceLabel } from '../types';
import { useApp } from '../store/AppContext';
import { davidMiller } from '../data/seed';
import type { Navigation } from '../navigation/types';

type Tab = 'listings' | 'saved' | 'reviews';

export function ProfileScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { myListings, myDrafts, favourites, listings } = useApp();
  const [tab, setTab] = useState<Tab>('listings');
  const saved = listings.filter((item) => favourites.includes(item.id));

  return (
    <ScrollView style={styles.root}>
      <Text style={styles.title}>My Profile</Text>
      <View style={styles.header}>
        <Image source={{ uri: davidMiller.avatarUrl }} style={styles.avatar} />
        <View>
          <Text style={styles.name}>{davidMiller.name} ✓</Text>
          <Text style={styles.meta}>Chicago, IL</Text>
          <Text style={styles.meta}>Member since {davidMiller.memberSince}</Text>
        </View>
      </View>
      <View style={styles.ratingRow}>
        <Text style={styles.rating}>4.9 ★ (24 Reviews)</Text>
        <Text style={styles.rating}>32 Items Sold</Text>
        <Text style={styles.rating}>100% Response Rate</Text>
      </View>
      <Text style={styles.sectionTitle}>Account Stats</Text>
      <View style={styles.stats}>
        <View style={styles.stat}>
          <Text style={styles.statNumber}>{myListings.length}</Text>
          <Text style={styles.statLabel}>Active Listings</Text>
        </View>
        <View style={styles.stat}>
          <Text style={styles.statNumber}>{saved.length + 12}</Text>
          <Text style={styles.statLabel}>Saved / Favorites</Text>
        </View>
        <View style={styles.stat}>
          <Text style={styles.statNumber}>{myDrafts.length}</Text>
          <Text style={styles.statLabel}>Drafts</Text>
        </View>
      </View>
      <View style={styles.tabs}>
        {(
          [
            { key: 'listings', label: 'My Listings' },
            { key: 'saved', label: 'Saved Items' },
            { key: 'reviews', label: 'Reviews' },
          ] as { key: Tab; label: string }[]
        ).map((item) => (
          <Pressable key={item.key} onPress={() => setTab(item.key)}>
            <Text style={[styles.tab, tab === item.key && styles.tabActive]}>{item.label}</Text>
          </Pressable>
        ))}
      </View>
      {tab === 'listings' &&
        myListings.map((item) => (
          <Pressable key={item.id} style={styles.row} onPress={() => navigation.goToListing(item.id)}>
            <Image source={{ uri: item.photos[0] }} style={styles.thumb} />
            <View style={styles.rowBody}>
              <Text style={styles.price}>{priceLabel(item)}</Text>
              <Text style={styles.rowTitle} numberOfLines={2}>
                {item.title}
              </Text>
              <Text style={styles.meta}>
                {item.neighbourhood} · {item.postedAtLabel}
              </Text>
              <Text style={styles.active}>Active</Text>
            </View>
            <Text style={styles.edit}>Edit | Promote</Text>
          </Pressable>
        ))}
      {tab === 'saved' &&
        saved.map((item) => (
          <Pressable key={item.id} style={styles.row} onPress={() => navigation.goToListing(item.id)}>
            <Image source={{ uri: item.photos[0] }} style={styles.thumb} />
            <View style={styles.rowBody}>
              <Text style={styles.price}>{priceLabel(item)}</Text>
              <Text style={styles.rowTitle} numberOfLines={2}>
                {item.title}
              </Text>
              <Text style={styles.meta}>{item.neighbourhood}</Text>
            </View>
          </Pressable>
        ))}
      {tab === 'reviews' && (
        <Text style={styles.body}>4.9 out of 5 from 24 reviews. No written reviews in the seed data yet.</Text>
      )}
      <View style={styles.menu}>
        <Text style={styles.menuRow}>🔔 Notifications ›</Text>
        <Text style={styles.menuRow}>🛡 Safety and Verification - Verified ✓</Text>
        <Text style={styles.menuRow}>❓ Help and Support ›</Text>
        <Text style={styles.menuRow}>📄 Terms of Service and Privacy ›</Text>
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, paddingHorizontal: spacing.md },
  title: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink, textAlign: 'center', paddingTop: spacing.sm },
  header: { flexDirection: 'row', alignItems: 'center', gap: spacing.md, marginTop: spacing.md },
  avatar: { width: 72, height: 72, borderRadius: 36, backgroundColor: colors.primaryLightBg },
  name: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink },
  meta: { fontSize: fontSize.sm, color: colors.muted, marginTop: 2 },
  ratingRow: { flexDirection: 'row', justifyContent: 'space-between', marginTop: spacing.md },
  rating: { fontSize: fontSize.sm, fontWeight: '700', color: colors.ink },
  sectionTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink, marginTop: spacing.lg },
  stats: { flexDirection: 'row', gap: spacing.sm, marginTop: spacing.sm },
  stat: { flex: 1, backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border, borderRadius: radius.card, padding: spacing.md, alignItems: 'center' },
  statNumber: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink },
  statLabel: { fontSize: fontSize.sm, color: colors.muted, textAlign: 'center' },
  tabs: { flexDirection: 'row', justifyContent: 'space-around', marginTop: spacing.lg, borderBottomWidth: 1, borderBottomColor: colors.border, paddingBottom: spacing.sm },
  tab: { fontSize: fontSize.md, color: colors.muted },
  tabActive: { color: colors.primary, fontWeight: '800' },
  row: { flexDirection: 'row', backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border, borderRadius: radius.card, padding: spacing.sm, marginTop: spacing.sm },
  thumb: { width: 72, height: 72, borderRadius: radius.card, backgroundColor: colors.primaryLightBg },
  rowBody: { flex: 1, paddingLeft: spacing.sm },
  price: { fontSize: fontSize.md, fontWeight: '800', color: colors.primary },
  rowTitle: { fontSize: fontSize.md, fontWeight: '700', color: colors.ink },
  active: { fontSize: fontSize.sm, color: colors.success, fontWeight: '700', marginTop: 2 },
  edit: { fontSize: fontSize.sm, color: colors.primary, fontWeight: '700' },
  body: { fontSize: fontSize.md, color: colors.body, marginTop: spacing.md },
  menu: { marginTop: spacing.lg, marginBottom: spacing.lg },
  menuRow: { fontSize: fontSize.md, color: colors.ink, paddingVertical: spacing.sm, borderBottomWidth: 1, borderBottomColor: colors.border },
});
