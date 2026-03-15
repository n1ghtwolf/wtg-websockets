<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    protected ChatService $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function index()
    {
        $users = $this->chatService->getOtherUsers(auth()->id());
        return view('chat.index', compact('users'));
    }

    public function fetchMessages(User $user)
    {
        $messages = $this->chatService->getMessageHistory(auth()->id(), $user->id);
        return response()->json($messages);
    }

    public function sendMessage(Request $request, User $user)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $message = $this->chatService->sendMessage(
            auth()->id(),
            $user->id,
            $request->message
        );

        return response()->json($message);
    }
}
