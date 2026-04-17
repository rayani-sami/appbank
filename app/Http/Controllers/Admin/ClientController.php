<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request) {
        $query = User::where('role', 'client');
        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('nom','like',"%$s%")->orWhere('prenom','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('cin','like',"%$s%"));
        }
        if ($request->statut) $query->where('statut', $request->statut);
        $clients = $query->latest()->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function show(User $client) {
        abort_if($client->role !== 'client', 404);
        $client->load('reservationsClient.agence');
        return view('admin.clients.show', compact('client'));
    }

    public function bloquer(User $client) {
        abort_if($client->role !== 'client', 404);
        $client->update(['statut' => 'bloque']);
        return back()->with('success', 'Client ' . $client->nom_complet . ' bloqué avec succès.');
    }

    public function debloquer(User $client) {
        abort_if($client->role !== 'client', 404);
        $client->update(['statut' => 'actif']);
        return back()->with('success', 'Client ' . $client->nom_complet . ' débloqué avec succès.');
    }

    public function destroy(User $client) {
        abort_if($client->role !== 'client', 404);
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}
