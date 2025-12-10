<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * @group Gestão de Categorias de Eventos
 *
 * APIs para gerir as categorias dentro de um evento.
 */
class EventCategoryController extends Controller
{
    /**
     * Adicionar Categoria a um Evento
     *
     * Cria uma nova categoria dentro de um evento existente.
     * Apenas o criador do evento pode adicionar categorias.
     *
     * @authenticated
     * @urlParam event integer required O ID do evento ao qual a categoria será adicionada. Example: 1
     * @bodyParam name string required O nome da categoria. Example: "Singulares Masculino - Classe A"
     * @bodyParam format string required O formato da categoria. Valores possíveis: `simples`, `grupos_e_playoff`. Example: "grupos_e_playoff"
     * @bodyParam max_participants integer nullable O número máximo de participantes/equipas. Example: 16
     */
    public function store(Request $request, Event $event)
    {
        // Garante que apenas o criador do evento pode adicionar categorias
        if ($event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => ['required', Rule::in(['simples', 'grupos_e_playoff'])],
            'max_participants' => 'nullable|integer|min:2',
        ]);

        $category = $event->categories()->create($validated);

        return response()->json($category, 201);
    }

    /**
     * Atualizar Categoria
     *
     * Atualiza os detalhes de uma categoria de um evento.
     * Apenas o criador do evento pode atualizar.
     *
     * @authenticated
     * @urlParam category integer required O ID da categoria a ser atualizada. Example: 1
     * @bodyParam name string O novo nome da categoria.
     * @bodyParam format string O novo formato da categoria.
     * @bodyParam max_participants integer O novo número máximo de participantes.
     */
    public function update(Request $request, EventCategory $category)
    {
        // Garante que apenas o criador do evento pode editar a categoria
        if ($category->event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'format' => ['sometimes', 'required', Rule::in(['simples', 'grupos_e_playoff'])],
            'max_participants' => 'nullable|integer|min:2',
        ]);

        $category->update($validated);

        return response()->json($category);
    }

    /**
     * Apagar Categoria
     *
     * Apaga permanentemente uma categoria de um evento.
     * Apenas o criador do evento pode apagar.
     *
     * @authenticated
     * @urlParam category integer required O ID da categoria a ser apagada. Example: 1
     */
    public function destroy(EventCategory $category)
    {
        // Garante que apenas o criador do evento pode apagar a categoria
        if ($category->event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        // Adicionar lógica de verificação (ex: não apagar se já houver inscritos) aqui no futuro
        $category->delete();

        return response()->json(null, 204);
    }
}
