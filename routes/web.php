<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\AgenceController;
use App\Http\Controllers\Admin\ReservationController as AdminReservation;
use App\Http\Controllers\Admin\AvisController as AdminAvis;
use App\Http\Controllers\Agent\DashboardController as AgentDashboard;
use App\Http\Controllers\Agent\ReservationController as AgentReservation;
use App\Http\Controllers\Agent\OffreController;
use App\Http\Controllers\Agent\ProfilController as AgentProfil;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\ReservationController as ClientReservation;
use App\Http\Controllers\Client\AvisController;
use App\Http\Controllers\Client\ProfilController;
use App\Http\Controllers\Client\HistoriqueController;

// ── VISITEUR (PUBLIC) ──────────────────────────────────────────
Route::get('/', [VisitorController::class, 'home'])->name('home');
Route::get('/offres', [VisitorController::class, 'offres'])->name('visitor.offres');
Route::get('/agences', [VisitorController::class, 'agences'])->name('visitor.agences');
Route::get('/chatbot', [VisitorController::class, 'chatbot'])->name('visitor.chatbot');
Route::post('/chatbot/repondre', [VisitorController::class, 'chatbotRepondre'])->name('chatbot.repondre');

// ── AUTH ───────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// ── ADMIN ──────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Clients
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::post('/clients/{client}/bloquer', [ClientController::class, 'bloquer'])->name('clients.bloquer');
    Route::post('/clients/{client}/debloquer', [ClientController::class, 'debloquer'])->name('clients.debloquer');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    // Agents
    Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/create', [AgentController::class, 'create'])->name('agents.create');
    Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show');
    Route::get('/agents/{agent}/edit', [AgentController::class, 'edit'])->name('agents.edit');
    Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
    Route::post('/agents/{agent}/bloquer', [AgentController::class, 'bloquer'])->name('agents.bloquer');
    Route::post('/agents/{agent}/debloquer', [AgentController::class, 'debloquer'])->name('agents.debloquer');
    Route::delete('/agents/{agent}', [AgentController::class, 'destroy'])->name('agents.destroy');

    // Avis (admin)
    Route::get('/avis', [AdminAvis::class, 'index'])->name('avis.index');
    Route::post('/avis/{avi}/toggle', [AdminAvis::class, 'toggle'])->name('avis.toggle');
    Route::delete('/avis/{avi}', [AdminAvis::class, 'destroy'])->name('avis.destroy');

    // Réservations (admin)
    Route::get('/reservations', [AdminReservation::class, 'index'])->name('reservations.index');
    Route::delete('/reservations/{reservation}', [AdminReservation::class, 'destroy'])->name('reservations.destroy');

    // Agences
    Route::get('/agences', [AgenceController::class, 'index'])->name('agences.index');
    Route::get('/agences/create', [AgenceController::class, 'create'])->name('agences.create');
    Route::post('/agences', [AgenceController::class, 'store'])->name('agences.store');
    Route::get('/agences/{agence}/edit', [AgenceController::class, 'edit'])->name('agences.edit');
    Route::put('/agences/{agence}', [AgenceController::class, 'update'])->name('agences.update');
    Route::delete('/agences/{agence}', [AgenceController::class, 'destroy'])->name('agences.destroy');
});

// ── AGENT ──────────────────────────────────────────────────────
Route::prefix('agent')->name('agent.')->middleware(['auth','role:agent'])->group(function () {
    Route::get('/dashboard', [AgentDashboard::class, 'index'])->name('dashboard');

    // Réservations
    Route::get('/reservations', [AgentReservation::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [AgentReservation::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/accepter', [AgentReservation::class, 'accepter'])->name('reservations.accepter');
    Route::post('/reservations/{reservation}/refuser', [AgentReservation::class, 'refuser'])->name('reservations.refuser');
    Route::delete('/reservations/{reservation}', [AgentReservation::class, 'destroy'])->name('reservations.destroy');

    // Profil agent
    Route::get('/profil', [AgentProfil::class, 'edit'])->name('profil.edit');
    Route::post('/profil', [AgentProfil::class, 'update'])->name('profil.update');

    // Offres
    Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
    Route::get('/offres/create', [OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres.destroy');
});

// ── CLIENT ──────────────────────────────────────────────────────
Route::prefix('client')->name('client.')->middleware(['auth','role:client'])->group(function () {
    Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');

    // Réservations
    Route::get('/reservations', [ClientReservation::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ClientReservation::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ClientReservation::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ClientReservation::class, 'show'])->name('reservations.show');
    Route::get('/reservations/{reservation}/edit', [ClientReservation::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{reservation}', [ClientReservation::class, 'update'])->name('reservations.update');
    Route::post('/reservations/{reservation}/annuler', [ClientReservation::class, 'annuler'])->name('reservations.annuler');

    // Avis
    Route::get('/avis', [AvisController::class, 'index'])->name('avis.index');
    Route::post('/avis', [AvisController::class, 'store'])->name('avis.store');
    Route::get('/avis/{avi}/edit', [AvisController::class, 'edit'])->name('avis.edit');
    Route::put('/avis/{avi}', [AvisController::class, 'update'])->name('avis.update');

    // Profil
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Historique
    Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');
});
