<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use Illuminate\Http\Request;

class AgenceController extends Controller
{
    public function index() {
        $agences = Agence::withCount('reservations')->get();
        return view('admin.agences.index', compact('agences'));
    }

    public function create() { return view('admin.agences.create'); }

    public function store(Request $request) {
        $request->validate([
            'nom'             => 'required|string|max:150',
            'adresse'         => 'required|string|max:255',
            'ville'           => 'required|string|max:100',
            'telephone'       => 'nullable|string|max:20',
            'email'           => 'nullable|email',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'heure_ouverture' => 'required',
            'heure_fermeture' => 'required',
        ]);
        Agence::create($request->all());
        return redirect()->route('admin.agences.index')->with('success', 'Agence créée avec succès.');
    }

    public function edit(Agence $agence) { return view('admin.agences.edit', compact('agence')); }

    public function update(Request $request, Agence $agence) {
        $request->validate([
            'nom'             => 'required|string|max:150',
            'adresse'         => 'required|string|max:255',
            'ville'           => 'required|string|max:100',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'heure_ouverture' => 'required',
            'heure_fermeture' => 'required',
        ]);
        $agence->update($request->all());
        return redirect()->route('admin.agences.index')->with('success', 'Agence mise à jour.');
    }

    public function destroy(Agence $agence) {
        $agence->delete();
        return redirect()->route('admin.agences.index')->with('success', 'Agence supprimée.');
    }
}
