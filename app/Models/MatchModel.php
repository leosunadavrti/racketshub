<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchModel extends Model
{
    use HasFactory;

    protected $table = 'matches'; // Especifica o nome da tabela

    protected $fillable = [
        'event_category_id',
        'event_group_id',
        'player1_type', 'player1_id',
        'player2_type', 'player2_id',
        'winner_type', 'winner_id',
        'stage',
        'score',
        'status',
        'scheduled_time',
    ];

    protected $casts = [
        'score' => 'array',
        'scheduled_time' => 'datetime',
    ];

    public function player1()
    {
        return $this->morphTo();
    }

    public function player2()
    {
        return $this->morphTo();
    }

    public function winner()
    {
        return $this->morphTo();
    }
}
