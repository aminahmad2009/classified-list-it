<?php

namespace App\Livewire;

use App\Models\Offer;
use App\Models\Chat;
use App\Services\ChatService;
use App\Services\OfferService;
use Livewire\Component;

class ChatBox extends Component
{
    public Chat $chat;
    public string $body = '';
    public ?int $offerCents = null;
    public ?int $counterCents = null;
    public ?int $counterOfferId = null;

    public function send(ChatService $chatService): void
    {
        $this->validate([
            'body' => 'required|string|max:2000',
            'offerCents' => 'nullable|integer|min:0|max:100000000',
        ]);
        try {
            $chatService->send($this->chat, auth()->user(), $this->body, $this->offerCents);
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
            return;
        }
        $this->reset(['body', 'offerCents']);
    }

    public function sendOffer(OfferService $offers): void
    {
        $this->validate([
            'offerCents' => 'required|integer|min:1|max:100000000',
            'body' => 'nullable|string|max:2000',
        ]);
        try {
            $offers->create($this->chat, auth()->user(), $this->offerCents, $this->body !== '' ? $this->body : null);
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
            return;
        }
        $this->reset(['body', 'offerCents']);
    }

    public function acceptOffer(Offer $offer, OfferService $offers): void
    {
        try {
            $offers->accept($offer, auth()->user());
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
        }
    }

    public function declineOffer(Offer $offer, OfferService $offers): void
    {
        try {
            $offers->decline($offer, auth()->user());
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
        }
    }

    public function counterOffer(Offer $offer, OfferService $offers): void
    {
        $this->validate(['counterCents' => 'required|integer|min:1|max:100000000']);
        try {
            $offers->counter($offer, auth()->user(), $this->counterCents);
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
            return;
        }
        $this->reset(['counterCents', 'counterOfferId']);
    }

    public function withdrawOffer(Offer $offer, OfferService $offers): void
    {
        try {
            $offers->withdraw($offer, auth()->user());
        } catch (\DomainException $e) {
            $this->addError('body', $e->getMessage());
        }
    }

    public function typing(ChatService $chatService): void
    {
        $chatService->setTyping($this->chat, auth()->user());
    }

    public function render(ChatService $chatService)
    {
        $other = $this->chat->otherParty(auth()->user());
        return view('livewire.chat-box', [
            'messages' => $this->chat->messages()->with(['sender', 'offer'])->orderBy('created_at')->get(),
            'otherTyping' => $other ? $chatService->isTyping($this->chat, $other) : false,
            'otherName' => $other?->name,
        ]);
    }
}
