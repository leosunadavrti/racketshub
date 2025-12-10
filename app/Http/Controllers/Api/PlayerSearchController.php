<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @group Procurar Jogadores
 *
 * Procura por jogadores com base em filtros.
 */
class PlayerSearchController extends Controller
{
    /**
     * Procurar Jogadores
     *
     * Procura por jogadores com base em filtros avançados.
     *
     * @authenticated
     * @queryParam q string O nome do jogador a procurar. Example: "João"
     * @queryParam distance integer A distância máxima em quilómetros a partir da localização do utilizador. Example: 25
     * @queryParam sport_id integer O ID do desporto. Example: 1
     * @queryParam skill_level string O nível de habilidade. Example: "Intermédio"
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string',
            'distance' => 'nullable|integer|min:1',
            'sport_id' => 'nullable|integer|exists:sports,id',
            'skill_level' => 'nullable|string',
        ]);

        $user = Auth::user();
        $userLocation = $user->home_location; // O PostGIS irá usar esta localização

        $query = User::query()
            ->with('profile') // Carrega o perfil para mostrar a bio
            ->where('id', '!=', $user->id); // Exclui o próprio utilizador da busca

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        // Filtro de distância (requer a extensão PostGIS no PostgreSQL)
        if ($request->filled('distance') && $userLocation) {
            $distanceInMeters = $request->distance * 1000;
            // Usa a função ST_DWithin para encontrar utilizadores dentro de um raio
            $query->whereRaw(
                "ST_DWithin(home_location, ?, ?)",
                [$userLocation, $distanceInMeters]
            );
        }

        // Adicionar aqui a lógica para filtrar por desporto e nível no futuro,
        // quando o perfil do utilizador tiver essa informação.

        $users = $query->limit(20)->get();

        return response()->json($users);
    }
}
