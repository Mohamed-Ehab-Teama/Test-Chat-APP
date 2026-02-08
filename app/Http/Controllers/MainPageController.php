<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainPageController extends Controller
{
    //
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())
            // ->with('chats.messages')
            ->paginate(15);

        return view('index', get_defined_vars());
    }
}
