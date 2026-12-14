// ListIt mobile - listing card. Used on Home (grid) and Search (list).
import React from 'react';
import { Image, Pressable, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { conditionBadge, priceLabel } from '../types';
import type { Listing } from '../types';
import { useApp } from '../store/AppContext';

export function ListingCard({ listing, onPress, layout = 'grid' }: { listing: Listing; onPress: () => void; layout?: 'grid' | 'list' }): React.JSX.Element {
  const { isFavourite, toggleFavourite } = useApp();
  const fav = isFavourite(listing.id);
  const badge = conditionBadge(listing.condition);
  const badgeBg = badge.tone === 'green' ? colors.successBg : badge.tone === 'blue' ? colors.infoBg : badge.tone === 'amber' ? colors.warningBg : '#F1F5F9';

  if (layout === 'list') {
    return (
      <Pressable style={styles.listRow} onPress={onPress}>
        <Image source={{ uri: listing.photos[0] }} style={styles.listPhoto} />
        <View style={styles.listBody}>
          <View style={styles.priceRow}>
            <Text style={styles.price}>{priceLabel(listing)}</Text>
            <Text style={[styles.badge, { backgroundColor: badgeBg }]}>{badge.label}</Text>
          </View>
          <Text style={styles.title} numberOfLines={2}>
            {listing.title}
          </Text>
          <Text style={styles.meta}>
            {listing.neighbourhood}, {listing.city} ({listing.distanceMiles} mi)
          </Text>
          <Text style={styles.meta}>{listing.postedAtLabel}</Text>
        </View>
        <Pressable onPress={() => toggleFavourite(listing.id)} style={styles.heart}>
          <Text style={styles.heartText}>{fav ? '♥' : '♡'}</Text>
        </Pressable>
      </Pressable>
    );
  }

  return (
    <Pressable style={styles.gridCard} onPress={onPress}>
      <Image source={{ uri: listing.photos[0] }} style={styles.gridPhoto} />
      <View style={styles.gridPriceBadge}>
        <Text style={styles.gridPriceBadgeText}>{priceLabel(listing)}</Text>
      </View>
      <View style={styles.gridBody}>
        <Text style={styles.title} numberOfLines={2}>
          {listing.title}
        </Text>
        <Text style={styles.meta}>
          {listing.neighbourhood} · {listing.condition}
        </Text>
      </View>
      <Pressable onPress={() => toggleFavourite(listing.id)} style={styles.gridHeart}>
        <Text style={styles.heartText}>{fav ? '♥' : '♡'}</Text>
      </Pressable>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  gridCard: {
    flex: 1,
    backgroundColor: colors.card,
    borderRadius: radius.card,
    borderWidth: 1,
    borderColor: colors.border,
    overflow: 'hidden',
    margin: spacing.xs,
  },
  gridPhoto: { width: '100%', height: 120, backgroundColor: colors.primaryLightBg },
  gridPriceBadge: {
    position: 'absolute',
    top: spacing.sm,
    left: spacing.sm,
    backgroundColor: colors.success,
    borderRadius: radius.pill,
    paddingHorizontal: spacing.sm,
    paddingVertical: 2,
  },
  gridPriceBadgeText: { color: colors.card, fontSize: fontSize.sm, fontWeight: '700' },
  gridBody: { padding: spacing.sm },
  gridHeart: { position: 'absolute', top: spacing.sm, right: spacing.sm },
  listRow: {
    flexDirection: 'row',
    backgroundColor: colors.card,
    borderRadius: radius.card,
    borderWidth: 1,
    borderColor: colors.border,
    padding: spacing.sm,
    marginBottom: spacing.sm,
  },
  listPhoto: { width: 96, height: 96, borderRadius: radius.card, backgroundColor: colors.primaryLightBg },
  listBody: { flex: 1, paddingLeft: spacing.sm },
  priceRow: { flexDirection: 'row', alignItems: 'center', gap: spacing.sm },
  price: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink },
  badge: { fontSize: fontSize.xs, fontWeight: '700', color: colors.ink, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 2, overflow: 'hidden' },
  title: { fontSize: fontSize.md, fontWeight: '700', color: colors.ink, marginTop: 2 },
  meta: { fontSize: fontSize.sm, color: colors.muted, marginTop: 2 },
  heart: { padding: spacing.xs },
  heartText: { fontSize: 20, color: colors.primary },
});
