<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\CategorieOffre;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    public function index(Request $request) {
        $query = Offre::with(['categorie','avis'])->where('agent_id', auth()->id());
        if ($request->categorie_id) $query->where('categorie_id', $request->categorie_id);
        if ($request->statut === 'active') $query->where('est_active', true);
        if ($request->statut === 'inactive') $query->where('est_active', false);
        $offres = $query->latest()->paginate(12);
        $categories = CategorieOffre::all();
        return view('agent.offres.index', compact('offres','categories'));
    }

    public function create() {
        $categories = CategorieOffre::all();
        return view('agent.offres.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'titre'        => 'required|string|max:200',
            'description'  => 'required|string',
            'categorie_id' => 'nullable|exists:categories_offres,id',
            'taux_interet' => 'nullable|numeric|min:0|max:100',
            'duree_mois'   => 'nullable|integer|min:1',
            'montant_min'  => 'nullable|numeric|min:0',
            'montant_max'  => 'nullable|numeric|min:0',
            'date_debut'   => 'nullable|date',
            'date_fin'     => 'nullable|date|after:date_debut',
            'image'        => 'nullable|image|max:2048',
        ]);
        $data = $request->except('image');
        $data['agent_id'] = auth()->id();
        $data['est_active'] = $request->has('est_active');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('offres','public');
        }
        Offre::create($data);
        return redirect()->route('agent.offres.index')->with('success', 'Offre créée avec succès.');
    }

    public function edit(Offre $offre) {
        abort_if($offre->agent_id !== auth()->id(), 403);
        $categories = CategorieOffre::all();
        return view('agent.offres.edit', compact('offre','categories'));
    }

    public function update(Request $request, Offre $offre) {
        abort_if($offre->agent_id !== auth()->id(), 403);
        $request->validate([
            'titre'        => 'required|string|max:200',
            'description'  => 'required|string',
            'categorie_id' => 'nullable|exists:categories_offres,id',
            'taux_interet' => 'nullable|numeric|min:0|max:100',
            'duree_mois'   => 'nullable|integer|min:1',
            'montant_min'  => 'nullable|numeric|min:0',
            'montant_max'  => 'nullable|numeric|min:0',
        ]);
        $data = $request->except('image');
        $data['est_active'] = $request->has('est_active');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('offres','public');
        }
        $offre->update($data);
        return redirect()->route('agent.offres.index')->with('success', 'Offre mise à jour.');
    }

    public function destroy(Offre $offre) {
        abort_if($offre->agent_id !== auth()->id(), 403);
        $offre->delete();
        return redirect()->route('agent.offres.index')->with('success', 'Offre supprimée.');
    }
}
