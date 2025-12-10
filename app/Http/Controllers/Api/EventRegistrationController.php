<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Double;
use App\Models\EventCategory;
use App\Models\EventRegistration;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @group Gestão de Inscrições em Eventos
 *
 * APIs para os participantes se inscreverem e cancelarem a inscrição em categorias de eventos.
 */
class EventRegistrationController extends Controller
{
    /**
     * Inscrever-se numa Categoria
     *
     * Regista um participante (utilizador, dupla ou equipa) numa categoria de um evento.
     * O tipo de participante deve corresponder ao tipo de evento.
     * Para eventos de duplas ou equipas, o utilizador autenticado deve ser um dos membros.
     *
     * @authenticated
     * @urlParam category integer required O ID da categoria na qual se inscrever. Example: 1
     * @bodyParam registrable_id integer O ID da dupla ou equipa a inscrever. Não é necessário para eventos individuais. Example: 5
     */
    public function register(Request $request, EventCategory $category)
    {
        $user = Auth::user();
        $event = $category->event;
        $registrable = null;

        // Valida o tipo de inscrição com base no tipo de evento
        switch ($event->type) {
            case 'individual':
                $registrable = $user;
                break;

            case 'doubles':
                $request->validate(['registrable_id' => 'required|integer|exists:doubles,id']);
                $registrable = Double::find($request->registrable_id);
                // Garante que o utilizador autenticado pertence à dupla
                if ($registrable->player1_id !== $user->id && $registrable->player2_id !== $user->id) {
                    return response()->json(['message' => 'Não pertence a esta dupla.'], 403);
                }
                break;

            case 'teams':
                $request->validate(['registrable_id' => 'required|integer|exists:teams,id']);
                $registrable = Team::find($request->registrable_id);
                // Garante que o utilizador autenticado pertence à equipa
                if (!$registrable->members->contains($user)) {
                    return response()->json(['message' => 'Não pertence a esta equipa.'], 403);
                }
                break;
        }

        // Verifica se já existe uma inscrição
        $existingRegistration = $category->registrations()
            ->where('registrable_id', $registrable->id)
            ->where('registrable_type', get_class($registrable))
            ->exists();

        if ($existingRegistration) {
            return response()->json(['message' => 'Este participante já está inscrito nesta categoria.'], 422);
        }

        // Cria a inscrição polimórfica
        $registration = $category->registrations()->create([
            'registrable_id' => $registrable->id,
            'registrable_type' => get_class($registrable),
            'status' => 'confirmed', // Pode ser alterado para 'pending' se houver pagamento
        ]);

        return response()->json($registration, 201);
    }

    /**
     * Cancelar Inscrição
     *
     * Remove a inscrição de um participante de uma categoria.
     *
     * @authenticated
     * @urlParam registration integer required O ID da inscrição a ser cancelada. Example: 1
     */
    public function unregister(EventRegistration $registration)
    {
        $user = Auth::user();
        $registrable = $registration->registrable;

        // Verifica se o utilizador tem permissão para cancelar
        $isAllowed = false;
        if ($registrable instanceof \App\Models\User && $registrable->id === $user->id) {
            $isAllowed = true;
        } elseif ($registrable instanceof \App\Models\Double && ($registrable->player1_id === $user->id || $registrable->player2_id === $user->id)) {
            $isAllowed = true;
        } elseif ($registrable instanceof \App\Models\Team && $registrable->captain_id === $user->id) {
            $isAllowed = true; // Apenas o capitão pode cancelar a inscrição da equipa
        }

        if (!$isAllowed) {
            return response()->json(['message' => 'Não autorizado a cancelar esta inscrição.'], 403);
        }

        $registration->delete();

        return response()->json(null, 204);
    }
}
