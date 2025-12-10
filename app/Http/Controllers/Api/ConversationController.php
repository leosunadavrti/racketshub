<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @group Comunicação
 *
 * APIs para o sistema de chat interno.
 */
class ConversationController extends Controller
{
    /**
     * Listar Conversas
     *
     * Retorna uma lista de todas as conversas do utilizador autenticado.
     *
     * @authenticated
     */
    public function index()
    {
        $user = Auth::user();
        $conversations = $user->conversations()->with('participants', 'messages')->latest('updated_at')->get();
        return response()->json($conversations);
    }

    /**
     * Exibir Conversa
     *
     * Retorna os detalhes e as mensagens de uma conversa específica.
     *
     * @authenticated
     * @urlParam conversation integer required O ID da conversa. Example: 1
     */
    public function show(Conversation $conversation)
    {
        // Garante que o utilizador faz parte da conversa
        if (!$conversation->participants->contains(Auth::user())) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        return response()->json($conversation->load('messages.user'));
    }

    /**
     * Iniciar Nova Conversa
     *
     * Inicia uma nova conversa com outro utilizador.
     * Se uma conversa entre os dois já existir, retorna a conversa existente.
     *
     * @authenticated
     * @bodyParam recipient_id integer required O ID do utilizador com quem iniciar a conversa. Example: 2
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|integer|exists:users,id',
        ]);

        $sender = Auth::user();
        $recipientId = $validated['recipient_id'];

        if ($sender->id == $recipientId) {
            return response()->json(['message' => 'Não pode iniciar uma conversa consigo mesmo.'], 422);
        }

        // Procura por uma conversa existente entre os dois utilizadores
        $conversation = $sender->conversations()
            ->whereHas('participants', function ($query) use ($recipientId) {
                $query->where('user_id', $recipientId);
            })
            ->first();

        if ($conversation) {
            return response()->json($conversation->load('messages.user'));
        }

        // Se não existir, cria uma nova
        $newConversation = Conversation::create();
        $newConversation->participants()->attach([$sender->id, $recipientId]);

        return response()->json($newConversation, 201);
    }

    /**
     * Enviar Mensagem
     *
     * Envia uma nova mensagem para uma conversa existente.
     *
     * @authenticated
     * @urlParam conversation integer required O ID da conversa. Example: 1
     * @bodyParam body string required O conteúdo da mensagem. Example: "Olá! Vamos jogar amanhã?"
     */
    public function storeMessage(Request $request, Conversation $conversation)
    {
        // Garante que o utilizador faz parte da conversa
        if (!$conversation->participants->contains(Auth::user())) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        // Atualiza o timestamp da conversa para que ela apareça no topo da lista
        $conversation->touch();

        return response()->json($message->load('user'), 201);
    }
}
