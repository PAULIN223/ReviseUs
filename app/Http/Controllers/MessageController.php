<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a listing of conversations.
     */
    public function index()
    {
        $conversations = Message::where('sender_id', Auth::id())
            ->orWhere('receiver_id', Auth::id())
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) {
                return $message->sender_id === Auth::id() ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages, $userId) {
                $user = User::find($userId);
                $lastMessage = $messages->first();
                $unreadCount = $messages->where('receiver_id', Auth::id())->whereNull('read_at')->count();
                return [
                    'user' => $user,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                ];
            })
            ->values();

        return view('messages.index', compact('conversations'));
    }

    /**
     * Show conversation with a specific user.
     */
    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);

        if ($userId == Auth::id()) {
            abort(403, 'Vous ne pouvez pas vous envoyer des messages à vous-même.');
        }

        // Marquer les messages comme lus
        Message::where('sender_id', $userId)
            ->where('receiver_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::betweenUsers(Auth::id(), $userId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('messages.show', compact('messages', 'otherUser'));
    }

    /**
     * Store a new message.
     */
    public function store(Request $request, $userId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $otherUser = User::findOrFail($userId);

        if ($userId == Auth::id()) {
            abort(403, 'Vous ne pouvez pas vous envoyer des messages à vous-même.');
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $userId,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Message envoyé!');
    }

    /**
     * Get unread messages count for current user.
     */
    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }
}
