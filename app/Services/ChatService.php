<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ChatService
{
    /**
     * Get all users except the currently authenticated user.
     */
    public function getOtherUsers(int $currentUserId): Collection
    {
        return User::excludeUser($currentUserId)->get();
    }

    /**
     * Get message history between two users.
     */
    public function getMessageHistory(int $userOneId, int $userTwoId): Collection
    {
        return Message::conversation($userOneId, $userTwoId)
            ->oldest()
            ->get();
    }

    /**
     * Send a message from one user to another and broadcast it.
     */
    public function sendMessage(int $senderId, int $receiverId, string $messageText): Message
    {
        $message = Message::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $messageText,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return $message;
    }
}
