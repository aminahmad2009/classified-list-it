// ListIt mobile - shared small components: seller card, safety tips, neighbourhood map card.
import React from 'react';
import { Image, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import type { Listing } from '../types';

export function SellerCard({ listing }: { listing: Listing }): React.JSX.Element {
  const seller = listing.seller;
  return (
    <View style={styles.card}>
      <Image source={{ uri: seller.avatarUrl }} style={styles.avatar} />
      <View style={styles.body}>
        <Text style={styles.name}>
          {seller.name} {seller.verified ? '✓ Verified Seller' : ''}
        </Text>
        <Text style={styles.meta}>
          ★ {seller.rating} ({seller.reviewCount} reviews)
        </Text>
        <Text style={styles.meta}>
          Member since {seller.memberSince} · Responds {seller.respondsWithin}
        </Text>
      </View>
    </View>
  );
}

export function SafetyTips(): React.JSX.Element {
  return (
    <View style={styles.tips}>
      <Text style={styles.tipsTitle}>Safety Tips: Meet in a public place. Inspect item before paying.</Text>
      <Text style={styles.tipsBody}>Cash or secure payment. Never wire funds or pay in advance. Bring a friend if possible.</Text>
    </View>
  );
}

export function NeighbourhoodCard({ listing }: { listing: Listing }): React.JSX.Element {
  // v1: neighbourhood text card, no live map. See plans/03-mobile-plan.md Section 8.
  // The exact address is never shown - only the neighbourhood, same as the web.
  return (
    <View style={styles.card}>
      <View style={styles.mapPlaceholder}>
        <Text style={styles.mapPin}>📍</Text>
        <Text style={styles.mapText}>Approximate area - exact address hidden</Text>
      </View>
      <Text style={styles.meta}>
        {listing.neighbourhood}, {listing.city}, {listing.state}
      </Text>
    </View>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: colors.card,
    borderRadius: radius.card,
    borderWidth: 1,
    borderColor: colors.border,
    padding: spacing.md,
    marginBottom: spacing.md,
    flexDirection: 'row',
    alignItems: 'center',
  },
  avatar: { width: 48, height: 48, borderRadius: 24, backgroundColor: colors.primaryLightBg },
  body: { flex: 1, paddingLeft: spacing.sm },
  name: { fontSize: fontSize.md, fontWeight: '700', color: colors.ink },
  meta: { fontSize: fontSize.sm, color: colors.muted, marginTop: 2 },
  tips: {
    backgroundColor: colors.warningBg,
    borderRadius: radius.card,
    padding: spacing.md,
    marginBottom: spacing.md,
  },
  tipsTitle: { fontSize: fontSize.sm, fontWeight: '700', color: colors.ink },
  tipsBody: { fontSize: fontSize.sm, color: colors.body, marginTop: 4 },
  mapPlaceholder: {
    flex: 1,
    height: 90,
    backgroundColor: colors.primaryLightBg,
    borderRadius: radius.card,
    alignItems: 'center',
    justifyContent: 'center',
  },
  mapPin: { fontSize: 24 },
  mapText: { fontSize: fontSize.sm, color: colors.muted, marginTop: 4 },
});
