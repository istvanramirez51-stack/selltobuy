<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $authId = Auth::id();

        $latestChatIds = Chat::where('sender_id', $authId)
            ->orWhere('receiver_id', $authId)
            ->get()
            ->groupBy(function ($chat) use ($authId) {
                return $chat->sender_id == $authId ? $chat->receiver_id : $chat->sender_id;
            })
            ->map(function ($group) {
                return $group->sortByDesc('created_at')->first()->id;
            });

        $chats = Chat::with(['sender', 'receiver'])
            ->whereIn('id', $latestChatIds)
            ->latest()
            ->get();

        return view('chats.index', compact('chats'));
    }

    public function show($id)
    {
        $authId = Auth::id();

        // AMBIL DATA USER LAWAN BICARA DARI DATABASE
        $receiver = User::findOrFail($id);

        $messages = Chat::where(function ($query) use ($authId, $id) {
            $query->where('sender_id', $authId)->where('receiver_id', $id);
        })->orWhere(function ($query) use ($authId, $id) {
            $query->where('sender_id', $id)->where('receiver_id', $authId);
        })->orderBy('created_at', 'asc')->get();

        // KIRIM VARIABEL $receiver KE VIEW
        return view('chats.show', compact('messages', 'receiver'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message'     => 'required|string|max:1000',
        ]);

        Chat::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message,
        ]);

        return redirect()->route('chats.show', $request->receiver_id);
    }
}