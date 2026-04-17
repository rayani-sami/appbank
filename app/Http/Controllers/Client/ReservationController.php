<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Agence;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index() {
        $reservations = auth()->user()->reservationsClient()
            ->with('agence','agent')
            ->latest()->paginate(10);
        return view('client.reservations.index', compact('reservations'));
    }

    public function create() {
        $agences = Agence::where('est_active', true)->get();
        return view('client.reservations.create', compact('agences'));
    }

    public function store(Request $request) {
        $request->validate([
            'agence_id'  => 'required|exists:agences,id',
            'date_rdv'   => 'required|date|after:today',
            'heure_rdv'  => 'required',
            'motif'      => 'required|string|max:200',
            'description'=> 'nullable|string|max:1000',
        ], [
            'date_rdv.after' => 'La date du rendez-vous doit être dans le futur.',
            'agence_id.required' => 'Veuillez choisir une agence.',
        ]);

        Reservation::create([
            'client_id'   => auth()->id(),
            'agence_id'   => $request->agence_id,
            'date_rdv'    => $request->date_rdv,
            'heure_rdv'   => $request->heure_rdv,
            'motif'       => $request->motif,
            'description' => $request->description,
            'statut'      => 'en_attente',
        ]);
        return redirect()->route('client.reservations.index')->with('success', 'Réservation envoyée ! Un agent vous contactera bientôt.');
    }

    public function show(Reservation $reservation) {
        abort_if($reservation->client_id !== auth()->id(), 403);
        $reservation->load('agence','agent');
        return view('client.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation) {
        abort_if($reservation->client_id !== auth()->id(), 403);
        abort_if($reservation->statut !== 'en_attente', 403, 'Impossible de modifier ce rendez-vous.');
        $agences = Agence::where('est_active', true)->get();
        return view('client.reservations.edit', compact('reservation','agences'));
    }

    public function update(Request $request, Reservation $reservation) {
        abort_if($reservation->client_id !== auth()->id(), 403);
        abort_if($reservation->statut !== 'en_attente', 403);
        $request->validate([
            'agence_id'  => 'required|exists:agences,id',
            'date_rdv'   => 'required|date|after:today',
            'heure_rdv'  => 'required',
            'motif'      => 'required|string|max:200',
            'description'=> 'nullable|string|max:1000',
        ]);
        $reservation->update($request->only('agence_id','date_rdv','heure_rdv','motif','description'));
        return redirect()->route('client.reservations.index')->with('success', 'Réservation modifiée.');
    }

    public function annuler(Reservation $reservation) {
        abort_if($reservation->client_id !== auth()->id(), 403);
        $reservation->update(['statut' => 'annule']);
        return back()->with('success', 'Réservation annulée.');
    }
}
