// ListIt mobile - navigation types. A small state-based navigator is used in v1
// (see AppNavigator) so the app runs without a heavy navigation install step.
// The tab and stack shapes match React Navigation conventions, so moving to
// React Navigation later is a mechanical change, not a redesign.
export type TabKey = 'home' | 'search' | 'post' | 'messages' | 'profile';

export type Screen =
  | { name: 'tabs'; tab: TabKey }
  | { name: 'listing'; listingId: string }
  | { name: 'chat'; chatId: string }
  | { name: 'postReview' };

export interface Navigation {
  goToListing: (listingId: string) => void;
  goToChat: (chatId: string) => void;
  goToTab: (tab: TabKey) => void;
  goToPostReview: () => void;
  goBack: () => void;
}
