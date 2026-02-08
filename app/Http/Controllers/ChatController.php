<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    //

    public function openChat(User $user)
    {
        $authUser = auth()->user();

        $users = User::where('id', '!=', Auth::id())
            ->with('chats.messages')
            ->paginate(15);

        $chat = Chat::whereHas('users', function ($q) use ($authUser) {
            $q->where('user_id', $authUser->id);
        })->whereHas('users', function ($qe) use ($user) {
            $qe->where('user_id', $user->id);
        })->first();

        if (! $chat) {
            $chat = Chat::create();
            $chat->users()->attach([$authUser->id, $user->id]);
        }


        return view('chat', [
            'users' => $users,
            'chat' => $chat,
            'authUser' => $authUser,
            'otherUser' => $user,
            'messages' => $chat->messages()->with('user')->get(),
        ]);
    }
}
