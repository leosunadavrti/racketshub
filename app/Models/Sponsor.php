<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo_url',
        'website_url',
        'description',
    ];

    /**
     * Os eventos que este patrocinador apoia.
     */
    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_sponsors');
    }

    /**
     * Os vouchers criados por este patrocinador.
     */
    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }
}
