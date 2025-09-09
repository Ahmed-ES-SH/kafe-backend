<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'message',
        'message_type',
        'attachment',
        'conversation_id',
        'is_read',
        'sender_id',
        'receiver_id',
    ];



    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }


    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
