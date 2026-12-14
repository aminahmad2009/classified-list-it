<div class="card" style="padding:16px;">
  <div class="chat-messages">
    @forelse ($messages as $message)
      <p class="{{ $message->sender_id === auth()->id() ? 'chat-mine' : 'chat-theirs' }}">
        <strong>{{ $message->sender->name }}:</strong> {{ $message->body }}
        @if ($message->offer_cents)
          <span class="badge">Offer ${{ number_format($message->offer_cents / 100) }}</span>
        @endif
        <span class="muted">{{ $message->created_at->diffForHumans() }}</span>
      </p>
    @empty
      <p class="muted">No messages yet. Say hello to the seller.</p>
    @endforelse
  </div>
  <form wire:submit="send">
    <input class="input" type="text" wire:model="body" placeholder="Write a message...">
    @error('body')<span class="error">{{ $message }}</span>@enderror
    <div style="display:flex;gap:8px;margin-top:8px;">
      <input class="input" type="number" min="0" wire:model="offerCents" placeholder="Offer in cents (optional)" style="max-width:200px;">
      <button class="btn btn-outline" type="button" wire:click="sendOffer">Send Offer</button>
      <button class="btn" type="submit">Send</button>
    </div>
  </form>
</div>
