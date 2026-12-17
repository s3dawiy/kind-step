<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $conversations = Conversation::whereHas('messages', function ($query) use ($user) {
            $query->where('from_user_id', $user->id)
                  ->orWhere('to_user_id', $user->id);
        })->with(['messages' => function ($query) {
            $query->latest();
        }])->get();

        return view('messages.index', compact('conversations'));
    }

    public function show($id)
    {
        $userId = Auth::id();

        $conversation = Conversation::with(['messages' => function ($query) {
            $query->oldest();
        }])->whereHas('messages', function ($query) use ($userId) {
            $query->where('from_user_id', $userId)
                  ->orWhere('to_user_id', $userId);
        })->find($id);

        if (!$conversation) {
            abort(403, 'Unauthorized: You are not a participant in this conversation.');
        }

        // Mark messages as read
        Message::where('conversation_id', $id)
            ->where('to_user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('messages.show', compact('conversation'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'body' => 'required|string',
            'conversation_id' => 'nullable|exists:conversations,id',
        ]);

        $conversationId = $request->conversation_id;

        if (!$conversationId) {
            $conversation = Conversation::create([
                'subject' => $request->subject ?? 'Direct Message',
            ]);
            $conversationId = $conversation->id;
        }

        Message::create([
            'conversation_id' => $conversationId,
            'from_user_id' => Auth::id(),
            'to_user_id' => $request->to_user_id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Message sent!');
    }
}
