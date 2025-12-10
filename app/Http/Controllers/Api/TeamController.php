<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @group Gestão de Equipas
 *
 * APIs para criar e gerir equipas.
 */
class TeamController extends Controller
{
    /**
     * Listar Equipas do Utilizador
     *
     * Retorna uma lista de todas as equipas das quais o utilizador autenticado é membro.
     *
     * @authenticated
     */
    public function index()
    {
        $user = Auth::user();
        return response()->json($user->teams()->with('captain', 'members')->get());
    }

    /**
     * Criar Nova Equipa
     *
     * Cria uma nova equipa e define o utilizador autenticado como o capitão.
     *
     * @authenticated
     * @bodyParam name string required O nome da equipa. Example: "Os Invencíveis"
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $team = Team::create([
            'name' => $validated['name'],
            'captain_id' => Auth::id(),
        ]);

        // Adiciona o capitão como o primeiro membro da equipa
        $team->members()->attach(Auth::id());

        return response()->json($team->load('captain', 'members'), 201);
    }

    /**
     * Exibir Equipa
     *
     * Retorna os detalhes de uma equipa específica, incluindo o capitão e os membros.
     *
     * @authenticated
     * @urlParam team integer required O ID da equipa. Example: 1
     */
    public function show(Team $team)
    {
        // Garante que o utilizador só pode ver equipas das quais faz parte (opcional, mas bom para segurança)
        if (!Auth::user()->teams->contains($team)) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }
        return response()->json($team->load('captain', 'members'));
    }

    /**
     * Atualizar Equipa
     *
     * Atualiza o nome de uma equipa. Apenas o capitão pode fazer isso.
     *
     * @authenticated
     * @urlParam team integer required O ID da equipa. Example: 1
     * @bodyParam name string required O novo nome da equipa. Example: "Os Campeões"
     */
    public function update(Request $request, Team $team)
    {
        // Apenas o capitão pode atualizar a equipa
        if ($team->captain_id !== Auth::id()) {
            return response()->json(['message' => 'Apenas o capitão pode editar a equipa.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $team->update($validated);

        return response()->json($team->load('captain', 'members'));
    }

    /**
     * Apagar Equipa
     *
     * Apaga uma equipa permanentemente. Apenas o capitão pode fazer isso.
     *
     * @authenticated
     * @urlParam team integer required O ID da equipa. Example: 1
     */
    public function destroy(Team $team)
    {
        // Apenas o capitão pode apagar a equipa
        if ($team->captain_id !== Auth::id()) {
            return response()->json(['message' => 'Apenas o capitão pode apagar a equipa.'], 403);
        }

        $team->delete();

        return response()->json(null, 204);
    }

    /**
     * Adicionar Membro
     *
     * Adiciona um novo membro a uma equipa. Apenas o capitão pode fazer isso.
     *
     * @authenticated
     * @urlParam team integer required O ID da equipa. Example: 1
     * @bodyParam email string required O email do utilizador a ser adicionado. Example: "membro@exemplo.com"
     */
    public function addMember(Request $request, Team $team)
    {
        if ($team->captain_id !== Auth::id()) {
            return response()->json(['message' => 'Apenas o capitão pode adicionar membros.'], 403);
        }

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $userToAdd = User::where('email', $validated['email'])->first();

        // Evita adicionar membros duplicados
        if ($team->members->contains($userToAdd)) {
            return response()->json(['message' => 'Este utilizador já é membro da equipa.'], 422);
        }

        $team->members()->attach($userToAdd->id);

        return response()->json($team->load('members'));
    }

    /**
     * Remover Membro
     *
     * Remove um membro de uma equipa. Apenas o capitão pode fazer isso.
     *
     * @authenticated
     * @urlParam team integer required O ID da equipa. Example: 1
     * @urlParam user integer required O ID do utilizador a ser removido. Example: 2
     */
    public function removeMember(Team $team, User $user)
    {
        if ($team->captain_id !== Auth::id()) {
            return response()->json(['message' => 'Apenas o capitão pode remover membros.'], 403);
        }

        // Impede que o capitão se remova a si mesmo
        if ($user->id === $team->captain_id) {
            return response()->json(['message' => 'O capitão não pode ser removido da equipa.'], 422);
        }

        $team->members()->detach($user->id);

        return response()->json($team->load('members'));
    }
}
