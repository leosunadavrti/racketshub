<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Uma conversa tem muitas mensagens.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Uma conversa tem muitos participantes (utilizadores).
     */
    public function participants()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
