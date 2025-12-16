<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();
        return view('chatbot', compact('messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'is_user' => 'required|boolean'
        ]);

        $message = ChatMessage::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'is_user' => $request->is_user
        ]);

        return response()->json($message);
    }

    public function getMessages()
    {
        $messages = ChatMessage::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();
        return response()->json($messages);
    }
}
