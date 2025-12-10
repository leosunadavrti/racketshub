<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Double extends Model
{
    use HasFactory;

    protected $fillable = [
        'player1_id',
        'player2_id',
    ];

    /**
     * A dupla tem um jogador 1.
     */
    public function player1()
    {
        return $this->belongsTo(User::class, 'player1_id');
    }

    /**
     * A dupla tem um jogador 2.
     */
    public function player2()
    {
        return $this->belongsTo(User::class, 'player2_id');
    }

    /**
     * Get the display name for the double.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Garante que os jogadores estão carregados para criar o nome
                if (!$this->relationLoaded('player1') || !$this->relationLoaded('player2')) {
                    $this->load('player1', 'player2');
                }

                $player1Name = $this->player1->name ?? 'Jogador 1';
                $player2Name = $this->player2->name ?? 'Jogador 2';

                return "{$player1Name} / {$player2Name}";
            }
        );
    }
}
