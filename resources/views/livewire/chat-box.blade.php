<div class="card" style="padding:16px;" wire:poll.5000ms>
  <div class="chat-messages">
    @forelse ($messages as $message)
      <p class="{{ $message->sender_id === auth()->id() ? 'chat-mine' : 'chat-theirs' }}">
        <strong>{{ $message->sender->name }}:</strong> {{ $message->body }}
        @if ($message->offer)
          <span class="badge">Offer ${{ number_format($message->offer->amount_cents / 100) }} - {{ $message->offer->status }}</span>
        @elseif ($message->offer_cents)
          <span class="badge">Offer ${{ number_format($message->offer_cents / 100) }}</span>
        @endif
        <span class="muted">{{ $message->created_at->diffForHumans() }}</span>
        @if ($message->sender_id === auth()->id() && $message->isReadByOther($chat))
          <span class="muted">Seen</span>
        @endif
      </p>
      @if ($message->offer && $message->offer->isPending())
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
          @if ($chat->seller_id === auth()->id())
            <button class="btn" type="button" wire:click="acceptOffer({{ $message->offer->id }})">Accept ${{ number_format($message->offer->amount_cents / 100) }}</button>
            <button class="btn btn-outline" type="button" wire:click="declineOffer({{ $message->offer->id }})">Decline</button>
            <span style="display:flex;gap:4px;">
              <input class="input" type="number" min="1" wire:model="counterCents" placeholder="Counter in cents" style="max-width:160px;">
              <button class="btn btn-outline" type="button" wire:click="counterOffer({{ $message->offer->id }})">Counter</button>
            </span>
          @else
            <button class="btn btn-outline" type="button" wire:click="withdrawOffer({{ $message->offer->id }})">Withdraw offer</button>
          @endif
        </div>
      @endif
    @empty
      <p class="muted">No messages yet. Say hello to the seller.</p>
    @endforelse
  </div>
  @if ($otherTyping)
    <p class="muted">{{ $otherName }} is typing...</p>
  @endif
  <form wire:submit="send">
    <input class="input" type="text" wire:model="body" wire:keydown.debounce.500ms="typing" placeholder="Write a message...">
    @error('body')<span class="error">{{ $message }}</span>@enderror
    <div style="display:flex;gap:8px;margin-top:8px;">
      <input class="input" type="number" min="0" wire:model="offerCents" placeholder="Offer in cents (optional)" style="max-width:200px;">
      <button class="btn btn-outline" type="button" wire:click="sendOffer">Send Offer</button>
      <button class="btn" type="submit">Send</button>
    </div>
  </form>
  <p class="muted" style="margin-top:8px;">Safety: never pay in advance or by wire transfer. Meet in a public place and check the item before paying. <a href="{{ route('safety') }}">Safety tips</a></p>
</div>
