<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_category_id',
        'event_group_id',
        'registrable_id',
        'registrable_type',
        'status',
    ];

    public function registrable()
    {
        return $this->morphTo();
    }
}
