<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $table = 'chats';


    public function messages()
    {
        return $this->hasMany(Message::class, 'chat_id');
    }


    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'chat_user',
            'chat_id',
            'user_id',
            'id',
            'id'
        );
    }
}
