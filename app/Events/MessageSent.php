<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    
    public function __construct(public Message $message) {}

    

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->chat_id),
        ];
    }

    
    

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    
    
    
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'message_body' => $this->message->message_body,
            'user_id' => $this->message->user_id,
            'user_name' => $this->message->user->name,
            'created_at' => $this->message->created_at->format('h:i A'),
            'chat_id' => $this->message->chat_id,
        ];
    }
}
