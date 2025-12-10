<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryRanking;
use App\Models\EventCategory;
use App\Models\MatchModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @group Gestão de Jogos
 *
 * APIs para gerar e gerir os jogos de um evento.
 */
class MatchController extends Controller
{
    /**
     * Gerar Jogos da Categoria
     *
     * Gera automaticamente os jogos para todos os inscritos numa categoria,
     * com base no formato definido (ex: fase de grupos).
     * Apenas o criador do evento pode realizar esta ação.
     *
     * @authenticated
     * @urlParam category integer required O ID da categoria para a qual gerar os jogos. Example: 1
     * @bodyParam num_groups integer O número de grupos para dividir os participantes (apenas para o formato `grupos_e_playoff`). Example: 4
     */
    public function generateMatches(Request $request, EventCategory $category)
    {
        // 1. Validação e Autorização
        if ($category->event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        if ($category->matches()->exists()) {
            return response()->json(['message' => 'Os jogos para esta categoria já foram gerados.'], 422);
        }

        $registrations = $category->registrations()->get();

        if ($registrations->count() < 2) {
            return response()->json(['message' => 'São necessários pelo menos 2 participantes para gerar os jogos.'], 422);
        }

        // 2. Lógica de Geração com base no formato
        switch ($category->format) {
            case 'grupos_e_playoff':
                $this->generateGroupStageMatches($request, $category, $registrations);
                break;
            case 'simples':
                // A lógica para eliminação simples (mata-mata) será adicionada aqui no futuro
                return response()->json(['message' => 'O formato de eliminação simples ainda não está implementado.'], 501);
                break;
        }

        return response()->json([
            'message' => 'Jogos gerados com sucesso!',
            'match_count' => $category->matches()->count()
        ]);
    }

    /**
     * Atualizar Resultado do Jogo
     *
     * Atualiza o resultado de um jogo e recalcula o ranking da categoria.
     * Apenas o criador do evento ou um dos participantes do jogo podem realizar esta ação.
     *
     * @authenticated
     * @urlParam match integer required O ID do jogo a ser atualizado. Example: 1
     * @bodyParam score object required O resultado do jogo.
     * @bodyParam score.player1 integer required Pontuação do jogador 1. Example: 6
     * @bodyParam score.player2 integer required Pontuação do jogador 2. Example: 4
     * @bodyParam winner_id integer required O ID do participante vencedor (User, Double ou Team). Example: 1
     */
    public function updateScore(Request $request, MatchModel $match)
    {
        $user = Auth::user();
        $eventCreatorId = $match->eventCategory->event->creator_id;

        // Verifica se o utilizador autenticado é um dos jogadores ou o criador do evento
        $isPlayer = ($match->player1_type === get_class($user) && $match->player1_id === $user->id) ||
            ($match->player2_type === get_class($user) && $match->player2_id === $user->id);

        if ($user->id !== $eventCreatorId && !$isPlayer) {
            return response()->json(['message' => 'Não autorizado a atualizar este jogo.'], 403);
        }

        $validated = $request->validate([
            'score' => 'required|array',
            'score.player1' => 'required|integer',
            'score.player2' => 'required|integer',
            'winner_id' => 'required|integer',
        ]);

        // Determina quem é o vencedor e o perdedor
        if ($validated['winner_id'] == $match->player1_id) {
            $winner = $match->player1;
            $loser = $match->player2;
        } elseif ($validated['winner_id'] == $match->player2_id) {
            $winner = $match->player2;
            $loser = $match->player1;
        } else {
            return response()->json(['message' => 'O vencedor especificado não é um participante deste jogo.'], 422);
        }

        DB::transaction(function () use ($match, $validated, $winner, $loser) {
            // 1. Atualiza o jogo
            $match->update([
                'score' => $validated['score'],
                'winner_type' => get_class($winner),
                'winner_id' => $winner->id,
                'status' => 'completed',
            ]);

            // 2. Atualiza o ranking dos participantes
            $this->updateRanking($match->event_category_id, $winner, true);
            $this->updateRanking($match->event_category_id, $loser, false);
        });

        return response()->json(['message' => 'Resultado do jogo atualizado com sucesso.']);
    }

    /**
     * Lógica para gerar a fase de grupos.
     */
    private function generateGroupStageMatches(Request $request, EventCategory $category, $registrations)
    {
        $validated = $request->validate([
            'num_groups' => 'required|integer|min:1',
        ]);
        $numGroups = $validated['num_groups'];

        // Cria os grupos na base de dados
        $groups = [];
        for ($i = 1; $i <= $numGroups; $i++) {
            $groups[] = $category->groups()->create(['name' => 'Grupo ' . chr(64 + $i)]);
        }

        // Distribui os inscritos aleatoriamente pelos grupos
        $shuffledRegistrations = $registrations->shuffle();
        $groupIndex = 0;
        foreach ($shuffledRegistrations as $registration) {
            $registration->event_group_id = $groups[$groupIndex]->id;
            $registration->save();
            $groupIndex = ($groupIndex + 1) % $numGroups;
        }

        // Gera os jogos (round-robin) para cada grupo
        $matchesToCreate = [];
        foreach ($groups as $group) {
            $groupRegistrations = $shuffledRegistrations->where('event_group_id', $group->id)->values();
            $participantCount = $groupRegistrations->count();

            if ($participantCount < 2) continue;

            for ($i = 0; $i < $participantCount; $i++) {
                for ($j = $i + 1; $j < $participantCount; $j++) {
                    $player1 = $groupRegistrations[$i]->registrable;
                    $player2 = $groupRegistrations[$j]->registrable;

                    $matchesToCreate[] = [
                        'event_category_id' => $category->id,
                        'event_group_id' => $group->id,
                        'player1_type' => get_class($player1),
                        'player1_id' => $player1->id,
                        'player2_type' => get_class($player2),
                        'player2_id' => $player2->id,
                        'stage' => 'grupo',
                        'status' => 'scheduled',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        // Insere todos os jogos na base de dados de uma só vez
        if (!empty($matchesToCreate)) {
            MatchModel::insert($matchesToCreate);
        }
    }

    /**
     * Atualiza a tabela de ranking para um participante.
     */
    private function updateRanking($categoryId, $participant, bool $isWinner)
    {
        $ranking = CategoryRanking::firstOrCreate(
            [
                'event_category_id' => $categoryId,
                'rankable_type' => get_class($participant),
                'rankable_id' => $participant->id,
            ]
        );

        $ranking->increment('games_played');

        if ($isWinner) {
            $ranking->increment('wins');
            $ranking->increment('points', 3); // Exemplo: 3 pontos por vitória
        } else {
            $ranking->increment('losses');
        }
    }
}
