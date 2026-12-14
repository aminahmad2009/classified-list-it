// ListIt mobile - Post Review and Publish. Steps 2-3 of the mobile post flow.
// Shows the listing as it will appear, then Publish. Publishing adds it to
// Browse, Home, and My Listings locally, and posts to the API when reachable.
import React, { useState } from 'react';
import { Image, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { draftForm } from './PostScreen';
import { useApp } from '../store/AppContext';
import { postListing } from '../api/listings';
import { davidMiller } from '../data/seed';
import type { Navigation } from '../navigation/types';
import type { Listing } from '../types';

export function PostReviewScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { addListing, isLive } = useApp();
  const [published, setPublished] = useState(false);
  const [note, setNote] = useState('');

  const publish = async (): Promise<void> => {
    const priceCents = draftForm.isFree || !draftForm.price ? null : Math.round(Number(draftForm.price) * 100);
    const listing: Listing = {
      id: `new-${Date.now()}`,
      title: draftForm.title,
      description: draftForm.description,
      priceCents,
      isFree: draftForm.isFree,
      priceType: 'sale',
      condition: 'Like New',
      categoryId: draftForm.categoryId,
      categoryName: 'Bicycles and Sports',
      neighbourhood: draftForm.neighbourhood.split(',')[0] ?? 'Lincoln Park',
      city: 'Chicago',
      state: 'IL',
      distanceMiles: 3.2,
      photos: draftForm.photoUris,
      specs: [],
      seller: davidMiller,
      status: 'live',
      views: 0,
      postedAtLabel: 'Just now',
      postedHoursAgo: 0,
    };
    addListing(listing);
    setPublished(true);
    if (isLive) {
      const saved = await postListing({
        title: listing.title,
        description: listing.description,
        categoryId: listing.categoryId,
        condition: listing.condition,
        priceCents,
        isFree: listing.isFree,
        neighbourhood: listing.neighbourhood,
        phone: draftForm.phone,
        showPhone: draftForm.showPhone,
        photoUris: draftForm.photoUris,
      });
      setNote(saved ? 'Published to the live API as well.' : 'Saved locally. The API did not accept it yet - it stays in My Listings.');
    } else {
      setNote('Saved locally. The API is not reachable, so this is a local listing until the server is up.');
    }
  };

  if (published) {
    return (
      <View style={styles.root}>
        <Text style={styles.title}>Your listing is live!</Text>
        <Text style={styles.body}>{draftForm.title}</Text>
        <Text style={styles.body}>{note}</Text>
        <Pressable style={styles.button} onPress={() => navigation.goToTab('profile')}>
          <Text style={styles.buttonText}>View in My Listings</Text>
        </Pressable>
        <Pressable style={styles.secondaryButton} onPress={() => navigation.goToTab('home')}>
          <Text style={styles.secondaryText}>Back to Home</Text>
        </Pressable>
      </View>
    );
  }

  return (
    <ScrollView style={styles.root}>
      <Text style={styles.title}>Review and Post</Text>
      <Text style={styles.step}>Step 2 of 3 - Review</Text>
      {draftForm.photoUris[0] ? <Image source={{ uri: draftForm.photoUris[0] }} style={styles.photo} /> : null}
      <Text style={styles.listingTitle}>{draftForm.title}</Text>
      <Text style={styles.price}>{draftForm.isFree ? 'FREE' : `$${draftForm.price}`}</Text>
      <Text style={styles.body}>{draftForm.description}</Text>
      <Text style={styles.meta}>Category: {draftForm.categoryId}</Text>
      <Text style={styles.meta}>Condition: {draftForm.condition}</Text>
      <Text style={styles.meta}>Location: {draftForm.neighbourhood}</Text>
      <Text style={styles.meta}>Phone: {draftForm.showPhone ? draftForm.phone : 'Hidden'}</Text>
      <Pressable style={styles.button} onPress={publish}>
        <Text style={styles.buttonText}>Publish My Free Listing</Text>
      </Pressable>
      <Pressable style={styles.secondaryButton} onPress={() => navigation.goBack()}>
        <Text style={styles.secondaryText}>Back to Edit</Text>
      </Pressable>
      <Text style={styles.terms}>By posting, you agree to ListIt Terms of Service and Safety Guidelines. Listings are always 100% free.</Text>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, padding: spacing.md },
  title: { fontSize: fontSize.xl, fontWeight: '800', color: colors.ink },
  step: { fontSize: fontSize.sm, color: colors.muted, marginTop: 4 },
  photo: { width: '100%', height: 220, borderRadius: radius.card, marginTop: spacing.md, backgroundColor: colors.primaryLightBg },
  listingTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink, marginTop: spacing.md },
  price: { fontSize: fontSize.xl, fontWeight: '800', color: colors.primary, marginTop: spacing.sm },
  body: { fontSize: fontSize.md, color: colors.body, marginTop: spacing.sm, lineHeight: 22 },
  meta: { fontSize: fontSize.sm, color: colors.muted, marginTop: 4 },
  button: { backgroundColor: colors.primary, borderRadius: radius.button, padding: spacing.md, alignItems: 'center', marginTop: spacing.lg },
  buttonText: { color: colors.card, fontWeight: '700' },
  secondaryButton: { borderWidth: 1, borderColor: colors.border, borderRadius: radius.button, padding: spacing.md, alignItems: 'center', marginTop: spacing.sm },
  secondaryText: { color: colors.ink, fontWeight: '700' },
  terms: { fontSize: fontSize.sm, color: colors.muted, textAlign: 'center', marginTop: spacing.md },
});
