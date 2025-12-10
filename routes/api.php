<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryViewController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\EventRegistrationController;
use App\Http\Controllers\Api\GameInviteController;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\PlayerSearchController;
use App\Http\Controllers\Api\SponsorController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\DoubleController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EventCategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rotas públicas de autenticação
Route::post('/login', [AuthController::class, 'login']);
// A rota de registo do Breeze pode ser mantida ou pode criar uma nova aqui

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // Rota padrão do Breeze para buscar o utilizador autenticado
    Route::get('/user', function (Request $request) {
        return $request->user()->load('profile');
    });

    // Rotas para o perfil
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Rotas para gerir equipas
    Route::apiResource('teams', TeamController::class);
    Route::post('teams/{team}/members', [TeamController::class, 'addMember']);
    Route::delete('teams/{team}/members/{user}', [TeamController::class, 'removeMember']);

    // Rotas para gerir duplas
    Route::post('/doubles', [DoubleController::class, 'store']);
    Route::get('/doubles', [DoubleController::class, 'index']);
    Route::delete('/doubles/{double}', [DoubleController::class, 'destroy']);

    // Rotas para gerir eventos
    Route::apiResource('events', EventController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

    // Rotas para gerir as categorias de um evento
    Route::post('/events/{event}/categories', [EventCategoryController::class, 'store']);
    Route::put('/categories/{category}', [EventCategoryController::class, 'update']);
    Route::delete('/categories/{category}', [EventCategoryController::class, 'destroy']);

    // Rota para os participantes se inscreverem numa categoria
    Route::post('/categories/{category}/register', [EventRegistrationController::class, 'register']);
    Route::delete('/registrations/{registration}', [EventRegistrationController::class, 'unregister']);

    // Rota para o organizador gerar os jogos de uma categoria
    Route::post('/categories/{category}/generate-matches', [MatchController::class, 'generateMatches']);

    // Rota para atualizar o resultado de um jogo
    Route::put('/matches/{match}', [MatchController::class, 'updateScore']);

    // Rotas públicas para visualização do andamento do torneio
    Route::get('/categories/{category}/matches', [CategoryViewController::class, 'getMatches']);
    Route::get('/categories/{category}/ranking', [CategoryViewController::class, 'getRanking']);

    // Rotas para o sistema de chat
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::post('/conversations', [ConversationController::class, 'store']);
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
    Route::post('/conversations/{conversation}/messages', [ConversationController::class, 'storeMessage']);

    // Rotas para gerir convites de jogo
    Route::get('/game-invites', [GameInviteController::class, 'index']);
    Route::post('/game-invites', [GameInviteController::class, 'store']);
    Route::post('/game-invites/{invite}/respond', [GameInviteController::class, 'respond']);
    Route::delete('/game-invites/{invite}', [GameInviteController::class, 'destroy']);

    // Rotas para Patrocinadores
    Route::apiResource('sponsors', SponsorController::class)->only(['index', 'store']); // Listar e criar patrocinadores
    Route::post('/events/{event}/sponsors', [SponsorController::class, 'attachSponsor']);
    Route::delete('/events/{event}/sponsors/{sponsor}', [SponsorController::class, 'detachSponsor']);

    // Rotas para Vouchers
    Route::post('/vouchers', [VoucherController::class, 'store']); // Criar um novo voucher
    Route::get('/vouchers/{code}', [VoucherController::class, 'show']); // Validar um código de voucher
});

// Rota pública para procurar jogadores
Route::get('/players/search', [PlayerSearchController::class, 'search']);

// Rotas públicas para visualização do andamento do torneio
Route::get('/categories/{category}/matches', [CategoryViewController::class, 'getMatches']);
Route::get('/categories/{category}/ranking', [CategoryViewController::class, 'getRanking']);
