<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'photo_url',
        'attributes',
        'settings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'attributes' => 'array',
        'settings' => 'array',
    ];

    /**
     * Um perfil pertence a um usuário.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
