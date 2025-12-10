<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameInvite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * @group Gestão de Convites de Jogo
 *
 * APIs para enviar e gerir convites para jogos amigáveis.
 */
class GameInviteController extends Controller
{
    /**
     * Listar Convites
     *
     * Retorna uma lista dos convites de jogo enviados e recebidos pelo utilizador autenticado.
     *
     * @authenticated
     */
    public function index()
    {
        $user = Auth::user();

        $sentInvites = GameInvite::where('inviter_id', $user->id)
            ->with('recipient.profile', 'sport')
            ->latest()->get();

        $receivedInvites = GameInvite::where('recipient_id', $user->id)
            ->with('inviter.profile', 'sport')
            ->latest()->get();

        return response()->json([
            'sent' => $sentInvites,
            'received' => $receivedInvites,
        ]);
    }

    /**
     * Enviar Convite de Jogo
     *
     * Envia um convite para um jogo amigável a outro utilizador.
     *
     * @authenticated
     * @bodyParam recipient_id integer required O ID do utilizador a convidar. Example: 2
     * @bodyParam sport_id integer required O ID do desporto. Example: 1
     * @bodyParam location_text string required O local sugerido para o jogo. Example: "Clube de Ténis Central"
     * @bodyParam game_time datetime required A data e hora sugeridas para o jogo. Example: "2025-08-10 18:00:00"
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|integer|exists:users,id',
            'sport_id' => 'required|integer|exists:sports,id',
            'location_text' => 'required|string|max:255',
            'game_time' => 'required|date|after:now',
        ]);

        if ($validated['recipient_id'] === Auth::id()) {
            return response()->json(['message' => 'Não pode enviar um convite para si mesmo.'], 422);
        }

        $invite = GameInvite::create([
            'inviter_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
            'sport_id' => $validated['sport_id'],
            'location_text' => $validated['location_text'],
            'game_time' => $validated['game_time'],
        ]);

        return response()->json($invite->load('inviter', 'recipient', 'sport'), 201);
    }

    /**
     * Responder a um Convite
     *
     * Permite que o destinatário de um convite o aceite ou recuse.
     *
     * @authenticated
     * @urlParam invite integer required O ID do convite ao qual responder. Example: 1
     * @bodyParam status string required A resposta ao convite. Valores possíveis: `accepted`, `declined`. Example: "accepted"
     */
    public function respond(Request $request, GameInvite $invite)
    {
        // Garante que apenas o destinatário pode responder
        if ($invite->recipient_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado a responder a este convite.'], 403);
        }

        if ($invite->status !== 'pending') {
            return response()->json(['message' => 'Este convite já foi respondido.'], 422);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'declined'])],
        ]);

        $invite->update(['status' => $validated['status']]);

        // Aqui pode adicionar lógica futura, como criar uma notificação para o remetente.

        return response()->json($invite);
    }

    /**
     * Cancelar Convite Enviado
     *
     * Permite que o remetente de um convite pendente o cancele.
     *
     * @authenticated
     * @urlParam invite integer required O ID do convite a cancelar. Example: 1
     */
    public function destroy(GameInvite $invite)
    {
        // Garante que apenas quem enviou pode cancelar
        if ($invite->inviter_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado a cancelar este convite.'], 403);
        }

        if ($invite->status !== 'pending') {
            return response()->json(['message' => 'Não pode cancelar um convite que já foi respondido.'], 422);
        }

        $invite->delete();

        return response()->json(null, 204);
    }
}
