<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request) {
        $agent = auth()->user();
        $query = Reservation::with(['client','agence'])
            ->where(fn($q) => $q->where('agent_id',$agent->id)->orWhereNull('agent_id'));

        if ($request->statut) $query->where('statut', $request->statut);
        if ($request->date)   $query->whereDate('date_rdv', $request->date);

        $reservations = $query->orderBy('date_rdv','asc')->paginate(15);
        return view('agent.reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation) {
        $reservation->load('client','agence');
        return view('agent.reservations.show', compact('reservation'));
    }

    public function accepter(Request $request, Reservation $reservation) {
        $request->validate(['note_agent' => 'nullable|string|max:500']);
        $reservation->update([
            'statut'     => 'accepte',
            'agent_id'   => auth()->id(),
            'note_agent' => $request->note_agent,
        ]);
        return back()->with('success', 'Rendez-vous accepté avec succès.');
    }

    public function refuser(Request $request, Reservation $reservation) {
        $request->validate(['note_agent' => 'nullable|string|max:500']);
        $reservation->update([
            'statut'     => 'refuse',
            'agent_id'   => auth()->id(),
            'note_agent' => $request->note_agent,
        ]);
        return back()->with('success', 'Rendez-vous refusé.');
    }

    public function destroy(Reservation $reservation) {
        $reservation->delete();
        return redirect()->route('agent.reservations.index')->with('success', 'Réservation supprimée.');
    }
}
