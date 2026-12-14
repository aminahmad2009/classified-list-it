// ListIt mobile - Post a Free Listing. Mockup 09-mobile-post-free-listing.jpg.
// Step 1 of 3: Photos up to 10 with Main marked, Details, Pricing, Location.
// Next goes to Review and Post. Photos use expo-image-picker; uploads are
// queued until the Laravel photo endpoint exists - see plans/03-mobile-plan.md.
import React, { useState } from 'react';
import { Image, Pressable, ScrollView, StyleSheet, Switch, Text, TextInput, View } from 'react-native';
import * as ImagePicker from 'expo-image-picker';
import { colors, fontSize, radius, spacing } from '../theme';
import { categories } from '../data/seed';
import { useApp } from '../store/AppContext';
import type { Navigation } from '../navigation/types';

export interface DraftForm {
  title: string;
  categoryId: string;
  condition: string;
  description: string;
  price: string;
  isFree: boolean;
  neighbourhood: string;
  phone: string;
  showPhone: boolean;
  photoUris: string[];
}

// Shared draft form, so Post Review can read what was entered here.
export const draftForm: DraftForm = {
  title: 'Trek Marlin 5 Mountain Bike - Medium Frame',
  categoryId: 'electronics',
  condition: 'Like New / Gently Used',
  description:
    'Trek Marlin 5 trail-ready mountain bike. 21-speed Shimano drivetrain, hydraulic disc brakes, 29-inch wheels, medium frame size. Ridden very lightly, stored indoors...',
  price: '180',
  isFree: false,
  neighbourhood: 'Lincoln Park, Chicago, IL',
  phone: '(312) 555-0192',
  showPhone: true,
  photoUris: [
    'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400',
    'https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?w=400',
    'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?w=400',
  ],
};

export function PostScreen({ navigation }: { navigation: Navigation }): React.JSX.Element {
  const { addDraft } = useApp();
  const [form, setForm] = useState<DraftForm>(draftForm);
  const [pickerNote, setPickerNote] = useState('');

  const pickPhotos = async (): Promise<void> => {
    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      allowsMultipleSelection: true,
      selectionLimit: 10 - form.photoUris.length,
      quality: 0.8,
    });
    if (!result.canceled) {
      const uris = result.assets.map((asset) => asset.uri);
      const next = { ...form, photoUris: [...form.photoUris, ...uris].slice(0, 10) };
      setForm(next);
      draftForm.photoUris = next.photoUris;
      setPickerNote('Photos picked on this device. Upload is queued until the API photo endpoint is live.');
    }
  };

  const set = (patch: Partial<DraftForm>): void => {
    const next = { ...form, ...patch };
    setForm(next);
    Object.assign(draftForm, next);
  };

  return (
    <ScrollView style={styles.root}>
      <View style={styles.topBar}>
        <Text style={styles.cancel} onPress={() => navigation.goToTab('home')}>
          Cancel
        </Text>
        <Text style={styles.title}>Post a Free Listing</Text>
        <Text style={styles.step}>Step 1 of 3</Text>
      </View>
      <Text style={styles.sectionTitle}>Photos and Media</Text>
      <Text style={styles.label}>Add Photos (Up to 10 for Free)</Text>
      <Pressable style={styles.addPhotos} onPress={pickPhotos}>
        <Text style={styles.addPhotosText}>📷 Add Photos</Text>
        <Text style={styles.hint}>High quality photos get up to 3x more replies</Text>
      </Pressable>
      {pickerNote ? <Text style={styles.note}>{pickerNote}</Text> : null}
      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
        {form.photoUris.map((uri, index) => (
          <View key={uri} style={styles.photoWrap}>
            <Image source={{ uri }} style={styles.photo} />
            {index === 0 && <Text style={styles.mainBadge}>Main</Text>}
            <Pressable
              onPress={() => set({ photoUris: form.photoUris.filter((_, i) => i !== index) })}
              style={styles.remove}
            >
              <Text style={styles.removeText}>×</Text>
            </Pressable>
          </View>
        ))}
        <Pressable style={styles.addMore} onPress={pickPhotos}>
          <Text style={styles.addMoreText}>+ Add more</Text>
        </Pressable>
      </ScrollView>
      <Text style={styles.sectionTitle}>Details</Text>
      <Text style={styles.label}>Listing Title*</Text>
      <TextInput style={styles.input} value={form.title} onChangeText={(title) => set({ title })} maxLength={100} />
      <Text style={styles.count}>{form.title.length} / 100</Text>
      <Text style={styles.label}>Category*</Text>
      <ScrollView horizontal showsHorizontalScrollIndicator={false}>
        {categories.map((category) => (
          <Pressable key={category.id} onPress={() => set({ categoryId: category.id })}>
            <Text style={[styles.chip, form.categoryId === category.id && styles.chipActive]}>{category.name}</Text>
          </Pressable>
        ))}
      </ScrollView>
      <Text style={styles.label}>Condition*</Text>
      <TextInput style={styles.input} value={form.condition} onChangeText={(condition) => set({ condition })} />
      <Text style={styles.label}>Description*</Text>
      <TextInput style={[styles.input, styles.textArea]} value={form.description} onChangeText={(description) => set({ description })} multiline numberOfLines={4} />
      <Text style={styles.sectionTitle}>Pricing</Text>
      <Text style={styles.label}>Price ($)*</Text>
      <TextInput style={styles.input} value={form.price} onChangeText={(price) => set({ price })} keyboardType="numeric" />
      <View style={styles.toggleRow}>
        <View>
          <Text style={styles.label}>Mark as FREE / Giveaway</Text>
          <Text style={styles.hint}>Is this a free item? Toggle to list as Free.</Text>
        </View>
        <Switch value={form.isFree} onValueChange={(isFree) => set({ isFree, price: isFree ? '' : form.price })} trackColor={{ true: colors.primary }} />
      </View>
      <Text style={styles.sectionTitle}>Location and Contact</Text>
      <Text style={styles.label}>Location / Neighborhood*</Text>
      <TextInput style={styles.input} value={form.neighbourhood} onChangeText={(neighbourhood) => set({ neighbourhood })} />
      <Text style={styles.label}>Phone Number (Optional)</Text>
      <TextInput style={styles.input} value={form.phone} onChangeText={(phone) => set({ phone })} keyboardType="phone-pad" />
      <View style={styles.toggleRow}>
        <Text style={styles.label}>Show phone number on listing</Text>
        <Switch value={form.showPhone} onValueChange={(showPhone) => set({ showPhone })} trackColor={{ true: colors.primary }} />
      </View>
      <Pressable
        style={styles.nextButton}
        onPress={() => {
          addDraft({ id: `draft-${Date.now()}`, title: form.title, priceLabel: form.isFree ? 'FREE' : `$${form.price}`, status: 'draft' });
          navigation.goToPostReview();
        }}
      >
        <Text style={styles.nextText}>Next: Review and Post</Text>
      </Pressable>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg, paddingHorizontal: spacing.md },
  topBar: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', paddingVertical: spacing.sm },
  cancel: { color: colors.primary, fontSize: fontSize.md },
  title: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink },
  step: { fontSize: fontSize.sm, color: colors.muted },
  sectionTitle: { fontSize: fontSize.lg, fontWeight: '800', color: colors.ink, marginTop: spacing.lg },
  label: { fontSize: fontSize.sm, fontWeight: '700', color: colors.ink, marginTop: spacing.sm },
  hint: { fontSize: fontSize.sm, color: colors.muted },
  note: { fontSize: fontSize.sm, color: colors.warning, marginTop: spacing.sm },
  addPhotos: { borderWidth: 1, borderStyle: 'dashed', borderColor: colors.border, borderRadius: radius.card, padding: spacing.lg, alignItems: 'center', marginTop: spacing.sm },
  addPhotosText: { fontSize: fontSize.md, fontWeight: '700', color: colors.ink },
  photoWrap: { marginRight: spacing.sm, marginTop: spacing.sm },
  photo: { width: 96, height: 96, borderRadius: radius.card },
  mainBadge: { position: 'absolute', bottom: 4, left: 4, backgroundColor: colors.ink, color: colors.card, fontSize: fontSize.xs, borderRadius: radius.pill, paddingHorizontal: 6, overflow: 'hidden' },
  remove: { position: 'absolute', top: -6, right: -6, backgroundColor: colors.card, borderRadius: 10, width: 20, height: 20, alignItems: 'center' },
  removeText: { fontSize: 14, fontWeight: '700' },
  addMore: { width: 96, height: 96, borderWidth: 1, borderStyle: 'dashed', borderColor: colors.border, borderRadius: radius.card, alignItems: 'center', justifyContent: 'center', marginTop: spacing.sm },
  addMoreText: { color: colors.primary, fontWeight: '700' },
  input: { backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border, borderRadius: radius.input, padding: spacing.sm, fontSize: fontSize.md, marginTop: 4 },
  textArea: { minHeight: 90, textAlignVertical: 'top' },
  count: { fontSize: fontSize.sm, color: colors.muted, textAlign: 'right' },
  chip: { fontSize: fontSize.sm, color: colors.ink, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.sm, paddingVertical: 6, marginRight: spacing.sm, marginTop: spacing.sm, overflow: 'hidden' },
  chipActive: { backgroundColor: colors.primary, color: colors.card, borderColor: colors.primary },
  toggleRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginTop: spacing.sm },
  nextButton: { backgroundColor: colors.primary, borderRadius: radius.button, padding: spacing.md, alignItems: 'center', marginVertical: spacing.lg },
  nextText: { color: colors.card, fontWeight: '700', fontSize: fontSize.md },
});
