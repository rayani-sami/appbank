<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index() {
        $client = auth()->user();
        $stats = [
            'total'      => $client->reservationsClient()->count(),
            'en_attente' => $client->reservationsClient()->where('statut','en_attente')->count(),
            'acceptees'  => $client->reservationsClient()->where('statut','accepte')->count(),
            'avis'       => $client->avis()->count(),
        ];
        $prochains_rdv = $client->reservationsClient()
            ->with('agence')
            ->where('statut','accepte')
            ->where('date_rdv','>=',now())
            ->orderBy('date_rdv')
            ->take(3)->get();
        return view('client.dashboard.index', compact('stats','prochains_rdv'));
    }
}
