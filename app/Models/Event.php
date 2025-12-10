<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'name',
        'description',
        'type',
        'sport',
        'ranking_config',
        'cloned_from_event_id',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'ranking_config' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function categories()
    {
        return $this->hasMany(EventCategory::class);
    }

    /**
     * Os patrocinadores deste evento.
     */
    public function sponsors()
    {
        return $this->belongsToMany(Sponsor::class, 'event_sponsors');
    }
}
