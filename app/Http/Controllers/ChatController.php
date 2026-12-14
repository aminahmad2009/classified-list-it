<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Listing;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tab = $request->query('tab', 'all');
        $chats = Chat::with(['listing', 'buyer', 'seller', 'latestMessage'])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->when($tab === 'buying', fn ($q) => $q->where('buyer_id', $user->id))
            ->when($tab === 'selling', fn ($q) => $q->where('seller_id', $user->id))
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('messages.index', compact('chats', 'tab'));
    }

    public function start(Request $request, Listing $listing, ChatService $chatService)
    {
        $chat = $chatService->findOrCreate($listing, $request->user());
        return redirect()->route('messages.show', $chat);
    }

    public function show(Request $request, Chat $chat)
    {
        $this->authorize('view', $chat);
        $chat->load(['listing', 'buyer', 'seller', 'messages.sender']);
        $chat->messages()->where('sender_id', '!=', $request->user()->id)->update(['is_read' => true]);

        return view('messages.show', compact('chat'));
    }

    public function send(Request $request, Chat $chat, ChatService $chatService)
    {
        $this->authorize('view', $chat);
        $data = $request->validate([
            'body' => 'required|string|max:2000',
            'offer_cents' => 'nullable|integer|min:0',
        ]);
        $chatService->send($chat, $request->user(), $data['body'], $data['offer_cents'] ?? null);

        return back();
    }
}
