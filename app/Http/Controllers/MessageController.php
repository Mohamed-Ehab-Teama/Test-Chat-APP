<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Pusher\Pusher;

class MessageController extends Controller
{
    //
    public function store(Request $request)
    {
        try {
            $request->validate([
                'chat_id'       => 'required|exists:chats,id',
                'message_body'  => 'required|string',
            ]);

            $mess = Message::create([
                'chat_id'           => $request->chat_id,
                'user_id'           => Auth::id(),
                'message_body'      => $request->message_body,
            ]);

            // broadcast(new MessageSent($mess))
            //     ->toOthers();


            $pusher = new Pusher("338a67c913cc4dd70e1f", "b35ee600e69912138c00", "2111060", array('cluster' => 'eu'));

            $pusher->trigger("private-chat.". $request->chat_id , 'message.sent', array('message' => $request->message_body));

            if ($mess) {
                return response()->json([
                    'id' => $mess->id,
                    'message_body' => $mess->message_body,
                    'user_id' => $mess->user_id,
                    'user_name' => Auth::user()->name,
                    'created_at' => $mess->created_at->format('h:i A'),
                    'chat_id' => $mess->chat_id,
                ]);
            }
            // 
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
