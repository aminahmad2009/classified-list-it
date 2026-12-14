<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Listing;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request, ChatService $chatService)
    {
        $user = $request->user();
        $tab = $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));
        $chats = Chat::with(['listing', 'buyer', 'seller', 'latestMessage', 'messages'])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->when($tab === 'buying', fn ($q) => $q->where('buyer_id', $user->id))
            ->when($tab === 'selling', fn ($q) => $q->where('seller_id', $user->id))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%' . strtolower($search) . '%';
                $q->where(function ($sq) use ($term) {
                    $sq->whereHas('listing', fn ($lq) => $lq->whereRaw('LOWER(title) LIKE ?', [$term]))
                        ->orWhereHas('messages', fn ($mq) => $mq->whereRaw('LOWER(body) LIKE ?', [$term]));
                });
            })
            ->orderByDesc('last_message_at')
            ->paginate(20);
        $unreadCount = $chatService->unreadCount($user);

        return view('messages.index', compact('chats', 'tab', 'search', 'unreadCount'));
    }

    public function start(Request $request, Listing $listing, ChatService $chatService)
    {
        try {
            $chat = $chatService->findOrCreate($listing, $request->user());
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return redirect()->route('messages.show', $chat);
    }

    public function show(Request $request, Chat $chat, ChatService $chatService)
    {
        $this->authorize('view', $chat);
        $chat->load(['listing', 'buyer', 'seller', 'messages.sender', 'messages.offer', 'offers']);
        $chatService->markRead($chat, $request->user());

        return view('messages.show', compact('chat'));
    }

    public function send(Request $request, Chat $chat, ChatService $chatService)
    {
        $this->authorize('view', $chat);
        $data = $request->validate([
            'body' => 'required|string|max:2000',
            'offer_cents' => 'nullable|integer|min:0',
        ]);
        try {
            $chatService->send($chat, $request->user(), $data['body'], $data['offer_cents'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }

        return back();
    }

    public function typing(Request $request, Chat $chat, ChatService $chatService)
    {
        $this->authorize('view', $chat);
        $chatService->setTyping($chat, $request->user());
        return response()->json(['ok' => true]);
    }

    public function apiIndex(Request $request, ChatService $chatService)
    {
        $user = $request->user();
        $chats = Chat::with(['listing', 'buyer', 'seller', 'latestMessage'])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->orderByDesc('last_message_at')->limit(50)->get();
        return response()->json([
            'unread_count' => $chatService->unreadCount($user),
            'chats' => $chats->map(fn ($c) => [
                'id' => $c->id,
                'listing_id' => $c->listing_id,
                'listing_title' => $c->listing->title,
                'other_party' => $c->otherParty($user)->name,
                'last_message' => $c->latestMessage?->body,
                'unread' => $c->unreadCountFor($user),
                'last_message_at' => $c->last_message_at,
            ]),
        ]);
    }

    public function apiShow(Request $request, Chat $chat, ChatService $chatService)
    {
        $this->authorize('view', $chat);
        $chatService->markRead($chat, $request->user());
        $chat->load(['messages.sender', 'messages.offer', 'offers']);
        return response()->json([
            'chat' => [
                'id' => $chat->id,
                'listing_id' => $chat->listing_id,
                'listing_title' => $chat->listing->title,
                'other_party_typing' => $chatService->isTyping($chat, $request->user()),
            ],
            'messages' => $chat->messages->map(fn ($m) => [
                'id' => $m->id,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->name,
                'body' => $m->body,
                'offer_cents' => $m->offer_cents,
                'offer_status' => $m->offer?->status,
                'is_read' => (bool) $m->is_read,
                'created_at' => $m->created_at,
            ]),
            'offers' => $chat->offers->map(fn ($o) => [
                'id' => $o->id,
                'amount_cents' => $o->amount_cents,
                'status' => $o->status,
                'buyer_id' => $o->buyer_id,
            ]),
        ]);
    }
}
