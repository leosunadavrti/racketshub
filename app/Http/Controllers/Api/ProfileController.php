<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * @group Gestão de Perfil
 *
 * APIs para gerenciar o perfil do usuário autenticado.
 */
class ProfileController extends Controller
{
    /**
     * Exibir Perfil
     *
     * Retorna os detalhes do perfil do usuário atualmente autenticado.
     *
     * @authenticated
     *
     * @response 200 {
     * "id": 1,
     * "user_id": 1,
     * "bio": "Jogador de tênis amador.",
     * "photo_url": null,
     * "attributes": {
     * "peso": "80kg",
     * "altura": "1.80m",
     * "mao_dominante": "destro"
     * },
     * "settings": {
     * "notificacoes_email": true
     * },
     * "created_at": "2025-08-06T12:18:00.000000Z",
     * "updated_at": "2025-08-06T12:18:00.000000Z"
     * }
     */
    public function show(Request $request)
    {
        // Retorna o perfil associado ao usuário logado.
        // O método profile() foi definido no Model User.
        return response()->json($request->user()->profile);
    }

    /**
     * Atualizar Perfil
     *
     * Permite que o usuário autenticado atualize os dados do seu perfil.
     *
     * @authenticated
     *
     * @bodyParam bio string nullable A biografia do jogador. Example: "Apaixonado por Padel."
     * @bodyParam attributes.peso string nullable O peso do jogador. Example: "85kg"
     * @bodyParam attributes.altura string nullable A altura do jogador. Example: "1.82m"
     * @bodyParam attributes.mao_dominante string nullable A mão dominante do jogador. Example: "canhoto"
     * @bodyParam settings.notificacoes_email boolean nullable Preferência de notificação. Example: false
     *
     * @response 200 {
     * "message": "Perfil atualizado com sucesso.",
     * "profile": {
     * "id": 1,
     * "user_id": 1,
     * "bio": "Apaixonado por Padel.",
     * "photo_url": null,
     * "attributes": {
     * "peso": "85kg",
     * "altura": "1.82m",
     * "mao_dominante": "canhoto"
     * },
     * "settings": {
     * "notificacoes_email": false
     * },
     * "created_at": "2025-08-06T12:18:00.000000Z",
     * "updated_at": "2025-08-06T12:25:00.000000Z"
     * }
     * }
     */
    public function update(Request $request)
    {
        $profile = $request->user()->profile;

        $validatedData = $request->validate([
            'bio' => 'nullable|string|max:1000',
            'attributes' => 'nullable|array',
            'settings' => 'nullable|array',
        ]);

        $profile->update($validatedData);

        return response()->json([
            'message' => 'Perfil atualizado com sucesso.',
            'profile' => $profile
        ]);
    }
}
