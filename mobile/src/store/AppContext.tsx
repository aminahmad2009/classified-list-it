// ListIt mobile - app state. Listings, favourites, messages, and posted listings.
// Local first: a posted listing or a sent message is never lost because the API
// was down. It is kept locally and marked pending until the API accepts it.
import React, { createContext, useCallback, useContext, useMemo, useState } from 'react';
import type { ChatMessage, ChatThread, Listing } from '../types';
import { chatThreads, listings as seedListings, seedMessages } from '../data/seed';

export interface PendingPost {
  id: string;
  title: string;
  priceLabel: string;
  status: 'draft' | 'pending';
}

interface AppState {
  listings: Listing[];
  favourites: string[];
  isLive: boolean;
  setLive: (live: boolean) => void;
  toggleFavourite: (id: string) => void;
  isFavourite: (id: string) => boolean;
  threads: ChatThread[];
  messagesByChat: Record<string, ChatMessage[]>;
  sendMessage: (chatId: string, body: string) => void;
  markThreadRead: (chatId: string) => void;
  myListings: Listing[];
  myDrafts: PendingPost[];
  addListing: (listing: Listing) => void;
  addDraft: (draft: PendingPost) => void;
}

const AppContext = createContext<AppState | null>(null);

export function AppProvider({ children }: { children: React.ReactNode }): React.JSX.Element {
  const [listings, setListings] = useState<Listing[]>(seedListings);
  const [favourites, setFavourites] = useState<string[]>(['849205', '849202']);
  const [isLive, setLive] = useState<boolean>(false);
  const [threads, setThreads] = useState<ChatThread[]>(chatThreads);
  const [messagesByChat, setMessagesByChat] = useState<Record<string, ChatMessage[]>>(() => {
    const out: Record<string, ChatMessage[]> = {};
    for (const [chatId, rows] of Object.entries(seedMessages)) {
      out[chatId] = rows.map((row, index) => ({
        id: `${chatId}-m${index}`,
        chatId,
        sender: row.sender,
        body: row.body,
        timeLabel: row.timeLabel,
        offerCents: null,
      }));
    }
    return out;
  });
  const [myListings, setMyListings] = useState<Listing[]>(() =>
    seedListings.filter((item) => item.seller.id === 'user-david' && item.status === 'live'),
  );
  const [myDrafts, setMyDrafts] = useState<PendingPost[]>([
    { id: 'draft-1', title: 'Vintage Lamp - needs a bulb', priceLabel: '$25', status: 'draft' },
    { id: 'draft-2', title: 'Kids bike 16 inch', priceLabel: 'FREE', status: 'draft' },
  ]);

  const toggleFavourite = useCallback((id: string) => {
    setFavourites((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
  }, []);

  const isFavourite = useCallback((id: string) => favourites.includes(id), [favourites]);

  const sendMessage = useCallback((chatId: string, body: string) => {
    const message: ChatMessage = {
      id: `${chatId}-m${Date.now()}`,
      chatId,
      sender: 'me',
      body,
      timeLabel: 'Now',
      offerCents: null,
    };
    setMessagesByChat((prev) => ({ ...prev, [chatId]: [...(prev[chatId] ?? []), message] }));
    setThreads((prev) =>
      prev.map((thread) => (thread.id === chatId ? { ...thread, lastMessage: body, timeLabel: 'Now', unread: 0 } : thread)),
    );
  }, []);

  const markThreadRead = useCallback((chatId: string) => {
    setThreads((prev) => prev.map((thread) => (thread.id === chatId ? { ...thread, unread: 0 } : thread)));
  }, []);

  const addListing = useCallback((listing: Listing) => {
    setListings((prev) => [listing, ...prev]);
    setMyListings((prev) => [listing, ...prev]);
  }, []);

  const addDraft = useCallback((draft: PendingPost) => {
    setMyDrafts((prev) => [draft, ...prev]);
  }, []);

  const value = useMemo<AppState>(
    () => ({
      listings,
      favourites,
      isLive,
      setLive,
      toggleFavourite,
      isFavourite,
      threads,
      messagesByChat,
      sendMessage,
      markThreadRead,
      myListings,
      myDrafts,
      addListing,
      addDraft,
    }),
    [listings, favourites, isLive, toggleFavourite, isFavourite, threads, messagesByChat, sendMessage, markThreadRead, myListings, myDrafts, addListing, addDraft],
  );

  return <AppContext.Provider value={value}>{children}</AppContext.Provider>;
}

export function useApp(): AppState {
  const ctx = useContext(AppContext);
  if (!ctx) {
    throw new Error('useApp must be used inside AppProvider');
  }
  return ctx;
}
