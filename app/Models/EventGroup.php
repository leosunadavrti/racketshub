<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventGroup extends Model
{
    use HasFactory;

    protected $fillable = ['event_category_id', 'name'];

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }
}
