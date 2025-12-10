<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @group Gestão de Patrocinadores
 *
 * APIs para criar e gerir patrocinadores e associá-los a eventos.
 */
class SponsorController extends Controller
{
    /**
     * Listar Patrocinadores
     *
     * Retorna uma lista de todos os patrocinadores disponíveis na plataforma.
     *
     * @authenticated
     */
    public function index()
    {
        return response()->json(Sponsor::all());
    }

    /**
     * Criar Novo Patrocinador
     *
     * Regista uma nova empresa como patrocinadora na plataforma.
     *
     * @authenticated
     * @bodyParam name string required O nome do patrocinador. Example: "Marca Desportiva Inc."
     * @bodyParam website_url string nullable O site do patrocinador. Example: "https://marcadesportiva.com"
     * @bodyParam description string nullable Uma breve descrição do patrocinador.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:sponsors',
            'website_url' => 'nullable|url',
            'description' => 'nullable|string',
            // Adicionar validação de upload de logo no futuro
        ]);

        $sponsor = Sponsor::create($validated);

        return response()->json($sponsor, 201);
    }

    /**
     * Associar Patrocinador a um Evento
     *
     * Associa um patrocinador existente a um evento.
     * Apenas o criador do evento pode realizar esta ação.
     *
     * @authenticated
     * @urlParam event integer required O ID do evento. Example: 1
     * @bodyParam sponsor_id integer required O ID do patrocinador a ser associado. Example: 1
     */
    public function attachSponsor(Request $request, Event $event)
    {
        if ($event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'sponsor_id' => 'required|integer|exists:sponsors,id',
        ]);

        // Evita associações duplicadas
        if ($event->sponsors()->where('sponsor_id', $validated['sponsor_id'])->exists()) {
            return response()->json(['message' => 'Este patrocinador já está associado a este evento.'], 422);
        }

        $event->sponsors()->attach($validated['sponsor_id']);

        return response()->json($event->sponsors);
    }

    /**
     * Desassociar Patrocinador de um Evento
     *
     * Remove a associação de um patrocinador de um evento.
     * Apenas o criador do evento pode realizar esta ação.
     *
     * @authenticated
     * @urlParam event integer required O ID do evento. Example: 1
     * @urlParam sponsor integer required O ID do patrocinador a ser desassociado. Example: 1
     */
    public function detachSponsor(Event $event, Sponsor $sponsor)
    {
        if ($event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $event->sponsors()->detach($sponsor->id);

        return response()->json(null, 204);
    }
}
