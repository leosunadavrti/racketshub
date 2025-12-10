<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Rota para exibir a página de login
Route::get('/login', [PageController::class, 'showLoginPage'])->name('login');

// Rota para exibir o dashboard
Route::get('/dashboard', [PageController::class, 'showDashboardPage'])->name('dashboard');

// Rota para a página de perfil
Route::get('/profile', [PageController::class, 'showProfilePage'])->name('profile');

// Rota para a página de configurações da conta (edição)
Route::get('/account-settings', [PageController::class, 'showAccountSettingsPage'])->name('account.settings');

// Rota para a página de criação de evento
Route::get('/events/create', [PageController::class, 'showCreateEventPage'])->name('events.create');

// Rota para a página "Meus Eventos"
Route::get('/my-events', [PageController::class, 'showMyEventsPage'])->name('events.my');

// Rota para a página "Procurar Jogadores"
Route::get('/find-players', [PageController::class, 'showFindPlayersPage'])->name('players.find');

// Rota para a página de gestão de um evento específico
Route::get('/events/{event}/manage', [PageController::class, 'showManageEventPage'])->name('events.manage');

// Rota para a página de edição de um evento específico
Route::get('/events/{event}/edit', [PageController::class, 'showEditEventPage'])->name('events.edit');
