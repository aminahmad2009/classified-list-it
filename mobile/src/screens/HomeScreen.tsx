// ListIt mobile - Home. Mockup 06-mobile-home.jpg.
// Header, search, banner, category row, Featured Free Items, Trending Near You.
import React, { useState } from 'react';
import { FlatList, Image, Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { categories } from '../data/seed';
import { useApp } from '../store/AppContext';
import { ListingCard } from '../components/ListingCard';
import type { Navigation } from '../navigation/types';

export function HomeScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { listings, isLive } = useApp();
  const [query, setQuery] = useState('');
  const featured = listings.filter((item) => item.isFree).slice(0, 4);
  const trending = listings.slice(0, 6);

  return (
    <ScrollView style={styles.root}>
      <View style={styles.header}>
        <Text style={styles.logo}>ListIt</Text>
        <Text style={styles.logoSub}>Free Classifieds</Text>
        <View style={styles.headerRight}>
          <Text style={styles.location}>📍 Chicago, IL</Text>
          <Text style={styles.bell}>🔔</Text>
        </View>
      </View>
      {!isLive && <Text style={styles.offline}>Offline - seed data. Start the Laravel API to see live listings.</Text>}
      <View style={styles.searchRow}>
        <TextInput
          style={styles.search}
          placeholder="Search items, cars, jobs, furniture..."
          value={query}
          onChangeText={setQuery}
          onSubmitEditing={() => navigation.goToTab('search')}
        />
        <Text style={styles.searchIcon}>📷</Text>
        <Text style={styles.searchIcon}>⚙</Text>
      </View>
      <View style={styles.banner}>
        <Text style={styles.bannerTitle}>Sell and Find Anything for Free!</Text>
        <Text style={styles.bannerSub}>Post 100% Free Ads in 30 seconds</Text>
        <Pressable style={styles.bannerButton} onPress={() => navigation.goToTab('post')}>
          <Text style={styles.bannerButtonText}>+ Post Free Ad</Text>
        </Pressable>
      </View>
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.categoryRow}>
        {categories.map((category) => (
          <Pressable key={category.id} style={styles.category} onPress={() => navigation.goToTab('search')}>
            <Text style={styles.categoryIcon}>{category.icon}</Text>
            <Text style={styles.categoryLabel}>{category.name}</Text>
          </Pressable>
        ))}
      </ScrollView>
      <Text style={styles.sectionTitle}>Featured Free Items</Text>
      <FlatList
        horizontal
        showsHorizontalScrollIndicator={false}
        data={featured}
        keyExtractor={(item) => item.id}
        renderItem={({ item }) => (
          <Pressable style={styles.featuredCard} onPress={() => navigation.goToListing(item.id)}>
            <Image source={{ uri: item.photos[0] }} style={styles.featuredPhoto} />
            <Text style={styles.freeBadge}>FREE</Text>
            <Text style={styles.featuredMeta}>
              📍 {item.neighbourhood}
            </Text>
            <Text style={styles.featuredTitle} numberOfLines={2}>
              {item.title}
            </Text>
          </Pressable>
        )}
      />
      <Text style={styles.sectionTitle}>Trending Near You</Text>
      <View style={styles.grid}>
        {trending.map((item) => (
          <View key={item.id} style={styles.gridItem}>
            <ListingCard listing={item} onPress={() => navigation.goToListing(item.id)} layout="grid" />
          </View>
        ))}
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, paddingHorizontal: spacing.md },
  header: { flexDirection: 'row', alignItems: 'center', paddingVertical: spacing.sm },
  logo: { fontSize: fontSize.xl, fontWeight: '800', color: colors.primary },
  logoSub: { fontSize: fontSize.xs, color: colors.muted, marginLeft: spacing.xs },
  headerRight: { flex: 1, flexDirection: 'row', justifyContent: 'flex-end', alignItems: 'center', gap: spacing.sm },
  location: { fontSize: fontSize.sm, color: colors.ink, fontWeight: '600' },
  bell: { fontSize: 18 },
  offline: { fontSize: fontSize.sm, color: colors.warning, backgroundColor: colors.warningBg, padding: spacing.sm, borderRadius: radius.card, marginBottom: spacing.sm },
  searchRow: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.card, borderRadius: radius.card, borderWidth: 1, borderColor: colors.border, paddingHorizontal: spacing.sm },
  search: { flex: 1, paddingVertical: spacing.sm, fontSize: fontSize.md },
  searchIcon: { fontSize: 18, marginLeft: spacing.sm },
  banner: { backgroundColor: colors.primaryLightBg, borderRadius: radius.card, padding: spacing.md, marginTop: spacing.md },
  bannerTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink },
  bannerSub: { fontSize: fontSize.sm, color: colors.body, marginTop: 4 },
  bannerButton: { backgroundColor: colors.primary, borderRadius: radius.button, padding: spacing.sm, marginTop: spacing.sm, alignSelf: 'flex-start' },
  bannerButtonText: { color: colors.card, fontWeight: '700' },
  categoryRow: { marginTop: spacing.md },
  category: { alignItems: 'center', marginRight: spacing.lg },
  categoryIcon: { fontSize: 24 },
  categoryLabel: { fontSize: fontSize.sm, color: colors.ink, marginTop: 4 },
  sectionTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink, marginTop: spacing.lg, marginBottom: spacing.sm },
  featuredCard: { width: 180, backgroundColor: colors.card, borderRadius: radius.card, borderWidth: 1, borderColor: colors.border, marginRight: spacing.sm, overflow: 'hidden' },
  featuredPhoto: { width: '100%', height: 110, backgroundColor: colors.primaryLightBg },
  freeBadge: { position: 'absolute', top: spacing.sm, left: spacing.sm, backgroundColor: colors.success, color: colors.card, fontWeight: '700', fontSize: fontSize.xs, borderRadius: radius.pill, paddingHorizontal: spacing.sm, overflow: 'hidden' },
  featuredMeta: { fontSize: fontSize.sm, color: colors.muted, paddingHorizontal: spacing.sm, paddingTop: spacing.sm },
  featuredTitle: { fontSize: fontSize.md, fontWeight: '700', color: colors.ink, padding: spacing.sm, paddingTop: 2 },
  grid: { flexDirection: 'row', flexWrap: 'wrap' },
  gridItem: { width: '50%' },
});
