<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'sponsor_id',
        'code',
        'discount_type',
        'value',
        'max_uses',
        'uses',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * O patrocinador que criou este voucher.
     */
    public function sponsor()
    {
        return $this->belongsTo(Sponsor::class);
    }
}
