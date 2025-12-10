<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;

/**
 * @group Visualização de Torneios
 *
 * Endpoints públicos para visualizar o andamento de um torneio.
 */
class CategoryViewController extends Controller
{
    /**
     * Listar Jogos da Categoria
     *
     * Retorna uma lista de todos os jogos (agendados e concluídos) de uma categoria específica.
     *
     * @urlParam category integer required O ID da categoria. Example: 1
     */
    public function getMatches(EventCategory $category)
    {
        $matches = $category->matches()
            ->with(['player1', 'player2', 'winner']) // Carrega os dados dos participantes
            ->orderBy('scheduled_time', 'asc')
            ->get();

        return response()->json($matches);
    }

    /**
     * Exibir Ranking da Categoria
     *
     * Retorna a tabela de classificação (ranking) atualizada para uma categoria,
     * ordenada por pontos.
     *
     * @urlParam category integer required O ID da categoria. Example: 1
     */
    public function getRanking(EventCategory $category)
    {
        $ranking = $category->rankings()
            ->with('rankable') // Carrega os dados do participante (User, Double ou Team)
            ->orderBy('points', 'desc')
            ->orderBy('wins', 'desc')
            ->get();

        return response()->json($ranking);
    }
}
