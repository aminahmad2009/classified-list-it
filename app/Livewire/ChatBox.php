<?php

namespace App\Livewire;

use App\Models\Chat;
use App\Services\ChatService;
use Livewire\Component;

class ChatBox extends Component
{
    public Chat $chat;
    public string $body = '';
    public ?int $offerCents = null;

    public function send(ChatService $chatService): void
    {
        $this->validate([
            'body' => 'required|string|max:2000',
            'offerCents' => 'nullable|integer|min:0|max:100000000',
        ]);
        $chatService->send($this->chat, auth()->user(), $this->body, $this->offerCents);
        $this->reset(['body', 'offerCents']);
    }

    public function sendOffer(ChatService $chatService): void
    {
        $this->validate([
            'offerCents' => 'required|integer|min:1|max:100000000',
            'body' => 'nullable|string|max:2000',
        ]);
        $body = $this->body !== '' ? $this->body : 'I would like to offer $' . number_format($this->offerCents / 100) . ' for this item.';
        $chatService->send($this->chat, auth()->user(), $body, $this->offerCents);
        $this->reset(['body', 'offerCents']);
    }

    public function render()
    {
        return view('livewire.chat-box', [
            'messages' => $this->chat->messages()->with('sender')->orderBy('created_at')->get(),
        ]);
    }
}
