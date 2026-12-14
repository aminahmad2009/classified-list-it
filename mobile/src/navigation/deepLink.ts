// ListIt mobile - deep link handler for push notifications.
// The navigator is state-based, so a push tap cannot call navigation
// directly. AppNavigator registers its goTo functions here on mount,
// and the push handler in App.tsx calls them.
export interface DeepLinkHandler {
  goToChat: (chatId: string) => void;
  goToListing: (listingId: string) => void;
  goToMessages: () => void;
}

let handler: DeepLinkHandler | null = null;

export function registerDeepLinkHandler(next: DeepLinkHandler): void {
  handler = next;
}

export function openPushTarget(target: { kind: 'chat'; chatId: string } | { kind: 'listing'; listingId: string } | { kind: 'messages' }): void {
  if (!handler) {
    return;
  }
  if (target.kind === 'chat') {
    handler.goToChat(target.chatId);
  } else if (target.kind === 'listing') {
    handler.goToListing(target.listingId);
  } else {
    handler.goToMessages();
  }
}
