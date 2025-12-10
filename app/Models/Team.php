<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'captain_id',
        'logo_url',
    ];

    /**
     * Uma equipa tem um capitão (que é um User).
     */
    public function captain()
    {
        return $this->belongsTo(User::class, 'captain_id');
    }

    /**
     * Uma equipa tem muitos membros (Users).
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'team_members');
    }
}
