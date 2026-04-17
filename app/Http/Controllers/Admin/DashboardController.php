<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Offre;
use App\Models\Agence;

class DashboardController extends Controller
{
    public function index() {
        $stats = [
            'clients'      => User::where('role', 'client')->count(),
            'agents'       => User::where('role', 'agent')->count(),
            'reservations' => Reservation::count(),
            'offres'       => Offre::where('est_active', true)->count(),
            'agences'      => Agence::count(),
            'bloques'      => User::where('statut', 'bloque')->count(),
        ];
        $reservations_recentes = Reservation::with(['client','agence'])->latest()->take(5)->get();
        $clients_recents = User::where('role','client')->latest()->take(5)->get();
        return view('admin.dashboard.index', compact('stats','reservations_recentes','clients_recents'));
    }
}
