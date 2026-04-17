<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Offre;

class DashboardController extends Controller
{
    public function index() {
        $agent = auth()->user();
        $stats = [
            'en_attente' => Reservation::where('agent_id', $agent->id)->where('statut','en_attente')->count(),
            'acceptees'  => Reservation::where('agent_id', $agent->id)->where('statut','accepte')->count(),
            'total_rdv'  => Reservation::where('agent_id', $agent->id)->count(),
            'mes_offres' => Offre::where('agent_id', $agent->id)->count(),
        ];
        // Also show unassigned pending reservations
        $stats['non_assignees'] = Reservation::whereNull('agent_id')->where('statut','en_attente')->count();
        $reservations = Reservation::with(['client','agence'])
            ->where(fn($q) => $q->where('agent_id',$agent->id)->orWhereNull('agent_id'))
            ->where('statut','en_attente')
            ->latest()->take(8)->get();
        return view('agent.dashboard.index', compact('stats','reservations'));
    }
}
