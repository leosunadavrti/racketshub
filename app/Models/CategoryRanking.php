<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryRanking extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_category_id',
        'rankable_type',
        'rankable_id',
        'points',
        'rank',
        'games_played',
        'wins',
        'losses',
    ];

    public function rankable()
    {
        return $this->morphTo();
    }
}
