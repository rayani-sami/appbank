<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['client', 'agent', 'agence']);

        if ($request->statut) {
            $query->where('statut', $request->statut);
        }
        if ($request->date) {
            $query->whereDate('date_rdv', $request->date);
        }

        $reservations = $query->latest()->paginate(20);
        return view('admin.reservations.index', compact('reservations'));
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée.');
    }
}
