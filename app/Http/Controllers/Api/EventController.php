<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * @group Gestão de Eventos
 *
 * APIs para criar e gerir eventos.
 */
class EventController extends Controller
{
    /**
     * Listar Eventos
     *
     * Retorna uma lista dos eventos criados pelo utilizador autenticado.
     *
     * @authenticated
     */
    public function index()
    {
        $events = Event::where('creator_id', Auth::id())->with('categories')->latest()->get();
        return response()->json($events);
    }

    /**
     * Criar Novo Evento com Regras e Categorias
     *
     * Cria um novo evento, as suas regras de pontuação e as suas categorias.
     *
     * @authenticated
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => ['required', Rule::in(['singles', 'doubles', 'mixed', 'teams'])],
            'sport' => 'required|string',
            'rules' => 'nullable|array',
            'start_date' => 'nullable|date',
            'categories' => 'required|array|min:1',
            'categories.*.name' => 'required|string|max:255',
            'categories.*.format' => ['required', Rule::in(['simples', 'grupos_e_playoff'])],
            'categories.*.max_participants' => 'nullable|integer|min:2',
        ]);

        $event = DB::transaction(function () use ($validated) {
            $eventData = collect($validated)->except(['categories', 'rules'])->toArray();

            $event = Event::create($eventData + [
                    'creator_id' => Auth::id(),
                    'ranking_config' => $validated['rules'] ?? null,
                ]);

            $event->categories()->createMany($validated['categories']);

            return $event;
        });

        return response()->json($event->load('categories'), 201);
    }

    /**
     * Exibir Evento
     *
     * Retorna os detalhes de um evento específico, incluindo o seu criador.
     *
     * @authenticated
     * @urlParam event integer required O ID do evento. Example: 1
     */
    public function show(Event $event)
    {
        return response()->json($event->load('creator', 'sponsors', 'categories.registrations.registrable'));
    }

    /**
     * Atualizar Evento
     *
     * Atualiza os detalhes de um evento existente, incluindo as suas categorias.
     *
     * @authenticated
     * @urlParam event integer required O ID do evento a ser atualizado. Example: 1
     */
    public function update(Request $request, Event $event)
    {
        // Garante que apenas o criador pode editar
        if ($event->creator_id !== Auth::id()) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => ['required', Rule::in(['singles', 'doubles', 'mixed', 'teams'])],
            'sport' => 'required|string',
            'rules' => 'nullable|array',
            'start_date' => 'nullable|date',
            'categories' => 'present|array',
            'categories.*.id' => 'nullable|integer|exists:event_categories,id',
            'categories.*.name' => 'required|string|max:255',
            'categories.*.format' => ['required', Rule::in(['simples', 'grupos_e_playoff'])],
            'categories.*.max_participants' => 'nullable|integer|min:2',
            'categories.*.fee' => 'nullable|numeric|min:0',
            'sponsors' => 'nullable|array', // Validação para os patrocinadores
            'sponsors.*.id' => 'nullable|integer|exists:sponsors,id',
            'sponsors.*.name' => 'required|string|max:255',
            'sponsors.*.website_url' => 'nullable|url',
            'sponsors.*.phone' => 'nullable|string',
        ]);

        $updatedEvent = DB::transaction(function () use ($event, $validated) {
            $user = Auth::user();
            // 1. Atualiza os detalhes principais do evento
            $eventData = collect($validated)->except(['categories', 'rules', 'sponsors'])->toArray();
            $event->update($eventData + ['ranking_config' => $validated['rules'] ?? null]);

            $sponsorIds = [];
            // 2. Atualiza ou cria os patrocinadores
            if (isset($validated['sponsors'])) {
                foreach ($validated['sponsors'] as $sponsorData) {
                    $sponsor = Sponsor::updateOrCreate(
                        [
                            'id' => $sponsorData['id'] ?? null,
                            'creator_id' => $user->id // Garante que o utilizador só edita os seus próprios patrocinadores
                        ],
                        [
                            'name' => $sponsorData['name'],
                            'website_url' => $sponsorData['website_url'] ?? null,
                            'phone' => $sponsorData['phone'] ?? null,
                            'creator_id' => $user->id,
                        ]
                    );
                    $sponsorIds[] = $sponsor->id;
                }
            }
            // Sincroniza os patrocinadores com o evento
            $event->sponsors()->sync($sponsorIds);

            $incomingCategoryIds = [];
            // 3. Atualiza ou cria as categorias
            foreach ($validated['categories'] as $categoryData) {
                if (isset($categoryData['id']) && !empty($categoryData['id'])) {
                    $category = EventCategory::find($categoryData['id']);
                    if ($category && $category->event_id === $event->id) {
                        $category->update($categoryData);
                        $incomingCategoryIds[] = $category->id;
                    }
                } else {
                    $newCategory = $event->categories()->create($categoryData);
                    $incomingCategoryIds[] = $newCategory->id;
                }
            }
            // 4. Apaga as categorias que foram removidas no frontend
            $event->categories()->whereNotIn('id', $incomingCategoryIds)->delete();

            return $event;
        });

        return response()->json($updatedEvent->load('categories', 'sponsors'));
    }
}
