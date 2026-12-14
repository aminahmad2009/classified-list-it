// ListIt mobile - Chat Thread. One thread for one listing, working message input.
// Sending stores the message locally and tops the Messages list. When the API
// is live it also posts to POST /api/messages/{chat}.
import React, { useState } from 'react';
import { FlatList, Pressable, StyleSheet, Text, TextInput, View } from 'react-native';
import { colors, fontSize, radius, spacing } from '../theme';
import { useApp } from '../store/AppContext';
import { sendMessage as apiSendMessage } from '../api/listings';
import type { Navigation } from '../navigation/types';

export function ChatThreadScreen({ navigation, chatId }: { navigation: Navigation; chatId: string }): React.JSX.Element {
  const { threads, messagesByChat, sendMessage, isLive } = useApp();
  const thread = threads.find((t) => t.id === chatId) ?? threads[0];
  const messages = messagesByChat[thread.id] ?? [];
  const [draft, setDraft] = useState('');

  const send = (): void => {
    const body = draft.trim();
    if (!body) {
      return;
    }
    sendMessage(thread.id, body);
    setDraft('');
    if (isLive) {
      apiSendMessage(thread.id, body).catch(() => {
        // Local copy is already stored, so the message is not lost.
      });
    }
  };

  return (
    <View style={styles.root}>
      <View style={styles.header}>
        <Pressable onPress={() => navigation.goBack()}>
          <Text style={styles.back}>←</Text>
        </Pressable>
        <View>
          <Text style={styles.name}>{thread.otherPerson}</Text>
          <Text style={styles.listing}>
            {thread.listingTitle} · {thread.listingPriceLabel}
          </Text>
        </View>
      </View>
      <FlatList
        data={messages}
        keyExtractor={(item) => item.id}
        renderItem={({ item }) => (
          <View style={[styles.bubble, item.sender === 'me' ? styles.mine : styles.theirs]}>
            <Text style={item.sender === 'me' ? styles.mineText : styles.theirsText}>{item.body}</Text>
            <Text style={styles.time}>{item.timeLabel}</Text>
          </View>
        )}
      />
      <View style={styles.inputRow}>
        <TextInput
          style={styles.input}
          placeholder="Write a message..."
          value={draft}
          onChangeText={setDraft}
          onSubmitEditing={send}
        />
        <Pressable style={styles.sendButton} onPress={send}>
          <Text style={styles.sendText}>Send</Text>
        </Pressable>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: colors.bg },
  header: { flexDirection: 'row', alignItems: 'center', gap: spacing.sm, padding: spacing.md, backgroundColor: colors.card, borderBottomWidth: 1, borderBottomColor: colors.border },
  back: { fontSize: 22, color: colors.ink },
  name: { fontSize: fontSize.md, fontWeight: '800', color: colors.ink },
  listing: { fontSize: fontSize.sm, color: colors.muted },
  bubble: { maxWidth: '80%', borderRadius: radius.card, padding: spacing.sm, margin: spacing.sm, marginBottom: 0 },
  mine: { alignSelf: 'flex-end', backgroundColor: colors.primary },
  theirs: { alignSelf: 'flex-start', backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border },
  mineText: { color: colors.card, fontSize: fontSize.md },
  theirsText: { color: colors.ink, fontSize: fontSize.md },
  time: { fontSize: fontSize.xs, color: colors.muted, marginTop: 2, textAlign: 'right' },
  inputRow: { flexDirection: 'row', gap: spacing.sm, padding: spacing.md, backgroundColor: colors.card, borderTopWidth: 1, borderTopColor: colors.border },
  input: { flex: 1, borderWidth: 1, borderColor: colors.border, borderRadius: radius.pill, paddingHorizontal: spacing.md, paddingVertical: spacing.sm, fontSize: fontSize.md },
  sendButton: { backgroundColor: colors.primary, borderRadius: radius.pill, paddingHorizontal: spacing.md, justifyContent: 'center' },
  sendText: { color: colors.card, fontWeight: '700' },
});
