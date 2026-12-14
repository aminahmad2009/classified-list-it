<div>
  @foreach ($messages as $message)
    <p><strong>{{ $message->sender->name }}:</strong> {{ $message->body }}</p>
  @endforeach
  <form wire:submit="send">
    <input type="text" wire:model="body" placeholder="Write a message...">
    <button type="submit">Send</button>
  </form>
</div>
