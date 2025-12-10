<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameInvite extends Model
{
    use HasFactory;

    protected $fillable = [
        'inviter_id',
        'recipient_id',
        'sport_id',
        'location_text',
        'game_time',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'game_time' => 'datetime',
    ];

    /**
     * O utilizador que enviou o convite.
     */
    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    /**
     * O utilizador que recebeu o convite.
     */
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * O desporto para o qual o convite foi feito.
     */
    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }
}
