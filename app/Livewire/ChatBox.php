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
        $this->validate(['body' => 'required|string|max:2000']);
        $chatService->send($this->chat, auth()->user(), $this->body, $this->offerCents);
        $this->reset(['body', 'offerCents']);
    }

    public function render()
    {
        return view('livewire.chat-box', [
            'messages' => $this->chat->messages()->with('sender')->orderBy('created_at')->get(),
        ]);
    }
}
