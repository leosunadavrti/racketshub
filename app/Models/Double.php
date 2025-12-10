<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Double extends Model
{
    use HasFactory;

    protected $fillable = [
        'player1_id',
        'player2_id',
    ];

    /**
     * A dupla tem um jogador 1.
     */
    public function player1()
    {
        return $this->belongsTo(User::class, 'player1_id');
    }

    /**
     * A dupla tem um jogador 2.
     */
    public function player2()
    {
        return $this->belongsTo(User::class, 'player2_id');
    }
}
