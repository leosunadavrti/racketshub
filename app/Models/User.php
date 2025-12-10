<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'home_location',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Um utilizador tem um perfil.
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Um utilizador pode ser capitão de várias equipas.
     */
    public function captainedTeams()
    {
        return $this->hasMany(Team::class, 'captain_id');
    }

    /**
     * Um utilizador pode pertencer a várias equipas.
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_members');
    }

    /**
     * Um utilizador pode participar em várias conversas.
     */
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class)->withTimestamps();
    }
}
