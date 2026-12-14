// ListIt mobile - Search. Mockup 08-mobile-search.jpg.
// Search Mountain bike, Chicago Within 15 miles, List/Map view, sort, filter chips,
// list cards with distance in miles, condition badge, heart.
// Note: the mockup count (148 Mountain Bikes) is a placeholder. The count here
// is the real count from the catalog / API.
import React, { useMemo, useState } from 'react';
import { FlatList, Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { useApp } from '../store/AppContext';
import { ListingCard } from '../components/ListingCard';
import type { Navigation } from '../navigation/types';

const chips = ['All Conditions', 'Price: $0-$300', 'Free Items', 'Distance < 10 mi'];

export function SearchScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { listings } = useApp();
  const [query, setQuery] = useState('Mountain bike');
  const [activeChip, setActiveChip] = useState('Price: $0-$300');
  const [view, setView] = useState<'List' | 'Map'>('List');
  const [sort, setSort] = useState('Recommended');

  const results = useMemo(() => {
    const q = query.trim().toLowerCase();
    let out = listings.filter((item) => {
      if (q && !`${item.title} ${item.description} ${item.categoryName}`.toLowerCase().includes(q)) {
        return false;
      }
      if (activeChip === 'Free Items' && !item.isFree) {
        return false;
      }
      if (activeChip === 'Price: $0-$300' && item.priceCents !== null && item.priceCents > 30000) {
        return false;
      }
      if (activeChip === 'Distance < 10 mi' && item.distanceMiles >= 10) {
        return false;
      }
      return true;
    });
    if (sort === 'Price: Low to High') {
      out = [...out].sort((a, b) => (a.priceCents ?? 0) - (b.priceCents ?? 0));
    } else if (sort === 'Newest') {
      out = [...out].sort((a, b) => a.postedHoursAgo - b.postedHoursAgo);
    }
    return out;
  }, [listings, query, activeChip, sort]);

  return (
    <View style={styles.root}>
      <View style={styles.searchRow}>
        <Text style={styles.back} onPress={() => navigation.goToTab('home')}>
          ←
        </Text>
        <TextInput style={styles.search} placeholder="Search items, cars, jobs..." value={query} onChangeText={setQuery} />
        <Text style={styles.filterBadge}>2</Text>
      </View>
      <Text style={styles.location}>📍 Chicago, IL · Within 15 miles</Text>
      <View style={styles.row}>
        <Text style={styles.count}>
          {results.length} Mountain Bikes found
        </Text>
        <Pressable onPress={() => setView(view === 'List' ? 'Map' : 'List')}>
          <Text style={styles.viewToggle}>☰ {view} / Map view</Text>
        </Pressable>
      </View>
      <View style={styles.row}>
        <Pressable onPress={() => setSort(sort === 'Recommended' ? 'Newest' : sort === 'Newest' ? 'Price: Low to High' : 'Recommended')}>
          <Text style={styles.sort}>{sort} ↓</Text>
        </Pressable>
      </View>
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.chips}>
        {chips.map((chip) => (
          <Pressable key={chip} onPress={() => setActiveChip(chip)}>
            <Text style={[styles.chip, activeChip === chip && styles.chipActive]}>{chip}</Text>
          </Pressable>
        ))}
      </ScrollView>
      {view === 'Map' ? (
        <View style={styles.mapCard}>
          <Text style={styles.mapText}>Map view - neighbourhood pins only, exact addresses hidden.</Text>
          <Text style={styles.mapText}>{results.length} listings in this area.</Text>
        </View>
      ) : (
        <FlatList
          data={results}
          keyExtractor={(item) => item.id}
          renderItem={({ item }) => <ListingCard listing={item} layout="list" onPress={() => navigation.goToListing(item.id)} />}
          ListEmptyComponent={<Text style={styles.empty}>No listings match. Try clearing a filter.</Text>}
        />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, paddingHorizontal: spacing.md, paddingTop: spacing.sm },
  searchRow: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.card, borderRadius: radius.card, borderWidth: 1, borderColor: colors.border, paddingHorizontal: spacing.sm },
  back: { fontSize: 20, paddingRight: spacing.sm },
  search: { flex: 1, paddingVertical: spacing.sm, fontSize: fontSize.md },
  filterBadge: { backgroundColor: colors.primary, color: colors.card, borderRadius: 10, width: 20, height: 20, textAlign: 'center', fontWeight: '700' },
  location: { fontSize: fontSize.sm, color: colors.muted, marginTop: spacing.sm },
  row: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginTop: spacing.sm },
  count: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink },
  viewToggle: { fontSize: fontSize.sm, color: colors.ink, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 4, overflow: 'hidden' },
  sort: { fontSize: fontSize.sm, color: colors.ink, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 4, overflow: 'hidden' },
  chips: { marginTop: spacing.sm, maxHeight: 40 },
  chip: { fontSize: fontSize.sm, color: colors.ink, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 6, marginRight: spacing.sm, overflow: 'hidden' },
  chipActive: { backgroundColor: colors.primary, color: colors.card, borderColor: colors.primary },
  mapCard: { backgroundColor: colors.primaryLightBg, borderRadius: radius.card, padding: spacing.lg, marginTop: spacing.md },
  mapText: { fontSize: fontSize.md, color: colors.ink, marginBottom: spacing.sm },
  empty: { fontSize: fontSize.md, color: colors.muted, textAlign: 'center', marginTop: spacing.xl },
});
