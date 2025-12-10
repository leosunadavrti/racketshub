<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'body',
    ];

    /**
     * Uma mensagem pertence a uma conversa.
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Uma mensagem foi enviada por um utilizador.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
