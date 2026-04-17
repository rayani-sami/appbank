<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

class HistoriqueController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()
            ->reservationsClient()
            ->with(['agence', 'agent'])
            ->latest()
            ->paginate(15);

        return view('client.historique', compact('reservations'));
    }
}
