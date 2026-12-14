// ListIt mobile - bottom tab bar. Home, Search, Post (centre teal +), Messages, Profile.
// Matches the mockups on every main screen.
import React from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';
import { colors, fontSize, spacing } from '../theme';
import type { TabKey } from '../navigation/types';

const tabs: { key: TabKey; label: string; icon: string }[] = [
  { key: 'home', label: 'Home', icon: '⌂' },
  { key: 'search', label: 'Search', icon: '🔍' },
  { key: 'post', label: 'Post', icon: '+' },
  { key: 'messages', label: 'Messages / Chat', icon: '💬' },
  { key: 'profile', label: 'Profile', icon: '👤' },
];

export function BottomTabBar({ active, onTab }: { active: TabKey; onTab: (tab: TabKey) => void }): React.JSX.Element {
  return (
    <View style={styles.bar}>
      {tabs.map((tab) => {
        if (tab.key === 'post') {
          return (
            <Pressable key={tab.key} onPress={() => onTab('post')} style={styles.postButton}>
              <Text style={styles.postText}>+</Text>
            </Pressable>
          );
        }
        const isActive = active === tab.key;
        return (
          <Pressable key={tab.key} onPress={() => onTab(tab.key)} style={styles.tab}>
            <Text style={[styles.icon, { color: isActive ? colors.primary : colors.muted }]}>{tab.icon}</Text>
            <Text style={[styles.label, { color: isActive ? colors.primary : colors.muted }]}>{tab.label}</Text>
          </Pressable>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  bar: {
    flexDirection: 'row',
    backgroundColor: colors.card,
    borderTopWidth: 1,
    borderTopColor: colors.border,
    paddingBottom: spacing.md,
    paddingTop: spacing.sm,
    alignItems: 'center',
  },
  tab: { flex: 1, alignItems: 'center' },
  icon: { fontSize: 20 },
  label: { fontSize: 11, marginTop: 2 },
  postButton: {
    width: 56,
    height: 56,
    borderRadius: 28,
    backgroundColor: colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: -28,
  },
  postText: { color: colors.card, fontSize: 28, fontWeight: '700' },
});
