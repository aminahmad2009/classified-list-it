// ListIt mobile - Listing Detail. Mockup 07-mobile-listing-detail.jpg.
// Photo 1/4, title, price, Like New badge, seller card, Key Details chips,
// neighbourhood map card, Safety Tips, sticky Call / Chat bar.
import React, { useState } from 'react';
import { Image, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { conditionBadge, priceLabel } from '../types';
import { useApp } from '../store/AppContext';
import { NeighbourhoodCard, SafetyTips, SellerCard } from '../components/Shared';
import type { Navigation } from '../navigation/types';

export function ListingDetailScreen({ navigation, listingId }: { navigation: Navigation; listingId: string }): React.JSX.Element {
  const { listings, isFavourite, toggleFavourite } = useApp();
  const listing = listings.find((item) => item.id === listingId) ?? listings[0];
  const [photoIndex, setPhotoIndex] = useState(0);
  const badge = conditionBadge(listing.condition);
  const fav = isFavourite(listing.id);

  return (
    <View style={styles.root}>
      <ScrollView>
        <View style={styles.topBar}>
          <Pressable onPress={() => navigation.goBack()}>
            <Text style={styles.topBarText}>← Listing Details</Text>
          </Pressable>
          <View style={styles.topBarRight}>
            <Text style={styles.topBarText}>↗</Text>
            <Pressable onPress={() => toggleFavourite(listing.id)}>
              <Text style={styles.heart}>{fav ? '♥' : '♡'}</Text>
            </Pressable>
          </View>
        </View>
        <Pressable
          onPress={() => setPhotoIndex((photoIndex + 1) % listing.photos.length)}
        >
          <Image source={{ uri: listing.photos[photoIndex] }} style={styles.photo} />
          <Text style={styles.photoCount}>
            {photoIndex + 1}/{listing.photos.length}
          </Text>
        </Pressable>
        <View style={styles.body}>
          <Text style={styles.meta}>
            {listing.categoryName} · Posted {listing.postedAtLabel} · {listing.neighbourhood}, {listing.city}
          </Text>
          <Text style={styles.title}>{listing.title} (Excellent Condition)</Text>
          <View style={styles.priceRow}>
            <Text style={styles.price}>{priceLabel(listing)}</Text>
            <Text style={styles.conditionBadge}>{badge.label}</Text>
          </View>
          <SellerCard listing={listing} />
          <Text style={styles.sectionTitle}>Description</Text>
          <Text style={styles.description}>{listing.description}</Text>
          <Text style={styles.sectionTitle}>Key Details</Text>
          <View style={styles.chips}>
            {listing.specs.map((spec) => (
              <Text key={spec.key} style={styles.chip}>
                {spec.key}: {spec.value}
              </Text>
            ))}
            <Text style={styles.chip}>Condition: {listing.condition}</Text>
          </View>
          <NeighbourhoodCard listing={listing} />
          <SafetyTips />
          <Text style={styles.views}>Views: {listing.views} · ID: #{listing.id}</Text>
        </View>
      </ScrollView>
      <View style={styles.stickyBar}>
        <Pressable style={styles.callButton}>
          <Text style={styles.callText}>📞 Call</Text>
        </Pressable>
        <Pressable
          style={styles.chatButton}
          onPress={() => navigation.goToChat('chat-1')}
        >
          <Text style={styles.chatText}>💬 Chat with Seller</Text>
        </Pressable>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg },
  topBar: { flexDirection: 'row', justifyContent: 'space-between', padding: spacing.md },
  topBarText: { fontSize: fontSize.lg, fontWeight: '700', color: colors.ink },
  topBarRight: { flexDirection: 'row', gap: spacing.md },
  heart: { fontSize: 20, color: colors.primary },
  photo: { width: '100%', height: 300, backgroundColor: colors.primaryLightBg },
  photoCount: { position: 'absolute', top: 280, right: spacing.md, backgroundColor: colors.ink, color: colors.card, borderRadius: radius.pill, paddingHorizontal: spacing.sm, overflow: 'hidden' },
  body: { padding: spacing.md },
  meta: { fontSize: fontSize.sm, color: colors.muted },
  title: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink, marginTop: spacing.sm },
  priceRow: { flexDirection: 'row', alignItems: 'center', gap: spacing.sm, marginTop: spacing.sm, marginBottom: spacing.md },
  price: { fontSize: fontSize.xl, fontWeight: '800', color: colors.primary },
  conditionBadge: { backgroundColor: colors.success, color: colors.card, fontWeight: '700', borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 4, overflow: 'hidden' },
  sectionTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink, marginTop: spacing.md, marginBottom: spacing.sm },
  description: { fontSize: fontSize.md, color: colors.body, lineHeight: 22 },
  chips: { flexDirection: 'row', flexWrap: 'wrap', gap: spacing.sm, marginBottom: spacing.md },
  chip: { fontSize: fontSize.sm, color: colors.ink, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 6, overflow: 'hidden' },
  views: { fontSize: fontSize.sm, color: colors.muted, marginBottom: spacing.md },
  stickyBar: { flexDirection: 'row', gap: spacing.sm, padding: spacing.md, backgroundColor: colors.card, borderTopWidth: 1, borderTopColor: colors.border },
  callButton: { flex: 1, borderWidth: 1, borderColor: colors.primary, borderRadius: radius.button, padding: spacing.md, alignItems: 'center' },
  callText: { color: colors.primary, fontWeight: '700' },
  chatButton: { flex: 2, backgroundColor: colors.primary, borderRadius: radius.button, padding: spacing.md, alignItems: 'center' },
  chatText: { color: colors.card, fontWeight: '700' },
});
