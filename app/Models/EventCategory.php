<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'format',
        'max_participants',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function groups()
    {
        return $this->hasMany(EventGroup::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function matches()
    {
        return $this->hasMany(MatchModel::class);
    }

    public function rankings()
    {
        return $this->hasMany(CategoryRanking::class);
    }
}
